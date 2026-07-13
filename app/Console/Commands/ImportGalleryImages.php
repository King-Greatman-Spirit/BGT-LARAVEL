<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Gallery\GalleryItem;

class ImportGalleryImages extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:import-gallery-images';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Imports existing gallery images into the database sequentially.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info("Clearing existing gallery items to avoid duplicates...");
        GalleryItem::query()->delete();

        $map = [
            'sites_visits' => 'Site Visits & Field Operations',
            'conferences' => 'BGT Executives at Conferences',
            'base_visits' => 'BGT Base Visit Highlights',
            'industry_awards' => 'Industry Awards & Recognitions',
            'celebrating_excellence' => 'Celebrating Our Excellence',
            'celebrating_distinction' => 'Celebrating Distinction',
        ];

        $basePath = storage_path('app/public/gallery');

        foreach ($map as $folder => $eventType) {
            $dirPath = $basePath . '/' . $folder;
            if (is_dir($dirPath)) {
                $files = array_diff(scandir($dirPath), ['.', '..']);
                
                // Sort to keep consistent ordering
                sort($files);

                $counter = 1;
                foreach ($files as $file) {
                    $filePath = $dirPath . '/' . $file;
                    if (is_file($filePath)) {
                        $dbPath = 'gallery/' . $folder . '/' . $file;
                        
                        $title = $eventType . ' ' . $counter;
                        
                        GalleryItem::create([
                            'title' => $title,
                            'event_type' => $eventType,
                            'date' => now(),
                            'image' => $dbPath,
                        ]);
                        
                        $this->line("Inserted: $title ($dbPath)");
                        $counter++;
                    }
                }
            }
        }

        $this->info("All gallery images imported successfully!");
    }
}
