<?php

/**
 * Plugin Name: App
 * Description: Main site application codebase.
 * Version: 1.0.0
 * Author: Drew
 */

defined('ABSPATH') || exit;

require_once __DIR__ . '/vendor/autoload.php';

(new App\Plugin())->boot();