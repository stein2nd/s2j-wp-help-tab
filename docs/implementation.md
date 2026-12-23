# S2J WP Help Tab - 実装タスク

完了した initiative のチェックリスト (スナップショット) です。**進捗の正本** は [`status.md`](./status.md) (仕様参照・機能一覧・100% チェックリスト)。新しい initiative を始めるときは implementation を差し替えるか `docs/archive/` に退避してから書き直します。

## 概要 `{@implementation:s-h001}`

[`docs/service_spec.md`](./service_spec.md) に沿った初版 (v0.1) の実装イニシアチブです。

## 目的 `{@implementation:s-h002}`

* 最小 API で About / License / Acknowledgements の3タブ構成をホストから登録できるようにする。
* PHPUnit で `HelpTabContentBuilder` を検証する。

## 非目的 `{@implementation:s-h003}`

* WordPress 統合テスト (wp-phpunit) の整備 (後続イニシアチブ)。
* スタイルシートの注入 (ヘルプタブはコア CSS のみ)。

## 責務 `{@implementation:s-h004}`

| タスク | 状態 |
| --- | --- |
| `ContentKind`, `HelpTabDefinition` | 完了 |
| `HelpTabContentBuilder` + Parsedown | 完了 |
| `HelpTabRegistrar` + `add_help_tab` | 完了 |
| `prependPluginHeaderToFirstTab` | 完了 |
| PHPUnit (Builder / plain / Markdown) | 完了 |
| `composer.json` に `erusev/parsedown` | 完了 |
| `phpunit.xml` / bootstrap | 完了 |
| README 概要 | 完了 |
| s2j-inquiry-destination 試し込み | 完了 |

## 非責務 `{@implementation:s-h005}`

* Packagist 公開、タグ付けリリース。
* (完了)`docs_mod/` → `docs/` への昇格 (2026-12-23。[specs.md](./specs.md) の昇格節)。
