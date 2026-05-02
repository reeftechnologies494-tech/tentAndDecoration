<!DOCTYPE html>

<html class="light" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Noto+Serif:ital,wght@0,100..900;1,100..900&amp;family=Inter:wght@100..900&amp;display=swap" rel="stylesheet"/>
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
            "fontFamily": {
                "display-lg": ["Noto Serif"],
                "label-sm": ["Inter"],
                "headline-md": ["Noto Serif"],
                "display-xl": ["Noto Serif"],
                "body-lg": ["Inter"],
                "body-md": ["Inter"]
            }
          }
        }
      }
    </script>
<style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
        }
        .neumorphic-inset {
            box-shadow: inset 2px 2px 5px rgba(0,0,0,0.05), inset -2px -2px 5px rgba(255,255,255,0.8);
        }
    </style>
<style>
    body {
      min-height: max(884px, 100dvh);
    }
  </style>
  </head>
<body class="bg-surface font-body-md text-on-surface">
<!-- TopAppBar -->
<header class="fixed top-0 w-full z-50 bg-white/70 dark:bg-slate-900/70 backdrop-blur-md border-b border-amber-200/20 shadow-sm flex justify-between items-center px-6 py-4 w-full">
<div class="flex items-center gap-4">
<span class="material-symbols-outlined text-red-900 dark:text-red-500" data-icon="menu">menu</span>
<h1 class="text-xl font-bold text-amber-600 dark:text-amber-500 italic font-noto-serif tracking-wide">Luxury Event Collective</h1>
</div>
<div class="hidden md:flex gap-8">
<a class="text-amber-600 font-semibold font-noto-serif tracking-wide" href="#">Events</a>
<a class="text-slate-700 dark:text-slate-300 hover:text-amber-500 transition-colors font-noto-serif tracking-wide" href="#">Gallery</a>
<a class="text-slate-700 dark:text-slate-300 hover:text-amber-500 transition-colors font-noto-serif tracking-wide" href="#">Booking</a>
<a class="text-slate-700 dark:text-slate-300 hover:text-amber-500 transition-colors font-noto-serif tracking-wide" href="#">Contact</a>
</div>
<button class="bg-primary px-6 py-2 rounded-full text-on-primary font-label-sm uppercase tracking-widest hover:bg-on-primary-fixed-variant transition-all">Book Now</button>
</header>
<main class="pt-32 pb-24 px-6 max-w-7xl mx-auto">
<!-- Hero Section -->
<section class="text-center mb-20">
<h2 class="font-display-xl text-display-xl text-primary mb-6">Curated Celebration Tiers</h2>
<p class="font-body-lg text-body-lg text-on-surface-variant max-w-2xl mx-auto italic">
                From intimate garden soirées to grand architectural galas, explore our bespoke investment options designed for extraordinary moments.
            </p>
</section>
<!-- Pricing Grid -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-8 items-end">
<!-- Basic Package -->
<div class="glass-card rounded-3xl p-8 border border-amber-100/50 shadow-sm transition-transform hover:-translate-y-2 duration-500 flex flex-col h-full">
<div class="mb-8">
<h3 class="font-headline-md text-headline-md text-on-surface mb-2">The Intimate</h3>
<div class="flex items-baseline gap-1">
<span class="text-secondary font-display-lg text-display-lg">$4,500</span>
<span class="text-on-surface-variant font-label-sm">Starting at</span>
</div>
</div>
<div class="flex-grow space-y-6 mb-10">
<div class="flex items-start gap-3">
<span class="material-symbols-outlined text-secondary text-lg" data-icon="architecture">architecture</span>
<p class="text-body-md">Classic Marquee Tent (up to 50 guests)</p>
</div>
<div class="flex items-start gap-3">
<span class="material-symbols-outlined text-secondary text-lg" data-icon="lightbulb">lightbulb</span>
<p class="text-body-md">Essential Fairy Light Installation</p>
</div>
<div class="flex items-start gap-3">
<span class="material-symbols-outlined text-secondary text-lg" data-icon="local_florist">local_florist</span>
<p class="text-body-md">Seasonal Bud Vase Arrangements</p>
</div>
<div class="flex items-start gap-3">
<span class="material-symbols-outlined text-secondary text-lg" data-icon="event_seat">event_seat</span>
<p class="text-body-md">Standard Oak Cross-back Chairs</p>
</div>
</div>
<button class="w-full py-4 rounded-xl border border-secondary text-secondary font-label-sm uppercase tracking-widest hover:bg-secondary/5 transition-colors neumorphic-inset">
                    Customize Package
                </button>
