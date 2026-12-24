---
paths:
  - "resources/common/scss/**/*.scss"
---

# SCSS ルール

## ビルド

- 修正は SCSS 側で行い、`pnpm sass:build` で `resources/common/css/` にコンパイルする（CSS を直接編集しない）
- エントリポイントは `common.scss` / `editor-style.scss` / `pages/*.scss`。ページ別ファイルを追加したら `package.json` の `sass:build` と `sass:watch` の両方に追記する
- ページ別 CSS のファイル名は body class と同じにする（例: `pages/home.scss` → `home.css`。body に `home` クラスがあると自動で読み込まれる）

## モジュール構成

- Dart Sass のモジュールシステム（`@use` / `@forward`）を使う。`@import` は使わない
- 変数・mixin・関数は `scss_var/` に置き、各ファイルで `@use "../scss_var" as var;` として `var.` 付きで参照する
- 新しいパーシャルは `_xxx.scss` で作り、該当ディレクトリの `_index.scss` に `@use` を追加する

| ディレクトリ | 内容 |
|-------------|------|
| `scss_var/` | Sass 変数（ブレイクポイント）・mixin・関数。CSS を出力しない |
| `setting/` | リセット CSS、CSS カスタムプロパティ（`:root`） |
| `components/` | ヘッダー・フッター・投稿本文などの共通パーツ |
| `pages/` | ページ別のエントリポイント |
| `admin/` | エディター（管理画面）用 |

## 共通パーツ

- 複数ページで使うパーツ(タイトル・ボタン・カードなど)の CSS は `components/_parts.scss` に集約する。`pages/*.scss` に同じパーツを書かない
- 1ページでしか使わないものだけを `pages/*.scss` に書く。あとから別のページでも使うことになったら `_parts.scss` へ移す

## インナー(`.inner`)

- 各セクションのインナーには `.inner`(`_parts.scss` で定義済み)を使う。幅・左右の余白を持つラッパーを別に作らない
- `.inner` を使わないのは、枠外にはみ出す・画面幅いっぱいに広げるなど、特殊な実装があるときだけ
- ブロック要素を中央に置くときは `margin-inline: auto` を使う。左右の `margin` に `%` や `vw` を入れて無理やり中央に寄せる実装は禁止

## 背景画像

- `background-image` に画像ファイルを使ってよいのは、模様のように繰り返して敷く画像(`background-repeat` で並べるもの)だけ。それ以外は禁止(背景の画像は `loading="lazy"` で遅延読み込みできないため)
- デザインで背景に見える写真やイラストも、HTML に `<img>` を重ねて置く。枠に合わせて切り抜くなら `object-fit: cover`(位置は必要なら `object-position`)で合わせる
- グラデーションなど、画像ファイルを使わない背景は CSS のままでよい

## 高さ指定

- `height` / `max-height` で高さを固定するのは原則禁止(文字の変更やレスポンシブでの折り返しで、はみ出し・重なりが起きるため)。高さは中身と余白で決める
- デザインデータ(Figma など)の高さの数値をそのまま写さない。次の方法に置き換える
  - ボタン・見出し・カード・セクションなどの高さ → `padding`(上下)と `line-height`
  - 横並びの高さをそろえる → Grid / Flexbox の `stretch`(初期値)。カードの中の行もそろえるなら `subgrid`
  - 画像・動画・地図の枠 → `aspect-ratio`(画像は `object-fit: cover` と組み合わせる)
  - メインビジュアルなど、最低限の高さがほしい → `min-height`(中身が増えれば伸びる)
- `height` を使ってよいのは、文字が入らず高さが変わらないものと、高さの指定がないと成り立たないものだけ
  - アイコン・線・丸などの図形、ハンバーガーメニューの線
  - `<img>` の `height: auto`、親の枠いっぱいに広げる `height: 100%`
  - 画面全体を覆うメニューやモーダル(`100dvh` など。中身があふれたときのために `overflow-y: auto` を付ける)
- 上の例以外でどうしても必要なときは、理由をコメントで残す

## 書き方

- インデントはスペース2つ。ネストは3階層程度までにする
- サイズの px 指定は `var.rm(16)` で rem に変換する
- 色・フォント・幅などのデザイントークンは `setting/_var.scss` の CSS カスタムプロパティ（`--main-color` など）を使い、値を直書きしない
- CSS カスタムプロパティに Sass の値を入れるときは `#{}` で補間する（例: `--main-font-size: #{var.rm(16)};`）
- 区切りコメントは既存の形式にそろえる

```scss
/*　header
----------------------------------------------- */
```

## レスポンシブ

- ブレイクポイントは mixin を使い、`@media` を直書きしない
  - `@include var.sp {}` … 750px 以下
  - `@include var.tab {}` … 768px 以下（SP も含む）
  - `@include var.pc {}` … 750px より大きい
- PC のスタイルを先に書き、ファイル末尾の `@include var.sp {}` にまとめて SP の差分を書く
- ホバーは `@include var.hover {}` を使う（タッチ端末でホバーが残らないようにする）

## クラス名

- BEM 風（`.block__element`、状態は `.is-open` など）。`js-` で始まるクラスにはスタイルを当てない
- アニメーションはできるだけ CSS 側で実装する（`@starting-style`、`transition-behavior: allow-discrete`、`grid-template-rows` など）。JS はクラスを付け外しするだけにする
