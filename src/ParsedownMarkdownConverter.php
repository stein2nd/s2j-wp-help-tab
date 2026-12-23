<?php

declare(strict_types=1);

namespace S2J\WPHelpTab;

use Parsedown;

final class ParsedownMarkdownConverter implements MarkdownConverterInterface
{
    public function convert(string $markdown): string
    {
        $parser = new Parsedown();
        $parser->setSafeMode(true);

        return $parser->text($markdown);
    }
}
