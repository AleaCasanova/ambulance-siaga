<?php

namespace App\Filament\Admin\Resources\UserResource\Pages;

use App\Filament\Admin\Resources\UserResource;
use App\Models\User;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListUsers extends ListRecords
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }

    public function getTabs(): array
    {
        $unverifiedCount = User::where('is_active', false)->count();

        return [
            'semua' => Tab::make('Semua'),
            'menunggu_verifikasi' => Tab::make('Menunggu Verifikasi')
                ->badge($unverifiedCount > 0 ? $unverifiedCount : null)
                ->badgeColor('warning')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('is_active', false)),
            'admin' => Tab::make('Admin')
                ->modifyQueryUsing(fn (Builder $query) => $query->whereHas('role', fn (Builder $q) => $q->where('name', 'admin'))),
            'operator' => Tab::make('Operator')
                ->modifyQueryUsing(fn (Builder $query) => $query->whereHas('role', fn (Builder $q) => $q->where('name', 'operator'))),
            'mitra' => Tab::make('Mitra')
                ->modifyQueryUsing(fn (Builder $query) => $query->whereHas('role', fn (Builder $q) => $q->where('name', 'mitra'))),
            'supir' => Tab::make('Supir')
                ->modifyQueryUsing(fn (Builder $query) => $query->whereHas('role', fn (Builder $q) => $q->where('name', 'supir'))),
            'masyarakat' => Tab::make('Masyarakat')
                ->modifyQueryUsing(fn (Builder $query) => $query->whereHas('role', fn (Builder $q) => $q->where('name', 'masyarakat'))),
        ];
    }
}
