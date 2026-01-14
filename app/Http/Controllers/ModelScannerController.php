<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class ModelScannerController extends Controller
{
    /**
     * Scan a directory for 3D model files (.glb, .gltf)
     */
    public function scanModels(Request $request)
    {
        $path = $request->query('path', '/models');

        // Remove leading slash and normalize path
        $path = ltrim($path, '/');

        // Get the public path
        $fullPath = public_path($path);

        if (!File::exists($fullPath) || !File::isDirectory($fullPath)) {
            return response()->json([
                'error' => 'Le chemin spécifié n\'existe pas ou n\'est pas un dossier',
                'path' => $path
            ], 404);
        }

        $models = [];
        $files = File::allFiles($fullPath);

        foreach ($files as $file) {
            $extension = strtolower($file->getExtension());

            if (in_array($extension, ['glb', 'gltf'])) {
                // Get relative path from public directory
                $relativePath = '/' . $path . '/' . $file->getFilename();

                $models[] = [
                    'id' => 'model-' . md5($relativePath),
                    'name' => $this->formatModelName($file->getFilenameWithoutExtension()),
                    'url' => $relativePath,
                    'size' => $file->getSize(),
                    'extension' => $extension,
                ];
            }
        }

        return response()->json($models);
    }

    /**
     * Format model filename into a readable name
     */
    private function formatModelName(string $filename): string
    {
        // Replace underscores and hyphens with spaces
        $name = str_replace(['_', '-'], ' ', $filename);

        // Capitalize words
        $name = ucwords($name);

        return $name;
    }

    /**
     * Get model file info
     */
    public function getModelInfo(Request $request)
    {
        $url = $request->query('url');

        if (!$url) {
            return response()->json(['error' => 'URL is required'], 400);
        }

        $path = ltrim($url, '/');
        $fullPath = public_path($path);

        if (!File::exists($fullPath)) {
            return response()->json(['error' => 'Model file not found'], 404);
        }

        return response()->json([
            'url' => $url,
            'size' => File::size($fullPath),
            'modified' => File::lastModified($fullPath),
            'exists' => true,
        ]);
    }
}
