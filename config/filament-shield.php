<?php

return [
    'shield_resource' => [
        'should_register_navigation' => true,
        'slug' => 'shield/roles',
        'navigation_sort' => -1,
        'navigation_badge' => true,
        'navigation_group' => true,
        'is_globally_searchable' => false,
        'show_model_path' => true,
        'is_scoped_to_tenant' => true,
        'cluster' => null,
        'tabs' => [
            'pages' => true,
            'widgets' => true,
            'resources' => true,
            'custom_permissions' => false,
        ],
    ],

    'tenant_model' => null,

    // shield v4 uses a model class string.
    'auth_provider_model' => 'App\\Models\\User',

    'super_admin' => [
        'enabled' => true,
        'name' => 'super_admin',
        'define_via_gate' => false,
        'intercept_gate' => 'before', // after
    ],

    'panel_user' => [
        'enabled' => true,
        'name' => 'panel_user',
    ],

    'policies' => [
        'path' => app_path('Policies'),
        'merge' => false,
        'generate' => false,
        'methods' => [
            'viewAny', 'view', 'create', 'update', 'delete', 'deleteAny',
            'restore', 'restoreAny', 'forceDelete', 'forceDeleteAny', 'replicate', 'reorder',
        ],
        'single_parameter_methods' => [
            'viewAny', 'create', 'deleteAny', 'restoreAny', 'forceDeleteAny', 'reorder',
        ],
    ],

    'resources' => [
        'subject' => 'model',
        'manage' => [
            \App\Filament\Admin\Resources\ClientResource::class => ['view', 'viewAny', 'create', 'update', 'delete'],
            \App\Filament\Admin\Resources\ComplaintResource::class => ['view', 'viewAny', 'delete', 'updateStatus'],
            \App\Filament\Admin\Resources\ContactResource::class => ['view', 'viewAny', 'delete'],
            \App\Filament\Admin\Resources\CurrencyResource::class => ['view', 'viewAny', 'create', 'update', 'delete'],
            \App\Filament\Admin\Resources\OrderResource::class => ['view', 'viewAny', 'create', 'update', 'delete', 'print', 'updateStatus', 'sendToClient', 'manageDiscussion', 'resendApprovelRequest'],
            \App\Filament\Admin\Resources\PaymentResource::class => ['view', 'viewAny', 'create', 'update', 'delete', 'print', 'updateStatus'],
            \App\Filament\Admin\Resources\ProjectResource::class => ['view', 'viewAny', 'create', 'update', 'delete'],
            \App\Filament\Admin\Resources\QuotaResource::class => ['view', 'viewAny', 'create', 'update', 'delete', 'print', 'updateStatus', 'sendToClient', 'manageDiscussion'],
            \App\Filament\Admin\Resources\RoleResource::class => ['view', 'viewAny', 'create', 'update', 'delete', 'deleteAny'],
            \App\Filament\Admin\Resources\ServiceResource::class => ['view', 'viewAny', 'create', 'update', 'delete'],
            \App\Filament\Admin\Resources\SettingResource::class => ['view', 'viewAny', 'update'],
            \App\Filament\Admin\Resources\ShippingResource::class => ['view', 'viewAny', 'create', 'update', 'delete'],
            \App\Filament\Admin\Resources\StepResource::class => ['view', 'viewAny', 'create', 'update', 'delete'],
            \App\Filament\Admin\Resources\TestimonialResource::class => ['view', 'viewAny', 'create', 'update', 'delete'],
            \App\Filament\Admin\Resources\UserResource::class => ['view', 'viewAny', 'create', 'update', 'delete'],
        ],
        'exclude' => [\App\Filament\Admin\Resources\ContainerResource::class],
    ],

    'pages' => [
        'subject' => 'class',
        'prefix' => 'page',
        'exclude' => [\Filament\Pages\Dashboard::class, \App\Filament\Admin\Pages\Dashboard::class],
    ],

    'widgets' => [
        'subject' => 'class',
        'prefix' => 'widget',
        'exclude' => [\Filament\Widgets\AccountWidget::class, \Filament\Widgets\FilamentInfoWidget::class],
    ],

    'discovery' => [
        'discover_all_resources' => false,
        'discover_all_widgets' => false,
        'discover_all_pages' => false,
    ],

    // The application already supplies a policy using the existing permission names.
    'register_role_policy' => true,

];
