<!DOCTYPE html>

<html class="light" lang="en">

<head>
        <meta charset="utf-8" />
        <meta content="width=device-width, initial-scale=1.0" name="viewport" />
        <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
        <link href="https://fonts.googleapis.com/css2?family=Noto+Serif:ital,wght@0,400;0,500;0,600;0,700;1,400;1,700&amp;family=Inter:wght@400;500;600;700&amp;display=swap"
                rel="stylesheet" />
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
                rel="stylesheet" />
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
                rel="stylesheet" />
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
                                                "display-lg": ["Noto Serif"],
                                                "label-sm": ["Inter"],
                                                "headline-md": ["Noto Serif"],
                                                "display-xl": ["Noto Serif"],
                                                "body-lg": ["Inter"],
                                                "body-md": ["Inter"],
                                                "noto-serif": ["Noto Serif"]
                                        },
                                        "fontSize": {
                                                "display-lg": ["48px", { "lineHeight": "56px", "letterSpacing": "-0.01em", "fontWeight": "600" }],
                                                "label-sm": ["12px", { "lineHeight": "16px", "letterSpacing": "0.1em", "fontWeight": "600" }],
                                                "headline-md": ["32px", { "lineHeight": "40px", "fontWeight": "500" }],
                                                "display-xl": ["64px", { "lineHeight": "72px", "letterSpacing": "-0.02em", "fontWeight": "700" }],
                                                "body-lg": ["18px", { "lineHeight": "28px", "fontWeight": "400" }],
                                                "body-md": ["16px", { "lineHeight": "24px", "fontWeight": "400" }]
                                        }
                                },
                        },
                }
        </script>
        <style>
                .glass-card {
                        background: rgba(255, 255, 255, 0.7);
                        backdrop-filter: blur(20px);
                        border: 1px solid rgba(142, 112, 108, 0.1);
                }

                .neumorphic-inset {
                        box-shadow: inset 2px 2px 5px rgba(0, 0, 0, 0.05), inset -2px -2px 5px rgba(255, 255, 255, 0.8);
                }

                .ambient-glow {
                        box-shadow: 0 20px 40px -15px rgba(115, 92, 0, 0.1);
                }
        </style>
        <style>
                body {
                        min-height: max(884px, 100dvh);
                }
        </style>
</head>

