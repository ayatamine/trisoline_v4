<div>
    @if($getRecord()?->files && count($getRecord()->files))
    
        <div class="flex flex-wrap gap-3">
            @php
                function isImage($filePath) {
                    $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp'];
                    $extension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
                    return in_array($extension, $allowedExtensions);
                }
            @endphp
            @foreach ($getRecord()->files as $file)
               
                @if(isImage($file->file))
                    <div style="height: 80px;width:80px" class="shadow-lg border flex justify-center items-center">
                        <a href="{{\Storage::url($file->file)}}" target="_blink" style="color:blue;" class="text-sm underline">
                            <img src="{{\Storage::url($file->file)}}" alt="{{$file->file}}"  style="height:68px;width:68px">
                        </a>
                    </div>
                @else
                    <div style="height: 80px;width:80px;" class="shadow-lg border flex       justify-center items-center">
                        <a href="{{\Storage::url($file->file)}}" target="_blink" style="color:blue;" class="text-sm underline">
                            <img src="{{asset('storage/file.svg')}}" alt="{{$file->file}}" style="height: 50px">
                        </a>
                        
                    </div>
               
                @endif
            @endforeach
        </div>
    @endif
</div>
