<!DOCTYPE html>
<html lang="{{ App::getLocale() }}" dir="ltr">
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
                    <span style="text-decoration:underline;    text-underline-offset: 3px;font-weight:600">Contact Email:</span> <span style="">{{ $settings->contact_email }}</span> <br>
                    <span style="text-decoration:underline;    text-underline-offset: 3px;font-weight:600">Address:</span> <span style="">{{ $settings->address }}</span> <br>
                </div>
            </th>
        </tr>
    </table>
    <h2 style="font-weight:bold;margin:1rem auto;text-align:center">Quotation</h2>
    <table class="mt-5 w-full m-auto">
        <tr>
            <td class="border-0 pl-0" style="padding: 0.5rem"  >
                <strong>Quota Number: </strong> #{{ "TRS".date('Y',strtotime($quota->created_at)).$quota->id }}
            </td>
            <td class="border-0 pl-0" style="padding: 0.5rem"  >
                <strong>Company: </strong> {{ $quota->business_name }} <br>
                <strong>Commercial Register Number: </strong> {{ $quota->commercial_register_number }}
            </td>
        </tr>
        <tr>
            <td class="border-0 pl-0" style="padding: 0.5rem"  >
                <strong>Phone Number: </strong> {{ $quota->phone_number }}
            </td>
            <td class="border-0 pl-0" style="padding: 0.5rem"  >
                <strong>Address: </strong> {{ $quota->full_address }}
            </td>
        </tr>
        <tr>
            <td class="border-0 pl-0" style="padding: 0.5rem" colspan="2" >
                <strong>Issue Date: </strong>  {{ date('Y-m-d') }}
            </td>
        </tr>
        <tr>
            <td class="border-0 pl-0" style="padding: 0.5rem" colspan="2" >
                <strong>Note: </strong>  This Quotation it is not final, it is generated based on your needs and you can change the details on the final order.
            </td>
        </tr>
    </table>
    <br><br>
    <table>
        <tr>
            
                <th> Item    </th>
                <th> Image   </th>
                <th> Name / Description    </th>
                <th> Quantity    </th>
                <th> Price    </th>
                <th> Total    </th>
        </tr>
        @php
            $total = 0;
        @endphp
        @foreach ($quota->products()->get()   as $i=> $product)
            @php
                $total+= $product->pivot->quantity * $product->pivot->expected_price;
            @endphp
            <tr>
                <td style="text-align: center">{{$i + 1}}</td>
                <td style="text-align: center">
                    <img height="50" width="50"
                         src="data:image/png;base64,{{ get_image_data(
                             $product->thumbnail,
                             'https://flowbite.s3.amazonaws.com/blocks/e-commerce/imac-front-dark.svg'
                         ) }}" 
                         alt="{{ $product->name }}"
                         onerror="this.onerror=null;this.src='data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNkYAAAAAYAAjCB0C8AAAAASUVORK5CYII='">
                </td>
                <td>
                    <h3 style="font-weight:bold;margin:1rem auto;text-align:center">{{$product->name}}</h3>
                    <p>{{$product->description}}</p>
                </td>
                <td style="text-align: center"> {{$product->pivot->quantity}}   </td>
                <td style="text-align: center"> {{round($product->pivot->expected_price, 4)}}   </td>
                <td style="text-align: center"> {{round($product->pivot->quantity * $product->pivot->expected_price, 4)}}   </td>
            </tr>
        @endforeach
        <tr>
            <td colspan="5">Total</td>  
            <td  style="text-align: center">{{$total}}</td>
        </tr>
    </table>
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