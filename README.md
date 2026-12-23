# S2J WP Help Tab

**S2J WP Help Tab** (`s2j/wp-help-tab`) は、WordPress 管理画面のヘルプタブに Markdown やプレーンテキストのドキュメントを表示する Composer ライブラリです (UI 用語の正本は [`docs/specs.md`](./docs/specs.md))。Swift の [S2J About Window](https://github.com/stein2nd/s2j-about-window) と同型に、Acknowledgements の **生成** と **表示** を分離することを想定しています。

## 要件

* PHP v8.3+
* WordPress v6.3+ (管理画面・実行時)

## インストール

```bash
composer require s2j/wp-help-tab
```

Packagist: [packagist.org/packages/s2j/wp-help-tab](https://packagist.org/packages/s2j/wp-help-tab) (`composer require s2j/wp-help-tab:^0.0.1`)。ローカル試し込みは [examples/inquiry-destination/README.md](./examples/inquiry-destination/README.md) のパス リポジトリも可。手順は [docs/build_and_release.md](./docs/build_and_release.md)。

## 使い方 (推奨配線)

1. ホストの Help クラス (`My_Plugin_Help_Tabs` 等) にパス・短文 Markdown 定数をまとめる ([`docs/service_spec.md`](./docs/service_spec.md) の推奨配線)。
2. ホスト `HelpTabs` クラスで `registerForMenuSlug($menuSlug)` を実装し、`load-{hook_suffix}` (例: `load-settings_page_{$menuSlug}`) コールバック内で `HelpTabRegistrar` を呼ぶ。
3. 設定画面の `register()` から `HelpTabs::registerForMenuSlug(self::MENU_SLUG)` を呼ぶ。

下記の `MY_PLUGIN_FILE` / `MY_PLUGIN_DIR` は **ホストが定義する** プラグイン main ファイル・ディレクトリの定数です (本パッケージは提供しません)。

```php
// 設定画面 register() から
My_Plugin_Help_Tabs::registerForMenuSlug(self::MENU_SLUG);

// HelpTabs::registerForMenuSlug() 内の load-{hook_suffix} コールバック
HelpTabRegistrar::create()
    ->idPrefix('my-plugin-')
    ->prependPluginHeaderToFirstTab(MY_PLUGIN_FILE)
    ->tab('about', __('About', 'my-plugin'), '**My Plugin** description.', ContentKind::MarkdownString)
    ->tab('license', __('License', 'my-plugin'), MY_PLUGIN_DIR . 'LICENSE.txt', ContentKind::PlainFile)
    ->tab('ack', __('Acknowledgements', 'my-plugin'), MY_PLUGIN_DIR . 'build/ACKNOWLEDGEMENTS.md', ContentKind::MarkdownFile)
    ->register();
```

詳細: [`docs/service_spec.md`](./docs/service_spec.md) / 統合例: [examples/inquiry-destination/README.md](./examples/inquiry-destination/README.md)

## 開発

```bash
composer install
npm run quality   # validate / verify-dist / test / phpstan / phpcs
npm run lint:docs
```

CI / ローカル検証の正本: [`docs/cicd.md`](./docs/cicd.md)。

## ライセンス

GPL-3.0-or-later
