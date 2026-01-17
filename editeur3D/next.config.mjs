/** @type {import('next').NextConfig} */
const nextConfig = {
  // Désactiver export statique pour le mode dev (permet les headers)
  // output: 'export',
  typescript: {
    ignoreBuildErrors: true,
  },
  images: {
    unoptimized: true,
  },
  // Retirer basePath pour le mode dev widget
  // basePath: '/editeur',
  // assetPrefix: '/editeur',

  // Autoriser l'embedding dans une iframe depuis n'importe quelle origine
  async headers() {
    return [
      {
        source: '/:path*',
        headers: [
          {
            key: 'Access-Control-Allow-Origin',
            value: '*',
          },
          {
            key: 'Access-Control-Allow-Methods',
            value: 'GET, POST, PUT, DELETE, OPTIONS',
          },
          {
            key: 'Access-Control-Allow-Headers',
            value: 'Content-Type, Authorization',
          },
          {
            key: 'Content-Security-Policy',
            value: "frame-ancestors 'self' http://localhost:8000 http://localhost:3000",
          },
        ],
      },
    ];
  },
}

export default nextConfig
