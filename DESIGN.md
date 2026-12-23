---
name: Dear Coffee
description: A cafe laid as a cement-tile floor, with the conversation as its one large plain tile.
colors:
  tile-green: "#0e5a47"
  tile-green-deep: "#093f32"
  green-wash: "#d8e8e0"
  turmeric: "#e8a91d"
  turmeric-deep: "#cf9310"
  cobalt: "#2440a8"
  cobalt-wash: "#e1e5f6"
  glaze: "#f4f6f2"
  glaze-soft: "#e3ebe6"
  grout: "#c3cdc7"
  canvas: "#dfe6e2"
  ink: "#14241f"
  ink-soft: "#40524b"
  ink-faint: "#56665f"
  line-strong: "#a9b8b0"
  border-strong: "#8ea198"
  chili: "#a3302a"
  chili-wash: "#fbeae8"
  chili-line: "#e5b3ae"
  warning: "#6b4a05"
  warning-wash: "#fbf0d3"
typography:
  display-hero:
    fontFamily: "Red Hat Display, Hiragino Kaku Gothic ProN, Yu Gothic UI, Meiryo, ui-sans-serif, system-ui, sans-serif"
    fontSize: "clamp(64px, min(12.6vw, 22vh), 190px)"
    fontWeight: 900
    lineHeight: 0.86
    letterSpacing: "-0.035em"
  display:
    fontFamily: "Red Hat Display, Hiragino Kaku Gothic ProN, Yu Gothic UI, Meiryo, ui-sans-serif, system-ui, sans-serif"
    fontSize: "clamp(38px, min(5.4vw, 8.6vh), 80px)"
    fontWeight: 900
    lineHeight: 0.98
    letterSpacing: "-0.03em"
  headline:
    fontFamily: "Red Hat Display, Hiragino Kaku Gothic ProN, Yu Gothic UI, Meiryo, ui-sans-serif, system-ui, sans-serif"
    fontSize: "clamp(28px, 2.9vw, 42px)"
    fontWeight: 900
    lineHeight: 1.08
    letterSpacing: "-0.02em"
  title:
    fontFamily: "Red Hat Display, Hiragino Kaku Gothic ProN, Yu Gothic UI, Meiryo, ui-sans-serif, system-ui, sans-serif"
    fontSize: "clamp(16px, 1.65vw, 25px)"
    fontWeight: 900
    lineHeight: 1.08
  title-sm:
    fontFamily: "Red Hat Display, Hiragino Kaku Gothic ProN, Yu Gothic UI, Meiryo, ui-sans-serif, system-ui, sans-serif"
    fontSize: "16px"
    fontWeight: 700
    lineHeight: 1.25
  body:
    fontFamily: "Red Hat Text, Hiragino Kaku Gothic ProN, Yu Gothic UI, Meiryo, ui-sans-serif, system-ui, sans-serif"
    fontSize: "16px"
    fontWeight: 400
    lineHeight: 1.55
  label:
    fontFamily: "Red Hat Text, Hiragino Kaku Gothic ProN, Yu Gothic UI, Meiryo, ui-sans-serif, system-ui, sans-serif"
    fontSize: "13px"
    fontWeight: 600
rounded:
  tile: "0px"
  control-inner: "9px"
  control: "14px"
  pill: "999px"
spacing:
  grout: "3px"
  gap: "8px"
  tile-compact: "14px"
  tile-label: "18px"
  chat-inset: "28px"
  tile-pad: "30px"
