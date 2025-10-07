<?php

namespace Plume\FilamentReleaseNotes\Policies;

use Plume\FilamentReleaseNotes\FilamentReleaseNotesPlugin;

class ReleaseNotePolicy
{
    public function viewAny(): bool
    {
        return FilamentReleaseNotesPlugin::get()->getCanManage();
    }
}
