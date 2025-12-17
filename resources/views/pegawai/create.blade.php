@extends('base')
@section('title', 'Tambah Pegawai')
@section('menupegawai', 'underline decoration-4 underline-offset-7')

@section('content')
<div class="max-w-screen-md mx-auto p-6">
    <h1 class="text-2xl font-bold text-[#C0392B] mb-6">Tambah Pegawai</h1>

    {{-- Error Validation --}}
    @if ($errors->any())
        <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
            <ul class="list-disc ml-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('pegawai.store') }}" method="POST" class="space-y-4">
        @csrf

        {{-- Pekerjaan --}}
        <div>
            <label class="block font-semibold mb-1">Pekerjaan</label>
            <select name="pekerjaan_id" class="w-full border p-2 rounded" required>
                <option value="">-- Pilih Pekerjaan --</option>
                @foreach ($pekerjaan as $item)
                    <option value="{{ $item->id }}">{{ $item->nama }}</option>
                @endforeach
            </select>
        </div>

        {{-- Nama --}}
        <div>
            <label class="block font-semibold mb-1">Nama</label>
            <input type="text" name="nama"
                   class="w-full border p-2 rounded"
                   value="{{ old('nama') }}" required>
        </div>

        {{-- Email --}}
        <div>
            <label class="block font-semibold mb-1">Email</label>
            <input type="email" name="email"
                   class="w-full border p-2 rounded"
                   value="{{ old('email') }}" required>
        </div>

        {{-- Gender --}}
        <div>
            <label class="block font-semibold mb-1">Gender</label>
            <select name="gender" class="w-full border p-2 rounded" required>
                <option value="">-- Pilih Gender --</option>
                <option value="male">Male</option>
                <option value="female">Female</option>
            </select>
        </div>

        {{-- Status --}}
        <div>
            <label class="block font-semibold mb-1">Status</label>
            <select name="is_active" class="w-full border p-2 rounded" required>
                <option value="1">Aktif</option>
                <option value="0">Nonaktif</option>
            </select>
        </div>

        {{-- Button --}}
        <div class="flex gap-2">
            <button type="submit"
                    class="bg-green-600 text-white px-4 py-2 rounded">
                Simpan
            </button>
            <a href="{{ route('pegawai.index') }}"
               class="bg-gray-500 text-white px-4 py-2 rounded">
                Kembali
            </a>
        </div>
    </form>
</div>
@endsection
