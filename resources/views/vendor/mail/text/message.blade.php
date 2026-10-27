@php($site = app(\App\Cms\Cms::class)->global('site'))
<x-mail::layout>
{{-- Header --}}
<x-slot:header>
<x-mail::header :url="config('app.url')">
{{ config('app.name') }}
</x-mail::header>
</x-slot:header>

{{-- Body --}}
{!! $slot !!}

{{-- Subcopy --}}
@isset($subcopy)
<x-slot:subcopy>
<x-mail::subcopy>
{!! $subcopy !!}
</x-mail::subcopy>
</x-slot:subcopy>
@endisset

{{-- Footer --}}
<x-slot:footer>
<x-mail::footer>
@if ($site['meetup']['day'])
{{ __('mail.footer.meetup', ['day' => __('mail.footer.days.'.$site['meetup']['day']), 'time' => $site['meetup']['startTime'], 'location' => $site['meetup']['location']]) }}
@endif
@if ($site['contactEmail'])
{{ __('mail.footer.contact') }} {{ $site['contactEmail'] }}
@endif
© {{ date('Y') }} {{ config('app.name') }}. {{ __('mail.footer.rights') }}
</x-mail::footer>
</x-slot:footer>
</x-mail::layout>
