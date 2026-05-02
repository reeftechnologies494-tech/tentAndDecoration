<!DOCTYPE html>

<html class="light" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Noto+Serif:ital,wght@0,400;0,500;0,600;0,700;1,400;1,700&amp;family=Inter:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<script id="tailwind-config">
      tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
            "colors": {
                    "on-primary-fixed-variant": "#8f0f07",
                    "on-tertiary": "#ffffff",
                    "on-primary-container": "#ff8371",
                    "inverse-on-surface": "#f2f0ed",
                    "on-surface-variant": "#5a413d",
                    "surface": "#fbf9f5",
                    "tertiary-container": "#3c3e2d",
                    "surface-container": "#efeeea",
                    "tertiary-fixed": "#e4e4cc",
                    "surface-container-highest": "#e4e2de",
                    "error": "#ba1a1a",
                    "surface-container-lowest": "#ffffff",
                    "primary-container": "#800000",
                    "background": "#fbf9f5",
                    "surface-container-high": "#eae8e4",
                    "inverse-primary": "#ffb4a8",
                    "on-secondary-fixed": "#241a00",
                    "on-surface": "#1b1c1a",
                    "primary-fixed-dim": "#ffb4a8",
                    "tertiary-fixed-dim": "#c8c8b0",
                    "on-secondary-fixed-variant": "#574500",
                    "on-secondary": "#ffffff",
                    "on-primary": "#ffffff",
                    "surface-container-low": "#f5f3ef",
                    "inverse-surface": "#30312e",
                    "on-background": "#1b1c1a",
                    "on-error": "#ffffff",
                    "surface-dim": "#dbdad6",
                    "surface-bright": "#fbf9f5",
                    "tertiary": "#262818",
                    "secondary": "#735c00",
                    "on-error-container": "#93000a",
                    "secondary-container": "#fed65b",
                    "surface-variant": "#e4e2de",
                    "primary-fixed": "#ffdad4",
                    "on-tertiary-container": "#a8a992",
                    "secondary-fixed-dim": "#e9c349",
                    "primary": "#570000",
                    "on-tertiary-fixed-variant": "#474836",
                    "outline-variant": "#e2bfb9",
                    "error-container": "#ffdad6",
                    "outline": "#8e706c",
                    "on-primary-fixed": "#410000",
                    "secondary-fixed": "#ffe088",
                    "on-tertiary-fixed": "#1b1d0e",
                    "on-secondary-container": "#745c00",
                    "surface-tint": "#b22b1d"
            },
            "borderRadius": {
                    "DEFAULT": "0.25rem",
                    "lg": "0.5rem",
                    "xl": "0.75rem",
                    "full": "9999px"
            },
            "spacing": {
                    "gutter": "24px",
                    "section-padding": "120px",
                    "unit": "8px",
                    "container-max": "1280px",
                    "margin": "32px"
            },
            "fontFamily": {
                    "noto-serif": ["Noto Serif", "serif"],
                    "inter": ["Inter", "sans-serif"],
                    "display-lg": ["Noto Serif"],
                    "label-sm": ["Inter"],
                    "headline-md": ["Noto Serif"],
                    "display-xl": ["Noto Serif"],
                    "body-lg": ["Inter"],
                    "body-md": ["Inter"]
            }
          },
        },
      }
    </script>
<style>
        .glass-card {
            background: rgba(251, 249, 245, 0.7);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(226, 191, 185, 0.3);
        }
        .neumorphic-inset {
            box-shadow: inset 2px 2px 5px rgba(0,0,0,0.05), inset -2px -2px 5px rgba(255,255,255,0.8);
        }
        .neumorphic-button {
            box-shadow: 4px 4px 10px rgba(0,0,0,0.05), -4px -4px 10px rgba(255,255,255,0.9);
        }
        .neumorphic-button:active {
            box-shadow: inset 2px 2px 5px rgba(0,0,0,0.05), inset -2px -2px 5px rgba(255,255,255,0.8);
        }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
    </style>
