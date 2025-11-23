<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use ShurjopayPlugin\Shurjopay;
use ShurjopayPlugin\ShurjopayConfig;
use Illuminate\Support\Facades\Log;

class ShurjopayProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->singleton(Shurjopay::class, function ($app) {
            $config = $this->getShurjopayConfig();
            
            // Log configuration for debugging
            Log::info('Shurjopay Config Loaded', [
                'username' => $config->username,
                'api_endpoint' => $config->api_endpoint,
                'callback_url' => $config->callback_url,
                'log_path' => $config->log_path
            ]);
            
            return new Shurjopay($config);
        });
    }

    private function getShurjopayConfig(): ShurjopayConfig
    {
        $conf = new ShurjopayConfig();
        $conf->username = env('SP_USERNAME');
        $conf->password = env('SP_PASSWORD');
        $conf->api_endpoint = env('SHURJOPAY_API');
        $conf->callback_url = env('SP_CALLBACK');
        $conf->log_path = env('SP_LOG_LOCATION');
        $conf->order_prefix = env('SP_PREFIX');
        $conf->ssl_verifypeer = env('CURLOPT_SSL_VERIFYPEER', 1); // Default to 1
        
        return $conf;
    }

    public function boot()
    {
        //
    }
}