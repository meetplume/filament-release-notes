<?php

namespace Plume\FilamentReleaseNotes\Resources\ReleaseNoteResource\Pages;

use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Plume\FilamentReleaseNotes\Pages\ViewReleaseNotesPage;
use Plume\FilamentReleaseNotes\Resources\ReleaseNoteResource;

class ListReleaseNotes extends ListRecords
{
    protected static string $resource = ReleaseNoteResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('preview')
                ->label(__('Preview'))
                ->url(fn() => ViewReleaseNotesPage::getUrl()),
            Actions\CreateAction::make(),
        ];
    }
}
