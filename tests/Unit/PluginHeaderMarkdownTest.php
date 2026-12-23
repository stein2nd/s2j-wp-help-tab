<?php

declare(strict_types=1);

namespace S2J\WPHelpTab\Tests\Unit;

use PHPUnit\Framework\TestCase;
use S2J\WPHelpTab\PluginHeaderMarkdown;

final class PluginHeaderMarkdownTest extends TestCase
{
    public function testPrependAddsNameAndVersion(): void
    {
        $result = PluginHeaderMarkdown::prepend('Body text.', 'My Plugin', '1.2.3');

        self::assertSame("**My Plugin** 1.2.3\n\nBody text.", $result);
    }

    public function testReadFromPluginFileWithoutWordPress(): void
    {
        $fixture = dirname(__DIR__, 2) . '/tests/fixtures/plugin-header.php';
        $data = PluginHeaderMarkdown::readFromPluginFile($fixture);

        self::assertNotNull($data);
        self::assertSame('Fixture Plugin', $data['name']);
        self::assertSame('9.9.9', $data['version']);
    }
}
