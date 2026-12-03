```html
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Person登録</title>
</head>
<body>

<h1>Person登録</h1>

<form method="POST" action="/people">
    @csrf

    <div>
        <label>名前</label>
        <input type="text" name="name">
    </div>

    <div>
        <label>メール</label>
        <input type="text" name="mail">
    </div>

    <div>
        <label>年齢</label>
        <input type="number" name="age">
    </div>

    <button type="submit">登録</button>
</form>

</body>
</html>
```
