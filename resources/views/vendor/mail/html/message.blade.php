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

{{-- Footer: meetup, contact and socials from the CMS `site` global --}}
<x-slot:footer>
<x-mail::footer>
@if ($site['meetup']['day'])
{{ __('mail.footer.meetup', ['day' => __('mail.footer.days.'.$site['meetup']['day']), 'time' => $site['meetup']['startTime'], 'location' => $site['meetup']['location']]) }}
@endif
@if ($site['contactEmail'])
<br>{{ __('mail.footer.contact') }} <a href="mailto:{{ $site['contactEmail'] }}">{{ $site['contactEmail'] }}</a>
@endif
@if ($site['socials'] !== [])
<br><span class="footer-links">@foreach ($site['socials'] as $social)<a href="{{ $social['url'] }}">{{ __('cms.options.'.$social['platform']) }}</a>@if (! $loop->last) · @endif @endforeach</span>
@endif
<br>© {{ date('Y') }} {{ config('app.name') }}. {{ __('mail.footer.rights') }}
</x-mail::footer>
</x-slot:footer>
</x-mail::layout>
