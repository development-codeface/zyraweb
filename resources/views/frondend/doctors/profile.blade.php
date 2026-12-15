@extends('frondend.app')

@section('content')
    <link rel="stylesheet" href="{{ asset('css/profile.css') }}">

    @php
        $departmentNames = $doctor->doctorDepartments
            ->map(fn ($row) => $row->department?->name)
            ->filter()
            ->values();
    @endphp

    <section class="kpu-doctor-profile">
        <div class="container">
            <div class="kpu-doctor-profile__crumb">
                <a href="{{ route('doctors.index') }}">Doctors</a>
                <span>/</span>
                <span>{{ $doctor->name }}</span>
            </div>

            <div class="kpu-doctor-profile__layout">
                <aside class="kpu-doctor-profile__portrait-card">
                    <div class="kpu-doctor-profile__portrait">
                        <img src="{{ asset($doctor->image) }}" alt="{{ $doctor->name }}">
                    </div>
                    @if ($departmentNames->isNotEmpty())
                        <div class="kpu-doctor-profile__specialty-list">
                            @foreach ($departmentNames as $departmentName)
                                <span>{{ $departmentName }}</span>
                            @endforeach
                        </div>
                    @endif
                </aside>

                <article class="kpu-doctor-profile__content">
                    <span class="kpu-doctor-profile__eyebrow">Meet your doctor</span>
                    <h1>{{ $doctor->name }}</h1>
                    @if (filled($doctor->designation))
                        <p class="kpu-doctor-profile__designation">{{ $doctor->designation }}</p>
                    @endif

                    <div class="kpu-doctor-profile__rule"></div>

                    @if (filled($doctor->description))
                        <div class="kpu-doctor-profile__about">
                            <h2>About {{ $doctor->name }}</h2>
                            <p>{!! nl2br(e($doctor->description)) !!}</p>
                        </div>
                    @endif

                    @if (filled($doctor->expertise) || filled($doctor->phone) || filled($doctor->email) || filled($doctor->languages))
                        <div class="kpu-doctor-profile__details">
                            @if (filled($doctor->expertise))
                                <div class="kpu-doctor-profile__detail-card kpu-doctor-profile__detail-card--wide">
                                    <span class="kpu-doctor-profile__detail-label">Area of Expertise</span>
                                    <p>{{ $doctor->expertise }}</p>
                                </div>
                            @endif

                            @if (filled($doctor->phone))
                                <div class="kpu-doctor-profile__detail-card">
                                    <span class="kpu-doctor-profile__detail-label">Phone Number</span>
                                    <a href="tel:{{ $doctor->phone }}">{{ $doctor->phone }}</a>
                                </div>
                            @endif

                            @if (filled($doctor->email))
                                <div class="kpu-doctor-profile__detail-card">
                                    <span class="kpu-doctor-profile__detail-label">Email Address</span>
                                    <a href="mailto:{{ $doctor->email }}">{{ $doctor->email }}</a>
                                </div>
                            @endif

                            @if (filled($doctor->languages))
                                <div class="kpu-doctor-profile__detail-card">
                                    <span class="kpu-doctor-profile__detail-label">Languages</span>
                                    <p>{{ $doctor->languages }}</p>
                                </div>
                            @endif
                        </div>
                    @endif
                </article>
            </div>
        </div>
    </section>
@endsection