components:
  button-send:
    backgroundColor: "{colors.turmeric}"
    textColor: "{colors.ink}"
    typography: "{typography.title-sm}"
    rounded: "{rounded.control-inner}"
    padding: "0 26px"
    height: "50px"
  button-send-hover:
    backgroundColor: "{colors.turmeric-deep}"
  button-primary:
    backgroundColor: "{colors.turmeric}"
    textColor: "{colors.ink}"
    rounded: "{rounded.control-inner}"
    padding: "8px 16px"
    height: "44px"
  button-primary-hover:
    backgroundColor: "{colors.turmeric-deep}"
  button-secondary:
    backgroundColor: "{colors.glaze}"
    textColor: "{colors.ink}"
    rounded: "{rounded.control-inner}"
    padding: "8px 16px"
    height: "44px"
  button-secondary-hover:
    backgroundColor: "{colors.glaze-soft}"
  button-danger:
    backgroundColor: "{colors.chili}"
    textColor: "{colors.glaze}"
    rounded: "{rounded.control-inner}"
    padding: "8px 16px"
    height: "44px"
  composer:
    backgroundColor: "{colors.glaze}"
    textColor: "{colors.ink}"
    rounded: "{rounded.control}"
    padding: "6px 6px 6px 18px"
    height: "66px"
  input:
    backgroundColor: "{colors.glaze}"
    textColor: "{colors.ink}"
    rounded: "{rounded.control-inner}"
    padding: "8px 12px"
  chip-starter:
    backgroundColor: "{colors.glaze}"
    textColor: "{colors.ink}"
    rounded: "{rounded.pill}"
    padding: "0 15px"
    height: "36px"
  chip-starter-hover:
    backgroundColor: "{colors.ink}"
    textColor: "{colors.glaze}"
  nav-tile:
    backgroundColor: "{colors.glaze}"
    textColor: "{colors.ink}"
    typography: "{typography.title}"
    rounded: "{rounded.tile}"
    padding: "{spacing.tile-label}"
  nav-tile-hover:
    backgroundColor: "{colors.green-wash}"
  nav-tile-current:
    backgroundColor: "{colors.tile-green}"
    textColor: "{colors.glaze}"
  nav-tile-reservation:
    backgroundColor: "{colors.turmeric}"
    textColor: "{colors.ink}"
  title-tile:
    backgroundColor: "{colors.tile-green}"
    textColor: "{colors.glaze}"
    rounded: "{rounded.tile}"
    padding: "{spacing.tile-pad}"
  bubble-barista:
    backgroundColor: "{colors.glaze-soft}"
    textColor: "{colors.ink}"
    rounded: "{rounded.control}"
    padding: "12px 18px"
  bubble-guest:
    backgroundColor: "{colors.cobalt}"
    textColor: "{colors.glaze}"
    rounded: "{rounded.control}"
    padding: "12px 18px"
  result-tile:
    backgroundColor: "{colors.glaze}"
    textColor: "{colors.ink}"
    rounded: "{rounded.tile}"
    padding: "12px 14px"
---

# Design System: Dear Coffee

## Overview

**Creative North Star: "Lantai Tegel"**

The cafe is its own cement-tile floor, and the conversation is the one large plain tile laid into it. The system takes its material from tegel kunci: square fields of flat glaze colour, thin grey-green grout between them, and authored vector motifs built from coffee beans and quarter circles. Glaze white, deep green, turmeric yellow and cobalt blue carry everything; there is no second decorative layer on top.

The guest stage is one full screen divided on a tile grid. It is dense in structure and calm inside each tile: a tile holds one thing (a name, a greeting, a conversation, a destination) and its edge is the grout around it. The admin panel is the same floor at working density, with the same palette, faces and grout, but ordinary tables and forms inside the tiles.

Menu, seating and scene illustrations in `public/images` are inherited from the base project. They sit inside tiles and are not part of the palette; do not sample colours from them.

**Key Characteristics:**
- Square tiles separated by 3px grout; flat colour, no drop shadows.
- Conversation is the largest plain glaze tile; everything else is arranged around it.
- Two motif tiles (bean, cup) drawn in the same five colours as the interface.
- Heavy Red Hat Display headings set directly on solid tiles.
- Motif tiles quarter-turn while the barista is listening or thinking, then settle.

## Colors

A full glaze palette used as solid fields: one white, one green, one yellow, one blue, joined by grout.

### Primary
- **Tile Green** (`tile-green`): the brand field. Greeting, opening and scene title tiles, the admin page-title band and login head, current navigation and selected tabs, completed result tiles, status and progress. **Deep Green** (`tile-green-deep`) is its hover.
- **Green Wash** (`green-wash`): hover on glaze tiles, rows and secondary controls; admin success background.

### Secondary
- **Turmeric** (`turmeric`): the action and notice colour. Enter, Send, Reserve, Back and Close tiles, admin primary buttons, the current admin section, banners and notices. As text it appears only on Tile Green, for the second line of a display heading. **Turmeric Deep** (`turmeric-deep`) is its hover.

### Tertiary
- **Cobalt** (`cobalt`): focus rings, the guest's own chat bubbles, the listening microphone, one navigation tile and list headings. **Cobalt Wash** (`cobalt-wash`) marks messages from the human team and the composer's focus halo.

