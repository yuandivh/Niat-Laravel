<!DOCTYPE html>
<html lang="en">
<head>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Helo</title>
</head>
<body>
    @foreach ($users as $user)
    @php
        $status = $user['umur'] < 21 ? 'Muda':'Tua';
    @endphp
    <h1 class="text-red-500 text-4xl font-bold">{{ $loop->iteration }}. Hello {{ $user['nama'] }}, Umur: {{ $user['umur'] }}, Tua/Muda: {{ $status }}</h1>
    @endforeach
</body>
</html>
