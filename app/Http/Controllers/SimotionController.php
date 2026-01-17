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
     * Detect site type and recommend processing strategy
     */
    protected function detectSiteType(string $html): array
    {
        $cssLinks = substr_count($html, '<link rel="stylesheet"');
        $scriptTags = substr_count($html, '<script src=');
        $inlineCSS = substr_count($html, '<style>');

        // Patterns for complex platforms
        $isWix = str_contains($html, 'viewerModel') || str_contains($html, 'wix.com');
        $isSquarespace = str_contains($html, 'squarespace.com');

        return [
            'cssLinks' => $cssLinks,
            'scriptTags' => $scriptTags,
            'inlineCSS' => $inlineCSS,
            'isComplex' => $isWix || $isSquarespace,
            'recommendation' => $this->getRecommendation($cssLinks, $scriptTags, $isWix, $isSquarespace)
        ];
    }

    /**
     * Get processing recommendation based on site characteristics
     */
    protected function getRecommendation(int $css, int $js, bool $wix, bool $square): string
    {
        if ($wix || $square) return 'incompatible';  // Wix/Squarespace impossible
        if ($css === 0 && $js === 0) return 'direct';  // CSS inline, use simple proxy
        if ($css > 0 && $js < 5) return 'hybrid';  // CSS external, few JS, use hybrid
        if ($js > 10) return 'complex';  // Many JS files, warning
        return 'hybrid';  // Default to hybrid
    }

    /**
     * Proxy HTML content with inlined CSS (for CORS bypass and performance)
     *
     * GET /api/simotion/proxy-inlined
     */
    public function proxyHtmlWithInlinedCSS(Request $request)
    {
        $url = $request->query('url');
        $forceRefresh = $request->query('refresh', false);

        if (!$url) {
            return response()->json(['error' => 'URL parameter required'], 400);
        }

        // Validate URL
        if (!filter_var($url, FILTER_VALIDATE_URL)) {
            return response()->json(['error' => 'Invalid URL'], 400);
        }

        // Cache key
        $cacheKey = 'simotion_inlined_' . md5($url);

        // Clear cache if requested
        if ($forceRefresh) {
            \Cache::forget($cacheKey);
        }

        // Try cache first
        $cached = \Cache::get($cacheKey);
        if ($cached && !$forceRefresh) {
            return response($cached['html'], 200)
                ->header('Content-Type', 'text/html; charset=utf-8')
                ->header('Access-Control-Allow-Origin', '*')
                ->header('X-Simotion-Mode', $cached['mode'])
                ->header('X-Simotion-CSS-Count', $cached['cssCount'])
                ->header('X-Simotion-Cached', 'hit')
                ->header('Cache-Control', 'public, max-age=3600');
        }

        try {
            // Fetch HTML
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

            // Detect site type
            $siteType = $this->detectSiteType($html);

            // Handle incompatible sites
            if ($siteType['recommendation'] === 'incompatible') {
                return response()->json([
                    'error' => 'Site incompatible (Wix/Squarespace detected)',
                    'fallback' => false,
                    'siteType' => $siteType
                ], 400);
            }

            // If already has inline CSS, use simple proxy
            if ($siteType['recommendation'] === 'direct') {
                \Log::info('[Simotion] Site has inline CSS, using direct mode', ['url' => $url]);
                return $this->proxyHtml($request)
                    ->header('X-Simotion-Mode', 'direct')
                    ->header('X-Simotion-CSS-Count', '0')
                    ->header('X-Simotion-Cached', 'miss');
            }

            // Parse HTML
            $dom = new \DOMDocument();
            libxml_use_internal_errors(true);
            @$dom->loadHTML(mb_convert_encoding($html, 'HTML-ENTITIES', 'UTF-8'), LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
            libxml_clear_errors();

            $baseUrl = parse_url($url);
            $baseHref = $baseUrl['scheme'] . '://' . $baseUrl['host'];

            // Find all <link rel="stylesheet">
            $xpath = new \DOMXPath($dom);
            $links = $xpath->query('//link[@rel="stylesheet"]');

            $inlinedCSS = '';
            $cssCount = 0;
            $totalSize = 0;
            $maxTotalSize = 10 * 1024 * 1024; // 10MB total limit
            $maxFileSize = 2 * 1024 * 1024;   // 2MB per file limit

            foreach ($links as $link) {
                $href = $link->getAttribute('href');

                // Convert to absolute URL
                if (!preg_match('/^https?:\/\//', $href)) {
                    if (isset($href[0]) && $href[0] === '/') {
                        $href = $baseHref . $href;
                    } else {
                        $href = $baseHref . '/' . $href;
                    }
                }

                // Per-file timeout context
                $cssContext = stream_context_create([
                    'http' => ['timeout' => 5],  // 5s per CSS file
                    'ssl' => [
                        'verify_peer' => false,
                        'verify_peer_name' => false,
                    ],
                ]);

                // Download CSS
                $css = @file_get_contents($href, false, $cssContext);

                if ($css !== false && strlen($css) < $maxFileSize) {
                    // Check total size limit
                    if ($totalSize + strlen($css) > $maxTotalSize) {
                        \Log::warning('[Simotion] Total CSS size limit reached', ['url' => $url, 'totalSize' => $totalSize]);
                        break;
                    }

                    // Rewrite relative URLs in CSS
                    $cssBaseUrl = dirname($href);
                    $css = preg_replace_callback(
                        '/url\([\'"]?([^\'")]+)[\'"]?\)/',
                        function($matches) use ($cssBaseUrl, $baseHref) {
                            $urlPath = $matches[1];

                            // Skip data: and http://
                            if (preg_match('/^(data:|https?:)/', $urlPath)) {
                                return $matches[0];
                            }

                            // Absolute path (starts with /)
                            if (isset($urlPath[0]) && $urlPath[0] === '/') {
                                return 'url(' . $baseHref . $urlPath . ')';
                            }

                            // Relative to CSS file
                            return 'url(' . $cssBaseUrl . '/' . ltrim($urlPath, '/') . ')';
                        },
                        $css
                    );

                    $inlinedCSS .= "\n/* From: $href */\n" . $css . "\n";
                    $cssCount++;
                    $totalSize += strlen($css);
                } elseif ($css !== false) {
                    \Log::warning('[Simotion] CSS file too large, skipping', ['url' => $href, 'size' => strlen($css)]);
                }

                // Remove <link> from DOM
                $link->parentNode->removeChild($link);
            }

            // Verify CSS inlining succeeded
            if ($cssCount === 0 && $siteType['cssLinks'] > 0) {
                \Log::warning('[Simotion] CSS inlining failed, falling back to simple proxy', ['url' => $url]);
                throw new \Exception('CSS inlining failed - no CSS loaded');
            }

            // Create <style> tag with all inlined CSS
            if (!empty($inlinedCSS)) {
                $style = $dom->createElement('style');
                // Use createTextNode to preserve CSS as-is (no encoding)
                $cssTextNode = $dom->createTextNode($inlinedCSS);
                $style->appendChild($cssTextNode);

                $head = $dom->getElementsByTagName('head')->item(0);
                if ($head) {
                    $head->appendChild($style);
                }
            }

            // Remove CSP meta tags
            $metaTags = $xpath->query('//meta[@http-equiv="Content-Security-Policy"]');
            foreach ($metaTags as $meta) {
                $meta->parentNode->removeChild($meta);
            }

            // Return modified HTML
            $modifiedHtml = $dom->saveHTML();

            // Cache result
            \Cache::put($cacheKey, [
                'html' => $modifiedHtml,
                'mode' => 'hybrid',
                'cssCount' => $cssCount
            ], 3600); // 1 hour

            return response($modifiedHtml, 200)
                ->header('Content-Type', 'text/html; charset=utf-8')
                ->header('Access-Control-Allow-Origin', '*')
                ->header('X-Simotion-Mode', 'hybrid')
                ->header('X-Simotion-CSS-Count', (string)$cssCount)
                ->header('X-Simotion-Cached', 'miss')
                ->header('Cache-Control', 'public, max-age=3600');

        } catch (\Exception $e) {
            // Fallback to simple proxy
            \Log::warning('[Simotion] CSS inlining failed, falling back to simple proxy', [
                'url' => $url,
                'error' => $e->getMessage()
            ]);

            return $this->proxyHtml($request)
                ->header('X-Simotion-Mode', 'fallback')
                ->header('X-Simotion-CSS-Count', '0')
                ->header('X-Simotion-Cached', 'miss');
        }
    }

    /**
     * Clear cache for a specific URL
     *
     * DELETE /api/simotion/cache?url=...
     */
    public function clearCache(Request $request)
    {
        $url = $request->query('url');

        if (!$url) {
            return response()->json(['error' => 'URL parameter required'], 400);
        }

        $cacheKey = 'simotion_inlined_' . md5($url);
        \Cache::forget($cacheKey);

        return response()->json([
            'message' => 'Cache cleared successfully',
            'url' => $url
        ]);
    }

    /**
     * Full reverse proxy - Proxies ANY resource (HTML, CSS, JS, images, etc.)
     *
     * GET /api/simotion/proxy-full?url=https://example.com&path=/style.css
     */
    public function proxyFullReverseProxy(Request $request)
    {
        $baseUrl = $request->query('url');      // https://wix.com
        $path = $request->query('path', '/');   // /static/style.css

        // Validation
        if (!$baseUrl || !filter_var($baseUrl, FILTER_VALIDATE_URL)) {
            return response()->json(['error' => 'Invalid base URL'], 400);
        }

        // Build full URL
        $fullUrl = rtrim($baseUrl, '/') . '/' . ltrim($path, '/');

        // Get HTTP method
        $method = $request->method();

        // Check cache first (only for GET requests)
        $cacheKey = 'proxy_full_' . md5($fullUrl);
        if ($method === 'GET') {
            $cached = \Cache::get($cacheKey);

            if ($cached) {
                return response($cached['content'], 200)
                    ->header('Content-Type', $cached['contentType'])
                    ->header('Access-Control-Allow-Origin', '*')
                    ->header('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS')
                    ->header('Access-Control-Allow-Headers', '*')
                    ->header('X-Simotion-Cached', 'hit');
            }
        }

        try {
            // Build headers for the proxy request
            $headers = "User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36\r\n";

            // Forward Content-Type if present
            if ($request->hasHeader('Content-Type')) {
                $headers .= "Content-Type: " . $request->header('Content-Type') . "\r\n";
            }

            // Forward cookies (for session-based sites like Wix)
            if ($request->hasHeader('Cookie')) {
                $headers .= "Cookie: " . $request->header('Cookie') . "\r\n";
            }

            // Prepare context options
            $contextOptions = [
                'http' => [
                    'method' => $method,
                    'header' => $headers,
                    'timeout' => 10,
                    'follow_location' => 1,
                    'ignore_errors' => true, // Get response even on HTTP errors
                ],
                'ssl' => [
                    'verify_peer' => false,
                    'verify_peer_name' => false,
                ],
            ];

            // Add request body for POST/PUT requests
            if (in_array($method, ['POST', 'PUT', 'PATCH']) && $request->getContent()) {
                $contextOptions['http']['content'] = $request->getContent();
            }

            $context = stream_context_create($contextOptions);

            $content = @file_get_contents($fullUrl, false, $context);

            if ($content === false) {
                return response()->json(['error' => 'Failed to fetch resource', 'url' => $fullUrl], 500);
            }

            // Check if content is empty
            if (empty($content)) {
                \Log::warning('[Simotion] Empty content received', ['url' => $fullUrl]);
                return response()->json(['error' => 'Empty content received', 'url' => $fullUrl], 500);
            }

            // Detect content type and cookies from response headers
            $contentType = 'text/plain';
            $responseCookies = [];

            if (isset($http_response_header)) {
                foreach ($http_response_header as $header) {
                    if (stripos($header, 'Content-Type:') === 0) {
                        $contentType = trim(substr($header, 13));
                        // Remove charset for detection
                        $contentType = explode(';', $contentType)[0];
                    }
                    // Capture Set-Cookie headers
                    if (stripos($header, 'Set-Cookie:') === 0) {
                        $responseCookies[] = trim(substr($header, 11));
                    }
                }
            }

            // Rewrite URLs based on content type
            if (str_starts_with($contentType, 'text/html')) {
                $content = $this->rewriteHtmlUrls($content, $baseUrl);
            } elseif (str_starts_with($contentType, 'text/css')) {
                $content = $this->rewriteCssUrls($content, $baseUrl, $fullUrl);
            }
            // For JS, images, fonts → return as-is (binary content)

            // Cache result (1 hour) - only for GET requests
            if ($method === 'GET') {
                \Cache::put($cacheKey, [
                    'content' => $content,
                    'contentType' => $contentType
                ], 3600);
            }

            // Build response
            $response = response($content, 200)
                ->header('Content-Type', $contentType)
                ->header('Access-Control-Allow-Origin', '*')
                ->header('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS')
                ->header('Access-Control-Allow-Headers', '*')
                ->header('Access-Control-Allow-Credentials', 'true')
                ->header('X-Simotion-Cached', 'miss');

            // Forward Set-Cookie headers
            foreach ($responseCookies as $cookie) {
                $response->header('Set-Cookie', $cookie, false);
            }

            return $response;

        } catch (\Exception $e) {
            \Log::error('[Simotion] Reverse proxy error', [
                'url' => $fullUrl,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'error' => 'Proxy error: ' . $e->getMessage(),
                'url' => $fullUrl
            ], 500);
        }
    }

    /**
     * Rewrite URLs in HTML content to point through the proxy
     */
    protected function rewriteHtmlUrls(string $html, string $baseUrl): string
    {
        $dom = new \DOMDocument();
        libxml_use_internal_errors(true);
        @$dom->loadHTML(mb_convert_encoding($html, 'HTML-ENTITIES', 'UTF-8'),
            LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();

        $baseUrlParsed = parse_url($baseUrl);
        $origin = $baseUrlParsed['scheme'] . '://' . $baseUrlParsed['host'];

        // Get current Laravel app URL (absolute) to avoid <base> tag issues
        $proxyBaseUrl = url('/api/simotion/proxy-full');

        // Rewrite href attributes (links, stylesheets)
        foreach ($dom->getElementsByTagName('link') as $link) {
            $href = $link->getAttribute('href');
            if ($href && !str_starts_with($href, 'data:') && !str_starts_with($href, '#')) {
                $absoluteUrl = $this->makeAbsoluteUrl($href, $origin, $baseUrl);
                $parsedAbsolute = parse_url($absoluteUrl);

                // CRITICAL: Use the actual domain from the absolute URL (for external resources like CDNs)
                // Check if scheme and host exist to avoid "Undefined array key" errors
                if (!isset($parsedAbsolute['scheme']) || !isset($parsedAbsolute['host'])) {
                    continue; // Skip invalid URLs
                }

                $urlForProxy = $parsedAbsolute['scheme'] . '://' . $parsedAbsolute['host'];
                $path = ($parsedAbsolute['path'] ?? '/') . (isset($parsedAbsolute['query']) ? '?' . $parsedAbsolute['query'] : '');
                $proxyUrl = $proxyBaseUrl . '?url=' . urlencode($urlForProxy) . '&path=' . urlencode($path);
                $link->setAttribute('href', $proxyUrl);
            }
        }

        // Rewrite src attributes (scripts, images, iframes)
        $tagsWithSrc = ['script', 'img', 'iframe', 'source', 'video', 'audio'];
        foreach ($tagsWithSrc as $tagName) {
            foreach ($dom->getElementsByTagName($tagName) as $element) {
                $src = $element->getAttribute('src');
                if ($src && !str_starts_with($src, 'data:') && !str_starts_with($src, '#')) {
                    $absoluteUrl = $this->makeAbsoluteUrl($src, $origin, $baseUrl);
                    $parsedAbsolute = parse_url($absoluteUrl);

                    // CRITICAL: Use the actual domain from the absolute URL (for external resources like CDNs)
                    // Check if scheme and host exist to avoid "Undefined array key" errors
                    if (!isset($parsedAbsolute['scheme']) || !isset($parsedAbsolute['host'])) {
                        continue; // Skip invalid URLs
                    }

                    $urlForProxy = $parsedAbsolute['scheme'] . '://' . $parsedAbsolute['host'];
                    $path = ($parsedAbsolute['path'] ?? '/') . (isset($parsedAbsolute['query']) ? '?' . $parsedAbsolute['query'] : '');
                    $proxyUrl = $proxyBaseUrl . '?url=' . urlencode($urlForProxy) . '&path=' . urlencode($path);
                    $element->setAttribute('src', $proxyUrl);
                }
            }
        }

        // Rewrite action attributes (forms)
        foreach ($dom->getElementsByTagName('form') as $form) {
            $action = $form->getAttribute('action');
            if ($action && !str_starts_with($action, '#')) {
                $absoluteUrl = $this->makeAbsoluteUrl($action, $origin, $baseUrl);
                $parsedAbsolute = parse_url($absoluteUrl);

                // CRITICAL: Use the actual domain from the absolute URL
                // Check if scheme and host exist to avoid "Undefined array key" errors
                if (!isset($parsedAbsolute['scheme']) || !isset($parsedAbsolute['host'])) {
                    continue; // Skip invalid URLs
                }

                $urlForProxy = $parsedAbsolute['scheme'] . '://' . $parsedAbsolute['host'];
                $path = ($parsedAbsolute['path'] ?? '/') . (isset($parsedAbsolute['query']) ? '?' . $parsedAbsolute['query'] : '');
                $proxyUrl = $proxyBaseUrl . '?url=' . urlencode($urlForProxy) . '&path=' . urlencode($path);
                $form->setAttribute('action', $proxyUrl);
            }
        }

        // Remove CSP meta tags
        $xpath = new \DOMXPath($dom);
        $metaTags = $xpath->query('//meta[@http-equiv="Content-Security-Policy"]');
        foreach ($metaTags as $meta) {
            $meta->parentNode->removeChild($meta);
        }

        // Inject JavaScript polyfill to intercept fetch() and XMLHttpRequest
        $head = $dom->getElementsByTagName('head')->item(0);
        if ($head) {
            $script = $dom->createElement('script');
            $polyfillCode = $this->generateFetchXHRPolyfill($baseUrl);
            $script->appendChild($dom->createTextNode($polyfillCode));
            // Insert at the beginning of head to run before other scripts
            if ($head->firstChild) {
                $head->insertBefore($script, $head->firstChild);
            } else {
                $head->appendChild($script);
            }
        }

        return $dom->saveHTML();
    }

    /**
     * Generate JavaScript polyfill to intercept fetch() and XMLHttpRequest
     */
    protected function generateFetchXHRPolyfill(string $baseUrl): string
    {
        $encodedBaseUrl = urlencode($baseUrl);

        return <<<JAVASCRIPT
(function() {
    'use strict';

    const BASE_URL = '{$baseUrl}';
    // CRITICAL: Use absolute URL to avoid <base> tag resolution issues in srcDoc iframes
    const PROXY_ORIGIN = (window.parent && window.parent.location && window.parent.location.origin) || window.location.origin || 'http://localhost:8000';
    const PROXY_ENDPOINT = PROXY_ORIGIN + '/api/simotion/proxy-full';

    console.log('[Simotion Proxy] Initializing fetch/XHR interceptor');
    console.log('[Simotion Proxy] Proxy origin:', PROXY_ORIGIN);
    console.log('[Simotion Proxy] Base URL:', BASE_URL);

    // Helper: Convert URL to proxy URL
    function toProxyUrl(url) {
        // Skip data: URLs, blob: URLs, and anchor links
        if (!url || url.startsWith('data:') || url.startsWith('blob:') || url.startsWith('#')) {
            return url;
        }

        // Skip already proxied URLs
        if (url.includes('/api/simotion/proxy-full')) {
            return url;
        }

        // Parse URL
        let fullUrl;
        try {
            fullUrl = new URL(url, BASE_URL);
        } catch (e) {
            console.warn('[Simotion Proxy] Failed to parse URL:', url, e);
            return url;
        }

        // Extract path with query string
        const path = fullUrl.pathname + fullUrl.search + fullUrl.hash;

        // Build ABSOLUTE proxy URL to avoid <base> tag issues
        const proxyUrl = PROXY_ENDPOINT + '?url=' + encodeURIComponent(BASE_URL) + '&path=' + encodeURIComponent(path);

        console.log('[Simotion Proxy] Rewriting:', url, '→', proxyUrl);
        return proxyUrl;
    }

    // Intercept fetch()
    if (window.fetch) {
        const originalFetch = window.fetch;
        window.fetch = function(resource, options) {
            let url = resource;

            // Handle Request object
            if (resource instanceof Request) {
                url = resource.url;
            }

            const proxiedUrl = toProxyUrl(url);

            // Create new request with proxied URL
            if (resource instanceof Request) {
                const newRequest = new Request(proxiedUrl, resource);
                return originalFetch.call(this, newRequest, options);
            } else {
                return originalFetch.call(this, proxiedUrl, options);
            }
        };
        console.log('[Simotion Proxy] fetch() intercepted');
    }

    // Intercept XMLHttpRequest
    if (window.XMLHttpRequest) {
        const OriginalXHR = window.XMLHttpRequest;
        const XHROpen = OriginalXHR.prototype.open;

        OriginalXHR.prototype.open = function(method, url, async, user, password) {
            const proxiedUrl = toProxyUrl(url);
            return XHROpen.call(this, method, proxiedUrl, async, user, password);
        };
        console.log('[Simotion Proxy] XMLHttpRequest intercepted');
    }

    console.log('[Simotion Proxy] Initialization complete');
})();
JAVASCRIPT;
    }

    /**
     * Rewrite URLs in CSS content to point through the proxy
     */
    protected function rewriteCssUrls(string $css, string $baseUrl, string $cssUrl): string
    {
        $cssBaseUrl = dirname($cssUrl);
        $baseUrlParsed = parse_url($baseUrl);
        $origin = $baseUrlParsed['scheme'] . '://' . $baseUrlParsed['host'];

        // Get absolute proxy URL to avoid <base> tag issues
        $proxyBaseUrl = url('/api/simotion/proxy-full');

        // Rewrite url() in CSS
        $css = preg_replace_callback(
            '/url\([\'"]?([^\'"()]+)[\'"]?\)/i',
            function($matches) use ($cssBaseUrl, $origin, $baseUrl, $proxyBaseUrl) {
                $url = trim($matches[1]);

                // Skip data: URLs
                if (str_starts_with($url, 'data:')) {
                    return $matches[0];
                }

                // Make absolute
                $absoluteUrl = $this->makeAbsoluteUrl($url, $origin, $cssBaseUrl);

                // Proxy it with absolute URL
                $parsedAbsolute = parse_url($absoluteUrl);

                // CRITICAL: Use the actual domain from the absolute URL (for external resources like CDNs)
                // Check if scheme and host exist to avoid errors
                if (!isset($parsedAbsolute['scheme']) || !isset($parsedAbsolute['host'])) {
                    return $matches[0]; // Return original if invalid
                }

                $urlForProxy = $parsedAbsolute['scheme'] . '://' . $parsedAbsolute['host'];
                $path = ($parsedAbsolute['path'] ?? '/') . (isset($parsedAbsolute['query']) ? '?' . $parsedAbsolute['query'] : '');
                $proxyUrl = $proxyBaseUrl . '?url=' . urlencode($urlForProxy) . '&path=' . urlencode($path);

                return 'url(' . $proxyUrl . ')';
            },
            $css
        );

        // Rewrite @import
        $css = preg_replace_callback(
            '/@import\s+[\'"]([^\'"]+)[\'"];?/i',
            function($matches) use ($cssBaseUrl, $origin, $baseUrl, $proxyBaseUrl) {
                $url = $matches[1];
                $absoluteUrl = $this->makeAbsoluteUrl($url, $origin, $cssBaseUrl);
                $parsedAbsolute = parse_url($absoluteUrl);

                // CRITICAL: Use the actual domain from the absolute URL (for external resources like CDNs)
                // Check if scheme and host exist to avoid errors
                if (!isset($parsedAbsolute['scheme']) || !isset($parsedAbsolute['host'])) {
                    return $matches[0]; // Return original if invalid
                }

                $urlForProxy = $parsedAbsolute['scheme'] . '://' . $parsedAbsolute['host'];
                $path = ($parsedAbsolute['path'] ?? '/') . (isset($parsedAbsolute['query']) ? '?' . $parsedAbsolute['query'] : '');
                $proxyUrl = $proxyBaseUrl . '?url=' . urlencode($urlForProxy) . '&path=' . urlencode($path);
                return '@import "' . $proxyUrl . '";';
            },
            $css
        );

        return $css;
    }

    /**
     * Convert a relative URL to absolute URL
     */
    protected function makeAbsoluteUrl(string $url, string $origin, string $currentPath = null): string
    {
        // Already absolute
        if (preg_match('/^https?:\/\//', $url)) {
            return $url;
        }

        // Protocol-relative
        if (str_starts_with($url, '//')) {
            return 'https:' . $url;
        }

        // Absolute path
        if (str_starts_with($url, '/')) {
            return $origin . $url;
        }

        // Relative path
        if ($currentPath) {
            // Remove filename from currentPath if it has one
            $baseDir = (str_contains($currentPath, '.') && !str_ends_with($currentPath, '/'))
                ? dirname($currentPath)
                : $currentPath;
            return $baseDir . '/' . $url;
        }

        return $origin . '/' . $url;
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
