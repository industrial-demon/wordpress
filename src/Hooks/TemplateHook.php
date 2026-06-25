<?php

namespace App\Hooks;

class TemplateHook
{
    public function register(): void
    {
        add_filter('template_include', [$this, 'handle']);
    }

    public function handle(string $template): string
    {
        $mainPage = dirname(__DIR__, 2) . '\pages\Main.page.php';
        if (is_front_page()) {
            return  $mainPage;
        }

        return $template;
    }
}
