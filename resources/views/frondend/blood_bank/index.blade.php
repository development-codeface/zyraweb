@extends('frondend.app')
@section('content')
    <link rel="stylesheet" href="{{ asset('assets/css/blood-availability-status.css') }}?v={{ filemtime(public_path('assets/css/blood-availability-status.css')) }}">

    <section class="tj-page-header section-gap-x insurence-page"
        data-bg-image="{{ asset($blood_banks->image ?? 'images/blood-bank-banner.jpg') }}">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="h5-banner-content">
                        <div class="btn-area wow fadeInUp" data-wow-delay=".8s">
                            <a class="tj-primary-btn tag-port">
                                <span class="btn-text">{{ $blood_banks->button_text }}</span>
                            </a>
                        </div>
                        <h1 class="banner-title">{{ $blood_banks->title }}</h1>
                        <p class="desc">
                            {{ $blood_banks->description }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
        <!-- <div class="page-header-overlay" data-bg-image="assets/images/shape/pheader-overlay.webp"></div> -->
    </section>

    <!-- start: About Section -->
    <section class="tj-about-section h6-about section-gap section-gap-x">
        <div class="container">
            <div class="row">
                <div class="col-xl-7 col-lg-7">
                    <div class="about-content-area h6-about-content style-1 wow fadeInLeft" data-wow-delay=".2s">
                        <div class="sec-heading style-2 style-6">
                            <span class="sub-title wow fadeInUp" data-wow-delay=".3s"><i class="tji-box"></i>
                                {{ $blood_contents->title }}</span>

                            <p class="desc wow fadeInUp" data-wow-delay=".8s">
                                {{ $blood_contents->description }}
                            </p>
                        </div>

                        <div class="details-content-box">
                            @foreach ($blood_contents->sub_content as $content)
                                <div class="service-details-item wow fadeInUp" data-wow-delay=".2s">

                                    <h6 class="title">
                                        {{ $content->heading }}
                                    </h6>

                                    <div class="desc">
                                        <p>{{ $content->text }}</p>
                                    </div>

                                </div>
                            @endforeach

                        </div>
                    </div>
                </div>
                <div class="col-xl-5 col-lg-5">
                    <div class="col-12">
                        <div class="swiper client-slider client-slider-2 h6-client-slider">
                            <h2 class="sec-title">Blood Availability</h2>
                            <div class="blood-groups">
                                @foreach ($blood_groups as $group)
                                    <div class="client-logo blood-status-{{ (int) $group->status }}">
                                        <h1 class="banner-title">{{ $group->blood_group }}</h1>
                                        <p>{{ $group->status_label }}</p>
                                    </div>
                                @endforeach

                            </div>
                        </div>
                    </div>

                    <div class="h6-about-funfact-wrapper">
                        <div class="h6-about-funfact">
                            <div class="countup-item donate-blo">
                                <span class="sub-title wow fadeInUp" data-wow-delay=".3s">{{ $company_section->title ?? '' }}</span>
                                <span class="count-text">{{ $company_section->description ?? '' }}</span>

                                <div class="btn-area wow fadeInUp" data-wow-delay=".8s">
                                    <a class="tj-primary-btn" href="{{ $company_section->button_url ?? '' }}">
                                        <span class="btn-text"><span>{{ $company_section->button_text ?? '' }}</span></span>
                                        <span class="btn-icon"><i class="tji-arrow-right-long"></i></span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    

<script>
document.addEventListener("DOMContentLoaded", function () {

    if (document.querySelector('.project-slider-2')) {

        const projectSlider = new Swiper('.project-slider-2', {
            slidesPerView: 3,
            spaceBetween: 30,
            loop: true,

            navigation: {
                nextEl: '.slider-next',
                prevEl: '.slider-prev',
            },

            pagination: {
                el: '.swiper-pagination-area',
                clickable: true,
            },

            breakpoints: {
                0: {
                    slidesPerView: 1
                },
                768: {
                    slidesPerView: 2
                },
                1024: {
                    slidesPerView: 3
                }
            }
        });

        // 🔥 Fix for collapsed layout (IMPORTANT)
        setTimeout(() => {
            projectSlider.update();
        }, 500);
    }

});
</script>
@endsection
