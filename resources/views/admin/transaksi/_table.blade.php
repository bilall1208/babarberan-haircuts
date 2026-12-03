@php $admin = auth()->user()->isAdmin(); @endphp

{{-- Tabel (layar lebar) --}}
<div class="table hide-mobile">
    <div class="table__head">
        <span class="t-id">ID</span><span class="t-date">WAKTU</span><span class="t-name">LAYANAN</span>
        <span class="t-method">METODE</span><span class="t-total">TOTAL</span>
        <span class="t-actions">AKSI</span>
    </div>

    @forelse ($rows as $t)
        <div class="table__row">
            <span class="t-id t-muted">{{ $t->kode_tampil }}</span>
            <span class="t-date">{{ $t->created_at->translatedFormat('d M Y') }}<small class="t-time">{{ $t->created_at->format('H:i') }}</small></span>
            <span class="t-name t-lines">
                @foreach ($t->detail as $d)
                    <span class="t-line"><b>{{ $d->nama_layanan }}</b><em>{{ $d->qty }} × @rp($d->harga)</em></span>
                @endforeach
                @if ($t->is_koreksi)
                    <span class="badge-koreksi">KOREKSI{{ $t->asli ? ' · ' . $t->asli->kode_tampil : '' }}</span>
                @endif
                @if ($t->catatan) <em class="t-note">{{ $t->catatan }}</em> @endif
            </span>
            <span class="t-method">{{ $t->metode_label }}</span>
            <span @class(['t-total', 'is-neg' => $t->total < 0])>@rp($t->total)</span>
            <span class="t-actions">
                <a href="{{ route('admin.transaksi.struk', $t) }}" target="_blank" rel="noopener" aria-label="Cetak struk {{ $t->kode_tampil }}">
                    <x-icon name="printer" :size="15" />
                </a>
                @if ($admin)
                    <a href="{{ route('admin.transaksi.koreksi', $t) }}" class="t-link">Koreksi</a>
                @endif
            </span>
        </div>
    @empty
        <div class="table__row"><span class="t-muted">Belum ada transaksi.</span></div>
    @endforelse
</div>

{{-- Kartu (mobile) --}}
<div class="record-list show-mobile">
    @forelse ($rows as $t)
        <div class="record">
            <p class="record__meta">{{ $t->kode_tampil }} / {{ $t->created_at->translatedFormat('d M Y H:i') }} / {{ $t->metode_label }}</p>
            <div class="record__amount">
                <span class="record__name">{{ $t->detail->count() > 1 ? $t->detail->count() . ' layanan' : $t->detail->first()?->nama_layanan }}</span>
                <span @class(['record__total', 'is-neg' => $t->total < 0])>@rp($t->total)</span>
            </div>
            @foreach ($t->detail as $d)
                <p class="record__calc"><span>{{ $d->nama_layanan }} · {{ $d->qty }} × @rp($d->harga)</span></p>
            @endforeach
            @if ($t->is_koreksi)
                <p class="record__calc"><span class="badge-koreksi">KOREKSI{{ $t->asli ? ' · ' . $t->asli->kode_tampil : '' }}</span></p>
            @endif
            @if ($t->catatan) <p class="record__calc"><span>{{ $t->catatan }}</span></p> @endif
            <div class="record__calc">
                <a href="{{ route('admin.transaksi.struk', $t) }}" target="_blank" rel="noopener" class="record__action">Struk</a>
                @if ($admin)
                    <a href="{{ route('admin.transaksi.koreksi', $t) }}" class="record__action">Koreksi</a>
                @endif
            </div>
        </div>
    @empty
        <p class="muted-12">Belum ada transaksi.</p>
    @endforelse
</div>