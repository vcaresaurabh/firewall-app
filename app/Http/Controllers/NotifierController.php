<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use RuntimeException;
use ZipArchive;

/**
 * /notifier/download: the Network Firewall Notifier Chrome extension as a zip, for the manual install shown in the
 * dashboard's "Set up alerts" card (WEBPUSH_EXTENSION_OFFER=manual) and in the admin panel.
 * Visitors normally install it from the Chrome Web Store instead (WEBPUSH_EXTENSION_OFFER=store).
 */
class NotifierController extends Controller
{
    public function download(Request $request)
    {
        $isAdmin = \App\Http\Middleware\PushAdmin::signedIn($request);
        if (config('webpush.extension.offer') !== 'manual' && ! $isAdmin) {
            abort(404);
        }

        $source = base_path('chrome-extension');
        $manifest = json_decode((string) @file_get_contents($source.'/manifest.json'), true);
        if (! is_array($manifest)) {
            abort(404);
        }

        // Rebuilt whenever any extension file changes
        $files = $this->files($source);
        $stamp = substr(sha1(implode('|', array_map(fn ($f) => $f.':'.filemtime($source.'/'.$f).':'.filesize($source.'/'.$f), $files))), 0, 10);
        $dir = storage_path('app/notifier');
        $zipPath = "{$dir}/network-firewall-{$manifest['version']}-{$stamp}.zip";

        if (! is_file($zipPath)) {
            if (! class_exists(ZipArchive::class)) {
                throw new RuntimeException('PHP zip extension is required to build the Notifier download.');
            }
            @mkdir($dir, 0775, true);
            $zip = new ZipArchive();
            $zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE);
            foreach ($files as $f) {
                // One top folder, so "Extract All" gives a folder to pick in "Load unpacked"
                $zip->addFile($source.'/'.$f, 'network-firewall/'.$f);
            }
            $zip->close();
        }

        return response()->download($zipPath, 'network-firewall.zip', [
            'Content-Type' => 'application/zip',
            'Cache-Control' => 'no-store',
        ]);
    }

    /** @return string[] paths relative to $root (README excluded: the card shows the steps) */
    private function files(string $root): array
    {
        $out = [];
        $it = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($root, \FilesystemIterator::SKIP_DOTS));
        foreach ($it as $file) {
            $rel = str_replace('\\', '/', substr($file->getPathname(), strlen($root) + 1));
            if ($file->isFile() && $rel !== 'README.md') {
                $out[] = $rel;
            }
        }
        sort($out);

        return $out;
    }
}
