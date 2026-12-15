<!doctype html>
<html lang="ja">
<head>
    <meta charset="utf-8">
    <title>Index</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        nav[role="navigation"] .justify-content-sm-between {
            justify-content: flex-start !important;
        }
    </style>
</head>
<body>
    <h1>Hello/Index</h1>
    <p>{!! $msg !!}</p>
    <ul>
        @foreach ($data as $item)
            <ul>
                {{$item->id}}:{{$item->name}} [{{$item->mail}},{{$item->age}}]
            </ul>
        @endforeach
    </ul>
    {!! $data->links() !!}
</body>
</html>
