<?php

declare(strict_types=1);

namespace S2J\WPHelpTab\Tests\Unit;

use PHPUnit\Framework\TestCase;
use S2J\WPHelpTab\MessageTranslator;

final class MessageTranslatorTest extends TestCase
{
    public function testFallsBackToSourceStringWithoutWordPress(): void
    {
        self::assertSame(
            'Document file could not be read.',
            MessageTranslator::translate('Document file could not be read.'),
        );
        self::assertSame('s2j-wp-help-tab', MessageTranslator::TEXT_DOMAIN);
    }
}
