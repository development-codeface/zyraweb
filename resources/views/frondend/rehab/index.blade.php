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

{{-- Legacy static Rehab tabs and technology cards are retained only as an inactive reference. --}}
{{--
    <!-- ============================
     SECTION 1: REHABILITATION TABS
============================= -->
<section class="rehab-section">
    <div class="container">

        <div class="rehab-heading">
            <h2>Comprehensive Physical &amp; Neurological Rehabilitation</h2>
            <p>
                Personalized, multi-disciplinary therapy programs designed to help patients regain
                <br class="desktop-break">
                mobility, strength, independence, and quality of life.
            </p>
        </div>

        <div class="rehab-content">

            <!-- LEFT: Rehabilitation Tabs -->
            <div class="rehab-tabs">
                <button class="rehab-tab active" data-tab="neuro">
                    Neuro Rehabilitation Unit
                </button>
                <button class="rehab-tab" data-tab="cardiac">
                    Cardiac Rehabilitation
                </button>
                <button class="rehab-tab" data-tab="orthopedic">
                    Orthopedic &amp; Post-Surgical Rehab
                </button>
                <button class="rehab-tab" data-tab="pediatric">
                    Pediatric Rehabilitation
                </button>
                <button class="rehab-tab" data-tab="pulmonary">
                    Pulmonary Rehabilitation
                </button>
                <button class="rehab-tab" data-tab="pain">
                    Pain Management &amp; Ergonomics
                </button>
            </div>

            <!-- RIGHT: Tab Content -->
            <div class="rehab-details">

                <div class="rehab-panel active" id="neuro">
                    <h3>Neuro Rehabilitation Unit</h3>
                    <p>
                        Specialized care for patients recovering from stroke, spinal cord injuries,
                        brain trauma, and neuromuscular disorders.
                    </p>

                    <h4>Key Features:</h4>
                    <ul>
                        <li>Gait training &amp; advanced robotic mobility assistance</li>
                        <li>Occupational &amp; speech therapy integration</li>
                        <li>Cognitive &amp; sensory rehabilitation</li>
                        <li>Dedicated physical therapists &amp; physiatrists</li>
                        <li>24/7 advanced hemodynamic monitoring</li>
                        <li>Mechanical ventilation &amp; respiratory support</li>
                        <li>Dedicated critical care specialists &amp; 1:1 nursing</li>
                    </ul>
                </div>

                <div class="rehab-panel" id="cardiac">
                    <h3>Cardiac Rehabilitation</h3>
                    <p>
                        Personalized rehabilitation programs designed to improve heart health,
                        physical endurance, and overall cardiovascular wellness.
                    </p>
                    <h4>Key Features:</h4>
                    <ul>
                        <li>Supervised cardiovascular exercise programs</li>
                        <li>Heart rate and vital sign monitoring</li>
                        <li>Progressive strength and endurance training</li>
                        <li>Education on heart-healthy lifestyle habits</li>
                        <li>Personalized recovery and activity plans</li>
                    </ul>
                </div>

                <div class="rehab-panel" id="orthopedic">
                    <h3>Orthopedic &amp; Post-Surgical Rehab</h3>
                    <p>
                        Structured rehabilitation to restore mobility, flexibility, and strength
                        after orthopedic injuries and surgical procedures.
                    </p>
                    <h4>Key Features:</h4>
                    <ul>
                        <li>Joint replacement rehabilitation</li>
                        <li>Post-operative mobility training</li>
                        <li>Strength and flexibility exercises</li>
                        <li>Balance and coordination training</li>
                        <li>Individualized physiotherapy plans</li>
                    </ul>
                </div>

                <div class="rehab-panel" id="pediatric">
                    <h3>Pediatric Rehabilitation</h3>
                    <p>
                        Child-focused rehabilitation that supports developmental milestones,
                        movement, coordination, and independence.
                    </p>
                    <h4>Key Features:</h4>
                    <ul>
                        <li>Developmental and motor skills training</li>
                        <li>Play-based physiotherapy</li>
                        <li>Balance and coordination exercises</li>
                        <li>Functional movement activities</li>
                        <li>Family-centered rehabilitation plans</li>
                    </ul>
                </div>

                <div class="rehab-panel" id="pulmonary">
                    <h3>Pulmonary Rehabilitation</h3>
                    <p>
                        Comprehensive respiratory rehabilitation to improve breathing efficiency,
                        exercise tolerance, and daily activity performance.
                    </p>
                    <h4>Key Features:</h4>
                    <ul>
                        <li>Breathing techniques and exercises</li>
                        <li>Respiratory muscle training</li>
                        <li>Monitored endurance exercises</li>
                        <li>Energy conservation education</li>
                        <li>Personalized respiratory recovery plans</li>
                    </ul>
                </div>

                <div class="rehab-panel" id="pain">
                    <h3>Pain Management &amp; Ergonomics</h3>
                    <p>
                        Individualized care to manage pain, improve posture, and help patients
                        return to everyday activities comfortably.
                    </p>
                    <h4>Key Features:</h4>
                    <ul>
                        <li>Posture and ergonomic assessments</li>
                        <li>Therapeutic exercise programs</li>
                        <li>Mobility and flexibility training</li>
                        <li>Functional movement correction</li>
                        <li>Personalized pain management strategies</li>
                    </ul>
                </div>

            </div>
        </div>
    </div>
</section>


<!-- ============================
     SECTION 2: REHABILITATION TECHNOLOGY
============================= -->
<section class="rehab-tech-section">
    <div class="container">

        <div class="rehab-heading">
            <h2>Cutting-Edge Rehabilitation Technology</h2>
            <p>
                Our rehabilitation suites feature advanced therapeutic technology, enabling our specialists
                <br class="desktop-break">
                to deliver precise, evidence-based recovery programs.
            </p>
        </div>

        <div class="rehab-tech-grid">

            <div class="rehab-tech-card">
                <h3>Robotic Gait Trainer</h3>
                <p>
                    Computer-assisted bodyweight support for walking retraining and neurological recovery.
                </p>
            </div>

            <div class="rehab-tech-card">
                <h3>Virtual Reality Therapy</h3>
                <p>
                    Immersive motor skill and balance exercises for stroke and brain injury patients.
                </p>
            </div>

            <div class="rehab-tech-card">
                <h3>Hydrotherapy Suite</h3>
                <p>
                    Temperature-controlled aquatic therapy for low-impact joint mobilization and pain management.
                </p>
            </div>

            <div class="rehab-tech-card">
                <h3>EMG Biofeedback</h3>
                <p>
                    Real-time muscle activation monitoring to re-educate targeted muscle groups.
                </p>
            </div>

            <div class="rehab-tech-card">
                <h3>Electrotherapy &amp; Ultrasound</h3>
                <p>
                    Advanced modal therapies for pain relief, swelling reduction, and tissue healing.
                </p>
            </div>

            <div class="rehab-tech-card">
                <h3>Occupational ADL Suite</h3>
                <p>
                    Simulated home environment for daily living activities retraining.
                </p>
            </div>

        </div>

    </div>
</section>
--}}

