# calcms-wordpress-theme

Theme name: **calcms-radio**. It is separate from the `calcms` theme, which only imports the calcms assets.

A lean, standalone WordPress theme for radio stations using calcms. No parent theme required.

## Features

- Card layout with header navigation, stream players, search and sidebar
- Header editable in the site editor (optional)
- SVG logo from the media library
- Schedule list with a highlighted live show
- Light and dark mode, following the device setting
- Responsive down to smartphone width
- Self-hosted Inter typeface

## Requirements

- WordPress 6.4+, PHP 7.4+
- calcms on the same domain: `/agenda/css/calcms.css` and, in `/agenda/js/`, `calcms-player.js`, `calcms-widgets.js`, `calcms.js`, `calcms.cust.js`, `calcms-schedule.js`

How the components, their attributes and the aggregation work: [Putting the programme into a website](../docs/integration.md).

## Installation

Copy the directory `calcms-wordpress-theme` of the calcms project to a new theme folder. The existing `calcms` theme stays untouched.

```bash
cp -r calcms-wordpress-theme /path/to/wordpress/wp-content/themes/calcms-radio
```

Activate **calcms-radio** under **Appearance → Themes**, then assign menus, widgets and logo and add the audio stream player widgets.

**The calcms schedule pages** are built from a WordPress page and may be cached. Regenerate them after the update, otherwise they keep the old markup.

## Setup

**Appearance → calcms-radio** lists all settings with links. Its button **Programmseite einrichten** creates what is missing: the page "Programm" with the schedule list (shortcode `[calcms_programm]`), search, calendar and upcoming shows in the sidebar, and a main menu if there is none.

Everything here is optional. What is not configured does not appear.

| Where | What |
|---|---|
| Appearance → Patterns → template part **Kopf** | Arrange the header freely (see below) |
| Appearance → Menus | Locations: main menu, header right (e.g. an "English" link), footer |
| Appearance → Widgets → Seitenleiste | Calendar, upcoming shows, comments, search, running show |
| Appearance → Widgets → Angeheftet | Content pinned above the posts on the front page (any blocks) |
| Appearance → Customize → Colors | One accent colour for links, highlights and calcms, light and dark |
| Appearance → Customize → calcms-Farben (erweitert) | Colours of the calcms components, separately for light and dark mode. Empty follows the theme. The player button in the header keeps the theme colours |
| Appearance → Customize → Site Identity | Logo, and whether to invert it in dark mode (on by default). Without a logo the site title is shown |
| Appearance → Widgets → calcms: Audio-Stream-Player | Stream players (see below) |

### Audio stream player

Add the **calcms: Audio-Stream-Player** widget under Appearance → Widgets, once per stream. Each has a label and a stream address. Tick **laufende Sendung anzeigen** to show the running show (off by default). It is read from `/agenda/event/running/json/`; another address can be entered, for example with `?studio_id=2` or `?project_id=1`, or `https://example.org/agenda/event/running/json/` of another calcms installation. The player is calcms's `<calcms-audio-player>`: a play button and a link to the stream; the show title appears inside the button below the label, as far as its width allows. **an Ort und Stelle als Leiste statt als Knopf** shows a bar where the widget is: play button, the full show title (series, title, episode), start and end, progress, and the label at its end. **Beim Wegrollen als Leiste schweben** keeps that bar at the chosen edge while the player is out of view (it can be closed until the next page load). **Kennzeichen „LIVE“** adds a badge to the bar. Times and progress need a JSON address, such as the default. In posts and pages: `[audio_player url="https://…" label="…" now="1" bar="1" float="bottom" live="1"]`. Only one stream plays at a time. Without an `http(s)://` stream address nothing is shown. Use `https`, as browsers may block `http` audio on an `https` site.

In posts and pages use the shortcode:

```
[audio_player url="https://example.org/stream.mp3" label="Listen live" now="1"]
```

Widget areas for players:

| Area | Position |
|---|---|
| Kopf: unter dem Logo | Below the logo |
| Kopf: ganz rechts | Far right in the header |
| Seitenleiste | Sidebar |
| Angeheftet | Above the posts on the front page |

### Header and footer

The magnifier for the site search is the widget **calcms: Seitensuche**. The theme puts it into the header area on the right once; move or remove it there. By default it is not shown on the programme page and `/calcms/`, so that it is not mistaken for the search for shows. Outside the header areas the widget shows a search field. A player in a header area is a white button with a broadcast icon and its label. Without a footer menu the footer links the pages with the address `impressum` and `datenschutz` (or the privacy page set in WordPress).

### Editing the header

Open **Appearance → Patterns**, then the template part **Kopf** (header). It starts with your logo or site title, the menus of the locations *main menu* and *header right*, and the widgets of the two header areas with their settings. Move, add and align blocks as you like; the calcms widgets (player, search, …) are added with the block **Legacy Widget**, navigation and logo with **Navigation** and **Site Logo**.

