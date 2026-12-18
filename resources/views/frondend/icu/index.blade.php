@extends('frondend.app')
@section('content')
    <style>
        html {
            scroll-behavior: smooth;
        }

        .service-section {
            scroll-margin-top: 120px;
            /* adjust based on navbar height */
        }
    </style>
    <div class="top-space-15"></div>
    <section class="tj-page-header section-gap-x hospital-icu" data-bg-image="{{ asset($banner->image) }}">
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

        @include('frondend.partials.countup-items', ['countups' => $countups])
        <!-- <div class="page-header-overlay" data-bg-image="assets/images/shape/pheader-overlay.webp"></div> -->
    </section>

    {{-- Legacy static ICU tabs and accreditations are retained only as an inactive reference. --}}
    {{--
    <!-- ICU Tabs Section -->
    <section class="icu-tabs-section">
        <div class="icu-tabs-container">

            <!-- Left Side: Tabs -->
            <div class="icu-tabs-list" role="tablist" aria-label="ICU departments">

                <button type="button" class="icu-tab active" id="icu-tab-0" role="tab" aria-selected="true"
                    aria-controls="icu-panel" data-index="0">
                    Adult ICU
                </button>

                <button type="button" class="icu-tab" id="icu-tab-1" role="tab" aria-selected="false"
                    aria-controls="icu-panel" data-index="1">
                    Cardiac Intensive Care Unit (CICU)
                </button>

                <button type="button" class="icu-tab" id="icu-tab-2" role="tab" aria-selected="false"
                    aria-controls="icu-panel" data-index="2">
                    ECMO for Adults
                </button>

                <button type="button" class="icu-tab" id="icu-tab-3" role="tab" aria-selected="false"
                    aria-controls="icu-panel" data-index="3">
                    Ecmo in PICU
                </button>

                <button type="button" class="icu-tab" id="icu-tab-4" role="tab" aria-selected="false"
                    aria-controls="icu-panel" data-index="4">
                    Oncology ICU
                </button>

                <button type="button" class="icu-tab" id="icu-tab-5" role="tab" aria-selected="false"
                    aria-controls="icu-panel" data-index="5">
                    Pediatric ICU - Surgical Medical
                </button>

                <button type="button" class="icu-tab" id="icu-tab-6" role="tab" aria-selected="false"
                    aria-controls="icu-panel" data-index="6">
                    Surgical ICU
                </button>

            </div>

            <!-- Right Side: Tab Content -->
            <div class="icu-tab-content" id="icu-panel" role="tabpanel" aria-labelledby="icu-tab-0" tabindex="0">

                <div class="icu-content-heading">
                    <h2 id="icu-title">Adult ICU</h2>
                    <span class="icu-bed-count" id="icu-beds">30 BEDS</span>
                </div>

                <h3 id="icu-subtitle">Adult Intensive Care Unit (ICU)</h3>

                <p class="icu-description" id="icu-description">
                    Advanced critical care for adult patients with life-threatening
                    illnesses, multi-organ failure, or complex medical conditions.
                </p>

                <h4>Key Features:</h4>

                <ul class="icu-features" id="icu-features">
                    <li>24/7 advanced hemodynamic monitoring</li>
                    <li>Mechanical ventilation &amp; respiratory support</li>
                    <li>Dedicated critical care specialists &amp; 1:1 nursing</li>
                </ul>

            </div>
        </div>
    </section>



    <!-- Accreditations & Certifications Section Start -->
    <section class="accreditations-section">
        <div class="container">
            <div class="accreditations-wrapper">

                <!-- Left Content -->
                <div class="accreditations-intro">
                    <h2>Accreditations &amp; Certifications</h2>
                    <p>
                        KPU Hospital proudly holds prestigious accreditations
                        that affirm our adherence to national and international
                        healthcare standards.
                    </p>
                </div>

                <!-- Right Accreditation Cards -->
                <div class="accreditations-grid">

                    <!-- Card 1 -->
                    <div class="accreditation-card teal-card">
                        <div class="accreditation-icon">
                            <svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M24 4L29 7L35 7L37 13L42 17L40 23L42 29L37 33L35 39L29 39L24 44L19 39L13 39L11 33L6 29L8 23L6 17L11 13L13 7L19 7L24 4Z"
                                    stroke="currentColor" stroke-width="1.6" stroke-linejoin="round" />
                                <circle cx="24" cy="22" r="10" stroke="currentColor" stroke-width="1.6" />
                                <path d="M18 22L22 26L30 18" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M18 34L16 44L24 40L32 44L30 34" stroke="currentColor" stroke-width="1.6"
                                    stroke-linejoin="round" />
                            </svg>
                        </div>

                        <h3>Joint Commission<br>International (JCI)</h3>
                        <p>
                            Global leader in healthcare quality
                            and patient safety.
                        </p>
                    </div>

                    <!-- Card 2 -->
                    <div class="accreditation-card navy-card">
                        <div class="accreditation-icon">
                            <svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M24 5L43 13L38 32L24 43L10 32L5 13L24 5Z" stroke="currentColor"
                                    stroke-width="1.6" stroke-linejoin="round" />
                                <path d="M5 13H43M10 32H38M24 5L17 13L24 43L31 13L24 5Z" stroke="currentColor"
                                    stroke-width="1.3" stroke-linejoin="round" />
                                <path d="M17 13L24 21L31 13" stroke="currentColor" stroke-width="1.3" />
                            </svg>
                        </div>

                        <h3>Magnet Recognition<br>Program</h3>
                        <p>
                            Recognizes healthcare organizations for quality
                            patient care, nursing excellence and innovations in
                            professional nursing practice.
                        </p>
                    </div>

                    <!-- Card 3 -->
                    <div class="accreditation-card navy-card">
                        <div class="accreditation-icon">
                            <svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <circle cx="24" cy="24" r="19" stroke="currentColor" stroke-width="1.6" />
                                <circle cx="24" cy="24" r="15" stroke="currentColor" stroke-width="1.2" />
                                <path d="M18 14H30V34H18V14Z" stroke="currentColor" stroke-width="1.5" />
                                <path d="M21 14V10H27V14M21 19H27M21 23H27M21 27H27" stroke="currentColor"
                                    stroke-width="1.3" stroke-linecap="round" />
                                <path d="M22 31L24 33L28 28" stroke="currentColor" stroke-width="1.5"
                                    stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </div>

                        <h3>ISO 9001:2015<br>Certification</h3>
                        <p>
                            International standard for quality
                            management systems.
                        </p>
                    </div>

                    <!-- Card 4 -->
                    <div class="accreditation-card teal-card">
                        <div class="accreditation-icon">
                            <svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M24 5V22M15.5 13.5H32.5" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" />
                                <path d="M5 28C10 23 16 23 22 28L24 30L26 28C32 23 38 23 43 28L24 43L5 28Z"
                                    stroke="currentColor" stroke-width="1.6" stroke-linejoin="round" />
                                <path d="M11 33L17 29L24 35L31 29L37 33" stroke="currentColor" stroke-width="1.3"
                                    stroke-linejoin="round" />
                            </svg>
                        </div>

                        <h3>Healthcare Facilities<br>Accreditation Program (HFAP)</h3>
                        <p>
                            Accredits hospitals that meet standards for patient
                            quality and safety.
                        </p>
                    </div>

                </div>
            </div>
        </div>
    </section>
    <!-- Accreditations & Certifications Section End -->
    --}}

    @if ($tabs->isNotEmpty())
        @php
            $activeTab = $tabs->first();
        @endphp
        <section class="icu-tabs-section">
            <div class="icu-tabs-container">
                <div class="icu-tabs-list" role="tablist" aria-label="ICU departments">
                    @foreach ($tabs as $index => $tab)
                        <button type="button" class="icu-tab {{ $index === 0 ? 'active' : '' }}"
                            id="icu-tab-{{ $tab->id }}" role="tab"
                            aria-selected="{{ $index === 0 ? 'true' : 'false' }}" aria-controls="icu-panel"
                            data-index="{{ $index }}">
                            {{ $tab->heading }}
                        </button>
                    @endforeach
                </div>

                <div class="icu-tab-content" id="icu-panel" role="tabpanel"
                    aria-labelledby="icu-tab-{{ $activeTab->id }}" tabindex="0">
                    <div class="icu-content-heading justify-content-end"
                        @if (trim((string) $activeTab->bed_count) === '') style="display: none" @endif>
                        <span class="icu-bed-count" id="icu-beds">{{ $activeTab->bed_count }}</span>
                    </div>
                    <div id="icu-tab-body">{!! $activeTab->content !!}</div>
                </div>
            </div>
        </section>
    @endif

    @if ($accreditation && $accreditation->items->isNotEmpty())
        <section class="accreditations-section">
            <div class="container">
                <div class="accreditations-wrapper">
                    <div class="accreditations-intro">
                        <h2>{{ $accreditation->title }}</h2>
                        <p>{{ $accreditation->description }}</p>
                    </div>

                    <div class="accreditations-grid">
                        @foreach ($accreditation->items as $item)
                            <div class="accreditation-card {{ $item->card_theme }}">
                                <div class="accreditation-icon">
                                    @if (!empty($item->icon))<img src="{{ asset($item->icon) }}" alt="{{ $item->title }}" width="32" height="32"
                                        style="object-fit:contain;">@endif
                                </div>
                                <h3>{{ $item->title }}</h3>
                                <p>{{ $item->description }}</p>
                            </div>
                        @endforeach
                    </div>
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
    </script>

    {{-- Legacy static tab interaction is inactive. --}}
    {{--
    <!-- Tab Content and Interaction -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const icuData = [{
                    title: 'Adult ICU',
                    subtitle: 'Adult Intensive Care Unit (ICU)',
                    beds: '30 BEDS',
                    description: 'Advanced critical care for adult patients with life-threatening illnesses, multi-organ failure, or complex medical conditions.',
                    features: [
                        '24/7 advanced hemodynamic monitoring',
                        'Mechanical ventilation & respiratory support',
                        'Dedicated critical care specialists & 1:1 nursing'
                    ]
                },
                {
                    title: 'Cardiac Intensive Care Unit (CICU)',
                    subtitle: 'Cardiac Intensive Care Unit',
                    beds: '20 BEDS',
                    description: 'Specialized intensive care for patients with serious heart conditions requiring continuous cardiac monitoring and treatment.',
                    features: [
                        'Continuous cardiac monitoring',
                        'Advanced cardiac life support',
                        'Specialist cardiac care and nursing'
                    ]
                },
                {
                    title: 'ECMO for Adults',
                    subtitle: 'Extracorporeal Membrane Oxygenation',
                    beds: '10 BEDS',
                    description: 'Advanced life-support care for critically ill adults who require temporary support for heart or lung function.',
                    features: [
                        'Advanced ECMO support',
                        'Continuous heart and lung monitoring',
                        'Specialist critical care team'
                    ]
                },
                {
                    title: 'Ecmo in PICU',
                    subtitle: 'Pediatric ECMO Care',
                    beds: '10 BEDS',
                    description: 'Specialized life-support services for critically ill children who need advanced heart or lung support.',
                    features: [
                        'Pediatric ECMO monitoring',
                        'Specialized pediatric intensive care',
                        'Dedicated pediatric care team'
                    ]
                },
                {
                    title: 'Oncology ICU',
                    subtitle: 'Oncology Intensive Care Unit',
                    beds: '15 BEDS',
                    description: 'Comprehensive critical care for cancer patients experiencing serious complications during treatment.',
                    features: [
                        'Continuous monitoring and stabilization',
                        'Coordinated oncology specialist care',
                        'Infection prevention and supportive care'
                    ]
                },
                {
                    title: 'Pediatric ICU - Surgical Medical',
                    subtitle: 'Pediatric Surgical and Medical ICU',
                    beds: '20 BEDS',
                    description: 'Specialized critical care for children requiring intensive medical treatment or close monitoring after surgery.',
                    features: [
                        'Continuous pediatric monitoring',
                        'Post-operative recovery support',
                        'Specialized pediatric nursing'
                    ]
                },
                {
                    title: 'Surgical ICU',
                    subtitle: 'Surgical Intensive Care Unit',
                    beds: '20 BEDS',
                    description: 'Intensive monitoring and recovery care for patients before and after complex surgical procedures.',
                    features: [
                        'Post-surgical critical care',
                        'Pain management and recovery monitoring',
                        'Specialist surgical care team'
                    ]
                }
            ];

            const tabs = document.querySelectorAll('.icu-tab');
            const panel = document.getElementById('icu-panel');
            const title = document.getElementById('icu-title');
            const subtitle = document.getElementById('icu-subtitle');
            const beds = document.getElementById('icu-beds');
            const description = document.getElementById('icu-description');
            const features = document.getElementById('icu-features');

            function activateTab(index, moveFocus) {
                const item = icuData[index];
                if (!item) return;

                tabs.forEach(function(tab, i) {
                    const isActive = i === index;
                    tab.classList.toggle('active', isActive);
                    tab.setAttribute('aria-selected', String(isActive));
                    tab.setAttribute('tabindex', isActive ? '0' : '-1');
                });

                title.textContent = item.title;
                subtitle.textContent = item.subtitle;
                beds.textContent = item.beds;
                description.textContent = item.description;

                features.replaceChildren();

                item.features.forEach(function(feature) {
                    const li = document.createElement('li');
                    li.textContent = feature;
                    features.appendChild(li);
                });

                panel.setAttribute('aria-labelledby', 'icu-tab-' + index);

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
    --}}

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const icuData = @json($tabData);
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
