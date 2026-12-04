<?php
use Carbon\Carbon;
use Dompdf\Options;
use App\Models\Page;
use App\Models\Step;
use App\Models\User;
use App\Models\Order;
use App\Models\Quota;
use App\Models\Contact;
use App\Models\Payment;
use App\Models\Project;
use App\Models\Service;
use App\Models\Setting;
use App\Livewire\QuotaForm;
use App\Models\Testimonial;
use App\Mail\ContactMessage;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;
use Firefly\FilamentBlog\Models\Post;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\VerifyEmailController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use Kreait\Firebase\Messaging\CloudMessage;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/


Route::get('/', function () {
    $services =$steps=$locale = null;
    if(app()->getLocale() == "ar")
    {
        $locale_extension = '_ar'; ;
    }
    else{
       $locale_extension = '';
    }
    $settings = Setting::select( 'app_name',
        'app_logo',
        'phone_number',
        'turkey_phone_number',
        'address',
        'contact_email',
        'facebook_link',
        'youtube_link',
        'instagram_link',
        'linkedin_link',
        'twitter_link',
        'intro_text'.$locale_extension,
        'intro_sliding_words'.$locale_extension,
        'whatsapp_number',
        'video_section_link',
        'about_text'.$locale_extension,
        'vision_text'.$locale_extension,
        'goals_text'.$locale_extension,
        'values_text'.$locale_extension,
        'default_lang',
        'show_projects_section',
        'show_testimonials_section',
        'show_blog_section',
        'meta_title',
        'meta_image',
        'favicon',
        'meta_description',
        'meta_keywords'
        )->first()->toArray();
    $services = Service::select("title$locale_extension","description$locale_extension",'image')->get()->toArray();
    $steps = Step::select("title$locale_extension","description$locale_extension",'image')->orderBy('step_order','asc')->get()->toArray();
    $testimonials = Testimonial::get();
    $blogs =Post::published()->whereLanguage(app()->getLocale())->get();
    $projects =Project::with('types')->take(6)->get()->toArray();
    // dd(implode(', ',$settings["intro_sliding_words$locale_extension"]));
    $text_type_effect =  '"",';
    foreach (($settings["intro_sliding_words$locale_extension"] ?? []) as $key => $value) {
        if($key !=  count($settings["intro_sliding_words$locale_extension"]) -1)
        {
             $text_type_effect .= '"'.$value.'",';
        }
        else{$text_type_effect .= '"'.$value.'"';}
    }
    
    return view('home',compact('settings','services','steps','testimonials','locale_extension','blogs','projects',"text_type_effect"));
})->name('home');
Route::get('language/{locale}', function (string $locale) {
    if (! in_array($locale, ['en', 'ar'])) {
        abort(400);
    }

    app()->setLocale($locale);
    session()->put('locale', $locale);

    return redirect()->back();
})->name('change_locale'); 
Route::post('contact/send', function (Request $request) {
    $validated = $request->validate([
        'name'=>'string|required|max:80',
        'email'=>'email|required',
        'subject'=>'string|required|max:200',
        'message'=>'string|required|max:300',
    ]);
    
    try {
        //create contact
        $message =Contact::create($validated);
        //send email
        // Mail::to(Setting::first()->contact_email, Setting::first()->app_name)->send(new ContactMessage($message));
        session()->flash('success','تم ارسال الرسالة بنجاح وستم الرد عليك في أقرب  فرصة');
    } catch (\Throwable $th) {
       session()->flash('error','حدث خطأ أثناء الارسال يرجى المحاولة لاحقا');
    }
    
    return redirect('/#contact');
})->name('send_contact');
Route::get('/quota/new',function()
{
    $settings = Setting::select( 'app_name',
    'app_logo',
    'phone_number',
    'turkey_phone_number',
    'address',
    'contact_email',
    'facebook_link',
    'youtube_link',
    'instagram_link',
    'linkedin_link',
    'twitter_link',
    'default_lang',
    'meta_title',
    'meta_image',
    'favicon',
    'meta_description',
    'meta_keywords'
    )->first()->toArray();
    return view('add_quota',compact('settings'));
})
->name('create_quota');
Route::get('/quotation-terms-conditions',function(){

    return view('quotation_contract_conditions');

})->name('quotation_terms');
Route::get('/pages/{slug}', function ($slug) {
    // $page = Cache::remember("page_{$slug}", 3600, function () use ($slug) {
        $page= Page::where('is_active',1)->where('slug', 'like', "%$slug%")->firstOrFail();
    // });
    return view('show_page', compact('page'));
})->name('pages.show');
Route::middleware('auth')->get('/print-quota/{quota}',function(Quota $quota){

    $pdf = Pdf::loadView('pdf.quota', ['quota'=>$quota]);
    return $pdf->download("quotation_{{$quota->id}}.pdf");
    // return view('pdf.quota');

})->name('print_quota');
Route::middleware('auth')->get('/print-order/{order}',function(Order $order){

    $pdf = Pdf::loadView('pdf.order', ['order'=>$order]);
    return $pdf->download("order_$order->id.pdf");
    // return view('pdf.order');
})->name('print_order');
Route::middleware('auth')->get('/print-payment/{payment}',function(Payment $payment){

    $pdf = Pdf::loadView('pdf.payment', ['payment'=>$payment]);
    return $pdf->download("payment_$payment->id.pdf");
    // return view('pdf.payment');
})->name('print_payment');

Route::middleware('auth')->get('/print-pdf/{type}/{id}',function($type,$id=null){
    $file_name="";$pdf=null;
    switch ($type) {
        case 'payment':
                $payment = Payment::findOrFail($id);
                $pdf = Pdf::loadView('pdf.payment', ['payment'=>$payment]);
                $file_name = "payment_".(intval($payment->id) + 1000).".pdf";
            break;
        case 'services_payments':
                $payment = Payment::findOrFail($id);
                $pdf = Pdf::loadView('pdf.services_payments', ['payment'=>$payment]);
                $file_name = "services_payments_and_statements_".(intval($payment->id) + 1000).".pdf";
            break;
        case 'quota':
                $quota = Quota::findOrFail($id);
                $pdf = Pdf::loadView('pdf.quota', ['quota'=>$quota]);
                $file_name = "quota_".(intval($quota->id) + 1000).".pdf";
            break;
        case 'order':
                $order = Order::findOrFail($id);
                $pdf = Pdf::loadView('pdf.order', ['order'=>$order]);
                $file_name = "order_".(intval($order->id) + 1000).".pdf";
            break;
        case 'account_statement':
                $data['from'] = request()->query()['from'] ?? null;
                $data['to'] = request()->query()['to'] ?? null;
                $pdf = Pdf::loadView('pdf.account_statement', $data);
                $file_name = trans('extra_dash.account_statement').".pdf";
            break;
        default:
            break;
    }
   
    return $pdf->download($file_name);
    // return view('pdf.quota',);
})->name('print_pdf');
Route::middleware('auth')->get('/print-accont-statement',function(Request $request){

    return print_account_statement($request);
})->name('print_account_statement');
