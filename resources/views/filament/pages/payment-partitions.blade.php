<x-filament::page>
    <x-filament::card>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 p-4">
        <!-- Status Filter -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1 dark:text-white">{{trans('dash.status')}}</label>
            <select 
                wire:model.live="statusFilter"
                class="w-full border-gray-300 rounded-md shadow-sm focus:border-primary-500 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-primary-500 dark:focus:ring-primary-500"
            >
                <option value="">{{trans('dash.all')}}</option>
                <option value="paid">{{trans('dash.paid')}}</option>
                <option value="unpaid">{{trans('dash.unpaid')}}</option>
            </select>
        </div>


        <!-- Date Range Filter -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1 dark:text-white">{{trans('extra_dash.date_range')}}</label>
            <div class="flex space-x-2" style="display: flex;gap: 10px">
                <input 
                    type="date" 
                    wire:model.live="dateFrom"
                    class="w-full border-gray-300 rounded-md shadow-sm focus:border-primary-500 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-primary-500 dark:focus:ring-primary-500"
                    placeholder="{{trans('dash.date_from')}}"
                >
                <input 
                    type="date" 
                    wire:model.live="dateTo"
                    class="w-full border-gray-300 rounded-md shadow-sm focus:border-primary-500 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-primary-500 dark:focus:ring-primary-500"
                    placeholder="{{trans('dash.date_to')}}"
                >
            </div>
        </div>
    </div>
</x-filament::card>
    <div class="space-y-6">
        <!-- Summary Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <x-filament::card>
                <div class="p-4">
                    <h3 class="text-lg font-medium text-gray-500">{{trans('extra_dash.total_partitions')}}</h3>
                    <p class="text-2xl font-bold">{{ $totalPartitions }}</p>
                </div>
            </x-filament::card>
            
            <x-filament::card>
                <div class="p-4">
                    <h3 class="text-lg font-medium text-gray-500">{{trans('extra_dash.total_amount')}}</h3>
                    <p class="text-2xl font-bold">{{ number_format($this->getTotalAmount(), 2) }} {{trans('dash.usd')}}</p>
                </div>
            </x-filament::card>
            
            <x-filament::card>
                <div class="p-4">
                    <h3 class="text-lg font-medium text-gray-500">{{trans('extra_dash.paid_amount')}}</h3>
                    <p class="text-2xl font-bold text-success-600">{{ number_format($this->getPaidAmount(), 2) }} {{trans('dash.usd')}}</p>
                </div>
            </x-filament::card>
        </div>

        <!-- Partitions Table -->
        <x-filament::card>
            <div class="overflow-x-auto">
                <table class="w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-800">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">{{trans('dash.order_name')}} </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">{{trans('dash.order_id')}} #</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">{{trans('dash.date')}}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">{{trans('dash.amount')}}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">{{trans('dash.status')}}</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200 dark:bg-gray-800 dark:divide-gray-700">
                        @forelse($partitions as $partition)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                                    {{ $partition['order_name'] }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                                    <a href="{{ auth()->user()->is_admin == 1 ? route('filament.admin.resources.orders.view', $partition['order_id']) : route('filament.client.resources.orders.view', $partition['order_id']) }}" 
                                       class="text-primary-600 dark:text-primary-400 hover:text-primary-900 underline">
                                        {{ "TRS".date('Y', strtotime($partition['date'])).$partition['order_id']}}
                                    </a>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                                    {{ \Carbon\Carbon::parse($partition['date'])->format('Y-m-d') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                                    {{ round($partition['amount'], 4) }} {{trans($partition['currency'])}}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                                    @if($partition['status'] == 'paid')
                                        <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-md bg-success-500 text-success-800" style="background-color: #22C55D;">
                                            {{trans('dash.paid')}}
                                        </span>
                                    @else
                                        <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-md bg-warning-500 text-warning-800" style="background-color: #F59E0B;">
                                            {{trans('dash.unpaid')}}
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-4 text-center text-sm text-gray-500">
                                    {{trans('extra_dash.no_payment_partitions_yet')}}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="px-6 py-3 border-t border-gray-200">
                <div class="flex flex-col md:flex-row items-center justify-between space-y-4 md:space-y-0">
                    <!-- Items per page selector -->
                    <div class="flex items-center space-x-2">
                        <span class="text-sm text-gray-600 rtl:!ml-4">{{trans('extra_dash.per_page')}}:</span>
                        <select wire:model.live="perPage" class="text-sm border-gray-300 rounded-md focus:border-primary-500 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-primary-500 dark:focus:ring-primary-500">
                            @foreach($perPageOptions as $option)
                                <option value="{{ $option }}">{{ $option }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Pagination info and controls -->
                    <div class="flex items-center space-x-2">
                        <span class="text-sm text-gray-600">
                            {{trans('extra_dash.showing')}} {{ ($currentPage - 1) * $perPage + 1 }} {{trans('extra_dash.to')}} {{ min($currentPage * $perPage, $totalPartitions) }} {{trans('extra_dash.of')}} {{ $totalPartitions }} {{trans('extra_dash.results')}}
                        </span>
                        
                        <nav class="flex space-x-2 rtl:!mr-4">
                            <!-- Previous Page Link -->
                            <button 
                                wire:click="previousPage"
                                @disabled($currentPage <= 1)
                                class="px-2 py-1 text-sm rounded-md border border-gray-300 {{ $currentPage <= 1 ? 'opacity-50 cursor-not-allowed' : 'hover:bg-gray-50' }} dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-primary-500 dark:focus:ring-primary-500"
                            >
                                &laquo; {{trans('extra_dash.previous')}}
                            </button>

                            <!-- Page Numbers -->
                            @if($this->lastPage() > 1)
                                @foreach(range(1, $this->lastPage()) as $pageNum)
                                    <button
                                        wire:click="gotoPage({{ $pageNum }})"
                                        class="px-3 py-1 text-sm rounded-md {{ $currentPage === $pageNum ? 'bg-primary-500 text-white' : 'border border-gray-300 hover:bg-gray-50' }} dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-primary-500 dark:focus:ring-primary-500"
                                    >
                                        {{ $pageNum }}
                                    </button>
                                @endforeach
                            @endif

                            <!-- Next Page Link -->
                            <button 
                                wire:click="nextPage"
                                @disabled($currentPage >= $this->lastPage())
                                class="px-2 py-1 text-sm rounded-md border border-gray-300 {{ $currentPage >= $this->lastPage() ? 'opacity-50 cursor-not-allowed' : 'hover:bg-gray-50' }} dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-primary-500 dark:focus:ring-primary-500"
                            >
                                {{trans('extra_dash.next')}} &raquo;
                            </button>
                        </nav>
                    </div>
                </div>
            </div>
        </x-filament::card>
    </div>
</x-filament::page>