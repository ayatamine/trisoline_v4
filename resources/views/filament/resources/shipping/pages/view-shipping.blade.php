<x-filament-panels::page>
    <div class="min-h-screen bg-gray-100 dark:bg-gray-900 p-8">
        <div class="2xl:flex  justify-between gap-4">
            <div class="border border-green-500 rounded p-6 py-6 bg-white dark:bg-gray-800 2xl:w-50 2xl:flex-1">
                <div class="flex justify-between items-center gap-4">
                    <div class="rounded-full border p-2">
                       
                        <!-- Generator: Adobe Illustrator 19.0.0, SVG Export Plug-In . SVG Version: 6.00 Build 0)  -->
                        <svg class="h-8 w-8" version="1.1" id="Capa_1" xmlns="http://www.w3.org/2000/svg"
                            xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 392.8 392.8"
                            style="enable-background:new 0 0 392.8 392.8;" xml:space="preserve">
                            <g>
                                <polygon style="fill:#D9AC80;"
                                    points="196.4,0 292,49.2 388,98 292,147.2 196.4,196.4 100.8,147.2 4.8,98 100.8,49.2 	" />
                                <polygon style="fill:#D7BAA4;"
                                    points="316,179.6 316,135.2 268,159.6 268,204 294.4,171.6 	" />
                                <polygon style="fill:#A67E4F;"
                                    points="196.4,196.4 196.4,392.8 388,294.8 388,98 316,135.2 314.4,136 314.4,179.2 294.4,171.6 
                            268,204 268,159.6 	" />
                                <polygon style="fill:#926E43;"
                                    points="196.4,392.8 196.4,196.4 100.8,147.2 4.8,98 4.8,294.8 	" />
                                <polygon style="fill:#F2D3BA;"
                                    points="76.8,61.2 268,159.6 314.4,136 316,135.2 124.8,36.8 100.8,49.2 	" /></g><g></g><g></g><g></g><g></g><g></g><g></g><g></g><g></g><g></g><g></g><g></g><g></g><g></g><g></g>
                        </svg>

                    </div>
                    <h2 class="text-xl font-semibold">@if(!$this->record->tracking_number) {{"#00".$this->record->id}}
                      @else 
                      <a class="flex items-center gap-1 text-blue-400 underline" href="https://parcelsapp.com/en/tracking/{{$this->record->tracking_number}}" target="_blank">
                       {{$this->record->tracking_number}} 
                       <x-filament::icon-button
                          icon="heroicon-m-eye"
                          label="New label"
                       />
                      </a>
                      @endif
                    </h2>
                    @if(now() < $this->record->arrival_date)
                        <x-filament::badge size="xl">
                            {{ trans('dash.on_way') }}
                        </x-filament::badge>
                    @else 
                        <x-filament::badge size="xl" color="success">
                            {{ trans('dash.arrived') }}
                        </x-filament::badge>
                    @endif
                </div>
                <hr class="my-4">
                <div>
                    <h3 class="text-gray-800 dark:text-gray-400">{{trans('dash.estimated_duration')}} </h3>
                    <h1 class="text-lg md:!text-2xl font-bold my-2">
                      @if($this->record->start_date && $this->record->arrival_date)
                          {{ $this->record->start_date->diffInDays($this->record->arrival_date) }}
                          {{ trans_choice('dash.day', $this->record->start_date->diffInDays($this->record->arrival_date)) }}
                      @else
                          {{ trans('dash.not_available') }}
                      @endif
                    </h1>
                    <div class="w-full py-6">
                      <div class="flex">
                        <div class="w-1/5">
                          <div class="relative mb-2">
                            <div class="w-10 h-10 mx-auto bg-green-500 rounded-full text-lg text-white flex items-center">
                              <span class="text-center text-white w-full flex items-center justify-center">
                                <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" xml:space="preserve" width="300" height="300" version="1.1" style="shape-rendering:geometricPrecision; text-rendering:geometricPrecision; image-rendering:optimizeQuality; fill-rule:evenodd; clip-rule:evenodd" viewBox="0 0 1707 1707" xmlns:svgjs="http://svgjs.dev/svgjs"><g width="100%" height="100%" transform="matrix(1,0,0,1,0,0)"><defs>
                                  <style type="text/css">
                                   
                                    .fil0 {fill:#fff;fill-rule:nonzero}
                                   
                                  </style>
                                 </defs><g id="Layer_x0020_1">
                                  <metadata id="CorelCorpID_0Corel-Layer"/>
                                  <path class="" d="M853 0c236,0 449,96 604,250 154,154 250,368 250,603 0,236 -96,449 -250,604 -155,154 -368,250 -604,250 -235,0 -449,-96 -603,-250 -154,-155 -250,-368 -250,-604 0,-235 96,-449 250,-603 154,-154 368,-250 603,-250z" fill="#ffffff" fill-opacity="1" data-original-color="#000000ff" stroke="none" stroke-opacity="1"/>
                                 </g></g></svg>
                              </span>
                            </div>
                          </div>
                    
                          <div class="text-xs md:text-base text-center">
                              <span class="font-semibold text-sm">{{$this->record->departure_port}}</span> <br>
                              <span class="text-gray-500 font-semibold mt-1 block">{{\Carbon\Carbon::createFromDate($this->record->start_date)->isoFormat('ll')}}</span>
                          </div>
                        </div>
                    
                    
                        @php
                            $start_date = \Carbon\Carbon::createFromDate($this->record->start_date);
                            $now = \Carbon\Carbon::now();

                            $now = now();
                            $start_date = \Carbon\Carbon::parse($this->record->start_date);
                            $arrival_date = \Carbon\Carbon::parse($this->record->arrival_date);

                            // Calculate total duration and elapsed time
                            $total_duration = $start_date->diffInDays($arrival_date);
                            $elapsed_duration = $start_date->diffInDays($now);

                            // Calculate progress percentages
                            $passed_duration_width = min(100, max(0, ($elapsed_duration * 100) / $total_duration));
                            $rest_duration_width = 100 - $passed_duration_width;

                        @endphp 
                        <div class="w-3/5">
                          <div class="flex items-center justify-between mb-2">
                            <div class="flex align-center items-center align-middle content-center" style="width:{{$passed_duration_width}}%">
                              <div class="w-full bg-gray-200 rounded items-center align-middle align-center flex-1">
                                <div class="w-0 bg-green-300 py-1 rounded" style="width: 100%;"></div>
                              </div>
                            </div>
                    
                            <div class="w-11 h-11 mx-2 bg-white  rounded-full text-lg text-white flex flex-col items-center">
                              <span class="text-center text-gray-600 w-full">
                                  <svg class="h-8 w-10 mt-1" id="Capa_1" enable-background="new 0 0 512.001 512.001" height="512" viewBox="0 0 512.001 512.001" width="512" xmlns="http://www.w3.org/2000/svg"><g><path d="m234.572 243.379h85.057v50.336h-85.057z" fill="#80b4fb"/><path d="m135.598 284.229 22.095 9.085 14.931-13.861v-111.34c0-4.65-3.77-8.42-8.42-8.42h-117.354c-4.65 0-8.42 3.77-8.42 8.42v95.603l16.76 20h77.809c.892-.001 1.774.174 2.599.513z" fill="#e7ecf6"/><path d="m164.204 159.693h-21.44c4.65 0 8.42 3.77 8.42 8.42v122.525l21.44-11.185v-111.34c0-4.651-3.77-8.42-8.42-8.42z" fill="#d8e2f1"/><path d="m248.552 315.491h-39.254v-274.44c0-5.705 6.922-8.534 10.918-4.462l23.795 24.247c2.91 2.966 4.541 6.955 4.541 11.111z" fill="#365e7d"/><path d="m244.011 60.836-23.795-24.247c-3.996-4.072-10.918-1.242-10.918 4.462v11.206l18.367 18.716c2.91 2.966 4.541 6.955 4.541 11.111v233.407h16.346v-243.544c0-4.156-1.631-8.145-4.541-11.111z" fill="#2b4d66"/><path d="m504.501 293.715c-20.8 19.12-37.46 38.23-49.96 57.35-6.36 9.71-11.65 19.43-15.86 29.14-1.45 3.35-2.78 6.7-3.97 10.05-6.01 16.79-8.81 33.57-8.42 50.35.18 7.93-6.3 14.41-14.22 14.41h-324.09c-23.46 0-42.48-19.03-42.48-42.49v-46.83c0-2.88-.54-5.74-1.58-8.43l-2.41-6.2-34.01-87.35h125.5c.89 0 1.77.17 2.6.51l68 27.96c2.45 1.01 5.08 1.53 7.72 1.53z" fill="#df6b57"/><g><path d="m477.432 293.715c-20.8 19.12-37.46 38.23-49.96 57.35-6.36 9.71-11.65 19.43-15.86 29.14-1.45 3.35-2.78 6.7-3.97 10.05-6.01 16.79-8.81 33.57-8.42 50.35.18 7.93-6.3 14.41-14.22 14.41h27.068c7.92 0 14.4-6.48 14.22-14.41-.39-16.78 2.41-33.56 8.42-50.35 1.19-3.35 2.52-6.7 3.97-10.05 4.21-9.71 9.5-19.43 15.86-29.14 12.5-19.12 29.16-38.23 49.96-57.35z" fill="#dd544f"/></g><path d="m134.547 65.464h-58.04c-4.566 0-8.267 3.701-8.267 8.267v85.962h74.573v-85.962c.001-4.566-3.701-8.267-8.266-8.267z" fill="#c3d5ef"/><path d="m134.547 65.464h-18.44c4.566 0 8.267 3.701 8.267 8.267v85.962h18.44v-85.962c0-4.566-3.702-8.267-8.267-8.267z" fill="#b7c8ea"/><path d="m123.967 263.715h-36.88v-34.302c0-2.63 2.132-4.761 4.761-4.761h27.357c2.63 0 4.761 2.132 4.761 4.761v34.302z" fill="#80b4fb"/><path d="m404.687 243.379h85.057v50.336h-85.057z" fill="#b3e59f"/><path d="m470.06 243.379h19.685v50.336h-19.685z" fill="#95d6a4"/><path d="m319.63 243.379h85.057v50.336h-85.057z" fill="#eab14d"/><path d="m385.003 243.379h19.685v50.336h-19.685z" fill="#e49542"/><path d="m404.687 193.043h85.057v50.336h-85.057z" fill="#365e7d"/><path d="m470.06 193.043h19.685v50.336h-19.685z" fill="#2b4d66"/><path d="m342.982 98.649h85.057v50.336h-85.057z" fill="#b3e59f"/><path d="m408.355 98.649h19.685v50.336h-19.685z" fill="#95d6a4"/><path d="m319.63 193.043h85.057v50.336h-85.057z" fill="#df6b57"/><path d="m385.003 193.043h19.685v50.336h-19.685z" fill="#dd544f"/><path d="m299.945 243.379h19.685v50.336h-19.685z" fill="#61a2f9"/><g><path d="m7.501 450.013c41.418 0 41.418-30 82.837-30s41.418 30 82.837 30c41.417 0 41.417-30 82.833-30 41.415 0 41.415 30 82.831 30s41.416-30 82.832-30c41.415 0 41.415 30 82.831 30v58.238h-497z" fill="#d3effb"/><path d="m421.67 420.013c-41.416 0-41.416 30-82.832 30-41.415 0-41.415-30-82.831-30-41.417 0-41.417 30-82.833 30-41.418 0-41.418-30-82.837-30-41.418 0-41.418 30-82.837 30v22.593c41.418 0 41.418-30 82.837-30 41.418 0 41.418 30 82.837 30 41.417 0 41.417-30 82.833-30 41.415 0 41.415 30 82.831 30s41.416-30 82.832-30c41.415 0 41.415 30 82.831 30v-22.593c-41.416 0-41.416-30-82.831-30z" fill="#b1e4f9"/></g><path d="m454.541 351.065c-6.36 9.71-11.65 19.43-15.86 29.14-1.45 3.35-2.78 6.7-3.97 10.05h-389.21v-24.56c0-2.88-.54-5.74-1.58-8.43l-2.41-6.2z" fill="#e7ecf6"/><path d="m411.612 380.205c-1.45 3.35-2.78 6.7-3.97 10.05h27.068c4.862-13.686 11.808-26.943 19.83-39.19h-27.068c-6.36 9.71-11.649 19.43-15.86 29.14z" fill="#d8e2f1"/><g><path d="m105.527 84.554c-4.143 0-7.5 3.358-7.5 7.5v6.421c0 4.142 3.357 7.5 7.5 7.5s7.5-3.358 7.5-7.5v-6.421c0-4.142-3.358-7.5-7.5-7.5z"/><path d="m105.527 114.317c-4.143 0-7.5 3.358-7.5 7.5v6.422c0 4.142 3.357 7.5 7.5 7.5s7.5-3.358 7.5-7.5v-6.422c0-4.142-3.358-7.5-7.5-7.5z"/><path d="m74.497 195.771v-6.422c0-4.142-3.357-7.5-7.5-7.5s-7.5 3.358-7.5 7.5v6.422c0 4.142 3.357 7.5 7.5 7.5s7.5-3.358 7.5-7.5z"/><path d="m113.027 195.771v-6.422c0-4.142-3.357-7.5-7.5-7.5s-7.5 3.358-7.5 7.5v6.422c0 4.142 3.357 7.5 7.5 7.5s7.5-3.358 7.5-7.5z"/><path d="m144.057 203.271c4.143 0 7.5-3.358 7.5-7.5v-6.422c0-4.142-3.357-7.5-7.5-7.5s-7.5 3.358-7.5 7.5v6.422c0 4.142 3.357 7.5 7.5 7.5z"/><path d="m504.5 442.512c-33.98 0-36.59-22.689-68.474-28.722 8.507-44.711 39.909-83.63 73.549-114.554 2.276-2.092 3.035-5.365 1.913-8.245-1.123-2.88-3.897-4.776-6.988-4.776h-7.256c0-9.636 0-83.329 0-93.172 0-4.142-3.357-7.5-7.5-7.5-45.811 0-143.428 0-170.114 0-4.143 0-7.5 3.358-7.5 7.5v42.836h-56.078v-140.013l121.959-49.26v44.543h-35.028c-4.143 0-7.5 3.358-7.5 7.5v50.336c0 4.142 3.357 7.5 7.5 7.5h24.952c4.143 0 7.5-3.358 7.5-7.5s-3.357-7.5-7.5-7.5h-17.452v-35.336h70.058v35.336h-22.619c-4.143 0-7.5 3.358-7.5 7.5s3.357 7.5 7.5 7.5h30.119c4.143 0 7.5-3.358 7.5-7.5v-50.336c0-4.142-3.357-7.5-7.5-7.5h-35.029v-50.601l19.794-7.995c3.841-1.551 5.697-5.922 4.146-9.763-1.551-3.84-5.921-5.697-9.763-4.146-32.979 13.32-119.929 48.44-151.136 61.044v-7.742c0-6.157-2.375-11.969-6.688-16.364l-23.795-24.247c-3.964-4.039-9.911-5.264-15.147-3.125-5.238 2.141-8.623 7.181-8.623 12.84v60.552l-22.451 9.068c-3.841 1.551-5.697 5.922-4.146 9.763 1.18 2.92 3.989 4.693 6.957 4.693.935 0 1.886-.176 2.806-.548l16.834-6.799v165.555l-21.674-8.912v-106.31c0-8.778-7.142-15.92-15.92-15.92h-13.891v-78.461c0-8.694-7.073-15.767-15.768-15.767h-21.52v-20.582h7.158c4.143 0 7.5-3.358 7.5-7.5s-3.357-7.5-7.5-7.5h-7.158v-11.132c0-4.142-3.357-7.5-7.5-7.5s-7.5 3.358-7.5 7.5v11.131h-7.157c-4.143 0-7.5 3.358-7.5 7.5s3.357 7.5 7.5 7.5h7.157v20.582h-21.52c-8.693 0-15.767 7.073-15.767 15.767v78.462h-13.89c-8.778 0-15.92 7.142-15.92 15.92v36.467c0 4.142 3.357 7.5 7.5 7.5s7.5-3.358 7.5-7.5v-36.467c0-.507.413-.92.92-.92h117.354c.507 0 .92.413.92.92v100.143l-26.682-10.971c-1.732-.709-3.563-1.069-5.442-1.069h-.001-1.532v-26.802c0-6.761-5.5-12.261-12.261-12.261h-27.357c-6.761 0-12.262 5.5-12.262 12.261v26.802h-33.657v-21.649c0-4.142-3.357-7.5-7.5-7.5s-7.5 3.358-7.5 7.5v21.649h-23.43c-2.477 0-4.793 1.223-6.191 3.267-1.397 2.044-1.696 4.646-.798 6.955l34.009 87.345 2.405 6.188c.713 1.847 1.075 3.772 1.075 5.726v46.83c0 6.359 1.231 12.656 3.575 18.529-8.917 6.343-17.599 11.458-34.075 11.458-4.143 0-7.5 3.357-7.5 7.5s3.357 7.5 7.5 7.5c42.93 0 45.999-30 82.837-30 37.792 0 38.771 30 82.837 30 44.11 0 44.995-30 82.833-30 37.791 0 38.767 30 82.831 30 44.109 0 44.996-30 82.832-30 37.799 0 38.753 30 82.83 30 4.143 0 7.5-3.357 7.5-7.5s-3.357-7.501-7.5-7.501zm-428.76-290.319v-78.462c0-.423.344-.767.767-.767h58.039c.423 0 .768.344.768.767v78.462zm251.39 134.023v-35.336h70.058v35.336zm85.058-35.337h70.057v35.336h-70.057zm70.056-15h-70.057v-35.336h70.057zm-155.114-35.336h70.058v35.336h-70.058zm-15 50.336v35.336h-56.078v-35.336zm-95.332-207.064 21.859 22.274c1.544 1.573 2.395 3.654 2.395 5.858v214.269h-24.254zm-122.211 188.337h21.88v24.063h-21.88zm38.282 39.064c11.404 4.688 51.011 20.972 67.874 27.904 3.375 1.391 6.934 2.096 10.577 2.096h274.573c-13.964 14.096-25.81 28.283-35.364 42.35h-403.894l-28.166-72.35zm205.969 171.296c-37.799 0-38.754-30-82.831-30-44.153 0-44.942 30-82.833 30-37.803 0-38.756-30-82.837-30-16.416 0-27.246 4.393-35.951 9.694-.904-3.136-1.386-6.395-1.386-9.681v-14.77h251.636c4.143 0 7.5-3.357 7.5-7.5s-3.357-7.5-7.5-7.5h-251.636v-17.061c0-2.41-.282-4.794-.84-7.13h389.004c-4.821 8.466-8.597 16.432-11.65 24.19h-94.891c-4.143 0-7.5 3.357-7.5 7.5s3.357 7.5 7.5 7.5h89.819c-1.398 4.91-2.544 9.841-3.427 14.765-43.456.316-44.555 29.993-82.177 29.993z"/><path d="m122.376 477.65c-9.554 0-11.31-9.803-27.067-9.803-15.768 0-17.487 9.803-27.068 9.803-4.143 0-7.5 3.357-7.5 7.5s3.357 7.5 7.5 7.5c15.768 0 17.487-9.803 27.068-9.803 9.425 0 11.439 9.803 27.067 9.803 4.143 0 7.5-3.357 7.5-7.5s-3.357-7.5-7.5-7.5z"/><path d="m283.069 477.65c-9.555 0-11.31-9.803-27.068-9.803-15.806 0-17.449 9.803-27.067 9.803-4.143 0-7.5 3.357-7.5 7.5s3.357 7.5 7.5 7.5c15.766 0 17.487-9.803 27.067-9.803 9.555 0 11.31 9.803 27.068 9.803 4.143 0 7.5-3.357 7.5-7.5s-3.358-7.5-7.5-7.5z"/><path d="m437.064 477.65c-9.425 0-11.439-9.803-27.067-9.803-15.768 0-17.487 9.803-27.068 9.803-4.143 0-7.5 3.357-7.5 7.5s3.357 7.5 7.5 7.5c15.768 0 17.487-9.803 27.068-9.803 9.554 0 11.31 9.803 27.067 9.803 4.143 0 7.5-3.357 7.5-7.5s-3.358-7.5-7.5-7.5z"/><path d="m396.253 330.953h13.743c4.143 0 7.5-3.357 7.5-7.5s-3.357-7.5-7.5-7.5h-13.743c-4.143 0-7.5 3.357-7.5 7.5s3.358 7.5 7.5 7.5z"/></g></g></svg>
                              </span>
                              <div class="text-xs text-center md:text-base"  style="color: #71717a;width: 75px;margin-top: 1rem;">{{\Carbon\Carbon::createFromDate(now())->isoFormat('ll')}}</div>
                            </div>
                            <div class="flex align-center items-center align-middle content-center" style="width:{{$rest_duration_width}}%">
                              <div class="w-full bg-gray-200 rounded items-center align-middle align-center flex-1">
                                <div class="w-0 bg-green-300 py-1 rounded" style="width: 0%;"></div>
                              </div>
                            </div>
                          </div>
                    
                          
                        </div>
                    
                        <div class="w-1/5">
                          <div class="relative mb-2">
                            {{-- <div class="absolute flex align-center items-center align-middle content-center" style="width: calc(100% - 2.5rem - 1rem); top: 50%; transform: translate(-50%, -50%)">
                              <div class="w-full bg-gray-200 rounded items-center align-middle align-center flex-1">
                                <div class="w-0 bg-green-300 py-1 rounded" style="width: 0%;"></div>
                              </div>
                            </div> --}}
                    
                            <div class="w-10 h-10 mx-auto bg-white border-2 border-gray-200 rounded-full text-lg text-white flex items-center">
                              <span class="text-center text-gray-600 w-full flex justify-center items-center">
                                <svg fill="white" height="22" viewBox="0 0 16 22" width="16" xmlns="http://www.w3.org/2000/svg"><path clip-rule="evenodd" d="m14 7.33333c0 1.66881-.8462 3.84837-2.1691 6.13747-1.2322 2.1321-2.72923 4.1099-3.8309 5.4601-1.10167-1.3502-2.59867-3.328-3.83088-5.4601-1.32295-2.2891-2.16912-4.46866-2.16912-6.13747 0-2.78526 2.51892-5.33333 6-5.33333 3.4811 0 6 2.54807 6 5.33333zm2 0c0 4.43627-4.3013 10.25247-6.59604 13.03967-.73918.8978-2.06874.8978-2.80792 0-2.2947-2.7872-6.59604-8.6034-6.59604-13.03967 0-4.05008 3.58172-7.33333 8-7.33333 4.4183 0 8 3.28325 8 7.33333zm-6 .66667c0 1.10457-.89543 2-2 2s-2-.89543-2-2 .89543-2 2-2 2 .89543 2 2zm2 0c0 2.2091-1.7909 4-4 4-2.20914 0-4-1.7909-4-4 0-2.20914 1.79086-4 4-4 2.2091 0 4 1.79086 4 4z" fill="#000" fill-rule="evenodd"/></svg>
                              </span>
                            </div>
                          </div>
                    
                          <div class="text-xs md:text-base text-center">
                            <span class="font-semibold text-sm">{{$this->record->arrival_port}}</span> <br>
                            <span class="text-gray-500 font-semibold mt-1 block">{{\Carbon\Carbon::createFromDate($this->record->arrival_date)->isoFormat('ll')}}</span>
                          </div>
                        </div>
                      </div>
                    </div>
                    <!-- component -->

                      
                </div>
            </div>

            <div class=" border  rounded p-6 py-6 bg-white dark:bg-gray-800 mt-4 2xl:mt-0 w-full 2xl:flex-1">
               <div class="md:grid grid-cols-3 gap-4 items-center justify-between gap-3">
                <div class=" dark:text-white w-full py-5 px-6">
                  <span class="text-gray-600 dark:text-gray-400 text-sm">{{trans('dash.start_date')}}  </span>
                  <p class="font-semibold mt-2 uppercase text-base lg:text-lg text-gray-900 dark:text-gray-200 ">{{\Carbon\Carbon::createFromDate($this->record->start_date)->isoFormat('ll')}}</p>
                </div>
                <div class="border-t md:!border-t-0 ltr:md:border-l rtl:md:border-r dark:text-white w-full py-5 px-6">
                    <span class="text-gray-600 dark:text-gray-400  text-sm">{{trans('dash.arrival_date')}}  </span>
                    <p class="font-semibold mt-2 uppercase text-base lg:text-lg text-gray-900 dark:text-gray-200 ">{{\Carbon\Carbon::createFromDate($this->record->arrival_date)->isoFormat('ll')}}</p>
                </div>
                <div class="border-t md:!border-t-0 ltr:md:border-l rtl:md:border-r dark:text-white w-full py-5 px-6">
                    <span class="text-gray-600 dark:text-gray-400  text-sm">{{trans('dash.order_number')}}  </span>
                    <p class="font-semibold mt-2 uppercase text-base lg:text-lg text-gray-900 dark:text-gray-200 ">#{{$this->record?->order?->id}}</p>
                </div>
               </div>
               <hr class="my-3">
               <div class="md:grid grid-cols-3 gap-4 items-center justify-between gap-3">
                <div class=" dark:text-white w-full py-5 px-6">
                  <span class="text-gray-600 dark:text-gray-400  text-sm">{{trans('dash.total_containers')}}  </span>
                  <p class="font-semibold mt-2 uppercase text-base lg:text-lg text-gray-900 dark:text-gray-200 ">{{count($this->record->containers)}} </p>
                </div>

                <div class="border-t md:!border-t-0 ltr:md:border-l rtl:md:border-r  dark:text-white w-full py-5 px-6">
                    <span class="text-gray-600 dark:text-gray-400  text-sm">{{trans('dash.total_loading_weight')}}  </span>
                    <p class="font-semibold mt-2 uppercase text-base lg:text-lg text-gray-900 dark:text-gray-200 ">{{$this->record->containers?->sum('load_weight')}} kg</p>
                </div>
                <div class="border-t md:!border-t-0 ltr:md:border-l rtl:md:border-r  dark:text-white w-full py-5 px-6">
                    <span class="text-gray-600 dark:text-gray-400  text-sm">{{trans('dash.last_update')}}  </span>
                    <p class="font-semibold mt-2 uppercase text-base lg:text-lg text-gray-900 dark:text-gray-200 ">{{\Carbon\Carbon::createFromDate($this->record->updated_at)->isoFormat('ll')}} </p>
                </div>
               </div>
               
            </div>
        </div>
        {{-- ----------------------------------------------------------------------------------------------------- --}}
        <h1 class="text-lg md:text-2xl text-gray-900 dark:text-gray-200 font-bold my-4">{{trans('dash.containers_details')}}</h1>
        <div class="2xl:flex gap-3">
          <div class=" my-3 border  rounded p-8 py-6 bg-white dark:bg-gray-800 w-full 2xl:w-70">
            {{-- start of container --}}
            @foreach ($this->record->containers as $container)
                
            <div class="border rounded-lg shadow-md p-3 ">
              <div class="grid grid-cols-2 lg:grid-cols-3">
                <div class=" p-3">
                    <h3 class="text-gray-800 dark:text-gray-400">{{trans('dash.container_number')}} </h3>
                    <h1 class="text-lg md:text-2xl font-bold my-2">{{ $container->number}}</h1>
                </div>
                <div class="ltr:border-l rtl:border-r p-3">
                    <h3 class="text-gray-800 dark:text-gray-400">{{trans('dash.load_weight')}} </h3>
                    <h1 class="text-lg md:text-2xl font-bold my-2">{{ $container->load_weight}} kg</h1>
                </div>
                <div class="ltr:border-l rtl:border-r p-3">
                    <h3 class="text-gray-800 dark:text-gray-400">{{trans('dash.box_count')}} </h3>
                    <h1 class="text-lg md:text-2xl font-bold my-2">{{ $container->box_count}}</h1>
                </div>
              </div>
  
            </div>
            <h1 class="text-lg text-gray-900 dark:text-gray-200 font-bold my-4 underline">{{trans('dash.holded_products')}}</h1>
            <div class="mt-6 sm:mt-8 w-full lg:w-2/3 border rounded-lg">
              <div class="relative overflow-x-auto border-b border-gray-200 dark:border-gray-800">
                <table class="w-full text-left font-medium text-gray-900 dark:text-white md:table-fixed">
                  <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                    @php
                        $total = 0;
                    @endphp
                  @if($container->products()->get())
                    @foreach ($container->products()->get() as $i=>$product)
                        @php
                            $total+=$product->price * $product->quantity;
                        @endphp
         
                    <tr>
                      <td class="whitespace-nowrap p-6 md:w-[384px]">
                        <div class="flex items-center gap-4">
                          <a  @if($product->thumbnail  && $product->thumbnail!='') href="{{asset("storage/$product->thumbnail")}}" @else href="https://flowbite.s3.amazonaws.com/blocks/e-commerce/imac-front-dark.svg" @endif
                          target="_blank" class="flex items-center aspect-square w-8 h-8 shrink-0 drop-shadow-lg  shadow-lg">
                            <img class="h-auto w-full max-h-full" 
                            @if($product->thumbnail  && $product->thumbnail!='') src="{{asset("storage/$product->thumbnail")}}" @else src="https://flowbite.s3.amazonaws.com/blocks/e-commerce/imac-front-dark.svg" @endif
                            alt="{{$product->name}}" />
                          </a>
                          <a href="#" class="hover:underline text-sm">{{$product->name}}</a>
                        </div>
                      </td>
      
                      <td class="p-4 text-sm font-normal text-gray-900 dark:text-white">{{ $this->record->order?->currency?->symbol}} {{number_format($product->price, 2, '.', ',')}}</td>
                      <td class="p-4 text-sm font-normal text-gray-900 dark:text-white">x{{$product->quantity}}</td>
      
                      <td class="p-4 text-right text-base text-gray-900 dark:text-white">{{ $this->record->order?->currency?->symbol}} {{number_format($product->price * $product->quantity, 2, '.', ',')}}</td>
                    </tr>
                    @endforeach
                    @endif
      
                  </tbody>
                </table>
              </div>

              <div class="mt-4 space-y-6 p-6 ">
                
  
                <div class="space-y-4">
                  <div class="space-y-2">
                    <dl class="flex items-center justify-between gap-4">
                      <dt class="text-gray-500 dark:text-gray-400">{{trans('dash.total')}}</dt>
                      <dd class="text-base  text-gray-900 dark:text-white font-bold ">{{ $this->record->order?->currency?->symbol}} {{number_format($total, 2, '.', ',')}}</dd>
                    </dl>
      
                  </div>
      
                  
                </div>
      
          
      
              </div>
              
            </div>
            @if(auth()->user()->is_admin )
            <x-filament::button size="lg" class="mt-6"
                :href="\App\Filament\Admin\Resources\ContainerResource::getUrl('edit',['record'=>$container->id])"
                tag="a"
            >
                {{trans('dash.edit_container')}}
            </x-filament::button>
            @endif
            @endforeach
            {{-- end of container --}}
            
          </div>
          <div class=" my-3 border  rounded p-8 py-6 bg-white  dark:bg-gray-800 w-full 2xl:w-30">
            <h1 class="text-lg text-gray-900 dark:text-gray-200 font-bold my-4 underline">{{trans('dash.attached_files')}}</h1>
            @if($this->record->attachments)
            @foreach ($this->record->attachments as $attachment)
            <div class="max-w-7xl mx-auto">
              <div class="relative group">
                <div class="absolute -inset-1 bg-gradient-to-r from-indigo-300 to-indigo-600 rounded-lg blur opacity-25 group-hover:opacity-100 transition duration-1000 group-hover:duration-200"></div>
                <div class="relative px-7 py-6 bg-white ring-1 ring-gray-900/5 rounded-lg leading-none flex items-top justify-start space-x-6">
                  <svg class="h-8 w-8" id="Layer_1" viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg" data-name="Layer 1"><g fill-rule="evenodd"><path d="m415.582 510a35.052 35.052 0 0 0 35.03-35v-342.34a34.258 34.258 0 0 0 -10.755-25.221l-99.39-95.653a34.338 34.338 0 0 0 -24.274-9.786h-219.77a35.053 35.053 0 0 0 -35.03 35v438a35.052 35.052 0 0 0 35.03 35z" fill="#d6edff"/><path d="m117.933 159.113a12.009 12.009 0 0 1 12.028-12h252.083a12 12 0 1 1 0 24h-252.083a12.009 12.009 0 0 1 -12.028-12zm0 64.592a12.008 12.008 0 0 1 12.028-12h252.083a12 12 0 1 1 0 24h-252.083a12.009 12.009 0 0 1 -12.028-12zm0 64.6a12.013 12.013 0 0 1 12.028-12h252.083a12 12 0 1 1 0 24h-252.083a12.012 12.012 0 0 1 -12.028-12zm0 64.591a12.009 12.009 0 0 1 12.028-12h252.083a12 12 0 1 1 0 24h-252.083a12.008 12.008 0 0 1 -12.028-12zm276.139 64.592a12.009 12.009 0 0 1 -12.028 12h-84.531a12 12 0 0 1 0-24h84.531a12.006 12.006 0 0 1 12.028 12zm-310.672 57.512a13.029 13.029 0 0 0 13.019 13h319.163a13.03 13.03 0 0 0 13.02-13v-337.647h-101.371a12 12 0 0 1 -11.982-12v-18.835h-185.288a12 12 0 1 1 0-24h185.288v-58.518h-218.826a13.032 13.032 0 0 0 -13.023 13zm330.862-361.647h-75v-72.219zm1.32 398.647a37.052 37.052 0 0 0 37.03-37v-342.34a36.3 36.3 0 0 0 -11.368-26.66l-99.39-95.654a36.319 36.319 0 0 0 -25.661-10.346h-219.77a37.053 37.053 0 0 0 -37.029 37v438a37.052 37.052 0 0 0 37.029 37z" fill="#515dff"/></g></svg>
                  <div class="space-y-2">
                    <p class="text-slate-800">{{\Illuminate\Support\Str::replace('shipping/','',$attachment)}}</p>
                    <div class="flex items-center gap-3">
                      <a href="{{\Storage::url($attachment)}}"   class="block text-indigo-400 group-hover:text-indigo-500 transition duration-200" target="_blank">{{trans('dash.view')}} <span class="rtl:hidden">→</span> <span class="ltr:hidden">←</span></a>
                      <a href="{{\Storage::url($attachment)}}"  download  class="block text-blue-400 group-hover:text-blue-500 transition duration-200" target="_blank">{{trans('dash.download')}} <span class="rtl:hidden">→</span> <span class="ltr:hidden">←</span></a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            @endforeach
            @else
              <div class="bg-blue-300 text-white text-sm p-2 rounded">
                {{trans('dash.no_file_added_yet')}}
              </div>
            @endif
          </div>
        </div>
        <div class=" my-3 border  rounded p-8 py-6 bg-white dark:bg-gray-800">
          <h1 class="text-lg text-gray-900 dark:text-gray-200 font-bold my-4 underline">{{trans('dash.note')}}</h1>
          <p class="text-gray-800">
            @if(isset($this->record->note))
            {!! $this->record->note !!}
            @else
              <div class="bg-blue-300 text-white text-sm p-2 rounded">
                {{trans('dash.no_note_added_yet')}}
              </div>
            @endif
          </p>
        </div>
    </div>

</x-filament-panels::page>
