# S2J WP Help Tab - CHANGELOG

## unreleased

## 0.0.2 - 2026-12-23

### Fixed

* `phpunit/phpunit` を `^12` に下げ、`composer.lock` を GitHub Actions (PHP v8.3) で `composer install` できるよう整合。

### Changed

* Packagist の安定版イミュータビリティにより `v0.0.1` タグ付け直しは取り込まれないため、Composer 向け正本を **`0.0.2`** とする (`0.0.1` は re-tag blocked の可能性あり)。

## 0.0.1 - 2026-12-23

### Added

* `HelpTabRegistrar` と `ContentKind` (`MarkdownString` / `MarkdownFile` / `PlainFile`)。
* Packagist [`s2j/wp-help-tab`](https://packagist.org/packages/s2j/wp-help-tab) を初回登録し、GitHub 連携の **auto-update** を有効化。
* `MessageTranslator` (エラー文言の `__( ..., 's2j-wp-help-tab' )`)。
* `HelpTabContentBuilder` (Parsedown + `wp_kses_post`)、任意の `prependPluginHeaderToFirstTab`。
* `TextDomain::loadFromDirectory()` と `languages/` (`s2j-wp-help-tab.pot` / `ja.po` / `ja.mo`)。
* PHPUnit **8** 件 (`HelpTabContentBuilder` の `PlainFile` 欠落含む)。
* Composer: `validate-composer`、`verify-dist` ([`scripts/verify-composer-dist.sh`](scripts/verify-composer-dist.sh))、`lint:i18n` (文言 lint / `.pot` 同期 / WPCS I18n)。
* npm: `quality`、`test`、`verify:dist`、`lint:i18n` 等 ([`package.json`](package.json))。
* GitHub Actions: [`php-quality.yml`](.github/workflows/php-quality.yml)、タグ用 [`release.yml`](.github/workflows/release.yml) (Webinar Service と同型)。
* 初版仕様を `docs/` に昇格 (`docs_mod/` はドラフト用)。[`docs/status.md`](docs/status.md) に実装状況サマリー (機能一覧、100% チェックリスト)。
* README、[examples/inquiry-destination/README.md](examples/inquiry-destination/README.md) (配線、text domain ロード)。

### Changed

* README: Packagist 経由の `composer require` を正とするインストール注記。
* [`docs/status.md`](docs/status.md): Packagist 公開チェックリスト (初回登録、auto-update) を更新。
* サービス仕様のフック表記 (`load-{hook_suffix}`) と配線サンプルコードの誤記を修正。
* Packagist 連携: [docs/build_and_release.md](docs/build_and_release.md)、[`release.yml`](.github/workflows/release.yml) (auto-update + 任意 API)。
* i18n: `.pot` は [`scripts/i18n/write-pot.php`](scripts/i18n/write-pot.php) で `MessageTranslator::translate()` から生成 (`wp i18n make-pot` は未対応)。
* `.gitattributes` の `export-ignore` と `composer archive` 除外を整合 (配布 ZIP に `languages/*.mo` を含める)。
