"use client"

import { useState } from "react"
import { Card } from "./ui/card"
import { Button } from "./ui/button"
import { Checkbox } from "./ui/checkbox"
import { Label } from "./ui/label"
import type { ExtractedModel } from "../lib/model-extractor"

export interface ImportConfig {
  convertToGLB: boolean
  optimizeTextures: boolean
}

interface ModelImportPreviewProps {
  extracted: ExtractedModel
  onConfirm: (config: ImportConfig) => void
  onCancel: () => void
}

/**
 * Format bytes to human-readable string
 */
function formatBytes(bytes: number): string {
  if (bytes === 0) return '0 B'
  const k = 1024
  const sizes = ['B', 'KB', 'MB', 'GB']
  const i = Math.floor(Math.log(bytes) / Math.log(k))
  return `${(bytes / Math.pow(k, i)).toFixed(2)} ${sizes[i]}`
}

/**
 * Get icon emoji based on model type
 */
function getModelIcon(type: string): string {
  const icons: Record<string, string> = {
    glb: '📦',
    gltf: '📦',
    obj: '🔷',
    fbx: '🔶',
    zip: '🗜️'
  }
  return icons[type.toLowerCase()] || '📄'
}

export function ModelImportPreview({ extracted, onConfirm, onCancel }: ModelImportPreviewProps) {
  const [convertToGLB, setConvertToGLB] = useState(true) // Always enabled to process transparency
  const [optimizeTextures, setOptimizeTextures] = useState(true)

  const handleConfirm = () => {
    onConfirm({
      convertToGLB,
      optimizeTextures
    })
  }

  return (
    <div className="fixed inset-0 bg-black/50 flex items-center justify-center z-[9999] p-4">
      <Card className="max-w-md w-full p-6 bg-white/10 backdrop-blur-xl border border-white/20 rounded-2xl shadow-2xl">
        <h3 className="text-xl font-bold text-white mb-4">
          Aperçu d'import
        </h3>

        <div className="space-y-4">
          {/* Model info */}
          <div className="flex items-start gap-3">
            <span className="text-4xl">{getModelIcon(extracted.metadata.originalFormat)}</span>
            <div className="flex-1">
              <p className="font-semibold text-white text-base">
                {extracted.metadata.name}
              </p>
              <p className="text-sm text-white/70">
                Format: {extracted.type.toUpperCase()}
                {' '}({formatBytes(extracted.metadata.size)})
              </p>
              {extracted.metadata.originalFormat === 'zip' && (
                <p className="text-xs text-white/50 mt-1">
                  Extrait depuis archive ZIP
                </p>
              )}
            </div>
          </div>

          {/* Textures info */}
          {extracted.textures.size > 0 && (
            <div className="flex items-center gap-2 text-sm text-white/80 bg-white/5 rounded-lg p-3">
              <span>📦</span>
              <span>{extracted.textures.size} texture{extracted.textures.size > 1 ? 's' : ''} détectée{extracted.textures.size > 1 ? 's' : ''}</span>
            </div>
          )}

          {/* Materials info */}
          {extracted.materials.size > 0 && (
            <div className="flex items-center gap-2 text-sm text-white/80 bg-white/5 rounded-lg p-3">
              <span>🎨</span>
              <span>{extracted.materials.size} fichier{extracted.materials.size > 1 ? 's' : ''} de matériaux</span>
            </div>
          )}

          {/* Options */}
          <div className="space-y-3 pt-2">
            <div className="flex items-start gap-2">
              <Checkbox
                id="convert-glb"
                checked={convertToGLB}
                onCheckedChange={(checked) => setConvertToGLB(checked as boolean)}
                className="mt-0.5"
              />
              <div className="flex-1">
                <Label htmlFor="convert-glb" className="text-sm font-medium text-white cursor-pointer">
                  {extracted.type === 'glb' ? 'Traiter le modèle (recommandé)' : 'Convertir en GLB (recommandé)'}
                </Label>
                <p className="text-xs text-white/50 mt-0.5">
                  {extracted.type === 'glb'
                    ? 'Applique transparence vitrages et optimisations'
                    : 'Format optimisé avec transparence et ressources intégrées'}
                </p>
              </div>
            </div>

            <div className="flex items-start gap-2">
              <Checkbox
                id="optimize-textures"
                checked={optimizeTextures}
                onCheckedChange={(checked) => setOptimizeTextures(checked as boolean)}
                className="mt-0.5"
              />
              <div className="flex-1">
                <Label htmlFor="optimize-textures" className="text-sm font-medium text-white cursor-pointer">
                  Optimiser les textures
                </Label>
                <p className="text-xs text-white/50 mt-0.5">
                  Améliore les performances en optimisant la taille des textures
                </p>
              </div>
            </div>
          </div>
        </div>

        {/* Actions */}
        <div className="flex gap-2 mt-6">
          <Button
            variant="outline"
            onClick={onCancel}
            className="flex-1 bg-white/10 border-white/20 text-white hover:bg-white/20"
          >
            Annuler
          </Button>
          <Button
            onClick={handleConfirm}
            className="flex-1 bg-gradient-to-r from-blue-500 to-purple-600 text-white border-0 hover:from-blue-600 hover:to-purple-700"
          >
            Importer
          </Button>
        </div>
      </Card>
    </div>
  )
}
