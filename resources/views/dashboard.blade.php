<x-app-layout>
    <link rel="stylesheet" href="{{ asset('app/css/dashboard.css') }}?v={{ filemtime(public_path('app/css/dashboard.css')) }}">
    @livewire('commercial-dashboard')
</x-app-layout>
