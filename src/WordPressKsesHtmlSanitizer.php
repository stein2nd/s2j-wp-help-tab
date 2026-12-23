<?php

declare(strict_types=1);

namespace S2J\WPHelpTab;

final class WordPressKsesHtmlSanitizer implements HtmlSanitizerInterface
{
    public function sanitize(string $html): string
    {
        if (\function_exists('wp_kses_post')) {
            return wp_kses_post($html);
        }

        return \strip_tags($html);
    }
}
