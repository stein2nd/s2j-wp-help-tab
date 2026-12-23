<?php

declare(strict_types=1);

namespace S2J\WPHelpTab\Tests\Unit;

use S2J\WPHelpTab\HtmlSanitizerInterface;

final class PassthroughHtmlSanitizer implements HtmlSanitizerInterface
{
    public function sanitize(string $html): string
    {
        return $html;
    }
}
