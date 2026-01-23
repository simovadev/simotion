/**
 * Model Converter
 * Converts various 3D model formats to GLB using Three.js
 * Supports: OBJ → GLB, FBX → GLB, GLTF → GLB (with embedded textures)
 */

import * as THREE from 'three'
import { OBJLoader } from 'three/examples/jsm/loaders/OBJLoader.js'
import { MTLLoader } from 'three/examples/jsm/loaders/MTLLoader.js'
import { FBXLoader } from 'three/examples/jsm/loaders/FBXLoader.js'
import { GLTFLoader } from 'three/examples/jsm/loaders/GLTFLoader.js'
import { GLTFExporter } from 'three/examples/jsm/exporters/GLTFExporter.js'
import type { ExtractedModel } from './model-extractor'

export interface ConversionResult {
  glb: Blob
  originalFormat: string
  converted: boolean
}

/**
 * Create object URLs for textures to use with Three.js loaders
 */
function createTextureURLs(textures: Map<string, Blob>): Map<string, string> {
  const urls = new Map<string, string>()
  textures.forEach((blob, name) => {
    urls.set(name, URL.createObjectURL(blob))
  })
  return urls
}

/**
 * Clean up object URLs
 */
function revokeTextureURLs(urls: Map<string, string>) {
  urls.forEach(url => URL.revokeObjectURL(url))
}

/**
 * Check if a material should receive specific textures based on naming
 */
function shouldApplyTexturesToMaterial(materialName: string, textureNames: string[]): boolean {
  const lowerMaterialName = materialName.toLowerCase()

  // Extract common texture set identifier (e.g., "tilesslatequare001" from texture names)
  const textureSetIds = textureNames
    .map(name => {
      const lowerName = name.toLowerCase()
      // Extract base name before texture type suffix (COL, NRM, etc.)
      const match = lowerName.match(/^(.+?)_(?:col|nrm|roughness|metalness|disp|ao|emissive)/i)
      return match ? match[1] : lowerName.replace(/\.(png|jpg|jpeg|webp|dds)$/i, '')
    })
    .filter((id, index, arr) => arr.indexOf(id) === index) // Unique IDs

  // Check if material name contains any texture set identifier
  for (const textureSetId of textureSetIds) {
    if (lowerMaterialName.includes(textureSetId) || textureSetId.includes(lowerMaterialName)) {
      return true
    }
  }

  // If material has generic name and there's only one texture set, assume it's for this material
  const genericNames = ['material', 'default', 'mat', 'mesh']
  if (genericNames.some(n => lowerMaterialName === n || lowerMaterialName.startsWith(n))) {
    if (textureSetIds.length === 1) {
      return true
    }
  }

  return false
}

/**
 * Load textures and apply them to a material
 */
