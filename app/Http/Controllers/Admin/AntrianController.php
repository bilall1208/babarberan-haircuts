<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Antrian;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AntrianController extends Controller
{
    public function index()
    {
        return view('admin.antrian.index', ['awal' => Antrian::keadaan(true)]);
    }

    /** Dipanggil berkala oleh layar; kirim {sama:true} bila tidak ada perubahan. */
    public function data(Request $request)
    {
        $data = Antrian::keadaan(true);

        if ($request->query('v') === $data['versi']) {
            return response()->json(['sama' => true]);
        }

        return response()->json($data)->header('Cache-Control', 'no-store');
    }

    public function tambah(Request $request)
    {
        $data = $request->validate(
            ['nama' => ['nullable', 'string', 'max:60']],
            ['nama.max' => 'Nama maksimal 60 karakter.']
        );

        // nomor dikunci di dalam transaksi supaya dua kasir tidak mendapat nomor yang sama
        for ($coba = 1; $coba <= 3; $coba++) {
            try {
                DB::transaction(function () use ($data) {
                    $terakhir = Antrian::whereDate('tanggal', today())->orderByDesc('nomor')->lockForUpdate()->first();

                    Antrian::create([
                        'tanggal' => today()->toDateString(),
                        'nomor'   => ($terakhir?->nomor ?? 0) + 1,
                        'nama'    => $data['nama'] ?? null,
                        'status'  => 'menunggu',
                        'user_id' => Auth::id(),
                    ]);
                });
                break;
            } catch (QueryException $e) {
                if ($coba === 3) {
                    throw $e;
                }
            }
        }

        return $this->jawab();
    }

    public function panggil()
    {
        $next = DB::transaction(function () {
            $next = Antrian::whereDate('tanggal', today())->where('status', 'menunggu')
                ->orderBy('nomor')->lockForUpdate()->first();

            $next?->update(['status' => 'dilayani', 'dipanggil_at' => now()]);

            return $next;
        });

        return $this->jawab($next ? null : 'Tidak ada antrian yang menunggu.');
    }

    public function selesai(Antrian $antrian)
    {
        if ($antrian->status === 'dilayani') {
            $antrian->update(['status' => 'selesai', 'selesai_at' => now()]);
        }

        return $this->jawab();
    }

    public function lewati(Antrian $antrian)
    {
        if (in_array($antrian->status, ['menunggu', 'dilayani'], true)) {
            $antrian->update(['status' => 'dilewati']);
        }

        return $this->jawab();
    }

    public function ulang(Antrian $antrian)
    {
        if ($antrian->status === 'dilayani') {
            $antrian->update(['dipanggil_at' => now()]);
        }

        return $this->jawab();
    }

    private function jawab(?string $pesan = null)
    {
        return response()->json(Antrian::keadaan(true) + ['pesan' => $pesan]);
    }
}