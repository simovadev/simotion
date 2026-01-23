import * as React from 'react'

import { cn } from '@/lib/utils'

function Input({ className, type, ...props }: React.ComponentProps<'input'>) {
  return (
    <input
      type={type}
      data-slot="input"
      className={cn(
        'file:text-white placeholder:text-white/50 selection:bg-primary selection:text-primary-foreground backdrop-blur-md bg-white/[0.05] dark:bg-white/[0.08] border-white/20 h-9 w-full min-w-0 rounded-md border px-3 py-1 text-base text-white shadow-xs transition-all duration-300 outline-none file:inline-flex file:h-7 file:border-0 file:bg-transparent file:text-sm file:font-medium disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm',
        'focus-visible:border-white/40 focus-visible:ring-white/20 focus-visible:ring-[3px] focus-visible:bg-white/[0.10]',
        'aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40 aria-invalid:border-destructive',
        className,
      )}
      {...props}
    />
  )
}

export { Input }
