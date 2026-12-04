<x-dynamic-component :component="$getEntryWrapperView()" :entry="$entry" class="overflow-auto">


<div class="w-full">
  @php
      $total_paid = 0;  
  @endphp
  <!-- Table for larger screens -->
  @if($getRecord()?->payment_partitions)
  <table class="border-collapse border border-slate-400 w-full hidden xl:table">
      <thead>
            <tr>
              <th class="border border-slate-300 p-3">{{trans('dash.date')}}</th>
              <th class="border border-slate-300 p-3">{{trans('dash.amount')}} ({{$getRecord()?->currency?->name}})</th>
              <th class="border border-slate-300 p-3">{{trans('dash.status')}}</th>
            </tr>
        </thead>
             
        <tbody>
          <tr>
           
            @foreach (($getRecord()?->payment_partitions ?? []) as $partition)
            @php
                if($partition['status'] == 'paid') $total_paid+= $partition['amount'];
            @endphp
                <tr >
                  <td class="border border-slate-300 p-3 text-center">{{ $partition['date'] }}</td>
                  <td class="border border-slate-300 p-3 text-center">{{ round($partition['amount'],4) }}</td>
                  <td class="border border-slate-300 p-3 text-center @if($partition['status'] == 'paid') bg-green-500 @endif" style="@if($partition['status'] == 'unpaid') background-color:#f59e0b @endif">{{ trans('dash.'.$partition['status']) }}</td>
                </tr>
            @endforeach
            
          </tr>
      </tbody>
  </table>
  <div class="flex items-center justify-between max-w-xl mt-5">
    <div>
      <h2 class="text-base lg:text-lg font-semibold text-gray-800  dark:text-gray-200 underline">{{trans('extra_dash.order_total')}} :</h2>
      <div class="mt-2 block">
        <span class=" text-white p-0 px-2 rounded   bg-blue-300   ">{{round($getRecord()->orderTotalAmount(), 4)." ".trans('dash.'.\Illuminate\Support\Str::lower($getRecord()->currency?->symbol))}}</span>
      </div>
      
  </div>
  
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
    <div class="w-full">
      <p>{{trans('extra_dash.no_payment_partitions_yet')}}</p>
    </div>
  @endif
</div>

</x-dynamic-component>
