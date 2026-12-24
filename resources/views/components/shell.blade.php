<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} · StudySync</title>@vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    {{ $slot }}
    @if ($errors->any() || session('success'))
        <button class="toast" onclick="this.remove()">{{ $errors->first() ?: session('success') }} ×</button>
    @endif
</body>

</html>
