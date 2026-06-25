<?php

namespace App;

class Plugin
{
    public function boot(): void
    {
        add_action('init', [$this, 'init']);
    }

    public function init(): void
    {
        // Your app starts here
    }
}