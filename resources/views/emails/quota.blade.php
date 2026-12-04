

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
            From trisoline, Your quotation has been processed , you can find the attachment bellow
            <br><br>
        </div>

        <x-mail::button :url="config('app.url')">
        Visit Website
        </x-mail::button>
        Thank you for your trust.<br>
        {{ \App\Models\Setting::first()->app_name}}
 </body>
</html>


