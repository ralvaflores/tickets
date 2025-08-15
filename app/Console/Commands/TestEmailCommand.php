<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use App\Models\User;

class TestEmailCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'mail:test {email? : Email address to send test to}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Envía un correo de prueba para verificar la configuración SMTP';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = $this->argument('email') ?? 'test@example.com';
        
        $this->info('🚀 Probando configuración de correo...');
        $this->info("📧 Enviando a: {$email}");
        
        try {
            Mail::raw('Este es un correo de prueba desde el Sistema de Tickets.', function ($message) use ($email) {
                $message->to($email)
                        ->subject('✅ Prueba de Configuración de Correo')
                        ->from(config('mail.from.address'), config('mail.from.name'));
            });
            
            $this->info('✅ Correo enviado exitosamente!');
            $this->info('📱 Si usas Mailtrap, revisa tu inbox en: https://mailtrap.io/inboxes');
            
        } catch (\Exception $e) {
            $this->error('❌ Error al enviar correo:');
            $this->error($e->getMessage());
            
            $this->info('🔧 Verifica tu configuración en .env:');
            $this->info('- MAIL_MAILER=smtp');
            $this->info('- MAIL_HOST=sandbox.smtp.mailtrap.io');
            $this->info('- MAIL_PORT=2525');
            $this->info('- MAIL_USERNAME=tu-username');
            $this->info('- MAIL_PASSWORD=tu-password');
            $this->info('- MAIL_ENCRYPTION=null');
        }
        
        return 0;
    }
}
