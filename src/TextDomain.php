<?php

declare(strict_types=1);

namespace S2J\WPHelpTab;

/**
 * Loads {@see MessageTranslator::TEXT_DOMAIN} from a package {@code languages/} directory.
 */
final class TextDomain
{
    /**
     * Load the first matching {@code .mo} for the current locale.
     *
     * @param non-empty-string $languagesDirectory Absolute path to {@code languages/} (contains {@code *-.mo}).
     */
    public static function loadFromDirectory(string $languagesDirectory): bool
    {
        if (! \function_exists('load_textdomain') || ! \function_exists('determine_locale')) {
            return false;
        }

        $directory = \rtrim($languagesDirectory, '/\\');
        if ($directory === '') {
            return false;
        }

        $domain = MessageTranslator::TEXT_DOMAIN;
        $locale = \determine_locale();
        $shortLocale = \strstr($locale, '_', true);
        if ($shortLocale === false) {
            $shortLocale = $locale;
        }

        $candidates = array(
            $directory . '/' . $domain . '-' . $locale . '.mo',
            $directory . '/' . $domain . '-' . $shortLocale . '.mo',
        );

        foreach ($candidates as $mofile) {
            if (\is_readable($mofile)) {
                return \load_textdomain($domain, $mofile);
            }
        }

        return false;
    }
}
