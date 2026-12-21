<?php

namespace App\Console;

use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
    protected $commands = [
        // We can leave this empty if we are using the commands() method
        // Or keep the command classes here as well for redundancy
    ];

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__ . '/Commands');

        // Let's add the command classes directly here as well to be sure
        $this->load(base_path('app/Console/Commands'));


        require base_path('routes/console.php');
    }
}
