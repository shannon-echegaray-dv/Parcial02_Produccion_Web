@props(['name'])

@php
    $paths = [
        'home' => 'M3 10.5 12 3l9 7.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1v-9.5Z',
        'products' => 'M21 8 12 3 3 8m18 0-9 5m9-5v8l-9 5m0-8L3 8m9 5v8M3 8v8l9 5',
        'categories' => 'M3 7a2 2 0 0 1 2-2h4l2 2h8a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7Z',
        'brands' => 'M3 12V4h8l10 10-8 8L3 12Zm5-5h.01',
        'comments' => 'M7.5 8.25h9m-9 3.75h6m-9.75 8.25 3.75-3h9a3 3 0 0 0 3-3v-7.5a3 3 0 0 0-3-3h-9a3 3 0 0 0-3 3v7.5c0 1.1.6 2.1 1.5 2.7l-1.25 3.3Z',
        'users' => 'M16 19v-1a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v1m12-9a3 3 0 1 0-6 0 3 3 0 0 0 6 0Zm6 9v-1a4 4 0 0 0-3-3.9M16 4.1a3 3 0 0 1 0 5.8',
        'profiles' => 'M12 3 4 6v6c0 4.5 3.2 8 8 9 4.8-1 8-4.5 8-9V6l-8-3Z',
        'edit' => 'M16.862 4.487a2.1 2.1 0 0 1 2.97 2.97L8.25 19.036 4.5 19.5l.464-3.75L16.862 4.487Z',
        'on' => 'm9 12 2 2 4-4m6 2a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z',
        'off' => 'M18.4 5.6 5.6 18.4M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z',
        'approve' => 'm5 13 4 4L19 7',
        'pending' => 'M12 7v5l3 2m6-2a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z',
    ];
@endphp
<svg {{ $attributes->merge(['class' => 'h-4 w-4 shrink-0']) }} xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $paths[$name] ?? '' }}" />
</svg>
