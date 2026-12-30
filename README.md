# zenX POS Style

CSS-only style overlay for POS register pages in Zen Cart: gradient header,
rounded category/product tiles, modern cart and checkout modal, pill buttons,
bigger touch targets.

- **No POS code is included or modified.** This plugin only restyles the
  markup a POS module already outputs. Disable it and the stock POS look
  returns exactly.
- Colors and light/dark mode follow each staff member's **zenX Admin**
  preferences (matched by staff name) when that plugin is installed.
  Without it, a navy/light theme is used.
- Settings: Admin > Tools > zenX POS Style (on/off, Auto/Light/Dark mode).
- Requires a POS module that renders register pages at
  `index.php?main_page=zxpos` with the usual POS markup classes.

See INSTRUCTIONS.md for install steps.

## Upgrading from v1.0.0 or earlier (plugin renamed in v1.0.1)

v1.0.1 ships under the new plugin folder `ZenxPosStyle` (earlier releases used a different folder name). Upload `zc_plugins/ZenxPosStyle/v1.0.2/`, then install it in Admin > Modules > Plugin Manager. The installer migrates the old registration automatically: the old plugin entry and admin page are removed, admin-profile access moves to the new zenX POS Style page, and stored setting helpers are rewritten to the new names. Configuration keys, tables, settings and data are unchanged, so no setup is lost. The stored configuration keys are unchanged, so your enabled/mode choices carry over. After the new version shows as installed and enabled, delete the old plugin folder from `zc_plugins/`.

## License

GNU General Public License v2.0. See LICENSE.

Top toolbar icons (home, held carts, customer, lock), the Upload CSV button, and the barcode/search toggle are bright white-on-gradient pills so they are easy to see in light and dark mode. The home button is centered vertically in the barcode row.

The POS register module itself (ZX POS, by Leonard Blauhorn) is a
separate product and is not included in, or modified by, this plugin;
zenX POS Style only restyles its pages. All POS functionality and
credit remain with its author.

Requires Zen Cart 2.2.0-2.2.2.


## v1.0.2 (2026-12-30)

- Direct-access guards: opening a plugin PHP file by its web address now shows "Illegal Access" instead of a server error.
- Uninstall now removes the plugin's Configuration section once its settings are deleted (a shared section is kept while another plugin still uses it), so no empty section is left behind.
