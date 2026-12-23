<?php

declare(strict_types=1);

namespace S2J\WPHelpTab;

final class HelpTabContentBuilder
{
    public function __construct(
        private MarkdownConverterInterface $markdownConverter,
        private HtmlSanitizerInterface $htmlSanitizer,
    ) {
    }

    public function build(HelpTabDefinition $tab): string
    {
        return match ($tab->kind) {
            ContentKind::MarkdownString => $this->buildMarkdownHtml($tab->payload),
            ContentKind::MarkdownFile => $this->buildMarkdownFileHtml($tab->payload),
            ContentKind::PlainFile => $this->buildPlainFileHtml($tab->payload),
        };
    }

    private function buildMarkdownHtml(string $markdown): string
    {
        $html = $this->markdownConverter->convert($markdown);

        return $this->htmlSanitizer->sanitize($html);
    }

    private function buildMarkdownFileHtml(string $path): string
    {
        $markdown = $this->readFile($path);
        if ($markdown === null) {
            return $this->errorParagraph(
                MessageTranslator::translate('Document file could not be read.'),
            );
        }

        return $this->buildMarkdownHtml($markdown);
    }

    private function buildPlainFileHtml(string $path): string
    {
        $text = $this->readFile($path);
        if ($text === null) {
            return $this->errorParagraph(
                MessageTranslator::translate('Text file could not be read.'),
            );
        }

        $escaped = \htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

        return '<pre class="s2j-wp-help-tab-plain">' . $escaped . '</pre>';
    }

    private function readFile(string $path): ?string
    {
        if ($path === '' || !\is_readable($path)) {
            return null;
        }

        $contents = \file_get_contents($path);

        return $contents === false ? null : $contents;
    }

    private function errorParagraph(string $message): string
    {
        $escaped = \htmlspecialchars($message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

        return '<p class="s2j-wp-help-tab-error">' . $escaped . '</p>';
    }
}
