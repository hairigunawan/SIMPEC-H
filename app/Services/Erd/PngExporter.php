<?php

namespace App\Services\Erd;

use RuntimeException;
use Symfony\Component\Process\Process;

class PngExporter
{
    public function export(string $svgPath, string $pngPath, float $scale = 2.2): array
    {
        $browser = $this->findBrowser();
        $svg = (string) file_get_contents($svgPath);
        if (! preg_match('/<svg[^>]*width="([0-9.]+)"[^>]*height="([0-9.]+)"/', $svg, $matches)) {
            throw new RuntimeException('Atribut ukuran SVG tidak ditemukan.');
        }
        $sourceWidth = (float) $matches[1];
        $sourceHeight = (float) $matches[2];
        $scaledWidth = (int) round($sourceWidth * $scale);
        $scaledHeight = (int) round($sourceHeight * $scale);

        $svgScaled = preg_replace(
            '/width="[0-9.]+"\s+height="[0-9.]+"/',
            'width="'.$scaledWidth.'" height="'.$scaledHeight.'"',
            $svg,
            1
        );
        if ($svgScaled === null) {
            throw new RuntimeException('Gagal menyesuaikan ukuran SVG.');
        }

        $tempDir = sys_get_temp_dir().DIRECTORY_SEPARATOR.'simpec-erd-'.bin2hex(random_bytes(6));
        if (! mkdir($tempDir, 0775, true) && ! is_dir($tempDir)) {
            throw new RuntimeException("Tidak dapat membuat folder sementara: {$tempDir}");
        }
        $htmlPath = $tempDir.DIRECTORY_SEPARATOR.'render.html';
        $profileDir = $tempDir.DIRECTORY_SEPARATOR.'profile';
        mkdir($profileDir, 0775, true);

        $html = '<!doctype html><html><head><meta charset="utf-8"><style>html,body{margin:0;padding:0;background:#ffffff;overflow:hidden}svg{display:block}</style></head><body>'.$svgScaled.'</body></html>';
        file_put_contents($htmlPath, $html);

        $targetDir = dirname($pngPath);
        if (! is_dir($targetDir)) {
            mkdir($targetDir, 0775, true);
        }

        $url = 'file:///'.str_replace('\\', '/', $htmlPath);
        $command = [
            $browser,
            '--headless=new',
            '--disable-gpu',
            '--hide-scrollbars',
            '--no-first-run',
            '--no-default-browser-check',
            '--disable-extensions',
            '--user-data-dir='.$profileDir,
            '--window-size='.$scaledWidth.','.$scaledHeight,
            '--screenshot='.$pngPath,
            '--default-background-color=ffffffff',
            $url,
        ];
        $process = new Process($command, base_path());
        $process->setTimeout(300);
        $process->run();

        $this->deleteDirectory($tempDir);

        if (! $process->isSuccessful()) {
            throw new RuntimeException('Render PNG gagal: '.trim($process->getErrorOutput().' '.$process->getOutput()));
        }
        if (! is_file($pngPath)) {
            throw new RuntimeException('Browser tidak menghasilkan berkas PNG: '.$pngPath);
        }
        $info = getimagesize($pngPath);
        if ($info === false) {
            throw new RuntimeException('Berkas PNG tidak valid: '.$pngPath);
        }

        return [
            'width' => $info[0],
            'height' => $info[1],
            'scale' => $scale,
            'browser' => basename($browser),
            'bytes' => filesize($pngPath),
        ];
    }

    private function findBrowser(): string
    {
        $candidates = [];
        $env = getenv('ERD_BROWSER_PATH') ?: getenv('CHROME_PATH');
        if (is_string($env) && $env !== '') {
            $candidates[] = $env;
        }
        $candidates = array_merge($candidates, [
            'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe',
            'C:\\Program Files (x86)\\Google\\Chrome\\Application\\chrome.exe',
            'C:\\Program Files\\Microsoft\\Edge\\Application\\msedge.exe',
            'C:\\Program Files (x86)\\Microsoft\\Edge\\Application\\msedge.exe',
        ]);
        foreach ($candidates as $candidate) {
            if (is_file($candidate)) {
                return $candidate;
            }
        }

        throw new RuntimeException('Chrome/Edge headless tidak ditemukan; set ERD_BROWSER_PATH atau CHROME_PATH.');
    }

    private function deleteDirectory(string $dir): void
    {
        if (! is_dir($dir)) {
            return;
        }
        $items = scandir($dir) ?: [];
        foreach ($items as $item) {
            if ($item === '.' || $item === '..') {
                continue;
            }
            $path = $dir.DIRECTORY_SEPARATOR.$item;
            if (is_dir($path)) {
                $this->deleteDirectory($path);
            } else {
                @unlink($path);
            }
        }
        @rmdir($dir);
    }
}
