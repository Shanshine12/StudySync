<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="theme-color" content="#FFF8E1">
<meta name="turbo-refresh-scroll" content="preserve">
<meta name="description" content="StudySync — ruang untuk fokus, merapikan tugas, dan tumbuh bareng kelompok belajarmu.">
<title>{{ $title ?? 'StudySync — Little steps, big progress' }}</title>
<link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
@vite(['resources/css/app.css', 'resources/js/app.js'])
@stack('styles')
