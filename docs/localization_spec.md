# S2J WP Help Tab - ローカライズと翻訳指針

WordPress 管理画面のヘルプタブにおける **タブラベル** と **各タブ本文** をどこまで翻訳するかの指針です。Swift 側の同型は [S2J About Window `localization_spec`](https://github.com/stein2nd/s2j-about-window/blob/main/docs/localization_spec.md) を参照してください。

## 1. 目的とスコープ `{@localization_spec:s1}`

* **目的**: ホストプラグインが About / License / Acknowledgements を一貫した方針でローカライズできるようにする。
* **対象**: `tab()` の **タイトル**、ホストが渡す **About 本文**、ファイルで指す **License / Acknowledgements**。
* **本ライブラリ**: ファイル欠落などの **短いエラー文言** のみ `s2j-wp-help-tab` text domain ([service_spec.md](./service_spec.md) §エラー・欠落)。タブタイトルと本文は **ホストの責務**。

## 2. Composer ライブラリの翻訳リソース `{@localization_spec:s2}`

WordPress は **text domain 単位** で `.mo` を読み込みます。プラグイン本体の `Text Domain` (例: `s2j-inquiry-destination`) と、Composer ライブラリの domain (**`s2j-wp-help-tab`**) は **別** です。

| 層 | 誰が訳すか | ホストがすること |
| --- | --- | --- |
| ヘルプタブのタイトル、About 本文 | **ホストプラグイン** (`s2j-inquiry-destination` 等) | `load_plugin_textdomain( 'my-plugin', … )` と `languages/*.po` |
| ファイル欠落などのエラー短文言 | **本パッケージ** (`s2j-wp-help-tab`) | `TextDomain::loadFromDirectory( $pluginDir . 'vendor/s2j/wp-help-tab/languages' )` を `plugins_loaded` で呼ぶ ([service_spec.md](./service_spec.md)) |

`vendor/s2j/wp-help-tab/languages/` の `.mo` は **上記 `loadFromDirectory` しないと日本語化されません**。ホストの `load_plugin_textdomain` だけでは本ライブラリの msgid には当たりません。逆に、ホストの About 段落を `__()` した文字列は、**ホストの `.po` にだけ** 載せます (本パッケージの `.pot` には含めない)。

Packagist 配布物に `languages/*.mo` が同梱されていれば、パスは `vendor/s2j/wp-help-tab/languages` で足ります。パス リポジトリ試し込み時も同じです。

## 3. WordPress プラグインの流儀との関係 `{@localization_spec:s3}`

| 種別 | 典型 | 本ヘルプタブでの扱い |
| --- | --- | --- |
| 管理画面のラベル・通知 | `.pot` / `.po` (`load_plugin_textdomain`) | タブタイトル `__('About', 'my-plugin')` 等をホスト domain に載せる |
| `readme.txt` の説明 | 英語正本 + 言語パックで翻訳されることが多い | About 短文はこれと同系で、**翻訳可能な文字列** にしてよい |
| GPL 全文、OSS 謝辞表 | 多くは **英文・生成物のまま** | License / Acknowledgements タブは **ファイル実体をそのまま表示** |

画面内ヘルプの **Markdown 全文** まで GlotPress で回す例は少ないです。必要なら **About だけ** ホストが `__()` / `.po` で対応するのが現実的です。

## 4. レイヤー別の指針 `{@localization_spec:s4}`

### 4.1. タブラベル `{@localization_spec:s4-1}`

| タブ `id` | 翻訳 | 備考 |
| --- | --- | --- |
| `about` | **推奨** (任意) | msgid **「About」** のまま英語表示でも、不自然ではない。**「概要」** 等に訳すのは、プロダクト判断 |
| `license` | **推奨** | 日本語例: **「ライセンス」** |
| `ack` | **推奨** | 日本語例: **「謝辞」** (画面内の OSS Notice 見出しが英語でも、タブラベルはロケールに合わせてよい) |

`HelpTabRegistrar::tab( $id, $title, … )` の **`$title` のみ** がタブラベルです。`$id` は接頭辞付き内部 ID 用で、翻訳対象ではありません ([principles.md](./principles.md))。

### 4.2. タブ本文 `{@localization_spec:s4-2}`

| タブ | 英文のままが一般的か | 指針 |
| --- | --- | --- |
| **License** (`PlainFile`) | **ほぼ必ず英文** | リポジトリの `LICENSE` / `LICENSE.txt` を指す。**非公式翻訳に差し替えない**。 |
| **Acknowledgements** (`MarkdownFile`) | **英文・混在が自然** | `build/ACKNOWLEDGEMENTS.md` 等、**生成成果物をそのまま**。SPDX、Copyright は原文維持 ([specs.md](./specs.md) 生成パイプライン)。 |
| **About** (`MarkdownString` 等) | **どちらもあり** | ホスト定数、`__()` で **短文説明を翻訳** してよい。国際配布で英文正本なら、英文のまま。`prependPluginHeaderToFirstTab()` はプラグインヘッダーから名前・バージョンを付与 ([service_spec.md](./service_spec.md))。 |

## 4. About への日本語前置き (謝辞の説明の切り出し) `{@localization_spec:s4-3}`

日本語の管理者向けに「謝辞タブの表記は英語混在なのは、意図的」と伝える場合、**`ACKNOWLEDGEMENTS.md` の先頭に段落を足さない** でください (`npm run ack:generate` で失われるため)。

**推奨**: 説明だけ **About タブ** の Markdown に書く (`HelpTabs::ABOUT_MARKDOWN` 相当を `__()` 化し `.po` で日本語化する等)。

### 4.1. 何をどこに移すか (イメージ) `{@localization_spec:s4-1-2}`

```text
[ 置かない ]  build/ACKNOWLEDGEMENTS.md 先頭の手書き日本語
[ 置く ]      About 用 MarkdownString の末尾 (プラグイン説明のあと)
[ 触らない ]  LICENSE 全文
```

**表示イメージ (About タブ)** — `prependPluginHeaderToFirstTab` 適用後:

```markdown
**S2J Inquiry Destination** (バージョン行は、ヘッダーから付与される想定)

Snow Monkey Forms の管理者向けメールを、問い合わせ種別ごとの宛先に振り分けます。

---

**謝辞 (Acknowledgements) について**

「謝辞」タブの一覧はビルド時に自動生成した `ACKNOWLEDGEMENTS.md` です。サードパーティのライセンス、Copyright は **原文のまま** です。利用条件の全文は **「ライセンス」** タブを参照してください。
```

**謝辞タブ** は従来どおり生成ファイルのみ (英語見出し OSS Notice、Components 表など)。ユーザーは **ラベル「謝辞」** でタブを開き、中身は英語中心のまま、という分離になります。

### 5.2. 実装検討の入口 `{@localization_spec:s5-2}`

* **ホストのみ**: About 文字列の変更・翻訳で完結。**本ライブラリの API 変更は不要** です。
* **本ライブラリ**: 謝辞説明の定型をパッケージが提供するなどが必要になったときは、`docs_mod/` で草案を起こし、[specs.md](./specs.md) の昇格手順に従って `docs/` に移します。

## 6. 参照 `{@localization_spec:s6}`

| 文書 | 内容 |
| --- | --- |
| [service_spec.md](./service_spec.md) | `tab()`、`prependPluginHeaderToFirstTab`、text domain 分離 |
| [specs.md](./specs.md) | 生成パイプライン、試し込み正本 |
| [examples/inquiry-destination/README.md](../examples/inquiry-destination/README.md) | 配線 |
| [README](../README.md) | 翻訳指針 (要約) |