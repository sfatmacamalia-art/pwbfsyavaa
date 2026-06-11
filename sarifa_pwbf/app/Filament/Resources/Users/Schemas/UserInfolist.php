<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class UserInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('name')
                    ->label('Nama Lengkap'),
                TextEntry::make('nickname')
                    ->label('Nama Panggilan'),
                TextEntry::make('email')
                    ->label('Email'),
                TextEntry::make('phone')
                    ->label('Nomor Telepon'),
                TextEntry::make('role')
                    ->label('Role'),
                TextEntry::make('created_at')
                    ->label('Tanggal Registrasi')
                    ->dateTime('d M Y H:i'),
            ]);
    }
}
