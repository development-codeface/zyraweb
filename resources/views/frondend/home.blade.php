@extends('frondend.app')
@section('content')
{{-- <div class="top-space-15"></div> --}}
<!-- start: Banner Section -->
<section class="h5-banner-section section-gap-x kpu-home-hero"
    data-bg-image="{{ asset($banner->image) }}">
    <div class="container">
        <div class="banner-bg">
        </div>
        <div class="h5-banner-area">
            <div class="h5-banner-content">
                <div class="btn-area wow fadeInUp" data-wow-delay=".8s">
                    <a class="tj-primary-btn tag-port" style=" border-radius: 100px;">
                        <span class="btn-text">{{ $banner->button_text }}</span>
                    </a>
                </div>
                @php
                $bannerTitle = e((string) ($banner->title ?? ''));
                $bannerTitle = preg_replace('/\s+(service\s+to\s+you)/i', '<br>$1', $bannerTitle);
                @endphp
                <h1 class="banner-title">
                    {!! $bannerTitle !!}
                </h1>
            </div>
        </div>
        <div class="booking-container">
            <div class="btn-area scroled-ab wow fadeInUp" data-wow-delay=".8s">
                <a class="tj-primary-btn" @if (filled($banner->appointment_button_url)) href="{{ $banner->appointment_button_url }}" @endif style=" border-radius: 100px;">
                    <svg class="kpu-booking-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.8" aria-hidden="true">
                        <rect x="3" y="5" width="18" height="16" rx="2" />
                        <path d="M7 2v6M17 2v6M3 11h18" />
                    </svg>
                    <span class="btn-text"><span>{{ $banner->appointment_button_text ?: 'Book an Appointment' }}</span></span>
                </a>
            </div>
            <div class="btn-area scroled-ab wow fadeInUp" data-wow-delay=".8s">
                <a class="tj-primary-btn" role="button" tabindex="0" id="home-speciality-toggle"
                    aria-expanded="false" aria-controls="home-speciality-search" style=" border-radius: 100px;">
                    <svg class="kpu-booking-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.8" aria-hidden="true">
                        <circle cx="10.5" cy="10.5" r="7.5" />
                        <path d="m16 16 5 5" />
                    </svg>
                    <span class="btn-text"><span>Find Speciality</span></span>
                </a>
            </div>
            <div class="btn-area scroled-ab wow fadeInUp" data-wow-delay=".8s">
                <a class="tj-primary-btn" @if (filled($banner->checkup_button_url)) href="{{ $banner->checkup_button_url }}" @endif style=" border-radius: 100px;">
                    <svg class="kpu-booking-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.8" aria-hidden="true">
                        <rect x="3" y="5" width="18" height="16" rx="2" />
                        <path d="M7 2v6M17 2v6M3 11h18" />
                    </svg>
                    <span class="btn-text"><span>{{ $banner->checkup_button_text ?: 'Book Health Checkup' }}</span></span>
                </a>
            </div>
        </div>
    </div>
</section>
<!-- end: Banner Section -->
@include('frondend.partials.home-speciality-search')
<!-- start: Choose Section -->
<section id="choose" class="tj-choose-section section-gap kpu-choose-section kpu-home-excellence">
    <div class="container">
        @foreach ($features as $feature)
        <div class="row">
            <div class="col-12">
                <div class="sec-heading style-3 text-left">
                    <h2 class="sec-title ">
                        {{ $feature->title }}
                    </h2>
                    <p class="desc">
                        {{ $feature->sub_title }}
                    </p>
                </div>
            </div>
        </div>
        <div class="row row-gap-4 rightSwipeWrap">
            @foreach ($feature->featureContents as $content)
            <div class="col-xl-3 col-md-6">
                <div class="choose-box style-2 right-swipe" style="border-radius: 10px;">
                    <div class="choose-content">
                        {{-- <div class="next-icon">
                                        <i class="tji-arrow-right-long"></i>
                                    </div> --}}
                        <div class="choose-icon index-page">
                            <img src="{{ !empty($content->icon) ? asset($content->icon) : asset('images/kidney-icon.png') }}"
                                alt="Feature icon">
                        </div>
                        <div class="description">
                            <h4 class="title">{{ $content->name }}</h4>
                            <p class="desc">
                                {{ $content->description }}
                            </p>
                        </div>

                        <a class="tj-primary-btn"
                            @if (filled($content->button_url)) href="{{ $content->button_url }}" @endif>
                            <span class="btn-text"><span>{{ $content->button_text }}</span></span>
                        </a>

                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @endforeach
    </div>
</section>
<!-- end: Choose Section -->

