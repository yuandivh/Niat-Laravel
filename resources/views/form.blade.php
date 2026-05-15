<!DOCTYPE html>
<html lang="en">
<head>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body class="px-8 py-8">
    <form action="/form" method="post">
        @csrf
        <label>Nama:</label>
        <input
        required
        type="text"
        name="nama"
        id=""
        value="{{ old('nama') }}"
        placeholder="Nama"
        class="border-2 border-black">
        <br><br>
        <label for="">Umur:</label>
        <input required type="number" name="umur" id="" value="{{ old('umur') }}" placeholder="Umur" class="border-2 border-black">
        <br><br>
        <button type="submit" class="bg-gray-300 px-5 py-1 rounded-md hover:bg-gray-400 active:bg-gray-500">Kirim</button>
    </form>
    <br><br>
    <a href="/result"><u class="text-blue-700">Check Result</u></a>
</body>
</html>
