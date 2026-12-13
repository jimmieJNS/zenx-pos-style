<?php
use Zencart\PluginSupport\ScriptedInstaller as ScriptedInstallBase;

/**
 * zenX POS Style installer.
 * @license GNU General Public License v2.0
 */
class ScriptedInstaller extends ScriptedInstallBase
{
    public static function settingDefs()
    {
        return [
            'JNS_POS_STYLE_ENABLED' => ['POS Style Enabled', '1'],
            'JNS_POS_STYLE_MODE' => ['POS Style Mode (auto/light/dark)', 'auto'],
        ];
    }

    protected function executeInstall()
    {
        global $db;
        $check = $db->Execute("SELECT configuration_group_id FROM " . TABLE_CONFIGURATION_GROUP . " WHERE configuration_group_id = 908");
        if ($check->EOF) {
            $db->Execute("INSERT INTO " . TABLE_CONFIGURATION_GROUP .
                " (configuration_group_id, configuration_group_title, configuration_group_description, sort_order, visible)
                VALUES (908, 'zenX', 'zenX plugin settings', 908, 0)");
        }
        $sort = 40;
        foreach (self::settingDefs() as $key => [$title, $default]) {
            $this->addConfigurationKey($key, [
                'configuration_title' => $title,
                'configuration_value' => $default,
                'configuration_description' => 'Managed on Tools > POS Style.',
                'configuration_group_id' => 908,
                'sort_order' => $sort++,
            ]);
        }
        zen_deregister_admin_pages(['toolsJnsPosStyle']);
        zen_register_admin_page('toolsJnsPosStyle', 'BOX_TOOLS_JNS_POS_STYLE',
            'FILENAME_JNS_POS_STYLE', '', 'tools', 'Y', 24);
        $db->Execute("INSERT IGNORE INTO " . TABLE_ADMIN_PAGES_TO_PROFILES .
            " (profile_id, page_key) VALUES (1, 'toolsJnsPosStyle')");
        parent::executeInstall();
    }

    protected function executeUninstall()
    {
        zen_deregister_admin_pages(['toolsJnsPosStyle']);
        $this->deleteConfigurationKeys(array_keys(self::settingDefs()));
        parent::executeUninstall();
    }
}
