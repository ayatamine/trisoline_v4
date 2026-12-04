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
            Hi Admin, {{$client_name}} has created a new Quotation , You need to check and take an action from the dashboard
            <br><br>
        </div>
        <x-mail::button :url="route('filament.admin.resources.quotas.view',['record'=>$quota_id])">
        View Details    
        </x-mail::button>
        Thanks, Have a good day<br>
        {{ \App\Models\Setting::first()->app_name}}
 </body>
</html>

