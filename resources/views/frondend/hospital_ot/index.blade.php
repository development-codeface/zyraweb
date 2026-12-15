@extends('frondend.app')
@section('content')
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
       

        <!-- <div class="page-header-overlay" data-bg-image="assets/images/shape/pheader-overlay.webp"></div> -->
    </section>

 
{{-- Legacy static Hospital OT operation and suites are retained only as an inactive reference. --}}
{{--
<!-- ================= OPERATION THEATRES OVERVIEW ================= -->
<section class="ot-overview-section">
    <div class="container">

        <div class="ot-overview-header">
            <h2>Advanced Modular Operation Theatres</h2>

            <p>
                State-of-the-art surgical suites equipped with ultra-clean
                airflow, real-time imaging, and robotic technology for
                maximum surgical precision and patient safety.
            </p>
        </div>

        <div class="ot-statistics">

            <div class="ot-stat-card">
                <h3>12+</h3>
                <p>Modular Operation<br>Theatres</p>
            </div>

            <div class="ot-stat-card">
                <h3>Class 100</h3>
                <p>HEPA Laminar<br>Airflow</p>
            </div>

            <div class="ot-stat-card">
                <h3>24/7</h3>
                <p>Emergency Surgical<br>Readiness</p>
            </div>

            <div class="ot-stat-card">
                <h3>10,000+</h3>
                <p>Successful Complex<br>Surgeries</p>
            </div>

        </div>
    </div>
</section>


<!-- ================= SPECIALITY OT SUITES ================= -->
<section class="speciality-ot-section">
    <div class="container">

        <h2 class="speciality-ot-main-title">
            Speciality OT Suites
        </h2>

        <div class="speciality-ot-layout">

            <!-- LEFT: SUITE TABS -->
            <div class="ot-tabs" role="tablist"
                 aria-label="Speciality operation theatre suites">

                <button type="button"
                        class="ot-tab active"
                        role="tab"
                        id="ot-tab-0"
                        aria-selected="true"
                        aria-controls="ot-panel"
                        data-index="0">
                    Neuro Surgery OT
                </button>

                <button type="button"
                        class="ot-tab"
                        role="tab"
                        id="ot-tab-1"
                        aria-selected="false"
                        aria-controls="ot-panel"
                        data-index="1">
                    Cardiac Surgical Suite (CTOT)
                </button>

                <button type="button"
                        class="ot-tab"
                        role="tab"
                        id="ot-tab-2"
                        aria-selected="false"
                        aria-controls="ot-panel"
                        data-index="2">
                    Orthopedic &amp; Post-Surgical Rehab
                </button>

                <button type="button"
                        class="ot-tab"
                        role="tab"
                        id="ot-tab-3"
                        aria-selected="false"
                        aria-controls="ot-panel"
                        data-index="3">
                    Robotic Surgery Suite
                </button>

                <button type="button"
                        class="ot-tab"
                        role="tab"
                        id="ot-tab-4"
                        aria-selected="false"
                        aria-controls="ot-panel"
                        data-index="4">
                    Orthopedic &amp; Joint Replacement OT
                </button>

                <button type="button"
                        class="ot-tab"
                        role="tab"
                        id="ot-tab-5"
                        aria-selected="false"
                        aria-controls="ot-panel"
                        data-index="5">
                    Minimally Invasive / Laparoscopy OT
                </button>

            </div>


            <!-- RIGHT: TAB CONTENT -->
            <div class="ot-tab-content"
                 id="ot-panel"
                 role="tabpanel"
                 aria-labelledby="ot-tab-0"
                 tabindex="0">

                <h3 id="ot-suite-title">
                    Dedicated Neuro Surgery Suite
                </h3>

                <p id="ot-suite-description">
                    Designed for complex cranial and spinal procedures,
                    featuring integrated intraoperative imaging and
                    precision navigation systems.
                </p>

                <h4>Key Specs:</h4>

                <ul class="ot-spec-list" id="ot-suite-specs">
                    <li>Intraoperative MRI &amp; CT Integration</li>
                    <li>High-definition Neuro-Navigation Systems</li>
                    <li>Integrated Surgical Microscopes</li>
                    <li>Zero-shadow LED surgical lighting</li>
                    <li>24/7 advanced hemodynamic monitoring</li>
                    <li>Mechanical ventilation &amp; respiratory support</li>
                    <li>Dedicated critical care specialists &amp; 1:1 nursing</li>
                </ul>

            </div>

        </div>
    </div>
</section>
--}}