</div>
<!-- Premium Package (Highlighted) -->
<div class="relative bg-white rounded-3xl p-10 border-2 border-secondary shadow-[0_20px_50px_rgba(115,92,0,0.1)] transition-transform hover:-translate-y-4 duration-500 flex flex-col h-[110%] z-10">
<div class="absolute -top-5 left-1/2 -translate-x-1/2 bg-secondary text-white px-6 py-1 rounded-full text-[10px] font-bold uppercase tracking-[0.2em] shadow-lg">
                    Most Popular
                </div>
<div class="mb-8">
<h3 class="font-headline-md text-headline-md text-primary mb-2">The Grand Gala</h3>
<div class="flex items-baseline gap-1">
<span class="text-secondary font-display-lg text-display-lg">$12,000</span>
<span class="text-on-surface-variant font-label-sm">Starting at</span>
</div>
</div>
<div class="flex-grow space-y-6 mb-10">
<div class="flex items-start gap-3">
<span class="material-symbols-outlined text-secondary text-lg" data-icon="diamond" data-weight="fill" style="font-variation-settings: 'FILL' 1;">diamond</span>
<p class="text-body-md font-medium">Bespoke Architectural Sailcloth Tent</p>
</div>
<div class="flex items-start gap-3">
<span class="material-symbols-outlined text-secondary text-lg" data-icon="flare">flare</span>
<p class="text-body-md font-medium">Custom Chandelier &amp; Uplighting Plan</p>
</div>
<div class="flex items-start gap-3">
<span class="material-symbols-outlined text-secondary text-lg" data-icon="filter_vintage">filter_vintage</span>
<p class="text-body-md font-medium">Premium Floral Sculptures &amp; Runners</p>
</div>
<div class="flex items-start gap-3">
<span class="material-symbols-outlined text-secondary text-lg" data-icon="restaurant">restaurant</span>
<p class="text-body-md font-medium">Luxury Table Scaping &amp; Gold Cutlery</p>
</div>
<div class="flex items-start gap-3">
<span class="material-symbols-outlined text-secondary text-lg" data-icon="verified_user">verified_user</span>
<p class="text-body-md font-medium">On-site Event Concierge (8 Hours)</p>
</div>
</div>
<button class="w-full py-5 rounded-xl bg-primary text-on-primary font-label-sm uppercase tracking-widest hover:bg-on-primary-fixed-variant transition-all shadow-md">
                    Customize Package
                </button>
</div>
<!-- Standard Package -->
<div class="glass-card rounded-3xl p-8 border border-amber-100/50 shadow-sm transition-transform hover:-translate-y-2 duration-500 flex flex-col h-full">
<div class="mb-8">
<h3 class="font-headline-md text-headline-md text-on-surface mb-2">The Signature</h3>
<div class="flex items-baseline gap-1">
<span class="text-secondary font-display-lg text-display-lg">$7,800</span>
<span class="text-on-surface-variant font-label-sm">Starting at</span>
</div>
</div>
<div class="flex-grow space-y-6 mb-10">
<div class="flex items-start gap-3">
<span class="material-symbols-outlined text-secondary text-lg" data-icon="castle">castle</span>
<p class="text-body-md">Clear-Span Pavilion (up to 120 guests)</p>
</div>
<div class="flex items-start gap-3">
<span class="material-symbols-outlined text-secondary text-lg" data-icon="wb_twilight">wb_twilight</span>
<p class="text-body-md">Edison Bulb &amp; Warm Ambient Lighting</p>
</div>
<div class="flex items-start gap-3">
<span class="material-symbols-outlined text-secondary text-lg" data-icon="garden">outdoor_garden</span>
<p class="text-body-md">Signature Floral Centerpieces</p>
</div>
<div class="flex items-start gap-3">
<span class="material-symbols-outlined text-secondary text-lg" data-icon="layers">layers</span>
<p class="text-body-md">Luxury Linen Selection &amp; Silk Drape</p>
</div>
</div>
<button class="w-full py-4 rounded-xl border border-secondary text-secondary font-label-sm uppercase tracking-widest hover:bg-secondary/5 transition-colors neumorphic-inset">
                    Customize Package
                </button>
