@extends('layouts.admin')

@section('title', $title)
@section('subtitle', $subtitle)

@section('header-actions')
    @can('create', $modelClass)
        <a href="{{ route($routeName.'.create') }}" class="btn-primary !py-2 text-xs md:text-sm">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
            <span>Tambah</span>
        </a>
    @endcan
@endsection

@section('content')
    <div class="card overflow-hidden">
        <div class="flex flex-col gap-4 border-b border-outline-variant/60 p-4 sm:flex-row sm:items-center sm:justify-between">
            <form method="GET" action="{{ route($routeName.'.index') }}" class="flex w-full max-w-md items-center gap-2" role="search">
                <div class="relative flex-1">
                    <span class="material-symbols-outlined pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-[18px] text-outline" aria-hidden="true">search</span>
                    <input type="search" name="q" value="{{ $search }}" placeholder="Cari data..." class="input !pl-10 !py-2">
                </div>
                <button type="submit" class="btn-primary !py-2 !px-4 text-xs">Cari</button>
                @if ($search !== '')
                    <a href="{{ route($routeName.'.index') }}" class="btn-outline !py-2 !px-3 text-xs">Reset</a>
                @endif
            </form>
            <p class="text-xs text-on-surface-muted">
                Menampilkan <span class="font-semibold text-primary">{{ $records->total() }}</span> data
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[640px] text-left text-sm">
                <thead class="bg-surface-low text-xs uppercase tracking-wide text-on-surface-muted">
                    <tr>
                        @foreach ($columns as $column)
                            <th class="px-4 py-3 font-semibold">{{ $column['label'] }}</th>
                        @endforeach
                        <th class="px-4 py-3 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/60">
                    @forelse ($records as $record)
                        <tr class="hover:bg-surface-low/60">
                            @foreach ($columns as $column)
                                @php
                                    $value = data_get($record, $column['value']);
                                    $type = $column['type'] ?? 'text';
                                @endphp
                                <td class="px-4 py-3">
                                    @if ($type === 'image')
                                        @if ($value)
                                            <img src="{{ $value }}" alt="" loading="lazy" class="h-12 w-16 rounded-[6px] object-cover bg-surface-high">
                                        @else
                                            <span class="text-xs text-outline">—</span>
                                        @endif
                                    @elseif ($type === 'boolean')
                                        <span class="chip {{ $value ? 'bg-success-container text-on-success' : 'bg-surface-low text-on-surface-muted' }}">
                                            {{ $value ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                    @elseif ($type === 'date')
                                        <span class="whitespace-nowrap text-on-surface-muted">
                                            {{ $value ? Illuminate\Support\Carbon::parse($value)->locale('id')->translatedFormat('d M Y') : '—' }}
                                        </span>
                                    @elseif ($type === 'chip' || $type === 'status')
                                        @if ($value)
                                            @php
                                                $chipClass = match ($value) {
                                                    'Disetujui', 'Unggul', 'admin' => 'bg-success-container text-on-success',
                                                    'Menunggu', 'editor' => 'bg-warning-container text-on-warning',
                                                    'Ditolak' => 'bg-danger-container text-on-danger',
                                                    default => 'bg-accent-soft text-on-accent',
                                                };
                                            @endphp
                                            <span class="chip {{ $chipClass }}">{{ $value }}</span>
                                        @else
                                            <span class="text-xs text-outline">—</span>
                                        @endif
                                    @else
                                        <span class="line-clamp-2 max-w-xs {{ $value ? 'text-on-surface' : 'text-outline' }}">{{ $value ?: '—' }}</span>
                                    @endif
                                </td>
                            @endforeach
                            <td class="px-4 py-3 text-right">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route($routeName.'.edit', $record->getRouteKey()) }}"
                                       class="inline-flex h-8 w-8 items-center justify-center rounded-[6px] border border-outline-variant text-on-surface-muted hover:text-primary"
                                       aria-label="Ubah data">
                                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">edit</span>
                                    </a>
                                    <form method="POST" action="{{ route($routeName.'.destroy', $record->getRouteKey()) }}" onsubmit="return confirm('Hapus data ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="inline-flex h-8 w-8 items-center justify-center rounded-[6px] border border-outline-variant text-danger hover:bg-danger-container"
                                                aria-label="Hapus data">
                                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">delete</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ count($columns) + 1 }}" class="px-5 py-12 text-center text-sm text-on-surface-muted">
                                {{ $search !== '' ? 'Tidak ada data yang cocok dengan pencarian.' : 'Belum ada data pada modul ini.' }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($records->hasPages())
            <div class="border-t border-outline-variant/60 px-4 py-3">
                {{ $records->links() }}
            </div>
        @endif
    </div>
@endsection
