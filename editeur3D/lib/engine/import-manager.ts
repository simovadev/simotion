/**
 * Import Manager
 *
 * Handles importing and validating animation configurations
 * with version compatibility and error recovery.
 */

import { AnimationConfigV2, Animation } from "../types/animation-v2"
import { CameraPath } from "./camera-path"
import { Sequence } from "./sequence-manager"
import { ExportedData } from "./export-manager"

// ============================================================================
// Types
// ============================================================================

export interface ImportResult {
  success: boolean
  data?: ExportedData
  errors?: string[]
  warnings?: string[]
}

export interface ValidationResult {
  valid: boolean
  errors: string[]
  warnings: string[]
}

export type MergeStrategy = "replace" | "merge" | "skip-duplicates"

// ============================================================================
// Import Manager
// ============================================================================

export class ImportManager {
  private supportedVersions = ["1.0", "2.0", "2.0.0"]

  /**
   * Import from JSON string
   */
  async importFromJSON(jsonString: string): Promise<ImportResult> {
    try {
      const data = JSON.parse(jsonString)
      return this.validateAndImport(data)
    } catch (error) {
      return {
        success: false,
        errors: [`Failed to parse JSON: ${(error as Error).message}`],
      }
    }
  }

  /**
   * Import from file
   */
  async importFromFile(file: File): Promise<ImportResult> {
    try {
      const text = await file.text()
      return this.importFromJSON(text)
    } catch (error) {
      return {
        success: false,
        errors: [`Failed to read file: ${(error as Error).message}`],
      }
    }
  }

  /**
   * Import from URL
   */
  async importFromURL(url: string): Promise<ImportResult> {
    try {
      const response = await fetch(url)
      if (!response.ok) {
        throw new Error(`HTTP error! status: ${response.status}`)
      }
      const text = await response.text()
      return this.importFromJSON(text)
    } catch (error) {
      return {
        success: false,
        errors: [`Failed to fetch from URL: ${(error as Error).message}`],
      }
    }
  }

  /**
   * Validate and import data
   */
  private validateAndImport(data: any): ImportResult {
    const validation = this.validate(data)

    if (!validation.valid) {
      return {
        success: false,
        errors: validation.errors,
        warnings: validation.warnings,
      }
    }

    // Check version compatibility
    const versionCheck = this.checkVersion(data.version)
    if (!versionCheck.compatible) {
      return {
        success: false,
        errors: [versionCheck.message],
      }
    }

    // Migrate if necessary
    const migratedData = this.migrate(data)

    return {
      success: true,
      data: migratedData,
      warnings: validation.warnings,
    }
  }

  /**
   * Validate imported data
   */
  validate(data: any): ValidationResult {
    const errors: string[] = []
    const warnings: string[] = []

    // Check required fields
    if (!data.version) {
      errors.push("Missing required field: version")
    }

    if (!data.config) {
      errors.push("Missing required field: config")
    } else {
      // Validate config
      if (!data.config.version) {
        errors.push("Missing config.version")
      }

      if (!Array.isArray(data.config.animations)) {
        errors.push("config.animations must be an array")
      } else {
        // Validate each animation
        data.config.animations.forEach((anim: any, index: number) => {
          const animErrors = this.validateAnimation(anim)
          errors.push(...animErrors.map((e) => `Animation ${index}: ${e}`))
        })
      }
    }

    // Check sequences if present
    if (data.sequences && !Array.isArray(data.sequences)) {
      errors.push("sequences must be an array")
    }

    // Check camera paths if present
    if (data.cameraPaths && !Array.isArray(data.cameraPaths)) {
      errors.push("cameraPaths must be an array")
    }

    // Warnings for optional fields
    if (!data.exportDate) {
      warnings.push("Missing exportDate metadata")
    }

    return {
      valid: errors.length === 0,
      errors,
      warnings,
    }
  }

  /**
   * Validate individual animation
   */
  private validateAnimation(anim: any): string[] {
    const errors: string[] = []

    if (!anim.id) errors.push("Missing id")
    if (!anim.name) errors.push("Missing name")
    if (!anim.type) errors.push("Missing type")
    if (anim.enabled === undefined) errors.push("Missing enabled field")
    if (!anim.easing) errors.push("Missing easing")
    if (!anim.trigger) errors.push("Missing trigger")
    if (!Array.isArray(anim.targets)) errors.push("Missing or invalid targets")
    if (!Array.isArray(anim.keyframes)) errors.push("Missing or invalid keyframes")

    // Validate keyframes
    if (Array.isArray(anim.keyframes)) {
      anim.keyframes.forEach((kf: any, index: number) => {
        if (kf.progress === undefined) {
          errors.push(`Keyframe ${index}: missing progress`)
        }
        if (!kf.values) {
          errors.push(`Keyframe ${index}: missing values`)
        }
      })
    }

    return errors
  }

  /**
   * Check version compatibility
   */
  private checkVersion(version: string): { compatible: boolean; message: string } {
    if (!version) {
      return {
        compatible: false,
        message: "Version not specified",
      }
    }

    if (!this.supportedVersions.includes(version)) {
      return {
        compatible: false,
        message: `Unsupported version: ${version}. Supported versions: ${this.supportedVersions.join(", ")}`,
      }
    }

    return {
      compatible: true,
      message: "Version compatible",
    }
  }

