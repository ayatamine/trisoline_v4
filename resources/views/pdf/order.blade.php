<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title></title>
    <style type="text/css" media="all">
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

        table { page-break-after: auto }
        tr    { page-break-inside: avoid; page-break-after: auto }
        td    { page-break-inside: avoid; page-break-after: auto }
    </style>
</head>
<body>
    @php
        $settings = \App\Models\Setting::first();
        if(!isset($is_for_email)) $is_for_email = false;
    @endphp

    <table class="border: 1px solid #777;width:100%">
        <tr>
            <th class="border-0 pl-0" style="text-align: center;margin:auto;padding:4px;">
                {{-- pdf logo --}}
                <x-pdf-logo :logo="$settings->app_logo"/>
            </th>
            <th style="border-left:1px solid #777;text-align:left">
                <div class="border-0" style="border: 0 !important;margin:10px 0;font-size:13px;padding:0 2rem">
                    <h2 style="font-weight:bold;margin:auto;text-align:center">{{ $settings->app_name }}</h2>
                    <span style="text-decoration:underline;text-underline-offset:3px;font-weight:600">Phone:</span> <span>{{ $settings->phone_number }}</span><br>
                    <span style="text-decoration:underline;text-underline-offset:3px;font-weight:600">Email:</span> <span>{{ $settings->contact_email }}</span><br>
                    <span style="text-decoration:underline;text-underline-offset:3px;font-weight:600">Address:</span> <span>{{ $settings->address }}</span><br>
                </div>
            </th>
        </tr>
    </table>

    <h2 style="font-weight:bold;margin:1rem auto;text-align:center">Performa Invoice</h2>
    <table class="mt-5 w-full m-auto">
        <tr>
            <td class="border-0 pl-0" style="padding: 0.25rem">
                <strong>Order Number: </strong> #{{ "TRS".date('Y',strtotime($order->created_at)).$order->id }} {{date('Y-m-d',strtotime($order->created_at))}}
            </td>
            <td class="border-0 pl-0" style="padding: 0.25rem">
                <strong>Contact Email: </strong>{{$order?->client?->user?->email}}
            </td>
        </tr>
        {{-- <tr>
            <td class="border-0 pl-0" style="padding: 0.25rem">
                <strong>Expected Delivery Date: </strong> {{$order?->expected_delivery_date}}
            </td>
            <td class="border-0 pl-0" style="padding: 0.25rem">
                <strong>Real Delivery Date: </strong>{{date('Y-m-d',strtotime($order?->real_delivery_date)) ?? 'Not Inserted'}}
            </td>
        </tr> --}}
        <tr>
            <td class="border-0 pl-0" style="padding: 0.25rem" colspan="2">
                <strong>Client: </strong> {{$order?->client?->user?->name}}
            </td>
        </tr>
        <tr>
            <td class="border-0 pl-0" style="padding: 0.25rem" colspan="2">
                <strong>Address: </strong> {{$order?->shippingAddress?->full_address}}
            </td>
        </tr>
        
        @if($order->quota)
        <h2 style="font-weight:bold;margin:1rem auto;text-align:center">Business Details</h2>
        <tr>
            <td class="border-0 pl-0" style="padding: 0.25rem">
                <strong>Company: </strong> {{ $order?->quota?->business_name }} <br>
                <strong>Commercial Register Number: </strong> {{ $order?->quota?->commercial_register_number }}
            </td>
            <td class="border-0 pl-0" style="padding: 0.25rem">
                <strong>Phone: </strong> {{ $order?->quota?->phone_number }}
            </td>
            <td class="border-0 pl-0" style="padding: 0.25rem">
                <strong>Address: </strong> {{ $order?->quota?->full_address }}
            </td>
        </tr>
        @endif
        <tr>
            <td class="border-0 pl-0" style="padding: 0.25rem" colspan="2">
                <strong>Note: </strong> This document serves as an official order confirmation. Please retain for your records.
            </td>
        </tr>
        <tr>
            <td class="border-0 pl-0" style="padding: 0.25rem" colspan="2">
                <strong>Currency: </strong>{{$order?->currency?->name}}
            </td>
        </tr>
    </table>
    <br><br>
    <table>
        <tr>
            <th>Item</th>
            <th>Image</th>
            <th>Name / Description</th>
            <th>Quantity</th>
            <th>Price</th>
            <th>Total</th>
        </tr>
        @php
            $total = 0;
        @endphp
        @foreach ($order->products()->get() as $i=> $product)
            @php
                $total+= $product->pivot->quantity * $product->pivot->price;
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
                <td style="text-align: center">{{$product->pivot->quantity}}</td>
                <td style="text-align: center">{{$order->currency->symbol}} {{round($product->pivot->price, 4)}}</td>
                <td style="text-align: center">{{$order->currency->symbol}} {{round($product->pivot->quantity * $product->pivot->price, 4)}}</td>
            </tr>
        @endforeach
        <tr>
            <td colspan="5">Total</td>
            <td style="text-align: center">{{$order->currency->symbol}} {{round($total, 4)}}</td>
        </tr>
        <tr>
            <td colspan="5">Service Fees</td>
            <td style="text-align: center">{{$order->commission_percentage}}%</td>
        </tr>
        <tr>
            <td colspan="5">Final price</td>
            <td style="text-align: center">{{$order->currency->symbol}} {{ round($total + ($total * $order->commission_percentage / 100), 4)}}</td>
        </tr>
        
    </table>
    <div style="margin-top: 3rem;float: right;margin-right: 5rem;position: relative;min-width: 175px;">
        <div style="text-align: center">
            <p style="font-size: 11px;position: absolute;width: 100%;margin-top: 34px;z-index: 1;right: -36px;">{{$settings->app_name}}</p>
            {{-- pdf stamp --}}
            <x-pdf-stamp :appname="$settings->app_name"/>
        </div>
    </div>
</body>
</html>
