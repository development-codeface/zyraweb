@if ($clientSection && $clientSection->items->isNotEmpty())
    <section class="tj-client-section client-section-gap wow fadeInUp" data-wow-delay=".4s">
        <div class="container-fluid client-container">
            <div class="row">
                <div class="col-12">
                    <div class="container">
                        <div class="sec-heading-wrap style-8">
                            <div class="heading-wrap-content">
                                <div class="sec-heading style-3">
                                    <h2 class="sec-title ">{{ $clientSection->title ?: 'Other Speciality' }}</h2>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="swiper client-slider client-slider-1">
                        <div class="swiper-wrapper">
                            @foreach ($clientSection->items as $index => $item)
                                <div class="swiper-slide client-item">
                                    <div class="client-logo">
                                        <img src="{{ asset($item->image) }}"
                                            alt="{{ ($clientSection->title ?: 'Other Speciality') . ' logo ' . ($index + 1) }}">
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endif