<style>
    body {
      min-height: max(884px, 100dvh);
    }
  </style>
  </head>
<body class="bg-surface font-inter text-on-surface antialiased">
<!-- TopAppBar -->
<header class="fixed top-0 w-full z-50 bg-white/70 backdrop-blur-md border-b border-amber-200/20 shadow-sm flex justify-between items-center px-6 py-4">
<div class="flex items-center gap-4">
<span class="material-symbols-outlined text-slate-700">menu</span>
<span class="text-xl font-bold text-amber-600 italic font-noto-serif">Luxury Event Collective</span>
</div>
<button class="bg-primary text-white px-6 py-2 rounded-full font-noto-serif tracking-wide hover:bg-primary-container transition-colors">Book Now</button>
</header>
<main class="pt-24 pb-32 min-h-screen container mx-auto px-6 max-w-container-max">
<!-- Progress Stepper -->
<section class="mb-12 max-w-4xl mx-auto">
<div class="flex items-center justify-between relative">
<!-- Line -->
<div class="absolute top-1/2 left-0 w-full h-[1px] bg-outline-variant -z-10"></div>
<div class="absolute top-1/2 left-0 w-3/4 h-[2px] bg-secondary -z-10"></div>
<!-- Step 1 -->
<div class="flex flex-col items-center gap-2">
<div class="w-10 h-10 rounded-full bg-secondary text-white flex items-center justify-center font-noto-serif text-sm border-4 border-surface shadow-md">1</div>
<span class="font-noto-serif text-xs uppercase tracking-widest text-secondary font-bold">Service</span>
</div>
<!-- Step 2 -->
<div class="flex flex-col items-center gap-2">
<div class="w-10 h-10 rounded-full bg-secondary text-white flex items-center justify-center font-noto-serif text-sm border-4 border-surface shadow-md">2</div>
<span class="font-noto-serif text-xs uppercase tracking-widest text-secondary font-bold">Date</span>
</div>
<!-- Step 3 -->
<div class="flex flex-col items-center gap-2">
<div class="w-12 h-12 rounded-full bg-primary text-white flex items-center justify-center font-noto-serif text-md border-4 border-surface shadow-xl scale-110">3</div>
<span class="font-noto-serif text-xs uppercase tracking-widest text-primary font-bold">Customize</span>
</div>
<!-- Step 4 -->
<div class="flex flex-col items-center gap-2">
<div class="w-10 h-10 rounded-full bg-surface-container-highest text-on-surface-variant flex items-center justify-center font-noto-serif text-sm border-4 border-surface shadow-sm">4</div>
<span class="font-noto-serif text-xs uppercase tracking-widest text-on-surface-variant">Confirm</span>
</div>
</div>
</section>
<!-- Current Step Canvas: Customize -->
<div class="max-w-5xl mx-auto grid grid-cols-1 md:grid-cols-12 gap-gutter">
<!-- Left Column: Options -->
<div class="md:col-span-7 space-y-8">
<div>
<h1 class="font-noto-serif text-display-lg text-primary mb-2">Refine Your Vision</h1>
<p class="font-inter text-body-lg text-on-surface-variant">Elevate your gala with bespoke architectural elements and artisanal decor.</p>
</div>
<!-- AI Feature Button -->
<div class="p-8 rounded-2xl bg-gradient-to-br from-tertiary-fixed to-secondary-fixed/30 border border-secondary/20 shadow-xl overflow-hidden relative group">
<div class="absolute -right-10 -top-10 opacity-10 group-hover:opacity-20 transition-opacity">
<span class="material-symbols-outlined text-[120px]" data-weight="fill">auto_awesome</span>
</div>
<div class="relative z-10 flex flex-col md:flex-row items-center gap-6">
<div class="flex-1">
<h3 class="font-noto-serif text-headline-md text-tertiary mb-2">Intelligent Design Concierge</h3>
<p class="font-inter text-body-md text-on-tertiary-fixed-variant mb-6">Our AI analyzes your venue and season to suggest the perfect structural aesthetic.</p>
<button class="bg-tertiary text-on-tertiary px-8 py-4 rounded-xl flex items-center gap-3 font-semibold shadow-lg hover:scale-105 transition-transform">
<span class="material-symbols-outlined" data-weight="fill">auto_awesome</span>
                                Suggest Decoration Theme
                            </button>
