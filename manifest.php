<?php
/**
 * @license GNU General Public License v2.0
 */
return [
    'pluginVersion' => 'v1.0.0',
    'pluginName' => 'zenX POS Style',
    'pluginDescription' => 'CSS-only style overlay for POS register pages: gradient header, rounded category/product tiles, modern cart and checkout modal, pill buttons. Colors and light/dark mode follow each staff member\'s zenX Admin preferences when installed. No POS code is included or modified - disable it and the stock POS look returns.',
    'pluginAuthor' => 'zenX',
    'pluginId' => 0,
    'zcVersions' => ['v2.2.0', 'v2.2.1', 'v2.2.2'],
    'changelog' => 'v1.0.0 2026-12-12: initial release; 2026-12-14 vanilla-stock fix (still v1.0.0, never published): integer pluginId, DB_PREFIX/core-table constants with legacy-table adoption where the plugin owns tables, guarded optional dependencies, complete Install/Upgrade/Uninstall/Purge/External-services documentation',
    'github_repo' => 'https://github.com/jimmieJNS/zenx-pos-style',
    'pluginGroups' => [],
];
