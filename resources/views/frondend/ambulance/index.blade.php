@extends('frondend.app')
@section('content')
    <div class="top-space-15"></div>

    <section class="tj-page-header section-gap-x insurence-page" data-bg-image="{{ asset($banner->image) }}">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="h5-banner-content">
                        
						
						<div class="btn-area wow fadeInUp" data-wow-delay=".8s" style="visibility: visible; animation-delay: 0.8s; animation-name: fadeInUp;">
                            <span class="tj-primary-btn tag-port kpu-page-kicker">
                                <span class="btn-text">{{ $banner->button_text }}</span>
                            </span>
                        </div>
                        <h1 class="banner-title">{{ $banner->title }}</h1>
                        <p class="desc">
                            {{ $banner->description }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- <div class="page-header-overlay" data-bg-image="assets/images/shape/pheader-overlay.webp"></div> -->
    </section>

    <!-- start: Blog Section -->
    <section class="tj-blog-section kpu-ambulance section-gap">
        <div class="container">
            <div class="row row-gap-5">
                <div class="col-lg-8">
                    <div class="post-details-wrapper">
					<div class="sec-heading style-3">
<h2 class="sec-title title-anim">
                            {{ $contents->title }}
                        </h2>
                        </div>
                        
                        <div class="blog-text">
                            <p class="wow fadeInUp" data-wow-delay=".3s">
                                {!! $contents->description ?? '' !!}
                            </p>

<div class="sec-heading style-3">
<h2 class="sec-title title-anim">
                            {{ $contents->sub_title }}
                        </h2>
                        </div>
                            
                            <p class="wow fadeInUp" data-wow-delay=".3s">
                                {!! $contents->sub_description ?? '' !!}
                            </p>
                            <div class="details-content-box">
                                @foreach ($contents->sub_content as $sub_content)
                                    <div class="service-details-item wow fadeInUp" data-wow-delay=".2s">
                                        <span class="number">0{{ $loop->iteration }}.</span>
                                        <h6 class="title">
                                            {{ $sub_content->title }}
                                        </h6>
                                        <div class="desc">
                                            <p>
                                                {{ $sub_content->description }}
                                            </p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
				
                <div class="col-lg-4">
                    <div class="tj-main-sidebar kpu-sticky-sidebar">
                        <div class="tj-sidebar-widget widget-feature-item wow fadeInUp ambulnce-sticky"
                            data-wow-delay=".3s">

                            <div class="feature-box ambulace-page">
                                <div class="feature-images">
                                    <div class="amb-cll">
                                        <h3>{{ $contents->ambulance ?? '' }}</h3>
                                    </div>
                                    @if (!empty($contents->image))<img src="{{ $contents->image }}" alt="" />@endif
                                </div>

                                <h3 class='steps-header'>{{ $contents->text ?? '' }}</h3>
                                @foreach ($contents->feature_contents as $featureContent)
                                    <div class="feature-content">
                                        <h4>{{ $featureContent->heading }}</h4>
                                        <p class="desc">{{ $featureContent->description }}</p>
                                    </div>
                                @endforeach

                                <a class="read-more feature-contact"
                                    href="tel:{{ preg_replace('/[^0-9+]/', '', (string) ($contents->number ?? '')) }}">
                                    <i class="tji-phone-3"></i>
                                    <span>{{ $contents->number }}</span>
                                </a>
                            </div>
                        </div>

                        <div class="tj-sidebar-widget service-categories wow fadeInUp" data-wow-delay=".1s">

                            <div class="contact-form wow fadeInUp" data-wow-delay=".1s">

                                <h3 class="title">Request a Call Back</h3>
                                <p class="desc">To know more about our ambulance services</p>

                                <form id="contact-form" method="POST" action="">

                                    <div class="row">

                                        <!-- Full Name -->
                                        <div class="col-sm-12">
                                            <div class="form-input">
                                                <input type="text" name="cfName" id="cfName" placeholder=" "
                                                    required />
                                                <label class="cf-label" for="cfName">
                                                    Full Name <span>*</span>
                                                </label>
                                            </div>
                                        </div>

                                        <!-- Phone Number -->
                                        <div class="col-sm-12">
                                            <div class="form-input">
                                                <input type="tel" name="cfPhone" id="cfPhone" placeholder=" "
                                                    pattern="[0-9+\-\s()]{7,20}" required />
                                                <label class="cf-label" for="cfPhone">
                                                    Phone Number <span>*</span>
                                                </label>
                                            </div>
                                        </div>

                                        <!-- Service Selection -->
                                        <div class="col-sm-12">
                                            
                                                <select name="cfSubject" id="cfSubject" required>
                                                    <option value="" selected disabled>
                                                        Choose an option
                                                    </option>
                                                    <option value="1">Basic Ambulance</option>
                                                    <option value="2">Advanced Life Support</option>
                                                    <option value="3">Patient Transfer</option>
                                                    <option value="4">Emergency Ambulance</option>
                                                    <option value="5">Medical Support</option>
                                                    <option value="6">Other Services</option>
                                                </select>
                                            
                                        </div>

                                        <!-- Submit Button -->
                                        <div class="col-sm-12">
                                            <div class="submit-btn">
                                                <button class="tj-primary-btn" type="submit">
                                                    <span class="btn-text">
                                                        <span>Submit Now</span>
                                                    </span>
                                                    <span class="btn-icon">
                                                        <i class="tji-arrow-right-long"></i>
                                                    </span>
                                                </button>
                                            </div>
                                        </div>

                                    </div>
                                </form>

                            </div>
                        </div>
                    </div>
                </div>
				
            </div>
        </div>
    </section>
@endsection



<script>
(function () {
    var sidebar = document.querySelector('.kpu-sticky-sidebar');
    if (!sidebar) return;

    var headerGap = 110;   // distance from the top (sticky header height + space)
    var bottomGap = 20;    // space left at the bottom of the screen

    function setTop() {
        if (window.innerWidth <= 991) {
            sidebar.style.top = '';
            return;
        }
        var h = sidebar.offsetHeight;
        var available = window.innerHeight - headerGap - bottomGap;

        if (h <= available) {
            // Short sidebar: stick near the top
            sidebar.style.top = headerGap + 'px';
        } else {
            // Tall sidebar: scroll with the page until its bottom reaches
            // the screen bottom, then stick. Ends with the left column.
            sidebar.style.top = (window.innerHeight - h - bottomGap) + 'px';
        }
    }

    window.addEventListener('load', setTop);
    window.addEventListener('resize', setTop);
    setTop();

    // Re-measure if content or images change the sidebar height
    if (window.ResizeObserver) new ResizeObserver(setTop).observe(sidebar);
})();
</script>