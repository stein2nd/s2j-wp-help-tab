<?php

declare(strict_types=1);

namespace S2J\WPHelpTab;

interface MarkdownConverterInterface
{
    public function convert(string $markdown): string;
}
