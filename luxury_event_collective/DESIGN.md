---
name: Luxury Event Collective
colors:
  surface: '#fbf9f5'
  surface-dim: '#dbdad6'
  surface-bright: '#fbf9f5'
  surface-container-lowest: '#ffffff'
  surface-container-low: '#f5f3ef'
  surface-container: '#efeeea'
  surface-container-high: '#eae8e4'
  surface-container-highest: '#e4e2de'
  on-surface: '#1b1c1a'
  on-surface-variant: '#5a413d'
  inverse-surface: '#30312e'
  inverse-on-surface: '#f2f0ed'
  outline: '#8e706c'
  outline-variant: '#e2bfb9'
  surface-tint: '#b22b1d'
  primary: '#570000'
  on-primary: '#ffffff'
  primary-container: '#800000'
  on-primary-container: '#ff8371'
  inverse-primary: '#ffb4a8'
  secondary: '#735c00'
  on-secondary: '#ffffff'
  secondary-container: '#fed65b'
  on-secondary-container: '#745c00'
  tertiary: '#262818'
  on-tertiary: '#ffffff'
  tertiary-container: '#3c3e2d'
  on-tertiary-container: '#a8a992'
  error: '#ba1a1a'
  on-error: '#ffffff'
  error-container: '#ffdad6'
  on-error-container: '#93000a'
  primary-fixed: '#ffdad4'
  primary-fixed-dim: '#ffb4a8'
  on-primary-fixed: '#410000'
  on-primary-fixed-variant: '#8f0f07'
  secondary-fixed: '#ffe088'
  secondary-fixed-dim: '#e9c349'
  on-secondary-fixed: '#241a00'
  on-secondary-fixed-variant: '#574500'
  tertiary-fixed: '#e4e4cc'
  tertiary-fixed-dim: '#c8c8b0'
  on-tertiary-fixed: '#1b1d0e'
  on-tertiary-fixed-variant: '#474836'
  background: '#fbf9f5'
  on-background: '#1b1c1a'
  surface-variant: '#e4e2de'
typography:
  display-xl:
    fontFamily: notoSerif
    fontSize: 64px
    fontWeight: '700'
    lineHeight: 72px
    letterSpacing: -0.02em
  display-lg:
    fontFamily: notoSerif
    fontSize: 48px
    fontWeight: '600'
    lineHeight: 56px
    letterSpacing: -0.01em
  headline-md:
    fontFamily: notoSerif
    fontSize: 32px
    fontWeight: '500'
    lineHeight: 40px
  body-lg:
    fontFamily: inter
    fontSize: 18px
    fontWeight: '400'
    lineHeight: 28px
  body-md:
    fontFamily: inter
    fontSize: 16px
    fontWeight: '400'
    lineHeight: 24px
  label-sm:
    fontFamily: inter
    fontSize: 12px
    fontWeight: '600'
    lineHeight: 16px
    letterSpacing: 0.1em
rounded:
  sm: 0.25rem
  DEFAULT: 0.5rem
  md: 0.75rem
  lg: 1rem
  xl: 1.5rem
  full: 9999px
spacing:
  unit: 8px
  container-max: 1280px
  gutter: 24px
  margin: 32px
  section-padding: 120px
---

## Brand & Style
The design system is engineered to evoke the atmosphere of a high-end gala. It targets an affluent demographic seeking bespoke event planning, tenting, and decor services. The brand personality is one of "Architectural Elegance"—blending the structural precision of premium tenting with the warmth of festive celebration.

The visual style merges three contemporary movements:
- **Minimalism:** Massive whitespace and editorial layouts to emphasize high-resolution photography.
- **Glassmorphism:** Frosted, semi-transparent layers used for navigation and overlays to simulate the airy quality of silk and marquee fabrics.
- **Subtle Neumorphism:** Used sparingly for tactile feedback on interactive elements, creating a soft, "pressed" look that mimics luxury upholstery and high-quality stationery.

The emotional response is one of safety, opulence, and anticipatory joy. Every interaction should feel like an invitation.

## Colors
This design system utilizes a palette that balances heritage with modern luxury. 

