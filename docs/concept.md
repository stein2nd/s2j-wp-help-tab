# S2J WP Help Tab - コンセプト

## 概要 `{@concept:s-h001}`

S2J WP Help Tab は、WordPress 管理画面のヘルプタブ ([specs.md](./specs.md) の UI 用語) に、Markdown やプレーンテキストのドキュメントを表示する Composer ライブラリ (`s2j/wp-help-tab`) です。Swift Package [S2J About Window](https://github.com/stein2nd/s2j-about-window) と同型に、**生成パイプラインと、表示を分離** します。

## 目的 `{@concept:s-h002}`

* CI やビルドで生成した Acknowledgements、ライセンス補足、短い About 文を、設定画面から離れた場所に、安全に表示する。
* ホストプラグインは「何を出すか」と「どの管理画面か」だけを宣言し、WordPress の `WP_Screen::add_help_tab()` や Markdown 変換の詳細を意識しない。

## 非目的 `{@concept:s-h003}`

* [Syft (S2J fork)](https://github.com/stein2nd/syft/tree/s2j/gpl-appendix-copyright-marker) → [Feluda](https://github.com/anistark/feluda) (任意) → [S2J OSS Notice](https://github.com/stein2nd/s2j-oss-notice) → [S2J Acknowledgements](https://github.com/stein2nd/s2j-acknowledgements) による **OSS 謝辞の生成** および `ACKNOWLEDGEMENTS.md` の出力 (ホストのビルド、CI の責務。正本は [specs.md](./specs.md))。
* フロントエンド (公開サイト) への謝辞リンクの自動挿入。
* ブロックエディター、REST API、カスタム管理メニュー全体の構築。

## 責務 `{@concept:s-h004}`

* 入力形式 (インライン Markdown、Markdown ファイル、プレーンファイル) の読み取りと HTML 化。
* 管理画面向け HTML のサニタイズ (`wp_kses_post` 相当)。
* 指定された `load-{hook_suffix}` タイミングで、現在画面にヘルプタブを登録する ([specs.md](./specs.md))。

## 非責務 `{@concept:s-h005}`

* プラグイン固有の設定 UI、オプション保存、権限モデルの設計。
* `readme.txt` (WordPress.org 向けメタ) の自動更新。
* 公開画面、サイトフッターへの表示。
