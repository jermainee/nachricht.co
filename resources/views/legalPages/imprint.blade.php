@extends('layouts.wireframe')

@section('title', __('meta.imprintTitle'))
@section('description', __('meta.imprintDescription'))
@section('robots', 'noindex, follow')

@section('content')
    <section class="hero is-primary has-text-centered">
        <div class="hero-body">
            <div class="container">
                <h1 class="title">{{ __('meta.imprintTitle') }}</h1>
            </div>
        </div>
    </section>

    <div class="smallContainer legalPage has-margin-top-double has-margin-bottom-double">
        @include('legalPages.partials.translationNotice', ['page' => 'imprint'])
        @include('legalPages.' . app()->getLocale() . '.imprint')
    </div>
@endsection
