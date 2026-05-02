<!DOCTYPE html>

<html class="light" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Noto+Serif:wght@400;500;600;700&amp;family=Inter:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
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
        .masonry-grid {
            columns: 1;
            column-gap: 24px;
        }
        @media (min-width: 768px) {
            .masonry-grid {
                columns: 2;
            }
        }
        @media (min-width: 1024px) {
            .masonry-grid {
                columns: 3;
            }
        }
        .masonry-item {
            break-inside: avoid;
            margin-bottom: 24px;
        }
        .glass-card {
            backdrop-filter: blur(12px);
            background: rgba(255, 255, 255, 0.7);
        }
    </style>
<style>
    body {
      min-height: max(884px, 100dvh);
    }
  </style>
  </head>
<body class="bg-surface text-on-surface font-body-md antialiased">
<!-- TopAppBar -->
<header class="fixed top-0 w-full z-50 bg-white/70 backdrop-blur-md border-b border-amber-200/20 shadow-sm flex justify-between items-center px-6 py-4 w-full">
<div class="flex items-center gap-4">
<span class="material-symbols-outlined text-red-900">menu</span>
<span class="text-xl font-bold text-amber-600 italic font-noto-serif tracking-wide">Luxury Event Collective</span>
</div>
<nav class="hidden md:flex items-center space-x-8">
<a class="text-slate-700 font-noto-serif tracking-wide hover:text-amber-500 transition-colors" href="#">Events</a>
<a class="text-amber-600 font-semibold font-noto-serif tracking-wide hover:text-amber-500 transition-colors" href="#">Gallery</a>
<a class="text-slate-700 font-noto-serif tracking-wide hover:text-amber-500 transition-colors" href="#">Booking</a>
<a class="text-slate-700 font-noto-serif tracking-wide hover:text-amber-500 transition-colors" href="#">Contact</a>
</nav>
<button class="bg-primary-container text-on-primary font-label-sm px-6 py-2 rounded-full uppercase tracking-widest shadow-lg hover:bg-primary transition-all active:scale-95">
            Book Now
        </button>
</header>
<main class="pt-32 pb-24 px-6 md:px-12 lg:px-24 max-w-[1440px] mx-auto">
<!-- Header Section -->
<div class="text-center mb-16 space-y-4">
<h1 class="font-display-xl text-display-xl text-primary mb-4">Our Portfolio</h1>
<p class="font-body-lg text-body-lg text-on-surface-variant max-w-2xl mx-auto">
                Discover a world of architectural elegance and bespoke celebrations. Each event is a curated masterpiece of light, silk, and shared joy.
            </p>
