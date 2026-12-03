<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Katalog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Throwable;

class KatalogController extends Controller
{
    public function index()
    {
        return $this->halaman();
    }

    public function create()
    {
        return $this->halaman(null, 'tambah');
    }

    public function edit(Katalog $katalog)
    {
        return $this->halaman($katalog, 'ubah');
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request, true);
        $path = $request->file('foto')->store('katalog', 'public');

        try {
            Katalog::create($data + ['foto' => $path]);
        } catch (Throwable $e) {
            Storage::disk('public')->delete($path);
            report($e);

            return back()->withInput()->with('error', 'Item katalog gagal disimpan.');
        }

        return redirect()->route('admin.katalog.index')->with('success', 'Item katalog berhasil ditambahkan');
    }

    public function update(Request $request, Katalog $katalog)
    {
        $data = $this->validasi($request, false);
        $lama = $katalog->foto;
        $baru = null;

        if ($request->hasFile('foto')) {
            $baru = $request->file('foto')->store('katalog', 'public');
            $data['foto'] = $baru;
        }

        try {
            $katalog->update($data);
        } catch (Throwable $e) {
            $this->hapusFile($baru);
            report($e);

            return back()->withInput()->with('error', 'Perubahan gagal disimpan.');
        }

        if ($baru) {
            $this->hapusFile($lama);
        }

        return redirect()->route('admin.katalog.index')->with('success', 'Perubahan berhasil disimpan');
    }

    public function destroy(Katalog $katalog)
    {
        $foto = $katalog->foto;
        $katalog->delete();
        $this->hapusFile($foto);

        return redirect()->route('admin.katalog.index')->with('success', 'Item katalog berhasil dihapus');
    }

    /** Foto bawaan (images/...) tidak pernah dihapus dari disk. */
    private function hapusFile(?string $path): void
    {
        if ($path && ! str_starts_with($path, 'images/')) {
            Storage::disk('public')->delete($path);
        }
    }

    private function halaman(?Katalog $edit = null, ?string $mode = null)
    {
        $daftar = Katalog::orderBy('urutan')->orderBy('id')->get();

        return view('admin.katalog.index', compact('daftar', 'edit', 'mode'));
    }

    private function validasi(Request $request, bool $wajibFoto): array
    {
        $data = $request->validate([
            'judul'     => ['required', 'string', 'max:80'],
            'deskripsi' => ['nullable', 'string', 'max:200'],
            'urutan'    => ['nullable', 'integer', 'min:0', 'max:999'],
            'foto'      => [$wajibFoto ? 'required' : 'nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'judul.required' => 'Judul wajib diisi.',
            'judul.max'      => 'Judul maksimal 80 karakter.',
            'deskripsi.max'  => 'Deskripsi maksimal 200 karakter.',
            'urutan.integer' => 'Urutan harus berupa angka.',
            'foto.required'  => 'Foto wajib diunggah.',
            'foto.mimes'     => 'Foto harus berformat JPG, PNG, atau WEBP.',
            'foto.max'       => 'Ukuran foto maksimal 5 MB.',
            'foto.uploaded'  => 'Foto gagal diunggah. Cek ukuran berkas.',
        ]);

        $data['aktif']  = $request->boolean('aktif');
        $data['urutan'] = $data['urutan'] ?? 0;
        unset($data['foto']);

        return $data;
    }
}