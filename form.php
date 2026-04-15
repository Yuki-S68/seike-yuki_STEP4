<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>フォーム入力</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="page-wrapper">
        <h1>フォーム入力</h1>
        <form action="confirm.php" method="post">
                <div class="form-item">
                    <label for="name">名前：</label><br>
                    <input type="text" id="name" name="name">
                </div>
                <div class="form-item">
                    <label for="age">年齢：</label><br>
                    <input type="number" id="age" name="age">
                </div>
                <div class="form-item">
                    <label for="phone">電話番号：</label><br>
                    <input type="tel" id="phone" name="phone">
                </div>
                <div class="form-item">
                    <label for="email">メールアドレス：</label><br>
                    <input type="email" id="email" name="email">
                </div>
                <div class="form-item">
                    <label for="address">住所：</label><br>
                    <input type="text" id="address" name="address">
                </div>
                <div class="form-item">
                    <label for="ques">質問：</label><br>
                    <input type="text" id="ques" name="ques">
                </div>
                <div class="form-item">
                    <label for="gender">性別：</label><br>
                    <select name="gender" id="gender">
                        <option value="man">男性</option>
                        <option value="woman">女性</option>
                    </select>
                </div>
                <button type="submit">送信</button>
        </form>
    </div>
</body>
</html>