<x-filament-panels::page>
        <div class="min-h-screen bg-gray-100 py-8">
            <div class="max-w-7xl mx-auto bg-white shadow-lg rounded-lg">
              <!-- Header -->
              <div class="px-8 py-6 border-b border-gray-200 flex justify-between items-center">
                <div>
                  <h1 class="text-3xl font-bold text-gray-800">Invoice</h1>
                </div>
                <div class="text-right">
                  <p class="text-sm text-gray-600">Date: <span class="font-medium">{{ now()->format('d/m/Y') }}</span></p>
                  <p class="text-sm text-gray-600">Status: 
                    <span class="font-medium text-orange-600">Pending</span>
                  </p>
                </div>
              </div>
          
              <!-- From and To Section -->
              <div class="px-8 py-6 border-b border-gray-200 grid grid-cols-1 sm:grid-cols-3 gap-6">
                <div>
                  <h2 class="text-2xl font-semibold text-gray-800">Client:</h2>
                  <p class="text-base text-gray-600 mt-2">
                    {{-- 'client_id',
                    'transfered_at',
                    'arrived_at',
                    'amount',
                    'bank_name',
                    'account_number',
                    'swift_code',
                    'beneficiary_name',
                    'beneficiary_address',
                    'documents',
                    'status',
                    'approved_by',
                    'approved_at',
                    'received_at',
                    'bank_account_type',
                    'note',
                    'type',
                    'payment_reason', --}}
                    <strong>client:</strong> {{$this->record?->client?->user?->name}}<br>
                    <strong>Email:</strong> {{$this->record?->client?->user?->email}}<br>
                    <strong>Addr:</strong> {{$this->record?->beneficiary_address}}<br>
                    <strong>Bank Name:</strong> {{$this->record?->bank_name}}<br>
                    <strong>Account Number:</strong> {{$this->record?->account_number}}<br>
                    <strong>Swift Code:</strong> {{$this->record?->swift_code}}<br>
                  </p>
                </div>
                <div >
                  <h2 class="text-lg font-semibold text-gray-800 dark:text-white">Payment:</h2>
                  <p class="text-base text-gray-600 mt-2">
                    <strong>Type:</strong> {{$this->record?->type}}<br>
                    @if($this->record->order)
                        <strong>Number:</strong> {{$this->record?->order?->id}}<br>
                    @endif
                    <strong>{{('dash.transfered_at')}}:</strong> {{$this->record?->transfered_at}}<br>
                    <strong>Addr:</strong> {{$this->record?->beneficiary_address}}<br>
                    <strong>Bank Name:</strong> {{$this->record?->bank_name}}<br>
                    <strong>Account Number:</strong> {{$this->record?->account_number}}<br>
                    <strong>Swift Code:</strong> {{$this->record?->swift_code}}<br>
                  </p>
                </div>
              </div>
          
              <!-- Table Section -->
              <div class="px-8 py-6">
                <table class="w-full border-collapse border border-gray-200 text-sm">
                  <thead>
                    <tr class="bg-gray-100">
                      <th class="border border-gray-200 px-4 py-2 text-left">#</th>
                      <th class="border border-gray-200 px-4 py-2 text-left">Item</th>
                      <th class="border border-gray-200 px-4 py-2 text-left">Description</th>
                      <th class="border border-gray-200 px-4 py-2 text-right">Unit Cost</th>
                      <th class="border border-gray-200 px-4 py-2 text-right">Qty</th>
                      <th class="border border-gray-200 px-4 py-2 text-right">Total</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td class="border border-gray-200 px-4 py-2">1</td>
                      <td class="border border-gray-200 px-4 py-2">Origin License</td>
                      <td class="border border-gray-200 px-4 py-2">Extended License</td>
                      <td class="border border-gray-200 px-4 py-2 text-right">$999.00</td>
                      <td class="border border-gray-200 px-4 py-2 text-right">1</td>
                      <td class="border border-gray-200 px-4 py-2 text-right">$999.00</td>
                    </tr>
                    <tr>
                      <td class="border border-gray-200 px-4 py-2">2</td>
                      <td class="border border-gray-200 px-4 py-2">Custom Services</td>
                      <td class="border border-gray-200 px-4 py-2">Installation and Customization (per hour)</td>
                      <td class="border border-gray-200 px-4 py-2 text-right">$150.00</td>
                      <td class="border border-gray-200 px-4 py-2 text-right">20</td>
                      <td class="border border-gray-200 px-4 py-2 text-right">$3,000.00</td>
                    </tr>
                    <tr>
                      <td class="border border-gray-200 px-4 py-2">3</td>
                      <td class="border border-gray-200 px-4 py-2">Hosting</td>
                      <td class="border border-gray-200 px-4 py-2">1 year subscription</td>
                      <td class="border border-gray-200 px-4 py-2 text-right">$499.00</td>
                      <td class="border border-gray-200 px-4 py-2 text-right">1</td>
                      <td class="border border-gray-200 px-4 py-2 text-right">$499.00</td>
                    </tr>
                  </tbody>
                  <tfoot class="bg-gray-100">
                    <tr>
                      <td colspan="5" class="text-right font-semibold px-4 py-2 border-t border-gray-200">Sub Total</td>
                      <td class="text-right px-4 py-2 border-t border-gray-200">$4,498.00</td>
                    </tr>
                    <tr>
                      <td colspan="5" class="text-right font-semibold px-4 py-2">Discount (20%)</td>
                      <td class="text-right px-4 py-2 text-green-600">-$899.60</td>
                    </tr>
                    <tr>
                      <td colspan="5" class="text-right font-semibold px-4 py-2">GST (10%)</td>
                      <td class="text-right px-4 py-2">$359.84</td>
                    </tr>
                    <tr>
                      <td colspan="5" class="text-right font-semibold px-4 py-2 text-lg">Total</td>
                      <td class="text-right px-4 py-2 text-lg font-bold">$3,958.24</td>
                    </tr>
                  </tfoot>
                </table>
              </div>
          
              <!-- Footer -->
              <div class="px-8 py-6 border-t border-gray-200 flex justify-between items-center">
                <div>
                  <p class="text-sm text-gray-600">Thank you for your business!</p>
                </div>
                <div>
                  <p class="text-sm text-gray-600">Signature:</p>
                  <p class="text-lg font-bold text-gray-900">Deepesh</p>
                  <p class="text-sm text-gray-500">Head Manager</p>
                </div>
              </div>
            </div>
          </div>

</x-filament-panels::page>
