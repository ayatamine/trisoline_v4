<x-dynamic-component :component="$getEntryWrapperView()" :entry="$entry">
  {{-- <div>
      {{ $getState() }}
  </div> --}}
  <div class="p-0 md:p-4 mt-4">
      <div class="container">
        <div class="flex flex-col md:grid grid-cols-12 text-gray-50">
          
          <div class="flex md:contents">
              <div class="col-start-2 col-end-4 mr-5 md:mr-10 md:mx-auto relative">
                <div class="h-full w-6 flex items-center justify-center">
                  <div class="h-full w-1 @if($getState() != "pending" &&  $getState() != "rejected") bg-green-500 @else bg-blue-300 @endif pointer-events-none text-white"></div>
                </div>
                <div class="w-6 h-6 absolute top-1/2 -mt-3 rounded-full  @if($getState() != "pending" &&  $getState() != "rejected") bg-green-500 @else bg-blue-300 @endif shadow text-center text-white ">
                  <i class="fas fa-exclamation-circle text-gray-400"></i>
                </div>
              </div>
              <div class=" @if($getState() != "pending" &&  $getState() != "rejected") bg-green-500 @else bg-blue-300 @endif col-start-4 col-end-12 p-2 px-4 md:p-4 rounded-xl my-4 mr-auto shadow-md w-full text-white">
                <h3 class="font-semibold text-base lg:text-lg mb-1 ">{{trans("dash.pending")}}</h3>
                <p class="leading-tight text-sm lg:text-base text-justify">
                {{\Carbon\Carbon::createFromDate($getRecord()->created_at)->isoFormat('D MMM YYYY, h:mm A')}}
                </p>
              </div>
          </div>
        
          <div class="flex md:contents">
            <div class="col-start-2 col-end-4 mr-5 md:mr-10 md:mx-auto relative">
              <div class="h-full w-6 flex items-center justify-center">
                <div class="h-full w-1 @if(in_array($getState(),['approved','inspected','completed','refunded']))  bg-green-500 text-white @else bg-gray-300 dark:bg-gray-500 @endif pointer-events-none"></div>
              </div>
              <div class="w-6 h-6 absolute top-1/2 -mt-3 rounded-full  @if(in_array($getState(),['approved','inspected','completed','refunded']))  bg-green-500 text-white @else bg-gray-300 dark:bg-gray-500 @endif shadow text-center">
                <i class="fas fa-check-circle text-white"></i>
              </div>
            </div>
            <div class=" @if(in_array($getState(),['approved','inspected','completed','refunded']))  bg-green-500 text-white @else bg-gray-300 dark:bg-gray-500 @endif  col-start-4 col-end-12 p-2 px-4 md:p-4 rounded-xl my-4 mr-auto shadow-md w-full ">
              <h3 class="font-semibold text-base lg:text-lg mb-1">{{trans('dash.order_approved')}}</h3>
              <p class="leading-tight text-sm lg:text-base text-justify w-full">
                 @if($getRecord()->approved_at) {{\Carbon\Carbon::createFromDate($getRecord()->approved_at)->isoFormat('D MMM YYYY, h:mm A')}} @endif
              </p>
            </div>
          </div>
          <div class="flex md:contents">
              <div class="col-start-2 col-end-4 mr-5 md:mr-10 md:mx-auto relative">
                <div class="h-full w-6 flex items-center justify-center">
                  <div class="h-full w-1  @if(in_array($getState(),['inspected','completed','refunded']))  bg-green-500 text-white @else bg-gray-300 dark:bg-gray-500 @endif pointer-events-none"></div>
                </div>
                <div class="w-6 h-6 absolute top-1/2 -mt-3 rounded-full  @if(in_array($getState(),['inspected','completed','refunded']))  bg-green-500 text-white @else bg-gray-300 dark:bg-gray-500 @endif shadow text-center">
                  <i class="fas fa-check-circle text-white"></i>
                </div>
              </div>
              <div class=" @if(in_array($getState(),['inspected','completed','refunded']))  bg-green-500 text-white @else bg-gray-300 dark:bg-gray-500 @endif  col-start-4 col-end-12 p-2 px-4 md:p-4 rounded-xl my-4 mr-auto shadow-md w-full  ">
                <h3 class="font-semibold text-base lg:text-lg mb-1">{{trans('dash.inspected')}} </h3>
                <p class="leading-tight text-justify">
                    @if($getRecord()->inspected_at) {{\Carbon\Carbon::createFromDate($getRecord()->inspected_at)->isoFormat('D MMM YYYY, h:mm A')}} @endif
                </p>
              </div>
            </div>

          <div class="flex md:contents">
            <div class="col-start-2 col-end-4 mr-5 md:mr-10 md:mx-auto relative">
              <div class="h-full w-6 flex items-center justify-center">
                <div class="h-full w-1  @if(in_array($getState(),['inspected','completed','refunded']))  bg-green-500 text-white @else bg-gray-300 dark:bg-gray-500 @endif pointer-events-none"></div>
              </div>
              <div class="w-6 h-6 absolute top-1/2 -mt-3 rounded-full  @if(in_array($getState(),['inspected','completed','refunded']))  bg-green-500 text-white @else bg-gray-300 dark:bg-gray-500 @endif shadow text-center">
                <i class="fas fa-check-circle text-white"></i>
              </div>
            </div>
            <div class=" @if(in_array($getState(),['inspected','completed','refunded']))  bg-green-500 text-white @else bg-gray-300 dark:bg-gray-500 @endif  col-start-4 col-end-12 p-2 px-4 md:p-4 rounded-xl my-4 mr-auto shadow-md w-full  ">
              <h3 class="font-semibold text-base lg:text-lg mb-1">{{trans('dash.order_completed')}} </h3>
              <p class="leading-tight text-sm lg:text-base text-justify">
                  @if($getRecord()->completed_at) {{\Carbon\Carbon::createFromDate($getRecord()->completed_at)->isoFormat('D MMM YYYY, h:mm A')}} @endif
              </p>
            </div>
          </div>
  
          <div class="flex md:contents">
            <div class="col-start-2 col-end-4 mr-5 md:mr-10 md:mx-auto relative">
              <div class="h-full w-6 flex items-center justify-center">
                <div class="h-full w-1 @if($getState() == "rejected") bg-red-500 text-white @else bg-gray-300 dark:bg-gray-500   @endif pointer-events-none"></div>
              </div>
              <div class="w-6 h-6 absolute top-1/2 -mt-3 rounded-full @if($getState() == "rejected") bg-red-500 text-white @else bg-gray-300 dark:bg-gray-500   @endif shadow text-center">
                <i class="fas fa-times-circle text-white"></i>
              </div>
            </div>
            <div class="@if($getState() == "rejected") bg-red-500 text-white @else bg-gray-300 dark:bg-gray-500   @endif col-start-4 col-end-12 p-2 px-4 md:p-4 rounded-xl my-4 mr-auto shadow-md w-full">
              <h3 class="font-semibold text-base lg:text-lg mb-1 text-gray-50">{{trans('dash.rejected')}}</h3>
              <p class="leading-tight text-sm lg:text-base text-justify">
                  @if($getRecord()->rejected_at)
                   {{\Carbon\Carbon::createFromDate($getRecord()->rejected_at)->isoFormat('D MMM YYYY, h:mm A')}}
                  <div class="my-2">
                    <strong>{{trans('dash.rejection_note')}} </strong>  
                    <p class="border rounded my-2 block p-3">
                      {{$getRecord()->rejection_note}}
                    </p>
                  </div>
                   @endif
              </p>
            </div>
          </div>
  
        </div>
      </div>
    </div>
</x-dynamic-component>
