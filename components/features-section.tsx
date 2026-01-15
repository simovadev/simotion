"use client"

import { Diamond, Shield, Clock, Award } from "lucide-react"

const features = [
  {
    icon: Diamond,
    title: "Exceptional Materials",
    description: "18K gold, sapphire crystal, and the finest leather from Swiss tanneries.",
  },
  {
    icon: Shield,
    title: "Lifetime Warranty",
    description: "Every timepiece is protected by our comprehensive lifetime service guarantee.",
  },
  {
    icon: Clock,
    title: "Swiss Movement",
    description: "In-house calibers with 72-hour power reserve and COSC certification.",
  },
  {
    icon: Award,
    title: "Limited Editions",
    description: "Exclusive collections of only 100 pieces worldwide for true collectors.",
  },
]

export function FeaturesSection() {
  return (
    <section className="py-32 bg-card/50">
      <div className="max-w-7xl mx-auto px-6 lg:px-8">
        <div className="text-center mb-20">
          <p className="text-xs tracking-[0.4em] uppercase text-primary mb-4">Excellence in Every Detail</p>
          <h2 className="font-serif text-4xl md:text-5xl text-balance">
            Crafted for <span className="text-primary">Eternity</span>
          </h2>
        </div>

        <div className="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
          {features.map((feature, index) => (
            <div
              key={feature.title}
              className="group p-8 bg-background/50 border border-border/30 hover:border-primary/50 transition-all duration-500"
            >
              <div className="w-14 h-14 flex items-center justify-center border border-primary/30 mb-6 group-hover:bg-primary/10 transition-colors duration-300">
                <feature.icon className="w-6 h-6 text-primary" />
              </div>
              <h3 className="font-serif text-xl mb-3">{feature.title}</h3>
              <p className="text-muted-foreground text-sm leading-relaxed">{feature.description}</p>
            </div>
          ))}
        </div>
      </div>
    </section>
  )
}
