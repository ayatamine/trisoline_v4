@extends('components.layouts.client')
@section('content')
<div  class="container px-0 py-36 md:h-screen h-auto items-center flex  bg-center bg-cover active">
  <div class="m-auto p-6 bg-gray-200 rounded max-w-4xl ">
    <div class="mb-4 text-lg text-gray-800 dark:text-gray-400">
        {{ __('landing.password_reset_link_desc') }}
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <x-primary-button>
                {{ __('landing.password_reset_link') }}
            </x-primary-button>
        </div>
    </form>

  </div>
</div>

@endsection
