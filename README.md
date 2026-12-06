# 買物サポートと燃費計算

「自分が使いたいものを作る」を出発点に作った、買い物の価格と車の燃費を記録・見える化するWebアプリです。研修課題として制作し、発表後に機能を追加して完成させました。

![ホーム画面](docs/images/home.png)

## 作った理由
- **比較計算**:普段使っている比較アプリは、単位が違うと自分で揃える必要があり、面倒だった。単位が違っても自動で計算できれば便利だと考えた。
- **燃費計算**:給油のたびに確認はしていたが、記録するテンプレートがなく「いつもと同じくらいかな」で終わっていた。履歴を残してグラフにすれば、車の状態も振り返れると考えた。

## 主な機能
- **単価比較**:価格・容量・単位を入力すると、単価を自動計算してどちらがお得か表示
- **買い物記録**:店名・購入日・商品・価格を登録。手入力に加えて、電子レシート(画像/PDF)の添付に対応。履歴の検索、CSV出力
- **価格推移グラフ**:商品ごとの価格変動を折れ線グラフで表示。最安値・最高値・購入回数も確認できる
- **燃費記録**:走行距離と給油量から燃費を自動計算。車種ごとの履歴、燃費とガソリン単価のグラフ、車種別レポート、CSV出力
- **履歴検索**:買い物履歴・価格変動履歴・燃費履歴を、品名・価格・店舗・日付で検索
- **天気表示**:OpenWeather APIで今日と週間の天気を取得し、お出かけ・洗車のアドバイスを表示
- **認証**:新規登録(確認画面つき)、ログイン、パスワード再設定
- **管理者画面**:ユーザー一覧、ユーザー情報の編集・削除

| 価格推移 | 燃費履歴 |
|---|---|
| ![価格推移](docs/images/price-history.png) | ![燃費履歴](docs/images/fuel-history.png) |

| 買い物履歴 | ログイン |
|---|---|
| ![買い物履歴](docs/images/shopping-history.png) | ![ログイン](docs/images/login.png) |

## 使用技術
| 区分 | 内容 |
|---|---|
| 言語・FW | PHP 8.2 / Laravel 12 |
| DB | MySQL 5.7 |
| インフラ | Docker Compose(nginx / php-fpm / MySQL / phpMyAdmin) |
| フロント | Blade / Bootstrap 5 / JavaScript / Chart.js |
| 外部API・ライブラリ | OpenWeather API / Guzzle / Intervention Image / Tesseract OCR |

## 設計資料
実装の前に、次の設計資料を作成しました(`docs`フォルダ)。
- [提案書](docs/proposal.pdf)
- [画面遷移図](docs/screen-flow.pdf)
- [画面仕様書](docs/screen-spec.pdf)
- [ER図](docs/er-diagram.pdf)
- [テーブル定義書](docs/table-definition.pdf)

※ 設計時の資料と実装には、一部違いがあります(例:買い物データは、実装では`shopping_records`テーブルに商品をJSONで保存しています。画面仕様書のファイル名は、設計時の名前です)。

## 工夫した点
- **ホーム画面**:比較計算・天気・各機能へのアイコンメニューを1画面にまとめ、迷わず使えるようにした
- **天気に応じたアドバイス**:天気に合わせて、お出かけや洗車の提案文を切り替えるようにした
- **記録を続けやすくする**:電子レシートの添付、CSV出力、グラフ表示など、記録と振り返りの手間を減らす機能を揃えた
- **開発環境をDockerで構築**:環境差で動かなくなることを減らし、READMEの手順で再現できるようにした

## 苦労した点・学び
- **レシートのOCR**:Tesseractで文字を読み取る処理に、一番苦戦しました。余計な文字を拾ったり、同じ店のレシートでも1行で読み込まれず2行に分かれたりして、フォームにうまく反映されないことがありました。画像の前処理と解析の方法を試行錯誤しましたが、完成には至っていません。
- **環境の再構築**:1年ぶりに環境を立ち上げ直した際、マイグレーションの重複、DBの接続先の違い、タイムアウトなどの問題を、ログを読みながら一つずつ切り分けて直しました。

## 既知の課題・今後の改善
- **レシートOCR**(画像の縮小・白黒化、OCRの実行回数の整理、解析ロジックの見直し)
- 管理者画面などに、ログイン必須・権限チェックを追加する
- 天気APIの通信にタイムアウトとキャッシュを入れ、ホーム画面の表示を速くする
- 比較計算の「価格差」の表示を、同じ量あたりの単価差に改める
- 家族とのデータ共有(`family_sharing`テーブルは設計済み)と、通知機能

## 動かし方
Docker Desktopが必要です。OpenWeatherの無料APIキーを取得してください。

```bash
git clone https://github.com/yoneza03/shopping-fuel-app.git
cd shopping-fuel-app
cp .env.example .env            # OPENWEATHER_API_KEY に自分のキーを設定
docker compose up -d --build
docker compose exec php composer install
docker compose exec php php artisan key:generate
docker compose exec php php artisan migrate
```

ブラウザで http://localhost/register を開き、ユーザーを登録してログインしてください(ログイン後は http://localhost/home)。
MySQLはホストの3307番、phpMyAdminは4040番を使います。80番などが使用中の場合は、`docker-compose.yml`のポートを変更してください。