<?php
/**
 * Plugin Name: File Manager Pro
 * Plugin URI: https://sumonrahmankabbo.com/
 * Description: Full WordPress root file manager with administrator-only text editing, encrypted revisions, and audited operations.
 * Version: 3.1.5
 * Author: SRKPics
 * Author URI: https://sumonrahmankabbo.com/
 * License: GPL-2.0-or-later
 * Text Domain: file-manager-pro
 * Requires at least: 6.2
 * Requires PHP: 7.4
 */
if (!defined('ABSPATH')) { exit; }
define('SRKP_FMP_VERSION', '3.1.5');
require_once __DIR__ . '/includes/class-fmp-controller.php';
add_action('plugins_loaded', array('SRKP_FMP_Controller', 'init'));
