# Rules for this repository

## Delivery
- Always deliver results as `changes.tar`, with paths relative to the repository root.
- It is cumulative: all files new or changed compared to the original child theme. Name files to be deleted in the reply.

## Language and license
- Talk to the maintainer in German. Write `README.md` and this file in English.
- License: GNU GPL v3 or later.

## Theme
- Standalone WordPress theme (folder and name `calcms-radio`; `calcms` is a different theme that only imports the calcms assets). No parent theme.
- Never edit calcms files under `/agenda/`. Restyle calcms only in `assets/css/programm.css` and `assets/css/widgets.css`.
- Keep the markup calcms relies on: `header.entry-header h1` (title "Programm"), `.entry-content`, sidebar widgets as `section > div > #calcms_*`, widget area id `sidebar-1`. Do not use the class `site-info` (calcms removes it).
- Support light and dark mode through the CSS variables in `style.css`.
- No external fonts or CDNs.
- No preset streams or logos: both are configured in the Customizer.

## Before delivering
- `php -l` on every PHP file, `node --check assets/js/theme.js`.
- Check home page, post, schedule and search in light and dark mode, desktop and mobile.
