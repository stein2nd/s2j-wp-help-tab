# S2J WP Help Tab - 概要

## 概要 `{@overview:s-h001}`

**S2J WP Help Tab** (Composer: `s2j/wp-help-tab`、名前空間 `S2J\WPHelpTab\`) は、**WordPress 実行時にのみ** 動作する表示アダプタです ([specs.md](./specs.md) の名称)。[S2J About Window](https://github.com/stein2nd/s2j-about-window) が Swift/SwiftUI で About、License、Acknowledgements を見せるのに対し、本ライブラリは **設定画面などのヘルプタブ** で同種の情報を見せます。

## 目的 `{@overview:s-h002}`

| 層 | 例 | 置き場 |
| --- | --- | --- |
| 生成 | 下記「生成パイプライン」4段 | ホストプラグインの CI / ビルド |
| ホスト設定 | パス、短文 Markdown、タブタイトル (i18n) | ホストの Help 定数 (`HelpTabs` 等。[service_spec](./service_spec.md)、翻訳指針 [localization_spec](./localization_spec.md)) |
| 配線 | 設定画面の `register()` から `HelpTabs::registerForMenuSlug(MENU_SLUG)` 等 (内部で `load-{hook_suffix}` → `HelpTabRegistrar`) | 設定画面クラス + `My_Plugin_Help_Tabs` (または `HelpTabs`) |
| 表示 | MD → HTML、タブ登録 | **本ライブラリ** |

### 生成パイプライン `{@overview:s-h003}`

* 生成チェーン: [Syft (S2J fork)](https://github.com/stein2nd/syft/tree/s2j/gpl-appendix-copyright-marker) → [Feluda](https://github.com/anistark/feluda) (任意) → [S2J OSS Notice](https://github.com/stein2nd/s2j-oss-notice) → [S2J Acknowledgements](https://github.com/stein2nd/s2j-acknowledgements)。

**最終成果物** は `ACKNOWLEDGEMENTS.md` です。正本は [specs.md の生成パイプライン](./specs.md) です。

実行環境は **PHP v8.3以上**、**WordPress v6.3以上** とします ([service_spec.md](./service_spec.md) の依存関係)。

## 非目的 `{@overview:s-h004}`

* WordPress 非依存の汎用 Markdown ビューア (管理画面ヘルプ以外への利用は、想定外)。
* ライセンス compliance の法的判断や SPDX の検証。

## 責務 `{@overview:s-h005}`

* 複数ヘルプタブの登録、タブ `id` の接頭辞による衝突回避の支援。
* Markdown パーサー (内部依存) の隠蔽。
* 変換・整形層を WordPress API から切り離し、ユニットテスト可能にする。

## 非責務 `{@overview:s-h006}`

* ホストが選ぶ **どの Markdown を、どの画面に紐づけるか** のポリシー。
* プラグインバージョン、アイコンなど About ヘッダー UI の再現 (任意の前置テキスト支援にとどめる)。