async function loadAndApplyTextures(
  material: THREE.Material,
  textures: Map<string, Blob>,
  textureURLs: Map<string, string>
): Promise<void> {
  if (!(material instanceof THREE.MeshStandardMaterial) &&
      !(material instanceof THREE.MeshBasicMaterial) &&
      !(material instanceof THREE.MeshPhongMaterial)) {
    return
  }

  console.log(`[ModelConverter] Processing material: ${material.name} with ${textureURLs.size} textures`)

  // Check if this material should receive these textures
  const textureNames = Array.from(textureURLs.keys())
  if (!shouldApplyTexturesToMaterial(material.name, textureNames)) {
    console.log(`[ModelConverter] Skipping textures for material: ${material.name} (name mismatch)`)
    return
  }

  console.log(`[ModelConverter] Material ${material.name} matches texture set, applying textures`)

  const textureLoader = new THREE.TextureLoader()

  // Common texture naming patterns
  const patterns = {
    diffuse: ['diffuse', 'color', 'basecolor', 'albedo', '_d', '_diffuse', '_col', 'col_'],
    normal: ['normal', 'norm', '_n', '_normal', '_nrm', 'nrm_', '_nrml'],
    roughness: ['roughness', 'rough', '_r', '_roughness', '_roug'],
    metalness: ['metalness', 'metallic', '_m', '_metallic', '_metal'],
    ao: ['ao', 'ambient', 'occlusion', '_ao'],
    emissive: ['emissive', 'emission', '_e', '_emissive'],
    displacement: ['displacement', 'disp', 'height', '_disp', '_height']
  }

  // Find and load textures based on naming patterns
  for (const [fileName, url] of textureURLs) {
    const lowerName = fileName.toLowerCase()

    try {
      // Diffuse/Color map
      if (patterns.diffuse.some(p => lowerName.includes(p))) {
        const texture = await textureLoader.loadAsync(url)
        texture.colorSpace = THREE.SRGBColorSpace
        material.map = texture
        console.log(`[ModelConverter] Applied diffuse texture: ${fileName} to material: ${material.name}`)
        continue
      }

      // Normal map
      if (patterns.normal.some(p => lowerName.includes(p))) {
        const texture = await textureLoader.loadAsync(url)
        if ('normalMap' in material) {
          material.normalMap = texture
          console.log(`[ModelConverter] Applied normal texture: ${fileName} to material: ${material.name}`)
        }
        continue
      }

      // Roughness map
      if (patterns.roughness.some(p => lowerName.includes(p))) {
        const texture = await textureLoader.loadAsync(url)
        if ('roughnessMap' in material) {
          material.roughnessMap = texture
          console.log(`[ModelConverter] Applied roughness texture: ${fileName} to material: ${material.name}`)
        }
        continue
      }

      // Metalness map
      if (patterns.metalness.some(p => lowerName.includes(p))) {
        const texture = await textureLoader.loadAsync(url)
        if ('metalnessMap' in material) {
          material.metalnessMap = texture
          console.log(`[ModelConverter] Applied metalness texture: ${fileName} to material: ${material.name}`)
        }
        continue
      }

      // AO map
      if (patterns.ao.some(p => lowerName.includes(p))) {
        const texture = await textureLoader.loadAsync(url)
        if ('aoMap' in material) {
          material.aoMap = texture
        }
        continue
      }

      // Emissive map
      if (patterns.emissive.some(p => lowerName.includes(p))) {
        const texture = await textureLoader.loadAsync(url)
        if ('emissiveMap' in material) {
          material.emissiveMap = texture
        }
        continue
      }

      // Displacement map
      if (patterns.displacement.some(p => lowerName.includes(p))) {
        const texture = await textureLoader.loadAsync(url)
        if ('displacementMap' in material) {
          material.displacementMap = texture
          if ('displacementScale' in material) {
            material.displacementScale = 0.1 // Default scale for displacement
          }
          console.log(`[ModelConverter] Applied displacement texture: ${fileName} to material: ${material.name}`)
        }
        continue
      }
    } catch (error) {
      console.warn(`[ModelConverter] Failed to load texture ${fileName}:`, error)
    }
  }

  material.needsUpdate = true
}

/**
 * Detect if a material should be transparent based on naming patterns
 */
function shouldBeTransparent(material: THREE.Material, meshName?: string): boolean {
  const transparentPatterns = [
    'glass',
    'window',
    'vitre',
    'windshield',
    'transparent',
    'alpha',
    'opacity',
    'clear',
    'crystal'
  ]

  // Check material name
  const materialName = material.name.toLowerCase()
  if (transparentPatterns.some(p => materialName.includes(p))) {
    return true
  }

  // Check mesh name if provided
  if (meshName) {
    const lowerMeshName = meshName.toLowerCase()
    if (transparentPatterns.some(p => lowerMeshName.includes(p))) {
      return true
    }
  }

  // Check if material already has transparency properties
  if ('opacity' in material && typeof material.opacity === 'number' && material.opacity < 1.0) {
    return true
  }

  return false
}

/**
 * Configure transparency for a material
 */
function configureTransparency(material: THREE.Material, meshName?: string): void {
  if (!(material instanceof THREE.MeshStandardMaterial) &&
      !(material instanceof THREE.MeshBasicMaterial) &&
      !(material instanceof THREE.MeshPhongMaterial) &&
      !(material instanceof THREE.MeshPhysicalMaterial)) {
    return
  }

  if (shouldBeTransparent(material, meshName)) {
    console.log(`[ModelConverter] Configuring transparency for material: ${material.name} (mesh: ${meshName})`)

    // Enable transparency
    material.transparent = true

    // Set opacity if not already set
    if (material.opacity === undefined || material.opacity === 1.0) {
      material.opacity = 0.3 // Default glass-like opacity
    }

    // Configure alpha test for better transparency
    material.alphaTest = 0.01

    // Disable depth write for transparent materials to avoid z-fighting
    material.depthWrite = false

    // Enable double-sided rendering for glass
    material.side = THREE.DoubleSide

    // For physical materials, add transmission for realistic glass
    if (material instanceof THREE.MeshPhysicalMaterial) {
      material.transmission = 0.9
      material.thickness = 0.5
      material.roughness = 0.1
      material.metalness = 0.0
      material.ior = 1.5 // Index of refraction for glass
    }

    material.needsUpdate = true
  }
}

