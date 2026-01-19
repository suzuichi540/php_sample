<?php

//======================
// ログ設定
//======================
ini_set('display_errors', 'on');
error_reporting(E_ALL);

if (!empty($_POST)) {

    // 定数設定
    define('error_empty', '入力必須です');
    define('error_email', 'メールアドレスの形式で入力してください');
    define('error_half', '半角英数字のみご利用いただけます');
    define('error_pass_match', 'パスワードとパスワード（再入力）が一致しません');
    define('error_char_length', '8文字以上で入力してください');

    // エラーメッセージ格納用のファイルを作成する
    $err_msg = array();

    // 変数にフォームの値を格納する
    $email = htmlspecialchars($_POST['email'], ENT_QUOTES);
    $password = htmlspecialchars($_POST['password'], ENT_QUOTES);
    $password_re = htmlspecialchars($_POST['password_retype'], ENT_QUOTES);

//======================
// バリデーション
//======================

//    未入力チェック
    if (empty($email) || empty($password) || empty($password_re)) {
        $err_msg['common'] = error_empty;
    }

    if (empty($err_msg)) {

        // *** メールアドレス ***
// アドレス形式チェック
        if (!preg_match('^[a-zA-Z0-9_+-]+(.[a-zA-Z0-9_+-]+)*@([a-zA-Z0-9][a-zA-Z0-9-]*[a-zA-Z0-9]*\.)+[a-zA-Z]{2,}$^', $email)) {
            $err_msg['common'] = error_email;
        }


// *** パスワード ***
        // 半角英数字チェック
        if (!preg_match('/^[a-zA-Z0-9]+$/', $password)) {
            $err_msg['common'] = error_half;
        }

        // 文字数チェック
        if (mb_strlen($password) < 8) {
            $err_msg['common'] = error_char_length;
        }

// *** パスワード再入力 ***
        // 再入力結果が一致しているか
        if ($password != $password_re) {
            $err_msg['common'] = error_pass_match;
        }
    }


    if (empty($err_msg)) {
        // DB接続準備
        $dsn = 'mysql:dbname=sample;host=localhost;charset=utf8';
        $user = 'testuser';
        $password = 'testuser';
        $options = array(
                // SQLエラー時は例外を投げる
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                // fetch や fetchAll の戻り値を連想配列にする
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                // クエリ結果を一度すべてメモリに読み込む（fetchが完了しなくても次のクエリを実行できる）
                PDO::MYSQL_ATTR_USE_BUFFERED_QUERY => true,
        );

        // DBに接続（dbh=データベースへの接続や操作を管理するための窓口やハンドルの略）
        $dbh = new PDO($dsn, $user, $password, $options);

        // クエリ作成
        $stmt = $dbh->prepare('INSERT INTO users (email, password) VALUES (:email, :password)');

        // クエリ実行
        $stmt->execute(array(':email' => $email, ':password' => password_hash($password, PASSWORD_DEFAULT)));

        // マイページへ遷移
        header('Location:mypage.php');
    }


} else {

}


//======================
// DB設定
//======================

?>

<!doctype html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <!--  スタイルシートの読み込み  -->
    <link rel="stylesheet" href="reset.css">
    <link rel="stylesheet" href="style.css">

    <!--  Googleフォント  -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Amatic+SC:wght@400;700&family=Josefin+Sans:ital,wght@0,100..700;1,100..700&family=Jost:ital,wght@0,100..900;1,100..900&family=Klee+One&family=Zen+Kaku+Gothic+New:wght@400;500;700&display=swap"
          rel="stylesheet">
    <title>signup & login</title>
</head>
<body>

<section class="login-form">
    <h1 class="login-form__title">
        signup & login
    </h1>
    <div class="login-form__wrap">
        <div class="login-form__error">
            <!--      ここにエラーメッセージを表示  -->
            <?php if (!empty($err_msg)) echo $err_msg['common']; ?>
        </div>
        <form action="" class="login-form__form" method="post">
            <input type="text" class="login-form__input" placeholder="メールアドレス" name="email" value="<?php if (!empty($email)) echo $email; ?>">
            <input type="password" class="login-form__input" placeholder="パスワード" name="password" value="<?php if (!empty($password)) echo $password; ?>">
            <input type="password" class="login-form__input" placeholder="パスワード(再入力)" name="password_retype" value="<?php if (!empty($password_re)) echo $password_re; ?>">
            <input type="submit" class="login-form__submit" value="新規会員登録">
        </form>

        <div class="login-form__separator">
            <span>------- or -------</span>
        </div>

        <div class="login-form__prompt-signup">
            <h2 class="login-form__prompt-signup-title">すでに登録済みの方</h2>
            <button class="login-form__submit">ログイン</button>
        </div>


    </div>
</section>


<script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4="
        crossorigin="anonymous"></script>
<script src="../js/app.js">
</script>
</body>
</html>
