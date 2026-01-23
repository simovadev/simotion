"use client"

import { useState } from "react"
import { Button } from "@/components/ui/button"
import { Input } from "@/components/ui/input"
import { Label } from "@/components/ui/label"
import { Textarea } from "@/components/ui/textarea"
import { Card } from "@/components/ui/card"
import { Tabs, TabsContent, TabsList, TabsTrigger } from "@/components/ui/tabs"
import { Switch } from "@/components/ui/switch"
import {
  Download,
  Upload,
  Settings as SettingsIcon,
  Copy,
  Check,
  Rocket,
  Code
} from "lucide-react"
import type { AnimationConfig, Model3DConfig } from "./animation-editor"
import {
  Select,
  SelectContent,
  SelectItem,
  SelectTrigger,
  SelectValue,
} from "@/components/ui/select"
import { ModelDropzone } from "./model-dropzone"
import { CachedModel } from "@/lib/model-cache"

interface SettingsPanelProps {
  config: AnimationConfig
  onConfigChange: (config: AnimationConfig) => void
  simotionEnabled?: boolean
  onSimotionEnabledChange?: (enabled: boolean) => void
  showEnvironmentGizmo?: boolean
  onShowEnvironmentGizmoChange?: (show: boolean) => void
  showLightGizmos?: boolean
  onShowLightGizmosChange?: (show: boolean) => void
}

