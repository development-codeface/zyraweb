<link rel="stylesheet" href="{{ asset('assets/css/home-speciality-search.css') }}">
<div id="home-speciality-search" class="kpu-home-speciality-search" hidden>
    <label for="home-speciality-query" class="visually-hidden">Search departments</label>
    <input id="home-speciality-query" class="kpu-home-speciality-search__input" type="search"
        placeholder="Search departments..." autocomplete="off" aria-controls="home-speciality-results">
    <ul id="home-speciality-results" class="kpu-home-speciality-search__results" aria-label="Departments">
        @foreach ($departmentSpecialityUrls as $departmentName => $departmentUrl)
            <li><a href="{{ $departmentUrl }}">{{ $departmentName }}</a></li>
        @endforeach
    </ul>
    <p class="kpu-home-speciality-search__empty" role="status" hidden>No departments found.</p>
</div>
<script src="{{ asset('assets/js/home-speciality-search.js') }}" defer></script>
