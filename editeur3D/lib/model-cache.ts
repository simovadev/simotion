/**
 * Model Cache - Stockage IndexedDB pour les modèles 3D
 *
 * Permet de stocker les fichiers GLB/GLTF en local pour éviter
 * de les re-télécharger à chaque session.
 */

const DB_NAME = 'simotion-models';
const DB_VERSION = 1;
const STORE_NAME = 'models';

export interface CachedModel {
    id: string;
    name: string;
    fileName: string;
    blob: Blob;
    url: string;  // Object URL
    size: number;
    type: string;
    createdAt: string;
    thumbnail?: string;  // Base64 thumbnail
}

class ModelCache {
    private db: IDBDatabase | null = null;
    private objectUrls: Map<string, string> = new Map();

    /**
     * Initialiser la base IndexedDB
     */
    async init(): Promise<void> {
        return new Promise((resolve, reject) => {
            const request = indexedDB.open(DB_NAME, DB_VERSION);

            request.onerror = () => {
                console.error('[ModelCache] Failed to open IndexedDB:', request.error);
                reject(request.error);
            };

            request.onsuccess = () => {
                this.db = request.result;
                console.log('[ModelCache] IndexedDB initialized');
                resolve();
            };

            request.onupgradeneeded = (event) => {
                const db = (event.target as IDBOpenDBRequest).result;

                if (!db.objectStoreNames.contains(STORE_NAME)) {
                    const store = db.createObjectStore(STORE_NAME, { keyPath: 'id' });
                    store.createIndex('name', 'name', { unique: false });
                    store.createIndex('createdAt', 'createdAt', { unique: false });
                    console.log('[ModelCache] Object store created');
                }
            };
        });
    }

    /**
     * Sauvegarder un modèle dans le cache
     */
    async saveModel(file: File): Promise<CachedModel> {
        if (!this.db) await this.init();

        const id = `model-${Date.now()}-${Math.random().toString(36).substr(2, 9)}`;
        const blob = new Blob([await file.arrayBuffer()], { type: file.type });
        const url = URL.createObjectURL(blob);

        const model: CachedModel = {
            id,
            name: file.name.replace(/\.[^/.]+$/, '').replace(/_/g, ' ').replace(/-/g, ' '),
            fileName: file.name,
            blob,
            url,
            size: file.size,
            type: file.type || this.getMimeType(file.name),
            createdAt: new Date().toISOString(),
        };

        // Stocker l'Object URL
        this.objectUrls.set(id, url);

        return new Promise((resolve, reject) => {
            const transaction = this.db!.transaction([STORE_NAME], 'readwrite');
            const store = transaction.objectStore(STORE_NAME);

            // Stocker sans l'URL (on la recrée à chaque chargement)
            const { url: _, ...modelToStore } = model;
            const request = store.put(modelToStore);

            request.onsuccess = () => {
                console.log('[ModelCache] Model saved:', model.name);
                resolve(model);
            };

            request.onerror = () => {
                console.error('[ModelCache] Failed to save model:', request.error);
                reject(request.error);
            };
        });
    }

    /**
     * Charger tous les modèles du cache
     */
    async getAllModels(): Promise<CachedModel[]> {
        if (!this.db) await this.init();

        return new Promise((resolve, reject) => {
            const transaction = this.db!.transaction([STORE_NAME], 'readonly');
            const store = transaction.objectStore(STORE_NAME);
            const request = store.getAll();

            request.onsuccess = () => {
                const models = request.result.map((model: any) => {
                    // Recréer l'Object URL depuis le blob
                    const url = URL.createObjectURL(model.blob);
                    this.objectUrls.set(model.id, url);
                    return { ...model, url };
                });

                console.log('[ModelCache] Loaded', models.length, 'models from cache');
                resolve(models);
            };

            request.onerror = () => {
                console.error('[ModelCache] Failed to load models:', request.error);
                reject(request.error);
            };
        });
    }

    /**
     * Obtenir un modèle par son ID
     */
    async getModel(id: string): Promise<CachedModel | null> {
        if (!this.db) await this.init();

        return new Promise((resolve, reject) => {
            const transaction = this.db!.transaction([STORE_NAME], 'readonly');
            const store = transaction.objectStore(STORE_NAME);
            const request = store.get(id);

            request.onsuccess = () => {
                if (request.result) {
                    const model = request.result;
                    const url = URL.createObjectURL(model.blob);
                    this.objectUrls.set(model.id, url);
                    resolve({ ...model, url });
                } else {
                    resolve(null);
                }
            };

            request.onerror = () => {
                reject(request.error);
            };
        });
    }

    /**
     * Supprimer un modèle du cache
     */
    async deleteModel(id: string): Promise<void> {
        if (!this.db) await this.init();

        // Révoquer l'Object URL
        const url = this.objectUrls.get(id);
        if (url) {
            URL.revokeObjectURL(url);
            this.objectUrls.delete(id);
        }

        return new Promise((resolve, reject) => {
            const transaction = this.db!.transaction([STORE_NAME], 'readwrite');
            const store = transaction.objectStore(STORE_NAME);
            const request = store.delete(id);

            request.onsuccess = () => {
                console.log('[ModelCache] Model deleted:', id);
                resolve();
            };

            request.onerror = () => {
                reject(request.error);
            };
        });
    }

    /**
     * Vider tout le cache
     */
    async clearAll(): Promise<void> {
        if (!this.db) await this.init();

        // Révoquer tous les Object URLs
        this.objectUrls.forEach(url => URL.revokeObjectURL(url));
        this.objectUrls.clear();

        return new Promise((resolve, reject) => {
            const transaction = this.db!.transaction([STORE_NAME], 'readwrite');
            const store = transaction.objectStore(STORE_NAME);
            const request = store.clear();

            request.onsuccess = () => {
                console.log('[ModelCache] Cache cleared');
                resolve();
            };

            request.onerror = () => {
                reject(request.error);
            };
        });
    }

    /**
     * Obtenir la taille totale du cache
     */
    async getCacheSize(): Promise<number> {
        const models = await this.getAllModels();
        return models.reduce((total, model) => total + model.size, 0);
    }

    /**
     * Déterminer le type MIME depuis l'extension
     */
    private getMimeType(fileName: string): string {
        const ext = fileName.split('.').pop()?.toLowerCase();
        const mimeTypes: Record<string, string> = {
            'glb': 'model/gltf-binary',
            'gltf': 'model/gltf+json',
            'obj': 'text/plain',
            'fbx': 'application/octet-stream',
        };
        return mimeTypes[ext || ''] || 'application/octet-stream';
    }

    /**
     * Nettoyer les ressources
     */
    cleanup(): void {
        this.objectUrls.forEach(url => URL.revokeObjectURL(url));
        this.objectUrls.clear();
    }
}

// Singleton
export const modelCache = new ModelCache();