</div>
</div>
</div>
<!-- Customization Grid -->
<div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
<!-- Option 1 -->
<div class="glass-card p-6 rounded-2xl flex flex-col gap-4 border border-outline-variant/30 hover:border-secondary transition-all">
<span class="material-symbols-outlined text-secondary text-3xl">light_mode</span>
<div>
<h4 class="font-noto-serif font-bold text-lg text-primary">Ambience Lighting</h4>
<p class="text-sm text-on-surface-variant">Warm chandelier glows and perimeter uplighting.</p>
</div>
<div class="flex items-center justify-between mt-auto">
<span class="font-bold text-secondary">+$1,200</span>
<div class="w-6 h-6 rounded-full border-2 border-secondary flex items-center justify-center">
<div class="w-3 h-3 rounded-full bg-secondary"></div>
</div>
</div>
</div>
<!-- Option 2 -->
<div class="glass-card p-6 rounded-2xl flex flex-col gap-4 border border-outline-variant/30 hover:border-secondary transition-all">
<span class="material-symbols-outlined text-secondary text-3xl">local_florist</span>
<div>
<h4 class="font-noto-serif font-bold text-lg text-primary">Floral Installations</h4>
<p class="text-sm text-on-surface-variant">Bespoke ceiling-mounted silk and fresh vine arrangements.</p>
</div>
<div class="flex items-center justify-between mt-auto">
<span class="font-bold text-secondary">+$2,500</span>
<div class="w-6 h-6 rounded-full border-2 border-outline-variant"></div>
</div>
</div>
</div>
<!-- Form Inputs -->
<div class="space-y-6">
<div class="group">
<label class="block font-noto-serif text-sm font-bold text-primary mb-2 uppercase tracking-widest">Special Requests</label>
<textarea class="w-full bg-surface-container-low border-none rounded-xl p-6 h-32 focus:ring-1 focus:ring-secondary neumorphic-inset font-inter placeholder:text-on-surface-variant/50" placeholder="Describe any unique architectural or spatial requirements..."></textarea>
</div>
</div>
</div>
<!-- Right Column: Summary Card (Floating) -->
<aside class="md:col-span-5">
<div class="sticky top-32 glass-card p-8 rounded-3xl shadow-2xl border border-amber-100/50">
<h2 class="font-noto-serif text-headline-md text-primary mb-6">Event Summary</h2>
<div class="space-y-6 border-b border-outline-variant pb-6 mb-6">
<div class="flex gap-4">
<div class="w-20 h-20 rounded-xl overflow-hidden shadow-md">
<img class="w-full h-full object-cover" data-alt="A luxurious wedding reception set inside a grand, white silk marquee tent. High ceilings with crystal chandeliers casting a warm amber glow over elegantly set tables with gold-rimmed glassware and deep maroon floral centerpieces. The atmosphere is opulent and serene, reflecting a high-end architectural elegance." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCwdgtLlD2d48vOvj8hwFNVbt0O8wI6ZHvRZqh_BYjc3IZ64bkCAOmEhTN-lh8RMQTmb3RYNVmVdQJ9Ghip7VRZvYEU0wevrU4YtuvSWeDtncT_h_9K1cAOSWtNMy3qYzc1j9JVHAeab8CvQsb8UjCN2jyvX9em_XzedF46KfEtaD1xydwGCx_xZsx7VOt7w2dDaDIcy4IsA7v0XKxfYGrbETKlL2wsNtp6r5NQ5MCmWy1Dl8vaJLuHkybS7GBDNvVuTVk-Ie0six8t"/>
</div>
<div>
<h4 class="font-noto-serif font-bold text-lg">Grand Pavilion Gala</h4>
<p class="text-sm text-on-surface-variant flex items-center gap-1">
<span class="material-symbols-outlined text-xs">calendar_month</span> June 12, 2024
                                </p>
