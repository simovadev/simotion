<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

/**
 * SimotionController
 *
 * Handles Simotion project configurations:
 * - CRUD operations for animation projects
 * - Config storage in JSON files
 * - Embed script generation
 */
class SimotionController extends Controller
{
    /**
     * Base path for storing Simotion project configs
     */
    protected function getConfigPath(): string
    {
        $path = storage_path('app/simotion/projects');
        if (!File::exists($path)) {
            File::makeDirectory($path, 0755, true);
        }
        return $path;
    }

    /**
     * List all Simotion projects
     *
     * GET /api/simotion/projects
     */
    public function index()
    {
        $configPath = $this->getConfigPath();
        $projects = [];

        foreach (File::files($configPath) as $file) {
            if ($file->getExtension() === 'json') {
                $content = json_decode(File::get($file->getPathname()), true);
                if ($content) {
                    $projects[] = [
                        'id' => $content['projectId'] ?? pathinfo($file->getFilename(), PATHINFO_FILENAME),
                        'name' => $content['settings']['projectName'] ?? 'Unnamed Project',
                        'description' => $content['settings']['projectDescription'] ?? '',
                        'targetUrl' => $content['settings']['targetUrl'] ?? '',
                        'createdAt' => $content['createdAt'] ?? null,
                        'updatedAt' => $content['updatedAt'] ?? null,
                    ];
                }
            }
        }

        return response()->json($projects);
    }

    /**
     * Get a specific project configuration
     *
     * GET /api/simotion/projects/{projectId}/config
     */
    public function getConfig(string $projectId)
    {
        $configPath = $this->getConfigPath();
        $filePath = $configPath . '/' . $projectId . '.json';

        if (!File::exists($filePath)) {
            return response()->json(['error' => 'Project not found'], 404);
        }

        $config = json_decode(File::get($filePath), true);

        if (!$config) {
            return response()->json(['error' => 'Invalid configuration file'], 500);
        }

        return response()->json($config);
    }

    /**
     * Create a new Simotion project
     *
     * POST /api/simotion/projects
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'targetUrl' => 'required|url',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $projectId = Str::uuid()->toString();

        $config = [
            'projectId' => $projectId,
            'settings' => [
                'projectName' => $request->input('name'),
                'projectDescription' => $request->input('description', ''),
                'targetUrl' => $request->input('targetUrl'),
            ],
            'htmlAnimations' => [],
            'model3d' => [
                'enabled' => false,
                'modelPath' => null,
                'keyframes' => [],
                'zIndex' => 10,
            ],
            'createdAt' => now()->toISOString(),
            'updatedAt' => now()->toISOString(),
        ];

        $configPath = $this->getConfigPath();
        $filePath = $configPath . '/' . $projectId . '.json';

        File::put($filePath, json_encode($config, JSON_PRETTY_PRINT));

        return response()->json([
            'projectId' => $projectId,
            'embedCode' => $this->generateEmbedCode($projectId),
            'config' => $config,
        ], 201);
    }

    /**
     * Update a project configuration
     *
     * PUT /api/simotion/projects/{projectId}
     */
    public function update(Request $request, string $projectId)
    {
        $configPath = $this->getConfigPath();
        $filePath = $configPath . '/' . $projectId . '.json';

        if (!File::exists($filePath)) {
            return response()->json(['error' => 'Project not found'], 404);
        }

        $existingConfig = json_decode(File::get($filePath), true);

        // Merge with existing config
        $newConfig = array_merge($existingConfig, $request->all());
        $newConfig['projectId'] = $projectId; // Ensure projectId is preserved
        $newConfig['updatedAt'] = now()->toISOString();

        File::put($filePath, json_encode($newConfig, JSON_PRETTY_PRINT));

        return response()->json($newConfig);
    }

    /**
     * Delete a project
     *
     * DELETE /api/simotion/projects/{projectId}
     */
    public function destroy(string $projectId)
    {
        $configPath = $this->getConfigPath();
        $filePath = $configPath . '/' . $projectId . '.json';

        if (!File::exists($filePath)) {
            return response()->json(['error' => 'Project not found'], 404);
        }

        File::delete($filePath);

        return response()->json(['message' => 'Project deleted successfully']);
    }

