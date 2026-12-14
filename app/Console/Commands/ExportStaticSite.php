<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Symfony\Component\HttpFoundation\Response;

class ExportStaticSite extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'portfolio:export
                            {--output=dist : Output directory for the static site}
                            {--base-url= : Base URL or path prefix for assets (e.g. /portofolio)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Export the portfolio page and its public assets as a static site for GitHub Pages';

    /**
     * Execute the console command.
     */
    public function handle(Kernel $kernel): int
    {
        $outputPath = $this->resolveOutputPath((string) $this->option('output'));
        $baseUrl = rtrim((string) $this->option('base-url'), '/');

        // Ensure rendering never requires a database connection on CI.
        config([
            'session.driver' => 'array',
            'cache.default' => 'array',
        ]);

        if ($baseUrl !== '') {
            config([
                'app.asset_url' => $baseUrl,
            ]);
        }

        $request = Request::create('/', 'GET');
        $response = $kernel->handle($request);

        if ($response->getStatusCode() !== Response::HTTP_OK) {
            $this->error("Failed to render portfolio page (HTTP {$response->getStatusCode()}).");

            return self::FAILURE;
        }

        $html = $response->getContent();
        if (! is_string($html) || $html === '') {
            $this->error('Rendered portfolio HTML is empty.');

            return self::FAILURE;
        }

        File::deleteDirectory($outputPath);
        File::ensureDirectoryExists($outputPath);

        File::put($outputPath.DIRECTORY_SEPARATOR.'index.html', $html);
        File::put($outputPath.DIRECTORY_SEPARATOR.'.nojekyll', '');

        $this->copyPublicAssets($outputPath);

        $this->info("Static site exported to: {$outputPath}");

        return self::SUCCESS;
    }

    private function resolveOutputPath(string $output): string
    {
        $trimmed = trim($output);
        if ($trimmed === '') {
            return base_path('dist');
        }

        if (str_starts_with($trimmed, '/') || preg_match('/^[A-Za-z]:[\\\\\/]/', $trimmed) === 1) {
            return $trimmed;
        }

        return base_path($trimmed);
    }

    private function copyPublicAssets(string $outputPath): void
    {
        foreach (['build', 'images'] as $directory) {
            $source = public_path($directory);
            if (File::isDirectory($source)) {
                File::copyDirectory($source, $outputPath.DIRECTORY_SEPARATOR.$directory);
            }
        }

        foreach (['favicon.ico', 'robots.txt'] as $file) {
            $source = public_path($file);
            if (File::isFile($source)) {
                File::copy($source, $outputPath.DIRECTORY_SEPARATOR.$file);
            }
        }
    }
}
