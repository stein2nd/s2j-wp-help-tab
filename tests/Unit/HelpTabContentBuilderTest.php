<?php

declare(strict_types=1);

namespace S2J\WPHelpTab\Tests\Unit;

use PHPUnit\Framework\TestCase;
use S2J\WPHelpTab\ContentKind;
use S2J\WPHelpTab\HelpTabContentBuilder;
use S2J\WPHelpTab\HelpTabDefinition;
use S2J\WPHelpTab\ParsedownMarkdownConverter;

final class HelpTabContentBuilderTest extends TestCase
{
    private HelpTabContentBuilder $builder;

    protected function setUp(): void
    {
        $this->builder = new HelpTabContentBuilder(
            new ParsedownMarkdownConverter(),
            new PassthroughHtmlSanitizer(),
        );
    }

    public function testMarkdownStringRendersHeadingsAndLists(): void
    {
        $tab = new HelpTabDefinition(
            'about',
            'About',
            "# Title\n\n- one\n",
            ContentKind::MarkdownString,
        );

        $html = $this->builder->build($tab);

        self::assertStringContainsString('<h1>Title</h1>', $html);
        self::assertStringContainsString('<ul>', $html);
        self::assertStringContainsString('one', $html);
    }

    public function testPlainFileWrapsEscapedContent(): void
    {
        $path = dirname(__DIR__) . '/fixtures/hello.txt';
        $tab = new HelpTabDefinition('license', 'License', $path, ContentKind::PlainFile);

        $html = $this->builder->build($tab);

        self::assertStringContainsString('<pre class="s2j-wp-help-tab-plain">', $html);
        self::assertStringContainsString('Hello license line.', $html);
        self::assertStringNotContainsString('<script', $html);
    }

    public function testMissingMarkdownFileReturnsErrorParagraph(): void
    {
        $tab = new HelpTabDefinition(
            'ack',
            'Ack',
            '/path/does/not/exist.md',
            ContentKind::MarkdownFile,
        );

        $html = $this->builder->build($tab);

        self::assertStringContainsString('s2j-wp-help-tab-error', $html);
        self::assertStringContainsString('Document file could not be read.', $html);
    }

    public function testMissingPlainFileReturnsErrorParagraph(): void
    {
        $tab = new HelpTabDefinition(
            'license',
            'License',
            '/path/does/not/exist.txt',
            ContentKind::PlainFile,
        );

        $html = $this->builder->build($tab);

        self::assertStringContainsString('s2j-wp-help-tab-error', $html);
        self::assertStringContainsString('Text file could not be read.', $html);
    }

    public function testMarkdownFileIsRendered(): void
    {
        $path = dirname(__DIR__) . '/fixtures/sample.md';
        $tab = new HelpTabDefinition('ack', 'Ack', $path, ContentKind::MarkdownFile);

        $html = $this->builder->build($tab);

        self::assertStringContainsString('<h1>Sample</h1>', $html);
    }
}
