# S2J WP Help Tab - 設計原則

## 概要 `{@principles:s-h001}`

本ライブラリは S2J 製 Composer ライブラリと同じく、**単機能・表示専用** を守ります。

## 目的 `{@principles:s-h002}`

* **生成と表示の分離**: [Syft (S2J fork)](https://github.com/stein2nd/syft/tree/s2j/gpl-appendix-copyright-marker) → [Feluda](https://github.com/anistark/feluda) (任意) → [S2J OSS Notice](https://github.com/stein2nd/s2j-oss-notice) → [S2J Acknowledgements](https://github.com/stein2nd/s2j-acknowledgements) はホスト CI が実行し、最終成果物 `ACKNOWLEDGEMENTS.md` の表示だけを本ライブラリが担う ([specs.md](./specs.md))。
* **WordPress 慣習の尊重**: ヘルプタブは `load-{hook_suffix}` で登録する ([specs.md](./specs.md))。
* **UI と本文の翻訳分離**: タブラベルはホストが `__()` でローカライズする。License / 生成 Acknowledgements は英文・原文維持、About だけ翻訳や日本語前置きを載せうる ([localization_spec.md](./localization_spec.md))。
* **安全なデフォルト**: Markdown 変換は Parsedown の **`setSafeMode(true)`** でインライン HTML を抑えたうえで、ビルド成果物由来の HTML も **`wp_kses_post`** (`WordPressKsesHtmlSanitizer`) を通す。

## 非目的 `{@principles:s-h003}`

* 全プラグイン共通の「About ウィジェット」標準の制定。
* Markdown 方言の完全互換 (CommonMark 厳密準拠はパーサー依存)。

## 責務 `{@principles:s-h004}`

1. ホスト API は **数行で完結** することを優先する (`HelpTabRegistrar` ビルダ)。
2. タブ `id` は **`idPrefix` + 短いスラッグ** (例: `s2j-inquiry-destination-about`)。`idPrefix` を省略しない (空は非推奨。仕様は [service_spec.md](./service_spec.md))。
3. ファイル欠落時は管理者向けに **短いエラーメッセージ** をタブ内に表示し、fatal にしない。
4. テストでは `HtmlSanitizerInterface` を差し替え、WP スタブなしで変換を検証する。

## 非責務 `{@principles:s-h005}`

* WPCS 準拠のホストプラグインコードの監査。
* Parsedown 以外のパーサー選択をホストに露出すること (将来 major で拡張可能)。
