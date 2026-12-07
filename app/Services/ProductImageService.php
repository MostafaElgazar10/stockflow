<?php

namespace App\Services;


use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Spatie\Image\Enums\Fit;
use Spatie\Image\Enums\ImageDriver;
use Spatie\Image\Image;

class ProductImageService
{
    private const DIRECTORY = 'products';
    private const THUMB_DIRECTORY = 'products/thumbs';

    public function upload(UploadedFile $file): string
    {
        $filename = Str::uuid() . '.webp';

        $disk = Storage::disk('public');

        $disk->makeDirectory(self::DIRECTORY);
        $disk->makeDirectory(self::THUMB_DIRECTORY);

        $originalPath = self::DIRECTORY . '/' . $filename;
        $thumbPath = self::THUMB_DIRECTORY . '/' . $filename;

        $source = $file->getRealPath();

        try {

            // Main Product Image
            Image::useImageDriver(ImageDriver::Gd)
                ->loadFile($source)
                ->fit(Fit::Max, 800, 800)
                ->quality(80)
                ->save($disk->path($originalPath));

            // Product Thumbnail
            Image::useImageDriver(ImageDriver::Gd)
                ->loadFile($source)
                ->fit(Fit::Max, 300, 300)
                ->quality(75)
                ->save($disk->path($thumbPath));

            return $originalPath;

        } catch (\Throwable $e) {

            // Cleanup if image processing fails
            $disk->delete($originalPath);
            $disk->delete($thumbPath);

            throw $e;
        }
    }

    public function delete(string $path): void
    {
        $disk = Storage::disk('public');

        $disk->delete($path);

        $disk->delete(
            self::THUMB_DIRECTORY . '/' . basename($path)
        );
    }
}