@if ($tabSection && $tabs->isNotEmpty())
<section class="rehab-section">
    <div class="container">
        <div class="rehab-heading">
            <h2>{{ $tabSection->title }}</h2>
            <p>{!! nl2br(e($tabSection->description)) !!}</p>
        </div>

        <div class="rehab-content">
            <div class="rehab-tabs">
                @foreach ($tabs as $index => $tab)
                    <button class="rehab-tab {{ $index === 0 ? 'active' : '' }}" data-tab="rehab-panel-{{ $tab->id }}">
                        {{ $tab->heading }}
                    </button>
                @endforeach
            </div>

            <div class="rehab-details">
                @foreach ($tabs as $index => $tab)
                    <div class="rehab-panel {{ $index === 0 ? 'active' : '' }}" id="rehab-panel-{{ $tab->id }}">
                        {!! $tab->content !!}
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endif

@if ($operation && $operation->items->isNotEmpty())
<section class="rehab-tech-section">
    <div class="container">
        <div class="rehab-heading">
            <h2>{{ $operation->title }}</h2>
            <p>{!! nl2br(e($operation->description)) !!}</p>
        </div>

        <div class="rehab-tech-grid">
            @foreach ($operation->items as $item)
                <div class="rehab-tech-card">
                    <h3>{{ $item->title }}</h3>
                    <p>{!! nl2br(e($item->description)) !!}</p>
                </div>
            @endforeach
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
	
	<script>
/* ============================
   REHABILITATION TAB FUNCTION
============================= */
document.querySelectorAll(".rehab-section").forEach(function (section) {

    const tabs = section.querySelectorAll(".rehab-tab");
    const panels = section.querySelectorAll(".rehab-panel");

    tabs.forEach(function (tab) {
        tab.addEventListener("click", function () {

            const targetId = tab.getAttribute("data-tab");
            const targetPanel = section.querySelector("#" + targetId);

            if (!targetPanel) return;

            tabs.forEach(function (item) {
                item.classList.remove("active");
                item.setAttribute("aria-selected", "false");
            });

            panels.forEach(function (panel) {
                panel.classList.remove("active");
            });

            tab.classList.add("active");
            tab.setAttribute("aria-selected", "true");
            targetPanel.classList.add("active");
        });
    });

    tabs.forEach(function (tab) {
        tab.setAttribute("role", "tab");
        tab.setAttribute(
            "aria-selected",
            tab.classList.contains("active") ? "true" : "false"
        );
    });

    panels.forEach(function (panel) {
        panel.setAttribute("role", "tabpanel");
    });
});
</script>
@endsection