### Neutral
- **Glaze White** (`glaze`): the plain tile; default surface and the text colour on green and cobalt.
- **Soft Glaze** (`glaze-soft`): barista bubbles, photo placeholders, quiet hover.
- **Grout** (`grout`): the line between tiles, and the guest page background behind them.
- **Canvas** (`canvas`): admin page background.
- **Ink**, **Soft Ink**, **Faint Ink** (`ink`, `ink-soft`, `ink-faint`): text in three steps; Ink is also the 2px outline of the composer, starter chips and tile buttons.
- **Line Strong** (`line-strong`, guest) and **Border Strong** (`border-strong`, admin): control outlines on glaze.

### Status
- **Chili** (`chili`, `chili-wash`, `chili-line`): errors, sold-out and allergen alerts, admin destructive actions.
- **Warning** (`warning`, `warning-wash`): admin warning tone only.

### Named Rules
**The Two Token Files Rule.** Guest and admin share the palette but keep separate files. Guest colours live in `resources/css/stage/tokens.css` and are repeated inside `resources/images/tiles/{bean,cup}.svg`; the guest stage is exempt from `npm run lint:ui`. Admin and UI-kit colours come only from `resources/css/theme.css`. A palette change touches both files and both motifs.

**The Ink On Yellow Rule.** Text on Turmeric is Ink. Text on Tile Green or Cobalt is Glaze White.

## Typography

**Display Font:** Red Hat Display, 700 and 900 (guest falls back to Hiragino Kaku Gothic ProN, Yu Gothic UI, Meiryo)
**Body Font:** Red Hat Text, 400 to 700 (same Japanese fallbacks)

**Character:** One family in two cuts. Display at 900 is as solid as the tiles under it; Text stays plain and readable inside the conversation.

### Hierarchy
- **Display hero** (900, `display-hero`): the cafe name on the opening floor, one word per line.
- **Display** (900, `display`): the greeting heading, second line in Turmeric.
- **Headline** (900, `headline`): scene and panel titles, balanced wrapping. Admin page titles are 900 at 1.875rem.
- **Title** (900, `title`): navigation tiles. **Title small** (700, `title-sm`): result, dish and facility names.
- **Body** (400, `body`): conversation and copy; 15px on small screens, bubbles capped at 56ch, prose at 44 to 68ch. Admin body is 0.875rem.
- **Label** (600, `label`): sentence-case labels, status and field names at 12 to 14px.

Prices, times and counts use tabular numerals.

### Named Rules
**The Three Languages Rule.** Every guest text style must hold Indonesian, English and Japanese: keep the Japanese fallbacks, let Japanese wrap by phrase, and give tiles room to wrap instead of fixing a line.

## Layout

The guest stage is exactly one viewport (`100dvh`) on an 8 by 5 grid with grout as both gap and outer padding; the page itself does not scroll, tiles do.

- **Counter (home):** name and tools 3x1 top left, green greeting 3x3 below it, chat 4x4 in the middle with the composer laid over its foot, a single column of four motif tiles at the right, navigation along the bottom with reservation three columns wide.
- **Scenes:** the content tile takes columns 1 to 5 and the chat moves to columns 6 to 8; two motif tiles sit beside the name. On wide screens the guest can expand the chat to columns 2 to 8.
- **Opening:** green name tile 5x4, motif block 3x2, yellow entry tile 3x2, shortcut tiles across the bottom row.
- **Below 900px:** one column (name, greeting, conversation, six navigation tiles three by two). The motif floor is hidden and one motif tile moves into the chat header. Away from the counter a Turmeric launcher tile opens the chat full screen. Short viewports drop secondary copy.

Groups inside a tile (results, facts, facility cards, tabs, dashboard counts) repeat the floor: children separated by grout with a grout border. Spacing inside tiles uses `gap` (8px), `tile-label` (18px), `chat-inset` (28px) and `tile-pad` (30px). Content tiles use container queries so they reflow by their own width.

The admin panel has a 15rem sidebar from 64rem (a drawer below), a 72rem content column, and tables that stack into labelled blocks below 40rem.

## Elevation & Depth

