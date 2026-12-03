@extends('layouts.admin')

@section('title', 'Antrian')
@section('crumb', 'ANTRIAN')

@section('content')

<div class="page-heading">
    <div class="page-heading__text">
        <h1 class="page-heading__title">Antrian.</h1>
        <p class="page-heading__sub">Antrian walk-in hari ini. Terbarui otomatis di semua perangkat.</p>
    </div>
    <x-button variant="secondary" :href="route('antrian')" icon="arrow-up-right" target="_blank" rel="noopener">Buka layar antrian</x-button>
</div>

<div class="queue-admin" data-antrian="admin" data-url="{{ route('admin.antrian.data') }}" data-post="{{ url('/admin/antrian') }}">
    <script type="application/json" data-antrian-awal>{!! json_encode($awal, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE) !!}</script>

    <div class="queue-stats">
        <div class="queue-stat"><span class="k">SEDANG DIPANGGIL</span><strong data-sekarang>—</strong></div>
        <div class="queue-stat"><span class="k">MENUNGGU</span><strong data-jumlah-menunggu>0</strong></div>
        <div class="queue-stat"><span class="k">SELESAI HARI INI</span><strong data-selesai>0</strong></div>
    </div>

    <div class="queue-toolbar">
        <form class="queue-add" data-antrian-form>
            <input class="field__control" name="nama" type="text" maxlength="60" autocomplete="off" placeholder="Nama pelanggan (opsional)">
            <button type="submit" class="btn btn--secondary"><span>Tambah antrian</span></button>
        </form>
        <button type="button" class="btn btn--primary" data-aksi="panggil"><span>Panggil berikutnya</span></button>
    </div>
    <p class="muted-12" data-pesan></p>

    <div class="queue-columns">
        <section class="queue-panel">
            <h2 class="card-title">Sedang dilayani</h2>
            <div class="q-list" data-list-dilayani></div>
        </section>
        <section class="queue-panel">
            <h2 class="card-title">Menunggu</h2>
            <div class="q-list" data-list-menunggu></div>
        </section>
    </div>

    <p class="muted-11" data-status-koneksi>Menghubungkan…</p>
</div>
@endsection