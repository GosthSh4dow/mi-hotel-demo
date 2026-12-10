<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

class ResetDemo extends Command
{
    protected $signature = 'demo:reset {--force : No pedir confirmación}';

    protected $description = 'Reinicia los datos del demo público (migrate fresh + seed)';

    public function handle(): int
    {
        if (! $this->option('force') && ! $this->confirm('Se borrarán los datos actuales del demo. ¿Continuar?')) {
            return self::FAILURE;
        }

        Artisan::call('migrate:fresh', ['--force' => true, '--seed' => true]);
        $this->info('Demo reiniciado: ' . trim(Artisan::output()));

        return self::SUCCESS;
    }
}