<p class="text-sm text-on-surface-variant flex items-center gap-1">
<span class="material-symbols-outlined text-xs">location_on</span> Estate Gardens, NY
                                </p>
</div>
</div>
</div>
<div class="space-y-4 mb-8">
<div class="flex justify-between text-sm">
<span class="text-on-surface-variant">Base Service Fee</span>
<span class="font-semibold text-primary">$8,500</span>
</div>
<div class="flex justify-between text-sm">
<span class="text-on-surface-variant">Custom Tenting Add-on</span>
<span class="font-semibold text-primary">$3,200</span>
</div>
<div class="flex justify-between text-sm">
<span class="text-on-surface-variant">Ambience Lighting</span>
<span class="font-semibold text-primary">$1,200</span>
</div>
<div class="flex justify-between text-lg pt-4 border-t border-dashed border-outline-variant">
<span class="font-noto-serif font-bold text-primary uppercase">Estimated Total</span>
<span class="font-noto-serif font-bold text-secondary">$12,900</span>
</div>
</div>
<div class="flex flex-col gap-4">
<button class="w-full bg-primary text-on-primary py-5 rounded-xl font-noto-serif font-bold text-lg tracking-wide hover:shadow-xl transition-all active:scale-[0.98]">
                            Proceed to Confirmation
                        </button>
<button class="w-full bg-transparent text-on-surface-variant py-3 rounded-xl font-inter text-sm font-semibold hover:bg-surface-container-high transition-colors">
                            Save Progress for Later
                        </button>
</div>
</div>
</aside>
</div>
</main>
<!-- BottomNavBar -->
<nav class="fixed bottom-0 left-0 w-full flex justify-around items-center h-20 pb-safe px-4 bg-white/80 backdrop-blur-xl border-t border-amber-100/30 shadow-[0_-4px_20px_rgba(128,0,0,0.05)] z-50 md:hidden">
<div class="flex flex-col items-center justify-center text-slate-400">
<span class="material-symbols-outlined">event</span>
<span class="font-noto-serif text-[10px] uppercase tracking-tighter">Events</span>
</div>
<div class="flex flex-col items-center justify-center text-slate-400">
<span class="material-symbols-outlined">auto_awesome</span>
<span class="font-noto-serif text-[10px] uppercase tracking-tighter">Gallery</span>
</div>
<div class="flex flex-col items-center justify-center text-red-900 scale-110">
<span class="material-symbols-outlined" data-weight="fill">calendar_month</span>
<span class="font-noto-serif text-[10px] uppercase tracking-tighter">Booking</span>
</div>
<div class="flex flex-col items-center justify-center text-slate-400">
<span class="material-symbols-outlined">contact_support</span>
<span class="font-noto-serif text-[10px] uppercase tracking-tighter">Contact</span>
</div>
</nav>
<!-- Footer -->
<footer class="w-full py-12 px-8 bg-slate-50 border-t border-slate-200 flex flex-col items-center space-y-6 text-center mt-20 hidden md:flex">
<div class="text-amber-600 font-serif font-bold text-2xl italic">Luxury Event Collective</div>
<div class="flex gap-8">
<a class="text-slate-500 font-noto-serif text-sm hover:text-red-700 transition-colors" href="#">Privacy</a>
<a class="text-slate-500 font-noto-serif text-sm hover:text-red-700 transition-colors" href="#">Terms</a>
<a class="text-slate-500 font-noto-serif text-sm hover:text-red-700 transition-colors" href="#">Location</a>
</div>
<p class="text-slate-500 font-noto-serif text-sm">© 2024 Luxury Event Collective. All rights reserved.</p>
</footer>
</body></html>