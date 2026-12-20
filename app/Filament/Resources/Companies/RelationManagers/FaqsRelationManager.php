<?php

namespace App\Filament\Resources\Companies\RelationManagers;

use App\Filament\Resources\Faqs\FaqResource;
use Filament\Schemas\Schema;

class FaqsRelationManager extends OrderedRelationManager
{
    protected static string $relationship = 'faqs';

    protected static ?string $title = 'Questions';

    protected static ?string $modelLabel = 'question';

    public function form(Schema $schema): Schema
    {
        return FaqResource::form($schema);
    }

    protected function columns(): array
    {
        return [FaqResource::questionColumn()];
    }
}
