# Pentecost AI – Vue frontend

Recreation of the site with Vue 3, Vue Router, and the same design tokens as the PHP version.

## Setup

```bash
cd frontend
npm install
```

## Dev

```bash
npm run dev
```

Runs at http://localhost:5173 (or next available port). Add a hero image at `public/faded_edges_image.jpg` in the repo root (or it will use a placeholder).

## Build

```bash
npm run build
```

Output goes to `../public/vue/`. To serve the app as the main site, point your server at that folder or copy its contents to `public/` and use a single entry (e.g. `index.html` at root with base `/`).

## Pages

- `/` Home (hero + content grid)
- `/about` About
- `/services` Services
- `/resources` Resources
- `/blog` Blog
- `/contact` Contact

Design tokens and wireframe notes: see `../docs/SITE_ANALYSIS_AND_WIREFRAME.md`.
