<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan SD</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(to bottom right, #ffe4ec, #ffd6e7, #fff0f5);
        }

        .glass {
            background: rgba(255,255,255,0.75);
            backdrop-filter: blur(14px);
            border: 1px solid rgba(255,255,255,0.4);
        }
    </style>
</head>
<body>

<div class="min-h-screen flex">

    <aside class="w-64 glass shadow-xl p-6 border-r border-pink-200">

        <h1 class="text-3xl font-bold text-pink-500 mb-10">
            🌸 Perpus SD
        </h1>

        <ul class="space-y-4">

            <li>
                <a href="{{ route('buku.index') }}"
                   class="block bg-pink-100 hover:bg-pink-300 transition duration-300 p-4 rounded-2xl text-pink-700 font-semibold">
                    📚 Dashboard
                </a>
            </li>

            <li>
                <a href="{{ route('buku.create') }}"
                   class="block bg-pink-100 hover:bg-pink-300 transition duration-300 p-4 rounded-2xl text-pink-700 font-semibold">
                    ➕ Tambah Buku
                </a>
            </li>

        </ul>

    </aside>

    <main class="flex-1 p-10">

        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-4 rounded-2xl mb-6 shadow-lg">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')

</html>