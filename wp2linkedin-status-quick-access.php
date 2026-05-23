<?php
/**
 * Plugin Name: WP2LinkedIn Status Quick Access
 * Description: Adds a Quick Edit select to update the _linkedin_status post meta.
 * Version: 1.0.0
 * Author: Hernan Cardoso
 * Author URI: https://www.linkedin.com/in/cardosohernan/
 * CV online: https://hcardoso81.github.io/professionalIdentity/
 * Text Domain: wp2linkedin-status-quick-access
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

define('WPLSQA_VERSION', '1.0.0');
define('WPLSQA_PATH', plugin_dir_path(__FILE__));
define('WPLSQA_URL', plugin_dir_url(__FILE__));
define('WPLSQA_BASENAME', plugin_basename(__FILE__));
define('WPLSQA_TEXT_DOMAIN', 'wp2linkedin-status-quick-access');

require_once WPLSQA_PATH . 'autoload.php';

register_activation_hook(__FILE__, ['WP2LinkedInStatusQuickAccess\\Bootstrap\\Plugin', 'activate']);

WP2LinkedInStatusQuickAccess\Bootstrap\Plugin::boot();
