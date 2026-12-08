@extends('layouts.wireframe')

@section('title', __('meta.privacyTitle'))
@section('description', __('meta.privacyDescription'))
@section('robots', 'noindex, follow')

@section('content')
    <section class="hero is-primary has-text-centered">
        <div class="hero-body">
            <div class="container">
                <h1 class="title">{{ __('meta.privacyTitle') }}</h1>
            </div>
        </div>
    </section>

    <div class="smallContainer legalPage has-margin-top-double has-margin-bottom-double">
        @include('legalPages.partials.translationNotice', ['page' => 'privacy'])
        @include('legalPages.' . app()->getLocale() . '.privacy')
    </div>
@endsection
