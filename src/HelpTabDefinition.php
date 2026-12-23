<?php

declare(strict_types=1);

namespace S2J\WPHelpTab;

/**
 * One contextual help tab (id and title are host-facing; id is suffixed with registrar prefix).
 */
final readonly class HelpTabDefinition
{
    public function __construct(
        public string $id,
        public string $title,
        public string $payload,
        public ContentKind $kind,
    ) {
    }

    public function isMarkdown(): bool
    {
        return $this->kind === ContentKind::MarkdownString
            || $this->kind === ContentKind::MarkdownFile;
    }

    public function withPayload(string $payload): self
    {
        return new self($this->id, $this->title, $payload, $this->kind);
    }
}
