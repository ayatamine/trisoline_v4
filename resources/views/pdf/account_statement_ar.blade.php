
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
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'cairo', sans-serif;
        }
        body {
            padding: 5px;  /* Reduced body padding */
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 2px 0;  /* Minimal spacing */
        }
        td, th {
            border: 1px solid #3b3737;
            font-size: 14px;
            line-height: 1.4;  /* Tighter line spacing */
            padding: 3px 6px;  /* Compact padding */
        }
        .text-center { text-align: center; }
        .border-0 { border: 0 !important; }
        .h-title {
            width: 65px;
            /* display: inline-block; */
            display: inline;
            background: #cccccc;
            padding: 0.1rem 0.5rem;  /* Reduced padding */
            font-weight: bold;
        }
        .ml-2{
           margin-left: 1rem;
        }
        .h-title-2{
           width:100px;
        }
        .h-title + span{
            display:inline-flex; background:#fff;padding:0.2rem 1rem;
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
            <th class="pl-0" style="text-align: center;margin:auto;padding:4px;"  >
                {{-- pdf logo --}}
                <x-pdf-logo :logo="$settings->app_logo"/>
            </th>
            <th style="border-right:1px solid #777;text-align:right">
           
                <div class="border-0" style="border: 0 !important;margin:10px 0;font-size:13px;padding:0 2rem " >
                    <h2 style="font-weight:bold;margin:auto;text-align:center">{{ $settings->app_name }}</h2>
                    <b style="font-weight:bold !important;text-decoration:underline">{{trans('dash.phone')}}:</b> <span style="">{{ $settings->phone_number }}</span> <br>
                    <b style="font-weight:bold !important;text-decoration:underline">{{trans('dash.just_email')}}:</b> <span style="">{{ $settings->contact_email }}</span> <br>
                    <b style="font-weight:bold !important;text-decoration:underline">{{trans('dash.address')}}:</b> <span style="">{{ $settings->address }}</span> <br>
                </div>
            </th>
        </tr>
    </table>

     <h2 style="font-weight:bold;margin:1rem auto;text-align:center;background:#b8b8b8;padding:0.5rem 1rem;width:fit-content">{{trans('extra_dash.account_statement')}}</h2>
    <table class="w-full m-auto" style="margin-top: 5px;">
      <tbody>
        <tr>
            <td class="border border-slate-200 text-center p-3" colspan="1" style="background-color: #cccccc" >{{trans('dash.date_from')}}</td>
            <td class="border border-slate-200 text-center p-3" colspan="2">{{$from ?? trans('extra_dash.not_selected')}}</td>
            <td class="border border-slate-200 text-center p-3" colspan="1" style="background-color: #cccccc">{{trans('dash.date_to')}}</td>
            <td class="border border-slate-200 text-center p-3" colspan="2">{{$to ?? trans('extra_dash.not_selected')}} </td>
            <td class="border border-slate-200 text-center p-3" colspan="1" style="background-color: #cccccc">{{trans_choice('dash.currency',1)}}</td>
            <td class="border border-slate-200 text-center p-3" colspan="2">{{$currency}} </td>
        </tr>
        <tr>
            <td class="border border-slate-200 text-center p-3" colspan="1" style="background-color: #cccccc" >{{trans('extra_dash.the_client')}}</td>
            <td class="border border-slate-200 text-center p-3" colspan="8">{{$client?->user->name ?? ""}}</td>
           
        </tr>
        {{-- <tr>
            <td class="border-0" style="padding-right: 0;display:" >
                <strong class="h-title ml-2" style="margin-left: 1rem">{{trans('dash.date_from')}} </strong> <span style="font-size:16px;margin-right:10px">{{$from}}</span>
            </td>
            <td class="border-0" style="padding-right: 0"  >
                <strong class="h-title ml-2" style="margin-left: 1rem">{{trans('dash.date_to')}} </strong> <span style="font-size:16px;margin-right:10px">{{$to}}</span>
            </td>
        </tr>
        <tr>
            <td class="border-0" style="padding-right: 0" >
                <strong class="h-title ml-2">{{trans_choice('dash.client',1)}}: </strong> <span style="font-size:16px">{{$client?->user->name}}</span>
            </td>
            <td class="border-0" style="padding-right: 0">
                <strong class="h-title ml-2">{{trans_choice('dash.currency',1)}}: </strong><span style="font-size:16px">$</span>
            </td>
        </tr> --}}

      </tbody>
        
  

    </table>
    <br>
    @if($data)
    <table class="w-full m-auto" style="margin-top: 5px;">
      <tbody>
        <tr>
            <th class="border border-slate-300 p-3">{{trans('dash.id')}}</th>
            <th class="border border-slate-300 p-3">{{trans('dash.date')}}</th>
            <th class="border border-slate-300 p-3">{{trans('dash.type')}}</th>
            <th class="border border-slate-300 p-3">{{trans(key: 'extra_dash.debtor')}}</th>
            <th class="border border-slate-300 p-3">{{trans(key: 'extra_dash.creditor')}}</th>
            <th class="border border-slate-300 p-3">{{trans(key: 'extra_dash.statement')}}</th>
            <th class="border border-slate-300 p-3">{{trans(key: 'extra_dash.balance')}}</th>
        </tr>
        @php
            $row_total =$debtor_sum=$creditor_sum=0;
            $amount = [];
        @endphp
        @foreach ($data as $i=> $service)
          @php
              if($service['type'] != 'receipt_voucher' ) 
              {
                $row_total-= $service['amount'] ;
              }
              else 
              {
                $row_total+= $service['amount'] ;
              }
              //debtor sum 
              if((($service['type'] == 'services_payments' && $service['payment_method'] == 'deferred') || $service['type'] == 'order_invoice'))
              {
                $debtor_sum+=round($service['amount'], 2);
              }
              else{
                $creditor_sum+=round($service['amount'], 2);
              }
          @endphp
        <tr>
        <td class="border border-slate-300 text-center p-3" >{{$i+1}}</td>
        <td class="border border-slate-300 text-center p-3" >{{date('Y/m/d', strtotime($service['date']))}}</td>
        <td class="border border-slate-300 text-center p-3">{{$service['type'] == 'order_invoice' ? trans('extra_dash.order_invoice') : ($service['type'] == 'services_payments' ? trans('extra_dash.services_payment') : ($service['type'] == 'receipt_voucher' ? trans('extra_dash.receipt_voucher') : 'Unknown'))}}:{{$service['id']}}</td>
        <td class="border border-slate-300 text-center p-3">
           {{-- if it is deferred payment  or it is an order invoice --}}
            @if(($service['payment_method'] == 'deferred' && $service['type'] == 'services_payments') || ($service['type'] == 'order_invoice'))
                {{ round($service['amount'], 4) }}
            @else 
                0
            @endif
        </td>
        <td class="border border-slate-300 text-center p-3">
              @if(($service['type'] == 'receipt_voucher' || $service['type'] == 'services_payments') && $service['payment_method'] == 'cash' )  {{ round($service['amount'], 4) }}
              @else 
                0
              @endif
        </td> 
        <td class="border border-slate-300 text-center p-3" >{{$service['statement']}}</td>
        <td class="border border-slate-300 text-center p-3" >{{round($row_total, 4)}}</td>
        </tr>
        @endforeach
        {{-- total row sum --}}
        <tr>
            <td class="border border-slate-300 text-center p-3" >{{$i+2}}</td>
            <td class="border border-slate-300 text-center p-3" ></td>
            <td class="border border-slate-300 text-center p-3"></td>
            <td class="border border-slate-300 text-center p-3">
                {{round($debtor_sum)}}
            </td>
            <td class="border border-slate-300 text-center p-3">
                {{round($creditor_sum)}}
            </td> 
            <td class="border border-slate-300 text-center p-3" >{{trans('dash.total')}}</td>
            <td class="border border-slate-300 text-center p-3" >0</td>
        </tr>
        {{-- current balance sum --}}
        <tr>
            <td class="border border-slate-300 text-center p-3" >{{$i+3}}</td>
            <td class="border border-slate-300 text-center p-3" ></td>
            <td class="border border-slate-300 text-center p-3"></td>
            <td class="border border-slate-300 text-center p-3">
                {{$debtor_sum - $creditor_sum > 0 ? round( abs($debtor_sum - $creditor_sum)) : 0}}
            </td>
            <td class="border border-slate-300 text-center p-3">
                {{$debtor_sum - $creditor_sum < 0 ? round(abs($debtor_sum - $creditor_sum) ) : 0}}
            </td> 
            <td class="border border-slate-300 text-center p-3" >{{trans('extra_dash.current_balance')}}</td>
            <td class="border border-slate-300 text-center p-3" >0</td>
        </tr>
      </tbody>
        
  

    </table>
    <br>
    <table class="w-full m-auto" style="margin-top: 5px;">
        <tbody>
            <tr>
                <td class="border border-slate-300 text-center p-3" style="background-color: #cccccc" >{{trans('extra_dash.debtor_total')}}:</td>
                <td class="border border-slate-300 text-center p-3" >{{$debtor_sum - $creditor_sum > 0 ? round(abs($debtor_sum - $creditor_sum)) : 0 }}</td>
                <td class="border border-slate-300 text-center p-3" style="background-color: #cccccc">{{trans('extra_dash.creditor_total')}}:</td>
                <td class="border border-slate-300 text-center p-3" >{{$debtor_sum - $creditor_sum < 0 ? round(abs($debtor_sum - $creditor_sum)) : 0 }}</td>
            </tr>
            {{-- <tr>
                <td class="border-0" style="padding-left: 0"  >
                    <strong class="h-title h-title-2 mr-2">{{trans('extra_dash.debtor_total')}}: </strong> <span  style="font-size:16px"> {{$debtor_sum - $creditor_sum > 0 ? round(abs($row_total), 4) : 0 }}</span>
                </td>
            </tr>
            <tr>
                <td class="border-0" style="padding-left: 0">
                    <strong class="h-title h-title-2 mr-2">{{trans('extra_dash.creditor_total')}}: </strong><span style="font-size:16px"> {{$debtor_sum - $creditor_sum < 0 ? round(abs($row_total), 4) : 0 }}</span>
                </td>
            </tr> --}}
    
        </tbody>
    </table>
    <br><br><br>
    @endif
    <div style="min-width: 175px; float: left;margin-top: 25px;">
        <div style="position: relative; text-align: left;">
            <!-- App Name Text -->
            <p style="font-size: 11px; margin-bottom: -55px; ">{{$settings->app_name}}</p>
            
            <!-- PDF Stamp -->
            <div style="margin-left: 25px">
                <x-pdf-stamp :appname="$settings->app_name"/>
            </div>
        </div>
    </div>
</body>
</html>