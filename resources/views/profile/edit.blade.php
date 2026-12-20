<x-app-layout>
    <x-slot name="header"><span class="ss-eyebrow">{{ __('YOUR SPACE, YOUR PACE') }}</span><h1>{{ __('Make yourself at home.') }}</h1><p>{{ __('Atur profil, kapasitas belajar, dan keamanan akunmu.') }}</p></x-slot>
    <div class="ss-profile-grid"><x-ui.card>@include('profile.partials.update-profile-information-form')</x-ui.card><x-ui.card tone="butter">@include('profile.partials.update-password-form')</x-ui.card><x-ui.card tone="blush">@include('profile.partials.delete-user-form')</x-ui.card></div>
</x-app-layout>
