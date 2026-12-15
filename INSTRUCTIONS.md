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

Top toolbar icons (home, held carts, customer, lock), the Upload CSV button, and the barcode/search toggle are bright white-on-gradient pills so they are easy to see in light and dark mode. The home button is centered vertically in the barcode row.

## Install

1. Back up your store files and database first, and test on a copy of your store if you can.
2. Unzip the package and upload the `JnsPosStyle` folder into your Zen Cart `zc_plugins/` directory so the plugin files sit at exactly `zc_plugins/JnsPosStyle/v1.0.0/` (with `manifest.php` inside that `v1.0.0` folder). Do not copy its `admin/` or `catalog/` files into your store's core folders — this is an encapsulated plugin and no core files are edited.
3. In Zen Cart admin go to **Modules > Plugin Manager**, find **zenX POS Style**, and click **Install**.
4. If your admin profile does not see the new menu item, go to **Admin > Admins > Admin Profiles**, edit your profile, and tick the new page (the Superuser profile is granted automatically).
5. Open your POS register page (`index.php?main_page=zxpos`); hard-refresh once if the old stylesheet is cached. This plugin only restyles a POS module's existing markup — it includes no POS code, so a POS module must already be installed for there to be anything to style.

## Upgrade

1. Back up files and database.
2. Replace the contents of `zc_plugins/JnsPosStyle/v1.0.0/` with the new package's `v1.0.0` contents (or, for a future version, upload the new version folder beside the old one, e.g. `zc_plugins/JnsPosStyle/v1.1.0/`).
3. In **Modules > Plugin Manager**, run **Upgrade** if offered, otherwise **Install** again. The installer is idempotent: existing tables, settings and data are kept, and only missing pieces are created.
- Settings (`JNS_POS_STYLE_ENABLED`, `JNS_POS_STYLE_MODE`) are kept across upgrades.

## Uninstall

In **Modules > Plugin Manager**, select **zenX POS Style** and click **Uninstall**, then delete the `zc_plugins/JnsPosStyle/` folder if Plugin Manager leaves it behind. Uninstalling removes the admin page registration and deletes the `JNS_POS_STYLE_*` configuration keys; the stock POS look returns exactly, because no POS files were ever modified. The shared `zenX` configuration group row is left in place because other zenX plugins may use it.

## Purge / data retention

Retained after uninstall: no plugin tables are created and no files are written outside the plugin folder. The only residue is the shared `zenX` row in `prefix_configuration_group`.

To purge completely, uninstall first, then optionally run (only if no other zenX plugin uses the group):

```sql
DELETE FROM prefix_configuration WHERE configuration_key LIKE 'JNS\_POS\_STYLE\_%';
DELETE FROM prefix_configuration_group WHERE configuration_group_title = 'zenX';
```

In the SQL below, replace `prefix_` with your store's actual `DB_PREFIX` value from `includes/configure.php` (on many stores it is empty, in which case delete `prefix_` entirely). Take a database backup before running any purge SQL; purging is permanent and cannot be undone by reinstalling.

## External services

None. No external service is contacted and no fonts, scripts or styles are loaded from a CDN — the stylesheet is served from your own store. If zenX Admin is installed, its per-staff colour preferences table is read locally to theme the register; without it, a navy/light theme is used.
