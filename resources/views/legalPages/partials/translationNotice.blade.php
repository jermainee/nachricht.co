@if (app()->getLocale() !== \App\Support\Locales::DEFAULT)
    @php $original = \App\Support\Locales::path($page, \App\Support\Locales::DEFAULT); @endphp
    <p class="legalPage__translationNotice">
        {!! __('legal.translationNotice', ['link' => '<a href="' . $original . '" hreflang="de" lang="de">' . e(__('legal.germanVersion')) . '</a>']) !!}
    </p>
@endif
