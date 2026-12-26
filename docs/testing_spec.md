# S2J WP Help Tab - テスト仕様

## 概要 `{@testing_spec:s-h001}`

S2J WP Help Tab の **テスト戦略のスコープ** を定義する文書です (何を自動化し、何を手動に残すか)。

## 目的 `{@testing_spec:s-h002}`

* **初版**: WordPress 非依存の PHPUnit で、`HelpTabContentBuilder` と付随クラスの変換・エラー表示を担保する。
* **登録境界**: `HelpTabRegistrar::register()` は `get_current_screen` スタブ + `add_help_tab` 記録の PHPUnit で検証する (WP ブートストラップ不要)。
* **手動**: 代表ホスト (Inquiry Destination) でヘルプタブ E2E。
* **将来の任意**: フル wp-phpunit / 複数 WordPress コア版での本物 `WP_Screen` 統合。
* **記録**: 実行結果は [test-results.md](./test-results.md)、コマンドは [cicd.md](./cicd.md)、リリース前ゲートは [release.md](./release.md)。

## 非目的 `{@testing_spec:s-h003}`

本仕様は、CI ワークフローの YAML、ランナー構成、リリース可否の判断自体を定義しません。自動生成される生のテスト出力を本仕様に埋め込みません。

## 責務 `{@testing_spec:s-h004}`

何を、なぜ、どのレベルでテストするかを正本とします。

### ユニット (PHPUnit、WordPress なし) `{@testing_spec:s-phpunit-wordpress}`

| 対象 | 観点 |
| --- | --- |
| `HelpTabContentBuilder` | `ContentKind::MarkdownString` が見出し・リストを HTML 化する |
| 同上 | `ContentKind::PlainFile` が `<pre>` でエスケープされる |
| 同上 | 存在しないファイルパスでエラー HTML (fatal しない) |
| `PluginHeaderMarkdown` | プラグインヘッダー文字列が Markdown 先頭に付く |
| `HelpTabRegistrar::register()` | screen が null のとき no-op、`idPrefix` + `add_help_tab` 引数 (境界スタブ) |

### 手動 (ホスト試し込み) `{@testing_spec:s-h006}`

* プラグイン設定画面を開き、「ヘルプ」から About / License / Acknowledgements タブが表示されること。
* Acknowledgements が長文でも設定フォームを圧迫しないこと。

## 非責務 `{@testing_spec:s-h007}`

CI 上の実行方法は [`cicd.md`](./cicd.md) (正本。[README.md](../README.md) の開発節からもリンク)、リリース前後の品質ゲートは [`release.md`](./release.md)、生のテスト結果は [`test-results.md`](./test-results.md) とします。
機能の正本は、各専門仕様とします。
