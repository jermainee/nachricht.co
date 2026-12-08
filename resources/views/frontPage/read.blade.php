@extends('layouts.wireframe')

@section('title', __('meta.readTitle'))
@section('description', __('meta.messageDescription'))
@section('robots', 'noindex, nofollow')

@section('content')
    <div class="frontPage">
        <section class="hero is-primary has-text-centered is-small">
            <div class="hero-body">
                <div class="container">
                    <div class="has-padding-bottom">
                        @include('components.ads')
                    </div>

                    <div class="box">
                        <form id="messageForm" enctype="multipart/form-data" method="post" action="/" name="messageForm">
                            <div class="frontPage__messageField frontPage__messageField--readonly has-text-left">{!! $message !!}</div>
                            <a href="/" class="button is-primary is-fullwidth has-text-weight-bold">{{ trans('frontpage.createNew') }}</a>
                        </form>
                    </div>
                </div>
            </div>
        </section>

        @include('frontPage.components.content')
    </div>
@endsection