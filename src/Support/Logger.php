<?php

declare(strict_types=1);

namespace WP2LinkedInStatusQuickAccess\Support;

if (!defined('ABSPATH')) {
    exit;
}

final class Logger
{
    private const LOG_FILE = 'wp2linkedin-status-quick-access.log';

    public static function ensureLogDirectory(): void
    {
        $directory = self::getLogDirectory();

        if (!is_dir($directory)) {
            wp_mkdir_p($directory);
        }

        $indexFile = $directory . 'index.php';
        if (!file_exists($indexFile)) {
            file_put_contents($indexFile, "<?php\n// Silence is golden.\n");
        }

        $htaccessFile = $directory . '.htaccess';
        if (!file_exists($htaccessFile)) {
            file_put_contents($htaccessFile, "Deny from all\n");
        }
    }

    /**
     * @param array<string, mixed> $context
     */
    public function info(string $message, array $context = []): void
    {
        $this->write('info', $message, $context);
    }

    /**
     * @param array<string, mixed> $context
     */
    public function error(string $message, array $context = []): void
    {
        $this->write('error', $message, $context);
    }

    /**
     * @param array<string, mixed> $context
     */
    private function write(string $level, string $message, array $context): void
    {
        self::ensureLogDirectory();

        $entry = [
            'timestamp' => gmdate('c'),
            'level' => $level,
            'message' => $message,
            'context' => $this->sanitizeContext($context),
        ];

        $encodedEntry = wp_json_encode($entry, JSON_UNESCAPED_SLASHES);

        if (!is_string($encodedEntry)) {
            $encodedEntry = '{"level":"error","message":"Unable to encode log entry."}';
        }

        file_put_contents(self::getLogDirectory() . self::LOG_FILE, $encodedEntry . PHP_EOL, FILE_APPEND | LOCK_EX);
    }

    /**
     * @param array<string, mixed> $context
     * @return array<string, scalar|null>
     */
    private function sanitizeContext(array $context): array
    {
        $sanitized = [];

        foreach ($context as $key => $value) {
            $safeKey = sanitize_key((string) $key);

            if (is_bool($value) || is_int($value) || is_float($value) || is_null($value)) {
                $sanitized[$safeKey] = $value;
                continue;
            }

            if (is_string($value)) {
                $sanitized[$safeKey] = sanitize_text_field($value);
                continue;
            }

            $sanitized[$safeKey] = sanitize_text_field(wp_json_encode($value) ?: '');
        }

        return $sanitized;
    }

    private static function getLogDirectory(): string
    {
        return trailingslashit(WPLSQA_PATH . 'logs');
    }
}
