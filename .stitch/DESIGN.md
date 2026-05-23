# Design System: Sacred Canvas Missions
**Project ID:** 13749188259099098991

## 1. Visual Theme & Atmosphere

The "Sacred Canvas" design system creates an expansive, light-filled environment that facilitates a higher calling. It balances the authoritative weight of global mission work with the ethereal, uplifting nature of spiritual service. The interface uses **Intentional Asymmetry** and **Tonal Depth** to move beyond generic templates, creating breathing room through generous whitespace (`spacing-16` or `spacing-20`) that suggests peace and focus. Overlapping editorial typography and "floating" elements create a dynamic, alive platform rather than a static bureaucratic interface.

## 2. Color Palette & Roles

### Primary Colors
- **Deep Navy Ink** (`#001c40`) — Primary actions, headings, key UI elements. Rich, ink-like depth.
- **Navy Container** (`#001c40`) — Card backgrounds, primary buttons, elevated surfaces.
- **On Primary** (`#ffffff`) — Text on primary backgrounds.

### Secondary Colors
- **Mission Red** (`#c20726`) — Critical alerts, high-energy CTAs, urgent actions. Powerful and sparingly used.
- **Red Container** (`#e02837`) — Secondary button backgrounds, warning states.

### Tertiary Colors
- **Sacred Gold** (`#FACC15`) — Celebration moments, "fully funded" states, spiritual highlights. Represents light and value.
- **Gold Container** (`#cea700`) — Tertiary button backgrounds, progress indicators.

### Surface Colors (The "No-Line" Rule)
- **Surface** (`#f8f9fa`) — Main application background.
- **Surface Container Low** (`#f3f4f5`) — Sidebars, secondary navigation areas.
- **Surface Container Lowest** (`#ffffff`) — Content cards, primary data displays (creates subtle "lift").
- **Surface Container High** (`#e7e8e9`) — Inactive states, grouped metadata.
- **Surface Bright** (`#f8f9fa`) — Elevated surfaces requiring emphasis.

### Text Colors
- **On Surface** (`#191c1d`) — Primary text (avoid pure black).
- **On Surface Variant** (`#44474e`) — Secondary text, metadata.
- **Outline** (`#74777f`) — Ghost borders (15% opacity if required).
- **Outline Variant** (`#c4c6cf`) — Subtle dividers.

### Gradient Signature
- **Primary CTA Gradient** — Linear gradient from `#001c40` to `#001c40` (ink-like depth for buttons and hero backgrounds).

## 3. Typography Rules

### Font Families
- **Headlines (Manrope):** Geometric clarity with modern character. Large-scale headlines use tight tracking (-2%) for cohesive editorial look.
- **Body & Labels (Inter):** Highly legible workhorse for complex data. Provides "Trustworthy" and "Professional" foundation.

### Type Scale
- **Display Large:** Hero headlines (Manrope, 48-56px, font-black, tracking-tighter).
- **Headline Medium:** Section titles (Manrope, 28-32px, font-bold).
- **Title Small:** Card titles (Manrope, 20-24px, font-bold).
- **Body Large:** Primary content (Inter, 16-18px, font-normal).
- **Body Medium:** Secondary text (Inter, 14px).
- **Label Small:** Metadata, badges (Inter, 10-12px, font-bold, uppercase, tracking-widest).

### Typography Patterns
- Use `display-md` for page titles paired with `label-md` "kicker" in Mission Red or Sacred Gold.
- Headlines should be tracked slightly tighter (-2%) for editorial cohesion.
- Body text uses Inter for maximum legibility at small sizes.

## 4. Component Stylings

### Buttons
- **Primary:** Gradient from Deep Navy Ink to Navy Container, `rounded-md` (0.75rem/12px), high contrast white text. Shadow: `shadow-xl shadow-primary-container/20`.
- **Secondary:** Surface Container Highest background with On Surface text. No border (follows "No-Line" rule).
- **Tertiary (Spiritual CTA):** Sacred Gold (`#FACC15`) sparingly for "Donate" or "Impact" actions.

### Cards & Containers
- **Corner Roundness:** `rounded-3xl` (24px) for large cards, `rounded-xl` (16px) for medium, `rounded-md` (12px) for buttons.
- **Background:** Surface Container Lowest (`#ffffff`) for content cards.
- **Shadow:** Whisper-soft diffused shadows (blur 40-60px, opacity 4-6%, tinted with on_surface color).
- **NO 1px BORDERS:** Boundaries defined solely through background color shifts.

### Input Fields
- **Background:** Surface Container Low (`#f3f4f5`).
- **Focus State:** Background shifts to Surface Container Lowest with subtle 2px Primary Fixed glow. No harsh black outlines.

### Progress Indicators
- **Progress Orbs:** Soft, glowing circular indicators in Sacred Gold (`#FACC15`) instead of standard bar loaders.

### Badges & Status
- **Payment Status:** 
  - Fully Funded: Green background (`#dcfce7`) with green text (`#166534`).
  - Partial: Amber background (`#fef3c7`) with amber text (`#92400e`).
  - Awaiting Deposit: Rose background (`#ffe4e6`) with rose text (`#be123c`).

## 5. Layout Principles

### Spacing
- **Extreme Whitespace:** If you think there is enough room, add 16px more.
- **Section Padding:** `spacing-16` (64px) or `spacing-20` (80px) between major sections.
- **Card Padding:** `p-8` (32px) internal padding for content cards.

### Grid System
- **Bento Grid Layout:** Asymmetric card arrangements (8+4 columns, 6+6 columns) rather than rigid equal grids.
- **Break the Grid:** Allow editorial typography to overlap or extend beyond strict grid boundaries.

### Navigation
- **Glassmorphism:** Floating navigation bars use semi-transparent surface colors with `backdrop-blur` (12px-20px).
- **Active State:** Primary Container background with white text and subtle shadow.
- **Hover State:** `translate-x-1` micro-animation on sidebar items.

### Responsive Behavior
- **Desktop:** Full sidebar + bento grid layouts.
- **Mobile:** Bottom navigation bar with glassmorphism, stacked single-column layouts.

## 6. Iconography

- **System:** Material Symbols Outlined (Google Fonts).
- **Usage:** Icons paired with labels for clarity. Size 16-24px depending on context.
- **Key Icons:**
  - `flight_takeoff` — Trips
  - `dashboard` — Overview
  - `payments` — Finances
  - `group` — Groups/Team
  - `check_circle` — Success states
  - `location_on` — Location
  - `calendar_today` — Dates

## 7. Do's and Don'ts

### Do:
- Use extreme white space (add 16px more than you think needed).
- Use Sacred Gold for moments of celebration ("Trip Fully Funded").
- Lean into Manrope typeface for large, inspiring quotes.
- Use glassmorphism for floating navigation elements.
- Apply the "No-Line" rule — define boundaries through background color only.

### Don't:
- Use 1px solid borders — creates a "grid-lock" stressful feel.
- Use Mission Red for anything other than critical alerts or high-energy CTAs.
- Use pure black (#000000) — always use On Surface (`#191c1d`).
- Clutter the interface — maintain breathing room.
- Use standard progress bars — use Progress Orbs in Sacred Gold instead.

## 8. Shortcodes Reference

- `[mission_trips_grid]` — Homepage trip cards grid
- `[mission_trip_details id="X"]` — Single trip display
- `[mission_join_trip id="X"]` — Trip join button with card
- `[mission_register]` — Registration form
- `[mission_login]` — Login form
- `[mission_dashboard]` — User/Leader dashboard
