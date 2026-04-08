<?php

namespace App\Filament\Resources;

use App\Filament\Resources\OrderResource\Pages;
use App\Models\Order;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Infolists;
use Filament\Infolists\Infolist;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-bag';

    protected static ?string $navigationLabel = 'الطلبات';

    protected static ?string $pluralLabel = 'الطلبات';

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('order_number')
                    ->label('رقم الطلب')
                    ->searchable(),

                Tables\Columns\TextColumn::make('user.name')
                    ->label('المستخدم')
                    ->searchable(),

                Tables\Columns\TextColumn::make('total')
                    ->label('المبلغ')
                    ->money('sar'),

                Tables\Columns\TextColumn::make('status')
                    ->label('الحالة')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'paid' => 'success',
                        'cancelled' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'pending' => 'معلق',
                        'paid' => 'مدفوع',
                        'cancelled' => 'ملغي',
                        default => $state,
                    }),

                Tables\Columns\TextColumn::make('payment_method')
                    ->label('طريقة الدفع')
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'vodafone_cash' => 'فودافون كاش',
                        'cash' => 'نقدي',
                        default => $state,
                    }),

                Tables\Columns\ImageColumn::make('payment_receipt')
                    ->label('الإيصال')
                    ->disk('public'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('التاريخ')
                    ->dateTime('Y-m-d')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('الحالة')
                    ->options([
                        'pending' => 'معلق',
                        'paid' => 'مدفوع',
                        'cancelled' => 'ملغي',
                    ]),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\Action::make('approve')
                    ->label('تأكيد الدفع')
                    ->icon('heroicon-o-check')
                    ->color('success')
                    ->action(function (Order $record) {
                        $record->update([
                            'status' => 'paid',
                            'payment_status' => 'verified'
                        ]);
                    })
                    ->visible(fn (Order $record): bool =>
                        $record->status === 'pending' && $record->payment_receipt
                    ),
            ])
            ->bulkActions([]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('معلومات الطلب')
                    ->schema([
                        Infolists\Components\TextEntry::make('order_number')->label('رقم الطلب'),
                        Infolists\Components\TextEntry::make('user.name')->label('المستخدم'),
                        Infolists\Components\TextEntry::make('total')->label('المبلغ')->money('sar'),
                        Infolists\Components\TextEntry::make('status')->label('الحالة')
                            ->badge()
                            ->color(fn (string $state): string => match ($state) {
                                'pending' => 'warning',
                                'paid' => 'success',
                                'cancelled' => 'danger',
                                default => 'gray',
                            }),
                        Infolists\Components\TextEntry::make('payment_method')->label('طريقة الدفع'),
                        Infolists\Components\ImageEntry::make('payment_receipt')
                            ->label('الإيصال')
                            ->disk('public'),
                        Infolists\Components\TextEntry::make('notes')->label('ملاحظات'),
                    ])->columns(2),

                Infolists\Components\Section::make('عناصر الطلب')
                    ->schema([
                        Infolists\Components\RepeatableEntry::make('items')
                            ->schema([
                                Infolists\Components\TextEntry::make('item_type')->label('النوع'),
                                Infolists\Components\TextEntry::make('quantity')->label('الكمية'),
                                Infolists\Components\TextEntry::make('price')->label('السعر')->money('sar'),
                            ])->columns(3),
                    ]),
            ]);
    }

   public static function getPages(): array
{
    return [
        'index' => Pages\ListOrders::route('/'),
        'create' => Pages\CreateOrder::route('/create'),
        'view' => Pages\ViewOrder::route('/{record}'),
        'edit' => Pages\EditOrder::route('/{record}/edit'),
    ];
}
}
