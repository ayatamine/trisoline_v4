<div class="px-4 py-3 bg-gray-100 dark:bg-gray-900 rounded-lg">
  <x-filament-tables::columns.layout
      :components="$getComponents()"
      :record="$getRecord()"
      :record-key="(string) $getRecord()->getKey()"
  />
  @php
      $order = $getRecord();
  @endphp

  <div class="p-0 lg:p-5 mb-5 block bg-white dark:bg-gray-900 shadow-md border rounded-3xl w-full" >
    
      <div class="block w-full">
          <style>.ps-2.pe-4.block.w-full{display:none !important} .order-flex a:not(.underline){display:none}</style>
           <div class="xl:flex items-center justify-start gap-8 text-gray-900 dark:text-white w-full py-5 px-6 text-sm md:!text-base order-flex">
              <div class="flex items-center gap-2 font-semibold lg:text-xl">
                  {{-- <img class="w-10 h-10 rounded-full" src="http://localhost:1313/images/products/imac.png" alt=" avatar"> --}}
                  {{-- {{trans('dash.order_id')}} --}}
                  @php
                      $type = auth()->user()->is_admin ? 'admin' : 'client';
                      $url = route("filament.$type.resources.orders.view",['record'=>$order->id]);
                  @endphp
                  <a href="{{$url}}" class="underline">#{{"TRS".date('Y',strtotime($order->created_at)).$order->id}}  {{$order->name ?? ''}}</a>
              </div>
              
              <div class="">
                <span class="block my-2 lg:my-0   "><strong> {{trans('dash.Expected_Delivery_Date')}} </strong> {{\Carbon\Carbon::parse($order->expected_delivery_date)->format('Y-m-d')}}</span>
              </div>
           </div>
           <div class="md:flex items-center text-sm md:!text-base  justify-start gap-8 text-gray-900 dark:text-white w-full py-5 px-6">
            <span><strong> {{trans_choice('dash.client',1)}} : </strong> {{$order->client?->user?->name}}</span>
           </div>
           <div class="md:flex items-center justify-start gap-8 text-sm md:!text-base  text-gray-900 dark:text-white w-full py-5 px-6">
              <span><strong> {{trans('dash.payment_status')}} : </strong> </span>
              @php
                  $status = $order->payment_status;
                        switch ($status) {
                            case trans('dash.paid'):
                                $color = 'success';
                                break;
                            case trans('dash.partially_paid'):
                                $color = 'warning';
                                break;
                            default:
                                $color = 'danger';
                                break;
                        }
              @endphp
              <x-filament::badge size="xl" class="w-auto"   :color="$color">
                  {{$order->payment_status}}
                </x-filament::badge>
           </div>
           <div class="md:flex items-center text-sm md:!text-base  justify-start gap-8 text-gray-900 dark:text-white w-full py-5 px-6">
              <span><strong> {{trans('dash.order_date')}} : </strong> {{$order->created_at}}</span>
           </div>
           <div class="md:flex items-center justify-start gap-8 text-sm md:!text-base  text-gray-900 dark:text-white w-full py-5 px-6">
              <span><strong> {{trans('dash.status')}} : </strong></span> 
       
              @if(in_array($order->status,["refunded",'rejected']))
              <x-filament::badge size="xl"     :color=" 'danger'" >
                {{trans("dash.".$order->status)}}
              </x-filament::badge>
              @elseif($order->status == 'completed')
              <x-filament::badge size="xl"     :color="'success'" >
                {{trans("dash.order_completed")}}
              </x-filament::badge>
              @else
              <x-filament::badge size="xl"     :color="'primary'" >
                {{trans("dash.".$order->status)}}
              </x-filament::badge>
              @endif
           </div>
           @php
                $date = null;
                switch ($order->status) {
                    case 'approved':
                          $date =  $order->approved_at;
                          $status = "approved_at";
                        break;
                    case 'inspected':
                          $date =  $order->inspected_at;
                          $status = "inspected_at";
                        break;
                    case 'completed':
                          $date =  $order->completed_at;
                          $status = "completed_at";
                        break;
                    case 'rejected':
                          $date =  $order->rejected_at;
                          $status = "rejected_at";
                        break;
                    
                    default:
                        # code...
                        break;
                }
           @endphp
           @if($order->status !== "pending")
           <div class="md:flex items-center justify-start gap-8 text-sm md:!text-base  text-gray-900 dark:text-white w-full py-5 px-6">
              <span><strong> {{trans("dash.$status")}} : </strong></span> 
              @if(in_array($order->status,["refunded",'rejected']))
              <x-filament::badge size="xl"     :color="'danger'" >
                {{date('Y-m-d',strtotime($date))}}
              </x-filament::badge>
              @else
              <x-filament::badge size="xl"     :color="'primary'" >
                {{date('Y-m-d',strtotime($date))}}
              </x-filament::badge>
              @endif
           </div>
           @endif
           <div class="md:flex items-center justify-start gap-8 text-sm md:!text-base  text-gray-900 dark:text-white w-full py-5 px-6">
              <span><strong> {{trans('dash.containers_count')}} : </strong></span> 
              <x-filament::badge size="xl"     :color="'success'" >
                @php
                      $coontainers_list=[];
                      if(count($order->containers ?? []))
                      {
                        foreach ($order->containers as $container) {
                                array_push($coontainers_list,"".trans('dash.'.$container['type']) .":".  $container['count']."");
                                // if ($container['count']) {
                                //     $coontainers_list += (int)$container['count'];
                                // }
                        }
                      }
                @endphp
                {{implode(' / ',$coontainers_list)}}
            </x-filament::badge>
           </div>
           {{-- <a href="contact.html" class="text-primary-600 text-sm underline">{{trans('dash.Expected_Delivery_Date')}}</a> --}}
      </div>
      {{-- <div class="bg-white pb-4 antialiased dark:bg-gray-900 ">
          <form action="#" class="mx-auto  px-4 2xl:px-0">
            <div class="md:flex justify-between gap-4">
        
              
        
              <div class="mt-6 sm:mt-8 w-full lg:w-2/3 border rounded-lg">
                <div class="relative overflow-x-auto border-b border-gray-200 dark:border-gray-800">
                  <table class="w-full text-left font-medium text-gray-900 dark:text-white md:table-fixed">
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                      @php
                          $total = 0;
                      @endphp
                      @foreach ($order->products as $product)
                          
                      @php
                          $total+=$product->price;
                      @endphp
                      <tr>
                        <td class="whitespace-nowrap p-3 md:p-4 ">
                          <div class="flex items-center gap-4">
                            <a href="#" class="flex items-center aspect-square w-8 h-8 shrink-0 drop-shadow-lg  shadow-lg">
                              <img class="h-auto w-full max-h-full" 
                               @if($product->thumbnail  && $product->thumbnail!='') src="{{asset("storage/$product->thumbnail")}}" @else src="https://flowbite.s3.amazonaws.com/blocks/e-commerce/imac-front-dark.svg" @endif
                               alt="{{$product->name}}" />
                            </a>
                            <a href="#" class="hover:underline text-sm">{{$product->name}}</a>
                          </div>
                        </td>
        
                        <td class="p-3 md:p-4 text-sm md:text-base font-normal text-gray-900 dark:text-white text-center">x{{$product->quantity}}</td>
        
                        <td class="p-3 md:p-4 text-right text-sm md:text-base font-bold text-gray-900 dark:text-white text-end">{{$order->currency->symbol}} {{$product->price}}</td>
                      </tr>
                      
                      @endforeach
                      
        
                    </tbody>
                  </table>
                </div>
        
                <div class="mt-4 space-y-6 p-6 ">
                  <h4 class="text-base md:text-lg font-semibold text-gray-900 dark:text-white">{{trans('dash.Expected_Delivery_Date')}}</h4>
        
                  <div class="space-y-4">
                    <div class="space-y-2">
                      <dl class="flex items-center justify-between gap-4">
                        <dt class="text-sm md:text-base text-gray-500 dark:text-gray-400">{{trans('dash.Original_price')}}</dt>
                        <dd class="text-sm md:text-base font-medium text-gray-900 dark:text-white">{{$order->currency->symbol}} {{$total}}</dd>
                      </dl>
                      @if($order->currency_id != \App\Models\Currency::whereSymbol('USD')->first()->id )
                      <dl class="flex items-center justify-between gap-4">
                        <dt class="text-sm md:text-base text-gray-500 dark:text-gray-400">{{trans('dash.exchange_rate')}}</dt>
                        <dd class="text-sm md:text-base font-medium text-gray-900 dark:text-white"><strong>{{$order->exchange_rate}}</strong></dd>
                      </dl>
                      @endif
                      <dl class="flex items-center justify-between gap-4">
                        <dt class="text-sm md:text-base text-gray-500 dark:text-gray-400">{{trans('dash.Handling_Service')}}</dt>
                        <dd class="text-sm md:text-base font-medium text-gray-900 dark:text-white">{{$order->currency->symbol}} 0</dd>
                      </dl>

                      <div class="space-y-4 border-gray-200 py-8 dark:border-gray-700 rounded-lg ">
                        <h4 class="text-base md:text-lg font-semibold text-gray-900 dark:text-white">{{trans('dash.billing_delivery')}}</h4>
                
                        <dl>
                          
                          <dd class="mt-1 text-base font-normal text-gray-500 dark:text-gray-400">{{$order->shippingAddress->full_address}}</dd>
                        </dl>
                      </div>
                    </div>
        
                    
                  </div>
        
            
         
                </div>
              </div>
            </div>
          </form>
      </div> --}}
        
       
  </div>
  <x-filament-actions::modals />
</div>