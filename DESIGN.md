---
name: Lumina Tech Light
colors:
  surface: '#fef7ff'
  surface-dim: '#ded7e4'
  surface-bright: '#fef7ff'
  surface-container-lowest: '#ffffff'
  surface-container-low: '#f8f1fe'
  surface-container: '#f3ebf8'
  surface-container-high: '#ede5f3'
  surface-container-highest: '#e7e0ed'
  on-surface: '#1d1a23'
  on-surface-variant: '#494454'
  inverse-surface: '#322f39'
  inverse-on-surface: '#f5eefb'
  outline: '#7b7486'
  outline-variant: '#cbc3d7'
  surface-tint: '#6d3bd7'
  primary: '#6b38d4'
  on-primary: '#ffffff'
  primary-container: '#8455ef'
  on-primary-container: '#fffbff'
  inverse-primary: '#d0bcff'
  secondary: '#00687a'
  on-secondary: '#ffffff'
  secondary-container: '#57dffe'
  on-secondary-container: '#006172'
  tertiary: '#855000'
  on-tertiary: '#ffffff'
  tertiary-container: '#a76500'
  on-tertiary-container: '#fffbff'
  error: '#ba1a1a'
  on-error: '#ffffff'
  error-container: '#ffdad6'
  on-error-container: '#93000a'
  primary-fixed: '#e9ddff'
  primary-fixed-dim: '#d0bcff'
  on-primary-fixed: '#23005c'
  on-primary-fixed-variant: '#5516be'
  secondary-fixed: '#acedff'
  secondary-fixed-dim: '#4cd7f6'
  on-secondary-fixed: '#001f26'
  on-secondary-fixed-variant: '#004e5c'
  tertiary-fixed: '#ffdcbb'
  tertiary-fixed-dim: '#ffb869'
  on-tertiary-fixed: '#2c1700'
  on-tertiary-fixed-variant: '#673d00'
  background: '#fef7ff'
  on-background: '#1d1a23'
  surface-variant: '#e7e0ed'
typography:
  display-lg:
    fontFamily: Sora
    fontSize: 72px
    fontWeight: '700'
    lineHeight: '1.1'
    letterSpacing: -0.02em
  display-lg-mobile:
    fontFamily: Sora
    fontSize: 40px
    fontWeight: '700'
    lineHeight: '1.2'
    letterSpacing: -0.01em
  headline-lg:
    fontFamily: Sora
    fontSize: 48px
    fontWeight: '600'
    lineHeight: '1.2'
  headline-lg-mobile:
    fontFamily: Sora
    fontSize: 32px
    fontWeight: '600'
    lineHeight: '1.2'
  headline-md:
    fontFamily: Sora
    fontSize: 32px
    fontWeight: '600'
    lineHeight: '1.3'
  body-lg:
    fontFamily: Sora
    fontSize: 18px
    fontWeight: '400'
    lineHeight: '1.6'
  body-md:
    fontFamily: Sora
    fontSize: 16px
    fontWeight: '400'
    lineHeight: '1.6'
  label-md:
    fontFamily: Sora
    fontSize: 14px
    fontWeight: '600'
    lineHeight: '1.4'
    letterSpacing: 0.05em
  caption:
    fontFamily: Sora
    fontSize: 12px
    fontWeight: '400'
    lineHeight: '1.4'
rounded:
  sm: 0.25rem
  DEFAULT: 0.5rem
  md: 0.75rem
  lg: 1rem
  xl: 1.5rem
  full: 9999px
spacing:
  base: 8px
  xs: 4px
  sm: 12px
  md: 24px
  lg: 48px
  xl: 80px
  container-max: 1280px
  gutter: 24px
---

## Brand & Style

The design system embodies a fusion of high-fashion editorial aesthetics and cutting-edge wearable technology. It targets a sophisticated, tech-literate audience that values both form and function. The visual language is defined by **Minimalism** with a **Tech-Forward** edge, prioritizing clarity, generous whitespace, and precise execution.

The emotional response should be one of "effortless intelligence"—feeling premium, airy, and hyper-modern. By utilizing high-contrast typography against an expansive light canvas, the design system creates a luxury atmosphere where the product remains the undisputed focal point.

## Colors

The palette is anchored in a high-key tonal range to ensure an "airy" and "luminous" feel. 

- **Surface & Brightness**: Use `#FFFFFF` for primary content containers and cards to lift them off the `#F8FAFC` base canvas.
- **Accents**: The "Electric Purple" primary color is reserved for critical calls to action and brand-defining moments. "Neon Cyan" serves as a secondary accent for data visualization, technical highlights, or subtle hover states.
- **Contrast**: Deep Slate text provides maximum legibility and a grounded, premium feel against the light background, while Slate is used for metadata and auxiliary descriptions.

## Typography

This design system utilizes **Sora** across all levels to maintain a cohesive, geometric, and modern tech aesthetic. 

- **Hierarchy**: Use `display-lg` for hero sections to create a high-fashion editorial impact. 
- **Character**: Headlines should utilize tighter letter spacing (`-0.02em`) to appear more intentional and "designed."
- **Labels**: Small labels and overlines should be set in uppercase with increased letter spacing to provide a clear technical contrast to the fluid body copy.

## Layout & Spacing

The layout follows a **Fluid Grid** philosophy with generous outer margins to maintain the airy feel.

- **Grid**: A 12-column system for desktop, shifting to 4 columns for mobile. 
- **Rhythm**: Vertical rhythm is driven by the 8px base unit. Sections should be separated by `xl` (80px) or more to emphasize the "luxury" of space.
- **Alignment**: Favor asymmetrical layouts for product showcases to mimic high-fashion magazine spreads, while keeping functional SaaS elements (like dashboards or feature grids) strictly aligned to the 12-column grid.

## Elevation & Depth

To maintain a minimalist and "flat-plus" aesthetic, elevation is handled primarily through **Tonal Layers** and **Low-Contrast Outlines**.

- **Shadows**: Use extremely soft, ambient shadows (e.g., `0 20px 40px rgba(15, 23, 42, 0.04)`) only for floating elements like navigation bars or primary product cards.
- **Borders**: Define boundaries using 1px strokes in a very light slate (`#E2E8F0`). Avoid heavy borders; the goal is for the UI to feel light and integrated.
- **Glassmorphism**: Apply a subtle backdrop blur (12px) to the global navigation bar to provide depth without cluttering the visual field.

## Shapes

The shape language is defined by **Round Eight** (0.5rem / 8px). This level of roundedness balances the geometric precision of the typography with a friendly, approachable tech feel.

- **Standard Elements**: Buttons and input fields use the base `0.5rem` radius.
- **Large Elements**: Product cards and image containers use `rounded-xl` (1.5rem) to soften the overall composition and frame photography elegantly.
- **Pills**: Use full-round caps (pill shape) only for status chips or small tags.

## Components

- **Buttons**: Primary buttons are solid Electric Purple with white text. Secondary buttons should be "ghost" style with a 1px Slate border and Deep Slate text.
- **Cards**: Use `Surface Bright` (#FFFFFF) backgrounds. Cards should have a 1px border (`#E2E8F0`) rather than heavy shadows to maintain the minimalist aesthetic.
- **Inputs**: Field backgrounds should be `Surface` (#F8FAFC) with a 1px border that transitions to Primary on focus. 
- **Chips/Badges**: Use light tints of the primary or secondary colors (e.g., Purple at 10% opacity) with high-contrast text for technical specs or categories.
- **Lists**: Interactive lists should feature a subtle horizontal divider and a "hover-lift" effect—shifting slightly to the right with a Neon Cyan accent indicator.