# S2J WP Help Tab - サービス仕様

## 概要 `{@service_spec:s-h001}`

本ドキュメントは、S2J WP Help Tab の公開 API、入力形式、WordPress 連携、エラー扱いを定義します。

## 目的 `{@service_spec:s-h002}`

WordPress プラグインの **設定画面 (および同型の `load-{hook_suffix}` 画面)** において、ヘルプタブに Markdown / テキストドキュメントを表示します (`WP_Screen::add_help_tab()`)。[S2J About Window](https://github.com/stein2nd/s2j-about-window) の表示責務に相当する PHP 側アダプタです。名称、UI 用語、表記の正本は [specs.md](./specs.md) です。

## 非目的 (本ライブラリ) `{@service_spec:s-h003}`

* [Syft (S2J fork)](https://github.com/stein2nd/syft/tree/s2j/gpl-appendix-copyright-marker) → [Feluda](https://github.com/anistark/feluda) (任意) → [S2J OSS Notice](https://github.com/stein2nd/s2j-oss-notice) → [S2J Acknowledgements](https://github.com/stein2nd/s2j-acknowledgements) による生成および `ACKNOWLEDGEMENTS.md` の出力 ([specs.md](./specs.md))。
* サイト公開側への謝辞表示、`readme.txt` 編集。
* カスタム投稿タイプやブロックの登録。
* ホストがエラー文言を差し替えるコールバックやメッセージキー API (初版は `__()` + 本パッケージの text domain のみ)。

## 入力形式 `{@service_spec:s-h004}`

初版は、次の3種のみをサポートします (`ContentKind`)。

| 種別 (`ContentKind`) | 説明 | 表示 |
| --- | --- | --- |
| `MarkdownString` | 呼び出し側が渡す UTF-8文字列 | Markdown → HTML |
| `MarkdownFile` | ディスク上の `.md` 等 | ロード後、上と同じ |
| `PlainFile` | `LICENSE.txt` 等 | `esc_html` した本文を `<pre class="s2j-wp-help-tab-plain">` で表示 |

コードでは `ContentKind::MarkdownString` など **PascalCase の enum case** をそのまま使います。

## 実装者チェックリスト (ホストプラグイン) `{@service_spec:s-h005}`

* [ ] `load-{hook_suffix}` コールバック内でのみ `HelpTabRegistrar::register()` を呼ぶ ([specs.md](./specs.md) の推奨配線)
* [ ] `idPrefix()` にプラグイン接頭辞を設定する
* [ ] About / License / Acknowledgements を別タブに分ける
* [ ] `ACKNOWLEDGEMENTS.md` (または同等) をリリース ZIP / 配布物に同梱し、`ContentKind::MarkdownFile` で指す
* [ ] 設定画面でヘルプタブを手動確認する ([release.md](./release.md))

配線の手順正本: [examples/inquiry-destination/README.md](../examples/inquiry-destination/README.md)。

## 公開 API (初版) `{@service_spec:s-api}`

### `HelpTabRegistrar` `{@service_spec:s-helptabregistrar}`

#### ホスト向け `{@service_spec:s-h008}`

* `HelpTabRegistrar::create(): self`: ビルダ開始 (引数なし。内部でデフォルトの `HelpTabContentBuilder` を組み立てる)。
* `idPrefix(string $prefix): self`: タブ `id` の接頭辞。`add_help_tab` の `id` は接頭辞と `tab()` で渡した短い `id` の連結。**空文字は許容するが、非推奨** (未設定だと、他プラグインのタブ `id` と衝突しうる)。本番のホストプラグインは **必ず** プラグインスラッグ等の接頭辞を付ける (例: `my-plugin-`)。将来の major で空を拒否する可能性がある。
* `tab(string $id, string $title, string $payload, ContentKind $kind): self`: タブ1件追加。`$payload` は Markdown 文字列または絶対/相対ファイルパス。
* `prependPluginHeaderToFirstTab(string $pluginMainFile): self`: 任意。登録タブの **先頭** が Markdown 系のとき、プラグイン名、バージョン (`get_plugin_data`) を Markdown 先頭に付与する。
    * 先頭が `ContentKind::MarkdownString` の場合: インライン文字列の先頭に付与。
    * 先頭が `ContentKind::MarkdownFile` の場合: ファイルをロード、内容を `MarkdownString` 相当として先頭に付与してから HTML 化する (ファイルパスのままでは付与しないが、**ヘッダーは付く**)。
    * 先頭が `PlainFile` の場合: 付与しない (no-op)。
* `register(): void`: **必ず** `load-{hook_suffix}` コールバック内で呼ぶ。`get_current_screen()` に対して `add_help_tab` を実行。

#### 拡張・テスト向け `{@service_spec:s-h009}`

* `HelpTabRegistrar::create(?HelpTabContentBuilder $contentBuilder = null)`: 第1引数で `HelpTabContentBuilder` を差し替え可能 (PHPUnit で `MarkdownConverterInterface` / `HtmlSanitizerInterface` を注入するとき)。**ホストプラグインは、引数を渡さない**。
* `new HelpTabRegistrar(HelpTabContentBuilder $contentBuilder)`: 同上。通常は `create()` を使う。

### 推奨配線 (ホスト) `{@service_spec:s-h010}`

設定画面 (`add_options_page` 等) が **`MENU_SLUG` (または `menuSlug()`)** を保持するプラグインでは、次を推奨します。

1. **ホスト Help クラス** (`HelpTabs` 等): 文言、ファイルパス定数をまとめ、`registerForMenuSlug(string $menuSlug)` で `load-settings_page_{$menuSlug}` を登録する。
2. **設定画面クラス** の `register()`: `HelpTabs::registerForMenuSlug(self::MENU_SLUG)` を1行足す (メニュー定義とヘルプを、同じ画面に結び付ける)。
3. **`load-{hook_suffix}` コールバック内**: `HelpTabRegistrar::create()…->register()` を呼ぶ (`HelpTabRegistrar::register()` は、必ずこのタイミング)。

**配線手順の正本** は [examples/inquiry-destination/README.md](../examples/inquiry-destination/README.md) です。参照実装: [s2j-inquiry-destination](https://github.com/stein2nd/s2j-inquiry-destination) の `HelpTabs.php` / `SettingsPage::register()`。

```php
// 設定画面クラス (抜粋)
public static function register(): void
{
    add_action('admin_menu', array(self::class, 'addMenu'));
    // …
    My_Plugin_Help_Tabs::registerForMenuSlug(self::MENU_SLUG);
}
```

`MY_PLUGIN_FILE` / `MY_PLUGIN_DIR` は **本ライブラリの API ではありません**。ホストがプラグインのメインファイル (または bootstrap) で定義する定数です (WordPress プラグインのボイラープレート慣習。実例: [s2j-inquiry-destination](https://github.com/stein2nd/s2j-inquiry-destination) の `S2J_INQUIRY_DESTINATION_PLUGIN_FILE` / `S2J_INQUIRY_DESTINATION_PLUGIN_DIR`)。

```php
// ホスト Help クラス (抜粋)
use S2J\WPHelpTab\ContentKind;
use S2J\WPHelpTab\HelpTabRegistrar;

final class My_Plugin_Help_Tabs
{
    public static function registerForMenuSlug(string $menuSlug): void
    {
        add_action(
            'load-settings_page_' . $menuSlug,
            static function (): void {
                HelpTabRegistrar::create()
                    ->idPrefix('my-plugin-')
                    ->prependPluginHeaderToFirstTab(MY_PLUGIN_FILE)
                    ->tab('about', __('About', 'my-plugin'), My_Plugin_Help::ABOUT_MARKDOWN, ContentKind::MarkdownString)
                    ->tab('license', __('License', 'my-plugin'), MY_PLUGIN_DIR . 'LICENSE.txt', ContentKind::PlainFile)
                    ->tab('ack', __('Acknowledgements', 'my-plugin'), MY_PLUGIN_DIR . 'build/ACKNOWLEDGEMENTS.md', ContentKind::MarkdownFile)
                    ->register();
            }
        );
    }
}
```

## ローカライズ・翻訳指針 (ホスト) `{@service_spec:s-h011}`

タブラベル (`tab()` の `$title`) と各タブ本文 (About 短文 / `LICENSE` / 生成 `ACKNOWLEDGEMENTS.md`) をどこまで翻訳するかの正本は [localization_spec.md](./localization_spec.md) です。要点のみ:

* **タブラベル**: ホスト text domain の `__()` で翻訳推奨 (About は英語のままでも可。License / Acknowledgements → 例: ライセンス / 謝辞)。
* **License / Acknowledgements 本文**: 英文・生成物のまま。謝辞の「読み方」は **About 本文に前置き** として載せ、生成ファイルは変更しない。

## WordPress 連携 `{@service_spec:s-wordpress}`

* 登録タイミング: 対象画面の `load-{hook_suffix}` ([specs.md](./specs.md) の例: `settings_page_my-plugin` → `load-settings_page_my-plugin`、本リポジトリの試し込みは `load-settings_page_s2j-inquiry-destination`)。
* 権限 (`capability`): ヘルプタブは当該の管理画面に到達できるユーザーに表示される (画面自体の権限は、ホストが `add_options_page` 等で決める)。
* サニタイズ: Markdown 由来 HTML は `wp_kses_post` (`WordPressKsesHtmlSanitizer`) を通す。`PlainFile` はタグを出力しない。

## エラー・欠落 `{@service_spec:s-h013}`

* ファイルが存在しない・読めない: タブ本文に短い `<p class="s2j-wp-help-tab-error">` メッセージ。文言は `MessageTranslator::translate()` 経由で `__( $msg, 's2j-wp-help-tab' )` とする (英語 msgid)。**text domain はホストと分離** し、翻訳ファイルはパッケージ直下の [`languages/`](../languages/) (`*.pot` / `*-{locale}.po` / `*-{locale}.mo`) に置く。PHP 警告は出さない。
* **ロード (ホスト)**: `plugins_loaded` 等で `TextDomain::loadFromDirectory( $pathToVendorPackage . '/languages' )` を呼ぶ (`load_textdomain` で当該 `.mo` を読み込む)。ホストの `load_plugin_textdomain( 'my-plugin', … )` だけでは本ライブラリの msgid は翻訳されない。
* デフォルト msgid: `Document file could not be read.` (`MarkdownFile`)、`Text file could not be read.` (`PlainFile`)。
* `get_current_screen()` が null: `register()` は no-op。
* WordPress 関数が未定義 (CLI / PHPUnit): `__()` 非存在時は msgid をそのまま返す。サニタイザーは `strip_tags` にフォールバックする。

## 依存関係 `{@service_spec:s-h014}`

* **実行時**: `php >= 8.3`、**WordPress >= 6.3** (S2J ホストプラグインと同じ下限。`get_current_screen` / `add_help_tab` 等の管理画面 API を利用)、`erusev/parsedown` (内部)。
* WordPress v6.2以前では未検証。実質的な cap はホストプラグインの `readme.txt` に従う。
* **開発時**: PHPUnit、PHPStan、PHPCS (PSR-12)。

## 試し込みプラグイン `{@service_spec:s-h015}`

初版の統合検証は [s2j-inquiry-destination](https://github.com/stein2nd/s2j-inquiry-destination) の設定画面。手順、Composer 設定の正本は [examples/inquiry-destination/README.md](../examples/inquiry-destination/README.md) ([specs.md](./specs.md) の「試し込みの正本」)。
