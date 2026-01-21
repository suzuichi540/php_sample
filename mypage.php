<?php

// ログの取得設定
ini_set('display_errors', 'on');
error_reporting(E_ALL);

// セッション開始
session_start();




?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>マイページ</title>
    <style>
        body {
            margin: 0;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, sans-serif;
            background: #f5f5f5;
            color: #333;
        }
        header {
            background: #2c7be5;
            color: #fff;
            padding: 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        main {
            max-width: 800px;
            margin: 24px auto;
            padding: 0 16px;
        }
        .card {
            background: #fff;
            border-radius: 8px;
            padding: 16px;
            margin-bottom: 16px;
        }
        .profile {
            display: flex;
            align-items: center;
            gap: 16px;
        }
        .avatar {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            background: #ccc;
        }
        .menu ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .menu li {
            padding: 12px 0;
            border-bottom: 1px solid #eee;
        }
        .menu li:last-child {
            border-bottom: none;
        }
        footer {
            text-align: center;
            font-size: 12px;
            color: #888;
            padding: 16px 0;
        }
        a {
            color: #2c7be5;
            text-decoration: none;
        }
    </style>
</head>
<body>

<header>
    <div>サービス名</div>
    <a href="#" style="color:#fff;">ログアウト</a>
</header>


<!-- ログイン済み  -->
<?php if(empty($_SESSION['login'])) { ?>

        申し訳ありません。ログインしてないと見れません。

<?php } else { ?>

    <main>
        <section class="card profile">
            <div class="avatar"></div>
            <div>
                <div><strong>山田 太郎</strong></div>
                <div>taro.yamada@example.com</div>
            </div>
        </section>

        <section class="card menu">
            <ul>
                <li><a href="#">プロフィール編集</a></li>
                <li><a href="#">パスワード変更</a></li>
                <li><a href="#">利用履歴</a></li>
                <li><a href="#">設定</a></li>
            </ul>
        </section>
    </main>

<?php } ?>

<!-- 未ログイン -->




<footer>
    © 2026 Service Name
</footer>

</body>
</html>


