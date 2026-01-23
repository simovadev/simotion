/**
 * Model Extractor
 * Intelligent extraction system for 3D model files
 * Handles single files (GLB, GLTF, OBJ, FBX) and ZIP archives
 */

import JSZip from 'jszip'

export type ModelType = 'glb' | 'gltf' | 'obj' | 'fbx'

export interface ExtractedModel {
  type: ModelType
  mainFile: File | Blob
  textures: Map<string, Blob>
  materials: Map<string, string>
  metadata: {
    name: string
    originalFormat: string
    size: number
    textureCount: number
  }
}

// Magic bytes for file type detection
const MAGIC_BYTES = {
  ZIP: [0x50, 0x4b, 0x03, 0x04],
  GLB: [0x67, 0x6c, 0x54, 0x46], // 'glTF'
}

// 3D model file extensions (excluding formats that require special software)
const MODEL_EXTENSIONS = ['.glb', '.gltf', '.obj', '.fbx']

// Excluded 3D formats (need special software to export)
const EXCLUDED_MODEL_EXTENSIONS = ['.blend', '.max', '.ma', '.mb', '.c4d']

// Texture file extensions
const TEXTURE_EXTENSIONS = ['.png', '.jpg', '.jpeg', '.webp', '.dds', '.tga', '.bmp']

// Material file extensions
const MATERIAL_EXTENSIONS = ['.mtl']

/**
 * Read the first N bytes of a file
 */
async function readFileHeader(file: File | Blob, numBytes: number): Promise<Uint8Array> {
  const slice = file.slice(0, numBytes)
  const buffer = await slice.arrayBuffer()
  return new Uint8Array(buffer)
}

/**
 * Check if byte array matches magic bytes
 */
function matchesMagicBytes(header: Uint8Array, magic: number[]): boolean {
  if (header.length < magic.length) return false
  return magic.every((byte, index) => header[index] === byte)
}

/**
 * Detect file format using magic bytes and extension
 */
export async function detectFormat(file: File): Promise<'zip' | ModelType> {
  const header = await readFileHeader(file, 16)

  // Check magic bytes first
  if (matchesMagicBytes(header, MAGIC_BYTES.ZIP)) {
    return 'zip'
  }
  if (matchesMagicBytes(header, MAGIC_BYTES.GLB)) {
    return 'glb'
  }

  // Fallback to extension
  const ext = file.name.toLowerCase().split('.').pop()
  switch (ext) {
    case 'zip':
      return 'zip'
    case 'glb':
      return 'glb'
    case 'gltf':
      return 'gltf'
    case 'obj':
      return 'obj'
    case 'fbx':
      return 'fbx'
    default:
      throw new Error(`Unsupported file format: ${ext}`)
  }
}

/**
 * Check if a path represents a 3D model file
 */
function is3DFile(path: string): boolean {
  const ext = `.${path.toLowerCase().split('.').pop()}`

  // Exclude formats that need special software
  if (EXCLUDED_MODEL_EXTENSIONS.includes(ext)) {
    return false
  }

  return MODEL_EXTENSIONS.includes(ext)
}

/**
 * Check if a path represents a texture file
 */
function isTextureFile(path: string): boolean {
  const ext = path.toLowerCase().split('.').pop()
  return TEXTURE_EXTENSIONS.some(e => e === `.${ext}`)
}

/**
 * Check if a path represents a material file
 */
function isMaterialFile(path: string): boolean {
  const ext = path.toLowerCase().split('.').pop()
  return MATERIAL_EXTENSIONS.some(e => e === `.${ext}`)
}

/**
 * Get model type from file name
 */
function getModelType(fileName: string): ModelType {
  const ext = fileName.toLowerCase().split('.').pop()
  if (ext === 'glb' || ext === 'gltf' || ext === 'obj' || ext === 'fbx') {
    return ext as ModelType
  }
  throw new Error(`Unknown model type: ${ext}`)
}

/**
 * Check if a file is a ZIP archive
 */
