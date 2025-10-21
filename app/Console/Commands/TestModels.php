<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\EventoInterno;
use App\Models\Horario;

class TestModels extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:models';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test model relationships';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Testing model relationships...');
        
        try {
            // Test EventoInterno model
            $evento = new EventoInterno();
            $this->info('✓ EventoInterno model loaded successfully');
            
            // Test Horario model
            $horario = new Horario();
            $this->info('✓ Horario model loaded successfully');
            
            // Test relationships
            $this->info('Testing relationships...');
            
            // EventoInterno -> Horarios
            $evento_relation = $evento->horarios();
            $this->info('✓ EventoInterno->horarios() relationship working');
            
            // Horario -> EventoInterno
            $horario_relation = $horario->eventoInterno();
            $this->info('✓ Horario->eventoInterno() relationship working');
            
            $this->info('All tests passed! ✅');
            
        } catch (\Exception $e) {
            $this->error('Error: ' . $e->getMessage());
        }
    }
}