</div>
</div>
<!-- Visual Anchor Section -->
<section class="mt-32 grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
<div class="rounded-3xl overflow-hidden shadow-2xl h-[400px]">
<img class="w-full h-full object-cover" data-alt="A breathtaking luxury event setup inside a massive white sailcloth tent during the golden hour. The interior is decorated with cascading white floral arrangements, crystal chandeliers, and long wooden tables adorned with gold cutlery and flickering candles. The atmosphere is opulent, airy, and warm, reflecting a high-end architectural elegance with soft light-mode tones and deep maroon accents." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBCm7rHzAThBciI2rXJ5wdF3lW-Wc4KlOSGT5kosU0s3D01k3-6oK9R4uEwvXpcqeoNT7r4rxjDkJW2wq5LYOgACAWimHCwjPK582Tr7I0ci91qOTu2HE7SjH9eUX8sguioO-pwXoSK23VJNrqOv3USiB8ph8Dzeb0GotfuNebbqzDuJpJOqHsLw3Npl-5Op4nCpS40Hvfn2by6wRT-fcKDBgbB3zCts3ErpnSf0Wl_BVpM4JE4tPq7mN7qHNmZxRCxE86k2uNGeb8C"/>
</div>
<div class="space-y-6">
<h3 class="font-display-lg text-display-lg text-primary leading-tight">Tailored to Your Vision</h3>
<p class="text-body-lg text-on-surface-variant">
                    We believe no two celebrations should be identical. Our "Customize" tool allows you to swap lighting rigs, upgrade floral varieties, and adjust tent configurations in real-time.
                </p>
<div class="flex flex-wrap gap-4">
<div class="px-4 py-2 rounded-full bg-secondary/10 border border-secondary/20 flex items-center gap-2">
<span class="material-symbols-outlined text-secondary text-sm" data-icon="check_circle">check_circle</span>
<span class="font-label-sm text-secondary">Free Consultation</span>
</div>
<div class="px-4 py-2 rounded-full bg-secondary/10 border border-secondary/20 flex items-center gap-2">
<span class="material-symbols-outlined text-secondary text-sm" data-icon="check_circle">check_circle</span>
<span class="font-label-sm text-secondary">3D Visualization</span>
</div>
<div class="px-4 py-2 rounded-full bg-secondary/10 border border-secondary/20 flex items-center gap-2">
<span class="material-symbols-outlined text-secondary text-sm" data-icon="check_circle">check_circle</span>
<span class="font-label-sm text-secondary">Vendor Management</span>
</div>
</div>
</div>
</section>
</main>
<!-- Footer -->
<footer class="w-full py-12 px-8 bg-slate-50 dark:bg-slate-950 border-t border-slate-200 dark:border-slate-800 flex flex-col items-center space-y-6 text-center">
<div class="text-amber-600 font-serif font-bold text-2xl italic">Luxury Event Collective</div>
<nav class="flex gap-8">
<a class="text-slate-500 hover:text-red-700 dark:hover:text-amber-400 font-noto-serif text-sm transition-colors" href="#">Privacy</a>
<a class="text-slate-500 hover:text-red-700 dark:hover:text-amber-400 font-noto-serif text-sm transition-colors" href="#">Terms</a>
<a class="text-slate-500 hover:text-red-700 dark:hover:text-amber-400 font-noto-serif text-sm transition-colors" href="#">Location</a>
</nav>
<p class="text-red-900 dark:text-red-400 font-noto-serif text-sm opacity-80 hover:opacity-100 transition-opacity">
            © 2024 Luxury Event Collective. All rights reserved.
        </p>
</footer>
<!-- BottomNavBar (Mobile Only) -->
<nav class="md:hidden fixed bottom-0 left-0 w-full flex justify-around items-center h-20 pb-safe px-4 bg-white/80 dark:bg-slate-950/80 backdrop-blur-xl border-t border-amber-100/30 shadow-[0_-4px_20px_rgba(128,0,0,0.05)] z-50 rounded-t-2xl">
<div class="flex flex-col items-center justify-center text-red-900 dark:text-amber-500 scale-110">
<span class="material-symbols-outlined" data-icon="event">event</span>
<span class="font-noto-serif text-[10px] uppercase tracking-tighter">Events</span>
</div>
<div class="flex flex-col items-center justify-center text-slate-400 dark:text-slate-500">
<span class="material-symbols-outlined" data-icon="auto_awesome">auto_awesome</span>
<span class="font-noto-serif text-[10px] uppercase tracking-tighter">Gallery</span>
</div>
<div class="flex flex-col items-center justify-center text-slate-400 dark:text-slate-500">
<span class="material-symbols-outlined" data-icon="calendar_month">calendar_month</span>
<span class="font-noto-serif text-[10px] uppercase tracking-tighter">Booking</span>
</div>
<div class="flex flex-col items-center justify-center text-slate-400 dark:text-slate-500">
<span class="material-symbols-outlined" data-icon="contact_support">contact_support</span>
<span class="font-noto-serif text-[10px] uppercase tracking-tighter">Contact</span>
</div>
</nav>
</body></html>