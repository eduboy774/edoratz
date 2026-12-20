<?php

namespace App\Filament\Resources\Companies\RelationManagers;

use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Table;

/** Lists under a company that staff add to, edit and drag into order. */
abstract class OrderedRelationManager extends RelationManager
{
    /** @return array<int, mixed> */
    abstract protected function columns(): array;

    public function table(Table $table): Table
    {
        return $table
            ->columns($this->columns())
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->paginated(false)
            ->headerActions([
                // New items go last
                CreateAction::make()->mutateDataUsing(fn (array $data) => [
                    ...$data,
                    'sort_order' => $this->getRelationship()->max('sort_order') + 1,
                ]),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }
}
