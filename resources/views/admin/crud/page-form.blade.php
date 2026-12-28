@extends('layouts.admin')

@php
    $isEdit = $record->exists;
    $isLeader = ($fixed['type'] ?? null) === App\Models\Page::TYPE_LEADER;
    $items = (array) ($record->items ?? []);
    $missions = old('items.missions', is_array($items['missions'] ?? null) ? implode("\n", $items['missions']) : '');
    $missions = is_array($missions) ? implode("\n", $missions) : (string) $missions;
    $values = old('items.values', '');

    if (! old('items.values') && is_array($items['values'] ?? null)) {
        $values = implode("\n", array_map(
            fn ($value) => ($value['icon'] ?? '').'|'.($value['title'] ?? '').'|'.($value['description'] ?? ''),
            $items['values'],
        ));
    }
@endphp

@section('title', ($isEdit ? 'Ubah ' : 'Tambah ').$title)
@section('subtitle', $subtitle)

@section('header-actions')
    <a href="{{ route($routeName.'.index') }}" class="btn-outline !py-2 text-xs md:text-sm">
        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
        <span>Kembali</span>
    </a>
@endsection

@section('content')
    <form method="POST"
          action="{{ $isEdit ? route($routeName.'.update', $record->getRouteKey()) : route($routeName.'.store') }}"
          enctype="multipart/form-data"
          class="card max-w-4xl p-6 md:p-8 flex flex-col gap-6">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        @foreach ($fixed as $fixedName => $fixedValue)
            <input type="hidden" name="{{ $fixedName }}" value="{{ $fixedValue }}">
        @endforeach

        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
            <div class="md:col-span-2">
                <label for="page-title" class="label">Judul <span class="text-danger">*</span></label>
                <input id="page-title" type="text" name="title" required value="{{ old('title', $record->title) }}" class="input @error('title') !border-danger @enderror">
                @error('title') <p class="mt-1.5 text-xs text-danger">{{ $message }}</p> @enderror
            </div>

            <div class="md:col-span-2">
                <label for="page-subtitle" class="label">Subtitle / Nama Pimpinan @if ($isLeader) <span class="text-danger">*</span> @endif</label>
                <input id="page-subtitle" type="text" name="subtitle" value="{{ old('subtitle', $record->subtitle) }}" class="input @error('subtitle') !border-danger @enderror">
                @error('subtitle') <p class="mt-1.5 text-xs text-danger">{{ $message }}</p> @enderror
            </div>

            <div class="md:col-span-2">
                <label for="page-body" class="label">Isi @if ($isLeader) Sambutan @else Visi @endif <span class="text-danger">*</span></label>
                <textarea id="page-body" name="body" rows="5" class="input @error('body') !border-danger @enderror">{{ old('body', $record->body) }}</textarea>
                @error('body') <p class="mt-1.5 text-xs text-danger">{{ $message }}</p> @enderror
            </div>

            @if ($isLeader)
                <div>
                    <label for="page-position" class="label">Jabatan</label>
                    <input id="page-position" type="text" name="items[position]" value="{{ old('items.position', $items['position'] ?? '') }}" class="input @error('items.position') !border-danger @enderror">
                    @error('items.position') <p class="mt-1.5 text-xs text-danger">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="page-quote" class="label">Kutipan</label>
                    <input id="page-quote" type="text" name="items[quote]" value="{{ old('items.quote', $items['quote'] ?? '') }}" class="input @error('items.quote') !border-danger @enderror">
                    @error('items.quote') <p class="mt-1.5 text-xs text-danger">{{ $message }}</p> @enderror
                </div>
                <div class="md:col-span-2">
                    <label for="page-photo" class="label">Foto Pimpinan</label>
                    @php
                        $existing = $record->photo;
                        $preview = $existing && ! str_starts_with($existing, 'http://') && ! str_starts_with($existing, 'https://')
                            ? Illuminate\Support\Facades\Storage::disk(config('portal.upload_disk'))->url($existing)
                            : $existing;
                    @endphp
                    @if ($preview)
                        <div class="mb-2 flex items-center gap-3">
                            <img src="{{ $preview }}" alt="Foto saat ini" class="h-20 w-16 rounded-[6px] object-cover bg-surface-high ring-1 ring-outline-variant/60">
                            <span class="text-xs text-on-surface-muted">Foto saat ini</span>
                        </div>
                    @endif
                    <input id="page-photo" type="file" name="photo" accept="image/jpeg,image/png,image/webp" class="input !py-2 @error('photo') !border-danger @enderror">
                    @error('photo') <p class="mt-1.5 text-xs text-danger">{{ $message }}</p> @enderror
                </div>
            @else
                <div class="md:col-span-2">
                    <label for="page-missions" class="label">Misi (satu misi per baris) <span class="text-danger">*</span></label>
                    <textarea id="page-missions" name="items[missions]" rows="6" class="input @error('items.missions') !border-danger @enderror">{{ $missions }}</textarea>
                    @error('items.missions') <p class="mt-1.5 text-xs text-danger">{{ $message }}</p> @enderror
                </div>
                <div class="md:col-span-2">
                    <label for="page-values" class="label">Nilai-Nilai</label>
                    <textarea id="page-values" name="items[values]" rows="5" class="input @error('items.values') !border-danger @enderror">{{ $values }}</textarea>
                    <p class="mt-1.5 text-xs text-on-surface-muted">Format per baris: <code>ikon|Judul|Deskripsi</code></p>
                    @error('items.values') <p class="mt-1.5 text-xs text-danger">{{ $message }}</p> @enderror
                </div>
            @endif

            <div class="md:col-span-2">
                <label class="inline-flex cursor-pointer items-center gap-3 text-sm text-on-surface">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" class="rounded border-outline-variant text-primary focus:ring-primary"
                           {{ old('is_active', $record->exists ? (bool) $record->is_active : true) ? 'checked' : '' }}>
                    <span>Aktif</span>
                </label>
            </div>
        </div>

        <div class="flex flex-wrap items-center justify-end gap-3 border-t border-outline-variant/60 pt-5">
            <a href="{{ route($routeName.'.index') }}" class="btn-outline">Batal</a>
            <button type="submit" class="btn-primary">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">save</span>
                {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Data' }}
            </button>
        </div>
    </form>
@endsection
