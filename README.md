# zenX POS Style

CSS-only style overlay for POS register pages in Zen Cart: gradient header,
rounded category/product tiles, modern cart, checkout and confirm (logout/lock) modals, pill buttons,
bigger touch targets.

- **No POS code is included or modified.** This plugin only restyles the
  markup a POS module already outputs. Disable it and the stock POS look
  returns exactly.
- Colors and light/dark mode follow each staff member's **zenX Admin**
  preferences (matched by staff name) when that plugin is installed.
  Without it, a navy/light theme is used.
- Settings: Admin > Tools > POS Style (on/off, Auto/Light/Dark mode).
- Requires a POS module that renders register pages at
  `index.php?main_page=zxpos` with the usual POS markup classes.

See INSTRUCTIONS.md for install steps.

## License

GNU General Public License v2.0. See LICENSE.

Top toolbar icons (home, held carts, customer, lock), the Upload CSV button, and the barcode/search toggle are bright white-on-gradient pills so they are easy to see in light and dark mode. The home button is centered vertically in the barcode row.
