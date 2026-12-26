# S2J WP Help Tab - 仕様書の起点

本リポジトリの **確定仕様** は `docs/` に置きます。合意前のドラフトは `docs_mod/` を使い、昇格後に `docs/` に移します。

## `docs/` の読み方 (索引) `{@specs:s-docs}`

「生成と表示の分離」は意図的に複数文書に繰り返します。役割は次のとおりです。

| 文書 | 役割 | 読むとき |
| --- | --- | --- |
| [concept.md](./concept.md) | **Why** (なぜ存在するか、何をしないか) | 方針の確認 |
| [overview.md](./overview.md) | **地図** (層と置き場の一覧) | 全体像の把握 |
| [principles.md](./principles.md) | **How を制約する原則** (設計判断のルール) | 実装・レビュー時 |
| [localization_spec.md](./localization_spec.md) | **翻訳指針** (タブラベルと本文、About 前置き) | ホスト i18n、謝辞表示の説明 |
| [architecture.md](./architecture.md) | **構造** (コンポーネントとデータフロー) | コードを触る前 |
| [service_spec.md](./service_spec.md) | **What / API** (公開仕様の正本) | ホスト統合、API 確認 |
| [status.md](./status.md) | **進捗** (運用) | 実装・レビュー時 |
| [implementation.md](./implementation.md) | **When** (イニシアチブのスナップショット) | リリース準備 |

## 正本の階層 `{@specs:s-h002}`

他 S2J Composer ライブラリと同型です。内容がぶつれたときは下表の文書を優先します。

| 関心 | 正本 |
| --- | --- |
| API、挙動 | [service_spec.md](./service_spec.md) |
| ローカライズ・翻訳指針 | [localization_spec.md](./localization_spec.md) |
| 構造 | [architecture.md](./architecture.md) |
| テスト範囲 | [testing_spec.md](./testing_spec.md) |
| 進捗 | [status.md](./status.md) |
| CI / ローカル実行 | [cicd.md](./cicd.md) (`testing_spec.md` からリンク。README の [開発](../README.md) も参照可) |

## 用語集 (早見) `{@specs:s-h003}`

| 用語 | 意味 | 詳細 |
| --- | --- | --- |
| ヘルプタブ | コンテキストヘルプ内の1タブ (`add_help_tab`) | 本書「UI 用語 (正本)」 |
| コンテキストヘルプ | 管理画面の上部「ヘルプ」を開いた領域 | 同上 |
| `hook_suffix` / `load-{hook_suffix}` | 管理画面ロードフックの接尾辞とアクション名 | 本書「フック用語 (正本)」 |
| `ContentKind` | Markdown / ファイル種別の enum | 本書「`ContentKind` 表記 (正本)」 |

## 試し込みの正本 `{@specs:s-h004}`

ホストへの配線手順、Composer パス の **正本** は [examples/inquiry-destination/README.md](../examples/inquiry-destination/README.md) です。[service_spec.md](./service_spec.md) の推奨配線とコード例はこれに従います。bootstrap に `load-*` を直書きするだけの例は置きません。

## `docs_mod/` から `docs/` への昇格 `{@specs:s-docsmod-docs}`

**2026-12-23**: 初版仕様を `docs/` に移行済みです。ファイル名は **`service_spec.md`** など **小文字** を正とし、他リポジトリの `docs/SERVICE_SPEC.md` 表記とはそろえません。次回以降は [docs_mod/README.md](../docs_mod/README.md) のとおり、ドラフトを `docs_mod/` に置いてから昇格します。

## 名称 (正本) `{@specs:s-h006}`

| 文脈 | 表記 |
| --- | --- |
| S2J 製品名 (文書見出し) | **S2J WP Help Tab** |
| Composer パッケージ | **`s2j/wp-help-tab`** |
| GitHub リポジトリ | **s2j-wp-help-tab** |
| PHP 名前空間 | `S2J\WPHelpTab\` |

## UI 用語 (正本) `{@specs:s-ui}`

**コンテキストヘルプ** とは、WordPress 管理画面 **上部の「ヘルプ」** を開いた際に表示される、タブ領域のことです。`docs/` 以降は短文として **ヘルプタブ** と表記します (`add_help_tab` API と対応)。

## その他の表記 (正本) `{@specs:s-h008}`

* 見出しは **非目的** に統一 (`非目標` は使わない)。
* 組込みは **ホストプラグイン** (中点なし。「ホスト・プラグイン」は使わない)。
* 権限は **権限 (`capability`)** と書く (英語のみの `capability` 単独表記は避ける)。

| ドキュメント | 内容 |
| --- | --- |
| [testing_spec.md](./testing_spec.md) | テスト戦略、観点 |
| [cicd.md](./cicd.md) | CI / ローカルでの検証コマンド |
| [release.md](./release.md) | リリース前品質ゲート |
| [build_and_release.md](./build_and_release.md) | Packagist、SemVer タグ、CHANGELOG |
| [test-results.md](./test-results.md) | テスト実行結果の記録枠 |

## 生成パイプライン (正本) `{@specs:s-h009}`

ホストプラグインの CI / ビルドで使う OSS 謝辞の生成順は、Swift 実運用と同じく、次の **4段** に固定します。

* 生成チェーン: [Syft (S2J fork)](https://github.com/stein2nd/syft/tree/s2j/gpl-appendix-copyright-marker) → [Feluda](https://github.com/anistark/feluda) (任意) → [S2J OSS Notice](https://github.com/stein2nd/s2j-oss-notice) → [S2J Acknowledgements](https://github.com/stein2nd/s2j-acknowledgements)。

**最終成果物** は `ACKNOWLEDGEMENTS.md` です (リリース ZIP やリポジトリに同梱し、ヘルプタブでは `ContentKind::MarkdownFile` で読み込む想定)。本ライブラリ (S2J WP Help Tab) はこの生成チェーンを実行せず、**表示のみ** を担います。

他の `docs/*.md` で生成順を触れる場合は、上記1行 (または本節) と矛盾しない表記にします。

## フック用語 (正本) `{@specs:s-h010}`

本プロジェクトでは、管理画面のロードフックを **`load-{hook_suffix}`** と表記します。`$hook_suffix` は `add_options_page` 等が返す **フック接尾辞** です。登録は `add_action( 'load-' . $hook_suffix, ... )` とします。

**例**: 設定画面の `page` 引数 (メニュースラッグ) が `my-plugin` の場合、`$hook_suffix` は `settings_page_my-plugin`、アクション名は **`load-settings_page_my-plugin`** です。

他の `docs/*.md` では `load-{hook}` や `load-{page_hook}` を使わず、`load-{hook_suffix}` (または上記のように展開した具体名) にそろえます。

## `ContentKind` 表記 (正本) `{@specs:s-contentkind}`

入力種別は PHP の enum case 名 (**PascalCase**) を正とします: `ContentKind::MarkdownString`、`ContentKind::MarkdownFile`、`ContentKind::PlainFile`。`markdownString` などの camelCase 風表記は使いません。一覧は [service_spec.md](./service_spec.md) の「入力形式」節を参照してください。

## ホスト配線 (推奨) `{@specs:s-h012}`

設定画面が `MENU_SLUG` を持つ場合は、**設定画面の `register()` から** ホスト Help クラスの `registerForMenuSlug($slug)` を呼び、内部で `load-settings_page_{slug}` (`load-{hook_suffix}` の一例) に `HelpTabRegistrar` を結び付けます。詳細は [service_spec.md](./service_spec.md) の「推奨配線」節を参照してください。