export function SettingsPanel({
  config,
  onConfigChange,
  simotionEnabled = false,
  onSimotionEnabledChange,
  showEnvironmentGizmo = false,
  onShowEnvironmentGizmoChange,
  showLightGizmos = false,
  onShowLightGizmosChange
}: SettingsPanelProps) {
  const [projectName, setProjectName] = useState(config.settings.projectName)
  const [projectDescription, setProjectDescription] = useState(config.settings.projectDescription)

  
  // Target URL for Simotion embed
  const [targetUrl, setTargetUrl] = useState(config.settings?.backgroundPageUrl || '')
  const [isLoadingPreview, setIsLoadingPreview] = useState(false)
  const [previewError, setPreviewError] = useState<string | null>(null)

  // Project ID for embed
  const [projectId, setProjectId] = useState<string | null>(null)
  const [embedCode, setEmbedCode] = useState<string | null>(null)
  const [copiedEmbed, setCopiedEmbed] = useState(false)

  
  
  const handleAddProduct = (model: Model3DConfig) => {
    const productId = `product-${Date.now()}`

    onConfigChange({
      ...config,
      products: {
        ...config.products,
        [productId]: {
          name: model.name,
          modelUrl: model.url,
          visible: true,
          keyframes: [
            {
              id: `${productId}-kf-1`,
              progress: 0,
              position: { x: 0, y: 0, z: 0 },
              rotation: { x: 0, y: 0, z: 0 },
              scale: 1,
              opacity: 1,
            }
          ]
        }
      }
    })
  }

  // Handler pour les modèles drag & drop depuis le cache IndexedDB
  const handleCachedModelSelected = (cachedModel: CachedModel) => {
    const newModel: Model3DConfig = {
      id: cachedModel.id,
      name: cachedModel.name,
      url: cachedModel.url, // Blob URL from IndexedDB
    }

    // Ajouter aux modèles disponibles
    const modelExists = config.settings.availableModels.some(m => m.id === cachedModel.id)
    if (!modelExists) {
      onConfigChange({
        ...config,
        settings: {
          ...config.settings,
          availableModels: [...config.settings.availableModels, newModel],
        }
      })
    }

    // Ajouter directement comme produit dans la scène
    handleAddProduct(newModel)
  }

  const handleCachedModelAdded = (cachedModel: CachedModel) => {
    console.log('[SettingsPanel] Model added to cache:', cachedModel.name)
    // Ajouter automatiquement aux modèles disponibles
    const newModel: Model3DConfig = {
      id: cachedModel.id,
      name: cachedModel.name,
      url: cachedModel.url,
    }

    onConfigChange({
      ...config,
      settings: {
        ...config.settings,
        availableModels: [...config.settings.availableModels, newModel],
      }
    })
  }


  const handleExportConfig = () => {
    const dataStr = JSON.stringify(config, null, 2)
    const dataBlob = new Blob([dataStr], { type: 'application/json' })
    const url = URL.createObjectURL(dataBlob)
    const link = document.createElement('a')
    link.href = url
    link.download = `${projectName.replace(/\s+/g, '-').toLowerCase()}-config.json`
    link.click()
    URL.revokeObjectURL(url)
  }

  const handleImportConfig = (event: React.ChangeEvent<HTMLInputElement>) => {
    const file = event.target.files?.[0]
    if (!file) return

    const reader = new FileReader()
    reader.onload = (e) => {
      try {
        const importedConfig = JSON.parse(e.target?.result as string)
        onConfigChange(importedConfig)
        alert("Configuration importée avec succès!")
      } catch (error) {
        alert("Erreur lors de l'import de la configuration")
        console.error(error)
      }
    }
    reader.readAsText(file)
  }

  // Load preview site in iframe
  const handleLoadPreview = async () => {
    if (!targetUrl) return

    setIsLoadingPreview(true)
    setPreviewError(null)

    try {
      console.log('[SettingsPanel] Loading preview for:', targetUrl)

      // Update config with the target URL
      onConfigChange({
        ...config,
        settings: {
          ...config.settings,
          backgroundPageUrl: targetUrl,
        }
      })

    } catch (error) {
      console.error('[SettingsPanel] Error loading preview:', error)
      setPreviewError(error instanceof Error ? error.message : 'Erreur de chargement')
    } finally {
      setIsLoadingPreview(false)
    }
  }

  // Create/Save project and get embed code
  const handleSaveProject = async () => {
    try {
      // Convert config to Simotion format
      const simotionConfig = {
        settings: {
          projectName: config.settings.projectName,
          projectDescription: config.settings.projectDescription,
          targetUrl: targetUrl,
        },
        htmlAnimations: config.htmlElements.map(el => ({
          selector: el.selector,
          keyframes: el.keyframes.map(kf => ({
            progress: kf.progress,
            styles: {
              transform: `translate(${kf.positionX}%, ${kf.positionY}%) scale(${kf.scale}) rotate(${kf.rotation2D}deg)`,
              opacity: kf.opacity,
              width: kf.width === 'auto' ? 'auto' : `${kf.width}px`,
              height: kf.height === 'auto' ? 'auto' : `${kf.height}px`,
              transformOrigin: kf.transformOrigin,
            }
          }))
        })),
        model3d: {
          enabled: Object.keys(config.products).length > 0,
          // Get first product's model URL if exists
          modelPath: Object.values(config.products)[0]?.modelUrl || null,
          keyframes: Object.values(config.products)[0]?.keyframes.map(kf => ({
            progress: kf.progress,
            styles: {
              positionX: kf.position.x,
              positionY: kf.position.y,
              positionZ: kf.position.z,
              rotationX: kf.rotation.x,
              rotationY: kf.rotation.y,
              rotationZ: kf.rotation.z,
              scale: kf.scale,
            }
          })) || [],
          zIndex: 10,
        }
      }

      let response;

      if (projectId) {
        // Update existing project
        response = await fetch(`/api/simotion/projects/${projectId}`, {
          method: 'PUT',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(simotionConfig)
        })
      } else {
        // Create new project
        response = await fetch('/api/simotion/projects', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({
            name: config.settings.projectName,
            description: config.settings.projectDescription,
            targetUrl: targetUrl,
          })
        })
      }

      if (!response.ok) {
        throw new Error(`HTTP ${response.status}`)
      }

      const data = await response.json()

      if (!projectId) {
        setProjectId(data.projectId)
      }

      // Save animations
      if (data.projectId || projectId) {
        const animResponse = await fetch(`/api/simotion/projects/${data.projectId || projectId}/animations`, {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ htmlAnimations: simotionConfig.htmlAnimations })
        })

        if (!animResponse.ok) {
          console.warn('Failed to save animations')
        }
      }

      setEmbedCode(data.embedCode || `<script src="/simotion/simotion-embed.js" data-project="${data.projectId || projectId}"></script>`)

      alert('Projet sauvegardé ! Le code embed est disponible.')

    } catch (error) {
      console.error('[SettingsPanel] Error saving project:', error)
      alert('Erreur lors de la sauvegarde du projet')
    }
  }

  // Copy embed code
  const handleCopyEmbed = () => {
    if (!embedCode) return

    navigator.clipboard.writeText(embedCode)
    setCopiedEmbed(true)
    setTimeout(() => setCopiedEmbed(false), 2000)
  }

  return (
    <div className="h-full bg-transparent border-l border-white/20 overflow-y-auto">
      <div className="p-4 border-b border-white/20 flex items-center justify-between sticky top-0 backdrop-blur-xl bg-white/[0.03] z-10">
        <div className="flex items-center gap-2">
          <SettingsIcon className="w-5 h-5" />
          <h2 className="text-lg font-semibold">Simotion</h2>
        </div>
        <div className="flex gap-2">
          <Button variant="outline" size="sm" onClick={handleExportConfig}>
            <Download className="w-4 h-4 mr-2" />
            Exporter
          </Button>
          <div className="relative">
            <input
              type="file"
              accept=".json"
              id="import-config-input"
              className="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10"
              onChange={handleImportConfig}
            />
            <Button variant="outline" size="sm" className="pointer-events-none">
              <Upload className="w-4 h-4 mr-2" />
              Importer
            </Button>
          </div>
        </div>
      </div>

      <div suppressHydrationWarning>
      <Tabs defaultValue="project" className="w-full">
        <TabsList className="w-full grid grid-cols-2 p-1">
          <TabsTrigger value="project">Projet</TabsTrigger>
          <TabsTrigger value="models">Modèles 3D</TabsTrigger>
        </TabsList>

        {/* Project Info Tab */}
        <TabsContent value="project" className="p-4 space-y-4">
          <Card className="p-4">
            <h3 className="font-semibold mb-4">Informations du projet</h3>

            <div className="space-y-4">
              <div>
                <Label htmlFor="projectName">Nom du projet</Label>
                <Input
                  id="projectName"
                  value={projectName}
                  onChange={(e) => setProjectName(e.target.value)}
                  onBlur={() => onConfigChange({
                    ...config,
                    settings: { ...config.settings, projectName }
                  })}
                />
              </div>

              <div>
                <Label htmlFor="projectDescription">Description</Label>
                <Textarea
                  id="projectDescription"
                  value={projectDescription}
                  onChange={(e) => setProjectDescription(e.target.value)}
                  onBlur={() => onConfigChange({
                    ...config,
                    settings: { ...config.settings, projectDescription }
                  })}
                  rows={2}
                />
              </div>
            </div>
          </Card>


          <Card className="p-4">
            <h3 className="font-semibold mb-4">Rendu 3D</h3>

            <div className="space-y-4">
              <div className="flex items-center justify-between">
                <div>
                  <Label htmlFor="showGround">Afficher le sol</Label>
                  <p className="text-xs text-muted-foreground">Plan au sol avec ombres</p>
                </div>
                <Switch
                  id="showGround"
                  checked={config.settings?.showGround ?? false}
                  onCheckedChange={(checked) => onConfigChange({
                    ...config,
                    settings: { ...config.settings, showGround: checked }
                  })}
                />
              </div>

              <div className="flex items-center justify-between">
                <div>
                  <Label htmlFor="useEnvironmentLighting">Éclairage d'environnement</Label>
                  <p className="text-xs text-muted-foreground">HDRI studio pour éclairage ambient</p>
                </div>
                <Switch
                  id="useEnvironmentLighting"
                  checked={config.settings?.useEnvironmentLighting ?? false}
                  onCheckedChange={(checked) => onConfigChange({
                    ...config,
                    settings: { ...config.settings, useEnvironmentLighting: checked }
                  })}
                />
              </div>

              <div className="flex items-center justify-between">
                <div>
                  <Label htmlFor="showEnvironmentGizmo">Gizmo d'environnement 3D</Label>
                  <p className="text-xs text-muted-foreground">Grille et axes XYZ dans la scène</p>
                </div>
                <Switch
                  id="showEnvironmentGizmo"
                  checked={showEnvironmentGizmo}
                  onCheckedChange={(checked) => onShowEnvironmentGizmoChange?.(checked)}
                />
              </div>

              <div className="flex items-center justify-between">
                <div>
                  <Label htmlFor="showLightGizmos">Gizmos de lumière</Label>
                  <p className="text-xs text-muted-foreground">Afficher les indicateurs visuels des lumières</p>
                </div>
                <Switch
                  id="showLightGizmos"
                  checked={showLightGizmos}
                  onCheckedChange={(checked) => onShowLightGizmosChange?.(checked)}
                />
              </div>

              {/* Skybox Image Import */}
              <div className="space-y-2 border-t pt-3">
                <Label htmlFor="skyboxImage">Skybox (Image PNG/JPG)</Label>
                <p className="text-xs text-muted-foreground mb-2">Image d'arrière-plan 360° ou panoramique</p>
                <div className="flex items-center gap-2">
                  <input
                    id="skyboxImage"
                    type="file"
                    accept="image/png,image/jpeg,image/jpg"
                    className="hidden"
                    onChange={(e) => {
                      const file = e.target.files?.[0]
                      if (!file) return

                      // Create image to get dimensions and optimize if needed
                      const img = new Image()
                      img.onload = () => {
                        const canvas = document.createElement('canvas')
                        const ctx = canvas.getContext('2d')
                        if (!ctx) return

                        // Keep original size if <= 4096px, otherwise scale down proportionally
                        const maxSize = 4096
                        let width = img.width
                        let height = img.height

                        if (width > maxSize || height > maxSize) {
                          if (width > height) {
                            height = (height / width) * maxSize
                            width = maxSize
                          } else {
                            width = (width / height) * maxSize
                            height = maxSize
                          }
                        }

                        canvas.width = width
                        canvas.height = height

                        // Use high-quality image rendering
                        ctx.imageSmoothingEnabled = true
                        ctx.imageSmoothingQuality = 'high'
                        ctx.drawImage(img, 0, 0, width, height)

                        // Export as PNG for maximum quality (no JPEG compression artifacts)
                        const base64 = canvas.toDataURL('image/png', 1.0)

                        onConfigChange({
                          ...config,
                          settings: { ...config.settings, skyboxImage: base64 }
                        })

                        console.log(`[Skybox] Loaded ${width}x${height}px (original: ${img.width}x${img.height}px)`)
                      }

                      const reader = new FileReader()
                      reader.onload = (event) => {
                        img.src = event.target?.result as string
                      }
                      reader.readAsDataURL(file)
                    }}
                  />
                  <Button
                    variant="outline"
                    size="sm"
                    onClick={() => document.getElementById('skyboxImage')?.click()}
                  >
                    {config.settings?.skyboxImage ? 'Changer' : 'Importer'} Skybox
                  </Button>
                  {config.settings?.skyboxImage && (
                    <Button
                      variant="ghost"
                      size="sm"
                      onClick={() => onConfigChange({
                        ...config,
                        settings: { ...config.settings, skyboxImage: undefined }
                      })}
                    >
                      Supprimer
                    </Button>
                  )}
                </div>
                {config.settings?.skyboxImage && (
                  <p className="text-xs text-green-600">✓ Skybox chargée</p>
                )}
              </div>
            </div>
          </Card>
        </TabsContent>

        {/* Embed Code Tab */}
        <TabsContent value="embed" className="p-4 space-y-4">
          <Card className="p-4 bg-gradient-to-br from-green-50 to-emerald-50 dark:from-green-950/30 dark:to-emerald-950/30 border-green-200 dark:border-green-800">
            <div className="flex items-start gap-3">
              <Rocket className="w-8 h-8 text-green-600 dark:text-green-400 mt-1" />
              <div>
                <h3 className="font-semibold text-green-700 dark:text-green-300">
                  Publiez vos animations
                </h3>
                <p className="text-sm text-green-600 dark:text-green-400 mt-1">
                  Sauvegardez votre projet et obtenez un code à coller dans votre site.
                </p>
              </div>
            </div>
          </Card>

          <Card className="p-4">
            <h3 className="font-semibold mb-4">Publier le projet</h3>

            <div className="space-y-4">
              <Button
                onClick={handleSaveProject}
                className="w-full bg-gradient-to-r from-violet-600 to-blue-600 hover:from-violet-700 hover:to-blue-700"
                disabled={!targetUrl}
              >
                <Rocket className="w-4 h-4 mr-2" />
                {projectId ? 'Mettre à jour le projet' : 'Créer le projet'}
              </Button>

              {!targetUrl && (
                <p className="text-xs text-muted-foreground text-center">
                  Configurez d'abord l'URL du site dans l'onglet "Site cible"
                </p>
              )}
            </div>
          </Card>

          {embedCode && (
            <Card className="p-4">
              <h3 className="font-semibold mb-4 flex items-center gap-2">
                <Code className="w-4 h-4" />
                Code Embed
              </h3>

              <div className="space-y-4">
                <div className="relative">
                  <pre className="p-3 bg-slate-900 text-green-400 rounded-md text-sm overflow-x-auto">
                    <code>{embedCode}</code>
                  </pre>
                  <Button
                    size="sm"
                    variant="secondary"
                    className="absolute top-2 right-2"
                    onClick={handleCopyEmbed}
                  >
                    {copiedEmbed ? (
                      <Check className="w-4 h-4 text-green-500" />
                    ) : (
                      <Copy className="w-4 h-4" />
                    )}
                  </Button>
                </div>

                <div className="p-3 bg-blue-50 dark:bg-blue-950/30 border border-blue-200 dark:border-blue-800 rounded-md">
                  <h4 className="font-medium text-blue-700 dark:text-blue-300 text-sm mb-2">
                    Comment utiliser ce code ?
                  </h4>
                  <ol className="text-xs text-blue-600 dark:text-blue-400 space-y-1 list-decimal list-inside">
                    <li>Copiez le code ci-dessus</li>
                    <li>Collez-le dans le &lt;head&gt; ou avant &lt;/body&gt; de votre site</li>
                    <li>Les animations seront automatiquement appliquées au scroll</li>
                  </ol>
                </div>
              </div>
            </Card>
          )}

          {!embedCode && projectId && (
            <Card className="p-4 text-center">
              <p className="text-sm text-muted-foreground">
                Cliquez sur "Mettre à jour le projet" pour générer le code embed
              </p>
            </Card>
          )}

          {!embedCode && !projectId && (
            <Card className="p-8 text-center">
              <Code className="w-12 h-12 mx-auto mb-4 text-muted-foreground" />
              <p className="text-sm text-muted-foreground">
                Créez un projet pour obtenir votre code embed personnalisé
              </p>
            </Card>
          )}
        </TabsContent>

        {/* Models Tab */}
        <TabsContent value="models" className="p-4 space-y-4">
          {/* Drag & Drop Zone pour uploader des modèles 3D */}
          <ModelDropzone
            onModelAdded={handleCachedModelAdded}
            onModelSelected={handleCachedModelSelected}
          />
        </TabsContent>
      </Tabs>
      </div>
    </div>
  )
}
