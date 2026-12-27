# DESIGN.md — Warm Daylight Summer Hyprland

Design specification for Assignment 2 (Online Application / Registration Form with PHP).

## 1. Aesthetic Direction
- **Theme:** Light-only warm summer palette styled after a crisp **Hyprland Linux tiling window manager** rice (daylight edition).
- **Layout Inspiration:** Floating **Waybar** top status pill, rounded tiled panes with smooth active focus borders, and a cursor-reactive **launcher dock**.
- **Explicit Bans:** No dark mode, no neon purple/magenta cyberpunk glow, no cramped legacy bootstrap tables.

## 2. Summer Color Tokens
| Token | Hex | Usage |
| :--- | :--- | :--- |
| `--bg-cream` | `#FBF8F1` | Warm sunlit paper canvas |
| `--bg-sand` | `#F2EDE0` | Secondary tiled backdrop |
| `--bg-tile` | `#FFFFFF` | Floating Hyprland window tiles |
| `--ink-primary` | `#1E242B` | Deep slate ink text |
| `--ink-secondary` | `#4A5560` | Body & labels |
| `--ink-muted` | `#74808C` | Monospace metadata & hints |
| `--sky` | `#2B7EC9` | Primary sky-blue accent |
| `--sky-soft` | `#E3F1FC` | Soft sky tint |
| `--grass` | `#2C8256` | Grass-green success & status accent |
| `--grass-soft` | `#E3F4EB` | Soft meadow tint |
| `--sun` | `#C97A1B` | Warm amber/sunlight highlight |
| `--sun-soft` | `#FDF2DC` | Soft sunlit tint |
| `--border-tile` | `#D7E0DC` | Inactive tile border |

## 3. Typography
- **UI & Headings:** `Plus Jakarta Sans` (clean, friendly, crisp geometry)
- **Editorial Accent:** `Instrument Serif` (optional italic emphasis)
- **Waybar / Metadata / IDs:** `JetBrains Mono` (tabular numerals, clock, workspace pills, ref ID)

## 4. Motion Grammar (Anime.js + jQuery + Magnetic Pointer Physics)
- **Tile Entrance:** Smooth Hyprland-like scale/pop-in stagger (`0.96 -> 1`, `translateY: 16px -> 0`) on page load via `Anime.js`.
- **Cursor-Reactive Icons (`.mag-icon`):** Smooth spring-interpolated magnetic displacement as the cursor moves across dock and tile header icons.
- **Active Tile Focus:** Smooth sky-blue → grass-green border highlight when interacting with inputs inside a window tile.
- **Accessibility:** Honors `prefers-reduced-motion: reduce`.
