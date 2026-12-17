<?php

namespace App\Filament\Admin\Resources\RatingResource\Pages;

use App\Filament\Admin\Resources\RatingResource;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListRatings extends ListRecords
{
    protected static string $resource = RatingResource::class;

    public function getTabs(): array
    {
        $unrepliedCount = \App\Models\Rating::where('is_published', true)
            ->where(fn (Builder $q) => $q->whereNull('admin_reply')->orWhere('admin_reply', ''))
            ->count();

        return [
            'semua' => Tab::make('Semua Ulasan'),
            'belum_dibalas' => Tab::make('Belum Dibalas')
                ->badge($unrepliedCount > 0 ? $unrepliedCount : null)
                ->badgeColor('warning')
                ->modifyQueryUsing(fn (Builder $query) => $query->where(fn (Builder $q) => $q->whereNull('admin_reply')->orWhere('admin_reply', ''))),
            'sudah_dibalas' => Tab::make('Sudah Dibalas')
                ->modifyQueryUsing(fn (Builder $query) => $query->whereNotNull('admin_reply')->where('admin_reply', '!=', '')),
            'disembunyikan' => Tab::make('Disembunyikan (Spam)')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('is_published', false)),
        ];
    }
}