<!-- start: About Section -->
@php
$contentCards = $edit_content?->subContent ?? collect();
$contentCard = $contentCards->first();
$homeContentImage1 = $contentCard?->image ?? 'images/doctor.jpg';
$homeContentImage2 =
$contentCard?->image_2 ?? (optional($contentCards->get(1))->image ?? 'images/doctors/doctor.jpg');
$homeContentImage3 =
$contentCard?->image_3 ?? (optional($contentCards->get(2))->image ?? 'images/doctors/doctor-2.jpg');
$aboutTag = trim((string) ($edit_content->button_text ?? 'Healthy Families First'));
$aboutHeading = trim(
(string) ($edit_content->heading ?? 'Find quality care nearby and access it when you need it'),
);
$aboutHighlight = trim((string) ($edit_content->highlight_word ?? ''));
$aboutDescription = trim(
(string) ($edit_content->sub_heading ??
'We stay ahead of the leveraging cutting-edge technologies and strategies to keep.'),
);
$aboutActionButtonText = trim((string) ($edit_content->action_button_text ?? ''));
$aboutActionButtonUrl = trim((string) ($edit_content->action_button_url ?? ''));
$aboutHeadingHasHighlight =
$aboutHighlight !== '' && str_contains(strtolower($aboutHeading), strtolower($aboutHighlight));
$homeContentOverlay = trim(
(string) ($contentCard?->title ?? 'Find quality care nearby and access it when you need it'),
);
@endphp
<section class="tj-about-section h7-about section-gap section-gap-x mt-10 kpu-about-section">
    <div class="container">
        <div class="row">
            <div class="col-12 col-xl-6">
                <div class="h7-about-banner wow fadeInUp" data-wow-delay=".2s">
                    <div class="sec-heading style-3 text-left">
                        <div class="btn-area wow fadeInUp" data-wow-delay=".8s">
                            <span class="kpu-about-kicker">
                                {{ str_starts_with($aboutTag, '#') ? $aboutTag : '#' . $aboutTag }}
                            </span>
                        </div>
                        <h2 class="sec-title">
                            {{ $aboutHeading }}
                            @if ($aboutHighlight !== '' && !$aboutHeadingHasHighlight)
                            <span class="blue-clr">{{ $aboutHighlight }}</span>
                            @endif
                        </h2>
                        <div class="desc">
                            {!! $aboutDescription !!}
                        </div>
                        @if ($aboutActionButtonText !== '' && $aboutActionButtonUrl !== '')
                        <div class="btn-area wow fadeInUp" data-wow-delay=".8s">
                            <a class="tj-primary-btn kpu-about-action" href="{{ $aboutActionButtonUrl }}">
                                <span class="btn-text"><span>{{ $aboutActionButtonText }}</span></span>
                            </a>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-12 col-xl-6">
                <div class="row h7-about-counter-wrapper kpu-about-card-grid">
                    <div class="grid-div">
                        <div class="col-12 col-md-6">
                            <div class="countup-item img-sec style-2 wow fadeInUp" data-wow-delay=".3s">
                                <img src="{{ asset($homeContentImage1) }}" alt="">
                                <h4 class="count-text">{{ $homeContentOverlay }}</h4>
                            </div>
                        </div>

                        <div class="col-12 col-md-6 second-img">
                            <div class="countup-item style-2 wow fadeInUp" data-wow-delay=".6s">
                                <img src="{{ asset($homeContentImage2) }}" alt="">
                            </div>
                        </div>
                    </div>
                    <div class="grid-div two-sec">
                        <div class="col-12 col-md-6">
                            <div class="customers-box bg-img style-2 wow fadeInUp" data-wow-delay=".5s">
                                <img src="{{ asset($homeContentImage3) }}" alt="">
                            </div>
                        </div>
                        <div class="col-12 col-md-6 counter-div">

                            <div class="customers-box style-2 wow fadeInUp" data-wow-delay=".5s">
                                <div class="inline-content">
                                    <span class="odometer countup-number" data-count="{{ $display_count }}">
                                        {{ $display_count }}
                                    </span>
                                    <span class="count-plus">+</span>
                                </div>
                                <h6 class="customers-text wow fadeInLeft" data-wow-delay=".6s">
                                    <span>Doctors</span>

                                </h6>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- end: About Section -->

