<?php

namespace App\Providers;

use Filament\Auth\Http\Responses\Contracts\RegistrationResponse;
use App\Http\Responses\RegisterResponse;
use App\Models\User;
use App\Models\Setting;
use App\Helpers\ApiResponse;
use Illuminate\Http\Request;
use Filament\Support\Assets\Js;
use App\Channels\FirebaseChannel;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;
use Filament\Support\Facades\FilamentView;
use Filament\Support\Facades\FilamentAsset;
use Illuminate\Support\Facades\Notification;


class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(ApiResponse::class, function ($app) {
            return new ApiResponse();
        });
        $this->app->singleton(
            RegistrationResponse::class,
            RegisterResponse::class
        );
    }


    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    { 
        \BezhanSalleh\FilamentShield\Facades\FilamentShield::buildPermissionKeyUsing(
            fn (string $entity, ?string $affix, string $subject): ?string => $affix === null ? null :
                \Illuminate\Support\Str::snake($affix) . '_' .
                (is_subclass_of($entity, \Filament\Resources\Resource::class)
                    ? strtolower(preg_replace('/(?<!^)([A-Z])/', '::$1', $subject))
                    : $subject)
        );

        Notification::extend('firebase', fn () => new FirebaseChannel());
        Auth::viaRequest('custom-token', function (Request $request) {
            return User::where('api_token', $request->header('X-Auth-Token'))->first();
        });
        // FilamentAsset::register([
        //     Js::make('notification-sound', asset('js/notification-sound.js')),
        // ]);
        // FilamentView::registerRenderHook(
        //     'panels::content.end',
        //     fn (): string => Blade::render("
        //         @if(session('notification'))
        //             <div class='notification>
        //                 {{ session('notification') }}
        //                 <script>
        //                     playNotificationSound();
        //                 </script>
        //             </div>
        //         @endif"
        //     )
        // );
    }
}
