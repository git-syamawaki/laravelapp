<h1>人物情報の修正</h1>

<form action="/people/{{ $person->id }}/update" method="POST">
    @csrf

    <p>
        名前：
        <input type="text" name="name" value="{{ $person->name }}">
    </p>

    <p>
        メール：
        <input type="text" name="mail" value="{{ $person->mail }}">
    </p>

    <p>
        年齢：
        <input type="number" name="age" value="{{ $person->age }}">
    </p>

    <button type="submit">更新</button>
</form>
