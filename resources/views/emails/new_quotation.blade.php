<!DOCTYPE html>
<html lang="en" >
    <head>
        <link rel="stylesheet" href="{{asset('assets/css/tailwind.css')}}">


        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Noto+Kufi+Arabic:wght@100..900&display=swap" rel="stylesheet">
        <style>
            *{
                   font-family: "Noto Kufi Arabic", sans-serif !important;
                   font-optical-sizing: auto;
                   font-style: normal;
           }
        </style>
    </head>
    <body style="padding: 3rem">
        
        <div>
            From trisoline, A new Quotation has been created , Our team is working on it and we will give you the latest updates
            <br><br>
        </div>

        <x-mail::button :url="{{route('filament.client.resources.quotas.view',['record'=>$quota_id])}}">
        View Details
        </x-mail::button>
        Thank you for your trust.<br>
        {{ \App\Models\Setting::first()->app_name}}
 </body>
</html>

