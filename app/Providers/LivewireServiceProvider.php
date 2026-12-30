<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

/**
 * No longer registered. The config cached on the server still names it until the next
 * config:cache, so the file has to survive one deployment and can be deleted after that.
 */
class LivewireServiceProvider extends ServiceProvider
{
    public function register()
    {
        $assetUrl = url('');
        config(['livewire.asset_url' => $assetUrl]);
    }
}