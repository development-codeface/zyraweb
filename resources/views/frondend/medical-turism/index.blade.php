@extends('frondend.app')
@section('content')
    <div class="top-space-15"></div>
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
                        <p class="desc">{{ $banner->description }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @if ($tabs->isNotEmpty())
        @php
            $activeTab = $tabs->first();
        @endphp
        <section class="icu-tabs-section">
            <div class="icu-tabs-container">
                <div class="icu-tabs-list" role="tablist" aria-label="Medical tourism information">
                    @foreach ($tabs as $index => $tab)
                        <button type="button" class="icu-tab {{ $index === 0 ? 'active' : '' }}"
                            id="medical-turism-tab-{{ $tab->id }}" role="tab"
                            aria-selected="{{ $index === 0 ? 'true' : 'false' }}"
                            aria-controls="medical-turism-panel" data-index="{{ $index }}">
                            {{ $tab->heading }}
                        </button>
                    @endforeach
                </div>

                <div class="icu-tab-content" id="medical-turism-panel" role="tabpanel"
                    aria-labelledby="medical-turism-tab-{{ $activeTab->id }}" tabindex="0">
                    <div class="icu-content-heading justify-content-end"
                        @if (trim((string) $activeTab->bed_count) === '') style="display: none" @endif>
                        <span class="icu-bed-count" id="medical-turism-beds">{{ $activeTab->bed_count }}</span>
                    </div>
                    <div id="medical-turism-tab-body">{!! $activeTab->content !!}</div>
                </div>
            </div>
        </section>
    @endif

    @if ($content)
        <section class="why-choose-india-section">
            <div class="container">
                <div class="why-india-header">
                    <h2>{{ $content->title }}</h2>
                    <p>{{ $content->sub_title }}</p>
                </div>

                <div class="why-india-grid">
                    @foreach ($content->subContents as $subContent)
                        <div class="why-india-card">
                            <div class="why-india-icon">
                                @if (str_contains((string) $subContent->icon, '<svg'))
                                    {!! $subContent->icon !!}
                                @elseif ($subContent->icon)
                                    <i class="{{ $subContent->icon }}" aria-hidden="true"></i>
                                @endif
                            </div>
                            <h3>{{ $subContent->heading }}</h3>
                            <p>{{ $subContent->description }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if ($trip)
        <section class="medical-journey-section">
            <div class="container medical-iner">
                <div class="medical-journey-header">
                    <h2>{{ $trip->title }}</h2>
                    <p>{{ $trip->sub_title }}</p>
                </div>

                <div class="steps-grid hspt-intr">
                    @foreach ($trip->contents as $index => $tripContent)
                        <div class="step-card">
                            <div class="step-number">
                                <div class="step-orde">
                                    <div class="number">{{ sprintf('%02d', $index + 1) }}</div>
                                    <div class="step-icon">
                                        @if (str_contains((string) $tripContent->icon, '<svg'))
                                            {!! $tripContent->icon !!}
                                        @elseif ($tripContent->icon)
                                            <img src="{{ asset($tripContent->icon) }}" alt="" style="display:block; width:100%; height:100%;">
                                        @endif
                                    </div>
                                </div>

                                <div class="step-detai">
                                    <h3>{{ $tripContent->heading }}</h3>
                                    <p>{{ $tripContent->description }}</p>
                                </div>
                            </div>

                            <div class="step-content">
                                @if ($tripContent->subcontents->count())
                                    <ul class="step-features">
                                        @foreach ($tripContent->subcontents as $subContent)
                                            <li>
                                                <span class="feature-check" aria-hidden="true">
                                                    <svg viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M3 8L6.2 11L13 4" stroke="currentColor" stroke-width="1.8"
                                                            stroke-linecap="round" stroke-linejoin="round" />
                                                    </svg>
                                                </span>
                                                <span>{{ $subContent->text }}</span>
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
            $supportWhatsappNumber = preg_replace('/\D+/', '', (string) $support->whatsapp_number);
        @endphp
        <section class="international-support-banner"
            @if ($support->background_image) style="background-image: url('{{ asset($support->background_image) }}');" @endif>
            <div class="support-overlay"></div>
            <div class="support-content">
                <h2>{{ $support->title }}</h2>
                <p>{{ $support->description }}</p>
                <div class="support-buttons">
                    <a href="tel:{{ $supportCallNumber }}" class="support-btn call-btn">
                        {{ $support->call_button_text }}
                    </a>
                    <a href="https://wa.me/{{ $supportWhatsappNumber }}" class="support-btn whatsapp-btn"
                        target="_blank" rel="noopener noreferrer">
                        {{ $support->whatsapp_button_text }}
                    </a>
                </div>
            </div>
        </section>
    @endif

    <script>
        document.querySelectorAll('.scroll-link').forEach(link => {
            link.addEventListener('click', function(event) {
                event.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));

                if (target) {
                    window.scrollTo({
                        top: target.offsetTop - 120,
                        behavior: 'smooth'
                    });
                }
            });
        });

        document.addEventListener('DOMContentLoaded', function() {
            const tabData = @json($tabData);
            const tabs = document.querySelectorAll('.icu-tab');
            const panel = document.getElementById('medical-turism-panel');
            const beds = document.getElementById('medical-turism-beds');
            const body = document.getElementById('medical-turism-tab-body');

            if (!tabs.length || !panel || !beds || !body) {
                return;
            }

            function renderTabContent(content) {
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
                const item = tabData[index];
                if (!item) {
                    return;
                }

                tabs.forEach(function(tab, tabIndex) {
                    const isActive = tabIndex === index;
                    tab.classList.toggle('active', isActive);
                    tab.setAttribute('aria-selected', String(isActive));
                    tab.setAttribute('tabindex', isActive ? '0' : '-1');
                });

                const bedCount = item.bed_count ?? '';
                beds.textContent = bedCount;
                beds.parentElement.style.display = String(bedCount).trim() === '' ? 'none' : '';
                renderTabContent(item.content);
                panel.setAttribute('aria-labelledby', 'medical-turism-tab-' + item.id);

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
