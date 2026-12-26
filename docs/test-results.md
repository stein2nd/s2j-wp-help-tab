# S2J WP Help Tab - テスト結果

## 概要 `{@test-results:s-h001}`

本ドキュメントは、S2J WP Help Tab の初期設計における、ユニットテスト等の実行結果の記録を定義します。

## 目的 `{@test-results:s-h002}`

本ドキュメントは、ユニットテスト等の実行結果を自動生成して記録するための枠です。

## 非目的 `{@test-results:s-h003}`

本ドキュメントは、テスト戦略や品質ゲートを定義しません。手書きの仕様本文を持ちません。

## 責務 `{@test-results:s-h004}`

テストランナーが出力する結果を、都度、このファイルに反映します。

## 直近の実行記録 `{@test-results:s-h005}`

対象スイート: `HelpTabContentBuilderTest` (5)、`MessageTranslatorTest` (1)、`PluginHeaderMarkdownTest` (2)、`HelpTabRegistrarTest` (2)。

| 日付 | コマンド | 結果 | 備考 |
| --- | --- | --- | --- |
| 2026-12-23 | `composer test` | OK: **7** tests、**15** assertions | PHPUnit v13.5.4、PHP v8.6.1 (ローカル) |
| 2026-12-23 | `composer test` | OK: **8** tests、**17** assertions | `PlainFile` 欠落テスト追加後 (ローカル) |
| 2026-12-25 | Ack 横断 (手動・ホスト) | 参照のみ | [S2J Inquiry Destination](https://github.com/stein2nd/s2j-inquiry-destination) Local Sites + Ack `wordpress` + fork Syft → Notice 表 `s2j/wp-help-tab` Copyright 非空。本リポの PHPUnit 対象外 |
| 2026-12-26 | Inquiry-Destination-help-ui (手動) | Pass | 同一テストベッド **設定 → S2J Inquiry Destination → ヘルプ**。タブラベル: **About** (英文)、**ライセンス** / **謝辞** (和訳)。About 本文: 和訳 + 謝辞案内 ([localization_spec.md](./localization_spec.md))。License: GPL 英文 `PlainFile`。Acknowledgements: 生成 `ACKNOWLEDGEMENTS.md` そのまま (OSS Notice 英文冒頭 + Components 表)。`TextDomain::loadFromDirectory` + ホスト `s2j-inquiry-destination-ja.mo` |
| 2026-12-26 | Packagist require (手動・ホスト) | Pass | テストベッド `composer.json` で `s2j/wp-help-tab:^0.0.2` (パス リポジトリではない)。上記 help-ui と同セッションで About / ライセンス / 謝辞を再確認 |
| 2026-12-26 | `composer test` | OK: **10** tests、**23** assertions | `HelpTabRegistrarTest` 境界2件追加 |

## 非責務 `{@test-results:s-h006}`

何をテストするかは [`testing_spec.md`](./testing_spec.md)、CI での実行は [`cicd.md`](./cicd.md) を正本とします。
