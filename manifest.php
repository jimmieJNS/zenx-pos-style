<?php
/**
 * @license GNU General Public License v2.0
 */
return [
    'pluginVersion' => 'v1.0.2',
    'pluginName' => 'zenX POS Style',
    'pluginDescription' => 'CSS-only style overlay for POS register pages: gradient header, rounded category/product tiles, modern cart and checkout modal, pill buttons. Colors and light/dark mode follow each staff member\'s zenX Admin preferences when installed. No POS code is included or modified - disable it and the stock POS look returns.',
    'pluginAuthor' => 'zenX',
    'pluginId' => 0,
    'zcVersions' => ['v220', 'v221', 'v222'],
    'changelog' => 'v1.0.2 2026-12-30: direct-access guards on plugin PHP files (typing a plugin file URL now shows Illegal Access instead of a server error); uninstall configuration-group cleanup. v1.0.1 2026-12-17: plugin folder and internal names renamed to zenX (ZenxPosStyle folder, zenx_* classes/functions/admin page/CSS/JS/session/language names), with installer migration from the pre-rename registration, admin page and stored setting helpers - configuration keys, tables, settings and data unchanged, delete the old plugin folder after installing; v1.0.0 2026-12-12: initial release',
    'github_repo' => 'https://github.com/jimmieJNS/zenx-pos-style',
    'pluginGroups' => [],
];
