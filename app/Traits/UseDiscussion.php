<?php

namespace App\Traits;

use App\Models\File;
use Illuminate\Support\Facades\Storage;

Trait UseDiscussion
{
    public function mount(int | string $record): void
    {
        $this->record = $this->resolveRecord($record);
        
        $this->authorizeAccess();
        ////////add user to discussion present listener
        $this->record->discussion?->addViewer(auth()->user()->id);
        if (! $this->hasInfolist()) {
            $this->fillForm();
        }
    }
}
