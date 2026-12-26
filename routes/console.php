<?php

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\URL;

// Run php artisan enquiries:list on the private server to see the newest 25 requests.
// There is deliberately no public URL for visitor details.
Artisan::command('enquiries:list', function () {
    $requests = DB::table('enquiries')->orderByDesc('id')->limit(25)->get();
    if ($requests->isEmpty()) {
        $this->info('No enquiries received yet.');
        return;
    }

    // Strip terminal control characters before printing user-submitted text.
    foreach ($requests as $request) {
        $line = implode(' | ', (array) $request);
        $this->output->writeln(preg_replace('/[[:cntrl:]]/', ' ', $line), 1);
    }
})->purpose('Read the 25 most recent contact messages');

// Makes a plain HTML copy of the site in docs/ for GitHub Pages. The form there opens WhatsApp.
// Run it again after changing the menu, photos or design.
Artisan::command('site:demo {--url=https://karandeep-singh003.github.io/momojunction}', function () {
    $base = rtrim($this->option('url'), '/');
    config(['restaurant.static' => true, 'session.driver' => 'array']);
    URL::forceRootUrl($base);
    URL::forceScheme('https');

    $out = base_path('docs');
    File::ensureDirectoryExists($out);
    foreach (['css', 'js', 'fonts', 'images'] as $folder) {
        File::copyDirectory(public_path($folder), $out.'/'.$folder);
    }

    // Links and files become relative, so the copy works on github.io and on your own domain.
    $relative = function (string $html) use ($base) {
        return preg_replace_callback('~(<(?!link rel="canonical")[^>]*?\s)(href|src|data-photo)="'.preg_quote($base, '~').'(/?[^"]*)"~', function ($m) {
            $path = ltrim($m[3], '/');
            $path = match (true) {
                $path === '' || $path[0] === '#' => 'index.html'.$path,
                default => preg_replace('~^(contact|privacy)(?=$|[?#])~', '$1.html', $path),
            };

            return $m[1].$m[2].'="'.$path.'"';
        }, $html);
    };

    $kernel = app(Illuminate\Contracts\Http\Kernel::class);
    foreach (['/' => 'index', '/contact' => 'contact', '/privacy' => 'privacy', '/not-found' => '404'] as $path => $file) {
        $response = $kernel->handle(Illuminate\Http\Request::create($base === '' ? $path : 'https://'.parse_url($base, PHP_URL_HOST).$path));
        if (! in_array($response->getStatusCode(), [200, 404], true)) {
            $this->error("$path did not open. Check storage/logs.");

            return 1;
        }
        File::put("$out/$file.html", $relative($response->getContent()));
    }
    // Tells GitHub to publish the files exactly as they are.
    File::put($out.'/.nojekyll', '');
    $this->info('Demo ready in the docs folder.');
})->purpose('Build the free HTML demo for GitHub Pages');
