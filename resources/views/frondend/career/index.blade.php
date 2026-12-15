@extends('frondend.app')
@section('content')
    {{-- <div class="top-space-15"></div> --}}

    <section class="tj-page-header section-gap-x" data-bg-image="{{ asset($banner->image) }}">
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
                        <p class="desc">{{ $banner->description }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
        <!-- <div class="page-header-overlay" data-bg-image="assets/images/shape/pheader-overlay.webp"></div> -->
    </section>

    

    
     <!-- start: Careers Section -->
<section class="tj-careers-section section-gap">
    <div class="container">
        <div class="row">

              <div class="col-12">
                <div class="tj-careers-heading ">
                    <span class="tj-careers-subtitle">{{ $career_section->subtitle ?? '' }}</span>

                    <h2 class="tj-careers-heading-title">
                        {{ $career_section->title ?? '' }}
                    </h2>

                    <p class="tj-careers-heading-text">
                        {{ $career_section->description ?? '' }}
                    </p>
                </div>
            </div>

            <!-- Careers Cards -->
            @foreach ($career_content as $career)
                <div class="col-xl-4 col-md-6">
                    <div class="tj-careers">

                        <!-- Job Title -->
                        <h4 class="tj-careers-title">
                            <a href="#">
                                {{ $career->title }}
                            </a>
                        </h4>

                        <!-- Job Tags -->
                        <div class="tj-careers-tag">
                            <span>{{ $career->job_type }}</span>
                            <span>{{ $career->work_mode }}</span>

                            @if (!empty($career->experience))
                                <span>{{ $career->experience }}</span>
                            @endif

                            @if (!empty($career->is_urgent))
                                <span class="urgent-tag">Urgent</span>
                            @endif
                        </div>

                        <!-- Job Description -->
                        <div class="tj-careers-description">
                          {{ $career->description }}
                        </div>

                        <!-- Apply Button -->
                        <div class="tj-careers-bottom">
                            <a href="{{ $career->button_link }}" class="tj-primary-btn">
                                <span class="btn-text"><span>{{ $career->button_text }}</span></span>
                            </a>
							
                        </div>

                    </div>
                </div>
            @endforeach

        </div>
    </div>
</section>
<!-- end: Careers Section -->
@endsection
