@extends('layouts.app')
@section('content')
    <div>
        <section class="py-36 md:h-screen h-auto items-center flex relative relative bg-center bg-cover" id="home" style="background-image: url('{{ asset('assets/images/bg/import_export.jpg') }}')">
            <div class="absolute inset-0 bg-black opacity-80"></div>
            <div class="container relative">
                <div class="grid grid-cols-1 mt-12">
                    <h4 class="text-white lg:text-5xl text-2xl lg:leading-normal leading-normal font-medium mb-5 lg_992:mb-7 position-relative">{{ trans('landing.have_you_any_idea') }} <br>{{ trans('landing.we_can_help_you') }} <span class="typewrite relative text-type-element" data-period="2000" data-type='[{{$text_type_effect}}]'></span></h4>                
                    <div class="text-white opacity-70 mb-0 max-w-2xl lg:text-xl">{!!  $settings["intro_text$locale_extension"] !!}</div>
                
                    <div class="relative mt-10 flex gap-4 items-center">
                        <a href="https://china.trisoline.com" target="_blink" class="btn btn-sm  btn-md  bg-hoverTheme hover:bg-theme border-hoverTheme hover:border-theme text-white rounded-md">{{ trans('landing.china_branch') }}</a>
                        <a href="https://turkey.trisoline.com" target="" class="btn btn-sm btn-md btn bg-theme hover:bg-hoverTheme border-theme hover:border-hoverTheme text-white rounded-md">{{ trans('landing.turkey_branch') }}</a>
                    </div>
                </div>
            </div><!--end container-->
        </section><!--end section-->
        <!-- Hero End -->

        <!-- Start -->
        <section class="relative md:py-24 py-16 px-3  md:px-0 bg-gray-50 dark:bg-slate-800" id="about">
            <div class="container mx-auto">
                <div class="grid grid-cols-1 lg:grid-cols-12 md:grid-cols-2 gap-10 items-center">
                    <div class="lg:col-span-5">
                        <div class="relative">
                            <img src="{{asset('assets/images/trisoline_company.webp')}}" class="rounded-lg shadow-lg relative" alt="">
                            <!--<div class="absolute bottom-2/4 translate-y-2/4 start-0 end-0 text-center">-->
                            <!--    <button type="button" data-type="iframe" data-target="https://www.facebook.com/watch/?v=942314547618965" class="lightbox h-20 w-20 rounded-full shadow-lg shadow-slate-100 dark:shadow-slate-800 inline-flex items-center justify-center bg-white dark:bg-slate-900 text-hoverTheme">-->
                            <!--        <i class="mdi mdi-play inline-flex items-center justify-center text-2xl"></i>-->
                            <!--    </button>-->
                            <!--</div>-->
                        </div>
                    </div><!--end col-->

                    <div class="lg:col-span-7">
                        <div class="lg:ms-7">
                            <h6 class="text-hoverTheme text-lg font-medium uppercase mb-2">{{ trans('landing.about_us') }}<hr class="w-14 ltr:w-22 h-1 my-2  rounded-md bg-hoverTheme"></h6>
                            <h3 class="mb-4 md:text-2xl text-xl font-medium dark:text-white">{{ trans('landing.company_overview') }}</h3>

                            <div class="text-slate-400 dark:text-slate-300 max-w-2xl mx-auto text-justify">{!! $settings["about_text$locale_extension"] !!}</div>
                        
                            <div class="relative mt-10">
                                <a href="#portfolio" class="btn bg-hoverTheme hover:bg-orange-700 border-hoverTheme hover:border-orange-700 text-white rounded-md">{{ trans('landing.portfolio') }}</a>
                            </div>
                        </div>
                    </div><!--end col-->
                </div><!--end grid-->
            </div><!--end container-->
        </section><!--end section-->
        <!-- End -->

        <!-- Start -->
        <section class="relative md:py-24 py-16 px-3  md:px-0" id="features">
            <div class="container lg mx-auto">
                <div class="grid grid-cols-1 lg:grid-cols-2 md:grid-cols-2 pb-8 items-center">
                    <div>
                        <h6 class="text-hoverTheme text-lg font-medium uppercase mb-2">{{ trans('landing.services_we_offer') }}<hr class="w-38 h-1 my-2  rounded-md bg-hoverTheme"></h6>
                        <h3 class="mb-4 md:text-2xl text-xl font-semibold dark:text-white md:mb-0">{{ trans('landing.best_solutions') }} <br class="hidden "> {{ trans('landing.for_your_business') }} </h3>
                    </div>

                    <div>
                        <p class="text-slate-400 dark:text-slate-300 max-w-xl">{{ trans('landing.launch_your_business') }}</p>
                    </div>
                </div><!--end grid-->
 
                <div class="grid grid-cols-1 lg:grid-cols-3 md:grid-cols-2 gap-6 group">
                    @foreach ($services as $service)
                   
                    <div class="features shadow-xl shadow-slate-200 dark:shadow-slate-800 transition duration-500 rounded-md mt-8 pb-6 hover:origin-center hover:scale-110 transition duration-500">
                        <div class="w-full h-54 rounded-md text-3xl flex align-middle justify-center items-center shadow-sm ">
                            <img src="{{\Storage::url($service['image'])}}" class="w-full h-full rounded-t-md " alt="">
                        </div>
    
                        <div class="content mt-7 p-3 text-center">
                            <a href="javascript:void()" class="text-lg hover:text-hoverTheme dark:text-white dark:hover:text-hoverTheme transition-all duration-500 ease-in-out font-medium">
                               {{$service['title'.$locale_extension]}}
                                <hr class="w-16 h-1 my-3 mx-auto rounded-md bg-hoverTheme">
                            </a>
                            <div class="text-slate-500 mt-5 ltr:text-left rtl:text-right px-3">{!!$service['description'.$locale_extension]!!}</div>
                            
                            <!-- <div class="mt-5">
                                <a href="" class="btn btn-link hover:text-hoverTheme dark:hover:text-hoverTheme after:bg-hoverTheme dark:text-white transition duration-500">Read More <i class="uil uil-arrow-right"></i></a>
                            </div> -->
                        </div>
                    </div>
                    @endforeach
                </div><!--end grid-->
            </div><!--end container-->                 
            
            <div class="container md:mt-24 mt-16">
                <div class="grid grid-cols-1 pb-8 text-center">
                    <h6 class="text-hoverTheme text-lg font-medium uppercase mb-2">{{ trans('landing.operation_guide') }}<hr class="w-36 ltr:w-40 h-1 my-2 mx-auto rounded-md bg-hoverTheme"></h6>
                    <h3 class="mb-4 md:text-2xl text-xl font-medium dark:text-white">{{ trans('landing.digital_system_for_our_business') }}</h3>

                    <p class="text-slate-400 dark:text-slate-300 max-w-xl mx-auto">{{ trans('landing.operation_guide_subtext') }}</p>
                </div><!--end grid-->

                <div class="grid grid-cols-1 mt-8">
                    <div class="timeline relative">
                        @foreach ($steps as $index =>$step)
                            
                        
                        <div class="timeline-item @if(!$loop->first) mt-5 pt-4 @endif">
                            <div class="grid sm:grid-cols-2">
                                <div class=" @if($index % 2 !==0) md:order-1 order-2 @endif">
                                    <div class="duration date-label-left @if($index % 2 !==0)  ltr:float-left rtl:float-right md:ms-7 rotate-180 @else  ltr:float-right rtl:float-left md:me-7  @endif relative">
                                        <img src="{{\Storage::url($step['image'])}}" class="h-64 w-64" alt="">
                                    </div>
                                </div><!--end col-->
                                <div class="mt-4 md:mt-0">
                                    <div class="event @if($index % 2 !==0) event-description-right ltr:float-left rtl:float-right ltr:text-left rtl:text-right md:ms-7 @else   event-description-left ltr:float-left rtl:float-right ltr:text-left rtl:text-right md:ms-7 @endif">
                                        <h5 class="text-lg dark:text-white mb-1 font-medium">{{$step["title$locale_extension"]}}</h5>
                                        <div class="timeline-subtitle mt-3 mb-0 text-slate-400">{!!$step["description$locale_extension"]!!}</div>
                                    </div>
                                </div><!--end col-->
                            </div><!--end grid-->
                        </div><!--end timeline item-->
                        @endforeach
                       
                    </div>
                </div>
            </div><!--end container-->
        </section><!--end section-->
        <!-- End -->
        @if($settings['show_projects_section'])
        <!-- Start -->
        <section class="relative md:py-24 py-16 px-3  md:px-0 bg-gray-50 dark:bg-slate-800" id="portfolio">
            <div class="container">
                <div class="grid grid-cols-1 pb-8 text-center">
                    <h6 class="text-hoverTheme text-base font-medium uppercase mb-2">{{ trans('landing.portfolio') }}<hr class="w-26 ltr:w-18 h-1 my-2 mx-auto rounded-md bg-hoverTheme"></h6>
                    <h3 class="mb-4 md:text-2xl text-xl font-medium dark:text-white">{{ trans('landing.our_services_and_projects') }}</h3>

                    {{-- <p class="text-slate-400 dark:text-slate-300 max-w-xl mx-auto">Launch your campaign and benefit from our expertise on designing and managing conversion centered Tailwind CSS html page.</p> --}}
                </div><!--end grid-->

                <div class="grid grid-cols-1 lg:grid-cols-4 md:grid-cols-2 gap-6 mt-8">
                    @forelse ($projects as $p)
                    <div class="relative rounded-md shadow-sm overflow-hidden group">
                        <img src="{{\Storage::url($p['thumbnail'])}}" class="group-hover:origin-center group-hover:scale-110 group-hover:rotate-3 transition duration-500" alt="">
                        <div class="absolute inset-0 group-hover:bg-black opacity-50 transition duration-500 z-0"></div>

                        <div class="content">
                            <div class="icon absolute z-10 opacity-0 group-hover:opacity-100 top-4 end-4 transition-all duration-500">
                                <a href="{{\Storage::url($p['thumbnail'])}}" class="btn bg-hoverTheme hover:bg-orange-700 border-hoverTheme hover:border-orange-700 text-white btn-icon rounded-full lightbox"><i class="uil uil-camera"></i></a>
                            </div>

                            <div class="absolute z-10 opacity-0 group-hover:opacity-100 bottom-4 start-4 transition-all duration-500">
                                <a href="javascript:void()" class="h6 text-md font-medium text-white hover:text-hoverTheme transition duration-500">{{$p["title$locale_extension"]}}</a>
                                <p class="text-slate-100 tag mb-0 text-sm">
                                    @foreach ($p['types'] as $type)
                                        <span>{{$type["title$locale_extension"]}}  ,  </span>
                                    @endforeach
                                </p>
                            </div>
                        </div>
                    </div>
                    @empty
                        <div class="alert text-info text-lg">No Project added by the admin.</div>
                    @endforelse
                   
                </div><!--end grid-->
            </div><!--end container-->
        </section><!--end section-->
        <!-- End -->
        @endif
        <!-- Start -->
        <section class="py-12 w-full table relative bg-center bg-cover" style="background-image: url('{{ asset('shipping.jpg') }}')">
            <div class="absolute inset-0 bg-black opacity-80"></div>
            
            <div class="relative md:grid md:grid-cols-3 gap-4 mx-3">
                <div class=" h-full py-10  bg-[#1d8fc3] bg-center text-center p-1 ">
                    <h3 class="mb-6 md:text-3xl text-2xl text-white font-medium">{{ trans('landing.our_vision') }}</h3>

                 <div class="text-white md:text-2xl text-md max-w-xl mx-auto  px-6 lg:px-0  ltr:text-left rtl:text-right">{{  $settings["vision_text$locale_extension"]}}</div>
                </div>
                <div class=" h-full py-10  bg-[#fe7b07] bg-center text-center p-1 ">
                    <h3 class="mb-6 md:text-3xl text-2xl text-white font-medium">{{ trans('landing.our_goals') }}</h3>

                    <div class="text-white md:text-2xl text-md max-w-xl mx-auto  px-6 lg:px-0  ltr:text-left rtl:text-right">{{  $settings["goals_text$locale_extension"]}}</div>
                
                </div>
                <div class=" h-full py-10  bg-[#695f5f] bg-center text-center p-1 ">
                    <h3 class="mb-6 md:text-3xl text-2xl text-white font-medium">{{ trans('landing.our_values') }}</h3>

                    <div class="text-white md:text-2xl text-md max-w-xl mx-auto  px-6 lg:px-0  ltr:text-left rtl:text-right">{{ $settings["values_text$locale_extension"]}}</div>
                
                </div>
            </div><!--end container-->
        </section><!--end section-->
        <!-- End -->

        @if($settings['show_testimonials_section'])
        <!-- start -->
        <section class="relative md:py-24 py-16 px-3  md:px-0 bg-gray-50 dark:bg-slate-800" id="testi">
            <div class="container">
                <div class="grid grid-cols-1 pb-8 text-center">
                    <h6 class="text-hoverTheme text-lg font-medium uppercase mb-2">{{ trans('landing.clients_section') }}<hr class="w-26   ltr:w-37 h-1 my-2 mx-auto rounded-md bg-hoverTheme"></h6>
                    <h3 class="mb-4 md:text-2xl text-xl font-medium dark:text-white">{{ trans('landing.some_clients_thoughts') }}</h3>

                    <!-- <p class="text-slate-400 dark:text-slate-300 max-w-xl mx-auto">Launch your campaign and benefit from our expertise on designing and managing conversion centered Tailwind CSS html page.</p> -->
                </div><!--end grid-->
                
                <div class="grid grid-cols-1 mt-8 relative">
                    <div class="tiny-two-item">
                        @forelse ($testimonials as $te)
                        <div class="tiny-slide">
                            <div class="lg:flex p-6 lg:p-0 relative rounded-md shadow shadow-slate-200 dark:shadow-slate-700 bg-white dark:bg-slate-900 overflow-hidden m-2">
                                <img class="w-24 h-24 lg:w-48 lg:h-auto lg:rounded-none rounded-full mx-auto" src="{{\Storage::url($te->client_thumbnail)}}" alt="" width="384" height="512">
                                <div class="pt-6 lg:p-6 text-center lg:text-left space-y-4">
                                    <p class="text-base text-slate-500 dark:text-slate-200"> "{{$te->content}}"</p>
                                    
                                    <div>
                                        <span class="text-hoverTheme block mb-1">{{$te->client_name}}</span>
                                        <span class="text-slate-400 text-sm dark:text-white/60 block">{{$te->client_country}}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @empty
                            <div class="alert text-info text-lg">No Review Yet.</div>
                        @endforelse
                    </div>
                </div><!--end grid-->
            </div><!--end container-->
        </section><!--end section-->
        <!-- End -->
        @endif
        <section class="bg-white dark:bg-gray-900">
            <div class="container flex flex-col  items-center px-4 py-12 mx-auto xl:flex-row">
                <div class="flex justify-center xl:w-1/2">
                    <img class="h-80 w-80 sm:w-[28rem] sm:h-[28rem] flex-shrink-0 object-cover rounded-full" src="https://images.unsplash.com/photo-1551650975-87deedd944c3?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1974&q=80" alt="">
                </div>
        
                <div class="md:flex flex-col items-center mt-6 xl:items-start xl:w-1/2 xl:mt-0">
                    <h2 class="text-2xl font-semibold tracking-tight text-gray-800 xl:text-3xl dark:text-white">
                        {{trans('landing.download_free_app')}}
                    </h2>
        
                    <p class="block max-w-2xl mt-4 text-gray-500 dark:text-gray-300 justify">
                    {{trans('landing.download_free_app_description')}}
                    </p>
        
                    <div class="mt-6 sm:-mx-2 w-full md:flex justify-between items-center gap-2">
                        <a href="https://apps.apple.com/us/app/trs-client/id6745101348" class="inline-flex items-center justify-center w-full px-4 text-sm py-2.5 overflow-hidden text-white transition-colors duration-300 bg-gray-900 rounded-lg shadow sm:w-auto sm:mx-2 hover:bg-gray-700 dark:bg-gray-800 dark:hover:bg-gray-700 focus:ring focus:ring-gray-300 focus:ring-opacity-80">
                            <svg class="w-5 h-5 mx-2 fill-current" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 512 512" xml:space="preserve">
                                <g>
                                    <g>
                                        <path d="M407,0H105C47.103,0,0,47.103,0,105v302c0,57.897,47.103,105,105,105h302c57.897,0,105-47.103,105-105V105C512,47.103,464.897,0,407,0z M482,407c0,41.355-33.645,75-75,75H105c-41.355,0-75-33.645-75-75V105c0-41.355,33.645-75,75-75h302c41.355,0,75,33.645,75,75V407z"></path>
                                    </g>
                                </g>
                                <g>
                                    <g>
                                        <path d="M305.646,123.531c-1.729-6.45-5.865-11.842-11.648-15.18c-11.936-6.892-27.256-2.789-34.15,9.151L256,124.166l-3.848-6.665c-6.893-11.937-22.212-16.042-34.15-9.151h-0.001c-11.938,6.893-16.042,22.212-9.15,34.151l18.281,31.664L159.678,291H110.5c-13.785,0-25,11.215-25,25c0,13.785,11.215,25,25,25h189.86l-28.868-50h-54.079l85.735-148.498C306.487,136.719,307.375,129.981,305.646,123.531z"></path>
                                    </g>
                                </g>
                                <g>
                                    <g>
                                        <path d="M401.5,291h-49.178l-55.907-96.834l-28.867,50l86.804,150.348c3.339,5.784,8.729,9.921,15.181,11.65c2.154,0.577,4.339,0.863,6.511,0.863c4.332,0,8.608-1.136,12.461-3.361c11.938-6.893,16.042-22.213,9.149-34.15L381.189,341H401.5c13.785,0,25-11.215,25-25C426.5,302.215,415.285,291,401.5,291z"></path>
                                    </g>
                                </g>
                                <g>
                                    <g>
                                        <path d="M119.264,361l-4.917,8.516c-6.892,11.938-2.787,27.258,9.151,34.15c3.927,2.267,8.219,3.345,12.458,3.344c8.646,0,17.067-4.484,21.693-12.495L176.999,361H119.264z"></path>
                                    </g>
                                </g>
                            </svg>
        
                            <span class="mx-2">
                               {{trans('landing.get_it_on_app_store')}}
                            </span>
                        </a>
        
                        <a href="https://play.google.com/store/apps/details?id=com.trisoline_global.sa.trisoline_global&pcampaignid=web_share"
                            class="inline-flex items-center bg-theme justify-center w-full px-4 text-sm py-2.5 mt-4 md:mt-0 overflow-hidden text-white transition-colors duration-300 bg-blue-600 rounded-lg shadow sm:w-auto sm:mx-2 sm:mt-0 hover:bg-blue-500 focus:ring focus:ring-blue-300 focus:ring-opacity-80">
                            <svg class="w-5 h-5 mx-2 fill-current" viewBox="-28 0 512 512.00075" xmlns="http://www.w3.org/2000/svg">
                                <path d="m432.320312 215.121094-361.515624-208.722656c-14.777344-8.53125-32.421876-8.53125-47.203126 0-.121093.070312-.230468.148437-.351562.21875-.210938.125-.421875.253906-.628906.390624-14.175782 8.636719-22.621094 23.59375-22.621094 40.269532v417.445312c0 17.066406 8.824219 32.347656 23.601562 40.878906 7.390626 4.265626 15.496094 6.398438 23.601563 6.398438s16.214844-2.132812 23.601563-6.398438l361.519531-208.722656c14.777343-8.53125 23.601562-23.8125 23.601562-40.878906s-8.824219-32.347656-23.605469-40.878906zm-401.941406 253.152344c-.21875-1.097657-.351562-2.273438-.351562-3.550782v-417.445312c0-2.246094.378906-4.203125.984375-5.90625l204.324219 213.121094zm43.824219-425.242188 234.21875 135.226562-52.285156 54.539063zm-6.480469 429.679688 188.410156-196.527344 54.152344 56.484375zm349.585938-201.835938-80.25 46.332031-60.125-62.714843 58.261718-60.773438 82.113282 47.40625c7.75 4.476562 8.589844 11.894531 8.589844 14.875s-.839844 10.398438-8.589844 14.875zm0 0">
                                </path>
                            </svg>
        
                            <span class="mx-2">
                               {{trans('landing.get_it_on_google_play')}}
                            </span>
                        </a>
                    </div>
                </div>
            </div>
        </section>
        @if($settings["show_blog_section"] && count($blogs))
        <!-- Start -->
        <section class="relative md:py-24 py-16 px-3  md:px-0" id="blog">
            <div class="container">
                <div class="grid grid-cols-1 pb-8 text-center">
                    <h6 class="text-hoverTheme text-lg font-medium uppercase mb-2">{{ trans('landing.blog') }}<hr class="w-14 ltr:w-12 h-1 my-2 mx-auto rounded-md bg-hoverTheme"></h6>
                    <h3 class="mb-4 md:text-2xl text-xl font-medium dark:text-white">{{ trans('landing.latest_news') }}</h3>

                    <!-- <p class="text-slate-400 dark:text-slate-300 max-w-xl mx-auto">Launch your campaign and benefit from our expertise on designing and managing conversion centered Tailwind CSS html page.</p> -->
                </div><!--end grid-->

                <div class="grid grid-cols-1 lg:grid-cols-3 md:grid-cols-2 gap-6 mt-8">
                    @foreach ($blogs as $blog)
                        
                    <div class="blog relative rounded-md shadow shadow-slate-200 dark:shadow-slate-800 overflow-hidden">
                        <img src="{{\Storage::url($blog->cover_photo_path)}}"  alt="{{$blog->photo_alt_text}}">
    
                        <div class="content p-6 text-right">
                            <a href="javascript:void()" class="text-md md:text-lg  dark:text-white  font-medium">{{$blog->title}}</a>
                            {{-- <pre class="text-slate-400 mt-3">{!!Illuminate\Support\Str::limit($blog->body,100)!!}</pre><br> --}}
                            
                            <div class="mt-5">
                                <a href="{{route('filamentblog.post.show',$blog->slug)}}" class="btn text-theme btn-link hover:text-hoverTheme dark:hover:text-hoverTheme after:bg-hoverTheme dark:text-white transition duration-500">قراءة المزيد <i class="uil uil-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div><!--end grid-->
            </div><!--end container-->
        </section><!--end section-->
        <!-- End -->
        @endif
        <!-- Start -->
        <section class="relative md:py-24 py-16 px-3  md:px-0 bg-gray-50 dark:bg-slate-800" id="contact">
            <div class="container">
                <div class="grid grid-cols-1 pb-8 text-center">
                    <!-- <h6 class="text-hoverTheme text-base font-medium uppercase mb-2">تواصل معنا</h6> -->
                    <h3 class="mb-4 md:text-2xl text-xl font-medium dark:text-white text-hoverTheme ">{{ trans('landing.contact_us') }}<hr class="w-20 ltr:w-32 h-1 my-2 mx-auto rounded-md bg-hoverTheme"></h3>

                    <p class="text-slate-400 dark:text-slate-300 max-w-xl mx-auto">{{ trans('landing.you_can_contact_us_and_reply_soon') }}</p>
                </div><!--end grid-->

                <div class="grid grid-cols-1 lg:grid-cols-12 md:grid-cols-2 mt-8 items-center gap-6">
                    <div class="lg:col-span-8">
                        <div class="p-6 rounded-md shadow bg-white dark:bg-slate-900">
                            <form method="post" name="myForm" id="myForm" action="" onsubmit="return validateForm()">
                                @csrf
                                <p class="mb-0" id="error-msg"></p>
                                <div id="simple-msg"></div>
                                <div class="grid lg:grid-cols-12 lg:gap-6">
                                    <div class="lg:col-span-6 mb-5">
                                        <input name="name" id="name" type="text" disabled class="form-input" placeholder="{{ trans('landing.full_name') }} :">
                                    </div>
    
                                    <div class="lg:col-span-6 mb-5">
                                        <input name="email" id="email" type="email" disabled class="form-input" placeholder="{{ trans('landing.email') }} :">
                                    </div><!--end col-->
                                </div>

                                <div class="grid grid-cols-1">
                                    <div class="mb-5">
                                        <input name="subject" id="subject" class="form-input" disabled placeholder="{{ trans('landing.subject') }} :">
                                    </div>

                                    <div class="mb-5">
                                        <textarea name="message" id="comments" class="form-input textarea h-28" disabled placeholder="{{ trans('landing.message_body') }} :"></textarea>
                                    </div>
                                </div>
                                @if (session('error'))
                                <p class=" text-xs mt-1" style="color: red;margin-bottom:7px">{{ session('error')  }}</p>
                                @enderror
                                @if (session('success'))
                                    <p class="mt-1" style="color: green;margin-bottom:7px">{{ session('success') }}</p>
                                @endif
                                <button type="submit" id="submit" name="send" disabled class="btn  btn-sm bg-hoverTheme hover:bg-orange-700 border-hoverTheme hover:border-orange-700 text-white rounded-md h-11 justify-center flex items-center">{{ trans('landing.send_message') }}</button>
                            </form>
                        </div>
                    </div>

                    <div class="lg:col-span-4">
                        <div class="lg:ms-8">
                            <div class="flex">
                                <div class="icons text-center mx-auto">
                                    <i class="uil uil-phone block rounded text-2xl dark:text-white mb-0"></i>
                                </div>
    
                                <div class="flex-1 ms-6">
                                    <h5 class="text-md md:text-lg dark:text-white mb-2 font-medium">{{ trans('landing.phone_number') }}</h5>
                                    <a href="tel:+152534-468-854" class="text-sm md:text-md text-slate-400">{{$settings['phone_number']}}</a>
                                </div>
                            </div>
                            <div class="flex mt-4">
                                <div class="icons text-center mx-auto">
                                    <i class="uil uil-phone block rounded text-2xl dark:text-white mb-0"></i>
                                </div>
    
                                <div class="flex-1 ms-6">
                                    <h5 class="text-md md:text-lg dark:text-white mb-2 font-medium">{{ trans('landing.turkey_phone_number') }}</h5>
                                    <a href="tel:+152534-468-854" class="text-sm md:text-md text-slate-400">{{$settings['turkey_phone_number']}}</a>
                                </div>
                            </div>
    
                            <div class="flex mt-4">
                                <div class="icons text-center mx-auto">
                                    <i class="uil uil-envelope block rounded text-2xl dark:text-white mb-0"></i>
                                </div>
    
                                <div class="flex-1 ms-6">
                                    <h5 class="text-md md:text-lg dark:text-white mb-2 font-medium">{{ trans('landing.email') }}</h5>
                                    <a href="mailto:contact@example.com" class="text-sm md:text-md text-slate-400">{{$settings['contact_email']}}</a>
                                </div>
                            </div>
    
                            <div class="flex mt-4">
                                <div class="icons text-center mx-auto">
                                    <i class="uil uil-map-marker block rounded text-2xl dark:text-white mb-0"></i>
                                </div>
    
                                <div class="flex-1 ms-6">
                                    <h5 class="text-md md:text-lg dark:text-white mb-2 font-medium">{{ trans('landing.address') }}</h5>
                                    <p class="text-sm md:text-md text-slate-400 mb-2">{{$settings['address']}}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div><!--end grid-->
            </div><!--end container-->
        </section><!--end section-->
        <!-- End -->
    </div>
@endsection