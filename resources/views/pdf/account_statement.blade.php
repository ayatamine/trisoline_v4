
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
            font-size: 12px;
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
        .text-center{text-align: center !important}
        .border-0{border: 0 !important}
        .h-title{
           width:65px;display: inline-block; background:#cccccc;padding:0.2rem 1rem;font-weight: bold;
        }
        .h-title-2{
           width:100px;
        }
        .h-title + span{
            display:inline-flex; background:#fff;padding:0.2rem 1rem;
        }
        .mr-2{
           margin-right: 0.3rem;
        }
        .rtl .mr-2{
           margin-left: 0.5rem;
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

     <h2 style="font-weight:bold;margin:1rem auto;text-align:center;background:#b8b8b8;padding:0.5rem 1rem;width:fit-content">{{trans('extra_dash.account_statement')}}</h2>
    <table class="mt-5 w-full m-auto">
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

      </tbody>
        
  

    </table>
    <br>
    @if($data)
    <table class="mt-5 w-full m-auto">
      <tbody>
        <tr>
            <th class="border border-slate-300 p-3">ID</th>
            <th class="border border-slate-300 p-3">Date</th>
            <th class="border border-slate-300 p-3">Type</th>
            <th class="border border-slate-300 p-3">Debtor</th>
            <th class="border border-slate-300 p-3">Creditor </th>
            <th class="border border-slate-300 p-3">Statement </th>
            <th class="border border-slate-300 p-3">Balance </th>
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
        <td class="border border-slate-300 text-center p-3">{{$service['type'] == 'order_invoice' ? 'Order Invoice' : ($service['type'] == 'services_payments' ? 'Services Payment' : ($service['type'] == 'receipt_voucher' ? 'Receipt Voucher' : 'Unknown'))}}:{{$service['id']}}</td>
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
            <td class="border border-slate-300 text-center p-3" >Total</td>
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
            <td class="border border-slate-300 text-center p-3" >Current Balance</td>
            <td class="border border-slate-300 text-center p-3" >0</td>
        </tr>
      </tbody>
        
  

    </table>
    <br>
    <table class="mt-5  m-auto" style="width: auto;float:right;" >
        <tbody>
          <tr>
              <td class="border-0" style="padding-left: 0"  >
                  {{-- <strong class="h-title h-title-2 mr-2">Debtor Total: </strong> <span  style="font-size:16px"> {{abs($row_total) < 0 ? 0 : number_format(abs($row_total), 4, '.', '')}}</span> --}}
                  <strong class="h-title h-title-2 mr-2">Debtor Total: </strong> <span  style="font-size:16px"> {{$debtor_sum - $creditor_sum > 0 ? round(abs($debtor_sum - $creditor_sum)) : 0 }}</span>
              </td>
          </tr>
          <tr>
              <td class="border-0" style="padding-left: 0">
                  <strong class="h-title h-title-2 mr-2">Creditor Total: </strong><span style="font-size:16px"> {{$debtor_sum - $creditor_sum < 0 ? round(abs($debtor_sum - $creditor_sum)) : 0 }}</span>
              </td>
          </tr>
  
    </tbody>
    </table>
    <br><br><br>
    @endif
    <div style="margin-top: 3rem;float: right;margin-right: 5rem;position: relative;min-width: 175px;clear:both/* text-align: center; */">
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