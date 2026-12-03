@extends('layouts.admin')

@section('title', 'Kelola Katalog')
@section('crumb', 'KELOLA KATALOG')

@section('content')

<div class="page-heading">
    <div class="page-heading__text">
        <h1 class="page-heading__title">Kelola katalog.</h1>
        <p class="page-heading__sub">Foto gaya rambut yang tampil di bagian Katalog pada website.</p>
    </div>
    <x-button :href="route('admin.katalog.create')" icon="plus">Tambah item</x-button>
</div>

@if ($daftar->isEmpty())

    <div class="empty-state">
        <x-icon name="list-plus" :size="36" stroke="1.25" />
        <p class="empty-state__title">Katalog masih kosong.</p>
        <p class="empty-state__text">Tambahkan foto gaya rambut pertama untuk ditampilkan di website.</p>
        <x-button :href="route('admin.katalog.create')">Tambah item</x-button>
    </div>

@else

    <div class="cat-grid">
        @foreach ($daftar as $k)
            <article @class(['cat-card', 'is-off' => ! $k->aktif])>
                <div class="cat-card__img"><img src="{{ $k->foto_url }}" alt="{{ $k->judul }}" loading="lazy"></div>
                <div class="cat-card__body">
                    <div class="cat-card__top">
                        <p class="cat-card__title">{{ $k->judul }}</p>
                        <span class="cat-card__order">#{{ $k->urutan }}</span>
                    </div>
                    @if ($k->deskripsi) <p class="cat-card__desc">{{ $k->deskripsi }}</p> @endif
                    <div class="cat-card__foot">
                        <span class="cat-card__status">{{ $k->aktif ? 'Tampil di website' : 'Disembunyikan' }}</span>
                        <span class="cat-card__actions">
                            <a href="{{ route('admin.katalog.edit', $k) }}">Edit</a>
                            <form method="POST" action="{{ route('admin.katalog.destroy', $k) }}"
                                  data-modal-confirm
                                  data-title="Konfirmasi hapus item katalog"
                                  data-desc="Item akan dihapus dari katalog dan website. Pastikan pilihanmu sebelum melanjutkan."
                                  data-name="{{ $k->judul }}"
                                  data-detail="Urutan #{{ $k->urutan }}"
                                  data-note="Foto yang diunggah ikut dihapus dari penyimpanan."
                                  data-ok="Ya, hapus item">
                                @csrf @method('DELETE')
                                <button type="submit">Hapus</button>
                            </form>
                        </span>
                    </div>
                </div>
            </article>
        @endforeach
    </div>

@endif

<div class="divider"></div>
<p class="muted-11">Babarberan Haircuts · Ruang admin</p>

{{-- Modal tambah / edit --}}
@if ($mode)
    <div class="modal">
        <a href="{{ route('admin.katalog.index') }}" class="modal__scrim" aria-label="Tutup"></a>

        <form class="modal__dialog" method="POST" novalidate enctype="multipart/form-data" role="dialog" aria-modal="true"
              action="{{ $mode === 'ubah' ? route('admin.katalog.update', $edit) : route('admin.katalog.store') }}">
            @csrf
            @if ($mode === 'ubah') @method('PUT') @endif

            <div class="modal__head">
                <h2>{{ $mode === 'ubah' ? 'Edit item katalog' : 'Tambah item katalog' }}</h2>
                <a href="{{ route('admin.katalog.index') }}" data-modal-esc aria-label="Tutup"><x-icon name="x" :size="20" /></a>
            </div>

            <div class="field @error('judul') has-error @enderror">
                <label class="field__label" for="judul">Judul *</label>
                <input class="field__control" id="judul" name="judul" type="text" maxlength="80" autocomplete="off" autofocus
                       value="{{ old('judul', $edit?->judul) }}">
                @error('judul') <span class="field__help">!&nbsp;&nbsp;{{ $message }}</span> @enderror
            </div>

            <div class="field @error('deskripsi') has-error @enderror">
                <label class="field__label" for="deskripsi">Deskripsi</label>
                <textarea class="field__control" id="deskripsi" name="deskripsi" rows="3" maxlength="200"
                          placeholder="Opsional, mis. Potongan fade yang bersih.">{{ old('deskripsi', $edit?->deskripsi) }}</textarea>
                @error('deskripsi') <span class="field__help">!&nbsp;&nbsp;{{ $message }}</span> @enderror
            </div>

            <div class="form-row">
                <div class="field @error('urutan') has-error @enderror">
                    <label class="field__label" for="urutan">Urutan</label>
                    <input class="field__control" id="urutan" name="urutan" type="text" inputmode="numeric" autocomplete="off"
                           value="{{ old('urutan', $edit?->urutan ?? 0) }}">
                    <span class="field__help">@error('urutan') !&nbsp;&nbsp;{{ $message }} @else Angka kecil tampil lebih dulu. @enderror</span>
                </div>
            </div>

            <div class="field @error('foto') has-error @enderror">
                <span class="field__label">Foto {{ $mode === 'tambah' ? '*' : '' }}</span>
                @if ($mode === 'ubah' && $edit)
                    <div class="cat-preview"><img src="{{ $edit->foto_url }}" alt="Foto saat ini"></div>
                @endif
                <input type="file" name="foto" accept=".jpg,.jpeg,.png,.webp" class="file-input">
                <span class="field__help">
                    @error('foto') !&nbsp;&nbsp;{{ $message }} @else JPG, PNG, atau WEBP, maks. 5 MB. Disarankan rasio 4:5. @if ($mode === 'ubah') Kosongkan jika tidak ingin mengganti. @endif @enderror
                </span>
            </div>

            <label class="check-row">
                <input type="checkbox" name="aktif" value="1"
                       @checked(session()->hasOldInput() ? old('aktif') : ($edit?->aktif ?? true))>
                <span>Tampilkan di website</span>
            </label>

            <div class="form-actions">
                <x-button type="submit">{{ $mode === 'ubah' ? 'Simpan perubahan' : 'Tambah item' }}</x-button>
                <x-button variant="secondary" :href="route('admin.katalog.index')">Batal</x-button>
            </div>
        </form>
    </div>
@endif
@endsection