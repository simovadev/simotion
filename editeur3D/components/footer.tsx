import Link from "next/link"

const footerLinks = {
  Collection: ["New Arrivals", "Classic", "Limited Edition", "Complications"],
  Services: ["Maintenance", "Restoration", "Authentication", "Insurance"],
  Company: ["Heritage", "Atelier", "Press", "Careers"],
  Contact: ["Boutiques", "Book Appointment", "Customer Service", "Newsletter"],
}

export function Footer() {
  return (
    <footer id="contact" className="py-20 border-t border-border/30">
      <div className="max-w-7xl mx-auto px-6 lg:px-8">
        <div className="grid md:grid-cols-2 lg:grid-cols-6 gap-12 mb-16">
          {/* Brand Column */}
          <div className="lg:col-span-2">
            <Link href="/" className="inline-block mb-6">
              <span className="text-2xl font-serif tracking-[0.3em] text-primary">CHRONOS</span>
            </Link>
            <p className="text-sm text-muted-foreground leading-relaxed max-w-xs">
              Swiss haute horlogerie since 1875. Creating timeless masterpieces for those who appreciate the
              extraordinary.
            </p>
          </div>

          {/* Link Columns */}
          {Object.entries(footerLinks).map(([category, links]) => (
            <div key={category}>
              <h4 className="text-xs tracking-[0.2em] uppercase text-foreground mb-6">{category}</h4>
              <ul className="space-y-3">
                {links.map((link) => (
                  <li key={link}>
                    <Link href="#" className="text-sm text-muted-foreground hover:text-primary transition-colors">
                      {link}
                    </Link>
                  </li>
                ))}
              </ul>
            </div>
          ))}
        </div>

        {/* Bottom Bar */}
        <div className="flex flex-col md:flex-row justify-between items-center pt-8 border-t border-border/30 gap-4">
          <p className="text-xs text-muted-foreground">© 2025 Chronos. All rights reserved.</p>
          <div className="flex gap-6">
            <Link href="#" className="text-xs text-muted-foreground hover:text-primary transition-colors">
              Privacy Policy
            </Link>
            <Link href="#" className="text-xs text-muted-foreground hover:text-primary transition-colors">
              Terms of Service
            </Link>
            <Link href="#" className="text-xs text-muted-foreground hover:text-primary transition-colors">
              Cookie Settings
            </Link>
          </div>
        </div>
      </div>
    </footer>
  )
}
