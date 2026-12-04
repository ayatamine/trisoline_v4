@extends('components.layouts.client')
@section('content')
    <style>
        p{
            line-height: 2.2;
            font-size: 1.2rem;
            margin: 1rem 0;
        }
        h2{
            text-align: center;
            font-size: 1.8rem;
            font-weight: bold;
            margin-bottom: 4rem;
        }
    </style>
    <div  class="container px-0 py-36 md:h-screen h-auto items-center block bg-gray-900 bg-center bg-cover active" >
        @if(app()->getLocale() == "en")
        <div class="bg-white shadow-md p-10 rounded" style="padding:5rem" >
            <h2>{{$page->title}}</h2>
            <h6>Last updated: {{date('d M Y', strtotime($page->updated_at))}}</h6>
            <div>
                {!! $page->content !!}
            </div>
        </div>
        @else 
        <div class="bg-white shadow-md p-10 rounded" style="padding:5rem" dir="rtl">
            <h2>{{$page->title_ar}}</h2>
            <h6>اخر تحديث في: {{date('d M Y', strtotime($page->updated_at))}}</h6>
            <div>
                {!! $page->content_ar !!}
            </div>
        </div>
        @endif
    </div>
@endsection