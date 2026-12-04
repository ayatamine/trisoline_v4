<x-dynamic-component :component="$getEntryWrapperView()" :entry="$entry"   class="overflow-auto">

  <style>
    #client_info{background: #e6e6e6;}
    .dark #client_info{background: #323232}
  </style>
  @if(auth()->user()->is_admin)
  <h2 class="text-base xl:text-xl  font-bold text-gray-900 dark:text-white mb-3">
    {{trans('dash.client_info')}}
  </h2>
  <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 border p-3" id="client_info">
    <div>
      <strong class="text-base p-3 font-bold">{{ trans('dash.name') }}:</strong>
      <span class="text-center text-base p-3">{{ $getRecord()?->business_name }}</span>
    </div>
    <div>
      <strong class="text-base p-3 font-bold">{{ trans('dash.just_email') }}:</strong>
      <span class="text-center text-base p-3">{{ $getRecord()?->email ?? $getRecord()?->client?->user?->email }}</span>
    </div>
    <div>
      <strong class="text-base p-3 font-bold">{{ trans('dash.phone') }}:</strong>
      <span class="text-center text-base p-3">{{ $getRecord()?->phone_number }}</span>
    </div>
    <div>
      <strong class="text-base p-3 font-bold">{{ trans('dash.address') }}:</strong>
      <span class="text-center text-base p-3">{{ $getRecord()?->full_address }}</span>
    </div>
  </div>
  <br><br><br>
  @endif
  

  
  <div class="w-full">
    <!-- Standard table for larger screens -->
    <table class="border-collapse border border-slate-400 w-full table-auto hidden  xl:table">
      <thead>
        <tr>
          <th class="border border-slate-300 text-xs p-3">{{ trans('dash.id') }}</th>
          <th class="border border-slate-300 text-xs p-3">{{ trans('dash.service_type') }}</th>
          <th class="border border-slate-300 text-xs p-3">{{ trans('dash.country') }}</th>
          <th class="border border-slate-300 text-xs p-3">{{ trans('dash.available_budget') }}</th>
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
          <td class="border border-slate-300 text-center text-xs p-3">{{ "TRSQ".date('Y',strtotime($getRecord()?->created_at)).$getRecord()?->id }}</td>
          <td class="border border-slate-300 text-center text-xs p-3">{{ trans('dash.'.$getRecord()?->service_type) }}</td>
          <td class="border border-slate-300 text-center text-xs p-3">{{ $getRecord()?->country }}</td>
          <td class="border border-slate-300 text-center text-xs p-3">
            {{ $getRecord()?->available_budget }} {{ $getRecord()?->currency }}
          </td>
          <td class="border border-slate-300 text-center text-xs p-3">
            <span class="text-white p-2 rounded @if($getRecord()?->status == 'pending') bg-blue-300 @elseif($getRecord()?->status == 'rejected') bg-red-500 @else bg-success @endif">
              {{ trans('dash.'.$getRecord()?->status) }}
            </span>
          </td>
          @if ($getRecord()?->rejection_note)
            <td class="border border-slate-300 text-center text-xs p-3">{{ $getRecord()?->rejection_note }}</td>
          @endif
          <td class="border border-slate-300 text-center text-xs p-3">{{ $getRecord()?->created_at }}</td>
          <td class="border border-slate-300 text-center text-xs p-3">
            @if($getRecord()?->containers)
            @foreach ($getRecord()?->containers as $container)
              <div class="my-2">
                <strong>{{ trans('dash.' . $container['type']) }} : </strong>
                <span class="bg-green-500 px-1  rounded text-white" style="font-size:x-small">{{ $container['count'] }}</span>
              </div>
            @endforeach
            @endif
          </td>
        </tr>
      </tbody>
    </table>
  
    <!-- Stacked layout for smaller screens -->
    <div class="grid gap-4  xl:hidden">
      <div class="p-4 border border-slate-300  text-base rounded">
        <strong class="underline ">{{ trans('dash.service_type') }}:</strong> {{ trans('dash.'.$getRecord()?->service_type) }}
      </div>
      <div class="p-4 border border-slate-300  text-base rounded">
        <strong class="underline ">{{ trans('dash.business_name') }}:</strong> {{ $getRecord()?->business_name }}
      </div>
      <div class="p-4 border border-slate-300  text-base rounded">
        <strong class="underline ">{{ trans('dash.legal_representative_name') }}:</strong> {{ $getRecord()?->legal_representative_name }}
      </div>
      <div class="p-4 border border-slate-300  text-base rounded">
        <strong class="underline ">{{ trans('dash.country') }}:</strong> {{ $getRecord()?->country }}
      </div>
      <div class="p-4 border border-slate-300  text-base rounded">
        <strong class="underline ">{{ trans('dash.address') }}:</strong> {{ $getRecord()?->full_address }}
      </div>
      <div class="p-4 border border-slate-300  text-base rounded">
        <strong class="underline ">{{ trans('dash.phone') }}:</strong> {{ $getRecord()?->phone_number }}
      </div>
      <div class="p-4 border border-slate-300  text-base rounded">
        <strong class="underline ">{{ trans('dash.email') }}:</strong> {{ $getRecord()?->email }}
      </div>
      <div class="p-4 border border-slate-300  text-base rounded">
        <strong class="underline ">{{ trans('dash.available_budget') }}:</strong> {{ $getRecord()?->available_budget }} {{ $getRecord()?->currency }}
      </div>
      <div class="p-4 border border-slate-300  text-base rounded">
        <strong class="underline ">{{ trans('dash.status') }}:</strong>
        <span class="text-white p-1 md:p-2 rounded @if($getRecord()?->status == 'pending') bg-blue-300 @elseif($getRecord()?->status == 'rejected') bg-red-500 @else bg-success @endif">
          {{ trans("dash.".$getRecord()?->status) }}
        </span>
      </div>
      @if ($getRecord()?->rejection_note)
        <div class="p-4 border border-slate-300  text-base rounded">
          <strong class="underline ">{{ trans('dash.rejection_note') }}:</strong> {{ $getRecord()?->rejection_note }}
        </div>
      @endif
      <div class="p-4 border border-slate-300  text-base rounded">
        <strong class="underline ">{{ trans('dash.created_at') }}:</strong> {{ \Carbon\Carbon::parse($getRecord()?->created_at)->format('d M Y, h:i A') }}
      </div>
      <div class="p-4 border border-slate-300  text-base rounded">
        <strong class="underline ">{{ trans('dash.containers_count') }}:</strong>
        @if($getRecord()?->containers)
        @foreach ($getRecord()?->containers as $container)
          <div class="my-2">
            <strong class="underline ">{{ trans('dash.' . $container['type']) }} : </strong>
            <span class="bg-green-500 p-1 rounded text-white">{{ $container['count'] }}</span>
          </div>
        @endforeach
        @endif
      </div>
    </div>
  </div>
  
</x-dynamic-component>