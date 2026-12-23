# s2j-inquiry-destination への試し込み

[S2J Inquiry Destination](https://github.com/stein2nd/s2j-inquiry-destination) の設定画面 (`settings_page_s2j-inquiry-destination`) に、About / License / Acknowledgements のヘルプタブを追加する統合です。

## Composer

リポジトリをローカルに clone した上で、`composer.json` に パス、リポジトリを追加します。

```json
"repositories": [
	{
		"type": "path",
		"url": "../s2j-wp-help-tab",
		"options": { "symlink": true }
	}
],
"require": {
	"s2j/wp-help-tab": "@dev"
}
```

## 翻訳 (本ライブラリの text domain)

`s2j-wp-help-tab` 用の `.mo` は `vendor/s2j/wp-help-tab/languages/` に同梱されます。プラグイン bootstrap で次を呼びます (`plugins_loaded` 推奨)。

```php
use S2J\WPHelpTab\TextDomain;

TextDomain::loadFromDirectory(S2J_INQUIRY_DESTINATION_PLUGIN_DIR . 'vendor/s2j/wp-help-tab/languages');
```

パスは実際の vendor 配置に合わせてください。ホストの `load_plugin_textdomain( 's2j-inquiry-destination', … )` とは **別ドメイン** です。

## 配線 (`docs/service_spec` の推奨パターン B)

* `includes/Admin/SettingsPage.php`: `register()` 内で `HelpTabs::registerForMenuSlug(self::MENU_SLUG)`
* `includes/Admin/HelpTabs.php`: About / License / Acknowledgements のパス、Markdown 定数、`registerForMenuSlug()` が `load-{hook_suffix}` を登録し、コールバックで `HelpTabRegistrar` を呼ぶ
* `docs/acknowledgements.md`: ビルド連携前のプレースホルダ (将来 CI で `ACKNOWLEDGEMENTS.md` に差し替え)

ローカルで `composer update s2j/wp-help-tab` のあと、**設定 → S2J Inquiry Destination** を開き、右上の **ヘルプ** からタブを確認します。

## IDE (未定義型の警告)

`s2j-wp-help-tab` だけをワークスペースにしていると、`s2j-inquiry-destination` 側の PHP クラスが索引されず `SaasOptions` などが「未定義型」になることがあります。統合作業時はリポジトリ直下の [`s2j-with-inquiry-destination.code-workspace`](../s2j-with-inquiry-destination.code-workspace) を開くか、`s2j-inquiry-destination` をルートとして開いてください。