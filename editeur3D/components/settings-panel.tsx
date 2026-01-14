"use client"

import { useState, useEffect } from "react"
import { Button } from "@/components/ui/button"
import { Input } from "@/components/ui/input"
import { Label } from "@/components/ui/label"
import { Textarea } from "@/components/ui/textarea"
import { Card } from "@/components/ui/card"
import { Tabs, TabsContent, TabsList, TabsTrigger } from "@/components/ui/tabs"
import { Switch } from "@/components/ui/switch"
import {
  Plus,
  Trash2,
  RefreshCw,
  Download,
  Upload,
  Settings as SettingsIcon,
  FolderOpen,
  FileCode,
  X
} from "lucide-react"
import type { AnimationConfig, Model3DConfig, TextSection } from "./animation-editor"

interface SettingsPanelProps {
  config: AnimationConfig
  onConfigChange: (config: AnimationConfig) => void
}

export function SettingsPanel({ config, onConfigChange }: SettingsPanelProps) {
  const [modelsPath, setModelsPath] = useState(config.settings.modelsPath)
  const [projectName, setProjectName] = useState(config.settings.projectName)
  const [projectDescription, setProjectDescription] = useState(config.settings.projectDescription)
  const [isScanning, setIsScanning] = useState(false)

  // New model form
  const [newModelName, setNewModelName] = useState("")
  const [newModelUrl, setNewModelUrl] = useState("")

  // Auto-scan models on mount if no models are configured
  useEffect(() => {
    if (config.settings.availableModels.length === 0) {
      console.log("[SettingsPanel] No models found, auto-scanning...")
      handleScanModels()
    }
  }, []) // Run once on mount

  const handleScanModels = async () => {
    setIsScanning(true)
    try {
      // Call Laravel API to scan models
      // Remove /editeur prefix from path as Laravel serves from root
      const cleanPath = modelsPath.replace(/^\/editeur/, '')
      const response = await fetch(`/api/scan-models?path=${encodeURIComponent(cleanPath)}`)

      if (!response.ok) {
        throw new Error(`HTTP error! status: ${response.status}`)
      }

      const models = await response.json()

      // Auto-add all scanned models as products if no products exist yet
      const newProducts = { ...config.products };
      let addedCount = 0;

      if (Object.keys(newProducts).length === 0) {
        // No products exist, add all scanned models
        models.forEach((model: Model3DConfig, index: number) => {
          const productId = `product-${model.id}`;
          if (!newProducts[productId]) {
            // Position objects in front of camera (camera is at [0, 8, 55])
            // Spread them horizontally with spacing
            const spacing = 8; // Space between objects
            const xPosition = (index - (models.length - 1) / 2) * spacing;

            newProducts[productId] = {
              name: model.name,
              modelUrl: model.url,
              visible: true,
              doubleSided: true,
              keyframes: [
                {
                  id: `${productId}-kf-1`,
                  scrollPosition: 0,
                  position: { x: xPosition, y: 0, z: 0 }, // Spread horizontally in front of camera
                  rotation: { x: 0, y: 0, z: 0 },
                  scale: 1,
                  opacity: 1,
                }
              ]
            };
            addedCount++;
          }
        });
      }

      onConfigChange({
        ...config,
        products: newProducts,
        settings: {
          ...config.settings,
          modelsPath,
          availableModels: models,
        }
      })

      if (addedCount > 0) {
        alert(`${models.length} modèle(s) trouvé(s) et ${addedCount} ajouté(s) automatiquement comme produits !`)
      } else {
        alert(`${models.length} modèle(s) trouvé(s) !`)
      }
    } catch (error) {
      console.error("Error scanning models:", error)
      alert("Erreur lors du scan des modèles. Assurez-vous que le chemin est correct et que le serveur Laravel est démarré.")
    } finally {
      setIsScanning(false)
    }
  }

  const handleAddModel = () => {
    if (!newModelName || !newModelUrl) {
      alert("Veuillez remplir tous les champs")
      return
    }

    const newModel: Model3DConfig = {
      id: `model-${Date.now()}`,
      name: newModelName,
      url: newModelUrl,
    }

    onConfigChange({
      ...config,
      settings: {
        ...config.settings,
        availableModels: [...config.settings.availableModels, newModel],
      }
    })

    setNewModelName("")
    setNewModelUrl("")
  }

  const handleRemoveModel = (modelId: string) => {
    onConfigChange({
      ...config,
      settings: {
        ...config.settings,
        availableModels: config.settings.availableModels.filter(m => m.id !== modelId),
      }
    })
  }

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
              scrollPosition: 0,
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

  return (
    <div className="h-full bg-background border-l border-border overflow-y-auto">
      <div className="p-4 border-b border-border flex items-center justify-between sticky top-0 bg-background z-10">
        <div className="flex items-center gap-2">
          <SettingsIcon className="w-5 h-5" />
          <h2 className="text-lg font-semibold">Paramètres du projet</h2>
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

      <Tabs defaultValue="project" className="w-full">
        <TabsList className="w-full grid grid-cols-2 p-1">
          <TabsTrigger value="project">Projet</TabsTrigger>
          <TabsTrigger value="models">Modèles 3D</TabsTrigger>
        </TabsList>

        {/* Project Tab */}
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
                  rows={3}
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
            </div>
          </Card>

          <Card className="p-4">
            <h3 className="font-semibold mb-4">Chemin des modèles 3D</h3>

            <div className="space-y-4">
              <div>
                <Label htmlFor="modelsPath">Dossier parent des modèles</Label>
                <div className="flex gap-2">
                  <Input
                    id="modelsPath"
                    value={modelsPath}
                    onChange={(e) => setModelsPath(e.target.value)}
                    placeholder="/models"
                  />
                  <Button
                    onClick={handleScanModels}
                    disabled={isScanning}
                  >
                    {isScanning ? (
                      <RefreshCw className="w-4 h-4 animate-spin" />
                    ) : (
                      <FolderOpen className="w-4 h-4" />
                    )}
                  </Button>
                </div>
                <p className="text-xs text-muted-foreground mt-2">
                  Le système scannera ce dossier pour détecter tous les fichiers .glb et .gltf
                </p>
              </div>
            </div>
          </Card>
        </TabsContent>

        {/* Models Tab */}
        <TabsContent value="models" className="p-4 space-y-4">
          <Card className="p-4">
            <h3 className="font-semibold mb-4">Ajouter un modèle manuellement</h3>

            <div className="space-y-4">
              <div>
                <Label htmlFor="newModelName">Nom du modèle</Label>
                <Input
                  id="newModelName"
                  value={newModelName}
                  onChange={(e) => setNewModelName(e.target.value)}
                  placeholder="Mon Produit"
                />
              </div>

              <div>
                <Label htmlFor="newModelUrl">URL du fichier .glb/.gltf</Label>
                <Input
                  id="newModelUrl"
                  value={newModelUrl}
                  onChange={(e) => setNewModelUrl(e.target.value)}
                  placeholder="/models/mon-produit.glb"
                />
              </div>

              <Button onClick={handleAddModel} className="w-full">
                <Plus className="w-4 h-4 mr-2" />
                Ajouter le modèle
              </Button>
            </div>
          </Card>

          <div className="space-y-2">
            <h3 className="font-semibold">Modèles disponibles ({config.settings.availableModels.length})</h3>

            {config.settings.availableModels.map((model) => (
              <Card key={model.id} className="p-3">
                <div className="flex items-start justify-between">
                  <div className="flex-1">
                    <p className="font-medium">{model.name}</p>
                    <p className="text-xs text-muted-foreground truncate">{model.url}</p>
                  </div>
                  <div className="flex gap-1">
                    <Button
                      size="sm"
                      variant="outline"
                      onClick={() => handleAddProduct(model)}
                    >
                      <Plus className="w-3 h-3" />
                    </Button>
                    <Button
                      size="sm"
                      variant="ghost"
                      onClick={() => handleRemoveModel(model.id)}
                    >
                      <Trash2 className="w-3 h-3" />
                    </Button>
                  </div>
                </div>
              </Card>
            ))}

            {config.settings.availableModels.length === 0 && (
              <Card className="p-8 text-center">
                <FileCode className="w-12 h-12 mx-auto mb-4 text-muted-foreground" />
                <p className="text-sm text-muted-foreground">
                  Aucun modèle disponible. Ajoutez-en un manuellement ou scannez un dossier.
                </p>
              </Card>
            )}
          </div>
        </TabsContent>

        {/* Sections HTML Tab */}
      </Tabs>
    </div>
  )
}
