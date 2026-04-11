# Pentecost AI – Site Analysis & Wireframe

## 1. Current site structure (from DOM inspection)

### 1.1 Header
- **Branding block**: `theme-branding-info` (logo/site name), ~342×95px on mobile
- **Container**: `zpcontainer` inside `theme-header`
- **Behavior**: Mobile header variant (`theme-mobile-header`)

### 1.2 Hero / main content
- **Headline**: “Where Ethics Meets Innovation.” (48px, font-weight 400, centered)
- **Section**: Dark section (`zpdark-section`), full-width container
- **Layout**: Row with columns (e.g. 12/12 on small, 6/12 on md for text + image)

### 1.3 Imagery
- **Hero image**: `/faded_edges_image.jpg`, original size, lightbox enabled
- **Other images**: Centered, responsive (small/tablet/mobile fallbacks), some with lightbox

### 1.4 Content sections
- Default section background, fluid rows, centered content
- Mix of headings, copy, and image blocks

---

## 2. Color schema (from existing CSS)

| Token | Hex | Usage |
|-------|-----|--------|
| `--color-bg` | `#000000` | Page background |
| `--color-text` | `#ffffff` | Primary text |
| `--color-text-muted` | `#6B7280` | Secondary / accent text |
| `--color-nav-active-bg` | `#374151` | Nav hover/active |
| `--color-gradient-start` | `#3B3CE6` | Button gradient start |
| `--color-gradient-end` | `#1E40AF` | Button gradient end |
| Content box bg | `#111827` | Card/section background |

**Theme**: Dark, high contrast, blue accent. Good for “ethics + innovation” positioning.

---

## 3. Sitemap & pages

From `index.php` and `robots.txt`:

| Page | Path | Purpose |
|------|------|---------|
| Home | `/` | Hero, mission, features, CTA |
| About | `/about` | Company story, values |
| Services | `/services` | Offerings |
| Resources | `/resources` | Downloads, links |
| Blog | `/blog` | Articles |
| Contact | `/contact` | Form / details |

**Sitemap**: `https://pentecost.ai/sitemap.xml` (referenced in `robots.txt`). Local copy added at `public/sitemap.xml`.

---

## 4. Improvement wireframe (high level)

### 4.1 Issues in current structure
- Header: branding area fixed size; no clear responsive scaling.
- Hero: single large headline; no clear hierarchy with subtext or CTA.
- Images: lightbox good; faded-edge asset could be used more deliberately (e.g. one clear hero visual).
- Nav: all items “active” in current HTML; no clear mobile menu.
- Content: three boxes (Mission, Features, Contact) are equal weight; no clear primary CTA path.

### 4.2 Wireframe – improved layout

```
+------------------------------------------------------------------+
| [Logo] Pentecost AI     Home  About  Services  Resources  Blog  Contact  [Get Started] |
+------------------------------------------------------------------+
|                                                                  |
|                    Where Ethics Meets Innovation.                |
|              Empowering ethical AI with cutting-edge technology. |
|                         [Get Started]                             |
|                                                                  |
|              +------------------------------------------+         |
|              |         (hero image / faded_edges)        |         |
|              +------------------------------------------+         |
+------------------------------------------------------------------+
|  +----------------+  +----------------+  +----------------+       |
|  | Our Mission    |  | Features       |  | Contact Us      |       |
|  | Short copy     |  | • Item         |  | Short copy      |       |
|  | [Learn more]   |  | • Item         |  | [Contact]       |       |
|  +----------------+  +----------------+  +----------------+       |
+------------------------------------------------------------------+
|  Footer: links, legal, social (optional)                          |
+------------------------------------------------------------------+
```

### 4.3 Changes to implement
1. **Header**: Single branding block (logo + optional tagline), nav right-aligned; one clear CTA (e.g. “Get Started”). Mobile: hamburger + drawer.
2. **Hero**: One H1 (“Where Ethics Meets Innovation.”), one short subline, one primary button; image below or to the side with consistent max-width and aspect ratio.
3. **Content grid**: Keep three columns on desktop; add clear secondary CTAs (Learn more, Contact) and ensure one primary CTA above the fold.
4. **Design tokens**: Use the same CSS variables in Vue (see `design-tokens` or `theme` in the Vue app) for consistency.
5. **Sitemap**: Serve `sitemap.xml` from `public/` and point production URLs to your domain.

---

## 5. Tech stack for reimplementation

- **Vue 3** (Composition API or Options as you prefer)
- **Vue Router** for Home, About, Services, Resources, Blog, Contact
- **No UI library** (per “less is more”) – custom components using your color schema
- **Build**: Vite; output can be dropped into `public/` or served as the main front end

---

## 6. What was added in this repo

- **`docs/SITE_ANALYSIS_AND_WIREFRAME.md`** (this file) – structure, colors, sitemap, wireframe, improvements.
- **`public/sitemap.xml`** – sitemap for Home, About, Services, Resources, Blog, Contact (base URL `https://pentecost.ai`).
- **`frontend/`** – Vue 3 + Vue Router + Vite app:
  - Same design tokens as existing CSS.
  - Header (branding + nav + Get Started), footer, responsive (mobile menu).
  - Home: hero “Where Ethics Meets Innovation.”, subtitle, CTA, hero image (placeholder by default), three content boxes with secondary CTAs.
  - Placeholder views for About, Services, Resources, Blog, Contact.

**Run the Vue app:** `cd frontend && npm install && npm run dev`  
**Build:** `npm run build` → output in `public/vue/`. To serve as the main site, copy contents of `public/vue/` to `public/` and serve `index.html` at root (or set Vite `base: '/vue/'` and serve the app from `/vue/`).
