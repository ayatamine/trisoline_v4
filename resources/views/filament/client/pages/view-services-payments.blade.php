<x-filament-panels::page>
    <x-filament::card>
    <div class="w-full m-auto mt-4">
        <style>
            /* .fi-ta-actions {
                position: absolute;
                bottom: 17px;
            }
            .service_payment_details {
                position: absolute;
                bottom: 60px;
            } */
        </style>
     
     @if( $this->getRecord()->services && count($this->getRecord()->services) > 0)
       
      
               
                <table class="border-collapse border border-slate-400 w-full ">
                <thead>
                    <tr>
                    <th class="border border-slate-300 p-3">{{trans('extra_dash.service_name')}}</th>
                    <th class="border border-slate-300 p-3">{{trans('dash.quantity')}}</th>
                    <th class="border border-slate-300 p-3">{{trans('dash.unit_price')}} </th>
                    <th class="border border-slate-300 p-3">{{trans('dash.total')}} </th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $total=0;
                    @endphp
                   @foreach ($this->getRecord()->services as $service) 
                     @php
                         $total+=$service['amount'];
                     @endphp
                    <tr>
                    <td class="border border-slate-300 text-center p-3">{{$service['name']}}</td>
                    <td class="border border-slate-300 text-center p-3">{{$service['quantity']}}</td>
                    <td class="border border-slate-300 text-center p-3">{{number_format($service['amount'] / $service['quantity'] ,2,'.','')}} {{$this->getRecord()?->bank_account_type}}</td>
                    <td class="border border-slate-300 text-center p-3">{{$service['amount']}}  {{$this->getRecord()?->bank_account_type}}</td>
                    </tr>
                   @endforeach 
                </tbody>
                </table>
                <br><br><br>
                <div class="service_payment_details">
                    <h2 class="mb-3"><strong style="width: 110px;display: inline-block;">{{trans('extra_dash.payment_id')}}:</strong> <span>{{ "TRS".date('Y').$this->getRecord()->id }}</span></h2>
                    <h2 class="mb-3"><strong style="width: 110px;display: inline-block;">{{trans('dash.created_at')}}:</strong> {{date('Y-m-d', strtotime($this->getRecord()->created_at))}}</h2>
                    <h2><strong style="width: 110px;display: inline-block;">{{trans('dash.total')}}:</strong><span class="ml-2 px-2 text-white   rounded   bg-blue-300"> {{number_format($total,2,'.','')}}  {{$this->getRecord()?->bank_account_type}} </span> </h2>
                </div>
                <br><br><br>
    @else 
    
        <div class="text-center text-blue-500 rounded p-3">   
            {{trans('extra_dash.no_services_found')}}
        </div>
    @endif
        
       
    </div>
</x-filament::card>   
</x-filament-panels::page>
