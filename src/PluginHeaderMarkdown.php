<?php

declare(strict_types=1);

namespace S2J\WPHelpTab;

/**
 * Prepends plugin name and version as Markdown (About header analogue).
 */
final class PluginHeaderMarkdown
{
    /**
     * @return array{name: string, version: string}|null
     */
    public static function readFromPluginFile(string $pluginMainFile): ?array
    {
        if (!\is_readable($pluginMainFile)) {
            return null;
        }

        if (\function_exists('get_plugin_data')) {
            $data = get_plugin_data($pluginMainFile, false, false);

            return array(
                'name' => (string) ($data['Name'] ?? ''),
                'version' => (string) ($data['Version'] ?? ''),
            );
        }

        return self::parsePluginHeader($pluginMainFile);
    }

    public static function prepend(string $markdown, string $name, string $version): string
    {
        if ($name === '' && $version === '') {
            return $markdown;
        }

        $line = '**' . self::escapeMarkdownLabel($name) . '**';
        if ($version !== '') {
            $line .= ' ' . self::escapeMarkdownLabel($version);
        }

        return $line . "\n\n" . $markdown;
    }

    private static function escapeMarkdownLabel(string $value): string
    {
        return \str_replace(array('\\', '*', '_', '[', ']'), array('\\\\', '\\*', '\\_', '\\[', '\\]'), $value);
    }

    /**
     * Minimal header parse when WordPress is not loaded (tests).
     *
     * @return array{name: string, version: string}|null
     */
    private static function parsePluginHeader(string $pluginMainFile): ?array
    {
        $contents = \file_get_contents($pluginMainFile);
        if ($contents === false) {
            return null;
        }

        $name = self::matchHeaderField($contents, 'Plugin Name');
        $version = self::matchHeaderField($contents, 'Version');

        if ($name === '' && $version === '') {
            return null;
        }

        return array('name' => $name, 'version' => $version);
    }

    private static function matchHeaderField(string $contents, string $field): string
    {
        if (\preg_match('/^\s*\*?\s*' . \preg_quote($field, '/') . ':\s*(.+)$/mi', $contents, $matches) !== 1) {
            return '';
        }

        return \trim($matches[1]);
    }
}
