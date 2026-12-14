<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\File;
use Tests\TestCase;

class ExportStaticSiteTest extends TestCase
{
    public function test_it_exports_static_portfolio_site_with_base_url(): void
    {
        $outputDir = storage_path('framework/testing/static-export');
        File::deleteDirectory($outputDir);

        try {
            $this->artisan('portfolio:export', [
                '--output' => $outputDir,
                '--base-url' => '/portofolio',
            ])->assertExitCode(0);

            $indexFile = $outputDir.DIRECTORY_SEPARATOR.'index.html';
            $this->assertFileExists($indexFile);
            $this->assertFileExists($outputDir.DIRECTORY_SEPARATOR.'.nojekyll');
            $this->assertFileExists($outputDir.DIRECTORY_SEPARATOR.'images'.DIRECTORY_SEPARATOR.'profil.jpeg');
            $this->assertFileExists($outputDir.DIRECTORY_SEPARATOR.'images'.DIRECTORY_SEPARATOR.'project1.webp');
            $this->assertFileExists($outputDir.DIRECTORY_SEPARATOR.'images'.DIRECTORY_SEPARATOR.'project4.webp');
            $this->assertFileExists($outputDir.DIRECTORY_SEPARATOR.'build'.DIRECTORY_SEPARATOR.'manifest.json');

            $html = File::get($indexFile);
            $this->assertStringContainsString('Ananda Rizkia Wulandari', $html);
            $this->assertStringContainsString('/portofolio/images/profil.jpeg', $html);
            $this->assertStringContainsString('/portofolio/images/project1.webp', $html);
            $this->assertStringContainsString('/portofolio/build/assets/', $html);
        } finally {
            File::deleteDirectory($outputDir);
        }
    }
}
