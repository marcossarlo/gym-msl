<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class VerifyGymPlaceholders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'gym:verify-placeholders';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Falla si los datos de demostración del gimnasio siguen en la configuración';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $found = collect(config('gym.placeholders', []))
            ->filter(fn (string $placeholder, string $key): bool => config('gym.'.$key) === $placeholder)
            ->keys()
            ->all();

        if ($found === []) {
            $this->components->info('No quedan datos de demostración en config/gym.php.');

            return self::SUCCESS;
        }

        $this->components->error('Datos de demostración sin reemplazar: '.implode(', ', $found).'.');
        $this->line('Reemplázalos en config/gym.php antes de publicar el sitio.');

        return self::FAILURE;
    }
}
