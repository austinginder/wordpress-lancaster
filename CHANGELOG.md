# Changelog

## 1.1.0 — 2026-07-16

- Manifest-based self-updater (Disembark pattern): update checks against `manifest.json` on the repo's main branch, installs the release zip from GitHub.

## 1.0.0 — 2026-07-16

- Initial release.
- Full landing design: hero with next-meetup card, stats band, recent topics grid, audience section, WordCamp timeline, GPL freedoms section, venue section, footer.
- Light / dark / system theme cycle persisted in localStorage, applied pre-paint.
- Command palette (⌘K) with section navigation, external links, and theme commands.
- Responsive breakpoints at 960px and 600px.
- Renders with fallbacks when the wpl-community plugin is inactive.
