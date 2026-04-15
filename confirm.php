<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>入力内容確認</title>
</head>
<body>
    <h1>入力内容の確認</h1>

    <?php
    //Postから情報を取得して表示する
    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        //POSTデータを取得
        $name    = $_POST["name"];
        $age     = $_POST["age"];
        $phone   = $_POST["phone"];
        $email   = $_POST["email"];
        $address = $_POST["address"];
        $ques    = $_POST["ques"];
        $gender  = $_POST["gender"];

        //空欄チェック
        if (
            empty($name) || 
            empty($age) || 
            empty($phone) || 
            empty($email) || 
            empty($address) || 
            empty($ques) || 
            empty($gender)
        ) {
            echo "<p>未入力の項目があります。すべて入力してください。</p>";
            echo '<a href="form.php">戻る</a>';
            exit;
        }

        //①名前:ひらがな、カタカナ、漢字、英字のみ使用可。
        if (preg_match("/^[\p{Hiragana}\p{Katakana}\p{Han}a-zA-Z]+$/u", $name)) {
            echo "<p>名前:{$name}</p>";
        } else {
            echo "<p>名前はひらがな、カタカナ、漢字、英字のみ使用できます。</p>";
        }

        //②年齢:0から150の間で入力
        if (preg_match("/^(?:0|[1-9]|[1-9][0-9]|1[0-4][0-9]|150)$/", $age)) {
            echo "<p>年齢:{$age}</p>";
        } else {
            echo "<p>年齢は0から150の間で入力してください。</p>";
        }

        //③電話番号:半角数字とハイフンのみ使用可。
        if (preg_match("/^[0-9-]+$/", $phone)) {
            echo "<p>電話番号:{$phone}</p>";
        } else {
            echo "<p>電話番号は半角数字とハイフンのみ使用できます。</p>";
        }

        //④メールアドレス:形式チェック
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo "<p>メールアドレスの形式が正しくありません。</p>";
        } else {
            echo "<p>メールアドレス:{$email}</p>";
        }

        //⑤住所:ひらがな、カタカナ、漢字、英字のみ使用可。
        if (preg_match("/^[\p{Hiragana}\p{Katakana}\p{Han}a-zA-Z]+$/u", $address)) {
            echo "<p>住所:{$address}</p>";
        } else {
            echo "<p>住所はひらがな、カタカナ、漢字、英字のみ使用できます。</p>";
        }

        //⑥質問:POSTの内容を表示
            echo "<p>質問:{$ques}</p>";

        //⑦性別:POSTの内容を表示
        if ($gender === "man") {
            $gender_jp = "男性";
        } elseif ($gender === "woman") {
            $gender_jp = "女性";
        }

        echo "<p>性別:{$gender_jp}</p>";
    }
    ?>
</body>
</html>