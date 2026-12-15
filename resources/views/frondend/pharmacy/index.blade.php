@extends('frondend.app')
@section('content')
    <div class="top-space-15"></div>


    <section class="tj-page-header section-gap-x" style="background-image: url('{{ asset($banner->image) }}');">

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

                    </div>
                </div>
            </div>
        </div>

    </section>


@if ($serviceSection)
    <section class="pharmacy-services-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-5 pharmacy-intro">
                    <h2>{{ $serviceSection->title }}</h2>
                    <p>{{ $serviceSection->description }}</p>
                </div>
                <div class="col-lg-7">
                    <div class="pharmacy-features-grid">
                        @foreach ($serviceSection->services as $service)
                            <div class="pharmacy-feature-card">
                                <div class="pharmacy-feature-icon">
                                    <i class="{{ $service->icon }}"></i>
                                </div>
                                <h3>{{ $service->title }}</h3>
                                <p>{{ $service->description }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>
@endif

@if ($chooseSection)
    <section class="why-pharmacy-section">
        <div class="container">
            <div class="why-pharmacy-wrapper">
                <div class="pharmacy-benefits">
                    <h2>{{ $chooseSection->benefits_title }}</h2>
                    <ul class="pharmacy-benefits-list">
                        @foreach ($chooseSection->benefits as $benefit)
                            <li>{{ $benefit->label }}</li>
                        @endforeach
                    </ul>
                </div>

                <div class="pharmacy-locations">
                    <h2 class="pharmacy-locations-title">{{ $chooseSection->locations_title }}</h2>
                    @foreach ($chooseSection->locations as $location)
                        <div class="pharmacy-location-card">
                            <div class="pharmacy-location-heading">
                                <h3>{{ $location->title }}</h3>
                                <span class="pharmacy-hours">
                                    <i class="fa-regular fa-clock"></i>
                                    {{ $location->hours }}
                                </span>
                            </div>
                            <p>
                                <i class="fa-solid fa-location-dot"></i>
                                {{ $location->description }}
                            </p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endif
@endsection
