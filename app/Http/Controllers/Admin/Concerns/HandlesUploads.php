<?php

namespace App\Http\Controllers\Admin\Concerns;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

trait HandlesUploads
{
    /**
     * Simpan berkas baru ke disk dari konfigurasi dan hapus berkas lama bila diganti.
     *
     * @param  list<string>  $uploadFields
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function syncUploads(Request $request, ?Model $record, array $data, array $uploadFields): array
    {
        foreach ($uploadFields as $field) {
            if (! $request->hasFile($field)) {
                unset($data[$field]);

                continue;
            }

            /** @var UploadedFile $file */
            $file = $request->file($field);
            $previous = $record?->getAttribute($field);
            $data[$field] = $file->store(config('portal.upload_directory'), config('portal.upload_disk'));

            if (is_string($previous) && $previous !== $data[$field]) {
                $this->deleteUploadedFile($previous);
            }
        }

        return $data;
    }

    /**
     * @param  list<string>  $uploadFields
     */
    protected function removeUploads(Model $record, array $uploadFields): void
    {
        foreach ($uploadFields as $field) {
            $this->deleteUploadedFile($record->getAttribute($field));
        }
    }

    protected function deleteUploadedFile(?string $path): void
    {
        if (! $path || str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, '/')) {
            return;
        }

        Storage::disk(config('portal.upload_disk'))->delete($path);
    }
}
