<?php

use Plume\FilamentReleaseNotes\Models\ReleaseNote;

if(config('filament-release-notes.has_page')) {
    Route::get(config('filament-release-notes.slug'), function() {
        return view('filament-release-notes::changelog', ['notes' => ReleaseNote::model()
            ->query()
            ->latest()
            ->paginate(config('filament-release-notes.per_page')),
        ]);
    })->name('filament-release-notes.changelog');
}