/**
 * Detect if a material should be emissive based on naming patterns
 */
function shouldBeEmissive(material: THREE.Material): boolean {
  const emissivePatterns = [
    'light',
    'led',
    'lamp',
    'emissive',
    'glow',
    'neon'
  ]

  const materialName = material.name.toLowerCase()
  return emissivePatterns.some(p => materialName.includes(p))
}

/**
 * Configure emissive properties for a material
 */
function configureEmissive(material: THREE.Material): void {
  if (!(material instanceof THREE.MeshStandardMaterial) &&
      !(material instanceof THREE.MeshBasicMaterial) &&
      !(material instanceof THREE.MeshPhongMaterial)) {
    return
  }

  if (shouldBeEmissive(material)) {
    console.log(`[ModelConverter] Configuring emissive properties for material: ${material.name}`)

    // Set emissive color (white light)
    if ('emissive' in material) {
      material.emissive = new THREE.Color(1, 1, 1)
    }

    // Set emissive intensity
    if ('emissiveIntensity' in material) {
      material.emissiveIntensity = 2.0 // Strong emission for visible lights
    }

    // For basic materials, increase brightness
    if (material instanceof THREE.MeshBasicMaterial) {
      material.color = new THREE.Color(1, 1, 1)
    }

    material.needsUpdate = true
  } else {
    // IMPORTANT: For non-emissive materials, ensure emissive is disabled
    // This prevents materials from being visible without lights
    if ('emissive' in material) {
      material.emissive = new THREE.Color(0, 0, 0)
    }

    if ('emissiveIntensity' in material) {
      material.emissiveIntensity = 0
    }

    material.needsUpdate = true
  }
}

/**
 * Apply transparency configuration to all materials in a scene/object
 */
function applyTransparencyToObject(object: THREE.Object3D): void {
  object.traverse((child) => {
    if ('material' in child) {
      const mesh = child as THREE.Mesh
      const material = mesh.material

      if (Array.isArray(material)) {
        material.forEach(m => configureTransparency(m, mesh.name))
      } else if (material) {
        configureTransparency(material, mesh.name)
      }
    }
  })
}

/**
 * Apply emissive configuration to all materials in a scene/object
 */
function applyEmissiveToObject(object: THREE.Object3D): void {
  object.traverse((child) => {
    if ('material' in child) {
      const mesh = child as THREE.Mesh
      const material = mesh.material

      if (Array.isArray(material)) {
        material.forEach(m => configureEmissive(m))
      } else if (material) {
        configureEmissive(material)
      }
    }
  })
}

/**
 * Apply textures to all materials in a scene/object
 */
async function applyTexturesToObject(
  object: THREE.Object3D,
  textures: Map<string, Blob>,
  textureURLs: Map<string, string>
): Promise<void> {
  const materials = new Set<THREE.Material>()

  object.traverse((child) => {
    if ('material' in child) {
      const material = (child as THREE.Mesh).material
      if (Array.isArray(material)) {
        material.forEach(m => materials.add(m))
      } else if (material) {
        materials.add(material)
      }
    }
  })

  // Load textures for each unique material
  await Promise.all(
    Array.from(materials).map(mat => loadAndApplyTextures(mat, textures, textureURLs))
  )
}

/**
 * Export a Three.js object to GLB format
 */
async function exportToGLB(object: THREE.Object3D): Promise<Blob> {
  const exporter = new GLTFExporter()

  return new Promise((resolve, reject) => {
    exporter.parse(
      object,
      (result) => {
        if (result instanceof ArrayBuffer) {
          resolve(new Blob([result], { type: 'model/gltf-binary' }))
        } else {
          reject(new Error('GLTFExporter did not return binary data'))
        }
      },
      (error) => {
        reject(error)
      },
      {
        binary: true,
        maxTextureSize: 4096
      }
    )
  })
}

/**
 * Convert OBJ to GLB
 */