The system is flat. Guest shadow tokens are `none`, and depth comes from colour fields and grout. Layering happens only where something must sit over a tile (composer, transition line, loader, full-screen chat, admin drawer), and it is marked by an outline or a solid fill, with a translucent ink overlay behind the drawer. `box-shadow` appears only to draw a selection ring or a missing grout edge, and `linear-gradient` only to draw grout lines on the tiled backgrounds.

### Named Rules
**The Grout Rule.** Tiles are separated by 3px of grout, never by shadow or floating margin. One-pixel hairlines are for rows inside a tile.

## Shapes

Tiles are square (0px). The softness belongs to things the guest touches or reads as speech: composer, bubbles and fields at 14px (`control`), buttons nested inside them and all admin controls at 9px (`control-inner`), and full pills (`pill`) for chips, language switches, tags and badges. Control outlines are 1.5px, or 2px in Ink for the composer and transition line. The motifs supply the curves: beans, quarter circles and concentric discs that join across neighbouring tiles.

## Components

### Buttons
Solid and tile-like: flat fill, colour change on hover, no lift.
- **Primary:** Turmeric with Ink, Turmeric Deep on hover. Guest send and action buttons use Red Hat Display 700; admin buttons use Red Hat Text 600.
- **Secondary:** glaze with a 1.5px outline; guest hover turns Green Wash with a green outline, admin hover turns Soft Glaze.
- **Danger / Ghost (admin):** Chili fill; or Soft Ink text that gains Green Wash on hover.
- **Focus:** a Cobalt outline, 3px on the guest stage and 2px in the admin, offset 2px. **Disabled:** reduced opacity.

### Chips
- **Starter questions:** 1.5px Ink pill that inverts to Ink on hover; hidden once the guest has spoken.
- **Tags and badges:** small pills with a hairline; Turmeric or Green for highlight, Chili wash for alerts. Admin badges are tinted fills.

### Cards / Containers
Square tiles. Guest tiles are glaze with no border of their own; the grout around them is the edge. Admin cards and tables carry a 3px grout border on glaze with 20px padding. Photos in result and facility tiles run flush to the tile edge.

### Inputs / Fields
- **Composer:** 2px Ink outline, 14px radius, Turmeric send inside; focus turns the outline Cobalt with a Cobalt Wash halo.
- **Fields:** 1px (guest) or border-strong (admin) outline on glaze. Invalid admin fields take a Chili border.

### Navigation
- **Guest tiles:** label anchored bottom left in Title; on hover the tile turns Green Wash and the label rises. The second tile is Turmeric and the fourth Cobalt to break the row; reservation is the wide centred Turmeric tile. The current section is Tile Green.
- **Language switch:** pills, current one filled Ink (glaze on the green opening tile).
- **Admin sidebar:** motif band, brand, then one tile per section with grout between; current section Turmeric.

### Scene head
A green title tile with a full-width Turmeric "back" tile under it, grout between, opening every scene panel.

### Conversation and result tiles
Barista bubbles are Soft Glaze, guest bubbles Cobalt, team replies Cobalt Wash. Tool results arrive inside the chat as small square tiles laid side by side with grout: glaze by default, Tile Green when done, Turmeric for a notice, Chili wash for an error.

### Motif floor (signature)
Bean and cup tiles alternate. On arrival the tiles are laid once, corner to corner (0.45s, 45ms stagger). While the barista thinks or listens they turn 90 degrees (0.7s, `cubic-bezier(.16, 1, .3, 1)`, 90ms stagger) and settle back afterwards. Reduced motion drops the laying animation and the turn's transition.

## Do's and Don'ts

### Do:
- **Do** build a new surface as tiles on grout, one job per tile.
- **Do** keep the conversation on the largest plain glaze tile wherever the chat is docked.
- **Do** use Turmeric for the step forward and Cobalt for focus and the guest's voice.
- **Do** draw new motifs as flat vectors from beans and quarter circles in the five motif colours, and check they join edge to edge.
- **Do** take admin colours from `resources/css/theme.css` and guest colours from `resources/css/stage/tokens.css`.
- **Do** give entrance, turning and looping motion a reduced-motion fallback.

### Don't:
- **Don't** add drop shadows or decorative gradients.
- **Don't** round the corners of a tile.
- **Don't** set Turmeric text on a light surface.
- **Don't** fill the palette out with colours sampled from the inherited illustrations.
- **Don't** reduce the cafe to a hero photo with a chat widget in the corner.
