<?php

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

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