# S2J WP Help Tab - アーキテクチャー

## 概要 `{@architecture:s-h001}`

FOP と Clean Coding を基本とし、Clean Architecture の厳密な層分割は採用しません。代わりに **「WordPress 依存は境界に閉じる」** 方針で、Markdown 変換とサニタイズは PHPUnit のみで検証できるようにします。

## 目的 `{@architecture:s-h002}`

* `HelpTabRegistrar` をホストが触る **唯一の窓口 (ファサード)** に近付ける。
* `add_help_tab` や `get_current_screen` は、アダプタに集約する。

## 非目的 `{@architecture:s-h003}`

* マルチテナント、キャッシュ層、非同期ロード。

## 責務 `{@architecture:s-h004}`

### コンポーネント `{@architecture:s-h005}`

| コンポーネント | 役割 |
| --- | --- |
| `ContentKind` | 入力種別 (`MarkdownString` / `MarkdownFile` / `PlainFile` の enum case) |
| `HelpTabDefinition` | タブ1件の値 (`id`、`title`、本文またはパス、`ContentKind`) |
| `HelpTabContentBuilder` | 定義から HTML 文字列を組み立てる (WP 非依存) |
| `MarkdownConverterInterface` / `ParsedownMarkdownConverter` | Markdown → HTML |
| `HtmlSanitizerInterface` / `WordPressKsesHtmlSanitizer` | 管理画面向けサニタイズ |
| `HelpTabRegistrar` | タブ定義の収集と `add_help_tab` 呼び出し |

### ホストとの対応 (Swift 参考) `{@architecture:s-swift}`

[S2J About Window](https://github.com/stein2nd/s2j-about-window) と同型の責務分けです。Swift 側の具体クラス名はホストアプリごとに異なります (例: [S2J Cozy Brew](https://github.com/stein2nd/s2j-cozy-brew) の `CozyBrewAbout`)。本書の WordPress 列は **本ライブラリ** の型・配線を正とします。

| Swift (About Window 側の慣例) | WordPress (本ライブラリ) |
| --- | --- |
| ホスト About 用 Markdown 定数 | `ContentKind::MarkdownString` |
| `LICENSE.txt` | `ContentKind::PlainFile` |
| `ACKNOWLEDGEMENTS.md` | `ContentKind::MarkdownFile` |
| `AboutView(...)` | 設定画面 `register()` → ホスト `HelpTabs::registerForMenuSlug()` → `HelpTabRegistrar::register()` on `load-{hook_suffix}` |
| `primaryLinkURL` | About タブの Markdown 内リンク (ヘルプ API にヘッダーなし) |

### データフロー `{@architecture:s-h007}`

```mermaid
flowchart LR
  Host[設定画面 register + Help クラス] --> Reg[HelpTabRegistrar]
  Reg --> Builder[HelpTabContentBuilder]
  Builder --> MD[Parsedown]
  Builder --> San[wp_kses_post]
  Reg --> WP[WP_Screen.add_help_tab]
```

## 非責務 `{@architecture:s-h008}`

* ドメインイベント、永続化、ユーザーメタ。
