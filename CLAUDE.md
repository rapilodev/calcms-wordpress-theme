# Rules for this repository

## Delivery
- The theme lives in `calcms-wordpress-theme/` in the calcms project directory. There is only one `changes.tar`, with paths relative to the project root (theme files under `calcms-wordpress-theme/`), following the delivery rules of the project's `CLAUDE.md`. Name files to be deleted in the reply.
- Versions go up in steps of 0.0.1 only.
- Player widget: the running show is opt-in (checkbox, off by default); an empty address then means `/agenda/event/running/json/`, for button, bar and floating player alike. The widget form explains which addresses can be entered.

## Language and license
- Talk to the maintainer in German. Write `README.md` and this file in English.
- License: GNU GPL v3 or later.

## Theme
- The theme is for any calcms installation. No station names, station URLs or station-specific rules anywhere in the repository, screenshot included.
- Standalone WordPress theme (folder and name `calcms-radio`; `calcms` is a different theme that only imports the calcms assets). No parent theme.
- The theme puts no CSS into calcms components and does not target their elements. It uses the `--calcms-*` variables in `style.css`, `::part()` and the tags' attributes (`compact`, `noheader`). The compact layout is calcms's `css/compact.css`; change it there, as a calcms change.
- Do not rebuild what calcms already provides (day bar, playlist, comments); only place and style it. Widgets only output the tags; the theme loads no calcms content.
- A player bar in the header takes its width from the viewport (`min(32rem, calc(100vw - 4rem))`): the widget area
  there shrinks to the player, so a percentage has no effect. The player widens itself further if the title needs it.
- The header is editable as the block template part `parts/header.html` (`add_theme_support('block-template-parts')`,
  no block theme, no `theme.json`). Only a header **saved** in the editor replaces the one in `header.php`
  (menus and widget areas); "Reset" returns to it. So an update changes nothing by itself. Keep both headers working.
- The starting content in the editor is built from the configured menus, logo and header widgets
  (`inc/block-header.php`); it holds no presets of its own. Calcms widgets are used as Legacy Widget blocks, enabled
  in the site editor only; no own blocks. Inside the block header they behave as in the header areas
  (`calcms_radio_in_header()`). `block_template_part()` is not used because it ignores shortcodes, and the header is
  rendered before `wp_head()` so that block styles are printed in the head.
- Below 600px (where the Navigation block collapses) the two inner rows of the default header flow together, the
  player takes the second row and the menu button comes last. Only while the outer group is a row: a stack or grid
  chosen by the user keeps its own arrangement.
- The footer is editable the same way (`parts/footer.html`, `inc/block-footer.php`). Only a footer **saved** in the
  editor replaces the one in `footer.php`; "Reset" returns to it. Keep both footers working. The class `footer-inner`
  in the starting content gives editor and site the same small type.
- SVG uploads (`inc/svg-upload.php`): administrators only, every file is reduced to an allow list of drawing
  elements; anything that cannot be cleaned is rejected, so is SVG through XML-RPC or an import. The logo is chosen
  in the media library; there is no field for SVG source text.
- Keep the markup the styles rely on: `header.entry-header h1`, `.entry-content`, widget area id `sidebar-1`.
- calcms no longer knows WordPress: the theme decides where widgets appear. Each widget has the setting "show on"; the programme page is chosen in the Customizer or titled "Programm" (`inc/visibility.php`).
- Support light and dark mode through the CSS variables in `style.css`.
- No external fonts or CDNs.
- What is not configured does not appear: no presets, placeholders or fallbacks for optional parts.

## Before delivering
- `php -l` on every PHP file, `node --check assets/js/theme.js`.
- Header and footer changes: check both variants, the site editor included, in a real WordPress.
- Check home page, post, schedule and search in light and dark mode, desktop and mobile.
- Hover: text links underline, clickable surfaces get `--hover` (passed to calcms as `--calcms-hover`), fields get
  a `--link` border. Do not invent other hover effects.