</div>
<!-- Filter Chips -->
<div class="flex flex-wrap justify-center gap-3 mb-12">
<button class="px-6 py-2 rounded-full bg-primary-container text-on-primary font-label-sm shadow-md transition-all">All</button>
<button class="px-6 py-2 rounded-full bg-white/50 border border-amber-100 text-on-surface-variant font-label-sm hover:bg-amber-50/50 transition-all">Wedding</button>
<button class="px-6 py-2 rounded-full bg-white/50 border border-amber-100 text-on-surface-variant font-label-sm hover:bg-amber-50/50 transition-all">Party</button>
<button class="px-6 py-2 rounded-full bg-white/50 border border-amber-100 text-on-surface-variant font-label-sm hover:bg-amber-50/50 transition-all">Corporate</button>
<button class="px-6 py-2 rounded-full bg-white/50 border border-amber-100 text-on-surface-variant font-label-sm hover:bg-amber-50/50 transition-all">Outdoor</button>
</div>
<!-- Masonry Gallery -->
<div class="masonry-grid">
<!-- Card 1: Large Vertical -->
<div class="masonry-item group relative overflow-hidden rounded-2xl shadow-sm transition-all hover:shadow-2xl">
<img class="w-full object-cover transition-transform duration-700 group-hover:scale-105" data-alt="A grand gala event set within a massive, architecturally stunning white marquee tent. The interior features flowing silk drapes, crystal chandeliers hanging from the ceiling, and warm ambient amber lighting. Pristine white tables are elegantly arranged with deep maroon floral centerpieces and gold-rimmed glassware, creating an atmosphere of opulent celebration and professional event design." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCH2UBYUNDUbjCaV_hV0iIKmlnC3MCF1yPyfk6DCneNCcEHqbfwlv1Zrjdl8YVR3TjROuq3CzWv_m39P4ctOGLXoqO84vZv6cZBHFbcuyebzB6Si3rv7_ATcqj31yYYUFO5TTeJcIYQKjN0SW7iRqU9yHj8s9rdcBtYhVMeceBUD7GUKUI59iQQzP_X6hhBuS02UQ6W7IyBZ5upIP7VY25Crfk07zgXNsGSNoCAvIV_MfRD985HGVQ5w8PZsEpIyGEDcjgoo_PhNRUE"/>
<div class="absolute bottom-0 left-0 right-0 p-6 bg-gradient-to-t from-black/80 to-transparent translate-y-4 group-hover:translate-y-0 transition-transform duration-500">
<p class="font-label-sm text-amber-400 uppercase tracking-widest mb-1">Wedding</p>
<h3 class="font-headline-md text-white text-xl">The Ethereal Pavilion</h3>
</div>
</div>
<!-- Card 2: Square -->
<div class="masonry-item group relative overflow-hidden rounded-2xl shadow-sm transition-all hover:shadow-2xl">
<img class="w-full object-cover transition-transform duration-700 group-hover:scale-105" data-alt="A detail-oriented close-up of a luxury event table setting under a semi-transparent glass marquee. The scene highlights deep maroon velvet napkins, gold cutlery, and crystal wine glasses that catch the soft afternoon light. The background shows blurred architectural elements of the tent structure and lush green outdoor scenery, emphasizing a minimalist yet luxurious event aesthetic." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDdJ9L1-p5g4dYIh29MEAxZO7hWqnSFMwHuJNqxQDyN65WT-bTaJmDmMlOw3W2yPMPq5rcENrUlFNNfdYpCOjyxqmbN9qL5b3b8mzrT7eXBrwVHyVAX0fkD8uCwA5mUqthy1t0Ngzu4CTXxaf7LVp-pkHQ-idxqxkS6BUcPo5dRsjxdAQiCCww-z9CFVMa1psSJSn_Ur_O0Q_yP2x-zW1LZQ7JOcj8TEoFGToIBpfUEQJq_Ew7DPN2etz6K45AsfxvVUTURQNO9HDPG"/>
<div class="absolute bottom-0 left-0 right-0 p-6 bg-gradient-to-t from-black/80 to-transparent translate-y-4 group-hover:translate-y-0 transition-transform duration-500">
<p class="font-label-sm text-amber-400 uppercase tracking-widest mb-1">Corporate</p>
<h3 class="font-headline-md text-white text-xl">Summit Noir Dinner</h3>
</div>
</div>
<!-- Card 3: Horizontal -->
<div class="masonry-item group relative overflow-hidden rounded-2xl shadow-sm transition-all hover:shadow-2xl">
<img class="w-full object-cover transition-transform duration-700 group-hover:scale-105" data-alt="An expansive outdoor event setup at dusk featuring multiple interconnected high-peak luxury tents. The tents are illuminated from within, casting a warm golden glow against the deep blue twilight sky. String lights are elegantly draped between the structures, creating a magical festive atmosphere in a vast manicured lawn setting, showcasing architectural precision and celebratory warmth." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAhjvz_mdf0REX8O_Ea4YHpHWqKmwhu0C554ORWmyDxmiNrNSsRRDZDCesorn5YwCPsnCnKQ_PHnvFs3lRNiWYZCBwY69YvFpp11_9ucl1ft9o11G1Rc8CR5w3Cz9rqEwDXeBj4FvrNAccaWFRRy6T1rxQ-Pved8XcVglze2YLEaJLe9uLTkyKcy9WhGcwL-8qfyWLoA7b7UiD0TJhPDdmR29huxb3flZUa1jpghmB3oi5s18SkpZ5O7QO-tZoAjSRrOq3OxmTEexvj"/>
<div class="absolute bottom-0 left-0 right-0 p-6 bg-gradient-to-t from-black/80 to-transparent translate-y-4 group-hover:translate-y-0 transition-transform duration-500">
<p class="font-label-sm text-amber-400 uppercase tracking-widest mb-1">Outdoor</p>
<h3 class="font-headline-md text-white text-xl">Lumina Garden Gala</h3>
</div>
</div>
<!-- Card 4: Medium Vertical -->
<div class="masonry-item group relative overflow-hidden rounded-2xl shadow-sm transition-all hover:shadow-2xl">
<img class="w-full object-cover transition-transform duration-700 group-hover:scale-105" data-alt="A sophisticated evening cocktail party set within a modern glass-walled structure. The design features minimalist black furniture and intense red floral arrangements that pop against the ivory white flooring. The mood is high-end and contemporary, with soft-focus city lights visible through the glass panels, creating a sense of exclusive urban celebration and architectural luxury." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAVbfCBj9HnOd2ty4ahZsoFh_qIF2gzhh_LrFCa_9_B6e4kMGXwTiku92U9M9ukh9lD7a-f7Ymi5N8tGSLJTetiZdWYGj_6Vw-6lAt1HcNFOQ0GNG8TaClJF25Mf1SDvH5yituiH2u9VT5lGyMPI5Q4XwFaPa1SjC4TFAYqGNqOGLPmNNOzU0J4uOWB9sEu8G6iKV1d1KkZGpn0UzbcySgSVFcDUXrsEWa1RjhUAkRkeK0wFSm-IjT8vsJcHYhc1qVg5aOadw_eUWKN"/>
<div class="absolute bottom-0 left-0 right-0 p-6 bg-gradient-to-t from-black/80 to-transparent translate-y-4 group-hover:translate-y-0 transition-transform duration-500">
<p class="font-label-sm text-amber-400 uppercase tracking-widest mb-1">Party</p>
<h3 class="font-headline-md text-white text-xl">Crimson Night Lounge</h3>
</div>
</div>
<!-- Card 5: Large Vertical -->
<div class="masonry-item group relative overflow-hidden rounded-2xl shadow-sm transition-all hover:shadow-2xl">
<img class="w-full object-cover transition-transform duration-700 group-hover:scale-105" data-alt="A majestic wedding altar setup inside a cathedral-style white marquee. The structure is adorned with cascading white silk and intricate gold floral installations. Natural sunlight filters through the fabric, creating a soft, airy atmosphere. The flooring is a polished light wood, reflecting the elegance and architectural precision of the luxury event collective's premier tenting services." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAoLGRMHhbLZaPruiOww-IT1kmTbRbUpjvyDSQO96MuG1aSyoR-HVyHIUUddHuRcRKl3_aEOe9ILMdM5a0qdEfszQbwKPWjuXZFKQ16H6mk4UWoM8sRulIE_Fnn8hfxXEcxlLBFKWw2evkEUHbPVndlwJB3QEnx3r3-LM6XJoRb1XfUc0lkcVA0tyQAQDHbxrfVVcKOwVMaZ4qpMfbXQwuU8yYO7RA8LOe3w6suzS7QSXROq5u2mTs3tOM_l2dLmPHEKhzKmctnOE0x"/>
<div class="absolute bottom-0 left-0 right-0 p-6 bg-gradient-to-t from-black/80 to-transparent translate-y-4 group-hover:translate-y-0 transition-transform duration-500">
<p class="font-label-sm text-amber-400 uppercase tracking-widest mb-1">Wedding</p>
<h3 class="font-headline-md text-white text-xl">The Ivory Cathedral</h3>
</div>
</div>
<!-- Card 6: Horizontal -->
<div class="masonry-item group relative overflow-hidden rounded-2xl shadow-sm transition-all hover:shadow-2xl">
<img class="w-full object-cover transition-transform duration-700 group-hover:scale-105" data-alt="A vibrant outdoor festival-style corporate event featuring high-end nomadic stretch tents in a desert landscape. The tents are a warm sand color, contrasting with a vibrant sunset sky of orange and purple. The ground is covered in luxury rugs and low-seating arrangements with maroon cushions, illustrating a blend of structural precision and high-end bohemian festive celebration." src="https://lh3.googleusercontent.com/aida-public/AB6AXuASTCfaozZvXV4lZXQkawl8ASZbRoRexkHBd4_0PJiYIbbufrrrYZwwbD5cyUfnR3zDfbzrTI5PshIYve7qDNpb-n9dVATOojQksjEGYVQJEOwTP_XUrA1JYqKGQzaDvtkIr3c0KTBsh3H6638suDgxaoyxYCG1F01Gn8RK847WU2PgONlUdrRzFT-1BSfV3DKpS9DT8kKzPw4r1ELcMh2W8clCDzFX4Q-VTa3qq19gOZd-WefqGzSxkK5ZLft7V8BtK2Z4d5BUPIh_"/>
<div class="absolute bottom-0 left-0 right-0 p-6 bg-gradient-to-t from-black/80 to-transparent translate-y-4 group-hover:translate-y-0 transition-transform duration-500">
<p class="font-label-sm text-amber-400 uppercase tracking-widest mb-1">Outdoor</p>
<h3 class="font-headline-md text-white text-xl">Sunset Horizon Retreat</h3>
</div>
</div>
</div>
</main>
<!-- Footer -->
<footer class="w-full py-12 px-8 bg-slate-50 border-t border-slate-200 flex flex-col items-center space-y-6 text-center">
<div class="text-amber-600 font-serif font-bold text-2xl italic">Luxury Event Collective</div>
<div class="flex space-x-8">
<a class="text-slate-500 font-noto-serif text-sm hover:text-red-700 transition-opacity opacity-80 hover:opacity-100" href="#">Privacy</a>
<a class="text-slate-500 font-noto-serif text-sm hover:text-red-700 transition-opacity opacity-80 hover:opacity-100" href="#">Terms</a>
<a class="text-slate-500 font-noto-serif text-sm hover:text-red-700 transition-opacity opacity-80 hover:opacity-100" href="#">Location</a>
</div>
<p class="text-red-900 font-noto-serif text-sm opacity-80">© 2024 Luxury Event Collective. All rights reserved.</p>
</footer>
<!-- BottomNavBar (Mobile Only) -->
<nav class="md:hidden fixed bottom-0 left-0 w-full flex justify-around items-center h-20 pb-safe px-4 bg-white/80 backdrop-blur-xl border-t border-amber-100/30 shadow-[0_-4px_20px_rgba(128,0,0,0.05)] z-50 rounded-t-2xl">
<div class="flex flex-col items-center justify-center text-slate-400">
<span class="material-symbols-outlined">event</span>
<span class="font-noto-serif text-[10px] uppercase tracking-tighter">Events</span>
</div>
<div class="flex flex-col items-center justify-center text-red-900 scale-110">
<span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">auto_awesome</span>
<span class="font-noto-serif text-[10px] uppercase tracking-tighter">Gallery</span>
</div>
<div class="flex flex-col items-center justify-center text-slate-400">
<span class="material-symbols-outlined">calendar_month</span>
<span class="font-noto-serif text-[10px] uppercase tracking-tighter">Booking</span>
</div>
<div class="flex flex-col items-center justify-center text-slate-400">
<span class="material-symbols-outlined">contact_support</span>
<span class="font-noto-serif text-[10px] uppercase tracking-tighter">Contact</span>
</div>
</nav>
</body></html>