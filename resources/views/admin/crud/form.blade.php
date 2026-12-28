@extends('layouts.admin')

@php
    $isEdit = $record->exists;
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
          @if ($uploadFields !== []) enctype="multipart/form-data" @endif
          class="card max-w-4xl p-6 md:p-8 flex flex-col gap-6">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        @foreach ($fixed as $fixedName => $fixedValue)
            <input type="hidden" name="{{ $fixedName }}" value="{{ $fixedValue }}">
        @endforeach

        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
            @foreach ($fields as $field)
                @php
                    $name = $field['name'];
                    $type = $field['type'] ?? 'text';
                    $value = old($name, $record->getAttribute($name));
                    $colClass = ($field['col'] ?? 'full') === 'half' ? 'md:col-span-1' : 'md:col-span-2';
                    $required = ! empty($field['required']);
                    $inputValue = $value;

                    if ($type === 'password') {
                        $inputValue = '';
                    } elseif ($type === 'date' && $value instanceof Carbon\CarbonInterface) {
                        $inputValue = $value->toDateString();
                    } elseif ($type === 'date' && is_string($value)) {
                        $inputValue = substr($value, 0, 10);
                    } elseif ($type === 'time' && is_string($value)) {
                        $inputValue = substr($value, 0, 5);
                    }
                @endphp

                <div class="{{ $colClass }}">
                    @if ($type === 'checkbox')
                        <label class="inline-flex cursor-pointer items-center gap-3 text-sm text-on-surface">
                            <input type="hidden" name="{{ $name }}" value="0">
                            <input type="checkbox" name="{{ $name }}" value="1"
                                   class="rounded border-outline-variant text-primary focus:ring-primary"
                                   {{ old($name, $record->exists ? (bool) $record->getAttribute($name) : true) ? 'checked' : '' }}>
                            <span>{{ $field['label'] }}</span>
                        </label>
                    @else
                        <label for="field-{{ $name }}" class="label">{{ $field['label'] }} @if ($required) <span class="text-danger">*</span> @endif</label>

                        @if ($type === 'textarea' || $type === 'lines')
                            <textarea id="field-{{ $name }}" name="{{ $name }}"
                                      rows="{{ $field['rows'] ?? 4 }}"
                                      placeholder="{{ $field['placeholder'] ?? '' }}"
                                      class="input @error($name) !border-danger @enderror">{{ $type === 'lines' && is_array($value) ? implode("\n", $value) : $value }}</textarea>
                        @elseif ($type === 'select' || $type === 'author' || $type === 'laboratory')
                            @php
                                $options = $type === 'author' ? ($authorOptions ?? [])
                                    : ($type === 'laboratory' ? ($laboratoryOptions ?? []) : ($field['options'] ?? []));
                            @endphp
                            <select id="field-{{ $name }}" name="{{ $name }}" class="input @error($name) !border-danger @enderror" @if ($required) required @endif>
                                @if (! $required || $type === 'author' || $type === 'laboratory')
                                    <option value="">{{ $type === 'author' ? '— Tidak ditautkan —' : '— Pilih —' }}</option>
                                @endif
                                @foreach ($options as $optionValue => $optionLabel)
                                    <option value="{{ $optionValue }}" {{ (string) $value === (string) $optionValue ? 'selected' : '' }}>{{ $optionLabel }}</option>
                                @endforeach
                            </select>
                        @elseif ($type === 'file')
                            @php
                                $existing = $record->getAttribute($name);
                                $preview = $existing && ! str_starts_with($existing, 'http://') && ! str_starts_with($existing, 'https://')
                                    ? Illuminate\Support\Facades\Storage::disk(config('portal.upload_disk'))->url($existing)
                                    : $existing;
                            @endphp
                            @if ($preview)
                                <div class="mb-2 flex items-center gap-3">
                                    <img src="{{ $preview }}" alt="Berkas saat ini" class="h-16 w-20 rounded-[6px] object-cover bg-surface-high ring-1 ring-outline-variant/60">
                                    <span class="text-xs text-on-surface-muted">Berkas saat ini</span>
                                </div>
                            @endif
                            <input id="field-{{ $name }}" type="file" name="{{ $name }}"
                                   accept="image/jpeg,image/png,image/webp"
                                   class="input !py-2 @error($name) !border-danger @enderror">
                        @else
                            <input id="field-{{ $name }}" name="{{ $name }}"
                                   type="{{ $type }}"
                                   value="{{ $inputValue }}"
                                   placeholder="{{ $field['placeholder'] ?? '' }}"
                                   @if ($type === 'number') min="0" @endif
                                   @if ($required) required @endif
                                   class="input @error($name) !border-danger @enderror">
                        @endif

                        @if (! empty($field['help']))
                            <p class="mt-1.5 text-xs text-on-surface-muted">{{ $field['help'] }}</p>
                        @endif
                        @error($name)
                            <p class="mt-1.5 text-xs text-danger">{{ $message }}</p>
                        @enderror
                    @endif
                </div>
            @endforeach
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
