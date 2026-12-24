---
name: Dear Coffee
description: One big question over the cafe's terrace, in dark roast, warm cream and burnt orange.
colors:
  roast: "#2b1710"
  cream: "#fdf3ea"
  white: "#ffffff"
  latte: "#f6e6d8"
  crema-line: "#ead5c3"
  mocha-muted: "#6b4a3d"
  burnt-orange: "#b64718"
  burnt-orange-deep: "#953810"
  apricot: "#f08a4b"
  apricot-hover: "#ffa56b"
  on-brand: "#fffaf5"
  peach-tag: "#f9c9a6"
  selection: "#f7c6a1"
  brew: "#7a4526"
  alert: "#9f2d24"
  alert-soft: "#fbe6e2"
  admin-canvas: "#fdf8f3"
  admin-surface-muted: "#faf2ea"
  admin-subtle: "#806458"
  admin-border-strong: "#cfae97"
  success: "#1f6b45"
  success-soft: "#e8f4ee"
  success-border: "#b7dbc8"
  warning: "#7a4d04"
  warning-soft: "#fdf1d8"
  warning-border: "#f0cf8a"
  danger-hover: "#82231b"
  danger-border: "#eab5ae"
typography:
  display:
    fontFamily: "Young Serif, Hiragino Mincho ProN, Yu Mincho, Georgia, serif"
    fontSize: "clamp(32px, 4.4vw, 52px)"
    fontWeight: 400
    lineHeight: 1.12
  headline:
    fontFamily: "Young Serif, Hiragino Mincho ProN, Yu Mincho, Georgia, serif"
    fontSize: "32px"
    fontWeight: 400
    lineHeight: 1.55
  title:
    fontFamily: "Young Serif, Hiragino Mincho ProN, Yu Mincho, Georgia, serif"
    fontSize: "18px"
    fontWeight: 400
    lineHeight: 1.55
  body:
    fontFamily: "Figtree, Hiragino Kaku Gothic ProN, Yu Gothic UI, Meiryo, ui-sans-serif, system-ui, sans-serif"
    fontSize: "16px"
    fontWeight: 400
    lineHeight: 1.55
  label:
    fontFamily: "Figtree, Hiragino Kaku Gothic ProN, Yu Gothic UI, Meiryo, ui-sans-serif, system-ui, sans-serif"
    fontSize: "15px"
    fontWeight: 600
    lineHeight: 1.55
rounded:
  control: "10px"
  field: "12px"
  tile: "14px"
  picture: "18px"
  bar: "18px"
  panel: "24px"
  ask: "28px"
  pill: "999px"
spacing:
  xs: "8px"
  sm: "10px"
  md: "16px"
  lg: "24px"
  xl: "40px"
  section: "52px"
components:
  button-primary:
    backgroundColor: "{colors.burnt-orange}"
    textColor: "{colors.on-brand}"
    rounded: "{rounded.field}"
    height: "46px"
    padding: "0 22px"
  button-primary-hover:
    backgroundColor: "{colors.burnt-orange-deep}"
  button-quiet:
    backgroundColor: "{colors.white}"
    textColor: "{colors.roast}"
    rounded: "{rounded.field}"
    height: "46px"
    padding: "0 22px"
  button-quiet-hover:
    backgroundColor: "{colors.latte}"
  button-reserve:
    backgroundColor: "{colors.apricot}"
    textColor: "{colors.roast}"
    rounded: "{rounded.field}"
    height: "46px"
    padding: "0 22px"
  button-reserve-hover:
    backgroundColor: "{colors.apricot-hover}"
  site-header:
    backgroundColor: "{colors.roast}"
    textColor: "{colors.cream}"
    height: "72px"
  ask-card:
    backgroundColor: "{colors.cream}"
    textColor: "{colors.roast}"
    rounded: "{rounded.ask}"
    padding: "40px 44px 36px"
  chat-bar:
    backgroundColor: "{colors.white}"
    textColor: "{colors.roast}"
    rounded: "{rounded.bar}"
    padding: "8px 8px 8px 22px"
  chat-send:
    backgroundColor: "{colors.burnt-orange}"
    textColor: "{colors.on-brand}"
    rounded: "{rounded.field}"
    height: "56px"
    padding: "0 32px"
  chat-bubble-guest:
    backgroundColor: "{colors.roast}"
    textColor: "{colors.cream}"
    rounded: "16px"
    padding: "11px 16px"
  chat-bubble-barista:
    backgroundColor: "{colors.latte}"
    textColor: "{colors.roast}"
    rounded: "16px"
    padding: "11px 16px"
  chat-launcher:
    backgroundColor: "{colors.roast}"
    textColor: "{colors.cream}"
    rounded: "{rounded.pill}"
    height: "56px"
    padding: "0 24px"
  pick-card:
    backgroundColor: "{colors.white}"
    textColor: "{colors.roast}"
    rounded: "{rounded.picture}"
  chip:
    backgroundColor: "{colors.white}"
    textColor: "{colors.roast}"
    rounded: "{rounded.pill}"
    height: "40px"
    padding: "0 16px"
  page-title-card:
    backgroundColor: "{colors.cream}"
    textColor: "{colors.roast}"
    rounded: "{rounded.panel}"
    padding: "28px 32px 8px"
  panel:
    backgroundColor: "{colors.white}"
    textColor: "{colors.roast}"
    rounded: "{rounded.panel}"
    padding: "28px"
  wizard-field:
    backgroundColor: "{colors.white}"
    textColor: "{colors.roast}"
    rounded: "{rounded.field}"
    height: "50px"
    padding: "10px 14px"
  wizard-choice-selected:
    backgroundColor: "{colors.burnt-orange}"
    textColor: "{colors.on-brand}"
    rounded: "{rounded.field}"
    padding: "11px 16px"
  admin-card:
    backgroundColor: "{colors.white}"
    textColor: "{colors.roast}"
    rounded: "16px"
    padding: "20px"
  admin-control:
    backgroundColor: "{colors.white}"
    textColor: "{colors.roast}"
    rounded: "{rounded.control}"
    padding: "8px 12px"
