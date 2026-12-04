<div>

    
    
<div class="mb-3" style="overflow-x: scroll;-ms-overflow-style: none;  /* IE and Edge */
  scrollbar-width: none; " >
  <table class="border-collapse border border-slate-400 w-full ">
    <thead>
      <tr>
         <th class="border border-slate-300 p-3">{{trans('dash.id')}}</th>
        @if(auth()->check() && !auth()->user()->client)
        <th class="border border-slate-300 p-3">{{trans_choice('dash.client',1)}}</th>
        @endif
        @if($getRecord()?->order_id)
        <th class="border border-slate-300 p-3">{{trans_choice('dash.order',1)}}</th>
        @endif
        @if($getRecord()?->payment_id)
        <th class="border border-slate-300 p-3">{{trans_choice('dash.payment',1)}}</th>
        @endif
        <th class="border border-slate-300 p-3">{{trans('dash.complaint_reason')}}</th>
        <th class="border border-slate-300 p-3">{{trans('dash.status')}}</th>
      
        @if($getRecord()?->rejection_note)
        <th class="border border-slate-300 p-3">{{trans('dash.rejection_note')}}</th>
        @endif
        <th class="border border-slate-300 p-3">{{trans('dash.created_at')}}</th>
        <th class="border border-slate-300 p-3">{{trans('dash.updated_at')}}</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td class="border border-slate-300 text-center p-3">{{"TRSC".date('Y',strtotime($getRecord()?->created_at)).$getRecord()?->id}}</td>
        @if(auth()->check() && !auth()->user()->client)
        <td class="border border-slate-300 text-center p-3">{{$getRecord()?->user?->name}}</td>
        @endif
        @if($getRecord()?->order_id)
        <td class="border border-slate-300 text-center p-3">{{$getRecord()?->order?->name}}</td>
        @endif
        @if($getRecord()?->payment_id)
        @if(auth()->user()->client)
        <td class="border border-slate-300 text-center p-3 text-blue-500 underline text-semibold"><a href="{{route('filament.client.resources.payments.view',[$getRecord()?->payment?->id])}}">#{{$getRecord()?->payment?->id}}</a></td>
        @else
        <td class="border border-slate-300 text-center p-3 text-blue-500 underline text-semibold"><a href="{{route('filament.admin.resources.payments.view',[$getRecord()?->payment?->id])}}">#{{$getRecord()?->payment?->id}}</a></td>
        @endif
        @endif
        <td class="border border-slate-300 text-center p-3">{{$getRecord()?->reason}}</td>
        <td class="border border-slate-300 text-center p-3">
          <span class="text-sm text-white p-1 rounded 
            @if($getRecord()?->status == 'open') bg-blue-500 
            @elseif($getRecord()?->status == 'under_review') bg-[#3b82f6]
            @elseif($getRecord()?->status == 'resolved') bg-[#34d399] 
            @elseif($getRecord()?->status == 'closed') bg-[#ef4444] 
            @endif">
            {{ trans('dash.' . $getRecord()?->status) }}
        </span>
            {{-- <span class=" text-sm text-white p-1 rounded  @if($getRecord()?->status == "under_review") bg-blue-300  @elseif($getRecord()?->status =='closed') bg-red-500 @else bg-green-500 @endif ">{{trans('dash.'.$getRecord()?->status)}} </span> --}}
        </td>
       
        <td class="border border-slate-300 text-center p-3">{{\Carbon\Carbon::createFromDate($getRecord()?->created_at)->isoFormat('ddd, D MMM YYYY, HH:mm','Asia/Riyadh')}}</td>
        <td class="border border-slate-300 text-center p-3">{{\Carbon\Carbon::createFromDate($getRecord()?->updated_at)->isoFormat('ddd, D MMM YYYY, HH:mm','Asia/Riyadh')}}</td>

      </tr>
 
    </tbody>
  </table>
  <div  class="mt-8">
    <h2 class="text-lg font-semibold text-gray-800 dark:text-white underline capitalize mb-2">{{trans('dash.content')}}:</h2>
    <p>{{$getRecord()?->content}}</p><br>
  </div>
  <hr class="mt-8 mb-8">
  <div class=" mt-8">
    <h2 class="text-lg font-semibold text-gray-800 dark:text-white underline capitalize mb-2">{{trans('dash.documents')}}:</h2>
    @if(isset($this->record?->documents) && count($this->record?->documents))
    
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
  <div  class="mt-8">
    @if($getRecord()?->resolved_at)
    <strong class="text-green-500">{{trans('dash.resolved_at')}}:</strong> <br>
    <p>{{\Carbon\Carbon::createFromDate($getRecord()?->resolved_at)->isoFormat('ddd, D MMM YYYY, HH:mm','Asia/Riyadh')}}</p><br>
    @endif
  </div>
  <div  class="mt-3">
    @if($getRecord()?->resolution_summary)
    <strong class="text-green-500">{{trans('dash.resolution_summary')}}:</strong> <br>
    <p>{{$getRecord()?->resolution_summary}}</p><br>
    @endif
  </div>
</div>
</div>

