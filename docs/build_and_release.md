# S2J WP Help Tab - ビルドおよびリリース

Composer パッケージとしての **配布とバージョン** の正本です。

## 設計意図 `{@build_and_release:s-h001}`

ホストプラグインが Packagist の名前だけで `composer require s2j/wp-help-tab` できる状態を維持します ([service_spec.md](./service_spec.md))。

## 配布 `{@build_and_release:s-h002}`

| 項目 | 値 |
| --- | --- |
| Packagist 名 | `s2j/wp-help-tab` |
| GitHub | `stein2nd/s2j-wp-help-tab` |
| タグ | SemVer (`vMAJOR.MINOR.PATCH`) |

## CHANGELOG `{@build_and_release:s-changelog}`

* 呼び出し側に見える変更を [CHANGELOG.md](../CHANGELOG.md) の **unreleased** に書く。
* リリース時にバージョン節へ移し、日付を付ける。

## export-ignore `{@build_and_release:s-export-ignore}`

* `.gitattributes` の `export-ignore` と `composer.json` の `archive.exclude` を整合する。
* ローカル: `composer verify-dist` ([`scripts/verify-composer-dist.sh`](../scripts/verify-composer-dist.sh))。

## Packagist 初回登録 (1回、手動) `{@build_and_release:s-packagist}`

**CI では代替できません。** 以下は Packagist サイト上の作業です。

1. [packagist.org](https://packagist.org/) にログインする (GitHub 連携推奨)。
2. **Profile → Show API Token** で API トークンを控える (任意 CI 用)。
3. **Submit** から Repository URL を登録する。  
   `https://github.com/stein2nd/s2j-wp-help-tab`
4. パッケージ名が **`s2j/wp-help-tab`** と一致することを確認する (`composer.json` の `name` と同じ)。
5. パッケージページで **This package is auto-updated.** と表示されることを確認する。  
   表示されると、GitHub への **push / タグ push** で Packagist が自動同期する (推奨の主経路)。
6. (任意・二重化) GitHub リポジトリ **Settings → Secrets and variables → Actions** に次を設定する ([`release.yml`](../.github/workflows/release.yml) の `packagist-update` ジョブ):

   | Secret | 内容 |
   | --- | --- |
   | `PACKAGIST_USERNAME` | Packagist のユーザー名 |
   | `PACKAGIST_TOKEN` | 手順2の API トークン |

   未設定でも、手順5の **auto-updated** が有効ならタグ push だけで取り込まれる。

```bash
# 例 (トークンは packagist.org の Profile から)
gh secret set PACKAGIST_USERNAME --repo stein2nd/s2j-wp-help-tab
gh secret set PACKAGIST_TOKEN --repo stein2nd/s2j-wp-help-tab
```

## リリース手順 `{@build_and_release:s-h006}`

1. `main` が緑 (`php-quality` / `docs-lint`) であることを確認する。
2. ローカルで `npm run quality` と `npm run lint:docs` を実行する。
3. [CHANGELOG.md](../CHANGELOG.md) の **unreleased** を次のバージョン節 (例: `0.1.0`) に移す。
4. コミットを push する。
5. SemVer タグを付けて push する。

   ```bash
   git tag -a v0.1.0 -m "v0.1.0"
   git push origin v0.1.0
   ```

6. GitHub Actions [**Release**](../.github/workflows/release.yml) がタグで走り、`scripts/verify/all.sh` を通す。
7. [Packagist `s2j/wp-help-tab`](https://packagist.org/packages/s2j/wp-help-tab) でタグが取り込まれたことを確認する。
8. ホストプラグインで `composer require s2j/wp-help-tab:^0.1` 等を更新する (別 PR)。

## 関連 `{@build_and_release:s-h007}`

* CI: [cicd.md](./cicd.md)
* 品質ゲート: [release.md](./release.md)