@extends('frondend.app')
@section('content')
    <div class="top-space-15"></div>
    <section class="tj-page-header section-gap-x insurence-page" data-bg-image="{{ asset($banner->image) }}">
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
                        <p class="desc">
                            {{ $banner->description }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- <div class="page-header-overlay" data-bg-image="assets/images/shape/pheader-overlay.webp"></div> -->
    </section>
    @if ($icuTabs->isNotEmpty())
        @php
            $activeIcuTab = $icuTabs->first();
        @endphp
        <!-- ICU Tabs Section -->
        <section class="icu-tabs-section">
            <div class="icu-tabs-container">

                <!-- Left Side: Tabs -->
                <div class="icu-tabs-list" role="tablist" aria-label="ICU departments">
                    @foreach ($icuTabs as $index => $icuTab)
                        <button type="button" class="icu-tab {{ $index === 0 ? 'active' : '' }}"
                            id="icu-tab-{{ $icuTab->id }}" role="tab"
                            aria-selected="{{ $index === 0 ? 'true' : 'false' }}" aria-controls="icu-panel"
                            data-index="{{ $index }}">
                            {{ $icuTab->heading }}
                        </button>
                    @endforeach
                </div>

                <!-- Right Side: Tab Content -->
                <div class="icu-tab-content" id="icu-panel" role="tabpanel"
                    aria-labelledby="icu-tab-{{ $activeIcuTab->id }}" tabindex="0">
                    <div class="icu-content-heading justify-content-end"
                        @if (trim((string) $activeIcuTab->bed_count) === '') style="display: none" @endif>
                        <span class="icu-bed-count" id="icu-beds">{{ $activeIcuTab->bed_count }}</span>
                    </div>

                    <div id="icu-tab-body">{!! $activeIcuTab->content !!}</div>
                </div>
            </div>
        </section>
    @endif

    @if ($content)
        @php
            $contentWhatsapp = preg_replace('/\D+/', '', (string) $content->whatsapp_number);
        @endphp
        <section class="kpu-international-section">
            <div class="kpu-international-container">

                <!-- Section Heading -->
                <div class="kpu-international-heading">
                    <h2>{{ $content->title }}</h2>

                    <p>{{ $content->description }}</p>

                    <div class="kpu-international-buttons">
                        <a href="{{ $content->opinion_button_url }}" class="kpu-btn-opinion">
                            {{ $content->opinion_button_text }}
                        </a>

                        <a href="https://wa.me/{{ $contentWhatsapp }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="kpu-btn-whatsapp">
                            WhatsApp Us
                        </a>
                    </div>
                </div>

                <!-- Main Content -->
                <div class="kpu-international-content">

                    <!-- Left Image -->
                    <div class="kpu-international-image">
                        @if (!empty($content->image))<img src="{{ asset($content->image) }}" alt="{{ $content->title }}" loading="lazy">@endif

                        <!-- Decorative Teal Square -->
                        @if ($content->decoration_svg)
                            <div class="kpu-international-decoration">
                                @if (str_contains($content->decoration_svg, '<svg'))
                                    {!! $content->decoration_svg !!}
                                @else
                                    <img src="{{ asset($content->decoration_svg) }}" alt="" style="width:72px; height:72px;">
                                @endif
                            </div>
                        @endif
                    </div>

                    <!-- Right Content -->
                    <div class="kpu-international-services">

                        <h3>{{ $content->services_title }}</h3>

                        <div class="kpu-service-list">
                            @foreach ($content->subContents as $index => $subContent)
                                <div class="kpu-service-item">
                                    <span class="kpu-service-number">{{ sprintf('%02d', $index + 1) }}</span>
                                    <div class="kpu-service-info">
                                        <h4>{{ $subContent->heading }}</h4>
                                        <p>{{ $subContent->description }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                </div>
            </div>
        </section>
    @endif





<section class="kpu-inquiry-section" id="international-inquiry">
    <div class="kpu-inquiry-container">

        <!-- Left: How We Can Help -->
        <div class="kpu-inquiry-help">
            @if ($section)
                <h2>{{ $section->title }}</h2>

                <p class="kpu-inquiry-description">{{ $section->sub_title }}</p>

                <ul class="kpu-help-list">
                    @foreach ($section->subContents as $subContent)
                        <li>
                            <span class="kpu-help-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24">
                                    <path d="M4 12L20 4L15 20L11 13L4 12Z"/>
                                    <path d="M11 13L20 4"/>
                                </svg>
                            </span>
                            <span>{{ $subContent->text }}</span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        <!-- Right: Inquiry Form -->
        <div class="kpu-inquiry-form-card">

            <h3>Send Us an Inquiry</h3>

            <form
                class="kpu-inquiry-form"
                action="{{ url('/international-patient-inquiry') }}"
                method="POST"
                enctype="multipart/form-data"
            >
                @csrf

                <div class="kpu-form-grid">

                    <!-- Full Name -->
                    <div class="kpu-form-field">
                        <label for="kpu-full-name">Full Name</label>
                        <input
                            type="text"
                            id="kpu-full-name"
                            name="full_name"
                            placeholder="Your name"
                            autocomplete="name"
                            required
                        >
                    </div>

                    <!-- Country -->
                    <div class="kpu-form-field">
                        <label for="kpu-country">Country</label>
                        <input
                            type="text"
                            id="kpu-country"
                            name="country"
                            placeholder="Your country"
                            autocomplete="country-name"
                            required
                        >
                    </div>

                    <!-- Email -->
                    <div class="kpu-form-field">
                        <label for="kpu-email">Email</label>
                        <input
                            type="email"
                            id="kpu-email"
                            name="email"
                            placeholder="Your email"
                            autocomplete="email"
                            required
                        >
                    </div>

                    <!-- Phone -->
                    <div class="kpu-form-field">
                        <label for="kpu-phone">Phone</label>
                        <input
                            type="tel"
                            id="kpu-phone"
                            name="phone"
                            placeholder="Your Phone Number"
                            autocomplete="tel"
                            required
                        >
                    </div>

                    <!-- Medical Condition -->
                    <div class="kpu-form-field kpu-form-full">
                        <label for="kpu-medical-condition">
                            Medical Condition / Treatment Required
                        </label>
                        <input
                            type="text"
                            id="kpu-medical-condition"
                            name="medical_condition"
                            placeholder="e.g., Cardiac surgery, Cancer treatment"
                            required
                        >
                    </div>

                    <!-- Additional Information -->
                    <div class="kpu-form-field kpu-form-full">
                        <label for="kpu-additional-info">
                            Additional Information
                        </label>
                        <textarea
                            id="kpu-additional-info"
                            name="additional_information"
                            placeholder="Please provide any additional details about your medical condition..."
                            rows="3"
                        ></textarea>
                    </div>

                    <!-- Medical Reports -->
                    <div class="kpu-form-field kpu-form-full">
                        <label for="kpu-medical-reports">
                            Upload Medical Reports (Optional)
                        </label>

                        <input
                            type="file"
                            id="kpu-medical-reports"
                            name="medical_reports[]"
                            accept=".pdf,.jpg,.jpeg,.png"
                            multiple
                        >

                        <small class="kpu-upload-note">
                            Accepted formats: PDF, JPG, PNG.
                            Maximum file size must be enforced by the server.
                        </small>
                    </div>

                </div>

                <button type="submit" class="kpu-submit-inquiry">
                    Submit Inquiry
                </button>

            </form>
        </div>

    </div>
</section>



@if ($trip)
    <section class="medical-journey-section">
        <div class="container medical-iner">

            <!-- Section Header -->
            <div class="medical-journey-header">
                <h2>{{ $trip->title }}</h2>
                <p>{{ $trip->sub_title }}</p>
            </div>

            <!-- Journey Steps -->
            <div class="steps-grid hspt-intr">

                @foreach ($trip->contents as $index => $content)
                    <div class="step-card">

                        <!-- Left Panel -->
                        <div class="step-number">

                            <div class="step-orde">
                                <div class="number">
                                    {{ sprintf('%02d', $index + 1) }}
                                </div>

                                <div class="step-icon">
                                    @if ($content->icon)
                                        @if (str_contains($content->icon, '<svg'))
                                            {!! $content->icon !!}
                                        @else
                                            @if (!empty($content->icon))<img src="{{ asset($content->icon) }}" alt="" style="display:block; width:100%; height:100%;">@endif
                                        @endif
                                    @endif
                                </div>
                            </div>

                            <div class="step-detai">
                                <h3>{{ $content->heading }}</h3>

                                <p>{{ $content->description }}</p>
                            </div>

                        </div>

                        <!-- Right Panel -->
                        <div class="step-content">

                            @if ($content->subcontents->count())
                                <ul class="step-features">
                                    @foreach ($content->subcontents as $sub)
                                        <li>
                                            <span class="feature-check" aria-hidden="true">
                                                <svg viewBox="0 0 16 16" fill="none"
                                                     xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M3 8L6.2 11L13 4"
                                                          stroke="currentColor"
                                                          stroke-width="1.8"
                                                          stroke-linecap="round"
                                                          stroke-linejoin="round"/>
                                                </svg>
                                            </span>

                                            <span>{{ $sub->text }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif

                        </div>
                    </div>
                @endforeach

            </div>



        </div>
    </section>


@endif

@if ($support)
    @php
        $supportCallNumber = preg_replace('/\D+/', '', (string) $support->call_number);
        $supportWhatsapp = preg_replace('/\D+/', '', (string) $support->whatsapp_number);
    @endphp
    <!-- International Patient Support Banner -->
    <section class="international-support-banner" style="background-image: url('{{ asset($support->background_image) }}');">
        <div class="support-overlay"></div>

        <div class="support-content">
            <h2>{{ $support->title }}</h2>

            <p>{{ $support->description }}</p>

            <div class="support-buttons">
                <a href="tel:{{ $supportCallNumber }}" class="support-btn call-btn">
                    {{ $support->call_button_text }}
                </a>

                <a href="https://wa.me/{{ $supportWhatsapp }}"
                    class="support-btn whatsapp-btn"
                    target="_blank"
                    rel="noopener noreferrer">
                    {{ $support->whatsapp_button_text }}
                </a>
            </div>
        </div>
    </section>
@endif


    <script>
        document.querySelectorAll('.scroll-link').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();

                const target = document.querySelector(this.getAttribute('href'));

                window.scrollTo({
                    top: target.offsetTop - 120,
                    behavior: 'smooth'
                });
            });
        });

         document.addEventListener('DOMContentLoaded', function() {
            const icuData = @json($icuTabData);
            const tabs = document.querySelectorAll('.icu-tab');
            const panel = document.getElementById('icu-panel');
            const beds = document.getElementById('icu-beds');
            const body = document.getElementById('icu-tab-body');

            if (!tabs.length || !panel || !beds || !body) {
                return;
            }

            function renderIcuTabContent(content) {
                body.innerHTML = content || '';

                body.querySelectorAll('h1, h2').forEach(function(heading) {
                    const subheading = document.createElement('h3');
                    subheading.innerHTML = heading.innerHTML;

                    Array.from(heading.attributes).forEach(function(attribute) {
                        subheading.setAttribute(attribute.name, attribute.value);
                    });

                    heading.replaceWith(subheading);
                });

                body.querySelectorAll('p').forEach(function(paragraph) {
                    paragraph.classList.add('icu-description');
                });

                body.querySelectorAll('ul').forEach(function(list) {
                    list.classList.add('icu-features');
                });
            }

            function activateTab(index, moveFocus) {
                const item = icuData[index];
                if (!item) return;

                tabs.forEach(function(tab, i) {
                    const isActive = i === index;
                    tab.classList.toggle('active', isActive);
                    tab.setAttribute('aria-selected', String(isActive));
                    tab.setAttribute('tabindex', isActive ? '0' : '-1');
                });

                const bedCount = item.bed_count ?? '';
                beds.textContent = bedCount;
                beds.parentElement.style.display = String(bedCount).trim() === '' ? 'none' : '';
                renderIcuTabContent(item.content);

                panel.setAttribute('aria-labelledby', 'icu-tab-' + item.id);

                if (moveFocus) {
                    tabs[index].focus();
                }
            }

            tabs.forEach(function(tab, index) {
                tab.addEventListener('click', function() {
                    activateTab(index, false);
                });

                tab.addEventListener('keydown', function(event) {
                    let nextIndex = index;

                    if (event.key === 'ArrowDown' || event.key === 'ArrowRight') {
                        nextIndex = (index + 1) % tabs.length;
                    } else if (event.key === 'ArrowUp' || event.key === 'ArrowLeft') {
                        nextIndex = (index - 1 + tabs.length) % tabs.length;
                    } else if (event.key === 'Home') {
                        nextIndex = 0;
                    } else if (event.key === 'End') {
                        nextIndex = tabs.length - 1;
                    } else {
                        return;
                    }

                    event.preventDefault();
                    activateTab(nextIndex, true);
                });
            });

            activateTab(0, false);
        });
    </script>
@endsection