- **Ivory White (#FDFBF7):** The primary canvas. It provides a warmer, more expensive feel than pure white, mimicking high-grade linen.
- **Deep Maroon (#800000):** Used for primary actions, high-level headers, and critical brand moments. It conveys authority and festive depth.
- **Royal Gold (#D4AF37):** Reserved for accents, borders, and iconography. It should be applied with restraint to maintain a premium feel.
- **Soft Beige (#F5F5DC):** Used for secondary surfaces and background sections to provide subtle contrast against the Ivory White.

Gradients should be extremely soft, moving from Soft Beige to Ivory White to simulate the way light diffuses through tent fabric.

## Typography
The typography strategy relies on a classic serif and sans-serif pairing. 

**Noto Serif** is used for all headlines and display text. It provides the literary and authoritative "editorial" voice necessary for luxury services. High-level headers should utilize tighter letter-spacing to appear more modern.

**Inter** is used for all functional text, body copy, and navigation. Its utilitarian nature balances the romanticism of the serif, ensuring the interface remains highly readable and trustworthy. 

Special attention is paid to the **Label-SM** style, which is often used for category tags or small subtitles, utilizing increased letter-spacing and uppercase styling to mimic high-end jewelry branding.

## Layout & Spacing
The design system employs a **Fixed Grid** layout for desktop (12 columns) to maintain a controlled, gallery-like experience. Large "hero" sections utilize generous vertical padding (120px+) to allow the imagery and typography to breathe.

- **Rhythm:** An 8px base unit drives all spacing decisions.
- **Negative Space:** Whitespace is treated as a design element itself, used to separate premium service tiers and emphasize the quality of the "Event Gallery" sections.
- **Alignment:** Content is generally center-aligned for landing pages to increase the sense of ceremony, while functional dashboard or booking areas shift to a traditional left-aligned grid.

## Elevation & Depth
Depth in this design system is achieved through a "layered silk" approach rather than traditional heavy shadows.

- **Backdrop Blurs:** Navigation bars and modal windows use a 20px blur with a 70% opacity Ivory White tint. This creates a glassmorphism effect that suggests transparency and light.
- **Ambient Glows:** Instead of black shadows, use ultra-diffused shadows with a hint of Royal Gold or Deep Maroon (opacity 5-8%) to suggest warmth and lighting from candles or chandeliers.
- **Tactile Indentations:** For input fields and secondary buttons, a subtle neumorphic "inset" shadow is used to give the interface a soft, physical feel, as if the UI is pressed into heavy cardstock.

## Shapes
The shape language is "Softly Architectural." It avoids the clinical feel of sharp corners while staying away from the playfulness of overly bubbly shapes.

- **Standard Radius:** A 0.5rem (8px) radius is the default for buttons and small cards.
- **Large Components:** Imagery and main content containers use a 1.5rem (24px) radius to soften the visual impact of large blocks.
- **Interactive Elements:** Checkboxes and toggle tracks utilize the same 8px rounding, while radio buttons remain perfect circles to denote choice and elegance.

## Components
Consistent styling across components ensures the premium feel is maintained throughout the user journey:

- **Buttons:** Primary buttons are solid Deep Maroon with white text. Secondary buttons use a glassmorphic style with a Royal Gold border (1px) and a subtle neumorphic "lift" on hover.
- **Cards:** Event cards feature high-resolution imagery with a "frosted" overlay at the bottom for text. They should have no visible border, relying on a soft ambient shadow for separation.
- **Input Fields:** These use the Soft Beige background with a subtle inset shadow to appear recessed into the page. On focus, the border transitions to a 1px Royal Gold line.
- **Date/Time Pickers:** Styled as elegant calendars using Noto Serif for dates, emphasizing the "Special Occasion" nature of the booking.
- **Progress Steppers:** Used for the multi-step booking process, these should be thin, gold lines with serif numbers, reminiscent of a luxury watch dial.
- **Chips/Filters:** Small, pill-shaped elements with a light Royal Gold tint and 10% opacity background, used for filtering event types (e.g., "Wedding," "Corporate," "Gala").