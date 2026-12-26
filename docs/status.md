# S2J WP Help Tab - 実装状況

最終更新: 2026-12-26

## 仕様書 (参照元) `{@status:s-h001}`

* [specs.md](./specs.md): 索引、用語、正本の階層
* [service_spec.md](./service_spec.md): 公開 API、入力形式、WordPress 連携 (SoT)
* [architecture.md](./architecture.md): コンポーネントとデータフロー
* [testing_spec.md](./testing_spec.md): テスト戦略
* [cicd.md](./cicd.md) / [release.md](./release.md): CI、リリース品質ゲート

## 機能一覧 `{@status:s-h002}`

**完了条件列:** 100% 到達用チェックリスト (1行 = PHPUnit ケース1件、または CI ステップ1件)。`[x]` = 満たし済み、`[ ]` = 未。正本 spec は各§の見出しリンク。

| 機能名 | 実装済み/未実装 | 実装％ | 完了条件 (100%) |
| --- | --- | --- | --- |
| 仕様分割 (`docs/`) | 確定 | — | [§ 仕様分割](#status-spec-docs) |
| 公開 API (`HelpTabRegistrar` / `ContentKind`) | 実装済み | 100 | [§ 公開 API](#status-api) (6/6) |
| ヘルプ本文生成 (`HelpTabContentBuilder`) | 実装済み | 100 | [§ 本文生成](#status-builder) (5/5) |
| プラグインヘッダー (`PluginHeaderMarkdown`) | 実装済み | 100 | [§ ヘッダー](#status-header) (2/2) |
| エラー文言 (`MessageTranslator`) | 実装済み | 100 | [§ エラー文言](#status-i18n) (1/1) |
| WordPress 登録 (`register` / `add_help_tab`) | 実装済み | 100 | [§ WordPress 登録](#status-registrar) (3/3) |
| PHPUnit / PHPStan / PHPCS / dist | 実装済み | 100 | [§ 品質ゲート](#status-quality) (8/8) |
| ホスト試し込み | 実装済み | 100 | [§ ホスト試し込み](#status-host) (3/3) — Ack 横断 + ヘルプ UI 手動 (2026-12-26) |
| Packagist 公開 | 実装済み | 100 | [§ Packagist](#status-packagist) (5/5) |

## 100% 完了条件チェックリスト `{@status:s100}`

### 仕様分割 {#status-spec-docs} `{@status:s-status-spec-docs}`

* [x] 初版仕様を `docs/` に昇格 ([specs.md](./specs.md) の昇格節、2026-12-23)
* [x] CI: `docs-lint` が `docs/**` と `docs_mod/**` を lint ([cicd.md](./cicd.md))

### 公開 API {#status-api} `{@status:s-api-status-api}`

正本: [service_spec.md](./service_spec.md)

* [x] `ContentKind` (`MarkdownString` / `MarkdownFile` / `PlainFile`)
* [x] `HelpTabRegistrar::create()` / `idPrefix()` / `tab()` / `register()`
* [x] `prependPluginHeaderToFirstTab()` (`MarkdownString` / `MarkdownFile` 先頭タブ)
* [x] `HelpTabDefinition` 値オブジェクト
* [x] `ParsedownMarkdownConverter`: `setSafeMode(true)`
* [x] `WordPressKsesHtmlSanitizer`: `wp_kses_post` (WP なしの場合 `strip_tags`)

### ヘルプ本文生成 {#status-builder} `{@status:s-status-builder}`

正本: [service_spec.md](./service_spec.md)「入力形式」/ [testing_spec.md](./testing_spec.md)

* [x] Test: `HelpTabContentBuilderTest::testMarkdownStringRendersHeadingsAndLists`
* [x] Test: `HelpTabContentBuilderTest::testMarkdownFileIsRendered`
* [x] Test: `HelpTabContentBuilderTest::testPlainFileWrapsEscapedContent`
* [x] Test: `HelpTabContentBuilderTest::testMissingMarkdownFileReturnsErrorParagraph`
* [x] Test: `HelpTabContentBuilderTest::testMissingPlainFileReturnsErrorParagraph`

### プラグインヘッダー {#status-header} `{@status:s-status-header}`

正本: [service_spec.md](./service_spec.md) `prependPluginHeaderToFirstTab`

* [x] Test: `PluginHeaderMarkdownTest::testPrependAddsNameAndVersion`
* [x] Test: `PluginHeaderMarkdownTest::testReadFromPluginFileWithoutWordPress`

### エラー文言 {#status-i18n} `{@status:s-status-i18n}`

正本: [service_spec.md](./service_spec.md)「エラー・欠落」

* [x] Test: `MessageTranslatorTest::testFallsBackToSourceStringWithoutWordPress`

### WordPress 登録 {#status-registrar} `{@status:s-wordpress-status-registrar}`

正本: [service_spec.md](./service_spec.md)「推奨配線」

* [x] 実装: `HelpTabRegistrar::register()`: `get_current_screen()` + `add_help_tab`
* [x] 配線例: [examples/inquiry-destination/README.md](../examples/inquiry-destination/README.md) / [s2j-inquiry-destination](https://github.com/stein2nd/s2j-inquiry-destination) `HelpTabs.php`
* [x] Test: `HelpTabRegistrarTest` — `register()` 境界 ( `get_current_screen` スタブ、`idPrefix` / `add_help_tab` 引数、screen null で no-op) ([testing_spec.md](./testing_spec.md))

### PHPUnit / PHPStan / PHPCS / dist {#status-quality} `{@status:s-h010}`

正本: [testing_spec.md](./testing_spec.md) / [cicd.md](./cicd.md)

* [x] Local: `npm run quality`: `composer validate-composer` / `verify-dist` / `test` / `phpstan` / `phpcs` ([`scripts/verify/all.sh`](../scripts/verify/all.sh))
* [x] Local: PHPUnit 全緑: **10** tests ([test-results.md](./test-results.md))
* [x] CI: [`.github/workflows/php-quality.yml`](../.github/workflows/php-quality.yml): `scripts/verify/all.sh`
* [x] CI: [`.github/workflows/release.yml`](../.github/workflows/release.yml): タグ `v0.0.2` で `scripts/verify/all.sh` 通過 (Release ワークフロー)
* [x] CI: [`.github/workflows/docs-lint.yml`](../.github/workflows/docs-lint.yml): `lint-docs` + `composer validate --strict`
* [x] `composer verify-dist`: [verify-composer-dist.sh](../scripts/verify-composer-dist.sh)
* [x] `.gitattributes` `export-ignore` と archive 除外の整合
* [x] PHPStan / PHPCS エラーなし (`composer lint:php`)
* [x] [testing_spec.md](./testing_spec.md) ユニット観点をカバー (Builder / Header / Translator)

### ホスト試し込み {#status-host} `{@status:s-status-host}`

正本: [service_spec.md](./service_spec.md)「試し込みプラグイン」

* [x] `s2j-inquiry-destination`: `HelpTabs::registerForMenuSlug()` + `HelpTabRegistrar` 3タブ
* [x] Composer パス 手順: [examples/inquiry-destination/README.md](../examples/inquiry-destination/README.md)
* [x] **横断 (2026-12-25):** テストベッド Local Sites [S2J Inquiry Destination](https://github.com/stein2nd/s2j-inquiry-destination) で Ack `wordpress` + fork Syft → `build/ACKNOWLEDGEMENTS.md` の Components に **`s2j/wp-help-tab` Copyright** 非空 ([fork § P2-5](https://github.com/stein2nd/syft/blob/s2j/notice-filesystem-enrichment/docs_mod/test-results.md#docs_mod_test-results-s-p2-5-composer-vendor)、[Ack test-results](https://github.com/stein2nd/s2j-acknowledgements/blob/main/docs/test-results.md))
* [x] **手動 E2E (2026-12-26):** 同一テストベッド、**設定 → S2J Inquiry Destination → ヘルプ**。About / **ライセンス** / **謝辞** タブで表示確認。[localization_spec.md](./localization_spec.md) どおり — タブラベルはホスト `.po` (**About** は英文のまま可)、About 本文は和訳 + 謝辞案内、License / 生成 Acknowledgements 本文は英文のまま。記録 [test-results.md](./test-results.md)

### Packagist 公開 {#status-packagist} `{@status:s-packagist-status-packagist}`

正本: [build_and_release.md](./build_and_release.md)

* [x] CI: [`.github/workflows/release.yml`](../.github/workflows/release.yml) — タグ `v*.*.*` で品質ゲート + 任意 Packagist API
* [x] Packagist 初回登録 ([`s2j/wp-help-tab`](https://packagist.org/packages/s2j/wp-help-tab)): **This package is auto updated.**、`dev-main` 同期済み
* [x] (任意・見送り) `PACKAGIST_USERNAME` / `PACKAGIST_TOKEN` — 未設定。主経路は Packagist **auto-update**; [`release.yml`](../.github/workflows/release.yml) の `packagist-update` は Secrets ありの場合のみ API 二重化
* [x] SemVer タグ `v0.0.2` push と GitHub Release (Packagist 正本。`v0.0.1` は re-tag blocked 時は `^0.0.2` を推奨)
* [x] ホスト代表 [S2J Inquiry Destination](https://github.com/stein2nd/s2j-inquiry-destination) が Packagist 安定版 `s2j/wp-help-tab:^0.0.2` でヘルプタブ表示まで確認 (Local Sites テストベッド、2026-12-26)

## 補足 `{@status:s-h013}`

**チェックリスト未完了サマリー:** 機能一覧・§100% の必須項は **すべて `[x]`** (2026-12-26)。

* **Packagist API Secrets:** 見送り (auto-update 主経路)。将来必要なら [build_and_release.md](./build_and_release.md) 手順6。
* **フル wp-phpunit:** [testing_spec.md](./testing_spec.md) の将来任意 (`HelpTabRegistrarTest` + 代表ホスト E2E で充足)。

* **Acknowledgements 生成** (Syft → … → `ACKNOWLEDGEMENTS.md`) はホスト CI の責務。本ライブラリは表示のみ ([specs.md](./specs.md) 生成パイプライン)。2026-12-25: Notice Copyright 横断、**2026-12-26:** `HelpTabRegistrar` + `ContentKind::MarkdownFile` で `build/ACKNOWLEDGEMENTS.md` をヘルプタブ表示まで確認済み。
* `register()` は境界 PHPUnit + 代表ホスト手動 E2E で担保。本物 `WP_Screen` の wp-phpunit は将来任意。
* **実装％** は、上記チェックリストの `[x]` / 全項の比率 (仕様分割は除く。Packagist / 手動 smoke は表記どおり)。
* initiative スナップショットは [implementation.md](./implementation.md)。完了後は [archive/README.md](./archive/README.md) に退避する運用。
