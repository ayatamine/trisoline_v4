<?php

use Mpdf\Mpdf;
use Carbon\Carbon;
use App\Models\File;
use App\Models\User;
use App\Models\Order;
use App\Models\Client;
use App\Models\Setting;
use App\Models\Currency;
use App\Models\Discussion;
use Illuminate\Support\Str;
use Filament\Actions\Action;
use Mpdf\Config\FontVariables;
use Barryvdh\DomPDF\Facade\Pdf;
use Mpdf\Config\ConfigVariables;
use App\Mail\Admin\ApprovedOrderEmail;
use App\Mail\Admin\RejectedOrderEmail;
use Filament\Forms\Components\Textarea;
use Illuminate\Support\Facades\Storage;
use Filament\Notifications\Notification;
use App\Notifications\ApprovedOrderNotification;
use App\Notifications\RejectedOrderNotification;


if(!function_exists('order_status_date'))
{
    function order_status_date($order)
    {
        $date = null;
        switch ($order->status) {
            case 'pending':
                  $date =  $order->created_at;
                break;
            case 'approved':
                  $date =  $order->approved_at;
                break;
            case 'inspected':
                  $date =  $order->inspected_at;
                break;
            case 'completed':
                  $date =  $order->completed_at;
                break;
            
            default:
                # code...
                break;
        }
    }
}

    function get_countries()
    {
            return  [  ["Afghanistan","AF"],  ["Albania","AL"],  ["Algeria","DZ"],  ["American Samoa","AS"],  ["Andorra","AD"],  ["Angola","AO"],  ["Anguilla","AI"],  ["Antarctica","AQ"],  ["Antigua and Barbuda","AG"],  ["Argentina","AR"],  ["Armenia","AM"],  ["Aruba","AW"],  ["Australia","AU"],  ["Austria","AT"],  ["Azerbaijan","AZ"],  ["Bahamas","BS"],  ["Bahrain","BH"],  ["Bangladesh","BD"],  ["Barbados","BB"],  ["Belarus","BY"],  ["Belgium","BE"],  ["Belize","BZ"],  ["Benin","BJ"],  ["Bermuda","BM"],  ["Bhutan","BT"],  ["Bolivia","BO"],  ["Bosnia and Herzegovina","BA"],  ["Botswana","BW"],  ["Bouvet Island","BV"],  ["Brazil","BR"],  ["British Indian Ocean Territory","IO"],  ["Brunei Darussalam","BN"],  ["Bulgaria","BG"],  ["Burkina Faso","BF"],  ["Burundi","BI"],  ["Cambodia","KH"],  ["Cameroon","CM"],  ["Canada","CA"],  ["Cape Verde","CV"],  ["Cayman Islands","KY"],  ["Central African Republic","CF"],  ["Chad","TD"],  ["Chile","CL"],  ["China","CN"],  ["Christmas Island","CX"],  ["Cocos (Keeling) Islands","CC"],  ["Colombia","CO"],  ["Comoros","KM"],  ["Congo","CG"],  ["Congo, the Democratic Republic of the","CD"],  ["Cook Islands","CK"],  ["Costa Rica","CR"],  ["Cote D'Ivoire","CI"],  ["Croatia","HR"],  ["Cuba","CU"],  ["Cyprus","CY"],  ["Czech Republic","CZ"],  ["Denmark","DK"],  ["Djibouti","DJ"],  ["Dominica","DM"],  ["Dominican Republic","DO"],  ["Ecuador","EC"],  ["Egypt","EG"],  ["El Salvador","SV"],  ["Equatorial Guinea","GQ"],  ["Eritrea","ER"],  ["Estonia","EE"],  ["Ethiopia","ET"],  ["Falkland Islands (Malvinas)","FK"],  ["Faroe Islands","FO"],  ["Fiji","FJ"],  ["Finland","FI"],  ["France","FR"],  ["French Guiana","GF"],  ["French Polynesia","PF"],  ["French Southern Territories","TF"],  ["Gabon","GA"],  ["Gambia","GM"],  ["Georgia","GE"],  ["Germany","DE"],  ["Ghana","GH"],  ["Gibraltar","GI"],  ["Greece","GR"],  ["Greenland","GL"],  ["Grenada","GD"],  ["Guadeloupe","GP"],  ["Guam","GU"],  ["Guatemala","GT"],  ["Guinea","GN"],  ["Guinea-Bissau","GW"],  ["Guyana","GY"],  ["Haiti","HT"],  ["Heard Island and Mcdonald Islands","HM"],  ["Holy See (Vatican City State)","VA"],  ["Honduras","HN"],  ["Hong Kong","HK"],  ["Hungary","HU"],  ["Iceland","IS"],  ["India","IN"],  ["Indonesia","ID"],  ["Iran, Islamic Republic of","IR"],  ["Iraq","IQ"],  ["Ireland","IE"],  ["Israel","IL"],  ["Italy","IT"],  ["Jamaica","JM"],  ["Japan","JP"],  ["Jordan","JO"],  ["Kazakhstan","KZ"],  ["Kenya","KE"],  ["Kiribati","KI"],  ["Korea, Democratic People's Republic of","KP"],  ["Korea, Republic of","KR"],  ["Kuwait","KW"],  ["Kyrgyzstan","KG"],  ["Lao People's Democratic Republic","LA"],  ["Latvia","LV"],  ["Lebanon","LB"],  ["Lesotho","LS"],  ["Liberia","LR"],  ["Libyan Arab Jamahiriya","LY"],  ["Liechtenstein","LI"],  ["Lithuania","LT"],  ["Luxembourg","LU"],  ["Macao","MO"],  ["Macedonia, the Former Yugoslav Republic of","MK"],  ["Madagascar","MG"],  ["Malawi","MW"],  ["Malaysia","MY"],  ["Maldives","MV"],  ["Mali","ML"],  ["Malta","MT"],  ["Marshall Islands","MH"],  ["Martinique","MQ"],  ["Mauritania","MR"],  ["Mauritius","MU"],  ["Mayotte","YT"],  ["Mexico","MX"],  ["Micronesia, Federated States of","FM"],  ["Moldova, Republic of","MD"],  ["Monaco","MC"],  ["Mongolia","MN"],  ["Montserrat","MS"],  ["Morocco","MA"],  ["Mozambique","MZ"],  ["Myanmar","MM"],  ["Namibia","NA"],  ["Nauru","NR"],  ["Nepal","NP"],  ["Netherlands","NL"],  ["Netherlands Antilles","AN"],  ["New Caledonia","NC"],  ["New Zealand","NZ"],  ["Nicaragua","NI"],  ["Niger","NE"],  ["Nigeria","NG"],  ["Niue","NU"],  ["Norfolk Island","NF"],  ["Northern Mariana Islands","MP"],  ["Norway","NO"],  ["Oman","OM"],  ["Pakistan","PK"],  ["Palau","PW"],  ["Palestinian Territory, Occupied","PS"],  ["Panama","PA"],  ["Papua New Guinea","PG"],  ["Paraguay","PY"],  ["Peru","PE"],  ["Philippines","PH"],  ["Pitcairn","PN"],  ["Poland","PL"],  ["Portugal","PT"],  ["Puerto Rico","PR"],  ["Qatar","QA"],  ["Reunion","RE"],  ["Romania","RO"],  ["Russian Federation","RU"],  ["Rwanda","RW"],  ["Saint Helena","SH"],  ["Saint Kitts and Nevis","KN"],  ["Saint Lucia","LC"],  ["Saint Pierre and Miquelon","PM"],  ["Saint Vincent and the Grenadines","VC"],  ["Samoa","WS"],  ["San Marino","SM"],  ["Sao Tome and Principe","ST"],  ["Saudi Arabia","SA"],  ["Senegal","SN"],  ["Serbia and Montenegro","CS"],  ["Seychelles","SC"],  ["Sierra Leone","SL"],  ["Singapore","SG"],  ["Slovakia","SK"],  ["Slovenia","SI"],  ["Solomon Islands","SB"],  ["Somalia","SO"],  ["South Africa","ZA"],  ["South Georgia and the South Sandwich Islands","GS"],  ["Spain","ES"],  ["Sri Lanka","LK"],  ["Sudan","SD"],  ["Suriname","SR"],  ["Svalbard and Jan Mayen","SJ"],  ["Swaziland","SZ"],  ["Sweden","SE"],  ["Switzerland","CH"],  ["Syrian Arab Republic","SY"],  ["Taiwan, Province of China","TW"],  ["Tajikistan","TJ"],  ["Tanzania, United Republic of","TZ"],  ["Thailand","TH"],  ["Timor-Leste","TL"],  ["Togo","TG"],  ["Tokelau","TK"],  ["Tonga","TO"],  ["Trinidad and Tobago","TT"],  ["Tunisia","TN"],  ["Turkey","TR"],  ["Turkmenistan","TM"],  ["Turks and Caicos Islands","TC"],  ["Tuvalu","TV"],  ["Uganda","UG"],  ["Ukraine","UA"],  ["United Arab Emirates","AE"],  ["United Kingdom","GB"],  ["United States","US"],  ["United States Minor Outlying Islands","UM"],  ["Uruguay","UY"],  ["Uzbekistan","UZ"],  ["Vanuatu","VU"],  ["Venezuela","VE"],  ["Viet Nam","VN"],  ["Virgin Islands, British","VG"],  ["Virgin Islands, U.s.","VI"],  ["Wallis and Futuna","WF"],  ["Western Sahara","EH"],  ["Yemen","YE"],  ["Zambia","ZM"],  ["Zimbabwe","ZW"] ];
    }

    if(!function_exists('addExtraFiles'))
    {
        function addExtraFiles($fillable_type,$fillable_id,$files)
        {
            try{
                $directory =$fillable_type == "App\Models\Quota"? "quotas": "orders";
                $uploadedFiles = [];
            foreach($files as $file)
            {
                
                $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        
                // Create slug from original filename
                $slug = Str::slug($originalName);
                
                // Get file extension
                $extension = $file->getClientOriginalExtension();
                
                // Generate unique filename with slug and timestamp
                $filename = $slug . '-' . time() . '.' . $extension;
                
                // Store file with custom name
                $path = Storage::putFileAs($directory, $file, $filename);
                
                $albumFile = new File();
                $albumFile->fileable_id = $fillable_id;
                $albumFile->fileable_type = $fillable_type;
                $albumFile->type = 'document';
                $albumFile->file = $path;
                $albumFile->save();
        
                array_push($uploadedFiles, asset('storage/'.$path));
            }
            return $uploadedFiles;
            }
            catch(Exception $e)
            {
                return false;
            }
        }
    }
    if(!function_exists('approveOrder'))
    {
        function approveOrder($order):Action
        {
            return Action::make('approve_order')
            // ->icon('check')
            ->color('success')
            ->label(trans('dash.approve_order'))
            ->requiresConfirmation()
            ->hidden(fn(Order $order)=>$order->status !="pending" ) 
            ->closeModalByClickingAway(condition: false)
            ->action(function () use($order): void {
                try{
                    
                    DB::beginTransaction();
                    $order->update([
                        'status'=>"approved",
                        'approved_at'=>now()
                    ]);
                    if(!$order->discussion) Discussion::create(['discussable_type'=>Order::class,'discussable_id'=>$order->id,'is_open'=>1]);   
                    DB::commit();
                    $recipients = User::role(['super-admin', 'order_manager'])->get();

                   

                    foreach($recipients as $recipient){
                            if($recipient->hasAnyRole(['super-admin', 'super_admin'])) Mail::to(Setting::first()->contact_email)->send( new ApprovedOrderEmail($order));
                            if($recipient->hasRole('order_manager')) Mail::to($recipient->email)->send( new ApprovedOrderEmail($order));

                            $recipient->notify(
                            Notification::make()
                                    ->title(trans('dash.order_has_been_approved'))
                                    ->actions([
                                        Action::make('view')
                                            ->button()
                                            ->url(route('filament.admin.resources.orders.view',['record'=>$order->id])),
                                    ])
                                    ->toDatabase()
                            );
                        }
                     $clientUser = $order->client?->user;
            
                    if($clientUser) $clientUser->notify(new ApprovedOrderNotification($order));

                    Notification::make()
                                ->title(trans('dash.discussion_is_now_open'))
                                ->color('success')
                                ->send();
                    
                }
                catch(Exception $ex)
                {
                    DB::rollBack();
                    Notification::make()
                            ->title($ex->getMessage())
                            ->color('danger')
                            ->send();
                }
            });
        }
        if(!function_exists('rejectOrder'))
        {
            function rejectOrder($order):Action
            {
                return Action::make('reject_order')
                        ->color('danger')
                        ->label(trans('dash.reject_order'))
                        ->closeModalByClickingAway(condition: false)
                        ->requiresConfirmation()
                        ->schema(
                            [
                                Textarea::make('rejection_note')
                                                        ->label(trans('dash.rejection_note'))
                                                        ->maxLength(5124)
                                                        ->required(),
                            ]
                        )
                        ->action(function (array $data, array $arguments)use($order): void {
                            try{
                                DB::beginTransaction();
                                $order->update([
                                    'status'=>"rejected",
                                    'rejection_note'=>$data['rejection_note'],
                                    'rejected_at'=>now()
                                ]);
                                
                                DB::commit();
                                    $recipients = User::role(['super-admin', 'order_manager'])->get();
                                    
                                    foreach($recipients as $recipient){
                                        if($recipient->hasAnyRole(['super-admin', 'super_admin'])) Mail::to(Setting::first()->contact_email)->send( new RejectedOrderEmail($order));
                                        if($recipient->hasRole('order_manager')) Mail::to($recipient->email)->send( new RejectedOrderEmail($order));

                                        $recipient->notify( new RejectedOrderNotification($order));
                                        $recipient->notify(
                                            Notification::make()
                                                ->title(trans('dash.order_has_been_rejected'))
                                                ->actions([
                                                    Action::make('view')
                                                        ->button()
                                                        ->url(route('filament.admin.resources.orders.view',['record'=>$order->id])),
                                                ])
                                                ->toDatabase()
                                        );
                                    }
                                 $clientUser = $order->client?->user;
            
                                if($clientUser) $clientUser->notify(new RejectedOrderNotification($order));
                                
                                Notification::make()
                                ->title(trans('dash.order_has_been_rejected'))
                                ->color('success')
                                ->send();
                            }
                            catch(Exception $ex)
                            {
                                DB::rollBack();
                                Notification::make()
                                        ->title(trans('dash.error'))
                                        ->color('danger')
                                        ->send();
                            }
                        })
                        ->closeModalByClickingAway(false)
                        ->hidden(fn(Order $order)=> $order->status !="pending");
            }
        }
    }
    if(!function_exists('print_account_statement'))
    {
        function print_account_statement($request)
        {
            $client = auth()->user()->client ?? request()->user()->client;   
            if($request['client']) $client = Client::find($request['client']); 
            $data['from'] = $request->from ? Carbon::parse($request->from)->startOfDay() : now()->firstOfYear()->startOfDay();
            $data['to'] = $request->to ? Carbon::parse($request->to)->endOfDay() : now()->endOfYear()->endOfDay();
            
            //currency
            $currency = $client?->default_currency;
            
            // Fetch orders
            $orders = $client->orders()
                ->whereIn('status',['completed','approved','inspected'])
                ->when($data['from'], function ($query) use ($data){
                    return $query->where('created_at', '>=', $data['from']);
                })
                ->when($data['to'], function ($query) use ($data){
                    return $query->where('created_at', '<=', $data['to']);
                })
                ->get();
            
            // Fetch payments
            $payments = $client->payments()
                ->whereIn('status',['approved','received'])
                ->when($data['from'], function ($query) use ($data){
                    return $query->where('created_at', '>=', $data['from']);
                })
                ->when($data['to'], function ($query) use ($data){
                    return $query->where('created_at', '<=', $data['to']);
                })
                ->get();

            // Prepare an array to hold combined data
            $combined = [];

            // Add orders to the combined array
            foreach ($orders as $order) {
                $amount = 0;
                if($order->products)
                {  
                    foreach($order->products as $product){
                        $amount+= $product->pivot->price * $product->pivot->quantity;
                    }
                    $amount+= $amount * $order->commission_percentage / 100;
                }
                
                $combined[] = [
                    
                    'type' => 'order_invoice',
                    'id' => $order->id,
                    'date' => $order->created_at,
                    'amount' => $amount ?? 0,
                    'payment_method' => $order->payment_method,
                    'statement' => $order->name
                ];
            }

            // Add payments to the combined array
            foreach ($payments as $payment) {
                $amount = $payment->amount;
                if(isset($payment->services) && count($payment->services))
                {  $amount = 0;
                    foreach($payment->services as $service){
                        $amount+= $service['amount'] ?? 0;
                    }
                }
                $combined[] = [
                    'type' => isset($payment->services) ? 'services_payments' : 'receipt_voucher',
                    'id' => $payment->id,
                    'date' => $payment->created_at,
                    'amount' => $amount,
                    'payment_method' => $payment->payment_method,
                    'statement' => $payment->payment_reason,
                ];
            }

            // Sort the combined array by date
            usort($combined, function ($a, $b) {
                return $a['date'] <=> $b['date'];
            });
            $pdf_data = ['data'=>$combined,'from'=>$request->from,'to'=>$request->to,'client'=>$client,'currency'=>$currency];
            $file_name="account_statement".$request->from??""."_".$request->to??"";
            $pdf=null;
            if(app()->getLocale() != "ar")
            {

                $pdf = Pdf::loadView('pdf.account_statement',$pdf_data);
                $file_name = $file_name.".pdf";
                return $pdf->download($file_name);
            }
            else{
                    $mpdf = new Mpdf([
                        'mode' => 'utf-8',
                        'format' => 'A4',
                    'direction' => 'rtl', 
                    'fontDir' => [
                        public_path('fonts/'), 
                        ...(new ConfigVariables())->getDefaults()['fontDir']
                    ],
                    'fontdata' => [
                        'amiri' => [ 
                            'R' => 'Amiri-Regular.ttf',
                            'B' => 'Amiri-Bold.ttf',
                            'useOTL' => 0x00, 
                            'useKashida' => 0, 
                            'direction' => 'rtl',
                        ],
                        'cairo' => [ 
                            'R' => 'Cairo-Regular.ttf',
                            'B' => 'Cairo-SemiBold.ttf',
                            'useOTL' => 0xFF, 
                            'useKashida' => 75, 
                            'direction' => 'rtl', 
                        ],
                        ...(new FontVariables())->getDefaults()['fontdata']
                    ],
                    'default_font' => 'cairo',
                    'tempDir' => public_path('tmp'),
                ]);
                // Load your view
                $html = view("pdf.account_statement_ar", $pdf_data)->render();
                
                // Add RTL direction to body if not already in your view
                $html = str_replace('<body>', '<body style="direction: rtl; text-align: right;">', $html);
                
                $mpdf->WriteHTML($html);
                if (ob_get_contents()) ob_end_clean();
                // Download the PDF
                $mpdf->Output($file_name.'.pdf', 'D');
                
                // Maintain your refresh functionality
                header("Refresh:0");
                exit;
            }
            

        }
    }
    
    if (!function_exists('get_image_data')) {
    /**
     * Get image data with multiple fallback options
     *
     * @param string|null $path
     * @param string $defaultUrl
     * @return string Base64 encoded image data
     */
    function get_image_data(?string $path, string $defaultUrl = ''): string
    {
        // Transparent 1x1 pixel as final fallback
        $transparentPixel = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNkYAAAAAYAAjCB0C8AAAAASUVORK5CYII=';
        
        // 1. Return transparent pixel if no path and no default
        if (empty($path) && empty($defaultUrl)) {
            return $transparentPixel;
        }

        // 2. Try to get local/S3 image if path exists
        if (!empty($path)) {
            // First try: Local storage
            if (Storage::disk('public')->exists($path)) {
                return base64_encode(Storage::disk('public')->get($path));
            }

            // Second try: Direct filesystem path
            $localPath = storage_path('app/public/' . ltrim($path, '/'));
            if (file_exists($localPath)) {
                return base64_encode(file_get_contents($localPath));
            }

            // Third try: S3 storage
            try {
                if (config('filesystems.disks.s3.key')) {
                    $s3Url = Storage::disk('s3')->url($path);
                    $content = file_get_contents($s3Url);
                    if ($content !== false) {
                        return base64_encode($content);
                    }
                }
            } catch (Exception $e) {
                // Continue to fallback options
            }
        }

        // 3. Try default URL if provided
        if (!empty($defaultUrl)) {
            try {
                $content = @file_get_contents($defaultUrl);
                if ($content !== false) {
                    return base64_encode($content);
                }
            } catch (Exception $e) {
                // Continue to final fallback
            }
        }

        // 4. Final fallback
        return $transparentPixel;
    }
}
