<!DOCTYPE html>
<html lang="en">
<head>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Result</title>
</head>
<body class="px-8 py-8">
    <a href="{{ route('form.index') }}"><u>Go back</u></a>
    <h1 class="text-4xl">Result</h1>
    <br>
    <div class="flex">
        <form action="/result" method="get">
            @csrf
            <label>Search return blade:</label>
            <input
            type="text"
            name="search"
            id=""
            value="{{ request('search') }}"
            placeholder="search"
            class="border-2 border-black pl-4">
            <button type="submit" class="bg-gray-300 px-5 py-1 rounded-md hover:bg-gray-400 active:bg-gray-500">Search</button>
        </form>
    </div>
    <div class="flex">
        <label for="" class="pr-2">Search Live:</label>
        <input
            type="text"
            name=""
            id="search-live"
            value="{{ request('search') }}"
            placeholder="search"
            class="border-2 border-black pl-4">
    </div>
    <br>
    {{-- <pre>{{ dd($people) }}</pre> --}}
    {{-- {{ $people->links() }} --}}
    <div id="people-list">
        @foreach ($people as $ppl)
            @if (isset($editPeople) && $editPeople->id == $ppl->id)
                <form action="/result/{{ $editPeople->id }}" method="post">
                    @csrf
                    @method('PUT')
                    <div>{{ $loop->iteration }}.
                        <input class="border-2 border-black" type="text" name="nama" id="" placeholder="nama" value="{{ $editPeople->nama }}">
                        <input class="border-2 border-black" type="number" name="umur" id="" placeholder="Umur" value="{{ $editPeople->umur }}">
                        <button type="submit" class="pr-2">Update</button>
                        <a href="/result">
                            <button type="submit">Cancel</button>
                        </a>
                    </div>
                </form>
                <br>
            @else

            <div class="flex">
                <div class="pr-3">
                    {{ $loop->iteration }}. {{ $ppl->nama }} - {{ $ppl->umur }} tahun
                </div>

                <a href="/result/{{ $ppl->id }}/edit">
                    <div class="pr-3 cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                            <path d="M21.731 2.269a2.625 2.625 0 0 0-3.712 0l-1.157 1.157 3.712 3.712 1.157-1.157a2.625 2.625 0 0 0 0-3.712ZM19.513 8.199l-3.712-3.712-12.15 12.15a5.25 5.25 0 0 0-1.32 2.214l-.8 2.685a.75.75 0 0 0 .933.933l2.685-.8a5.25 5.25 0 0 0 2.214-1.32L19.513 8.2Z" />
                        </svg>
                    </div>
                </a>

                <form action="/result/{{ $ppl->id }}" method="post">
                    @csrf
                    @method("delete")
                    <button type="submit" class="cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                            <path fill-rule="evenodd" d="M16.5 4.478v.227a48.816 48.816 0 0 1 3.878.512.75.75 0 1 1-.256 1.478l-.209-.035-1.005 13.07a3 3 0 0 1-2.991 2.77H8.084a3 3 0 0 1-2.991-2.77L4.087 6.66l-.209.035a.75.75 0 0 1-.256-1.478A48.567 48.567 0 0 1 7.5 4.705v-.227c0-1.564 1.213-2.9 2.816-2.951a52.662 52.662 0 0 1 3.369 0c1.603.051 2.815 1.387 2.815 2.951Zm-6.136-1.452a51.196 51.196 0 0 1 3.273 0C14.39 3.05 15 3.684 15 4.478v.113a49.488 49.488 0 0 0-6 0v-.113c0-.794.609-1.428 1.364-1.452Zm-.355 5.945a.75.75 0 1 0-1.5.058l.347 9a.75.75 0 1 0 1.499-.058l-.346-9Zm5.48.058a.75.75 0 1 0-1.498-.058l-.347 9a.75.75 0 0 0 1.5.058l.345-9Z" clip-rule="evenodd" />
                        </svg>
                    </button>
                </form>
            </div>
            <br>
            @endif
        @endforeach
    </div>
</body>
</html>
