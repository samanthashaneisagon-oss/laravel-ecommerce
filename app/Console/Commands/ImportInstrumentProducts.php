<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ImportInstrumentProducts extends Command
{
    protected $signature = 'instruments:import';

    protected $description = 'Import musical instrument products from public/image';

    public function handle()
    {
        $imageDirectory = public_path('image');

        if (!File::isDirectory($imageDirectory)) {
            $this->error('The public/image folder was not found.');
            return self::FAILURE;
        }

        $files = collect(File::files($imageDirectory))
            ->filter(function ($file) {
                return in_array(
                    strtolower($file->getExtension()),
                    ['jpg', 'jpeg', 'png', 'webp', 'avif']
                );
            })
            ->sortBy(fn ($file) => $file->getFilename())
            ->values();

        if ($files->isEmpty()) {
            $this->error('No image files were found.');
            return self::FAILURE;
        }

        $categories = Category::pluck('id', 'name');

        $categoryNames = [
            'Guitars',
            'Keyboards & Pianos',
            'Drums & Percussion',
            'String Instruments',
            'Wind Instruments',
            'Audio Equipment & Accessories',
        ];

        foreach ($categoryNames as $categoryName) {
            if (!$categories->has($categoryName)) {
                $this->error("Missing category: {$categoryName}");
                return self::FAILURE;
            }
        }

        $created = 0;
        $skipped = 0;

        foreach ($files as $file) {
            $filename = $file->getFilename();

            $name = $this->cleanProductName(
                pathinfo($filename, PATHINFO_FILENAME)
            );

            $categoryName = $this->getCategory($name);
            $categoryId = $categories[$categoryName];

            $slug = Str::slug($name . '-' . $filename);

            $product = Product::firstOrCreate(
                ['slug' => $slug],
                [
                    'category_id' => $categoryId,
                    'name' => $name,
                    'description' => "Discover the {$name}. A quality musical instrument or accessory for musicians, students, and music enthusiasts.",
                    'price' => $this->getPrice($name),
                    'stock' => 5 + (crc32($filename) % 21),
                    'image' => 'image/' . $filename,
                    'is_active' => true,
                ]
            );

            if ($product->wasRecentlyCreated) {
                $created++;
            } else {
                $skipped++;
            }
        }

        $this->newLine();
        $this->info('Import completed!');
        $this->info("New products added: {$created}");
        $this->info("Existing products skipped: {$skipped}");
        $this->info("Images checked: {$files->count()}");

        return self::SUCCESS;
    }

    private function cleanProductName(string $name): string
    {
        $name = preg_replace(
            '/^\d{2}(?=\d{2}-(?:Key|String))/i',
            '',
            $name
        );

        $name = preg_replace('/^\d{1,3}(?=[A-Za-z])/', '', $name);

        return trim($name);
    }

    private function getCategory(string $name): string
    {
        $name = strtolower($name);

        if (preg_match(
            '/microphone|amplifier|speaker|mixer|audio interface|headphones|monitor|guitar stand|keyboard stand|capo|string set|instrument cable|hard case/',
            $name
        )) {
            return 'Audio Equipment & Accessories';
        }

        if (preg_match('/guitar|ukulele/', $name)) {
            return 'Guitars';
        }

        if (preg_match('/keyboard|piano|synthesizer|midi/', $name)) {
            return 'Keyboards & Pianos';
        }

        if (preg_match(
            '/drum|cymbal|tambourine|cajon|djembe|bongo|conga|cowbell|triangle|rainstick|kulintang/',
            $name
        )) {
            return 'Drums & Percussion';
        }

        if (preg_match(
            '/flute|recorder|clarinet|trumpet|saxophone|trombone|horn|harmonica|ocarina|melodica|tongali/',
            $name
        )) {
            return 'Wind Instruments';
        }

        return 'String Instruments';
    }

    private function getPrice(string $name): int
    {
        $name = strtolower($name);

        if (str_contains($name, 'wireless microphone')) return 6500;
        if (str_contains($name, 'condenser microphone')) return 5500;
        if (str_contains($name, 'microphone')) return 2500;
        if (str_contains($name, 'pa speaker')) return 18000;
        if (str_contains($name, 'monitor speaker')) return 9500;
        if (str_contains($name, 'speaker')) return 8500;
        if (str_contains($name, '12-channel') || str_contains($name, 'mg12')) return 18500;
        if (str_contains($name, 'mixer')) return 6500;
        if (str_contains($name, 'audio interface')) return 6500;
        if (str_contains($name, 'headphones')) return 2800;
        if (str_contains($name, 'amplifier')) return 7500;
        if (str_contains($name, 'hard case')) return 2500;
        if (str_contains($name, 'stand')) return 1200;
        if (str_contains($name, 'capo')) return 350;
        if (str_contains($name, 'string set')) return 650;
        if (str_contains($name, 'cable')) return 500;

        if (str_contains($name, 'starter package')) return 9500;
        if (str_contains($name, 'electric bass')) return 11500;
        if (str_contains($name, 'electric guitar')) return 12500;
        if (str_contains($name, 'semi-acoustic')) return 8500;
        if (str_contains($name, 'acoustic guitar with pickup')) return 8500;
        if (str_contains($name, '12-string')) return 7500;
        if (str_contains($name, 'classical')) return 4500;
        if (str_contains($name, 'acoustic guitar')) return 5500;
        if (str_contains($name, 'ukulele')) return 1800;

        if (str_contains($name, 'digital grand')) return 125000;
        if (str_contains($name, 'digital piano')) return 28000;
        if (str_contains($name, 'synthesizer')) return 18000;
        if (str_contains($name, 'midi keyboard')) return 6500;
        if (str_contains($name, 'keyboard stand')) return 2500;
        if (str_contains($name, 'professional keyboard')) return 18000;
        if (str_contains($name, 'keyboard')) return 8500;

        if (str_contains($name, 'professional 5-piece')) return 32000;
        if (str_contains($name, 'acoustic drum set')) return 22000;
        if (str_contains($name, 'electronic drum set')) return 28000;
        if (str_contains($name, 'digital drum')) return 8500;
        if (str_contains($name, 'cymbal set')) return 6500;
        if (str_contains($name, 'crash cymbal')) return 2500;
        if (str_contains($name, 'hi-hat')) return 4500;
        if (str_contains($name, 'snare drum')) return 5500;
        if (str_contains($name, 'bass drum')) return 6500;
        if (str_contains($name, 'floor tom')) return 4500;
        if (str_contains($name, 'cajon')) return 2800;
        if (str_contains($name, 'djembe')) return 3500;
        if (str_contains($name, 'conga')) return 6500;
        if (str_contains($name, 'bongo')) return 2800;
        if (str_contains($name, 'practice pad')) return 1200;
        if (str_contains($name, 'drum pad')) return 4500;
        if (str_contains($name, 'drumsticks')) return 350;
        if (str_contains($name, 'tambourine')) return 650;
        if (str_contains($name, 'cowbell')) return 450;
        if (str_contains($name, 'triangle')) return 350;
        if (str_contains($name, 'rainstick')) return 850;
        if (str_contains($name, 'kulintang')) return 12000;

        if (str_contains($name, 'professional concert flute')) return 28000;
        if (str_contains($name, 'student flute')) return 6500;
        if (str_contains($name, 'saxophone')) return 22000;
        if (str_contains($name, 'professional trumpet')) return 16000;
        if (str_contains($name, 'trumpet')) return 9500;
        if (str_contains($name, 'clarinet')) return 12000;
        if (str_contains($name, 'trombone')) return 15000;
        if (str_contains($name, 'french horn')) return 35000;
        if (str_contains($name, 'recorder')) return 350;
        if (str_contains($name, 'harmonica')) return 750;
        if (str_contains($name, 'ocarina')) return 1200;
        if (str_contains($name, 'melodica')) return 1200;
        if (str_contains($name, 'bamboo flute')) return 850;
        if (str_contains($name, 'tongali')) return 650;

        if (str_contains($name, 'professional violin')) return 18000;
        if (str_contains($name, 'student violin')) return 5500;
        if (str_contains($name, 'viola')) return 9500;
        if (str_contains($name, 'cello')) return 28000;
        if (str_contains($name, 'double bass')) return 48000;
        if (str_contains($name, 'harp')) return 65000;
        if (str_contains($name, 'bandurria')) return 4500;
        if (str_contains($name, 'octavina')) return 4500;
        if (str_contains($name, 'rondalla')) return 5500;
        if (str_contains($name, 'kalimba')) return 850;
        if (str_contains($name, 'jaw harp')) return 450;

        return 2500;
    }
}