@if ($operation && $operation->stats->isNotEmpty())
<section class="ot-overview-section">
    <div class="container">
        <div class="ot-overview-header">
            <h2>{{ $operation->title }}</h2>
            <p>{{ $operation->description }}</p>
        </div>

        <div class="ot-statistics">
            @foreach ($operation->stats as $stat)
                <div class="ot-stat-card">
                    <h3>{{ $stat->value }}</h3>
                    <p>{!! nl2br(e($stat->label)) !!}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

@if ($tabSection && $tabs->isNotEmpty())
<section class="speciality-ot-section">
    <div class="container">
        <h2 class="speciality-ot-main-title">{{ $tabSection->title }}</h2>

        <div class="speciality-ot-layout">
            <div class="ot-tabs" role="tablist" aria-label="Speciality operation theatre suites">
                @foreach ($tabs as $index => $tab)
                    <button type="button" class="ot-tab {{ $index === 0 ? 'active' : '' }}" role="tab"
                        id="ot-tab-{{ $tab->id }}" aria-selected="{{ $index === 0 ? 'true' : 'false' }}"
                        aria-controls="ot-panel" data-index="{{ $index }}">
                        {{ $tab->heading }}
                    </button>
                @endforeach
            </div>

            @php
                $activeTab = $tabs->first();
            @endphp
            <div class="ot-tab-content" id="ot-panel" role="tabpanel"
                aria-labelledby="ot-tab-{{ $activeTab->id }}" tabindex="0">
                {!! $activeTab->content !!}
            </div>
        </div>
    </div>
</section>
@endif

