<?php

namespace App\Http\Responses;
 
use Filament\Auth\Http\Responses\RegistrationResponse;
use App\Filament\Resources\OrderResource;
use Illuminate\Http\RedirectResponse;
use Livewire\Features\SupportRedirects\Redirector;
 
class RegisterResponse extends RegistrationResponse
{
    public function toResponse($request): RedirectResponse|Redirector
    {
       
        return redirect()->route('verification.notice');
    }
}