async function isNestedZip(file: JSZip.JSZipObject): Promise<boolean> {
  const fileName = file.name.toLowerCase()
  if (!fileName.endsWith('.zip')) return false

  // Check magic bytes
  try {
    const blob = await file.async('blob')
    const header = await readFileHeader(blob, 4)
    return matchesMagicBytes(header, MAGIC_BYTES.ZIP)
  } catch {
    return false
  }
}

/**
 * Extract nested ZIP files recursively and merge contents
 */
async function extractNestedZips(zip: JSZip): Promise<JSZip> {
  const nestedZips: Array<{ path: string; file: JSZip.JSZipObject }> = []

  // Find all nested ZIP files
  zip.forEach((relativePath, file) => {
    if (file.dir) return
    if (relativePath.toLowerCase().endsWith('.zip')) {
      nestedZips.push({ path: relativePath, file })
    }
  })

  // If no nested ZIPs, return original
  if (nestedZips.length === 0) {
    return zip
  }

  console.log(`[ModelExtractor] Found ${nestedZips.length} nested ZIP(s), extracting and merging...`)

  // Extract and merge nested ZIPs
  for (const nested of nestedZips) {
    try {
      const blob = await nested.file.async('blob')
      const nestedZip = await JSZip.loadAsync(blob)

      console.log(`[ModelExtractor] Extracted nested ZIP: ${nested.path}`)

      // Create a new merged ZIP
      const mergedZip = new JSZip()

      // Add all files from parent ZIP EXCEPT the nested ZIP file itself
      const parentPromises: Promise<void>[] = []
      zip.forEach((relativePath, file) => {
        if (file.dir) return
        if (relativePath === nested.path) return // Skip the nested ZIP file

        parentPromises.push(
          file.async('blob').then(blob => {
            mergedZip.file(relativePath, blob)
          })
        )
      })

      // Add all files from nested ZIP
      const nestedPromises: Promise<void>[] = []
      nestedZip.forEach((relativePath, file) => {
        if (file.dir) return

        nestedPromises.push(
          file.async('blob').then(blob => {
            mergedZip.file(relativePath, blob)
          })
        )
      })

      // Wait for all files to be added
      await Promise.all([...parentPromises, ...nestedPromises])

      console.log(`[ModelExtractor] Merged ${parentPromises.length} files from parent + ${nestedPromises.length} files from nested ZIP`)

      // Recursively extract if there are more nested ZIPs
      return extractNestedZips(mergedZip)
    } catch (error) {
      console.warn(`[ModelExtractor] Failed to extract nested ZIP ${nested.path}:`, error)
    }
  }

  return zip
}

/**
 * Find the main 3D model file in a ZIP archive
 * Prioritizes:
 * 1. Files in source/ or model/ folders
 * 2. GLB files (most common)
 * 3. Largest 3D file
 */
async function findMainModel(zip: JSZip): Promise<{ name: string; file: JSZip.JSZipObject }> {
  const modelFiles: Array<{ name: string; file: JSZip.JSZipObject; size: number; priority: number }> = []

  zip.forEach((relativePath, file) => {
    if (file.dir) return
    if (!is3DFile(relativePath)) return

    let priority = 0
    const lowerPath = relativePath.toLowerCase()

    // Priority boost for common model directories
    if (lowerPath.includes('source/') || lowerPath.includes('model/')) {
      priority += 100
    }

    // Priority boost for GLB files
    if (lowerPath.endsWith('.glb')) {
      priority += 50
    }

    // Priority boost for FBX files (often better quality than OBJ)
    if (lowerPath.endsWith('.fbx')) {
      priority += 40
    }

    // Avoid backup/temp files
    if (lowerPath.includes('backup') || lowerPath.includes('temp') || lowerPath.includes('old')) {
      priority -= 100
    }

    // Avoid Blender files (they need Blender to export)
    if (lowerPath.endsWith('.blend')) {
      priority -= 200
    }

    modelFiles.push({
      name: relativePath,
      file,
      size: 0, // Will be set async
      priority
    })
  })

  if (modelFiles.length === 0) {
    throw new Error('No 3D model file found in ZIP archive')
  }

  // Get file sizes
  for (const modelFile of modelFiles) {
    const blob = await modelFile.file.async('blob')
    modelFile.size = blob.size
  }

  // Sort by priority first, then by size
  modelFiles.sort((a, b) => {
    if (a.priority !== b.priority) {
      return b.priority - a.priority
    }
    return b.size - a.size
  })

  const selected = modelFiles[0]
  console.log(`[ModelExtractor] Selected main model: ${selected.name} (${selected.size} bytes, priority: ${selected.priority})`)

  return { name: selected.name, file: selected.file }
}

