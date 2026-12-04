<x-dynamic-component :component="$getEntryWrapperView()" :entry="$entry"  class="overflow-auto">

    
    @if($getState())
        <div>
        <table class="border-collapse border border-slate-400 w-full">
        <thead>
          <tr>
            <th class="border border-slate-300 p-3">{{trans('dash.amount')}}</th>
           
            <th class="border border-slate-300 p-3">{{trans('dash.status')}}</th>
            <th class="border border-slate-300 p-3">{{trans('dash.created_at')}}</th>
            <th class="border border-slate-300 p-3">{{trans('dash.transfered_at')}}</th>
          </tr>
        </thead>
        <tbody>
         @if($getState())
         {{-- @php
             $total_paid = 0;
         @endphp --}}
         @foreach ($getState() as $payment)
         {{-- @php
             if($payment?->status == "approved" || $payment?->status == "received") $total_paid += $payment?->amount;
         @endphp --}}
         <tr>
            <td class="border border-slate-300 text-center p-3">{{$payment?->amount ." ". $payment?->bank_account_type}}</td>
         
            <td class="border border-slate-300 text-center p-3">
                <span class=" text-white p-0 px-2 rounded  @if($payment?->status == "pending") bg-blue-300  @elseif($payment?->status =='rejected') bg-red-500 @else bg-green-500 @endif ">{{$payment?->status}} </span>
            </td>
            <td class="border border-slate-300 text-center p-3">{{\Carbon\Carbon::createFromDate($payment?->created_at)->isoFormat('Y-m-d, HH:mm','Asia/Riyadh')}}</td>
            <td class="border border-slate-300 text-center p-3">{{\Carbon\Carbon::createFromDate($payment?->transfered_at)->isoFormat('Y-m-d, HH:mm','Asia/Riyadh')}}</td>

          </tr>
         @endforeach
         @endif
        </tbody>
        </table>
        <hr class="mt-8 mb-6">
        <div >
            @if($payment?->note)
            <strong class="text-red-500">{{trans('dash.note')}}:</strong> <br>
            <p>{{$payment?->note}}</p><br>
            @endif
        </div>
        <div class="flex items-center justify-between max-w-xl">
            <div>
              <h2 class="text-base lg:text-lg font-semibold text-gray-800  dark:text-gray-200 underline">{{trans('extra_dash.order_total')}} :</h2>
              <div class="mt-2 block">
                <span class=" text-white p-0 px-2 rounded   bg-blue-300   ">{{round($getRecord()->orderTotalAmount(), 4)." ".trans('dash.'.\Illuminate\Support\Str::lower($getRecord()->currency?->symbol))}}</span>
              </div>
              
          </div>
          @php
              $partitions = $getRecord()?->payment_partitions;
              $total_paid = 0;
              if(isset($partitions) && count($partitions))
              {
                foreach ($partitions as $partition) {
                    if($partition['status'] == 'paid') $total_paid+= $partition['amount'];
                }
              }
          @endphp
          <div class="">
            <h2 class="text-base lg:text-lg font-semibold text-gray-800 dark:text-gray-200 underline">{{trans('extra_dash.paid_amount')}} :</h2>
            <div class="mt-2 block">
                <span class=" text-white p-0 px-2 rounded   bg-green-500   "> {{round($total_paid, 4)." ".trans('dash.'.\Illuminate\Support\Str::lower($getRecord()->currency?->symbol))}} </span>
            </div>
            
        </div>
        <div class="">
            <h2 class="text-base lg:text-lg font-semibold text-gray-800 dark:text-gray-200 underline">{{trans('extra_dash.rest_amount')}} :</h2>
            <div class="mt-2 block">
                <span class=" text-white p-0 px-2 rounded   bg-red-500"> {{round($getRecord()->orderTotalAmount() - $total_paid, 4)." ".trans('dash.'.\Illuminate\Support\Str::lower($getRecord()->currency?->symbol))}} </span>
            </div>
            
        </div>
        </div>
      @else 
      <div class="bg-blue-300 text-white w-full p-2 rounded mb-2">
        {{trans('dash.no_payment_yet')}}
      </div>
      @endif
      
</x-dynamic-component>
