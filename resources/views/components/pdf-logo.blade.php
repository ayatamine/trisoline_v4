@php
    // 1. Get logo from settings if not provided
    if (!isset($logo) || empty($logo)) {
        $settings = \App\Models\Setting::select('app_name', 'app_logo')->first();
        $logo = $settings->app_logo ?? null;
    }

@endphp
<img style="margin:auto;text-align:center" 
     src="data:image/png;base64,{{ get_image_data($logo) }}" 
     alt="Trisoline Global Company" 
     height="70">