<?php

namespace Plume\FilamentReleaseNotes\Models;

use Illuminate\Database\Eloquent\Model;
use Plume\FilamentReleaseNotes\FilamentReleaseNotesPlugin;

class ReleaseNote extends Model
{
    protected $table = 'release_notes';

    public static function model(): Model
    {
        $class = FilamentReleaseNotesPlugin::get()->model('ReleaseNote');

        return new $class;
    }

    public static function latest(): ?Model
    {
        return static::model()->query()->latest()->first();
    }

    public function isLatest(): bool
    {
        return $this->is(static::model()->query()->latest()->first());
    }

    public function getConnectionName(): ?string
    {
        $connection = FilamentReleaseNotesPlugin::get()->connection;

        return $connection ?: parent::getConnectionName();
    }
}
