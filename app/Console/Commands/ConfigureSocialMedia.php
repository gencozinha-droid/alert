<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class ConfigureSocialMedia extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'social:configure';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Configure social media links for the accessibility navbar';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Configurando Redes Sociais para a Navbar de Acessibilidade');
        $this->newLine();

        $socialPlatforms = [
            'facebook' => 'Facebook',
            'instagram' => 'Instagram',
            'whatsapp' => 'WhatsApp',
            'tiktok' => 'TikTok',
            'youtube' => 'YouTube',
            'twitter' => 'Twitter',
        ];

        $envPath = base_path('.env');
        $envContent = File::exists($envPath) ? File::get($envPath) : '';

        foreach ($socialPlatforms as $platform => $name) {
            $this->info("Configurando {$name}:");
            
            // URL
            $urlKey = "SOCIAL_{$platform}_URL";
            $currentUrl = $this->getEnvValue($envContent, $urlKey);
            $url = $this->ask("URL do {$name} (atual: {$currentUrl})", $currentUrl);
            
            // Enabled
            $enabledKey = "SOCIAL_{$platform}_ENABLED";
            $currentEnabled = $this->getEnvValue($envContent, $enabledKey);
            $enabled = $this->choice("Ativar {$name}?", ['true', 'false'], $currentEnabled === 'true' ? 0 : 1);
            
            // Update env content
            $envContent = $this->updateEnvValue($envContent, $urlKey, $url);
            $envContent = $this->updateEnvValue($envContent, $enabledKey, $enabled);
            
            $this->newLine();
        }

        // Write updated env file
        if (File::exists($envPath)) {
            File::put($envPath, $envContent);
            $this->info('Arquivo .env atualizado com sucesso!');
        } else {
            $this->warn('Arquivo .env não encontrado. Crie o arquivo manualmente com as configurações acima.');
        }

        $this->newLine();
        $this->info('Configuração concluída! Execute "php artisan config:cache" para aplicar as mudanças.');
    }

    /**
     * Get environment variable value
     */
    private function getEnvValue($envContent, $key)
    {
        if (preg_match("/^{$key}=(.*)$/m", $envContent, $matches)) {
            return trim($matches[1], '"\'');
        }
        return '';
    }

    /**
     * Update environment variable value
     */
    private function updateEnvValue($envContent, $key, $value)
    {
        $pattern = "/^{$key}=.*$/m";
        $replacement = "{$key}={$value}";
        
        if (preg_match($pattern, $envContent)) {
            return preg_replace($pattern, $replacement, $envContent);
        } else {
            return $envContent . "\n{$replacement}";
        }
    }
}
