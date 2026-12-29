# calcms-wordpress-theme
 
A WordPress child theme of [Twenty Sixteen](https://wordpress.org/themes/twentysixteen/), built for [piradio.de](https://piradio.de). It integrates the calcms programme schedule into WordPress and restyles the site.
 
## Features
 
- Light and dark mode, following the visitor's device setting
- Responsive layout for desktop and smartphone
- Inter typeface, served from your own server (no Google Fonts)
- Subtle micro-interactions; animations are off when "reduce motion" is set
- Loads the calcms stylesheet and scripts
- Restricts the REST API to logged-in users
 
## Requirements
 
- WordPress with the **Twenty Sixteen** parent theme installed
- A calcms installation served from the same domain:
 
| Path | Purpose |
|---|---|
| `/agenda/css/calcms.css` | Schedule and player styles, `calcms-inter` font definition |
| `/agenda/js/calcms.js` | Schedule and `<calcms-audio-player>` |
| `/agenda/js/calcms.cust.js` | Site-specific adjustments |
| `/agenda/fonts/` | Inter as WOFF2 |
 
## Installation
 
```bash
cd wp-content/themes
git clone <repository-url> calcms
```
 
Then activate **calcms** under **Appearance → Themes**.
 
## Files
 
| File | Purpose |
|---|---|
| `style.css` | Theme header and all theme styles |
| `functions.php` | Stylesheets, scripts, cache versioning, REST restriction |
 
Keep the comment block at the top of `style.css` (`Theme Name`, `Template: twentysixteen`). WordPress needs it to recognise the theme.
 
## Stylesheet load order
 
1. `twentysixteen/style.css`
2. `/agenda/css/calcms.css`
3. `calcms/style.css` (enqueued by Twenty Sixteen itself)
 
Twenty Sixteen's block styles and inline styles come after these. To override the inline background colour, use the selector `html body.custom-background`.
 
Each file's modification time is used as its version number, so browsers fetch the new file after a change.
 
## Customising
 
Colours are CSS custom properties at the top of `style.css`. The `prefers-color-scheme: dark` block overrides them for dark mode.
 
| Variable | Used for | Light | Dark |
|---|---|---|---|
| `--bg` | Background | `#fff` | `#121214` |
| `--text` | Text | `#1a1a1a` | `#e4e4e7` |
| `--link` | Links | `#0068ad` | `#c4b5fd` |
| `--line` | Borders | `#ddd` | `#26262b` |
| `--card` | Panels | `#f4f4f4` | `#1c1c20` |
| `--muted` | Image captions | `#666` | `#8e8e99` |
 
The mobile layout applies up to a width of `800px`.
 
**Scope:** `style.css` styles the WordPress theme only. Rules for the schedule and the player belong in `calcms.css`.
 
Leave **Additional CSS** in the Customizer empty, as it overrides `style.css`.
 
## REST API
 
`functions.php` rejects all REST requests from visitors who are not logged in (status 401). Plugins that rely on the REST API for visitors, such as some contact forms, will not work.
 
## Testing changes
 
```bash
php -l functions.php
```
 
Then check in light and dark mode, on desktop and smartphone:
 
- Home page and a single post
- Schedule, show page, search and comments
- Menu and audio player
- Browser console for errors
 
## Author and license
 
Milan Chrobok. [GNU General Public License v3.0 or later](LICENSE).
 

