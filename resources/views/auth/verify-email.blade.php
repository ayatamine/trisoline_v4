@extends('components.layouts.client')
@section('content')
<div  class="container px-0 py-36 md:h-screen h-auto items-center flex  bg-center bg-cover active">
  <div class="m-3 p-6 bg-gray-200 rounded">
    <div class="mb-4 text-lg text-gray-800 dark:text-gray-400">
        {{ __('landing.verify_email.description') }}
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 font-medium text-sm text-green-600 dark:text-green-400">
            {{ __('landing.verify_email.resend_success') }}
        </div>
    @endif

    <div class="mt-4 flex items-center justify-between">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf

            <div>
                <x-primary-button>
                    {{ __('landing.verify_email.resend') }}
                </x-primary-button>
            </div>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit" class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800">
                {{ __('landing.verify_email.logout') }}
            </button>
        </form>
    </div>
  </div>
</div>
@endsection
