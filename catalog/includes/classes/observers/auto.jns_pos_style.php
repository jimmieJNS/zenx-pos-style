<?php
/**
 * zenX POS Style observer: on POS register pages only, injects the
 * overlay stylesheet plus color variables. Colors and light/dark mode
 * follow the signed-in staff member's zenX Admin preferences when that
 * plugin is installed (matched by staff name); otherwise navy/light.
 * CSS only - no POS code is included or modified.
 * @license GNU General Public License v2.0
 */
class zcObserverJnsPosStyle extends base
{
    public function __construct()
    {
        $this->attach($this, ['NOTIFY_HTML_HEAD_END']);
    }

    private function cleanColor($v, $fallback)
    {
        return preg_match('/^#[0-9a-fA-F]{6}$/', (string)$v) ? strtolower($v) : $fallback;
    }

    /** [primary, accent, mode] from zenX Admin prefs if available. */
    private function prefs()
    {
        global $db;
        $primary = '#1b3a5c';
        $accent = '#2f80ed';
        $mode = 'light';
        try {
            $staff = trim((string)($_SESSION['POSstaff'] ?? ''));
            $table = DB_PREFIX . 'jns_admin_skin_prefs';
            $exists = $db->Execute("SHOW TABLES LIKE '" . str_replace('_', '\\_', $table) . "'");
            $cols = [];
            if (!$exists->EOF) {
                $cq = $db->Execute("SHOW COLUMNS FROM " . $table);
                while (!$cq->EOF) { $cols[] = $cq->fields['Field']; $cq->MoveNext(); }
            }
            if (!$exists->EOF && array_diff(['admin_id','primary_color','accent_color','mode','enabled'], $cols) === []) {
                $adminId = 0;
                if ($staff !== '') {
                    $q = $db->Execute("SELECT admin_id FROM " . TABLE_ADMIN .
                        " WHERE admin_name = '" . zen_db_input($staff) . "' LIMIT 1");
                    if (!$q->EOF) {
                        $adminId = (int)$q->fields['admin_id'];
                    }
                }
                foreach ([$adminId, 0] as $id) {
                    $q = $db->Execute("SELECT primary_color, accent_color, mode, enabled FROM " .
                        $table . " WHERE admin_id = " . (int)$id);
                    if (!$q->EOF) {
                        if (empty($q->fields['enabled'])) {
                            return null; // skin off for this admin: leave POS stock
                        }
                        $primary = $this->cleanColor($q->fields['primary_color'], $primary);
                        $accent = $this->cleanColor($q->fields['accent_color'], $accent);
                        $mode = ($q->fields['mode'] ?? '') === 'dark' ? 'dark' : 'light';
                        break;
                    }
                }
            }
        } catch (Throwable $e) {
        }
        $override = defined('JNS_POS_STYLE_MODE') ? JNS_POS_STYLE_MODE : 'auto';
        if ($override === 'light' || $override === 'dark') {
            $mode = $override;
        }
        return [$primary, $accent, $mode];
    }

    public function updateNotifyHtmlHeadEnd(&$class, $eventID, $paramsArray)
    {
        $page = $_GET['main_page'] ?? 'index';
        if ($page !== 'zxpos') {
            return;
        }
        if (defined('JNS_POS_STYLE_ENABLED') && JNS_POS_STYLE_ENABLED !== '1') {
            return;
        }
        $prefs = $this->prefs();
        if ($prefs === null) {
            return;
        }
        [$primary, $accent, $mode] = $prefs;
        $vars = '--zx-primary:' . $primary . ';--zx-accent:' . $accent . ';';
        if ($mode === 'dark') {
            $vars .= '--zx-bg:#0d131c;--zx-surface:#182231;--zx-surface2:#1f2c3f;'
                . '--zx-text:#e8eef6;--zx-muted:#9db2c8;--zx-border:#2c3d55;'
                . '--zx-shadow:0 10px 28px rgba(0,0,0,.45);';
        }
        $css = DIR_WS_CATALOG . 'zc_plugins/JnsPosStyle/v1.0.0/catalog/includes/templates/template_default/css/style_zenx_pos_20261212.css?v=20261212g';
        echo '<!-- zenX POS Style (CSS overlay) -->' . "\n";
        echo '<link rel="stylesheet" href="' . htmlspecialchars($css, ENT_QUOTES, 'UTF-8') . '">' . "\n";
        echo '<style id="zenx-pos-vars">:root{' . $vars . '}</style>' . "\n";
        // Layout: search/barcode bar, then quantity +/-, then Upload CSV.
        // The upload button ships inside the barcode box; move it after
        // the quantity box so the order holds in both modes.
        echo '<script id="zenx-pos-layout">document.addEventListener("DOMContentLoaded",function(){'
            . 'var q=document.getElementById("barcode_qty_input"),u=document.querySelector(".uploadList");'
            . 'if(q&&u){u.classList.remove("float-end");q.parentNode.insertBefore(u,q.nextSibling);}'
            . '});</script>' . "\n";
    }
}
