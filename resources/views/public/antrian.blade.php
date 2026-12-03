@extends('layouts.public')

@section('title', 'Antrian | Babarberan Haircuts')

@section('content')
<section class="container queue-display" data-antrian="display" data-url="{{ route('antrian.status') }}">
    <script type="application/json" data-antrian-awal>{!! json_encode($awal, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE) !!}</script>

    <div class="queue-display__head">
        <div class="queue-display__title">
            <p class="eyebrow">ANTRIAN HARI INI</p>
            <h1 class="about__title">Sedang dipanggil.</h1>
        </div>
        <div class="queue-display__meta">
            <span class="live-dot"></span>
            <span data-status-koneksi>Menghubungkan…</span>
            <button type="button" class="btn btn--secondary" data-sound><span>Aktifkan suara</span></button>
        </div>
    </div>

    <div class="queue-now" data-now>—</div>
    <p class="queue-now__note" data-now-note>Belum ada panggilan</p>

    <div class="queue-grid">
        <div class="queue-panel">
            <p class="k">SEDANG DILAYANI</p>
            <div class="q-chips" data-list-dilayani></div>
        </div>
        <div class="queue-panel">
            <p class="k">BERIKUTNYA</p>
            <div class="q-chips" data-list-menunggu></div>
            <p class="muted-12" data-lebih></p>
        </div>
        <div class="queue-panel">
            <p class="k">MENUNGGU</p>
            <p class="queue-count" data-jumlah>0</p>
            <p class="k">SELESAI HARI INI</p>
            <p class="queue-count queue-count--sm" data-selesai>0</p>
        </div>
    </div>
</section>
@endsection