  /**
   * Migrate data to current version
   */
  private migrate(data: any): ExportedData {
    // If already on latest version, return as-is
    if (data.version === "2.0.0" || data.version === "2.0") {
      return data as ExportedData
    }

    // Migrate from v1.0 to v2.0
    if (data.version === "1.0") {
      return this.migrateV1ToV2(data)
    }

    return data as ExportedData
  }

  /**
   * Migrate from v1.0 to v2.0
   */
  private migrateV1ToV2(data: any): ExportedData {
    console.log("[ImportManager] Migrating from v1.0 to v2.0")

    const migratedConfig: AnimationConfigV2 = {
      version: "2.0",
      animations: data.config.animations || [],
      globalSettings: data.config.globalSettings || {
        defaultEasing: "easeInOut",
        defaultDuration: 1000,
      },
    }

    return {
      version: "2.0.0",
      exportDate: data.exportDate || new Date().toISOString(),
      config: migratedConfig,
      sequences: data.sequences,
      cameraPaths: data.cameraPaths,
      metadata: data.metadata,
    }
  }

  /**
   * Merge imported data with existing configuration
   */
  mergeConfigs(
    existing: AnimationConfigV2,
    imported: AnimationConfigV2,
    strategy: MergeStrategy = "merge"
  ): AnimationConfigV2 {
    switch (strategy) {
      case "replace":
        return imported

      case "skip-duplicates":
        return this.mergeSkipDuplicates(existing, imported)

      case "merge":
      default:
        return this.mergeAll(existing, imported)
    }
  }

  /**
   * Merge all animations
   */
  private mergeAll(existing: AnimationConfigV2, imported: AnimationConfigV2): AnimationConfigV2 {
    return {
      ...existing,
      animations: [...existing.animations, ...imported.animations],
      globalSettings: {
        ...existing.globalSettings,
        ...imported.globalSettings,
      },
    }
  }

  /**
   * Merge while skipping duplicates
   */
  private mergeSkipDuplicates(
    existing: AnimationConfigV2,
    imported: AnimationConfigV2
  ): AnimationConfigV2 {
    const existingIds = new Set(existing.animations.map((a) => a.id))

    const newAnimations = imported.animations.filter((a) => !existingIds.has(a.id))

    return {
      ...existing,
      animations: [...existing.animations, ...newAnimations],
      globalSettings: {
        ...existing.globalSettings,
        ...imported.globalSettings,
      },
    }
  }

  /**
   * Extract animations from imported data
   */
  extractAnimations(data: ExportedData): Animation[] {
    return data.config.animations || []
  }

  /**
   * Extract sequences from imported data
   */
  extractSequences(data: ExportedData): Sequence[] {
    return data.sequences || []
  }

  /**
   * Extract camera paths from imported data
   */
  extractCameraPaths(data: ExportedData): CameraPath[] {
    return data.cameraPaths || []
  }

  /**
   * Validate file before import
   */
  async validateFile(file: File): Promise<ValidationResult> {
    try {
      const text = await file.text()
      const data = JSON.parse(text)
      return this.validate(data)
    } catch (error) {
      return {
        valid: false,
        errors: [`Invalid file: ${(error as Error).message}`],
        warnings: [],
      }
    }
  }

  /**
   * Get import preview
   */
  async getImportPreview(jsonString: string): Promise<{
    animations: number
    sequences: number
    cameraPaths: number
    version: string
    exportDate?: string
  }> {
    try {
      const data = JSON.parse(jsonString)

      return {
        animations: data.config?.animations?.length || 0,
        sequences: data.sequences?.length || 0,
        cameraPaths: data.cameraPaths?.length || 0,
        version: data.version || "unknown",
        exportDate: data.exportDate,
      }
    } catch {
      return {
        animations: 0,
        sequences: 0,
        cameraPaths: 0,
        version: "unknown",
      }
    }
  }

  /**
   * Repair common issues
   */
  repair(data: any): { repaired: boolean; data: any; fixes: string[] } {
    const fixes: string[] = []
    let repaired = false

    // Add missing version
    if (!data.version) {
      data.version = "2.0.0"
      fixes.push("Added missing version")
      repaired = true
    }

    // Add missing exportDate
    if (!data.exportDate) {
      data.exportDate = new Date().toISOString()
      fixes.push("Added export date")
      repaired = true
    }

    // Fix animations
    if (data.config?.animations) {
      data.config.animations = data.config.animations.map((anim: any, index: number) => {
        const fixed = { ...anim }

        if (!fixed.id) {
          fixed.id = `animation-${index}`
          fixes.push(`Added missing ID to animation ${index}`)
          repaired = true
        }

        if (!fixed.name) {
          fixed.name = `Animation ${index}`
          fixes.push(`Added missing name to animation ${index}`)
          repaired = true
        }

        if (fixed.enabled === undefined) {
          fixed.enabled = true
          fixes.push(`Added missing enabled field to animation ${index}`)
          repaired = true
        }

        return fixed
      })
    }

    return { repaired, data, fixes }
  }
}
