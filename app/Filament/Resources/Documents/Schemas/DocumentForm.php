<?php

namespace App\Filament\Resources\Documents\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class DocumentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label('Judul Dokumen')
                    ->required()
                    ->maxLength(255),
                Select::make('category')
                    ->label('Kategori')
                    ->options([
                        'surat' => 'Surat Resmi',
                        'laporan' => 'Laporan Keuangan',
                        'panduan' => 'Panduan / SOP',
                        'lainnya' => 'Lainnya',
                    ])
                    ->default('surat')
                    ->required(),
                FileUpload::make('file_path')
                    ->label('File Dokumen')
                    ->directory('documents')
                    ->required()
                    ->columnSpanFull(),
                Textarea::make('description')
                    ->label('Keterangan')
                    ->rows(3)
                    ->columnSpanFull(),
                Toggle::make('is_public')
                    ->label('Dapat Diakses Publik')
                    ->default(true),
            ]);
    }
}
