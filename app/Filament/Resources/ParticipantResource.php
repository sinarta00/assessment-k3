<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ParticipantResource\Pages;
use App\Models\Participant;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ParticipantResource extends Resource
{
    protected static ?string $model = Participant::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    protected static ?string $navigationLabel = 'Peserta';

    protected static ?string $pluralLabel = 'Peserta';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Assessment')
                    ->schema([
                        Forms\Components\TextInput::make('session_id')
                            ->label('Session ID')
                            ->disabled(),
                        
                        Forms\Components\TextInput::make('total_score')
                            ->label('Total Skor')
                            ->numeric()
                            ->disabled(),
                        
                        Forms\Components\TextInput::make('level_result')
                            ->label('Level Hasil')
                            ->disabled(),
                    ])->columns(3),
                
                Forms\Components\Section::make('Data Peserta')
                    ->schema([
                        Forms\Components\TextInput::make('nama_lengkap')
                            ->label('Nama Lengkap')
                            ->maxLength(255),
                        
                        Forms\Components\TextInput::make('no_whatsapp')
                            ->label('No. WhatsApp')
                            ->tel()
                            ->maxLength(20),
                        
                        Forms\Components\TextInput::make('email')
                            ->label('Email')
                            ->email()
                            ->maxLength(255),
                        
                        Forms\Components\Select::make('pendidikan_terakhir')
                            ->label('Pendidikan Terakhir')
                            ->options([
                                'SMA' => 'SMA',
                                'SMK' => 'SMK',
                                'D3' => 'D3',
                                'S1' => 'S1',
                            ]),
                        
                        Forms\Components\TextInput::make('minat_karier')
                            ->label('Minat Karier')
                            ->maxLength(255),
                        
                        Forms\Components\TextInput::make('barcode_location')
                            ->label('Lokasi Akses Barcode')
                            ->maxLength(255),
                        
                        Forms\Components\Toggle::make('form_completed')
                            ->label('Form Selesai')
                            ->disabled(),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nama_lengkap')
                    ->label('Nama')
                    ->searchable()
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('email')
                    ->label('Email')
                    ->searchable(),
                
                Tables\Columns\TextColumn::make('no_whatsapp')
                    ->label('WhatsApp')
                    ->searchable(),
                
                Tables\Columns\TextColumn::make('total_score')
                    ->label('Skor')
                    ->sortable()
                    ->badge()
                    ->color(fn (string $state): string => match (true) {
                        $state >= 36 => 'success',
                        $state >= 28 => 'info',
                        $state >= 20 => 'warning',
                        default => 'danger',
                    }),
                
                Tables\Columns\TextColumn::make('pendidikan_terakhir')
                    ->label('Pendidikan')
                    ->badge(),
                
                Tables\Columns\TextColumn::make('minat_karier')
                    ->label('Minat Karier')
                    ->limit(20),
                
                Tables\Columns\TextColumn::make('barcode_location')
                    ->label('Lokasi')
                    ->limit(20),
                
                Tables\Columns\IconColumn::make('form_completed')
                    ->label('Selesai')
                    ->boolean(),
                
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Tanggal')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('pendidikan_terakhir')
                    ->label('Pendidikan')
                    ->options([
                        'SMA' => 'SMA',
                        'SMK' => 'SMK',
                        'D3' => 'D3',
                        'S1' => 'S1',
                    ]),
                
                Tables\Filters\SelectFilter::make('barcode_location')
                    ->label('Lokasi')
                    ->options([
                        'Pelita Grafia Fotocopy' => 'Pelita Grafia Fotocopy',
                        'Shakum Coffee' => 'Shakum Coffee',
                        'Fotocopy Sarjana' => 'Fotocopy Sarjana',
                    ]),
                
                Tables\Filters\TernaryFilter::make('form_completed')
                    ->label('Status Form')
                    ->boolean()
                    ->trueLabel('Selesai')
                    ->falseLabel('Belum Selesai')
                    ->native(false),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListParticipants::route('/'),
            'create' => Pages\CreateParticipant::route('/create'),
            'edit' => Pages\EditParticipant::route('/{record}/edit'),
            'view' => Pages\ViewParticipant::route('/{record}'),
        ];
    }
}