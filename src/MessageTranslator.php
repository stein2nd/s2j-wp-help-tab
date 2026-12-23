<?php

declare(strict_types=1);

namespace S2J\WPHelpTab;

/**
 * WordPress i18n wrapper (falls back to the source string when {@see __()} is unavailable).
 */
final class MessageTranslator
{
    public const TEXT_DOMAIN = 's2j-wp-help-tab';

    public static function translate(string $message): string
    {
        if (\function_exists('__')) {
            return (string) __($message, self::TEXT_DOMAIN);
        }

        return $message;
    }
}
