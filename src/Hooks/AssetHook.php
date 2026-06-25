<?php 
namespace App\Hooks;

class AssetsHook
{
    public function register(): void
    {
        add_action('init', [$this, 'handle']);
    }

    public function handle(): void
    {
        // Register shortcodes
        // Register post types
        // Register taxonomies
    }
}