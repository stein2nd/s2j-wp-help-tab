<?php

declare(strict_types=1);

namespace S2J\WPHelpTab;

interface HtmlSanitizerInterface
{
    public function sanitize(string $html): string;
}
