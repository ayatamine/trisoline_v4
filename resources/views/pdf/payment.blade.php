
<!DOCTYPE html>
<html lang="{{ App::getLocale() }}" >
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    {{-- <link href="https://fonts.googleapis.com/css2?family=Noto+Kufi+Arabic:wght@100..900&display=swap" rel="stylesheet"> --}}
    <title></title>
    <style type="text/css" media="all">
        /* * {
            font-family: "Noto Kufi Arabic", system-ui;
            font-optical-sizing: auto;
            font-style: normal;

        } */

        table {
            background: white;
            color: black;
            width: 100%;
            border-collapse: collapse;
            border-spacing: 0;
            font-family: sans-serif;
        }

        td,
        th {
            border-color: #3b3737;
            border-style: solid;
            border-width: 1px;
            font-size: 13px;
            line-height: 2;
            overflow: hidden;
            padding-left: 6px;
            word-break: normal;
        }

        th {
            font-weight: normal;
            text-align: center;
        }

        table {
            page-break-after: auto
        }

        tr {
            page-break-inside: avoid;
            page-break-after: auto
        }

        td {
            page-break-inside: avoid;
            page-break-after: auto
        }
    </style>
</head>
<body>
    {{-- <h4 style="margin-bottom: 6px">
        {{$table_header}}
    </h4> --}}
    @php
        $settings = \App\Models\Setting::first();
        if(!isset($is_for_email)) $is_for_email = false;
    @endphp

      <table class="border: 1px solid #777;width:100%">
        <tr>
            <th class="border-0 pl-0" style="text-align: center;margin:auto;padding:4px;"  >
                {{-- pdf logo --}}
                <x-pdf-logo :logo="$settings->app_logo"/>
            </th>
            <th style="border-left:1px solid #777;text-align:left">
           
                <div class="border-0" style="border: 0 !important;margin:10px 0;font-size:13px;padding:0 2rem " >
                    <h2 style="font-weight:bold;margin:auto;text-align:center">{{ $settings->app_name }}</h2>
                    <span style="text-decoration:underline;    text-underline-offset: 3px;font-weight:600">Phone:</span> <span style="">{{ $settings->phone_number }}</span> <br>
                    <span style="text-decoration:underline;    text-underline-offset: 3px;font-weight:600">Email:</span> <span style="">{{ $settings->contact_email }}</span> <br>
                    <span style="text-decoration:underline;    text-underline-offset: 3px;font-weight:600">Address:</span> <span style="">{{ $settings->address }}</span> <br>
                </div>
            </th>
        </tr>
    </table>

    <h2 style="font-weight:bold;margin:1rem auto;text-align:center">Payment Details</h2>
    <table class="mt-5 w-full m-auto">
      <tbody>
        <tr>
            <td   >
                <strong>Payment Number: </strong> #{{ "TRS".date('Y',strtotime($payment->created_at)).$payment->id }}
            </td>
            <td>
                <strong>Name: </strong>{{$payment?->client?->user?->name}}<br>
                <strong>Contact Email: </strong>{{$payment?->client?->user?->email}} 
            </td>
        </tr>
        <tr>
            <td>
                <strong>Type: </strong> {{ $payment->type }} <br>
                @if($payment?->order)<strong>Order Number: </strong> #{{ $payment->order->id }} <br>@endif
                <strong>Transfered At: </strong>{{$payment->transfered_at ? \Carbon\Carbon::parse($payment->transfered_at)->isoFormat('dddd,D MMMM YYYY, HH:mm','Asia/Riyadh') : "/"}} 
            </td>
            <td class=" pl-0"  >
                @if($payment?->approved_at)<strong>Approved At: </strong>  {{$payment->approved_at ? \Carbon\Carbon::parse($payment->approved_at)->isoFormat('dddd, D MMMM YYYY, HH:mm','Asia/Riyadh') : "/"}} <br> @endif
                @if($payment?->received_at) <strong>Recived At: </strong> {{$payment->received_at ? \Carbon\Carbon::parse($payment->received_at)->isoFormat('dddd, D MMMM YYYY, HH:mm','Asia/Riyadh') : "/"}} @endif
            </td>
        </tr>
        <tr>
            <td class=" pl-0"  colspan="2"   >
                <strong>Beneficiary Name: </strong> {{ $payment->beneficiary_address }} <br>
                {{-- <strong>Bank Name: </strong> {{ $payment->bank_name }} <br>
                <strong>Swift Code: </strong>{{$payment?->swift_code}} <br>
                <strong>Account Number: </strong>{{$payment?->account_number}}  --}}
            </td>
        
        </tr>
       
        <tr>
            <td class="pl-0"  colspan="2" >
                <strong>Note: </strong> {{$payment?->note}}
            </td>
        </tr>
        <tr>
            <td class=" pl-0"  colspan="2" >
                <strong>Amount: </strong> <span class=" text-white p-2 rounded   bg-primary-300   "> {{$payment->amount." ".$payment?->client?->default_currency ?? $payment->bank_account_type}} </span>
            </td>
        </tr>
      </tbody>
        
  

    </table>
    <br><br>
    @if($payment->services)
    <h2 style="font-weight:bold;margin:1rem auto;text-align:center">Services Payments</h2>
    <table class="mt-5 w-full m-auto">
      <tbody>
        <tr>
            <th class="border border-slate-300 p-3">Service Name</th>
            <th class="border border-slate-300 p-3">Quantity</th>
            <th class="border border-slate-300 p-3">Amount {{$payment->bank_account_type}}</th>
        </tr>
        @foreach ($payment->services as $service)
          
        <tr>
        <td class="border border-slate-300 text-center p-3" style="text-align: center">{{$service['name']}}</td>
        <td class="border border-slate-300 text-center p-3" style="text-align: center">{{$service['quantity']}}</td>
        <td class="border border-slate-300 text-center p-3" style="text-align: center">{{$service['amount']}} {{$payment?->client?->default_currency ?? $payment->bank_account_type}}</td>
        </tr>
        @endforeach
        
      </tbody>
        
  

    </table>
    <br><br>
    @endif
    <div style="margin-top: 3rem;float: right;margin-right: 5rem;position: relative;min-width: 175px;/* text-align: center; */">
        <div style="text-align: center">
            <p style="font-size: 11px;
            position: absolute;
            width: 100%;
            margin-top: 34px;
            z-index: 1;
            right: -36px;">{{$settings->app_name}}</p>
            {{-- pdf stamp --}}
            <x-pdf-stamp :appname="$settings->app_name"/>
        </div>
    </div>
</body>
</html>