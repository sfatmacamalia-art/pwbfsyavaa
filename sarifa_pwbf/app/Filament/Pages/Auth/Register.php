<?php

namespace App\Filament\Pages\Auth;

use Filament\Pages\Page;

class Register extends Page
{
    protected static string $layout = 'filament-panels::components.layout.simple';

    // Di sini kata 'static' dihapus agar tidak bentrok dengan core Filament v5
    protected string $view = 'filament.pages.auth.register';

    // Fungsi untuk menyembunyikan halaman dari sidebar
    public static function shouldRegisterNavigation(): bool
    {
        return false;
    }
}