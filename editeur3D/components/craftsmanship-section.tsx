"use client"

import Image from "next/image"

export function CraftsmanshipSection() {
  return (
    <section id="craftsmanship" className="py-32 bg-card/30">
      <div className="max-w-7xl mx-auto px-6 lg:px-8">
        <div className="grid lg:grid-cols-2 gap-16 items-center">
          {/* Image Side */}
          <div className="relative">
            <div className="aspect-[4/5] relative overflow-hidden">
              <Image src="/watchmaker-crafting-luxury-watch-detailed-hands.jpg" alt="Master watchmaker at work" fill className="object-cover" />
            </div>
            {/* Decorative element */}
            <div className="absolute -bottom-8 -right-8 w-48 h-48 border border-primary/30 -z-10" />
            <div className="absolute -top-8 -left-8 w-32 h-32 border border-primary/20 -z-10" />
          </div>

          {/* Content Side */}
          <div className="space-y-8">
            <div>
              <p className="text-xs tracking-[0.4em] uppercase text-primary mb-4">Master Craftsmanship</p>
              <h2 className="font-serif text-4xl md:text-5xl leading-tight text-balance">
                Where Tradition Meets
                <span className="block text-primary">Innovation</span>
              </h2>
            </div>

            <p className="text-muted-foreground leading-relaxed">
              Each Chronos timepiece requires over 800 hours of meticulous handcrafting by our master watchmakers in
              Geneva. Every component is finished to perfection, following techniques passed down through five
              generations.
            </p>

            <div className="space-y-6 pt-4">
              <div className="flex gap-6 items-start">
                <span className="font-serif text-4xl text-primary">01</span>
                <div>
                  <h4 className="font-serif text-lg mb-2">Hand Finishing</h4>
                  <p className="text-sm text-muted-foreground">
                    Every surface is hand-polished with traditional Geneva stripes and beveling.
                  </p>
                </div>
              </div>
              <div className="flex gap-6 items-start">
                <span className="font-serif text-4xl text-primary">02</span>
                <div>
                  <h4 className="font-serif text-lg mb-2">Assembly</h4>
                  <p className="text-sm text-muted-foreground">
                    312 components assembled by a single master watchmaker over three months.
                  </p>
                </div>
              </div>
              <div className="flex gap-6 items-start">
                <span className="font-serif text-4xl text-primary">03</span>
                <div>
                  <h4 className="font-serif text-lg mb-2">Testing</h4>
                  <p className="text-sm text-muted-foreground">
                    30 days of rigorous testing to ensure COSC certification standards.
                  </p>
                </div>
              </div>
            </div>

            <button className="px-8 py-4 border border-primary text-primary text-xs tracking-[0.2em] uppercase hover:bg-primary hover:text-primary-foreground transition-all duration-300 mt-8">
              Explore Our Atelier
            </button>
          </div>
        </div>
      </div>
    </section>
  )
}