<body
        class="bg-surface font-body-md text-on-surface selection:bg-secondary-container selection:text-on-secondary-container">
        <!-- TopAppBar -->
        <?php include "include/header.php"; ?>
        <main class="pt-0">
                <!-- Hero Section -->
                <section class="relative h-screen w-full flex items-center justify-center overflow-hidden">

                        <?php include "layout/slider.php"; ?>
                        <!-- Floating Booking Widget -->
                        <div class="absolute  left-1/2 -translate-x-1/2 translate-y-[90%] w-[90%] max-w-5xl ">
                                <div
                                        class="glass-card p-8 rounded-2xl shadow-2xl flex flex-col md:flex-row gap-6 items-end">
                                        <div class="flex-1 w-full space-y-2">
                                                <label class="font-label-sm text-outline uppercase">Event Date</label>
                                                <div class="relative">
                                                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-sm"
                                                                data-icon="calendar_today">calendar_today</span>
                                                        <input class="w-full pl-10 pr-4 py-3 bg-surface-container-low border-none rounded-lg neumorphic-inset focus:ring-1 focus:ring-secondary outline-none font-inter"
                                                                placeholder="Select Date" type="text" />
                                                </div>
                                        </div>
                                        <div class="flex-1 w-full space-y-2">
                                                <label class="font-label-sm text-outline uppercase">Event Type</label>
                                                <div class="relative">
                                                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-sm"
                                                                data-icon="celebration">celebration</span>
                                                        <select
                                                                class="w-full pl-10 pr-4 py-3 bg-surface-container-low border-none rounded-lg neumorphic-inset focus:ring-1 focus:ring-secondary outline-none font-inter appearance-none">
                                                                <option>Wedding Gala</option>
                                                                <option>Corporate Summit</option>
                                                                <option>Private Soirée</option>
                                                        </select>
                                                </div>
                                        </div>
                                        <div class="flex-1 w-full space-y-2">
                                                <label class="font-label-sm text-outline uppercase">Location</label>
                                                <div class="relative">
                                                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-sm"
                                                                data-icon="location_on">location_on</span>
                                                        <input class="w-full pl-10 pr-4 py-3 bg-surface-container-low border-none rounded-lg neumorphic-inset focus:ring-1 focus:ring-secondary outline-none font-inter"
                                                                placeholder="City or Venue" type="text" />
                                                </div>
                                        </div>
                                        <button
                                                class="w-full md:w-auto px-10 py-4 bg-primary text-on-primary rounded-lg font-label-sm uppercase tracking-widest hover:bg-on-primary-fixed-variant transition-all shadow-lg active:scale-95">Check
                                                Availability</button>
                                </div>
                        </div>
                </section>
                <!-- Services Section -->
                <section class="py-section-padding px-gutter max-w-container-max mx-auto mt-24">
                        <div class="text-center mb-20">
                                <span class="font-label-sm text-secondary tracking-[0.3em] uppercase">Bespoke
                                        Experiences</span>
                                <h3 class="font-display-lg text-primary mt-4">Curated Event Categories</h3>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                                <!-- Wedding -->
                                <div class="group relative h-[500px] overflow-hidden rounded-2xl ambient-glow">
                                        <img class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110"
                                                data-alt="A sophisticated luxury wedding reception inside a high-end marquee. Long tables are decorated with tall floral centerpieces featuring white roses and gold details. The lighting is soft and ambient, creating a high-key light mode atmosphere with ivory silk drapes and polished wood floors."
                                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuAFPqa3F4q2NXl3xam56hXFroqtodqRprbVEc1SRc8GGk5dd73gzNkpqkNdCtfDcLpHV9Q5O2YtKaVhVthdYjjB88nCrB4OA_NLmRDSX7hcElFtOCc9mwaN4Rpd1f4q-Qag7tia9ZXW8HQkae6QmOV5zcLd-ZFfFlPFF3V-x3X7FN2Nty0Ix5WKe3oaQPCqydjI1ewV9d4IUevGqhDOvACKELtgwsPicZJ26y-rh9EVavsvkFFC_rdxOu4Dcp4dAajSl6vt2GOSyq0e" />
                                        <div class="absolute inset-0 bg-gradient-to-t from-primary/80 to-transparent">
                                        </div>
                                        <div class="absolute bottom-0 p-8 text-white">
                                                <h4 class="font-headline-md mb-2">Wedding</h4>
                                                <p class="font-body-md opacity-80 mb-6">Enchanting environments for your
                                                        most sacred celebration.</p>
                                                <a class="inline-flex items-center gap-2 font-label-sm uppercase tracking-widest border-b border-white/40 pb-1 hover:border-white transition-all"
                                                        href="#">Explore Service <span
                                                                class="material-symbols-outlined text-sm"
                                                                data-icon="arrow_forward">arrow_forward</span></a>
                                        </div>
                                </div>
                                <!-- Birthday -->
                                <div class="group relative h-[500px] overflow-hidden rounded-2xl ambient-glow">
                                        <img class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110"
                                                data-alt="A luxurious evening birthday celebration with a focus on designer cake displays and balloon installations. The scene is illuminated by warm candlelight and twinkling fairy lights inside a semi-transparent event tent. The color palette includes champagne gold and deep crimson accents for a festive yet upscale mood."
                                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuDkv3x_Gj7MMAKEkFDK3k3xKRcw-XTXeyDoyeFpV-39d7pVDGN8OyL9vV9MtrvR-fKY6qSj60pK-DbIxUJ0F31fXILZp9uDMEB0LaT49HrPAn8QFHdzt65LCH5G7y_IThJR1XIPzUvNFyZ2Wn6C8voqrMViRj6W7LoRaJgv8pMo-VyVESsBO8Plhg4XyRL8y3QJ8TCuB0R3puzOVTomZbzzR8Eyia2kyY5xQIsCQccBR9wpI9AMsBnMn4hBJCXGULO_A1PeYHgWXbdi" />
                                        <div class="absolute inset-0 bg-gradient-to-t from-primary/80 to-transparent">
                                        </div>
                                        <div class="absolute bottom-0 p-8 text-white">
                                                <h4 class="font-headline-md mb-2">Birthday</h4>
                                                <p class="font-body-md opacity-80 mb-6">Milestone celebrations designed
                                                        with structural precision and flair.</p>
                                                <a class="inline-flex items-center gap-2 font-label-sm uppercase tracking-widest border-b border-white/40 pb-1 hover:border-white transition-all"
                                                        href="#">Explore Service <span
                                                                class="material-symbols-outlined text-sm"
                                                                data-icon="arrow_forward">arrow_forward</span></a>
                                        </div>
                                </div>
                                <!-- Corporate -->
                                <div class="group relative h-[500px] overflow-hidden rounded-2xl ambient-glow">
                                        <img class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110"
                                                data-alt="A modern corporate gala event with architectural lighting and sleek minimalist furniture in a vast event space. Large screens and stage setups are integrated seamlessly into the design. The aesthetic is clean and professional with a palette of whites, cool grays, and sophisticated gold highlights."
                                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuC4IAt6vN92sD8_iLQsDKCedOIJavUKpicIILeGVvgqxt2w2Fwqi-e3JSo8VSr8KzLw6fp6f7puz4dWfBxDk0ANtSDYmQRpVTvw9jHD1T_8PzJalPuOyoU-EDmWPuyMNNU6JGaIbqqayLUCMMDtAZK1d-IKZp22jajsf5v-r1Sf4bNgvg3WQpfXUfgKRfepnFVU7g-9cqJqXYzzvYO3fJXxUMNEzitHSk-FGVtRto_-FIpmbIWqar5gm5hS4EKqbCPhkFVHypOEbxYE" />
                                        <div class="absolute inset-0 bg-gradient-to-t from-primary/80 to-transparent">
                                        </div>
                                        <div class="absolute bottom-0 p-8 text-white">
                                                <h4 class="font-headline-md mb-2">Corporate</h4>
                                                <p class="font-body-md opacity-80 mb-6">High-impact branding and
                                                        professional environments for summits.</p>
                                                <a class="inline-flex items-center gap-2 font-label-sm uppercase tracking-widest border-b border-white/40 pb-1 hover:border-white transition-all"
                                                        href="#">Explore Service <span
                                                                class="material-symbols-outlined text-sm"
                                                                data-icon="arrow_forward">arrow_forward</span></a>
                                        </div>
                                </div>
                        </div>
                </section>
                <!-- Why Choose Us Section -->
                <section class="py-section-padding px-gutter max-w-container-max mx-auto">
                        <div class="text-center mb-20">
                                <span class="font-label-sm text-secondary tracking-[0.3em] uppercase">Commitment to
                                        Excellence</span>
                                <h3 class="font-display-lg text-primary mt-4">Why Choose Us</h3>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                                <!-- Feature 1 -->
                                <div
                                        class="glass-card p-8 rounded-3xl text-center group hover:bg-primary transition-all duration-500">
                                        <div
                                                class="w-16 h-16 bg-primary-container rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:bg-white transition-colors">
                                                <span
                                                        class="material-symbols-outlined text-white text-3xl group-hover:text-primary">verified</span>
                                        </div>
                                        <h4
                                                class="font-noto-serif font-bold text-xl text-primary mb-3 group-hover:text-white transition-colors">
                                                10+ Years Experience</h4>
                                        <p
                                                class="text-on-surface-variant text-sm group-hover:text-white/80 transition-colors">
                                                A decade of crafting unforgettable architectural experiences.</p>
                                </div>
                                <!-- Feature 2 -->
                                <div
                                        class="glass-card p-8 rounded-3xl text-center group hover:bg-primary transition-all duration-500">
                                        <div
                                                class="w-16 h-16 bg-primary-container rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:bg-white transition-colors">
                                                <span
                                                        class="material-symbols-outlined text-white text-3xl group-hover:text-primary">groups</span>
                                        </div>
                                        <h4
                                                class="font-noto-serif font-bold text-xl text-primary mb-3 group-hover:text-white transition-colors">
                                                Professional Staff</h4>
                                        <p
                                                class="text-on-surface-variant text-sm group-hover:text-white/80 transition-colors">
                                                Dedicated experts ensuring every detail meets the pinnacle of elegance.
                                        </p>
                                </div>
                                <!-- Feature 3 -->
                                <div
                                        class="glass-card p-8 rounded-3xl text-center group hover:bg-primary transition-all duration-500">
                                        <div
                                                class="w-16 h-16 bg-primary-container rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:bg-white transition-colors">
                                                <span
                                                        class="material-symbols-outlined text-white text-3xl group-hover:text-primary">restaurant</span>
                                        </div>
                                        <h4
                                                class="font-noto-serif font-bold text-xl text-primary mb-3 group-hover:text-white transition-colors">
                                                Hygienic Food Prep</h4>
                                        <p
                                                class="text-on-surface-variant text-sm group-hover:text-white/80 transition-colors">
                                                Uncompromising standards in culinary excellence and safety.</p>
                                </div>
                                <!-- Feature 4 -->
                                <div
                                        class="glass-card p-8 rounded-3xl text-center group hover:bg-primary transition-all duration-500">
                                        <div
                                                class="w-16 h-16 bg-primary-container rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:bg-white transition-colors">
                                                <span
                                                        class="material-symbols-outlined text-white text-3xl group-hover:text-primary">palette</span>
                                        </div>
                                        <h4
                                                class="font-noto-serif font-bold text-xl text-primary mb-3 group-hover:text-white transition-colors">
                                                Custom Themes</h4>
                                        <p
                                                class="text-on-surface-variant text-sm group-hover:text-white/80 transition-colors">
                                                Tailored aesthetics designed to reflect your unique personal style.</p>
                                </div>
                        </div>
                </section>
                <!-- Testimonials -->
                <section class="bg-surface-container-low py-section-padding px-gutter">
                        <div class="max-w-container-max mx-auto">
                                <div class="text-center mb-16">
                                        <span
                                                class="font-label-sm text-secondary tracking-[0.3em] uppercase">Testimonials</span>
                                        <h3 class="font-display-lg text-primary mt-4">Voices of Elegance</h3>
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-12">
                                        <!-- Testimonial 1 -->
                                        <div class="glass-card p-10 rounded-2xl relative">
                                                <div class="flex gap-1 text-secondary mb-6">
                                                        <span class="material-symbols-outlined" data-icon="star"
                                                                data-weight="fill">star</span>
                                                        <span class="material-symbols-outlined" data-icon="star"
                                                                data-weight="fill">star</span>
                                                        <span class="material-symbols-outlined" data-icon="star"
                                                                data-weight="fill">star</span>
                                                        <span class="material-symbols-outlined" data-icon="star"
                                                                data-weight="fill">star</span>
                                                        <span class="material-symbols-outlined" data-icon="star"
                                                                data-weight="fill">star</span>
                                                </div>
                                                <p class="font-body-lg italic text-on-surface-variant mb-8">"The
                                                        attention to detail in the silk draping for our gala was beyond
                                                        our expectations. Truly the pinnacle of event design."</p>
                                                <div class="flex items-center gap-4">
                                                        <img class="w-12 h-12 rounded-full object-cover"
                                                                data-alt="A professional portrait of a smiling woman in elegant evening wear, set against a softly blurred luxury event background. The lighting is flattering and high-key, consistent with a premium brand aesthetic of architectural elegance."
                                                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuAo4BvcohCLiZ-J0WiVURhMsLs-dhEWhUjIwMU6w0qXpjS9zPbyqwRNNcwdVhFVRRfs9Cmn5EHhUlN_ef3OaPXtmDyAKswzswEDmixfiM077d1HJLnbcSG8x7VmwIBJ5OnCdc88LAFsf2cIeE02n5NqV8hEetDSsYuKURJ1uRG7nfPhu4vuQ0yNQjDD-BW97MeGAn_xivVph47vPWiLJPDC1FjZ0FsXPrzWnvHGQoqPtOXUeQm-rCdTwdQHlbI1zcmT29jCAZhPgFT9" />
                                                        <div>
                                                                <h5 class="font-semibold text-primary">Alexandra Vance
                                                                </h5>
                                                                <p
                                                                        class="text-xs text-outline uppercase tracking-widest font-inter">
                                                                        Art Director, Vogue Collective</p>
                                                        </div>
                                                </div>
                                        </div>
                                        <!-- Testimonial 2 -->
                                        <div class="glass-card p-10 rounded-2xl relative">
                                                <div class="flex gap-1 text-secondary mb-6">
                                                        <span class="material-symbols-outlined" data-icon="star"
                                                                data-weight="fill">star</span>
                                                        <span class="material-symbols-outlined" data-icon="star"
                                                                data-weight="fill">star</span>
                                                        <span class="material-symbols-outlined" data-icon="star"
                                                                data-weight="fill">star</span>
                                                        <span class="material-symbols-outlined" data-icon="star"
                                                                data-weight="fill">star</span>
                                                        <span class="material-symbols-outlined" data-icon="star"
                                                                data-weight="fill">star</span>
                                                </div>
                                                <p class="font-body-lg italic text-on-surface-variant mb-8">"The marquee
                                                        setup was robust yet airy. They transformed a plain field into a
                                                        royal garden overnight. Exceptional service."</p>
                                                <div class="flex items-center gap-4">
                                                        <img class="w-12 h-12 rounded-full object-cover"
                                                                data-alt="A professional portrait of a man in a tailored suit, looking confident and serene. The background is a minimalist, modern office space with soft lighting, reflecting the upscale demographic of corporate event planners."
                                                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuASLtHkVs_q_p3LRMLJFFA0k20wVtTgyfbbw5oQN31uPdTz9EPtnbHAXDgJG2vYIlZNHQaTzMQ37FujJ-a4Pmodw7v6MN_FnsCW9z41UhQou6sYo7cXkQqHrdamACAZzCPvlPVbB23nRmtmnaYdLr2-Dn2EhAqrclcDDf5ySUrOcaSyYLU_Vw9co-6jm_Zk6r3n6Kffbj_kqbXNybnUChYekbIPfLJQOsogT1-m5d3q4JD25xRDYGVyZ1XAmbE6I4Bh1m1mwjcOF1jd" />
                                                        <div>
                                                                <h5 class="font-semibold text-primary">Julian Thorne
                                                                </h5>
                                                                <p
                                                                        class="text-xs text-outline uppercase tracking-widest font-inter">
                                                                        CEO, Heritage Holdings</p>
                                                        </div>
                                                </div>
                                        </div>
                                        <!-- Testimonial 3 -->
                                        <div class="glass-card p-10 rounded-2xl relative">
                                                <div class="flex gap-1 text-secondary mb-6">
                                                        <span class="material-symbols-outlined" data-icon="star"
                                                                data-weight="fill">star</span>
                                                        <span class="material-symbols-outlined" data-icon="star"
                                                                data-weight="fill">star</span>
                                                        <span class="material-symbols-outlined" data-icon="star"
                                                                data-weight="fill">star</span>
                                                        <span class="material-symbols-outlined" data-icon="star"
                                                                data-weight="fill">star</span>
                                                        <span class="material-symbols-outlined" data-icon="star"
                                                                data-weight="fill">star</span>
                                                </div>
                                                <p class="font-body-lg italic text-on-surface-variant mb-8">"Every
                                                        candle, every flower, every tent peg was perfectly placed. They
                                                        truly understand the architecture of celebration."</p>
                                                <div class="flex items-center gap-4">
                                                        <img class="w-12 h-12 rounded-full object-cover"
                                                                data-alt="A portrait of a sophisticated bride in her wedding gown, with a radiant and joyful expression. The image is taken in a brightly lit, elegant setting with soft white drapes in the background, matching the luxury wedding theme."
                                                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuA5_9cVjI7EzOUOJfT39smJWy_CVY4WthgVIDWodjgEuHeL2JOP0gExFpOcLDyvDGV7tCZ32c8wqCQqXyFfLTiGP2yzlvA74Nvu1Eu1t-EpbEEL15wB3GUfXLGnjLkhJHVdvZzxoHXL0LJzD2odi_grx0JnnJtRgzCYc-gq1XpK0F_X12CmZIu9f-I_EB6RnnPJ0dhFsmkWumwW_adKN-i-5ryFVv90dO4vNOLUzS-CgU3XyjulCytaR_uMGa1bqKY45YSE5s_Z7q3s" />
                                                        <div>
                                                                <h5 class="font-semibold text-primary">Elena Rodriguez
                                                                </h5>
                                                                <p
                                                                        class="text-xs text-outline uppercase tracking-widest font-inter">
                                                                        Luxury Event Planner</p>
                                                        </div>
                                                </div>
                                        </div>
                                </div>
                        </div>
                </section>
                <!-- How It Works Section -->
                <section class="py-section-padding px-gutter max-w-container-max mx-auto">
                        <div class="text-center mb-20">
                                <span class="font-label-sm text-secondary tracking-[0.3em] uppercase">The Journey to
                                        Elegance</span>
                                <h3 class="font-display-lg text-primary mt-4">How It Works</h3>
                        </div>
                        <div class="relative">
                                <!-- Connection Line (Desktop) -->
                                <div
                                        class="hidden lg:block absolute top-1/2 left-0 w-full h-[1px] bg-amber-200/30 -translate-y-1/2 z-0">
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 relative z-10">
                                        <!-- Step 1 -->
                                        <div class="flex flex-col items-center text-center group">
                                                <div
                                                        class="w-20 h-20 bg-surface rounded-full border border-amber-100 shadow-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-500 bg-white">
                                                        <span
                                                                class="material-symbols-outlined text-primary text-4xl">support_agent</span>
                                                </div>
                                                <div
                                                        class="bg-secondary text-white text-[10px] font-bold uppercase tracking-widest px-3 py-1 rounded-full mb-4">
                                                        Step 01</div>
                                                <h4 class="font-noto-serif font-bold text-xl text-primary mb-3">Contact
                                                        Us</h4>
                                                <p class="text-on-surface-variant text-sm px-4">Reach out to share your
                                                        vision and initial event requirements.</p>
                                        </div>

                                        <!-- Step 2 -->
                                        <div class="flex flex-col items-center text-center group">
                                                <div
                                                        class="w-20 h-20 bg-surface rounded-full border border-amber-100 shadow-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-500 bg-white">
                                                        <span
                                                                class="material-symbols-outlined text-primary text-4xl">architecture</span>
                                                </div>
                                                <div
                                                        class="bg-secondary text-white text-[10px] font-bold uppercase tracking-widest px-3 py-1 rounded-full mb-4">
                                                        Step 02</div>
                                                <h4 class="font-noto-serif font-bold text-xl text-primary mb-3">
                                                        Customize Plan</h4>
                                                <p class="text-on-surface-variant text-sm px-4">Collaborate with our
                                                        designers to tailor every architectural detail.</p>
                                        </div>

                                        <!-- Step 3 -->
                                        <div class="flex flex-col items-center text-center group">
                                                <div
                                                        class="w-20 h-20 bg-surface rounded-full border border-amber-100 shadow-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-500 bg-white">
                                                        <span
                                                                class="material-symbols-outlined text-primary text-4xl">event_seat</span>
                                                </div>
                                                <div
                                                        class="bg-secondary text-white text-[10px] font-bold uppercase tracking-widest px-3 py-1 rounded-full mb-4">
                                                        Step 03</div>
                                                <h4 class="font-noto-serif font-bold text-xl text-primary mb-3">Setup &
                                                        Execution</h4>
                                                <p class="text-on-surface-variant text-sm px-4">Our professional staff
                                                        manages the complete installation with precision.</p>
                                        </div>

                                        <!-- Step 4 -->
                                        <div class="flex flex-col items-center text-center group">
                                                <div
                                                        class="w-20 h-20 bg-primary rounded-full shadow-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-500">
                                                        <span
                                                                class="material-symbols-outlined text-white text-4xl">celebration</span>
                                                </div>
                                                <div
                                                        class="bg-secondary text-white text-[10px] font-bold uppercase tracking-widest px-3 py-1 rounded-full mb-4">
                                                        Step 04</div>
                                                <h4 class="font-noto-serif font-bold text-xl text-primary mb-3">Enjoy
                                                        Event</h4>
                                                <p class="text-on-surface-variant text-sm px-4">Relax and experience the
                                                        pinnacle of elegance at your celebration.</p>
                                        </div>
                                </div>
                        </div>
                </section>
        </main>
        <!-- Sticky Buttons -->
        <div class="fixed bottom-24 right-8 z-40 flex flex-col gap-4">
                <a class="w-14 h-14 bg-[#25D366] text-white rounded-full flex items-center justify-center shadow-xl hover:scale-110 transition-transform active:scale-95"
                        href="https://wa.me/+919992206990" target="_blank">
                        <svg class="w-8 h-8 fill-current" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path
                                        d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z" />
                        </svg>
                </a>
                <button
                        class="bg-primary text-on-primary px-8 py-4 rounded-full font-label-sm uppercase tracking-widest shadow-2xl hover:scale-105 transition-transform active:scale-95 hidden md:block">
                        Instant Quote
                </button>
        </div>
        <!-- BottomNavBar -->
        <nav
                class="md:hidden fixed bottom-0 left-0 w-full flex justify-around items-center h-20 pb-safe px-4 bg-white/80 backdrop-blur-xl border-t border-amber-100/30 shadow-[0_-4px_20px_rgba(128,0,0,0.05)] z-50 rounded-t-2xl">
                <div class="flex flex-col items-center justify-center text-red-900 scale-110">
                        <span class="material-symbols-outlined" data-icon="event">event</span>
                        <span class="font-noto-serif text-[10px] uppercase tracking-tighter mt-1">Events</span>
                </div>
                <div class="flex flex-col items-center justify-center text-slate-400">
                        <span class="material-symbols-outlined" data-icon="auto_awesome">auto_awesome</span>
                        <span class="font-noto-serif text-[10px] uppercase tracking-tighter mt-1">Gallery</span>
                </div>
                <div class="flex flex-col items-center justify-center text-slate-400">
                        <span class="material-symbols-outlined" data-icon="calendar_month">calendar_month</span>
                        <span class="font-noto-serif text-[10px] uppercase tracking-tighter mt-1">Booking</span>
                </div>
                <div class="flex flex-col items-center justify-center text-slate-400">
                        <span class="material-symbols-outlined" data-icon="contact_support">contact_support</span>
                        <span class="font-noto-serif text-[10px] uppercase tracking-tighter mt-1">Contact</span>
                </div>
        </nav>
        <!-- Footer -->
        <?php include "include/footer.php"; ?>

</body>

</html>