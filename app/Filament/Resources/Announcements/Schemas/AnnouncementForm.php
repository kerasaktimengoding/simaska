<?php

namespace App\Filament\Resources\Announcements\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class AnnouncementForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label('Judul Pengumuman')
                    ->required()
                    ->maxLength(255)
                    ->columnSpanFull(),
                Select::make('category')
                    ->label('Kategori')
                    ->options([
                        'umum' => 'Umum',
                        'iuran' => 'Iuran',
                        'kegiatan' => 'Kegiatan',
                        'duka' => 'Berita Duka',
                    ])
                    ->default('umum')
                    ->required(),
                DateTimePicker::make('published_at')
                    ->label('Tanggal Publikasi')
                    ->default(now()),
                Textarea::make('content')
                    ->label('Isi Pengumuman')
                    ->required()
                    ->rows(5)
                    ->columnSpanFull(),
                Toggle::make('is_published')
                    ->label('Terbitkan')
                    ->default(true),
            ]);
    }
}
