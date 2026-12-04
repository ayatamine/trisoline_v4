<div>

    
    
<div class="mb-3" style="overflow-x: scroll;-ms-overflow-style: none;  /* IE and Edge */
  scrollbar-width: none; " >
  <table class="border-collapse border border-slate-400 w-full ">
    <thead>
      <tr>
        <th class="border border-slate-300 p-3">{{trans('dash.id')}}</th>
        @if(auth()->check() && !auth()->user()->client)
        <th class="border border-slate-300 p-3">{{trans_choice('dash.client',1)}}</th>
       
        <th class="border border-slate-300 p-3">{{trans('dash.email')}}</th>
        @endif
        {{-- <th class="border border-slate-300 p-3">{{trans('dash.bank_name')}}</th>
        <th class="border border-slate-300 p-3">{{trans('dash.account_number')}}</th>
        <th class="border border-slate-300 p-3">{{trans('dash.swift_code')}}</th> --}}
        @if(isset($this->record?->services) && count($this->record?->services))
        <th class="border border-slate-300 p-3">{{trans('extra_dash.payment_method')}}</th>
        @endif
        <th class="border border-slate-300 p-3">{{trans('extra_dash.approve_status')}}</th>
        <th class="border border-slate-300 p-3">{{trans('dash.amount')}}</th>
        @if($getRecord()?->rejection_note)
        <th class="border border-slate-300 p-3">{{trans('dash.rejection_note')}}</th>
        @endif
        <th class="border border-slate-300 p-3">{{trans('dash.created_at')}}</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td class="border border-slate-300 text-center p-3">{{"TRSP".date('Y',strtotime($getRecord()?->created_at)).$getRecord()?->id}}</td>
        @if(auth()->check() && !auth()->user()->client)
        <td class="border border-slate-300 text-center p-3">{{$getRecord()?->client?->user?->name}}</td>
       
        <td class="border border-slate-300 text-center p-3">{{$getRecord()?->client?->user?->email}}</td>
        @endif
        {{-- <td class="border border-slate-300 text-center p-3">{{$getRecord()?->bank_name}}</td>
        <td class="border border-slate-300 text-center p-3">{{$getRecord()?->account_number}}</td>
        <td class="border border-slate-300 text-center p-3">{{$getRecord()?->swift_code}}</td> --}}
        @if(isset($this->record?->services) && count($this->record?->services))
        <td class="border border-slate-300 text-center p-3">
            <span class="  text-sm text-white p-1 px-2  rounded @if($getRecord()?->payment_method =='cash') bg-green-500  @else bg-red-500 @endif ">{{trans('extra_dash.'.$getRecord()?->payment_method)}} </span>
        </td>
        @endif
        <td class="border border-slate-300 text-center p-3">
            <span class="  text-sm text-white p-1 px-2  rounded  @if($getRecord()?->status == "pending") bg-blue-300  @elseif($getRecord()?->status =='rejected') bg-red-500 @else bg-green-500 @endif ">{{trans('dash.'.$getRecord()?->status)}} </span>
        </td>
        <td class="border border-slate-300 text-center p-3">
          @if($this->record?->services)
          @php
              $total = 0;
          @endphp
          @foreach ($this->record?->services as $service)
           @php
            $total += $service['amount'];
           @endphp
          @endforeach
          {{$total ." ". $getRecord()?->client?->default_currency}}
          @else
          {{$getRecord()?->amount." ". $getRecord()?->client?->default_currency}}
          @endif
        </td>
        @if($getRecord()?->rejection_note)
        <td class="border border-slate-300 text-center p-3">{{$getRecord()?->rejection_note}}</td>
        @endif
        <td class="border border-slate-300 text-center p-3">{{$getRecord()?->created_at}}</td>

      </tr>
 
    </tbody>
  </table>
  <hr class="mt-8">
  <div class="grid grid-cols-1 md:grid-cols-3 gap-3 mt-8">
    
      <div>
        <h2 class="text-lg font-semibold text-gray-800 dark:text-white underline capitalize">{{trans_choice('dash.payment',1)}}:</h2>
        <p class="text-base text-gray-600 dark:text-gray-200 mt-2">
        <strong class="ltr:mr-2 rtl:ml-2">{{trans('dash.type')}}:</strong><span class=" text-white p-0 px-1 rounded   bg-blue-500   "> {{$this->record?->type}} </span><br>
        <strong class="ltr:mr-2 rtl:ml-2">{{trans('dash.transfered_at')}}:</strong> {{\Carbon\Carbon::createFromDate($this->record?->transfered_at)->isoFormat('ddd,D MMM YYYY, HH:mm','Asia/Riyadh')}}<br>

        @if($this->record->order)
            <strong class="ltr:mr-2 rtl:ml-2">{{trans_choice('dash.order',1)}}:</strong> <a href="{{auth()->check() && auth()->user()->client ? route('filament.client.resources.orders.view',$this->record?->order?->id) : route('filament.admin.resources.orders.view',$this->record?->order?->id)}}" target="_blank" class="underline text-blue-400">{{$this->record?->order?->name}}</a><br>
        @endif
        <strong class="ltr:mr-2 rtl:ml-2">{{trans('dash.payment_reason')}}:</strong> {{$this->record?->payment_reason}}<br>
        <strong class="ltr:mr-2 rtl:ml-2">{{trans('dash.bank_account_type')}}:</strong> {{$this->record?->client->default_currency ?? $this->record?->bank_account_type}}<br>

      </div>
      <div>
        <h2 class="text-lg font-semibold text-gray-800 dark:text-white underline capitalize">{{trans('dash.receiving')}}:</h2>
        <p class="text-base text-gray-600 dark:text-gray-200 mt-2 ">
        <div class="flex  items-center text-gray-600  dark:text-gray-200">
          
          @if($this->record?->approved_by && auth()->user()->hasRole('super-admin')) 
            <strong class="ltr:mr-2 rtl:ml-2">{{trans('dash.approved_by')}}: </strong> 
            <a class="text-blue-400 underline capitalize mx-1 " href="{{url("/admin/users/".$this->record?->approved_by."/edit")}}">{{$this->record?->approvedBy->name}}</a>
          @endif
          {{-- @else 
          <strong class="ltr:mr-2 rtl:ml-2">{{trans('dash.status')}}:</strong> 
          <x-filament::badge size="xs">
          {{trans('dash.need_approvement')}}
          </x-filament::badge>  
          @endif<br> --}}
        </div>
        <div class=" text-gray-600  dark:text-gray-200">
          <strong class="ltr:mr-2 rtl:ml-2">{{trans('dash.approved_at')}}:</strong> 
        @if($this->record?->approved_at) {{\Carbon\Carbon::createFromDate($this->record?->approved_at)->isoFormat('ddd, D MMM YYYY, HH:mm','Asia/Riyadh')}} @else <span>/</span> @endif<br>
        </div>
        <div class=" text-gray-600  dark:text-gray-200">
          <strong class="ltr:mr-2 rtl:ml-2">{{trans('dash.received_at')}}:</strong> 
          @if($this->record?->received_at) {{\Carbon\Carbon::createFromDate($this->record?->received_at)->isoFormat('ddd, D MMM YYYY, HH:mm','Asia/Riyadh')}} @else <span>/</span> @endif<br>
        </div>
        @if($this->record?->rejected_at)
        <div class=" text-gray-600  dark:text-gray-200">
          <strong class="ltr:mr-2 rtl:ml-2">{{trans('dash.rejected_at')}}:</strong> 
           {{\Carbon\Carbon::createFromDate($this->record?->rejected_at)->isoFormat('ddd, D MMM YYYY, HH:mm','Asia/Riyadh')}} <br>
        </div>
        @endif
        </p>
      </div>
  </div>
  <hr class="mt-8">
  <div class=" mt-8">
    <h2 class="text-lg font-semibold text-gray-800 dark:text-white underline capitalize mb-2">{{trans('dash.documents')}}:</h2>
    @if($this->record?->documents && count($this->record?->documents))
    
        <div class="flex flex-wrap gap-3">
            @php
                function isImage($filePath) {
                    $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp'];
                    $extension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
                    return in_array($extension, $allowedExtensions);
                }
            @endphp
            @foreach ($this->record?->documents as $doc)
               @if(gettype($doc) == 'string')
                @if(isImage($doc))
                    <div style="height: 80px;width:80px" class="shadow-lg border flex justify-center items-center">
                        <a href="{{\Storage::url($doc)}}" target="_blink" style="color:blue;" class="text-sm underline">
                            <img src="{{\Storage::url($doc)}}" alt="{{$doc}}"  style="height:68px;width:68px">
                        </a>
                    </div>
                @else
                    <div style="height: 80px;width:80px;" class="shadow-lg border flex       justify-center items-center">
                        <a href="{{\Storage::url($doc)}}" target="_blink" style="color:blue;" class="text-sm underline">
                            <img src="{{asset('storage/file.svg')}}" alt="{{$doc}}" style="height: 50px">
                        </a>
                        
                    </div>
               
                @endif
              @endif
            @endforeach
        </div>
    @endif
  </div>
  <hr class="mt-8">
  <div class="mt-8" >
    @if($this->record?->note)
    <strong class="text-red-500">{{trans('dash.note')}}:</strong> <br>
    <p>{{$this->record?->note}}</p><br>
    @endif
  </div>

  @if($this->record?->services && count($this->record?->services) > 0)
  <h2 class="text-lg font-semibold text-gray-800 dark:text-white underline mb-3">{{trans('extra_dash.services_payments')}}:</h2>
  <table class="border-collapse border border-slate-400 w-full ">
    <thead>
      <tr>
        <th class="border border-slate-300 p-3">{{trans('extra_dash.service_name')}}</th>
        <th class="border border-slate-300 p-3">{{trans('dash.quantity')}}</th>
        <th class="border border-slate-300 p-3">{{trans('dash.amount')}} {{$this->record?->client?->default_currency}}</th>
      </tr>
    </thead>
    <tbody>
      
      @foreach ($this->record?->services as $service)
          
      <tr>
      <td class="border border-slate-300 text-center p-3">{{$service['name']}}</td>
      <td class="border border-slate-300 text-center p-3">{{$service['quantity']}}</td>
      <td class="border border-slate-300 text-center p-3">{{$service['amount']}} {{$this->record?->client?->default_currency}}</td>
      </tr>
      @endforeach
    </tbody>
  </table>
  <br><br>
  @endif
  @if($this->record?->rejection_note)
  <div class="mt-3">
    <h2 class="text-lg font-semibold text-danger underline">{{trans('dash.rejection_note')}}:</h2>
    <div class="mt-3 block">
        <span class=" text-white p-2 py-1 rounded   "> {{$this->record?->rejection_note}} </span>
    </div>
    
  </div>
  @endif
</div>
</div>

