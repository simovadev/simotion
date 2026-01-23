'use client';

import { useState, useCallback, useEffect } from 'react';
import { Button } from '@/components/ui/button';
import { Card } from '@/components/ui/card';
import { Upload, Trash2, Box, Loader2 } from 'lucide-react';
import { modelCache, CachedModel } from '@/lib/model-cache';
import { extractModel, type ExtractedModel } from '@/lib/model-extractor';
import { convertToGLB } from '@/lib/model-converter';
import { ModelImportPreview, type ImportConfig } from './model-import-preview';

interface ModelDropzoneProps {
    onModelAdded?: (model: CachedModel) => void;
    onModelDeleted?: (modelId: string) => void;
    onModelSelected?: (model: CachedModel) => void;
}

export function ModelDropzone({ onModelAdded, onModelDeleted, onModelSelected }: ModelDropzoneProps) {
    const [isDragging, setIsDragging] = useState(false);
    const [models, setModels] = useState<CachedModel[]>([]);
    const [isLoading, setIsLoading] = useState(true);
    const [uploadProgress, setUploadProgress] = useState<string | null>(null);
    const [previewModel, setPreviewModel] = useState<ExtractedModel | null>(null);

    // Charger les modèles au montage
    useEffect(() => {
        loadModels();
    }, []);

    const loadModels = async () => {
        try {
            setIsLoading(true);
            const cachedModels = await modelCache.getAllModels();
            setModels(cachedModels);
        } catch (error) {
            console.error('[ModelDropzone] Failed to load models:', error);
        } finally {
            setIsLoading(false);
        }
    };

    const handleDragOver = useCallback((e: React.DragEvent) => {
        e.preventDefault();
        e.stopPropagation();
        setIsDragging(true);
    }, []);

    const handleDragLeave = useCallback((e: React.DragEvent) => {
        e.preventDefault();
        e.stopPropagation();
        setIsDragging(false);
    }, []);

    const handleDrop = useCallback(async (e: React.DragEvent) => {
        e.preventDefault();
        e.stopPropagation();
        setIsDragging(false);

        const files = Array.from(e.dataTransfer.files);
        const validExtensions = ['.glb', '.gltf', '.obj', '.fbx', '.zip'];

        for (const file of files) {
            const ext = '.' + file.name.split('.').pop()?.toLowerCase();

            if (!validExtensions.includes(ext)) {
                console.warn('[ModelDropzone] Invalid file type:', file.name);
                continue;
            }

            try {
                setUploadProgress(`Analyse de ${file.name}...`);

                // Extract model (handles ZIP automatically)
                const extracted = await extractModel(file);

                // Show preview
                setPreviewModel(extracted);
                setUploadProgress(null);

                // Only process one file at a time for preview
                break;
            } catch (error) {
                console.error('[ModelDropzone] Failed to extract model:', error);
                setUploadProgress(null);
            }
        }
    }, []);

    const handleFileInput = useCallback(async (e: React.ChangeEvent<HTMLInputElement>) => {
        const files = Array.from(e.target.files || []);

        for (const file of files) {
            try {
                setUploadProgress(`Analyse de ${file.name}...`);

                // Extract model (handles ZIP automatically)
                const extracted = await extractModel(file);

                // Show preview
                setPreviewModel(extracted);
                setUploadProgress(null);

                // Only process one file at a time for preview
                break;
            } catch (error) {
                console.error('[ModelDropzone] Failed to extract model:', error);
                setUploadProgress(null);
            }
        }

        e.target.value = '';
    }, []);

    const handleImportConfirm = useCallback(async (config: ImportConfig) => {
        if (!previewModel) return;

        try {
            setUploadProgress(`Import de ${previewModel.metadata.name}...`);

            let finalBlob: Blob = previewModel.mainFile instanceof Blob
                ? previewModel.mainFile
                : new Blob([previewModel.mainFile]);

            // Always process through converter to apply transparency and other optimizations
            if (config.convertToGLB || previewModel.type === 'glb') {
                setUploadProgress(previewModel.type === 'glb' ? 'Traitement du modèle...' : 'Conversion en GLB...');
                const result = await convertToGLB(previewModel);
                finalBlob = result.glb;
            }

            // Create final file
            const fileName = previewModel.metadata.name + (config.convertToGLB ? '.glb' : `.${previewModel.type}`);
            const finalFile = new File([finalBlob], fileName, { type: finalBlob.type });

            // Save to cache
            setUploadProgress(`Sauvegarde...`);
            const model = await modelCache.saveModel(finalFile);

            // Add textures to cache if any
            if (previewModel.textures.size > 0) {
                const textureFiles = Array.from(previewModel.textures.entries()).map(
                    ([name, blob]) => new File([blob], name, { type: blob.type })
                );
                await modelCache.addTextures(model.id, textureFiles);
            }

            // Update models list
            setModels(prev => [...prev, model]);
            onModelAdded?.(model);

            console.log('[ModelDropzone] Model imported successfully:', model.name);

            // Close preview
            setPreviewModel(null);
        } catch (error) {
            console.error('[ModelDropzone] Failed to import model:', error);
        } finally {
            setUploadProgress(null);
        }
    }, [previewModel, onModelAdded]);

    const handleImportCancel = useCallback(() => {
        setPreviewModel(null);
    }, []);

    const handleDelete = useCallback(async (modelId: string, e: React.MouseEvent) => {
        e.stopPropagation();
        try {
            await modelCache.deleteModel(modelId);
            setModels(prev => prev.filter(m => m.id !== modelId));
            onModelDeleted?.(modelId);
        } catch (error) {
            console.error('[ModelDropzone] Failed to delete model:', error);
        }
    }, [onModelDeleted]);

    const formatSize = (bytes: number): string => {
        if (bytes < 1024) return bytes + ' B';
        if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB';
        return (bytes / (1024 * 1024)).toFixed(1) + ' MB';
    };

    return (
        <div className="space-y-4">
            {/* Zone de Drop */}
            <Card
                className={`p-6 border-2 border-dashed transition-all cursor-pointer ${
                    isDragging
                        ? 'border-primary bg-primary/10'
                        : 'border-muted-foreground/25 hover:border-muted-foreground/50'
                }`}
                onDragOver={handleDragOver}
                onDragLeave={handleDragLeave}
                onDrop={handleDrop}
            >
                <div className="flex flex-col items-center gap-3 text-center">
                    <Upload className={`w-8 h-8 ${isDragging ? 'text-primary' : 'text-muted-foreground'}`} />

                    <div>
                        <p className="text-sm font-medium">
                            {isDragging ? 'Déposez ici' : 'Glissez-déposez vos modèles 3D'}
                        </p>
                        <p className="text-xs text-muted-foreground mt-1">
                            GLB, GLTF, OBJ, FBX, ZIP
                        </p>
                    </div>

                    <label>
                        <input
                            type="file"
                            accept=".glb,.gltf,.obj,.fbx,.zip"
                            multiple
                            onChange={handleFileInput}
                            className="hidden"
                        />
                        <Button variant="outline" size="sm" className="cursor-pointer" asChild>
                            <span>Parcourir</span>
                        </Button>
                    </label>

                    {uploadProgress && (
                        <div className="flex items-center gap-2 text-xs text-primary">
                            <Loader2 className="w-3 h-3 animate-spin" />
                            <span>{uploadProgress}</span>
                        </div>
                    )}
                </div>
            </Card>

            {/* Liste des Modèles Sauvegardés */}
            {models.length > 0 && (
                <Card className="p-4">
                    <div className="flex items-center justify-between mb-3">
                        <h4 className="text-sm font-medium">Modèles sauvegardés ({models.length})</h4>
                        <Button
                            variant="ghost"
                            size="sm"
                            className="h-7 text-xs text-destructive hover:text-destructive"
                            onClick={async () => {
                                if (confirm('Supprimer tous les modèles ?')) {
                                    await modelCache.clearAll();
                                    setModels([]);
                                }
                            }}
                        >
                            Tout supprimer
                        </Button>
                    </div>

                    <div className="space-y-2">
                        {models.map(model => (
                            <div
                                key={model.id}
                                className="flex items-center gap-3 p-2 rounded-md hover:bg-accent cursor-pointer group"
                                onClick={() => onModelSelected?.(model)}
                            >
                                <div className="w-8 h-8 rounded bg-primary/10 flex items-center justify-center">
                                    <Box className="w-4 h-4 text-primary" />
                                </div>

                                <div className="flex-1 min-w-0">
                                    <p className="text-sm font-medium truncate">{model.name}</p>
                                    <p className="text-xs text-muted-foreground">{formatSize(model.size)}</p>

                                    {/* Show textures if available */}
                                    {model.textures && model.textures.length > 0 && (
                                        <p className="text-xs text-muted-foreground mt-1">
                                            📎 {model.textures.length} texture(s): {model.textures.map(t => t.fileName).join(', ')}
                                        </p>
                                    )}
                                </div>

                                <Button
                                    variant="ghost"
                                    size="sm"
                                    className="h-7 w-7 p-0 opacity-0 group-hover:opacity-100 text-destructive hover:text-destructive"
                                    onClick={(e) => handleDelete(model.id, e)}
                                >
                                    <Trash2 className="w-3 h-3" />
                                </Button>
                            </div>
                        ))}
                    </div>
                </Card>
            )}

            {/* État vide */}
            {!isLoading && models.length === 0 && (
                <p className="text-xs text-muted-foreground text-center py-2">
                    Aucun modèle sauvegardé
                </p>
            )}

            {/* Chargement */}
            {isLoading && (
                <div className="flex items-center justify-center gap-2 py-4">
                    <Loader2 className="w-4 h-4 animate-spin text-muted-foreground" />
                    <span className="text-xs text-muted-foreground">Chargement...</span>
                </div>
            )}

            {/* Import Preview */}
            {previewModel && (
                <ModelImportPreview
                    extracted={previewModel}
                    onConfirm={handleImportConfirm}
                    onCancel={handleImportCancel}
                />
            )}
        </div>
    );
}
