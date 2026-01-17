import { NextRequest, NextResponse } from 'next/server';
import fs from 'fs';
import path from 'path';

/**
 * API Route: GET /api/scan-models
 *
 * Scans for available 3D model files (GLB, GLTF) in the public/models directory
 */
export async function GET(request: NextRequest) {
    try {
        const searchParams = request.nextUrl.searchParams;
        const requestedPath = searchParams.get('path') || '/models';

        // Security: Only allow scanning within public directory
        const basePath = path.join(process.cwd(), 'public');
        const fullPath = path.join(basePath, requestedPath);

        // Prevent directory traversal attacks
        if (!fullPath.startsWith(basePath)) {
            return NextResponse.json({ error: 'Invalid path' }, { status: 400 });
        }

        // Check if directory exists
        if (!fs.existsSync(fullPath)) {
            // Return empty array if directory doesn't exist (not an error)
            return NextResponse.json({
                models: [],
                path: requestedPath,
                message: 'Directory does not exist'
            });
        }

        // Get all files in directory
        const files = fs.readdirSync(fullPath);

        // Filter for 3D model files
        const modelExtensions = ['.glb', '.gltf', '.obj', '.fbx'];
        const models = files
            .filter(file => {
                const ext = path.extname(file).toLowerCase();
                return modelExtensions.includes(ext);
            })
            .map((file, index) => {
                const filePath = path.join(fullPath, file);
                const stats = fs.statSync(filePath);
                const nameWithoutExt = path.basename(file, path.extname(file));

                return {
                    id: `model-${index}`,
                    name: nameWithoutExt.replace(/_/g, ' ').replace(/-/g, ' '),
                    url: `${requestedPath}/${file}`,
                    path: `${requestedPath}/${file}`,
                    size: stats.size,
                    extension: path.extname(file).toLowerCase(),
                    lastModified: stats.mtime.toISOString()
                };
            });

        return NextResponse.json({
            models,
            path: requestedPath,
            count: models.length
        });

    } catch (error) {
        console.error('[scan-models] Error:', error);
        return NextResponse.json({
            error: 'Failed to scan models',
            models: []
        }, { status: 500 });
    }
}