export async function convertOBJToGLB(model: ExtractedModel): Promise<ConversionResult> {
  console.log('[ModelConverter] Converting OBJ to GLB')

  const textureURLs = createTextureURLs(model.textures)
  const modelURL = URL.createObjectURL(model.mainFile)

  try {
    // Load materials if available
    let materials: MTLLoader.MaterialCreator | null = null
    if (model.materials.size > 0) {
      const mtlLoader = new MTLLoader()
      const mtlContent = Array.from(model.materials.values())[0]
      materials = mtlLoader.parse(mtlContent, '')

      // Preload textures
      materials.preload()
    }

    // Load OBJ
    const objLoader = new OBJLoader()
    if (materials) {
      objLoader.setMaterials(materials)
    }

    const object = await objLoader.loadAsync(modelURL)

    // Apply textures if no materials were provided
    if (!materials && model.textures.size > 0) {
      await applyTexturesToObject(object, model.textures, textureURLs)
    }

    // Apply transparency configuration
    applyTransparencyToObject(object)

    // Apply emissive configuration for lights/LEDs
    applyEmissiveToObject(object)

    // Export to GLB
    const glb = await exportToGLB(object)

    return {
      glb,
      originalFormat: 'obj',
      converted: true
    }
  } finally {
    // Clean up URLs
    URL.revokeObjectURL(modelURL)
    revokeTextureURLs(textureURLs)
  }
}

/**
 * Convert FBX to GLB
 */
export async function convertFBXToGLB(model: ExtractedModel): Promise<ConversionResult> {
  console.log('[ModelConverter] Converting FBX to GLB')

  const textureURLs = createTextureURLs(model.textures)
  const modelURL = URL.createObjectURL(model.mainFile)

  try {
    const fbxLoader = new FBXLoader()
    const object = await fbxLoader.loadAsync(modelURL)

    // Apply additional textures if available
    if (model.textures.size > 0) {
      await applyTexturesToObject(object, model.textures, textureURLs)
    }

    // Apply transparency configuration
    applyTransparencyToObject(object)

    // Apply emissive configuration for lights/LEDs
    applyEmissiveToObject(object)

    // Export to GLB
    const glb = await exportToGLB(object)

    return {
      glb,
      originalFormat: 'fbx',
      converted: true
    }
  } finally {
    // Clean up URLs
    URL.revokeObjectURL(modelURL)
    revokeTextureURLs(textureURLs)
  }
}

/**
 * Convert GLTF to GLB (embed external resources)
 */
export async function convertGLTFToGLB(model: ExtractedModel): Promise<ConversionResult> {
  console.log('[ModelConverter] Converting GLTF to GLB (embedding resources)')

  const modelURL = URL.createObjectURL(model.mainFile)

  try {
    const gltfLoader = new GLTFLoader()
    const gltf = await gltfLoader.loadAsync(modelURL)

    // Apply transparency configuration
    applyTransparencyToObject(gltf.scene)

    // Apply emissive configuration for lights/LEDs
    applyEmissiveToObject(gltf.scene)

    // Export to GLB (this will embed all resources)
    const glb = await exportToGLB(gltf.scene)

    return {
      glb,
      originalFormat: 'gltf',
      converted: true
    }
  } finally {
    URL.revokeObjectURL(modelURL)
  }
}

/**
 * Process existing GLB to apply transparency
 */
async function processGLB(model: ExtractedModel): Promise<ConversionResult> {
  console.log('[ModelConverter] Processing GLB for transparency')

  const modelURL = URL.createObjectURL(model.mainFile)

  try {
    const gltfLoader = new GLTFLoader()
    const gltf = await gltfLoader.loadAsync(modelURL)

    // Apply transparency configuration
    applyTransparencyToObject(gltf.scene)

    // Apply emissive configuration for lights/LEDs
    applyEmissiveToObject(gltf.scene)

    // Re-export to GLB with transparency settings
    const glb = await exportToGLB(gltf.scene)

    return {
      glb,
      originalFormat: 'glb',
      converted: true
    }
  } finally {
    URL.revokeObjectURL(modelURL)
  }
}

/**
 * Main conversion function
 * Converts any model format to GLB
 */
export async function convertToGLB(model: ExtractedModel): Promise<ConversionResult> {
  switch (model.type) {
    case 'obj':
      return convertOBJToGLB(model)
    case 'fbx':
      return convertFBXToGLB(model)
    case 'gltf':
      return convertGLTFToGLB(model)
    case 'glb':
      // Process GLB to apply transparency settings
      return processGLB(model)
    default:
      throw new Error(`Unsupported model type: ${model.type}`)
  }
}