Nothing changes on the website until you save. From then on:

- The header comes from this template part. The widget areas *Kopf: …* and the menu locations no longer affect it: edit menus in the Navigation block and widgets in the template part.
- The Navigation block collapses into its own menu button below 600 pixels.
- A logo width set in the Site Logo block applies; without it, the logo height from the site identity applies.

**Reset** in the editor (menu ⋮ of the template part) brings back the header with menus and widget areas. The template part belongs to the installed theme folder.

### Editing the footer

Open **Appearance → Patterns**, then the template part **Fuß** (footer). It starts with the site title, the tagline and the menu of the location *footer*; without such a menu, with links to the imprint and privacy pages. Change it like any blocks and save. From then on:

- The footer comes from this template part. The menu location *footer* and the automatic imprint and privacy links no longer affect it: new or renamed pages have to be added in the Navigation block.

To have no footer at all, delete all blocks and save. **Reset** in the editor (menu ⋮ of the template part) brings back the automatic footer. The header works the same way.

### Logo

Choose the image and its height (16 to 160 pixels, default 36) under **Appearance → Customize → Site Identity**. The width follows from the image; on narrow screens the logo is slightly smaller. When WordPress offers to crop an SVG, choose **Skip cropping**.

**SVG** files can be uploaded to the media library by administrators. Scripts, event handlers, animations, links and references to other files are removed on upload; files that cannot be read as SVG are rejected. An SVG used as an image does not inherit the page's colours or fonts: convert text to paths, and switch off *Logo im Nachtmodus invertieren* for a coloured logo.

### calcms widgets

The theme contains no CSS for the inside of calcms components: it sets the `--calcms-*` variables and uses the compact layout (`compact`). It needs calcms with `calcms-widgets.js` and `calcms-schedule.js`.

| Widget | Output |
|---|---|
| calcms: Programmliste | `<calcms-schedule>`; tick **Sendungen auf dieser Seite öffnen** to keep visitors on the page (off by default, links then lead to `/programm/`) |
| calcms: Sendungssuche | `<calcms-search>` (search field and past/upcoming selection; results appear in the schedule list) |
| calcms: Kalender | `<calcms-calendar>` |
| calcms: Kommende Sendungen | `<calcms-upcoming>` |
| calcms: Neue Kommentare | `<calcms-newest-comments>` |
| calcms: Jetzt läuft | `<calcms-now>`, optionally for one studio or project; shown on every page |

The title is optional. Each widget is shown once per page.

**Where widgets appear.** Each calcms widget has the setting **Anzeigen auf** (show on): all pages, programme page only, all but the programme page, or selected pages (the front page has its own entry, also when it shows the latest posts). Without a setting, Programmliste and Jetzt läuft appear on all pages, the others on the programme page only. The sidebar column is left out on pages where none of its widgets appear.

**Programme page.** Choose it under **Appearance → Customize → calcms**. Without a choice it is the page titled "Programm".

**`/calcms/`.** The theme serves this address itself, with the schedule list and the widgets of the programme page, marked `noindex`. It is the skeleton for `aggregate.cgi`; there is no page to create. It needs pretty permalinks, and an existing page with this address takes precedence.

The widgets only output elements; loading and filling them is up to calcms (`/agenda/js/calcms-widgets.js`, `calcms-schedule.js`). Do not add the Programmliste to a page that has `#calcms_list` in its content. A list that exists only as `#calcms_list` in the content gets the same compact look without the "Jetzt" line. They replace Custom HTML widgets with the same elements, so delete those.

The day bar above the schedule comes from calcms.

Colours and font of the calcms parts follow the theme through the `--calcms-*` variables at the top of `style.css`. A child theme or additional CSS can set them too.

## Files

| Path | Purpose |
|---|---|
| `style.css` | Theme header, colours and layout |
| `functions.php` | Setup, assets, REST restriction |
| `inc/class-audio-player-widget.php` | Audio stream player widget and shortcode |
| `inc/class-calcms-widget.php` | Schedule list, calendar, upcoming shows, comments and running show widgets |
| `header.php`, `footer.php`, `sidebar.php` | Page frame |
| `parts/header.html`, `inc/block-header.php` | Header as a template part for the site editor |
| `inc/svg-upload.php` | SVG uploads |
| `inc/setup.php` | Settings page, setting up the programme page, notes on menus and widget areas |
| `index.php`, `singular.php`, `404.php`, `comments.php`, `pinned.php` | Templates |
| `assets/js/theme.js` | Menu and search toggle |
| `assets/fonts/` | Inter (SIL Open Font License 1.1) |

## REST API

All REST requests from visitors who are not logged in are rejected with status 401.

## License

Theme: Milan Chrobok, [GNU GPL v3 or later](LICENSE).
Inter: © The Inter Project Authors, SIL Open Font License 1.1.
