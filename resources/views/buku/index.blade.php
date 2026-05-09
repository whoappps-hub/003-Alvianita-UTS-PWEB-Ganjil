@extends('layouts.app')

@section('content')

<div class="glass rounded-3xl p-8 shadow-2xl border border-pink-100">

    <div class="flex justify-between items-center mb-8">

        <div>
            <h1 class="text-4xl font-bold text-pink-500 mb-2">
                📚 Data Buku
            </h1>

            <p class="text-pink-400">
                Sistem Pendataan Perpustakaan SD
            </p>
        </div>

        <a href="{{ route('buku.create') }}"
           class="bg-pink-400 hover:bg-pink-500 text-white px-6 py-3 rounded-2xl transition duration-300 shadow-lg font-semibold hover:scale-105">

            + Tambah Data

        </a>

    </div>

    <div class="overflow-x-auto rounded-3xl border border-pink-100 bg-white/70">

        <table class="w-full text-left overflow-hidden rounded-3xl">

            <thead class="bg-pink-300 text-pink-900 uppercase text-sm tracking-wider">

                <tr>
                    <th class="p-5">No</th>
                    <th class="p-5">Judul Buku</th>
                    <th class="p-5">Penulis</th>
                    <th class="p-5">Kategori</th>
                    <th class="p-5">Tahun</th>
                    <th class="p-5">Status</th>
                    <th class="p-5 text-center">Aksi</th>
                </tr>

            </thead>

            <tbody>

                @forelse($data as $item)

                <tr class="border-b border-pink-100 hover:bg-pink-50 transition duration-300">

                    <td class="p-5 text-pink-700 font-medium">
                        {{ $loop->iteration }}
                    </td>

                    <td class="p-5 font-semibold text-gray-700">
                        {{ $item->judul_buku }}
                    </td>

                    <td class="p-5 text-gray-600">
                        {{ $item->penulis }}
                    </td>

                    <td class="p-5 text-gray-600">
                        {{ $item->kategori }}
                    </td>

                    <td class="p-5 text-gray-600">
                        {{ $item->tahun }}
                    </td>

                    <td class="p-5">
                        @if($item->status === 'Tersedia')
                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm font-semibold">
                                {{ $item->status }}
                            </span>
                        @else
                            <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm font-semibold">
                                {{ $item->status }}
                            </span>
                        @endif
                    </td>

                    <td class="p-5 flex justify-center gap-4">

                        <a href="{{ route('buku.edit', $item->id) }}"
                           class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg transition duration-300 shadow-md hover:scale-105">

                            Edit

                        </a>

                        <form action="{{ route('buku.destroy', $item->id) }}" method="POST"
                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg transition duration-300 shadow-md hover:scale-105">

                                Hapus

                            </button>

                        </form>

                    </td>

                </tr>

                @empty

                <tr>
                    <td colspan="8" class="p-5 text-center text-gray-500">
                        Data buku tidak tersedia.
                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection