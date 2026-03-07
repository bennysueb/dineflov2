<?php

namespace App\Filament\Restaurant\Resources\IngredientResource\Widgets;

use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class LowStockIngredientWidget extends BaseWidget
{
    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                \App\Models\Ingredient::whereColumn('stock', '<=', 'min_stock_alert')
            )
            ->heading('Peringatan: Stok Bahan Baku Rendah / Habis')
            ->description('Daftar bahan baku di bawah ini sudah menyentuh atau melewati batas minimum. Segera lakukan restok ulang.')
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama Bahan')
                    ->weight('bold')
                    ->searchable(),
                Tables\Columns\TextColumn::make('stock')
                    ->label('Sisa Stok Saat Ini')
                    ->badge()
                    ->color('danger')
                    ->toggleable(isToggledHiddenByDefault: false),
                Tables\Columns\TextColumn::make('min_stock_alert')
                    ->label('Batas Minimum')
                    ->numeric()
                    ->color('warning'),
                Tables\Columns\TextColumn::make('unit')
                    ->label('Satuan')
                    ->badge()
                    ->color('gray'),
            ])
            ->actions([
                Tables\Actions\Action::make('restock')
                    ->label('Isi Ulang (Restock)')
                    ->icon('heroicon-o-plus-circle')
                    ->color('success')
                    ->url(fn (\App\Models\Ingredient $record): string => \App\Filament\Restaurant\Resources\IngredientResource::getUrl('edit', ['record' => $record])),
            ])
            ->paginated(false);
    }
}
