# S2J WP Help Tab - CI/CD (初版スタブ)

## 概要 `{@cicd:s-h001}`

本ドキュメントは、リポジトリにおける **継続的インテグレーション (CI)** の実行方法の正本です。初版はスタブであり、詳細なジョブ設計は後続 initiative で拡張します。

## 目的 `{@cicd:s-h002}`

* ローカルと CI で再現できる検証コマンドを1箇所にまとめる。
* [`testing_spec.md`](./testing_spec.md) が定義するテスト、Lint をどう実行するかを示す。

## 非目的 `{@cicd:s-h003}`

* テスト観点そのものの定義 (正本は `testing_spec.md`)。
* リリース可否の判断基準 (正本は [`release.md`](./release.md))。
* ホストプラグイン側の Acknowledgements 生成パイプライン CI。

## ローカル (開発者マシン) `{@cicd:s-h004}`

| 目的 | コマンド |
| --- | --- |
| PHP 一式 (推奨) | `npm run quality` ([`scripts/verify/all.sh`](../scripts/verify/all.sh): validate / verify-dist / test / phpstan / phpcs) |
| PHP ユニットテスト | `npm run test` または `composer test` |
| Composer 検証 | `npm run validate:composer` |
| Composer 配布 ZIP | `npm run verify:dist` ([`scripts/verify-composer-dist.sh`](../scripts/verify-composer-dist.sh)) |
| PHP 静的解析・スタイル | `npm run lint:php` (`composer lint:php`) |
| ドキュメント Lint | `npm run lint:docs` |
| i18n (commit 前推奨) | `composer lint:i18n` (文言 lint + `.pot` 同期。msgid 変更後は `composer i18n:pot`) |

前提: `composer install` および `npm ci` (ドキュメント Lint 用)。

## GitHub Actions (現状) `{@cicd:s-github-actions}`

ワークフロー:

| ファイル | ジョブ | 内容 |
| --- | --- | --- |
| [`.github/workflows/docs-lint.yml`](../.github/workflows/docs-lint.yml) | `lint-docs` | `npm run lint:docs` (`docs/**` と `docs_mod/**` の Markdown) |
| 同上 | `composer-platform` | `composer validate --strict` |
| [`.github/workflows/php-quality.yml`](../.github/workflows/php-quality.yml) | `php-quality` | `bash scripts/verify/all.sh` (`npm run quality` と同型。i18n 含む) |
| [`.github/workflows/release.yml`](../.github/workflows/release.yml) | `php-quality` → `packagist-update` | タグ `v*.*.*` で品質ゲート後、任意 Packagist API 更新 |

## 非責務 `{@cicd:s-h006}`

生の PHPUnit 出力の保管は [`test-results.md`](./test-results.md) とします。
