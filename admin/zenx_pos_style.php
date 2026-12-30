<?php
if (!defined('IS_ADMIN_FLAG') && !is_file('includes/application_top.php')) { die('Illegal Access'); }
/** Tools > POS Style settings.
 * @license GNU General Public License v2.0
 */
require 'includes/application_top.php';
global $db, $messageStack;

function zenx_posstyle_e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function zenx_posstyle_current($key, $default = '') { return defined($key) ? constant($key) : $default; }
function zenx_posstyle_save($key, $value) {
    global $db;
    $db->Execute("UPDATE " . TABLE_CONFIGURATION . " SET configuration_value = '"
        . zen_db_input($value) . "' WHERE configuration_key = '" . zen_db_input($key) . "'");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['securityToken'])
        || !hash_equals((string)($_SESSION['securityToken'] ?? ''), (string)$_POST['securityToken'])) {
        $messageStack->add_session('Security token mismatch. Please try again.', 'error');
        zen_redirect(zen_href_link(FILENAME_ZENX_POS_STYLE));
    }
    zenx_posstyle_save('JNS_POS_STYLE_ENABLED', !empty($_POST['enabled']) ? '1' : '0');
    $mode = $_POST['mode'] ?? 'auto';
    zenx_posstyle_save('JNS_POS_STYLE_MODE', in_array($mode, ['auto', 'light', 'dark'], true) ? $mode : 'auto');
    $db->Execute("DELETE FROM " . TABLE_DB_CACHE);
    $messageStack->add_session('POS Style settings saved.', 'success');
    zen_redirect(zen_href_link(FILENAME_ZENX_POS_STYLE));
}

$enabled = zenx_posstyle_current('JNS_POS_STYLE_ENABLED', '1') === '1';
$mode = zenx_posstyle_current('JNS_POS_STYLE_MODE', 'auto');
?>
<!doctype html>
<html <?php echo HTML_PARAMS; ?>>
<head>
<meta charset="<?php echo CHARSET; ?>">
<title>POS Style</title>
<?php require DIR_WS_INCLUDES . 'admin_html_head.php'; ?>
</head>
<body>
<?php require DIR_WS_INCLUDES . 'header.php'; ?>
<div class="container-fluid">
<h1>zenX POS Style</h1>
<p>CSS-only overlay for POS register pages: gradient header, rounded
category/product tiles, modern cart and checkout modal, pill buttons.
No POS code is included or modified &mdash; turn it off and the stock POS
look returns exactly.</p>
<p>Colors follow each staff member's zenX Admin preferences (matched by
staff name) when zenX Admin is installed. Mode <strong>Auto</strong> follows
their light/dark choice; Light/Dark here overrides it for everyone.</p>
<?php if ($enabled) { ?>
<div class="alert alert-success">POS Style is on.</div>
<?php } else { ?>
<div class="alert alert-info">POS Style is off; the register uses its stock look.</div>
<?php } ?>
<form method="post" action="<?php echo zen_href_link(FILENAME_ZENX_POS_STYLE); ?>">
<input type="hidden" name="securityToken" value="<?php echo zenx_posstyle_e($_SESSION['securityToken'] ?? ''); ?>">
<div class="form-group">
<label><input type="checkbox" name="enabled" value="1"<?php echo $enabled ? ' checked' : ''; ?>>
 Enable POS Style on register pages</label>
</div>
<div class="form-group">
<label>Mode
<select name="mode" class="form-control" style="max-width:260px;">
<?php foreach (['auto' => 'Auto (follow zenX Admin)', 'light' => 'Light', 'dark' => 'Dark'] as $v => $label) { ?>
<option value="<?php echo $v; ?>"<?php echo $mode === $v ? ' selected' : ''; ?>><?php echo $label; ?></option>
<?php } ?>
</select></label>
</div>
<button type="submit" class="btn btn-primary">Save</button>
</form>
</div>
<?php require DIR_WS_INCLUDES . 'footer.php'; ?>
</body>
</html>
