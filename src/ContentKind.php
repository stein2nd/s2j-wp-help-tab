<?php

declare(strict_types=1);

namespace S2J\WPHelpTab;

/**
 * How help tab payload is interpreted.
 */
enum ContentKind
{
    case MarkdownString;
    case MarkdownFile;
    case PlainFile;
}
