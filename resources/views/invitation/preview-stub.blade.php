<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Preview: {{ $event->event_name }} ({{ $template->slug }})</title>
</head>
<body data-template="{{ $template->slug }}">
    <h1>{{ $event->event_name }}</h1>
    <p>Template: {{ $template->slug }}</p>
    <p>Kepada Yth: {{ $guest->name }}</p>
</body>
</html>
