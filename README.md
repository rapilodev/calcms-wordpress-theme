# calcms-wordpress-theme

Theme name: **calcms-radio**. It is separate from the `calcms` theme, which only imports the calcms assets.

A lean, standalone WordPress theme for [piradio.de](https://piradio.de) with calcms programme schedule integration. No parent theme required.

## Features

- Card layout with header navigation, live button, search and sidebar
- Schedule list with day tabs and a highlighted live show
- Light and dark mode, following the device setting
- Responsive down to smartphone width
- Self-hosted Inter typeface

## Requirements

- WordPress 6.4+, PHP 7.4+
- calcms on the same domain (`/agenda/css/calcms.css`, `/agenda/js/calcms.js`, `/agenda/js/calcms.cust.js`)

## Installation

Extract into a new theme folder. The existing `calcms` theme stays untouched.

```bash
cd wp-content/themes
mkdir calcms-radio
tar -xf changes.tar -C calcms-radio
```

Activate **calcms-radio** under **Appearance → Themes**, then assign menus, widgets and logo and enter the streams.

**The calcms schedule pages** are built from a WordPress page and may be cached. Regenerate them after the update, otherwise they keep the old markup.

## Setup

| Where | What |
|---|---|
| Appearance → Menus | Locations: main menu, header right (e.g. an "English" link), footer |
| Appearance → Widgets | Sidebar: calendar, upcoming shows, comments, search |
| Appearance → Customize → Site Identity | Logo, and whether to invert it in dark mode (on by default). Without a logo the site title is shown |
| Appearance → Customize → Audio-Player | Stream players, one per line (see below) |

### Audio players

Zero or more players, one line each. None is configured by default:

```
Pi Radio | https://streaming.fueralle.org/fr-bb
Second stream | https://example.org/stream
```

Each line becomes a button in the header, with a link to the stream address next to it. Only one plays at a time. An empty field shows no player. Lines without an `http(s)://` address are ignored. Use `https` addresses, as browsers may block `http` audio on an `https` site.

Day tabs appear on a page titled **Programm** that contains the calcms list.

## Files

| Path | Purpose |
|---|---|
| `style.css` | Theme header, colours and layout |
| `functions.php` | Setup, assets, REST restriction |
| `header.php`, `footer.php`, `sidebar.php` | Page frame |
| `index.php`, `singular.php`, `404.php`, `comments.php` | Templates |
| `assets/js/theme.js` | Menu, search, live button, day tabs, calcms styling hook |
| `assets/css/programm.css` | Schedule list overrides |
| `assets/css/widgets.css` | Sidebar widget overrides |
| `assets/fonts/` | Inter (SIL Open Font License 1.1) |

calcms renders its parts inside Shadow DOM, so `theme.js` attaches the two override stylesheets there.

## REST API

All REST requests from visitors who are not logged in are rejected with status 401.

## License

Theme: Milan Chrobok, [GNU GPL v3 or later](LICENSE).
Inter: © The Inter Project Authors, SIL Open Font License 1.1.
