<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use App\Models\Pekerjaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PegawaiController extends Controller
{

    public function index()
    {
        $pegawai = Pegawai::with('pekerjaan')->paginate(10);
        return view('pegawai.index', compact('pegawai'));
    }

    public function create()
    {
        $pekerjaan = Pekerjaan::all();
        return view('pegawai.create', compact('pekerjaan'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'pekerjaan_id' => 'required|exists:pekerjaan,id',
            'nama' => 'required|string',
            'email' => 'required|email|unique:pegawai,email',
            'gender' => 'required|in:male,female',
            'is_active' => 'required|boolean',
        ]);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput();
        }

        Pegawai::create($request->all());

        return redirect()
            ->route('pegawai.index')
            ->with('success', 'Data pegawai berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $pegawai = Pegawai::findOrFail($id);
        $pekerjaan = Pekerjaan::all();
        return view('pegawai.edit', compact('pegawai', 'pekerjaan'));
    }

    public function update(Request $request, $id)
    {
        $pegawai = Pegawai::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'pekerjaan_id' => 'required|exists:pekerjaan,id',
            'nama' => 'required|string',
            'email' => 'required|email|unique:pegawai,email,' . $pegawai->id,
            'gender' => 'required|in:male,female',
            'is_active' => 'required|boolean',
        ]);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput();
        }

        $pegawai->update($request->all());

        return redirect()
            ->route('pegawai.index')
            ->with('success', 'Data pegawai berhasil diperbarui.');
    }

    public function destroy($id)
    {
        Pegawai::findOrFail($id)->delete();

        return redirect()
            ->route('pegawai.index')
            ->with('success', 'Data pegawai berhasil dihapus.');
    }
}
