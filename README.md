# 買物サポートと燃費計算

「自分が使いたいものを作る」を出発点に作った、買い物と車の燃費を記録・見える化するWebアプリです。研修課題として制作し、その後、機能を追加して完成させました。

![ホーム画面](docs/images/home.png)

## 作った理由
- 商品の単位が違うと、どちらがお得か計算が面倒だった
- 給油のたびに燃費を何となく確認するだけで、記録が残っていなかった

## 主な機能
- **単価比較**:容量・単位が違う商品でも、自動で単価を計算して比較
- **買い物記録**:店名・日付・商品・価格を登録、履歴の検索、CSV出力
- **価格推移グラフ**:商品ごとの最安値・最高値・購入回数を表示
- **燃費記録**:給油量と走行距離から燃費を自動計算。車種別の管理、グラフ、CSV出力
- **天気表示**:OpenWeather APIで今日と週間の天気を表示し、洗車・外出のアドバイスを表示
- **認証**:新規登録(確認画面つき)、ログイン、パスワード再設定
- **管理者画面**:ユーザー一覧、権限(編集/閲覧)の設定

| 価格推移 | 燃費履歴 |
|---|---|
| ![価格推移](docs/images/price-history.png) | ![燃費履歴](docs/images/fuel-history.png) |

## 使用技術
PHP 8.2 / Laravel 12 / MySQL 5.7 / Docker(nginx, php-fpm) / Bootstrap 5 / OpenWeather API / Tesseract OCR

## 設計
画面仕様書と画面遷移図を作成してから実装しました(`docs`フォルダ)。

## 工夫した点・苦労した点
- 視覚的に操作しやすいようアイコン表示など見易さを工夫しました
- 単位が違う場合でも計算できるようにしました
- 1年ぶりに環境を立ち上げ直したとき、マイグレーションの重複や、DBの接続先の違いを自力で調べて直しました

## 既知の課題・今後の改善
- **レシートOCR**:撮影・画像の前処理・解析の精度が不十分で、現在は試作段階。縮小・白黒化を加え、OCRを1回の実行に整理する予定
- 管理者画面などへ、ログイン必須・権限チェックを追加する
- 天気の通信にタイムアウトとキャッシュを入れて、ホーム画面の表示を速くする
- 「降水確率」の数値の出どころを見直す

## 動かし方
```bash
git clone git@github.com:yoneza03/shopping-fuel-app.git
cd shopping-fuel-app
cp .env.example .env          # OPENWEATHER_API_KEY に自分のキーを設定
docker compose up -d --build
docker compose exec php composer install
docker compose exec php php artisan key:generate
docker compose exec php php artisan migrate
```
ブラウザで http://localhost を開く(新規登録からユーザーを作成)。