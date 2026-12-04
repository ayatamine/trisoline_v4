<x-dynamic-component :component="$getEntryWrapperView()" :entry="$entry" class="overflow-auto">

    

<div class="w-full">
  <!-- Table for larger screens -->
  <table class="border-collapse border border-slate-400 w-full hidden xl:table">
      <thead>
          <tr>
              <th class="border border-slate-300 text-xs p-3">{{ trans('dash.id') }}</th>
              <th class="border border-slate-300 text-xs p-3">{{ trans('dash.order_name') }}</th>
              <th class="border border-slate-300 text-xs p-3">{{ trans_choice('dash.client',1) }}</th>
              {{-- <th class="border border-slate-300 text-xs p-3">{{ trans('dash.expected_delivery_date') }}</th> --}}
              <th class="border border-slate-300 text-xs p-3">{{ trans('dash.address') }}</th>
              <th class="border border-slate-300 text-xs p-3">{{ trans_choice('dash.currency',1) }}</th>
              @if ($getRecord()?->currency_id != \App\Models\Currency::whereSymbol('USD')->first()->id)
              <th class="border border-slate-300 text-xs p-3">{{ trans('dash.exchange_rate') }}</th>
              @endif
              <th class="border border-slate-300 text-xs p-3">{{ trans('dash.status') }}</th>
              @if ($getRecord()?->rejection_note)
              <th class="border border-slate-300 text-xs p-3">{{ trans('dash.rejection_note') }}</th>
              @endif
              <th class="border border-slate-300 text-xs p-3">{{ trans('dash.created_at') }}</th>
              <th class="border border-slate-300 text-xs p-3">{{ trans('dash.containers_count') }}</th>
          </tr>
      </thead>
      <tbody>
          <tr>
              <td class="border border-slate-300 text-xs text-center p-3">{{ "TRSO".date('Y',strtotime($getRecord()?->created_at)).$getRecord()?->id }}</td>
              <td class="border border-slate-300 text-xs text-center p-3">{{ $getRecord()?->name }}</td>
              <td class="border border-slate-300 text-xs text-center p-3">{{ $getRecord()?->client?->user?->name }}</td>
              {{-- <td class="border border-slate-300 text-xs text-center p-3">{{ date('Y-m-d',strtotime($getRecord()?->expected_delivery_date)) ?? "" }}</td> --}}
              <td class="border border-slate-300 text-xs text-center p-3">{{ $getRecord()?->shippingAddress?->full_address }}</td>
              <td class="border border-slate-300 text-xs text-center p-3">{{ $getRecord()?->currency?->name }}</td>
              @if ($getRecord()?->currency_id != \App\Models\Currency::whereSymbol('USD')->first()->id)
              <td class="border border-slate-300 text-xs text-center p-3">{{ $getRecord()?->exchange_rate }}</td>
              @endif
              <td class="border border-slate-300 text-xs text-center p-3">
                  <span
                      class="text-white p-1 md:p-2 rounded @if ($getRecord()?->status == 'pending') bg-blue-300 @elseif ($getRecord()?->status == 'rejected') bg-red-500 @else bg-green-500 @endif">
                      {{ trans('dash.'.$getRecord()?->status) }}
                  </span>
              </td>
              @if ($getRecord()?->rejection_note)
              <td class="border border-slate-300 text-xs text-center p-3">{{ $getRecord()?->rejection_note }}</td>
              @endif
              <td class="border border-slate-300 text-xs text-center p-3">{{ $getRecord()?->created_at }}</td>
              <td class="border border-slate-300 text-xs text-center p-3">
                  @foreach (($getRecord()?->containers ?? []) as $container)
                  <div class="my-2">
                      <strong>{{ trans('dash.' . $container['type']) }} : </strong>
                      <span class="bg-green-500 px-1  rounded text-white" style="font-size:x-small">{{ $container['count'] }}</span>
                  </div>
                  @endforeach
              </td>
          </tr>
      </tbody>
  </table>

  <!-- Stacked layout for smaller screens -->
  <div class="grid gap-4 xl:hidden">
      <div class="p-4 border border-slate-300 text-base rounded">
          <strong class="underline ">{{ trans('dash.name') }}:</strong> {{ $getRecord()?->name }}
      </div>
      <div class="p-4 border border-slate-300 text-base rounded">
          <strong class="underline ">{{ trans('dash.email') }}:</strong> {{ $getRecord()?->client?->user?->email }}
      </div>
      <div class="p-4 border border-slate-300 text-base rounded">
          <strong class="underline ">{{ trans('dash.expected_delivery_date') }}:</strong> {{ $getRecord()?->expected_delivery_date }}
      </div>
      <div class="p-4 border border-slate-300 text-base rounded">
          <strong class="underline ">{{ trans('dash.real_delivery_date') }}:</strong> {{ $getRecord()?->real_delivery_date }}
      </div>
      <div class="p-4 border border-slate-300 text-base rounded">
          <strong class="underline ">{{ trans('dash.address') }}:</strong> {{ $getRecord()?->shippingAddress?->full_address }}
      </div>
      <div class="p-4 border border-slate-300 text-base rounded">
          <strong class="underline ">{{ trans('dash.currency') }}:</strong> {{ $getRecord()?->currency?->name }}
      </div>
      @if ($getRecord()?->currency_id != \App\Models\Currency::whereSymbol('USD')->first()->id)
      <div class="p-4 border border-slate-300 text-base rounded">
          <strong class="underline ">{{ trans('dash.exchange_rate') }}:</strong> {{ $getRecord()?->exchange_rate }}
      </div>
      @endif
      <div class="p-4 border border-slate-300 text-base rounded">
          <strong class="underline ">{{ trans('dash.status') }}:</strong>
          <span
              class="text-white p-1 md:p-2 rounded @if ($getRecord()?->status == 'pending') bg-blue-300 @elseif ($getRecord()?->status == 'rejected') bg-red-500 @else bg-green-500 @endif">
              {{ trans('dash.'.$getRecord()?->status) }}
          </span>
      </div>
      @if ($getRecord()?->rejection_note)
      <div class="p-4 border border-slate-300 text-base rounded">
          <strong class="underline ">{{ trans('dash.rejection_note') }}:</strong> {{ $getRecord()?->rejection_note }}
      </div>
      @endif
      <div class="p-4 border border-slate-300 text-base rounded">
          <strong class="underline ">{{ trans('dash.created_at') }}:</strong> {{ $getRecord()?->created_at }}
      </div>
      <div class="p-4 border border-slate-300 text-base rounded">
          <strong class="underline ">{{ trans('dash.containers_count') }}:</strong>
          @if($getRecord()?->containers)
          @foreach (($getRecord()?->containers ?? []) as $container)
          <div class="my-2 text-base">
              <strong class="underline ">{{ trans('dash.' . $container['type']) }} : </strong>
              <span class="bg-green-500 p-1 rounded text-white">{{ $container['count'] }}</span>
          </div>
          @endforeach
          @endif
      </div>
  </div>
</div>

</x-dynamic-component>