<!-- start: Team Section -->
@php
$teamDoctors = collect($teamSection?->items ?? [])
->map(fn ($item) => $item->doctor)
->filter()
->unique('id')
->values();
@endphp
@if ($teamSection && $teamDoctors->isNotEmpty())
<section class="tj-team-section section-separator kpu-doctors-section">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="sec-heading style-3 text-center team-section">
                    <h2 class="sec-title title-anim">
                        {{ $teamSection->title }}
                    </h2>
                    <p class="desc">
                        {{ $teamSection->sub_title }}
                    </p>
                </div>
            </div>
        </div>
        <div class="kpu-doctor-slider-wrap">
            <div class="swiper kpu-doctor-slider" data-filterable="true">
                <div class="swiper-wrapper">
                    @foreach ($teamDoctors as $data)
                    <div class="swiper-slide">
                        <div class="service-item style-6 kpu-doctor-card">
                            <div class="service-image">
                                @if (!empty($data->image))<img src="{{ $data->image }}" alt="{{ $data->name }}" />@endif
                            </div>
                            <div class="service-content">

                                <div class="team-content desc">
                                    <div class="doctor-info">
                                        <h4 class="title">
                                            <a href="{{ route('doctors.profile', $data) }}">{{ $data->name }}</a>
                                        </h4>
                                        <div class="professional-details">
                                            <span class="designation">{{ $data->designation }},</span>
                                            <span>&nbsp;</span>
                                            @foreach ($data->doctorDepartments as $item)
                                            <span class="degree">{{ $item->department->name }}</span>
                                            @endforeach
                                        </div>
                                    </div>
                                    <div class="btn-group">
                                        @if (filled($teamSection->button_text) && filled($teamSection->button_url))
                                        <a class="tj-primary-btn btn-book wow fadeInUp"
                                            href="{{ $teamSection->button_url }}" data-wow-delay=".8s">
                                            <span class="btn-text"><span>{{ $teamSection->button_text }}</span></span>
                                        </a>
                                        @endif
                                        <a class="tj-primary-btn btn-book white-bg wow fadeInUp"
                                            href="{{ route('doctors.profile', $data) }}" data-wow-delay=".8s">
                                            <span class="btn-text"><span>View Profile</span></span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <div class="kpu-doctor-slider__controls">
                    <button class="kpu-doctor-slider__nav kpu-doctor-slider__prev" type="button"
                        aria-label="Previous doctors">
                        <i class="tji-arrow-left"></i>
                    </button>
                    <div class="swiper-pagination-area kpu-doctor-slider__pagination"></div>
                    <button class="kpu-doctor-slider__nav kpu-doctor-slider__next" type="button"
                        aria-label="Next doctors">
                        <i class="tji-arrow-right"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>
@endif
<!-- end: Team Section -->

<!-- start: Testimonial Section -->
<section class="h5-testimonial section-gap section-gap-x">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="testimonial-wrapper h5-testimonial-wrapper wow fadeInUp" data-wow-delay=".5s">
                    <div class="swiper swiper-container h5-testimonial-slider">

                        <div class="swiper-wrapper">

                            @foreach ($slider as $item)
                            <div class="swiper-slide">
                                <div class="testimonial-item">
                                    @if (!empty($item->image))<img src="{{ asset($item->image) }}" alt="slider-image" />@endif
                                </div>
                            </div>
                            @endforeach

                        </div>

                        <div class="swiper-pagination-area"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- end: Testimonial Section -->

