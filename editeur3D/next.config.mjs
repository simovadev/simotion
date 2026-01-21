/** @type {import('next').NextConfig} */
const nextConfig = {
  // Activer export statique pour build de production
  output: 'export',
  typescript: {
    ignoreBuildErrors: true,
  },
  images: {
    unoptimized: true,
  },
  // BasePath pour que les assets soient chargés depuis /editeur/
  basePath: '/editeur',
  assetPrefix: '/editeur',

  // Headers non compatibles avec static export
  // async headers() {
  //   return [
  //     {
  //       source: '/:path*',
  //       headers: [
  //         {
  //           key: 'Access-Control-Allow-Origin',
  //           value: '*',
  //         },
  //         {
  //           key: 'Access-Control-Allow-Methods',
  //           value: 'GET, POST, PUT, DELETE, OPTIONS',
  //         },
  //         {
  //           key: 'Access-Control-Allow-Headers',
  //           value: 'Content-Type, Authorization',
  //         },
  //         {
  //           key: 'Content-Security-Policy',
  //           value: "frame-ancestors 'self' http://localhost:8000 http://localhost:3000",
  //         },
  //       ],
  //     },
  //   ];
  // },
}

export default nextConfig
