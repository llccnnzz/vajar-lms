<?php

namespace App\Providers;

use App\Mail\Transport\SendGridTransport;
use Illuminate\Mail\MailManager;
use Illuminate\Support\ServiceProvider;

class SendGridServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        $this->app->afterResolving(MailManager::class, function (MailManager $mailManager) {
            $mailManager->extend('sendgrid', function ($config) {
                $apiKey = $config['api_key'] ?? config('services.sendgrid.api_key');
                
                if (empty($apiKey)) {
                    throw new \InvalidArgumentException('SendGrid API key is not configured.');
                }

                return new SendGridTransport($apiKey);
            });
        });
    }
}