<!-- start: Testimonial Section -->
<section class="tj-testimonial-section-2 section-gap kpu-care-section">
    <div class="container">
        @php
        $careTitle = trim((string) ($edit_section?->heading ?? ''));
        $careCopy = trim((string) ($edit_section?->sub_heading ?? ''));
        $trustTitle = trim((string) ($edit_section?->title ?? ''));
        $trustCopy = trim((string) ($edit_section?->sub_title ?? ''));

        $sectionSlides = collect($edit_section?->subContent)
        ->filter(function ($sub) {
        return !empty(data_get($sub, 'name')) ||
        !empty(data_get($sub, 'description')) ||
        !empty(data_get($sub, 'image'));
        })
        ->values();

        @endphp

        <div class="row row-gap-4 align-items-stretch">
            <div class="col-lg-6 test-vers">
                <div class="blog-item style-2 kpu-care-card">
                    <div class="blog-thumb kpu-care-card__media">
                        <a href="{{ route('second_opinion.index', [], false) }}">
                            <img src="{{ asset($edit_section?->image ?? '') }}" alt="{{ $careTitle }}" />
                        </a>
                        @if (filled($edit_section?->badge_text))
                        <span class="kpu-care-card__badge">{{ $edit_section->badge_text }}</span>
                        @endif
                    </div>
                    <div class="blog-content kpu-care-card__content">
                        <div class="sec-heading style-3 text-left">
                            @if (filled($edit_section?->left_kicker_text))
                            <span class="kpu-section-kicker">{{ $edit_section->left_kicker_text }}</span>
                            @endif
                            <h2 class="sec-title">
                                {{ $careTitle }}
                            </h2>
                            <p class="desc">
                                {{ $careCopy }}
                            </p>
                        </div>

                        <div class="btn-area scroled-ab kpu-care-card__actions wow fadeInUp" data-wow-delay=".8s">
                            @if (filled($edit_section?->primary_button_text) && filled($edit_section?->primary_button_url))
                            <a class="tj-primary-btn" href="{{ $edit_section->primary_button_url }}">
                                <span class="btn-text"><span>{{ $edit_section->primary_button_text }}</span></span>
                            </a>
                            @endif
                            @if (filled($edit_section?->secondary_button_text) && filled($edit_section?->secondary_button_url))
                            <a class="tj-primary-btn btn-book white-bg wow fadeInUp"
                                href="{{ $edit_section->secondary_button_url }}" data-wow-delay=".8s">
                                <span class="btn-text"><span>{{ $edit_section->secondary_button_text }}</span></span>
                            </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 service-side-12">
                <div class="col-12 kpu-care-panel__head">
                    <div class="sec-heading style-3 text-left">
                        @if (filled($edit_section?->right_kicker_text))
                        <span class="kpu-section-kicker">{{ $edit_section->right_kicker_text }}</span>
                        @endif
                        <h2 class="sec-title">
                            {{ $trustTitle }}
                        </h2>
                        <p class="desc">
                            {{ $trustCopy }}
                        </p>
                    </div>
                </div>

                <div class="swiper swiper-container h5-testimonial-slider kpu-care-slider">
                    <div class="swiper-wrapper">

                        @foreach ($sectionSlides as $slide)
                        @php
                        $slideName = trim((string) data_get($slide, 'name', ''));
                        $slideDescription = trim((string) data_get($slide, 'description', ''));
                        @endphp
                        <div class="swiper-slide">
                            <div class="testimonial-item kpu-care-quote">
                                <div class="h5-testimonial-author-wrapper">
                                    <div class="testimonial-author">
                                        @if (!empty(data_get($slide, 'image')))
                                        <img src="{{ asset(data_get($slide, 'image')) }}"
                                            alt="{{ $slideName }}">
                                        @endif
                                        <div class="author-inner">
                                            <div class="author-header">
                                                <h4 class="title">
                                                    {{ $slideName }}
                                                </h4>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="desc">
                                    <p>
                                        {{ $slideDescription }}
                                    </p>
                                </div>
                            </div>
                        </div>
                        @endforeach

                    </div>

                </div>

                <div class="kpu-care-slider__footer">
                    <div class="swiper-pagination-area"></div>
                    <div class="kpu-care-slider__count" aria-live="polite">
                        <span class="kpu-care-slider__current">01</span>
                        <span>/</span>
                        <span
                            class="kpu-care-slider__total">{{ str_pad((string) max($sectionSlides->count(), 1), 2, '0', STR_PAD_LEFT) }}</span>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>
<!-- end: Testimonial Section -->

@include('frondend.home-media')

<!-- <section class="tj-project-section-3 section-gap section-gap-x">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="sec-heading-wrap">
                            <span class="sub-title wow fadeInUp" data-wow-delay=".3s"><i
                                    class="tji-box"></i>{{ $facility->title }}
                            </span>
                            <div class="heading-wrap-content">
                                <div class="sec-heading style-3">
                                    <h2 class="sec-title title-anim">
                                        {{ $facility->sub_title }}
                                    </h2>
                                </div>
                                <div class="slider-navigation d-none d-md-inline-flex wow fadeInUp" data-wow-delay=".5s">
                                    <div class="slider-prev">
                                        <span class="anim-icon">
                                            <i class="tji-arrow-left"></i>
                                            <i class="tji-arrow-left"></i>
                                        </span>
                                    </div>
                                    <div class="slider-next">
                                        <span class="anim-icon">
                                            <i class="tji-arrow-right"></i>
                                            <i class="tji-arrow-right"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="project-wrapper wow fadeInUp" data-wow-delay=".4s">
                            <div class="swiper project-slider-2">
                                <div class="swiper-wrapper">
                                    @foreach ($facility->content as $value)
    <div class="swiper-slide">
                                            <div class="project-item">

                                                <div class="project-img">
                                                    <img src="{{ asset('images/facility/' . $value->image) }}" alt="">

                                                    <div class="project-content">
                                                        <span class="categories"><a
                                                                href="portfolio-details-2.html">{{ $value->button_text }}</a></span>
                                                        <div class="project-text">
                                                            <h4 class="title"><a
                                                                    href="portfolio-details-2.html">{{ $value->heading }}</a>
                                                            </h4>
                                                            <a class="project-btn" href="portfolio-details-2.html">
                                                                <i class="tji-arrow-right-big"></i>
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
    @endforeach
                                </div>
                                <div class="swiper-pagination-area"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section> -->
@endsection