<?php

declare(strict_types=1);

namespace WP2LinkedInStatusQuickAccess\Admin;

use WP2LinkedInStatusQuickAccess\Support\Logger;

if (!defined('ABSPATH')) {
    exit;
}

final class QuickEditLinkedInStatus
{
    private const META_KEY = '_linkedin_status';
    private const NONCE_ACTION = 'wplsqa_save_linkedin_status';
    private const NONCE_NAME = 'wplsqa_linkedin_status_nonce';
    private const LINKEDIN_COLUMN_KEY = 'linkedin_status';
    private const POST_TYPES = ['post'];

    private Logger $logger;

    public function __construct(Logger $logger)
    {
        $this->logger = $logger;
    }

    public function registerHooks(): void
    {
        add_action('quick_edit_custom_box', [$this, 'renderQuickEditField'], 10, 2);
        add_action('save_post', [$this, 'saveQuickEditField'], 10, 2);
        add_action('admin_enqueue_scripts', [$this, 'enqueueAssets']);
        add_filter('post_class', [$this, 'addRowStateClass'], 10, 3);
    }

    /**
     * @param array<int, string> $classes
     * @param array<string>|string $class
     * @return array<int, string>
     */
    public function addRowStateClass(array $classes, $class, int $postId): array
    {
        $screen = function_exists('get_current_screen') ? get_current_screen() : null;

        if (!$screen || $screen->base !== 'edit' || !in_array($screen->post_type, self::POST_TYPES, true)) {
            return $classes;
        }

        $classes[] = 'wplsqa-linkedin-status-' . sanitize_html_class($this->getLinkedInStatus($postId));

        return $classes;
    }

    public function renderQuickEditField(string $columnName, string $postType): void
    {
        if ($columnName !== self::LINKEDIN_COLUMN_KEY || !in_array($postType, self::POST_TYPES, true)) {
            return;
        }

        wp_nonce_field(self::NONCE_ACTION, self::NONCE_NAME);
        ?>
        <fieldset class="inline-edit-col-right">
            <div class="inline-edit-col">
                <label>
                    <span class="title"><?php echo esc_html__('Estado LinkedIn', WPLSQA_TEXT_DOMAIN); ?></span>
                    <select name="wplsqa_linkedin_status">
                        <?php foreach ($this->getStatuses() as $value => $label) : ?>
                            <?php if ($value === 'published') : ?>
                                <option value="<?php echo esc_attr($value); ?>" disabled><?php echo esc_html($label); ?></option>
                                <?php continue; ?>
                            <?php endif; ?>
                            <option value="<?php echo esc_attr($value); ?>"><?php echo esc_html($label); ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
            </div>
        </fieldset>
        <?php
    }

    public function saveQuickEditField(int $postId, \WP_Post $post): void
    {
        if (!in_array($post->post_type, self::POST_TYPES, true)) {
            return;
        }

        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
            return;
        }

        if (wp_is_post_revision($postId) || wp_is_post_autosave($postId)) {
            return;
        }

        if (!current_user_can('edit_post', $postId)) {
            $this->logger->error('User cannot edit post while saving LinkedIn status.', [
                'action' => 'save_quick_edit',
                'post_id' => $postId,
                'user_id' => get_current_user_id(),
            ]);
            return;
        }

        $nonce = filter_input(INPUT_POST, self::NONCE_NAME, FILTER_UNSAFE_RAW, FILTER_REQUIRE_SCALAR);

        if (!is_string($nonce) || !wp_verify_nonce(sanitize_text_field(wp_unslash($nonce)), self::NONCE_ACTION)) {
            return;
        }

        $statusInput = filter_input(INPUT_POST, 'wplsqa_linkedin_status', FILTER_UNSAFE_RAW, FILTER_REQUIRE_SCALAR);

        if (!is_string($statusInput)) {
            return;
        }

        $status = sanitize_key(wp_unslash($statusInput));
        $statuses = $this->getEditableStatuses();

        if ($status === 'published') {
            return;
        }

        if (!isset($statuses[$status])) {
            $this->logger->error('Invalid LinkedIn status from Quick Edit.', [
                'action' => 'save_quick_edit',
                'post_id' => $postId,
                'user_id' => get_current_user_id(),
                'status' => $status,
            ]);
            return;
        }

        if ($this->getLinkedInStatus($postId) === $status) {
            $this->syncPostedMeta($postId, $status);
            $this->logger->info('LinkedIn status unchanged from Quick Edit.', [
                'action' => 'save_quick_edit',
                'post_id' => $postId,
                'user_id' => get_current_user_id(),
                'status' => $status,
            ]);
            return;
        }

        $saved = update_post_meta($postId, self::META_KEY, $status);

        if ($saved !== false) {
            $this->syncPostedMeta($postId, $status);
            $this->logger->info('Updated LinkedIn status from Quick Edit.', [
                'action' => 'save_quick_edit',
                'post_id' => $postId,
                'user_id' => get_current_user_id(),
                'status' => $status,
            ]);
            return;
        }

        $this->logger->error('Failed to update LinkedIn status from Quick Edit.', [
            'action' => 'save_quick_edit',
            'post_id' => $postId,
            'user_id' => get_current_user_id(),
            'status' => $status,
        ]);
    }

    public function enqueueAssets(string $hookSuffix): void
    {
        if ($hookSuffix !== 'edit.php') {
            return;
        }

        $screen = function_exists('get_current_screen') ? get_current_screen() : null;

        if (!$screen || !in_array($screen->post_type, self::POST_TYPES, true)) {
            return;
        }

        wp_enqueue_script(
            'wplsqa-admin-quick-edit',
            WPLSQA_URL . 'assets/js/admin-quick-edit.js',
            ['jquery', 'inline-edit-post'],
            WPLSQA_VERSION,
            true
        );
    }

    /**
     * @return array<string, string>
     */
    private function getStatuses(): array
    {
        if (function_exists('wplp_get_linkedin_statuses')) {
            $statuses = wplp_get_linkedin_statuses();

            if (is_array($statuses)) {
                return array_filter($statuses, static fn($label): bool => is_string($label));
            }
        }

        return [
            'pending' => 'Pendiente',
            'published' => 'Publicado',
            'manual_published' => 'Publicado manualmente',
            'scheduled' => 'Programado para publicar',
        ];
    }

    /**
     * @return array<string, string>
     */
    private function getEditableStatuses(): array
    {
        $statuses = $this->getStatuses();
        unset($statuses['published']);

        return $statuses;
    }

    private function getLinkedInStatus(int $postId): string
    {
        if (function_exists('wplp_get_linkedin_status')) {
            return wplp_get_linkedin_status($postId);
        }

        $status = get_post_meta($postId, self::META_KEY, true);
        $statuses = $this->getStatuses();

        if (is_string($status) && isset($statuses[$status])) {
            return $status;
        }

        if (get_post_meta($postId, '_linkedin_posted', true)) {
            return 'published';
        }

        return 'pending';
    }

    private function syncPostedMeta(int $postId, string $status): void
    {
        if (in_array($status, ['published', 'manual_published'], true)) {
            update_post_meta($postId, '_linkedin_posted', 1);

            if (!get_post_meta($postId, '_linkedin_posted_date', true)) {
                update_post_meta($postId, '_linkedin_posted_date', current_time('mysql'));
            }

            return;
        }

        delete_post_meta($postId, '_linkedin_posted');
        delete_post_meta($postId, '_linkedin_posted_date');
    }
}
