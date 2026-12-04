<x-dynamic-component :component="$getEntryWrapperView()" :entry="$entry">
    <div>
       
    </div>
    <div class="mt-6 sm:mt-8 w-full lg:w-2/3 border rounded-lg">
        <div class="relative overflow-x-auto border-b border-gray-200 dark:border-gray-800">
          <table class="w-full text-left font-medium text-gray-900 dark:text-white md:table-fixed">
            <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
              @php
                  $total = 0;
              @endphp
              
             @if($getRecord()->products()->get())
             @php
                 $products = $getRecord()->products()->get()->map(function ($product) {
                     return(object) [
                         'id' => $product->id,
                         'thumbnail' => $product->thumbnail,
                         'name' => $product->name,
                         'description' => $product->description,
                         'price' => $product->pivot->price,
                         'quantity' => $product->pivot->quantity, 
                         'expected_price' => $product->pivot->expected_price, 
                         'total' => $product->pivot->quantity * $product->pivot->expected_price, 
                     ];
                 });
             @endphp
              @foreach ($products as $product)
                  
              @php
                  $total+=($product->quantity * $product->price) ;
              @endphp
              <tr>
                <td class="whitespace-nowrap p-6">
                  <div class="flex items-center gap-4">
                    <a href="{{\Storage::url($product->thumbnail)}}" target="_blink" class="flex items-center aspect-square w-8 h-8 shrink-0 drop-shadow-lg  shadow-lg">
                      <img class="h-auto w-full max-h-full" 
                       @if($product->thumbnail  && $product->thumbnail!='') src="{{\Storage::url($product->thumbnail)}}" @else src="https://flowbite.s3.amazonaws.com/blocks/e-commerce/imac-front-dark.svg" @endif
                       alt="{{$product->name}}" />
                    </a>
                    <a href="#" class="hover:underline text-sm">{{$product->name}}</a>
                  </div>
                </td>

                <td class="p-4 text-base font-normal text-gray-900 dark:text-white hidden xl:table-cell">{{$product->description}}</td>
                <td class="p-4 text-base font-normal text-gray-900 dark:text-white">{{ $getRecord()->currency->symbol }} {{ round($product->price, 4) }}</td>
                <td class="p-4 text-base font-normal text-gray-900 dark:text-white text-center">x{{$product->quantity}}</td>

                <td class="p-4 text-right text-sm md:text-base font-bold text-gray-900 dark:text-white text-end">{{$getRecord()->currency->symbol}} {{round($product->quantity * $product->price, 4)}}</td>
              </tr>
              @endforeach
              @endif

            </tbody>
          </table>
        </div>

        <div class="mt-4 space-y-6 p-6 ">
          
          {{-- <dl class="flex items-center justify-between gap-4">
                <dt class=" dark:text-gray-400">
                  <h4 class="text-base xl:text-xl font-semibold text-gray-900 dark:text-white">{{trans('dash.Expected_Delivery_Date')}} </h4>
                </dt>
                <dd class=" text-sm md:text-base font-medium text-gray-900 dark:text-white">{{$getRecord()->expected_delivery_date}}</dd>
          </dl> --}}
          <div class="space-y-4">
            <div class="space-y-2">
              <dl class="flex items-center justify-between gap-4">
                <dt class="text-gray-500 dark:text-gray-400">{{trans('dash.Original_price')}}</dt>
                <dd class="text-sm md:text-base font-bold text-gray-900 dark:text-white">{{$getRecord()->currency->symbol}} {{ round($total, 4)}}</dd>
              </dl>
              <dl class="flex items-center justify-between gap-4">
                <dt class="text-gray-500 dark:text-gray-400">{{trans('dash.commission_percentage')}}</dt>
                <dd class="text-sm md:text-base font-bold text-gray-900 dark:text-white">{{$getRecord()->commission_percentage}}%</dd>
              </dl>
              <dl class="flex items-center justify-between gap-4">
                <dt class="text-gray-500 dark:text-gray-400">{{trans('dash.final_price')}}</dt>
                <dd class="text-sm md:text-base font-bold text-gray-900 dark:text-white">{{$getRecord()->currency->symbol}} {{ round($total + ($total * $getRecord()->commission_percentage / 100), 4)}}</dd>
              </dl>

            </div>

            
          </div>

    
 
        </div>
    </div>
</x-dynamic-component>
