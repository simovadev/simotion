/**
 * Export Manager
 *
 * Handles exporting animation configurations to various formats
 * including JSON, minified JSON, and JavaScript modules.
 */

import { AnimationConfigV2, Animation } from "../types/animation-v2"
import { CameraPath } from "./camera-path"
import { Sequence } from "./sequence-manager"

// ============================================================================
// Types
// ============================================================================

export type ExportFormat = "json" | "json-minified" | "javascript" | "typescript"

export interface ExportOptions {
  format: ExportFormat
  includeMetadata?: boolean
  prettify?: boolean
  moduleName?: string
  exportType?: "default" | "named"
}

export interface ExportedData {
  version: string
  exportDate: string
  config: AnimationConfigV2
  sequences?: Sequence[]
  cameraPaths?: CameraPath[]
  metadata?: {
    author?: string
    description?: string
    tags?: string[]
  }
}

// ============================================================================
// Export Manager
// ============================================================================

export class ExportManager {
  private version = "2.0.0"

  /**
   * Export animation configuration
   */
  export(
    config: AnimationConfigV2,
    options: ExportOptions = { format: "json" },
    sequences?: Sequence[],
    cameraPaths?: CameraPath[]
  ): string {
    const data: ExportedData = {
      version: this.version,
      exportDate: new Date().toISOString(),
      config,
      sequences,
      cameraPaths,
    }

    if (options.includeMetadata) {
      data.metadata = {
        author: "Animation Engine v2",
        description: "Exported animation configuration",
        tags: [],
      }
    }

    switch (options.format) {
      case "json":
        return this.exportJSON(data, options.prettify !== false)

      case "json-minified":
        return this.exportJSON(data, false)

      case "javascript":
        return this.exportJavaScript(data, options)

      case "typescript":
        return this.exportTypeScript(data, options)

      default:
        throw new Error(`Unsupported export format: ${options.format}`)
    }
  }

  /**
   * Export single animation
   */
  exportAnimation(animation: Animation, format: ExportFormat = "json"): string {
    const config: AnimationConfigV2 = {
      version: "2.0",
      animations: [animation],
      globalSettings: {
        defaultEasing: "easeInOut",
        defaultDuration: 1000,
      },
    }

    return this.export(config, { format })
  }

  /**
   * Export multiple animations
   */
  exportAnimations(animations: Animation[], format: ExportFormat = "json"): string {
    const config: AnimationConfigV2 = {
      version: "2.0",
      animations,
      globalSettings: {
        defaultEasing: "easeInOut",
        defaultDuration: 1000,
      },
    }

    return this.export(config, { format })
  }

  /**
   * Export sequence
   */
  exportSequence(sequence: Sequence, format: ExportFormat = "json"): string {
    const data = {
      version: this.version,
      exportDate: new Date().toISOString(),
      sequences: [sequence],
    }

    return this.exportJSON(data, format === "json")
  }

  /**
   * Export camera path
   */
  exportCameraPath(path: CameraPath, format: ExportFormat = "json"): string {
    const data = {
      version: this.version,
      exportDate: new Date().toISOString(),
      cameraPaths: [path],
    }

    return this.exportJSON(data, format === "json")
  }

  /**
   * Export to JSON
   */
  private exportJSON(data: any, prettify: boolean): string {
    return JSON.stringify(data, null, prettify ? 2 : 0)
  }

  /**
   * Export to JavaScript module
   */
  private exportJavaScript(data: ExportedData, options: ExportOptions): string {
    const json = JSON.stringify(data, null, 2)
    const moduleName = options.moduleName || "animationConfig"
    const exportStatement =
      options.exportType === "named"
        ? `export const ${moduleName} = ${json};`
        : `export default ${json};`

    return `/**
 * Animation Configuration
 * Generated: ${data.exportDate}
 * Version: ${data.version}
 */

${exportStatement}
`
  }

  /**
   * Export to TypeScript module
   */
  private exportTypeScript(data: ExportedData, options: ExportOptions): string {
    const json = JSON.stringify(data, null, 2)
    const moduleName = options.moduleName || "animationConfig"
    const exportStatement =
      options.exportType === "named"
        ? `export const ${moduleName}: ExportedData = ${json};`
        : `export default ${json} as ExportedData;`

    return `/**
 * Animation Configuration
 * Generated: ${data.exportDate}
 * Version: ${data.version}
 */

import { AnimationConfigV2 } from './types/animation-v2';
import { Sequence } from './engine/sequence-manager';
import { CameraPath } from './engine/camera-path';

export interface ExportedData {
  version: string;
  exportDate: string;
  config: AnimationConfigV2;
  sequences?: Sequence[];
  cameraPaths?: CameraPath[];
  metadata?: {
    author?: string;
    description?: string;
    tags?: string[];
  };
}

${exportStatement}
`
  }

  /**
   * Create a downloadable file
   */
  createDownloadFile(content: string, filename: string): void {
    const blob = new Blob([content], { type: "application/json" })
    const url = URL.createObjectURL(blob)
    const link = document.createElement("a")
    link.href = url
    link.download = filename
    document.body.appendChild(link)
    link.click()
    document.body.removeChild(link)
    URL.revokeObjectURL(url)
  }

  /**
   * Export and download animation config
   */
  exportAndDownload(
    config: AnimationConfigV2,
    filename: string = "animation-config.json",
    options: ExportOptions = { format: "json" },
    sequences?: Sequence[],
    cameraPaths?: CameraPath[]
  ): void {
    const content = this.export(config, options, sequences, cameraPaths)

    // Determine file extension
    let ext = ".json"
    if (options.format === "javascript") ext = ".js"
    if (options.format === "typescript") ext = ".ts"

    const fullFilename = filename.endsWith(ext) ? filename : `${filename}${ext}`

    this.createDownloadFile(content, fullFilename)
  }

  /**
   * Copy to clipboard
   */
  async copyToClipboard(content: string): Promise<void> {
    try {
      await navigator.clipboard.writeText(content)
      console.log("[ExportManager] Copied to clipboard")
    } catch (error) {
      console.error("[ExportManager] Failed to copy to clipboard:", error)
      throw error
    }
  }

  /**
   * Get export file size
   */
  getExportSize(content: string): { bytes: number; kb: number; mb: number } {
    const bytes = new Blob([content]).size
    return {
      bytes,
      kb: bytes / 1024,
      mb: bytes / (1024 * 1024),
    }
  }

  /**
   * Create template from animation
   */
  createTemplate(
    animation: Animation,
    templateName: string,
    description: string,
    category: string
  ): string {
    const template = {
      version: this.version,
      templateName,
      description,
      category,
      exportDate: new Date().toISOString(),
      animation: {
        ...animation,
        id: "{{ID}}",
        name: "{{NAME}}",
      },
      variables: this.extractVariables(animation),
    }

    return JSON.stringify(template, null, 2)
  }

  /**
   * Extract variables from animation for templating
   */
  private extractVariables(animation: Animation): string[] {
    const variables: Set<string> = new Set()

    // Extract from targets
    animation.targets.forEach((target) => {
      if (target.type === "html" && target.selector) {
        variables.add("selector")
      }
      if (target.type === "product3d" && target.productId) {
        variables.add("productId")
      }
      if (target.type === "light3d" && target.lightId) {
        variables.add("lightId")
      }
    })

    // Extract from trigger
    if (animation.trigger.type === "event") {
      variables.add("eventName")
    }

    return Array.from(variables)
  }
}