{{-- Legacy static tab interaction is inactive. --}}
{{--
<script>
document.addEventListener('DOMContentLoaded', function () {
    const suites = [
        {
            title: 'Dedicated Neuro Surgery Suite',
            description: 'Designed for complex cranial and spinal procedures, featuring integrated intraoperative imaging and precision navigation systems.',
            specs: [
                'Intraoperative MRI & CT Integration',
                'High-definition Neuro-Navigation Systems',
                'Integrated Surgical Microscopes',
                'Zero-shadow LED surgical lighting',
                '24/7 advanced hemodynamic monitoring',
                'Mechanical ventilation & respiratory support',
                'Dedicated critical care specialists & 1:1 nursing'
            ]
        },
        {
            title: 'Cardiac Surgical Suite',
            description: 'Specialized surgical facilities for complex cardiac procedures, with advanced monitoring and dedicated cardiac surgery support.',
            specs: [
                'Advanced cardiac monitoring systems',
                'Cardiopulmonary bypass support',
                'Integrated cardiac imaging',
                'Advanced anesthesia workstations',
                'Specialized cardiac surgical equipment'
            ]
        },
        {
            title: 'Orthopedic & Post-Surgical Rehab',
            description: 'Specialized surgical and recovery facilities designed to support orthopedic procedures and post-surgical rehabilitation.',
            specs: [
                'Advanced orthopedic surgical equipment',
                'Joint reconstruction support',
                'Dedicated post-operative monitoring',
                'Integrated rehabilitation planning',
                'Specialist orthopedic care'
            ]
        },
        {
            title: 'Robotic Surgery Suite',
            description: 'Modern operating facilities designed to support precision-assisted procedures using advanced surgical technology.',
            specs: [
                'Robotic-assisted surgical systems',
                'High-definition surgical visualization',
                'Precision instrument integration',
                'Advanced patient monitoring',
                'Specialist surgical team support'
            ]
        },
        {
            title: 'Orthopedic & Joint Replacement OT',
            description: 'Dedicated facilities for joint replacement and orthopedic procedures, focused on precision, safety, and recovery.',
            specs: [
                'Joint replacement instrumentation',
                'Advanced orthopedic imaging support',
                'Sterile modular operating environment',
                'Post-operative monitoring',
                'Dedicated orthopedic specialists'
            ]
        },
        {
            title: 'Minimally Invasive / Laparoscopy OT',
            description: 'Specialized operating facilities for minimally invasive procedures using advanced visualization and laparoscopic equipment.',
            specs: [
                'High-definition laparoscopic imaging',
                'Advanced endoscopic equipment',
                'Precision surgical instruments',
                'Integrated patient monitoring',
                'Dedicated minimally invasive surgery team'
            ]
        }
    ];

    const tabs = document.querySelectorAll('.ot-tab');
    const panel = document.getElementById('ot-panel');

    if (!tabs.length || !panel) return;

    const title = document.getElementById('ot-suite-title');
    const description = document.getElementById('ot-suite-description');
    const specs = document.getElementById('ot-suite-specs');

    function activateTab(index, moveFocus) {
        const suite = suites[index];
        if (!suite) return;

        tabs.forEach((tab, i) => {
            const active = i === index;
            tab.classList.toggle('active', active);
            tab.setAttribute('aria-selected', String(active));
            tab.setAttribute('tabindex', active ? '0' : '-1');
        });

        title.textContent = suite.title;
        description.textContent = suite.description;

        specs.replaceChildren();

        suite.specs.forEach(function (item) {
            const li = document.createElement('li');
            li.textContent = item;
            specs.appendChild(li);
        });

        panel.setAttribute('aria-labelledby', 'ot-tab-' + index);

        if (moveFocus) {
            tabs[index].focus();
        }
    }

    tabs.forEach((tab, index) => {
        tab.addEventListener('click', function () {
            activateTab(index, false);
        });

        tab.addEventListener('keydown', function (event) {
            let nextIndex = index;

            if (event.key === 'ArrowDown' || event.key === 'ArrowRight') {
                nextIndex = (index + 1) % tabs.length;
            } else if (
                event.key === 'ArrowUp' ||
                event.key === 'ArrowLeft'
            ) {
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
document.addEventListener('DOMContentLoaded', function () {
    const suites = @json($tabData);
    const tabs = document.querySelectorAll('.ot-tab');
    const panel = document.getElementById('ot-panel');
    const body = panel;

    if (!tabs.length || !panel || !body) return;

    function renderOtTabContent(content) {
        body.innerHTML = content;

        body.querySelectorAll('h1, h2').forEach(function(heading) {
            const subheading = document.createElement('h3');
            subheading.innerHTML = heading.innerHTML;

            Array.from(heading.attributes).forEach(function(attribute) {
                subheading.setAttribute(attribute.name, attribute.value);
            });

            heading.replaceWith(subheading);
        });

        body.querySelectorAll('ul').forEach(function(list) {
            list.classList.add('ot-spec-list');
        });
    }

    function activateTab(index, moveFocus) {
        const suite = suites[index];
        if (!suite) return;

        tabs.forEach(function(tab, tabIndex) {
            const active = tabIndex === index;
            tab.classList.toggle('active', active);
            tab.setAttribute('aria-selected', String(active));
            tab.setAttribute('tabindex', active ? '0' : '-1');
        });

        renderOtTabContent(suite.content);
        panel.setAttribute('aria-labelledby', 'ot-tab-' + suite.id);

        if (moveFocus) {
            tabs[index].focus();
        }
    }

    tabs.forEach(function(tab, index) {
        tab.addEventListener('click', function () {
            activateTab(index, false);
        });

        tab.addEventListener('keydown', function (event) {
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
@endsection
