# zenX POS Style - Instructions

## Install
1. Upload the `ZenxPosStyle` folder to `zc_plugins/` in your Zen Cart root
   (so you have `zc_plugins/ZenxPosStyle/v1.0.2/`).
2. Admin > Modules > Plugin Manager: install **zenX POS Style**.
3. Open your POS register page. The new look applies immediately
   (hard-refresh once if your browser cached the old stylesheet).

## Settings
Admin > Tools > zenX POS Style:
- **Enable** - on/off. Off restores the stock POS look exactly.
- **Mode** - Auto follows each staff member's zenX Admin light/dark
  choice (matched by staff name); Light or Dark overrides for everyone.

## Colors
Install **zenX Admin** and each staff member picks their own theme colors
and light/dark mode under Tools > zenX Admin; the register follows the
signed-in staff member. Without zenX Admin, navy/light is used.

## Upgrading from v1.0.0 or earlier (plugin renamed in v1.0.1)

v1.0.1 ships under the new plugin folder `ZenxPosStyle` (earlier releases used a different folder name). Upload `zc_plugins/ZenxPosStyle/v1.0.2/`, then install it in Admin > Modules > Plugin Manager. The installer migrates the old registration automatically: the old plugin entry and admin page are removed, admin-profile access moves to the new zenX POS Style page, and stored setting helpers are rewritten to the new names. Configuration keys, tables, settings and data are unchanged, so no setup is lost. The stored configuration keys are unchanged, so your enabled/mode choices carry over. After the new version shows as installed and enabled, delete the old plugin folder from `zc_plugins/`.

## Uninstall
Plugin Manager > uninstall. No POS files were ever modified, so nothing
else to clean up.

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
