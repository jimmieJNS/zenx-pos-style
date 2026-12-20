<?php
define('FILENAME_ZENX_POS_STYLE', 'zenx_pos_style');
// Preserved configuration keys (see installer): expose zenx_ constant
// names aliasing the stored values so code reads the new names.
if (!defined('ZENX_POS_STYLE_ENABLED') && defined('JNS_POS_STYLE_ENABLED')) define('ZENX_POS_STYLE_ENABLED', JNS_POS_STYLE_ENABLED);
if (!defined('ZENX_POS_STYLE_MODE') && defined('JNS_POS_STYLE_MODE')) define('ZENX_POS_STYLE_MODE', JNS_POS_STYLE_MODE);
