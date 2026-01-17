import type React from "react"
import type { Metadata } from "next"
import { JetBrains_Mono } from "next/font/google"
import { Analytics } from "@vercel/analytics/next"
import { WidgetBridge } from "@/components/widget-bridge"
import "./globals.css"

const jetbrainsMono = JetBrains_Mono({
  subsets: ["latin"],
  weight: ["400", "500", "600", "700"]
})

export const metadata: Metadata = {
  title: "Éditeur 3D | Scroll Experience",
  description: "Éditeur d'animations 3D scroll interactives pour le web.",
  generator: "v0.app",
}

export default function RootLayout({
  children,
}: Readonly<{
  children: React.ReactNode
}>) {
  return (
    <html lang="en">
      <body className={`${jetbrainsMono.className} font-mono antialiased`} style={{ background: '#0a0a0a', color: '#e5e5e5' }}>
        {children}
        <WidgetBridge />
        <Analytics />
      </body>
    </html>
  )
}