---

# Design System: Dear Coffee

## Overview

**Creative North Star: "Satu Pertanyaan" (One Question)**

The guest site is an ordinary scrolling cafe site whose first screen asks one thing. A dark roast header sits over the cafe's inherited terrace illustration. On that illustration is a warm cream card holding a single question, one very large input with a mic and a burnt orange send button, and four picture cards as shortcuts. Everything is warm, round and unhurried. Cream, roast brown and one burnt orange do almost all the work, and apricot is kept for the reservation button and nothing else.

Chat is the centre. On the home page the question card grows in place into the conversation once the guest asks, and returns to the question on "new chat". On every other page the chat waits behind one floating roast-coloured button. Inner pages open with a cream title card rising out of one of the six scene illustrations, then continue as plain lists, details and forms. The admin is deliberately plain: a white sidebar and bordered white cards and tables in the same palette, with no scene art.

The system is built for guests who are not technical and for three languages (id, en, ja), so type is large, tap targets are at least 40px, and nothing depends on hover.

**Key Characteristics:**
- Dark roast frame (header and footer), warm cream surface, one burnt orange action colour.
- Apricot is only the header reservation button (and the simulator's spout and saucer).
- Young Serif for headings, Figtree for everything else.
- Illustrations (SVG scenes) carry atmosphere; there is no tile pattern, no texture and no extra decoration.
- Depth is a few soft, warm-brown shadows on floating things only.
- Generous radii (12 to 28px) and pill shapes; no hard edges except the page-title card's flat bottom.

## Colors

A coffee-shop palette: roast brown ink, cream paper, a single burnt orange accent. Neutrals are tinted brown, never grey.

### Primary
- **Burnt Orange** (#b64718): every primary action (send, "Reserve", selected seat/slot/step), links in text (section links, back link), current progress, the focus ring and caret.
- **Deep Burnt Orange** (#953810): hover and pressed state of Burnt Orange only.

### Secondary
- **Apricot** (#f08a4b): the reservation button in the roast header, active nav item text on roast, focus ring inside the header, and the coffee machine's spout and saucer. Hover lifts to #ffa56b.

### Neutral
- **Dark Roast** (#2b1710): header, footer, body text, guest chat bubbles, the chat launcher, the 3px outline of the main input, the selected tab.
- **Warm Cream** (#fdf3ea): page background, the ask card, page-title cards, text on roast.
- **White** (#ffffff): picture cards, chips, inputs, panels, chat log.
- **Latte** (#f6e6d8): barista bubbles, hover fill, tags, image placeholders, the unfilled progress track.
- **Crema Line** (#ead5c3): every 1px border and divider.
- **Mocha Muted** (#6b4a3d): secondary text, captions, summary labels.
- **Peach Tag** (#f9c9a6): accent pill (chat pill, tag, reservation status).
- **Brew** (#7a4526): coffee in the machine simulator only.

### Status
- **Alert** (#9f2d24) on **Alert Soft** (#fbe6e2): errors, sold-out badges, banners.
- Admin adds success (#1f6b45 / #e8f4ee / #b7dbc8), warning (#7a4d04 / #fdf1d8 / #f0cf8a) and danger hover (#82231b) and border (#eab5ae), defined in `theme.css`.

### Admin variants
The admin shares the same primary, roast text, muted and border values through `theme.css` tokens, with a slightly lighter canvas (#fdf8f3), muted surface (#faf2ea), subtle text (#806458) and strong border (#cfae97).

### Named Rules
**The One Orange Rule.** Burnt Orange is the only action colour. Apricot is reserved for the reservation button on the roast header; it never fills a button on cream.
**The Brown Neutral Rule.** Text and borders are roast, mocha or crema; no cool greys.

## Typography

**Display Font:** Young Serif (Hiragino Mincho ProN, Yu Mincho, Georgia fallback)
**Body Font:** Figtree (Hiragino Kaku Gothic ProN, Yu Gothic UI, Meiryo, system sans fallback)

**Character:** A friendly, slightly old-fashioned serif for the questions and titles, set against a clear geometric sans for everything a guest has to read or tap. Headings are weight 400 and balanced-wrapped; Japanese uses `word-break: auto-phrase`.

### Hierarchy
- **Display** (400, clamp(32px, 4.4vw, 52px), 1.12): the home question. Inner page titles use clamp(32px, 4vw, 46px) / 1.15; on phones the question drops to 30px.
- **Headline** (400, 32px; 26px on phones, 28px for groups, 24px in panels): section headings.
- **Title** (400, 18 to 20px): visit-detail headings, chat log title, detail sub-headings; the brand in the header is 24px (21px on phones).
- **Body** (400, 16px, 1.55): all running text; lead and ask subtitle are 18px; chat input is 19px (16px on phones and in the floating panel).
- **Label** (600, 13 to 15px): nav, buttons, chips, language switcher. Numbers use tabular figures; reservation reference (40px) and the coffee number (40 to 60px) use Young Serif with lining figures.

### Named Rules
**The Two Voices Rule.** Serif is for headings and the two big numbers only. Never set UI controls, forms or tables in Young Serif.
**The Muted Caption Rule.** Supporting text is Mocha Muted at 13 to 15px, never lighter.

## Layout

A single centred column: `.wrap` is 1120px wide with 20px side margins (16px on phones). The hero is `min(660px, 100svh - 72px)` high, centring the ask card (max 840px) and the picks row (max 1040px). Pages below use 52px section padding (36px on phones), separated by a 1px crema line. Picture-card grids are 4 columns, falling to 2 under 900px and to 1 for the wide and three-up variants under 600px. Detail pages use a 6:5 two-column grid with a 40px gap, collapsing under 900px. Forms and information pages use a 760px narrow column. The header nav collapses into a burger panel under 1140px; the reservation button and sound toggle move into it. Spacing rhythm is 8, 10, 16, 20, 24, 40, 52px; touch targets are 40 to 56px.

The admin is a fixed 15rem (240px) sidebar from `lg` upward, a drawer below, and a max 72rem (6xl) content column with 1rem to 1.5rem padding.

## Elevation & Depth

Mostly flat: crema-line borders on cream and white separate things. Soft, warm-brown, blurred shadows appear only on elements that float over the illustration or the page; there are no hard offset shadows and no glows.

### Shadow Vocabulary
- **Ask card** (`0 24px 60px rgb(43 23 16 / .35)`): the cream question card over the terrace.
- **Pick card** (`0 10px 24px rgb(43 23 16 / .25)`): picture shortcuts; hover lifts 3px.
- **Chat launcher** (`0 12px 30px rgb(43 23 16 / .35)`): the floating button.
- **Floating chat panel** (`0 24px 70px rgb(43 23 16 / .4)`).
- **Hero scrim** (a flat `rgb(43 23 16 / .28)` layer over the terrace; `.2` on inner page heads).

### Named Rules
**The Floating-Only Rule.** A shadow means "this sits above the page". Cards inside the page are bordered, never shadowed.

## Shapes

Rounded and soft. Controls and buttons are 12px (10px in the admin), result tiles 14px, picture cards 18px, the main input 18px with a 3px roast outline, panels and detail photos 24px, the ask card 28px, and chips, tags and the launcher are full pills. The page-title card rounds only its top corners (24px) so it reads as rising out of the illustration. Illustrations are SVG scenes (terrace, counter, seating, backbar, window, reservation) used as cover backgrounds; tags and sliders are pills; checkmarks and chevrons are drawn with borders, not glyphs.

## Components

### Buttons
- **Shape:** 12px radius, 46px high, 22px horizontal padding, 15px / 600, 2px border in the fill colour.
- **Primary:** Burnt Orange fill, on-brand text; hover Deep Burnt Orange.
- **Quiet:** white fill, crema border, roast text; hover latte fill and orange border.
- **Reserve (header only):** Apricot fill, roast text; hover #ffa56b.
- **Focus:** 3px Burnt Orange outline, 2px offset (apricot inside the roast header).
- **Disabled:** 50% opacity with wait cursor.
- **Admin:** shared `ui/button` in `ComponentStyles`, 10px radius, semibold, 2px focus outline, 60% opacity disabled.

### Ask card and chat bar (signature)
The cream card holds a centred serif question, a subtitle, and one chat bar: white, 18px radius, 3px roast outline turning Burnt Orange on focus, a 19px input, a mic (48px, turns orange while listening) and a 56px Burnt Orange send button. After the first message the heading hides visually, the card loses its padding, a header row with title and "new chat" appears, the messages area opens (up to 560px high), the picks row hides, and the bar sits 14px inside the bottom edge.

### Chat conversation
Guest bubbles are roast with cream text; barista bubbles are latte; team bubbles are white with a crema border; all 16px radius, max 85% / 56ch. Results are tiles (1px crema border, 14px radius, 112px photo, 15px bold title) in an auto-fit grid, with pill time slots (40px, crema border, orange on hover; strong slot is roast fill) and 40px tile buttons (primary is orange). Thinking is three orange dots pulsing opacity.

### Floating chat (inner pages)
A 56px roast pill with a 2px cream border at bottom-right (20px; a 56px round icon-only button under 600px). Opening gives a 440 by 680px panel, 24px radius, cream header, white log, bar inside; full-screen on phones. On form pages on phones the launcher sits static under the form.

### Header and navigation
Sticky, 72px, Dark Roast, cream text. Brand in Young Serif 24px, plain text links at 15px / 500 in 40px-high 10px-radius targets, the current page a translucent cream fill with apricot text. Language switcher is 32 by 36px cells; the current language is a cream chip. Under 1140px a `details` burger opens a cream panel with 48px rows.

### Picture cards and chips
Pick cards: white, 18px radius, 100px photo (84px on phones), 16px label; hover lifts 3px and turns the label orange. Content cards: 4:3 image with 18px radius, 17px bold title, 14px muted text, title underlines on hover. Chips: white pill, crema border, 40px, hover latte with orange border. Tags: latte pills; accent is peach, alert is alert-soft.

### Forms (reservation wizard)
Fields are white with a 2px crema border, 12px radius, 50px high, 16px text; focus switches the border to Burnt Orange. Seats, pills and slots are selectable cards (2px crema border; checked gives an orange border and latte fill for seats, full orange fill for pills and slots). Progress is a row of 6px bars that turn orange when done or current. Errors use alert-soft with alert text.

### Page head
A 260px (190px on phones) illustration band with a flat 20% roast scrim, and a cream title card with 24px top radius and a Young Serif title; narrow pages cut the card into the page with a cream 20px spread.

### Admin frame
White fixed sidebar (240px) with right border, brand row, menu, and logout; white mobile top bar (56px) with a drawer over a 50% roast overlay. Cards are white with a crema border and 16px radius; controls are 10px; headings use Young Serif at 24px; tables become stacked blocks on phones.

## Do's and Don'ts

### Do:
- **Do** keep one primary action in Burnt Orange (#b64718) and use Apricot (#f08a4b) only for the header reservation button.
- **Do** put Dark Roast (#2b1710) on cream for text, and Mocha Muted (#6b4a3d) for captions.
- **Do** let an SVG scene fill the hero and page-head band, and set the content card on it.
- **Do** keep chat the centre: the large input on the home page, the floating roast button elsewhere.
- **Do** hold touch targets to 40px or more and 16px or larger for inputs on phones.
- **Do** honour `prefers-reduced-motion`: dot pulses, lifts and pour animations switch off.
- **Do** give every control a visible 3px Burnt Orange focus outline.
- **Do** add new admin values as tokens in `theme.css`; guest values live in `site.css`.

### Don't:
- **Don't** add any tile or pattern motif; atmosphere comes from the scene illustrations only.
- **Don't** shadow in-page cards; shadows are for floating things.
- **Don't** use Young Serif for controls, tables or forms.
- **Don't** use cool greys or pure black.
- **Don't** introduce a mascot or guide character.
- **Don't** hide meaning behind hover; every action is visible at rest.
