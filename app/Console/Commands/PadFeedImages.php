<?php

namespace App\Console\Commands;

use App\Support\GoogleShoppingFeed;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

#[Signature('catalog:pad-feed-images {--force : Rebuild copies that already exist}')]
#[Description('Center every product image under 500 px per side on a white canvas of at least 500 x 500 for Merchant Center, without upscaling it')]
class PadFeedImages extends Command
{
    public function handle(): int
    {
        $sourceRoot = public_path(GoogleShoppingFeed::PRODUCT_IMAGE_DIR);
        $created = 0;
        $skipped = 0;
        $failed = [];

        foreach (File::allFiles($sourceRoot) as $file) {
            $size = @getimagesize($file->getPathname());

            if ($size === false || min($size[0], $size[1]) >= GoogleShoppingFeed::MIN_IMAGE_SIDE) {
                continue;
            }

            $relative = str_replace('\\', '/', $file->getRelativePathname());
            $destination = public_path(GoogleShoppingFeed::paddedImagePath($relative));

            if (is_file($destination) && ! $this->option('force')) {
                $skipped++;

                continue;
            }

            if ($this->pad($file->getPathname(), $destination, $size[0], $size[1])) {
                $created++;
            } else {
                $failed[] = $relative;
            }
        }

        $this->info("Created: {$created}  Skipped (already on disk): {$skipped}  Failed: ".count($failed));

        foreach ($failed as $relative) {
            $this->warn("  Failed: {$relative}");
        }

        return self::SUCCESS;
    }

    private function pad(string $source, string $destination, int $width, int $height): bool
    {
        $image = @imagecreatefromstring((string) file_get_contents($source));

        if ($image === false) {
            return false;
        }

        $canvasWidth = max($width, GoogleShoppingFeed::MIN_IMAGE_SIDE);
        $canvasHeight = max($height, GoogleShoppingFeed::MIN_IMAGE_SIDE);
        $canvas = imagecreatetruecolor($canvasWidth, $canvasHeight);
        imagefill($canvas, 0, 0, imagecolorallocate($canvas, 255, 255, 255));
        imagecopy($canvas, $image, intdiv($canvasWidth - $width, 2), intdiv($canvasHeight - $height, 2), 0, 0, $width, $height);

        File::ensureDirectoryExists(dirname($destination));

        return imagejpeg($canvas, $destination, 90);
    }
}
