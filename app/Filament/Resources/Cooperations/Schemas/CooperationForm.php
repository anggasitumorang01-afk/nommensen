<?php

namespace App\Filament\Resources\Cooperations\Forms;

use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Schema;

class CooperationSchema
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                FileUpload::make('image')
                    ->label('Logo Kerja Sama')
                    ->image()
                    ->disk('public')
                    ->directory('cooperations')
                    ->visibility('public')
                    ->preserveFilenames()
                    ->imagePreviewHeight('150')
                    ->maxSize(2048)
                    ->required()
                    ->helperText('Upload logo mitra. Format JPG, PNG. Maksimal 2 MB.')
                    ->columnSpanFull(),
            ]);
    }
}