    /**
     * Save HTML animations for a project
     *
     * POST /api/simotion/projects/{projectId}/animations
     */
    public function saveAnimations(Request $request, string $projectId)
    {
        $configPath = $this->getConfigPath();
        $filePath = $configPath . '/' . $projectId . '.json';

        if (!File::exists($filePath)) {
            return response()->json(['error' => 'Project not found'], 404);
        }

        $config = json_decode(File::get($filePath), true);

        $validator = Validator::make($request->all(), [
            'htmlAnimations' => 'required|array',
            'htmlAnimations.*.selector' => 'required|string',
            'htmlAnimations.*.keyframes' => 'required|array',
            'htmlAnimations.*.keyframes.*.scrollPosition' => 'required|numeric|min:0|max:1',
            'htmlAnimations.*.keyframes.*.styles' => 'required|array',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $config['htmlAnimations'] = $request->input('htmlAnimations');
        $config['updatedAt'] = now()->toISOString();

        File::put($filePath, json_encode($config, JSON_PRETTY_PRINT));

        return response()->json([
            'message' => 'Animations saved successfully',
            'config' => $config,
        ]);
    }

    /**
     * Save 3D model configuration for a project
     *
     * POST /api/simotion/projects/{projectId}/model3d
     */
    public function saveModel3d(Request $request, string $projectId)
    {
        $configPath = $this->getConfigPath();
        $filePath = $configPath . '/' . $projectId . '.json';

        if (!File::exists($filePath)) {
            return response()->json(['error' => 'Project not found'], 404);
        }

        $config = json_decode(File::get($filePath), true);

        $validator = Validator::make($request->all(), [
            'enabled' => 'required|boolean',
            'modelPath' => 'nullable|string',
            'keyframes' => 'array',
            'zIndex' => 'nullable|integer',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $config['model3d'] = [
            'enabled' => $request->input('enabled'),
            'modelPath' => $request->input('modelPath'),
            'keyframes' => $request->input('keyframes', []),
            'zIndex' => $request->input('zIndex', 10),
        ];
        $config['updatedAt'] = now()->toISOString();

        File::put($filePath, json_encode($config, JSON_PRETTY_PRINT));

        return response()->json([
            'message' => '3D model configuration saved successfully',
            'config' => $config,
        ]);
    }

    /**
     * Get embed code for a project
     *
     * GET /api/simotion/projects/{projectId}/embed
     */
    public function getEmbed(string $projectId)
    {
        $configPath = $this->getConfigPath();
        $filePath = $configPath . '/' . $projectId . '.json';

        if (!File::exists($filePath)) {
            return response()->json(['error' => 'Project not found'], 404);
        }

        return response()->json([
            'embedCode' => $this->generateEmbedCode($projectId),
            'embedUrl' => url('/simotion/simotion-embed.js'),
        ]);
    }

    /**
     * Proxy HTML content for CORS bypass
     *
     * GET /api/simotion/proxy-html
     */
    public function proxyHtml(Request $request)
    {
        $url = $request->query('url');

        if (!$url) {
            return response()->json(['error' => 'URL parameter required'], 400);
        }

        // Validate URL
        if (!filter_var($url, FILTER_VALIDATE_URL)) {
            return response()->json(['error' => 'Invalid URL'], 400);
        }

        try {
            $context = stream_context_create([
                'http' => [
                    'header' => "User-Agent: Simotion/1.0\r\n",
                    'timeout' => 10,
                ],
                'ssl' => [
                    'verify_peer' => false,
                    'verify_peer_name' => false,
                ],
            ]);

            $html = @file_get_contents($url, false, $context);

            if ($html === false) {
                return response()->json(['error' => 'Failed to fetch URL'], 500);
            }

            return response($html, 200)
                ->header('Content-Type', 'text/html; charset=utf-8')
                ->header('Access-Control-Allow-Origin', '*');

        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to fetch URL: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Generate embed code snippet
     */
    protected function generateEmbedCode(string $projectId): string
    {
        $embedUrl = url('/simotion/simotion-embed.js');

        return <<<HTML
<!-- Simotion Animation Script -->
<script src="{$embedUrl}" data-project="{$projectId}"></script>
HTML;
    }
}
