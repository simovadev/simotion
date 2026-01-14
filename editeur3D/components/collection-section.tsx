"use client"

import { ArrowRight } from "lucide-react"
import Image from "next/image"

const watches = [
  {
    name: "Royale Noir",
    price: "CHF 48,500",
    image: "/luxury-black-gold-watch-on-dark-background.jpg",
    description: "Black ceramic case with rose gold accents",
  },
  {
    name: "Classique d'Or",
    price: "CHF 62,000",
    image: "/elegant-gold-luxury-watch-on-dark-velvet.jpg",
    description: "18K yellow gold with diamond markers",
  },
  {
    name: "Perpetuel",
    price: "CHF 125,000",
    image: "/platinum-perpetual-calendar-luxury-watch.jpg",
    description: "Platinum perpetual calendar",
  },
]

export function CollectionSection() {
  return (
    <section id="collection" className="py-32">
      <div className="max-w-7xl mx-auto px-6 lg:px-8">
        <div className="flex flex-col md:flex-row md:items-end md:justify-between mb-16">
          <div>
            <p className="text-xs tracking-[0.4em] uppercase text-primary mb-4">Our Timepieces</p>
            <h2 className="font-serif text-4xl md:text-5xl text-balance">
              The <span className="text-primary">Collection</span>
            </h2>
          </div>
          <button className="mt-6 md:mt-0 flex items-center gap-2 text-sm tracking-[0.15em] uppercase text-muted-foreground hover:text-primary transition-colors group">
            View All
            <ArrowRight size={16} className="group-hover:translate-x-1 transition-transform" />
          </button>
        </div>

        <div className="grid md:grid-cols-3 gap-8">
          {watches.map((watch, index) => (
            <div key={watch.name} className="group cursor-pointer">
              <div className="relative aspect-[2/3] overflow-hidden bg-card mb-6">
                <Image
                  src={watch.image || "/placeholder.svg"}
                  alt={watch.name}
                  fill
                  className="object-cover transition-transform duration-700 group-hover:scale-105"
                />
                <div className="absolute inset-0 bg-gradient-to-t from-background/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500" />
                <div className="absolute bottom-6 left-6 right-6 translate-y-4 opacity-0 group-hover:translate-y-0 group-hover:opacity-100 transition-all duration-500">
                  <button className="w-full py-3 bg-primary text-primary-foreground text-xs tracking-[0.2em] uppercase hover:bg-primary/90 transition-colors">
                    Discover
                  </button>
                </div>
              </div>
              <div className="space-y-2">
                <div className="flex items-center justify-between">
                  <h3 className="font-serif text-xl group-hover:text-primary transition-colors">{watch.name}</h3>
                  <span className="text-sm text-primary">{watch.price}</span>
                </div>
                <p className="text-sm text-muted-foreground">{watch.description}</p>
              </div>
            </div>
          ))}
        </div>
      </div>
    </section>
  )
}
