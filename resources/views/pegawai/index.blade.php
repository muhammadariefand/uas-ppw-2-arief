@extends('base')
@section('title', 'Pegawai')
@section('menupegawai', 'underline decoration-4 underline-offset-7')

@section('content')
<div class="max-w-screen-xl mx-auto p-6">
    <div class="flex justify-between mb-4">
        <h1 class="text-3xl font-bold text-[#C0392B] mb-6 text-center">Pegawai</h1>
        <a href="{{ route('pegawai.create') }}"
           class="bg-green-600 text-white px-4 py-2 rounded">
           + Tambah Pegawai
        </a>

    </div>

    @if (session('success'))
        <div class="mb-4 p-4 bg-green-100 text-green-800 rounded">
            {{ session('success') }}
        </div>
    @endif

    <table class="w-full border">
        <thead class="bg-gray-100">
            <tr>
                <th class="border p-2">No</th>
                <th class="border p-2">Nama</th>
                <th class="border p-2">Email</th>
                <th class="border p-2">Gender</th>
                <th class="border p-2">Pekerjaan</th>
                <th class="border p-2">Status</th>
                <th class="border p-2">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($pegawai as $item)
            <tr>
                <td class="border p-2 text-center">{{ $loop->iteration }}</td>
                <td class="border p-2">{{ $item->nama }}</td>
                <td class="border p-2">{{ $item->email }}</td>
                <td class="border p-2">{{ ucfirst($item->gender) }}</td>
                <td class="border p-2">{{ $item->pekerjaan->nama }}</td>
                <td class="border p-2">
                    {{ $item->is_active ? 'Aktif' : 'Nonaktif' }}
                </td>
                <td class="border p-2">
                    <a href="{{ route('pegawai.edit', $item->id) }}"
                       class="text-blue-600">Edit</a>

                    <form action="{{ route('pegawai.destroy', $item->id) }}"
                          method="POST"
                          class="inline">
                        @csrf
                        @method('DELETE')
                        <button onclick="return confirm('Yakin hapus data?')"
                                class="text-red-600 ml-2">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="mt-4">
        {{ $pegawai->links() }}
    </div>
</div>
@endsection
