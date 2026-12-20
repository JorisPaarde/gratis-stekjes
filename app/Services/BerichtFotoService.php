<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Message;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

final class BerichtFotoService
{
    public function store(UploadedFile $file): array
    {
        $mime = $file->isValid() ? (new \finfo(FILEINFO_MIME_TYPE))->file($file->getPathname()) : false;
        $extensions = [
            'image/jpeg' => ['jpg', 'jpeg'],
            'image/png' => ['png'],
            'image/webp' => ['webp'],
            'image/gif' => ['gif'],
        ];
        if (! in_array(strtolower($file->getClientOriginalExtension()), $extensions[$mime] ?? [], true)) {
            throw new RuntimeException('Kies een geldige JPEG-, PNG-, WebP- of GIF-afbeelding.');
        }

        $processed = app(ImageProcessor::class)->processUpload(
            $file, (int) config('stekjes.bericht_fotos.max_bytes', 8 * 1024 * 1024),
            10000, 1600, 400,
        );
        $name = Str::random(40);
        $paths = [$name.'.'.$processed['extension'], $name.'-thumb.'.$processed['extension']];
        $disk = Storage::disk('bericht_fotos');
        try {
            if (! $disk->put($paths[0], $processed['full']) || ! $disk->put($paths[1], $processed['thumb'])) {
                throw new RuntimeException('Foto opslaan mislukt. Probeer het opnieuw.');
            }
        } catch (Throwable $e) {
            $disk->delete($paths);
            throw $e;
        }

        return [
            'image_disk' => 'bericht_fotos',
            'image_path' => $paths[0],
            'image_thumb_path' => $paths[1],
            'image_mime' => $processed['mime'],
            'image_width' => $processed['width'],
            'image_height' => $processed['height'],
            'image_bytes' => $processed['bytes'],
        ];
    }

    /** Alleen echte bestanden binnen de privémap; ook symlinks mogen er niet buiten wijzen. */
    public function path(?string $path): ?string
    {
        if (! $path || str_contains($path, "\0") || str_contains($path, '\\') || str_starts_with($path, '/') || in_array('..', explode('/', $path), true)) {
            return null;
        }
        $disk = Storage::disk('bericht_fotos');
        $root = realpath($disk->path(''));
        $resolved = realpath($disk->path($path));

        return $root !== false && $resolved !== false && is_file($resolved)
            && str_starts_with($resolved, $root.DIRECTORY_SEPARATOR) ? $resolved : null;
    }

    public function delete(Message $message): void
    {
        if ($message->image_disk !== 'bericht_fotos') {
            return;
        }
        foreach ([$message->image_path, $message->image_thumb_path] as $path) {
            if ($this->path($path) !== null) {
                Storage::disk('bericht_fotos')->delete($path);
            }
        }
    }
}