/**
 * Scan for texture files in ZIP
 */
async function scanTextures(zip: JSZip): Promise<Map<string, Blob>> {
  const textures = new Map<string, Blob>()

  for (const [relativePath, file] of Object.entries(zip.files)) {
    if (file.dir) continue
    if (!isTextureFile(relativePath)) continue

    // Extract just the filename for the key
    const fileName = relativePath.split('/').pop() || relativePath
    const blob = await file.async('blob')
    textures.set(fileName, blob)
  }

  console.log(`[ModelExtractor] Found ${textures.size} texture files`)
  return textures
}

/**
 * Scan for material files (e.g., .mtl for OBJ)
 */
async function scanMaterials(zip: JSZip, modelName: string): Promise<Map<string, string>> {
  const materials = new Map<string, string>()

  // Look for MTL file with same base name as model
  const modelBaseName = modelName.split('/').pop()?.replace(/\.[^.]+$/, '')

  for (const [relativePath, file] of Object.entries(zip.files)) {
    if (file.dir) continue
    if (!isMaterialFile(relativePath)) continue

    const fileName = relativePath.split('/').pop() || relativePath
    const baseName = fileName.replace(/\.[^.]+$/, '')

    // Only include MTL if it matches the model name or is the only MTL
    const allMtlFiles = Object.keys(zip.files).filter(path => isMaterialFile(path))
    if (allMtlFiles.length === 1 || baseName === modelBaseName) {
      const content = await file.async('text')
      materials.set(fileName, content)
    }
  }

  console.log(`[ModelExtractor] Found ${materials.size} material files`)
  return materials
}

/**
 * Extract and analyze a ZIP archive
 */
export async function extractZip(zipFile: File): Promise<ExtractedModel> {
  console.log('[ModelExtractor] Extracting ZIP archive:', zipFile.name)

  let zip = await JSZip.loadAsync(zipFile)

  // Extract nested ZIPs recursively
  zip = await extractNestedZips(zip)

  // Find main model file
  const { name: modelName, file: modelFile } = await findMainModel(zip)
  const mainBlob = await modelFile.async('blob')
  const modelType = getModelType(modelName)

  // Scan for textures
  const textures = await scanTextures(zip)

  // Scan for materials (for OBJ files)
  const materials = await scanMaterials(zip, modelName)

  // Create a proper File object with the original name
  const mainFile = new File(
    [mainBlob],
    modelName.split('/').pop() || modelName,
    { type: mainBlob.type }
  )

  return {
    type: modelType,
    mainFile,
    textures,
    materials,
    metadata: {
      name: zipFile.name.replace('.zip', ''),
      originalFormat: 'zip',
      size: zipFile.size,
      textureCount: textures.size
    }
  }
}

/**
 * Create an ExtractedModel from a single file (non-ZIP)
 */
export function createSimpleExtraction(file: File, format: ModelType): ExtractedModel {
  console.log('[ModelExtractor] Creating simple extraction for:', file.name)

  return {
    type: format,
    mainFile: file,
    textures: new Map(),
    materials: new Map(),
    metadata: {
      name: file.name.replace(/\.[^.]+$/, ''),
      originalFormat: format,
      size: file.size,
      textureCount: 0
    }
  }
}

/**
 * Main extraction function
 * Automatically detects format and extracts accordingly
 */
export async function extractModel(file: File): Promise<ExtractedModel> {
  const format = await detectFormat(file)

  if (format === 'zip') {
    return extractZip(file)
  } else {
    return createSimpleExtraction(file, format)
  }
}
