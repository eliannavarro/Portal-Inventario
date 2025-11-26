<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Google\Client;

class GoogleTokenCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'google:token';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generar un refresh_token de Google Drive con OAuth';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $credentialsPath = base_path('credentials.json'); // tu JSON descargado de Google
        if (!file_exists($credentialsPath)) {
            $this->error("No se encontró el archivo credentials.json en la raíz del proyecto.");
            return 1;
        }

        $client = new Client();
        $client->setAuthConfig($credentialsPath);
        $client->setAccessType('offline'); // Necesario para refresh_token
        $client->setPrompt('consent');     // Fuerza a Google a devolver refresh_token
        $client->addScope(\Google\Service\Drive::DRIVE);

        // Paso 1: Generar link
        $authUrl = $client->createAuthUrl();
        $this->info("👉 Abre este enlace en tu navegador y autoriza el acceso:");
        $this->line($authUrl);

        // Paso 2: Pegar el código
        $authCode = $this->ask('Pega aquí el código de autorización');

        // Paso 3: Intercambiar por tokens
        $accessToken = $client->fetchAccessTokenWithAuthCode($authCode);

        if (isset($accessToken['refresh_token'])) {
            $this->info("✅ REFRESH TOKEN generado correctamente:");
            $this->line($accessToken['refresh_token']);
        } else {
            $this->error("⚠️ No se recibió refresh_token.");
            $this->line("Prueba a revocar permisos anteriores aquí:");
            $this->line("https://myaccount.google.com/permissions");
        }

        return 0;
    }
}
