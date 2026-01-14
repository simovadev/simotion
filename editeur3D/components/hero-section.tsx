"use client"

import { Canvas } from "@react-three/fiber"
import { OrbitControls, Environment, ContactShadows, Float } from "@react-three/drei"
import { Suspense } from "react"
import { LuxuryWatch } from "./luxury-watch"
import { ArrowDown } from "lucide-react"

export function HeroSection() {
  return (
    <section className="relative min-h-screen flex items-center justify-center pt-20">
      {/* Background Elements */}
      <div className="absolute inset-0 overflow-hidden">
        <div className="absolute top-1/4 left-1/4 w-96 h-96 bg-primary/5 rounded-full blur-3xl animate-pulse-glow" />
        <div
          className="absolute bottom-1/4 right-1/4 w-80 h-80 bg-primary/3 rounded-full blur-3xl animate-pulse-glow"
          style={{ animationDelay: "1.5s" }}
        />
      </div>

      <div className="relative z-10 max-w-7xl mx-auto px-6 lg:px-8 w-full">
        <div className="grid lg:grid-cols-2 gap-8 items-center min-h-[80vh]">
          {/* Left Content */}
          <div className="space-y-8 text-center lg:text-left">
            <div className="space-y-4">
              <p className="text-xs tracking-[0.4em] uppercase text-primary">Swiss Excellence Since 1875</p>
              <h1 className="font-serif text-5xl md:text-6xl lg:text-7xl leading-tight text-balance">
                The Art of
                <span className="block text-primary">Precision</span>
              </h1>
            </div>

            <p className="text-muted-foreground text-lg max-w-md mx-auto lg:mx-0 leading-relaxed">
              Each timepiece is a masterwork of Swiss engineering, crafted for those who appreciate the extraordinary.
            </p>

            <div className="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
              <button className="px-8 py-4 bg-primary text-primary-foreground text-xs tracking-[0.2em] uppercase hover:bg-primary/90 transition-all duration-300">
                Explore Collection
              </button>
              <button className="px-8 py-4 border border-border text-foreground text-xs tracking-[0.2em] uppercase hover:border-primary hover:text-primary transition-all duration-300">
                Our Heritage
              </button>
            </div>

            {/* Stats */}
            <div className="grid grid-cols-3 gap-8 pt-8 border-t border-border/30 max-w-md mx-auto lg:mx-0">
              <div>
                <p className="font-serif text-3xl text-primary">148</p>
                <p className="text-xs tracking-[0.15em] uppercase text-muted-foreground mt-1">Years</p>
              </div>
              <div>
                <p className="font-serif text-3xl text-primary">312</p>
                <p className="text-xs tracking-[0.15em] uppercase text-muted-foreground mt-1">Components</p>
              </div>
              <div>
                <p className="font-serif text-3xl text-primary">∞</p>
                <p className="text-xs tracking-[0.15em] uppercase text-muted-foreground mt-1">Legacy</p>
              </div>
            </div>
          </div>

          {/* Right - 3D Watch */}
          <div className="h-[500px] lg:h-[600px] relative">
            <Canvas camera={{ position: [0, 0, 5], fov: 45 }} className="touch-none">
              <Suspense fallback={null}>
                <ambientLight intensity={0.3} />
                <spotLight position={[10, 10, 10]} angle={0.15} penumbra={1} intensity={1} color="#d4af37" />
                <spotLight position={[-10, -10, -10]} angle={0.15} penumbra={1} intensity={0.5} />
                <Float speed={1.5} rotationIntensity={0.5} floatIntensity={0.5}>
                  <LuxuryWatch />
                </Float>
                <ContactShadows position={[0, -1.5, 0]} opacity={0.4} scale={10} blur={2} far={4} />
                <Environment preset="city" />
                <OrbitControls
                  enableZoom={false}
                  enablePan={false}
                  minPolarAngle={Math.PI / 3}
                  maxPolarAngle={Math.PI / 1.8}
                  autoRotate
                  autoRotateSpeed={0.5}
                />
              </Suspense>
            </Canvas>

            {/* Glow effect */}
            <div className="absolute inset-0 pointer-events-none">
              <div className="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-64 h-64 bg-primary/10 rounded-full blur-3xl" />
            </div>
          </div>
        </div>
      </div>

      {/* Scroll Indicator */}
      <div className="absolute bottom-8 left-1/2 -translate-x-1/2 flex flex-col items-center gap-2 animate-bounce">
        <span className="text-xs tracking-[0.2em] uppercase text-muted-foreground">Scroll</span>
        <ArrowDown size={16} className="text-primary" />
      </div>
    </section>
  )
}
