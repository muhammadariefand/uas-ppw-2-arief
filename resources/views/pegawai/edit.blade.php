@extends('base')
@section('title', 'Edit Pegawai')
@section('menupegawai', 'underline decoration-4 underline-offset-7')

@section('content')
<div class="max-w-screen-md mx-auto p-6">
    <h1 class="text-2xl font-bold text-[#C0392B] mb-6">Edit Pegawai</h1>

    <form action="{{ route('pegawai.update', $pegawai->id) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="font-semibold">Pekerjaan</label>
            <select name="pekerjaan_id" class="w-full border p-2 rounded">
                @foreach ($pekerjaan as $item)
                    <option value="{{ $item->id }}"
                        {{ $pegawai->pekerjaan_id == $item->id ? 'selected' : '' }}>
                        {{ $item->nama }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="font-semibold">Nama</label>
            <input type="text" name="nama" value="{{ $pegawai->nama }}"
                   class="w-full border p-2 rounded">
        </div>

        <div>
            <label class="font-semibold">Email</label>
            <input type="email" name="email" value="{{ $pegawai->email }}"
                   class="w-full border p-2 rounded">
        </div>

        <div>
            <label class="font-semibold">Gender</label>
            <select name="gender" class="w-full border p-2 rounded">
                <option value="male" {{ $pegawai->gender=='male'?'selected':'' }}>Male</option>
                <option value="female" {{ $pegawai->gender=='female'?'selected':'' }}>Female</option>
            </select>
        </div>

        <div>
            <label class="font-semibold">Status</label>
            <select name="is_active" class="w-full border p-2 rounded">
                <option value="1" {{ $pegawai->is_active?'selected':'' }}>Aktif</option>
                <option value="0" {{ !$pegawai->is_active?'selected':'' }}>Nonaktif</option>
            </select>
        </div>

        <div class="flex gap-2">
            <button class="bg-blue-600 text-white px-4 py-2 rounded">
                Update
            </button>
            <a href="{{ route('pegawai.index') }}"
               class="bg-gray-500 text-white px-4 py-2 rounded">
                Kembali
            </a>
        </div>
    </form>
</div>
@endsection
