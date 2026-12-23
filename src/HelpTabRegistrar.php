<?php

declare(strict_types=1);

namespace S2J\WPHelpTab;

final class HelpTabRegistrar
{
    private string $idPrefix = '';

    /** @var list<HelpTabDefinition> */
    private array $tabs = array();

    private ?string $pluginMainFileForHeader = null;

    public function __construct(
        private HelpTabContentBuilder $contentBuilder,
    ) {
    }

    public static function create(?HelpTabContentBuilder $contentBuilder = null): self
    {
        $builder = $contentBuilder ?? new HelpTabContentBuilder(
            new ParsedownMarkdownConverter(),
            new WordPressKsesHtmlSanitizer(),
        );

        return new self($builder);
    }

    public function idPrefix(string $prefix): self
    {
        $this->idPrefix = $prefix;

        return $this;
    }

    public function tab(string $id, string $title, string $payload, ContentKind $kind): self
    {
        $this->tabs[] = new HelpTabDefinition($id, $title, $payload, $kind);

        return $this;
    }

    public function prependPluginHeaderToFirstTab(string $pluginMainFile): self
    {
        $this->pluginMainFileForHeader = $pluginMainFile;

        return $this;
    }

    public function register(): void
    {
        if (! \function_exists('get_current_screen')) {
            return;
        }

        $screen = get_current_screen();
        if ($screen === null) {
            return;
        }

        $tabs = $this->applyPluginHeaderToFirstTab($this->tabs);

        foreach ($tabs as $tab) {
            $content = $this->contentBuilder->build($tab);
            $screen->add_help_tab(
                array(
                    'id' => $this->idPrefix . $tab->id,
                    'title' => $tab->title,
                    'content' => $content,
                )
            );
        }
    }

    /**
     * @param list<HelpTabDefinition> $tabs
     * @return list<HelpTabDefinition>
     */
    private function applyPluginHeaderToFirstTab(array $tabs): array
    {
        if ($this->pluginMainFileForHeader === null || $tabs === array()) {
            return $tabs;
        }

        $header = PluginHeaderMarkdown::readFromPluginFile($this->pluginMainFileForHeader);
        if ($header === null) {
            return $tabs;
        }

        $first = $tabs[0];
        if (! $first->isMarkdown()) {
            return $tabs;
        }

        $payload = match ($first->kind) {
            ContentKind::MarkdownString => PluginHeaderMarkdown::prepend(
                $first->payload,
                $header['name'],
                $header['version'],
            ),
            ContentKind::MarkdownFile => $first->payload,
            ContentKind::PlainFile => $first->payload,
        };

        if ($first->kind === ContentKind::MarkdownFile) {
            $markdown = $this->readMarkdownFile($first->payload);
            if ($markdown !== null) {
                $payload = PluginHeaderMarkdown::prepend($markdown, $header['name'], $header['version']);
                $tabs[0] = new HelpTabDefinition($first->id, $first->title, $payload, ContentKind::MarkdownString);
            }

            return $tabs;
        }

        $tabs[0] = $first->withPayload($payload);

        return $tabs;
    }

    private function readMarkdownFile(string $path): ?string
    {
        if ($path === '' || ! \is_readable($path)) {
            return null;
        }

        $contents = \file_get_contents($path);

        return $contents === false ? null : $contents;
    }
}
