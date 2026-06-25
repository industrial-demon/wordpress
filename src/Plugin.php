<?php

namespace App;

use App\Hooks\InitHook;
use App\Hooks\AssetsHook;
use App\Hooks\TemplateHook;

class Plugin
{
    public function boot(): void
    {

        (new InitHook())->register();
        (new TemplateHook())->register();
        // new AssetsHook()->register();
    }
}
