<!DOCTYPE html>
<html>
<head>
    <meta charset='utf-8'>
    <meta http-equiv='X-UA-Compatible' content='IE=edge'>
    <title>Page Title</title>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <link rel='stylesheet' type='text/css' media='screen' href='main.css'>
    <script src='main.js'></script>
</head>
<body>
    @extends('layouts.app')
    @section('title','o nas')
    @session('content')
    <div><h1>vse posti</h1>@foreach($posts as $post)</div>
    <h3>{{ $post->title }}</h3>
    <p>{{ $post->content }}</p>
    @endsection
</body>
</html>