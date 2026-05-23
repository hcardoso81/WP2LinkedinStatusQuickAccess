<?php

declare(strict_types=1);

namespace WP2LinkedInStatusQuickAccess\Bootstrap;

use WP2LinkedInStatusQuickAccess\Admin\QuickEditLinkedInStatus;
use WP2LinkedInStatusQuickAccess\Support\Logger;

if (!defined('ABSPATH')) {
    exit;
}

final class Plugin
{
    public static function boot(): void
    {
        $plugin = new self();
        $plugin->registerHooks();
    }

    public static function activate(): void
    {
        Logger::ensureLogDirectory();
        (new Logger())->info('Plugin activated.', [
            'action' => 'activate',
            'version' => WPLSQA_VERSION,
        ]);
    }

    public function registerHooks(): void
    {
        if (!is_admin()) {
            return;
        }

        (new QuickEditLinkedInStatus(new Logger()))->registerHooks();
    }
}
