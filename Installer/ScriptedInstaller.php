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


    /** Reuse this plugin's configuration group by title; never hijack a fixed id. */
    private function configGroupId($title, $description, $legacyId)
    {
        global $db;
        $check = $db->Execute("SELECT configuration_group_id FROM " . TABLE_CONFIGURATION_GROUP
            . " WHERE configuration_group_title = '" . $db->prepare_input($title) . "' ORDER BY configuration_group_id LIMIT 1");
        if (!$check->EOF) {
            $id = (int)$check->fields['configuration_group_id'];
            $db->Execute("UPDATE " . TABLE_CONFIGURATION_GROUP . " SET visible = 0 WHERE configuration_group_id = " . $id);
            return $id;
        }
        // Legacy id is free only if no other plugin claimed it.
        $legacy = $db->Execute("SELECT configuration_group_id FROM " . TABLE_CONFIGURATION_GROUP
            . " WHERE configuration_group_id = " . (int)$legacyId);
        if ($legacy->EOF) {
            $db->Execute("INSERT INTO " . TABLE_CONFIGURATION_GROUP
                . " (configuration_group_id, configuration_group_title, configuration_group_description, sort_order, visible)"
                . " VALUES (" . (int)$legacyId . ", '" . $db->prepare_input($title) . "', '"
                . $db->prepare_input($description) . "', " . (int)$legacyId . ", 0)");
            return (int)$legacyId;
        }
        $db->Execute("INSERT INTO " . TABLE_CONFIGURATION_GROUP
            . " (configuration_group_title, configuration_group_description, sort_order, visible)"
            . " VALUES ('" . $db->prepare_input($title) . "', '" . $db->prepare_input($description) . "', 0, 0)");
        return (int)$db->Insert_ID();
    }

    protected function executeInstall()
    {
        global $db;
        $groupId = $this->configGroupId('zenX', 'zenX plugin settings', 908);
        $sort = 40;
        foreach (self::settingDefs() as $key => [$title, $default]) {
            $this->addConfigurationKey($key, [
                'configuration_title' => $title,
                'configuration_value' => $default,
                'configuration_description' => 'Managed on Tools > POS Style.',
                'configuration_group_id' => $groupId,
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
