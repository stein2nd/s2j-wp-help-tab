# S2J WP Help Tab - リリース品質ゲート (初版スタブ)

## 概要 `{@release:s-h001}`

本ドキュメントは、**リリース前の品質チェックリスト** です。Packagist 登録・タグ手順の正本は [build_and_release.md](./build_and_release.md) です。

## 目的 `{@release:s-h002}`

リリース担当者が、最低限実行すべき検証をチェックリスト形式で参照できるようにします。

## 非目的 `{@release:s-h003}`

* CI ワークフローの YAML 本文 (実行手順の正本は [`cicd.md`](./cicd.md))。
* バージョン番号の付け方や SemVer ポリシー全文 (当面は `package.json` / `composer.json` / タグの整合)。

## リリース前チェックリスト (初版) `{@release:s-h004}`

* [ ] `composer test` が成功する。
* [ ] `composer lint:php` が成功する。
* [ ] `composer verify-dist` が成功する (`composer archive` の除外設定を検証)。
* [ ] `npm run lint:docs` が成功する。
* [ ] [`CHANGELOG.md`](../CHANGELOG.md) に当該バージョンの変更が記載されている。
* [ ] ホスト試し込みを行う場合: 代表プラグイン ([examples/inquiry-destination](../examples/inquiry-destination/README.md)) でヘルプタブを手動確認する。

## リリース後 (任意) `{@release:s-h005}`

* タグ `v*.*.*` を push すると [`.github/workflows/release.yml`](../.github/workflows/release.yml) が `scripts/verify/all.sh` を実行する。
* Packagist: リポジトリ登録後、GitHub 連携または `PACKAGIST_USERNAME` / `PACKAGIST_TOKEN` シークレットで API 更新 (ジョブ `packagist-update`)。
* [`test-results.md`](./test-results.md) に直近のテスト実行サマリを残す (自動化は未整備)。

## 非責務 `{@release:s-h006}`

テスト戦略の定義は [`testing_spec.md`](./testing_spec.md) とします。
