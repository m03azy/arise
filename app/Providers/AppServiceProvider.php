<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

// Polyfill for missing fileinfo extension
if (!class_exists('finfo')) {
    if (!defined('FILEINFO_NONE')) define('FILEINFO_NONE', 0);
    if (!defined('FILEINFO_MIME_TYPE')) define('FILEINFO_MIME_TYPE', 16);
    
    class finfo {
        public function __construct($flags = 0, $magic_file = null) {}
        public function file($filename, $flags = 0, $context = null) { return 'application/octet-stream'; }
        public function buffer($string, $flags = 0, $context = null) { return 'application/octet-stream'; }
        public function set_flags($flags) {}
    }

    if (!function_exists('finfo_open')) {
        function finfo_open($flags = 0, $magic_file = null) { return new finfo($flags, $magic_file); }
    }
    if (!function_exists('finfo_file')) {
        function finfo_file($finfo, $filename, $flags = 0, $context = null) { return $finfo->file($filename, $flags, $context); }
    }
    if (!function_exists('finfo_buffer')) {
        function finfo_buffer($finfo, $string, $flags = 0, $context = null) { return $finfo->buffer($string, $flags, $context); }
    }
    if (!function_exists('finfo_close')) {
        function finfo_close($finfo) { return true; }
    }
}

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
