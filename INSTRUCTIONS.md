# zenX POS Style - Instructions

## Install
1. Upload the `JnsPosStyle` folder to `zc_plugins/` in your Zen Cart root
   (so you have `zc_plugins/JnsPosStyle/v1.0.0/`).
2. Admin > Modules > Plugin Manager: install **zenX POS Style**.
3. Open your POS register page. The new look applies immediately
   (hard-refresh once if your browser cached the old stylesheet).

## Settings
Admin > Tools > POS Style:
- **Enable** - on/off. Off restores the stock POS look exactly.
- **Mode** - Auto follows each staff member's zenX Admin light/dark
  choice (matched by staff name); Light or Dark overrides for everyone.

## Colors
Install **zenX Admin** and each staff member picks their own theme colors
and light/dark mode under Tools > zenX Admin; the register follows the
signed-in staff member. Without zenX Admin, navy/light is used.

## Uninstall
Plugin Manager > uninstall. No POS files were ever modified, so nothing
else to clean up.

## License
GNU General Public License v2.0. See LICENSE.
