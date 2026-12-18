@extends('frondend.app')
@section('content')
    @include('frondend.leadership.styles')
    @if ($banner)
        <section class="tj-page-header section-gap-x leadership-banner" data-bg-image="{{ asset($banner->image) }}">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="h5-banner-content">
                            <div class="btn-area wow fadeInUp" data-wow-delay=".8s">
                                <a class="tj-primary-btn tag-port">
                                    <span class="btn-text">{{ $banner->button_text }}</span>
                                </a>
                            </div>
                            <h1 class="banner-title">{{ $banner->title }}</h1>
                            @if ($banner->description)
                                <p class="leadership-banner-description">{{ $banner->description }}</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    @if ($section)
        <section class="tj-blog-section h7-blog section-gap leadership-section">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="sec-heading style-2 style-7 ">
                            @if ($section->subtitle)
                                <span class="sub-title leadership-subtitle">{{ $section->subtitle }}</span>
                            @endif
                            <h2 class="sec-title text-anim">{{ $section->title }}</h2>
                            <p class="desc">{{ $section->description }}</p>
                        </div>
                    </div>
                </div>
                <div class="row row-gap-4 h7-blog-wrapper">
                    @foreach ($section->leaders as $leader)
                        <div class="col-lg-4 col-md-6">
                            <article class="leadership-card wow fadeInUp" data-wow-delay=".4s">
                                <div class="leadership-photo">
                                    @if (!empty($leader->image))<img src="{{ asset($leader->image) }}" alt="{{ $leader->name }}" loading="lazy">@endif
                                </div>
                                <div class="leadership-card-content">
                                    <h3 class="leadership-name">{{ $leader->name }}</h3>
                                    <p class="leadership-designation">{{ $leader->designation }}</p>
                                    <p class="leadership-description">{{ $leader->description }}</p>
                                    <div class="leadership-socials">
                                        @if ($leader->email_url)
                                            <a href="{{ $leader->email_url }}" aria-label="Email {{ $leader->name }}">
                                                <i class="fa-solid fa-envelope" aria-hidden="true"></i>
                                            </a>
                                        @endif
                                        @if ($leader->linkedin_url)
                                            <a href="{{ $leader->linkedin_url }}" aria-label="LinkedIn profile of {{ $leader->name }}" target="_blank" rel="noopener noreferrer">
                                                <i class="fa-brands fa-linkedin-in" aria-hidden="true"></i>
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
