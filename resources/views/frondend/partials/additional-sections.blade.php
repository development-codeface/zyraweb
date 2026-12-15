@php
    $additionalSections = $additionalSections ?? \App\Support\PageAdditionalSections::forCurrentPage($currentSeoPage ?? null);
    $additionalContent = $additionalSections->get('commitment');
    $additionalFaq = $additionalSections->get('faq');
    $additionalContentItems = $additionalContent?->visibleItems() ?? [];
    $additionalFaqItems = $additionalFaq?->visibleItems() ?? [];
@endphp
@if (count($additionalContentItems) || count($additionalFaqItems))
    <link rel="stylesheet" href="{{ asset('assets/css/cms-additional-sections.css') }}">
@endif
@if (count($additionalContentItems))
    <section class="tj-about-section h6-about section-gap section-gap-x cms-additional-content" id="cms-additional-content">
        <div class="container">
            <div class="row">
                <div class="{{ $additionalContent->image ? 'col-xl-6 col-lg-6' : 'col-12' }}">
                    <div class="about-content-area h6-about-content style-1 wow fadeInLeft" data-wow-delay=".2s">
                        <div class="sec-heading style-2 style-6">
                            @if (filled($additionalContent->badge))
                                <span class="sub-title wow fadeInUp" data-wow-delay=".3s">{{ $additionalContent->badge }}</span>
                            @endif
                            @foreach ($additionalContentItems as $item)
                                <h2 class="sec-title title-anim">{!! \App\Support\CmsSectionHtml::clean($item['title'], true) !!}</h2>
                                <div class="cms-additional-description wow fadeInUp" data-wow-delay=".8s">{!! \App\Support\CmsSectionHtml::clean($item['description']) !!}</div>
                            @endforeach
                        </div>
                    </div>
                </div>
                @if ($additionalContent->image)
                    <div class="col-xl-6 col-lg-6">
                        <div class="about-img-area h6-about-img wow fadeInLeft" data-wow-delay=".2s">
                            <div class="about-img overflow-hidden wow fadeInRight" data-wow-delay=".8s">
                                <img data-speed=".8" src="{{ asset($additionalContent->image) }}" alt="{{ strip_tags($additionalContentItems[0]['title']) }}">
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </section>
@endif
@if (count($additionalFaqItems))
    <section class="tj-faq-section section-gap tj-arrange-container-2 kpu-faq cms-additional-faq" id="cms-additional-faq">
        <div class="container">
            <div class="row justify-content-between wow fadeInUp" data-wow-delay=".3s">
                @if (filled($additionalFaq->badge) || filled($additionalFaq->title) || \App\Models\PageAdditionalSection::hasText($additionalFaq->description) || $additionalFaq->image)
                    <div class="col-lg-5">
                        <div class="col-12">
                            <div class="sec-heading text-left">
                                @if (filled($additionalFaq->badge))<span class="sub-title">{{ $additionalFaq->badge }}</span>@endif
                                @if (filled($additionalFaq->title))<h4 class="title">{{ $additionalFaq->title }}</h4>@endif
                                @if (\App\Models\PageAdditionalSection::hasText($additionalFaq->description))
                                    <div class="desc">{!! \App\Support\CmsSectionHtml::clean($additionalFaq->description) !!}</div>
                                @endif
                            </div>
                        </div>
                        @if ($additionalFaq->image)
                            <div class="faq-img-area">
                                <div class="faq-img overflow-hidden"><img src="{{ asset($additionalFaq->image) }}" alt="{{ $additionalFaq->title }}"></div>
                            </div>
                        @endif
                    </div>
                    <div class="col-lg-7">
                @else
                    <div class="col-12">
                @endif
                    <div class="accordion tj-faq" id="cms-additional-faq-accordion-{{ $additionalFaq->id }}">
                        @foreach ($additionalFaqItems as $key => $item)
                            <div class="accordion-item {{ $key === 0 ? 'active' : '' }}">
                                <button class="faq-title {{ $key === 0 ? '' : 'collapsed' }}" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#cms-extra-faq-{{ $additionalFaq->id }}-{{ $key }}"
                                    aria-controls="cms-extra-faq-{{ $additionalFaq->id }}-{{ $key }}" aria-expanded="{{ $key === 0 ? 'true' : 'false' }}">
                                    {!! \App\Support\CmsSectionHtml::clean($item['title'], true) !!}
                                </button>
                                <div id="cms-extra-faq-{{ $additionalFaq->id }}-{{ $key }}" class="collapse {{ $key === 0 ? 'show' : '' }}"
                                    data-bs-parent="#cms-additional-faq-accordion-{{ $additionalFaq->id }}">
                                    <div class="accordion-body faq-text">{!! \App\Support\CmsSectionHtml::clean($item['description']) !!}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>
@endif
