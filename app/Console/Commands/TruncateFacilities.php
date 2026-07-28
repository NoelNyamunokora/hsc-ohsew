<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class TruncateFacilities extends Command
{
    protected $signature = 'db:truncate-facilities';
    protected $description = 'Empty the facilities table';

    public function handle()
    {
        DB::table('facilities')->truncate();
        $this->info('✓ Facilities table truncated successfully');
    }
}
