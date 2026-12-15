@extends('layouts.admin')
@section('content')
    <style>
        .image-box { width: 180px; height: 220px; border: 1px dashed #c7c7c7; cursor: pointer; position: relative; background: #fafafa; display: flex; align-items: center; justify-content: center; border-radius: 6px; }
        .triangle-placeholder { width: 0; height: 0; border-left: 25px solid transparent; border-right: 25px solid transparent; border-bottom: 40px solid #b5b5b5; }
        .image-box img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; border-radius: 6px; }
        #aboutMenu { position: sticky; top: 20px; }
        .col-md-3 { align-self: flex-start; }
    </style>
    <div class="card">
        <div class="card-header">
            <p><i class="fi fi-br-edit mr_15_icc"></i>{{ trans('global.create') }} {{ trans('cruds.about.title_singular') }}</p>
        </div>
        <div class="card-body">
            @if (session('success'))
                <div id="pharmacySuccessAlert" class="alert alert-success fade show" role="alert">{{ session('success') }}</div>
            @endif
            <div class="row">
                <div class="col-md-3">
                    <div class="list-group" id="aboutMenu" role="tablist">
                        <a class="list-group-item list-group-item-action {{ $activeTab == 'bannerSection' ? 'active' : '' }}" data-bs-toggle="tab" href="#bannerSection" role="tab">Pharmacy 1</a>
                        <a class="list-group-item list-group-item-action {{ $activeTab == 'servicesSection' ? 'active' : '' }}" data-bs-toggle="tab" href="#servicesSection" role="tab">Pharmacy Services</a>
                        <a class="list-group-item list-group-item-action {{ $activeTab == 'chooseSection' ? 'active' : '' }}" data-bs-toggle="tab" href="#chooseSection" role="tab">Choose</a>
                    </div>
                </div>
                <div class="col-md-9">
                    <div class="tab-content">
                        <div class="tab-pane fade {{ $activeTab == 'bannerSection' ? 'show active' : '' }}" id="bannerSection" role="tabpanel">
                            <div class="row mt-4"><div class="col-md-12">
                                <h1 class="mb-3">Banner Section</h1><hr>
                                <form method="POST" action="{{ route('admin.pharmacy.banner.store') }}" enctype="multipart/form-data">
                                    <input type="hidden" name="active_tab" value="bannerSection">
                                    <input type="hidden" name="banner_id" value="{{ $edit_banner->id ?? '' }}">
                                    <input type="hidden" name="pages_id" value="{{ $id }}">
                                    @csrf
                                    <div class="row">
                                        <div class="col-md-6"><div class="form-group">
                                            <label class="required" for="title">{{ trans('cruds.Pharmacy.fields.title') }}</label>
                                            <input class="form-control {{ $errors->has('title') ? 'is-invalid' : '' }}" type="text" name="title" placeholder="Enter title" id="title" value="{{ old('title', $edit_banner->title ?? '') }}">
                                            @if ($errors->has('title'))<div class="invalid-feedback">{{ $errors->first('title') }}</div>@endif
                                            <span class="help-block">{{ trans('cruds.Pharmacy.fields.name_helper') }}</span>
                                        </div></div>
                                        <div class="col-md-6"><div class="form-group">
                                            <label class="required" for="button_text">{{ trans('cruds.Pharmacy.fields.button_text') }}</label>
                                            <input class="form-control {{ $errors->has('button_text') ? 'is-invalid' : '' }}" type="text" name="button_text" id="button_text" value="{{ old('button_text', $edit_banner->button_text ?? '') }}" placeholder="Enter button text">
                                            @if ($errors->has('button_text'))<div class="invalid-feedback">{{ $errors->first('button_text') }}</div>@endif
                                            <span class="help-block">{{ trans('cruds.about.fields.name_helper') }}</span>
                                        </div></div>
                                    </div>
                                    <div class="form-group">
                                        <label class="required">Image</label>
                                        <div class="image-box" onclick="document.getElementById('image').click();">
                                            @if (isset($edit_banner) && $edit_banner->image)
                                                <img src="{{ asset($edit_banner->image) }}" id="imagePreview" style="width:100%; display:block;">
                                            @else
                                                <div class="triangle-placeholder" id="trianglePlaceholder"></div><img id="imagePreview" style="display:none;">
                                            @endif
                                        </div>
                                        <input type="file" name="image" id="image" accept="image/*" class="d-none {{ $errors->has('image') ? 'is-invalid' : '' }}" onchange="previewImage(this)">
                                        @if ($errors->has('image'))<div class="invalid-feedback">{{ $errors->first('image') }}</div>@endif
                                    </div>
                                    <div class="form-group"><button class="btn btn-success min-w-200" type="submit">{{ trans('global.save') }}</button></div>
                                </form>
                            </div></div>
                        </div>

                        <div class="tab-pane fade {{ $activeTab == 'servicesSection' ? 'show active' : '' }}" id="servicesSection" role="tabpanel">
                            <div class="row mt-4"><div class="col-md-12">
                                <h1 class="mb-3">Pharmacy Services</h1><hr>
                                <form method="POST" action="{{ route('admin.pharmacy.services.store') }}">
                                    @csrf
                                    <input type="hidden" name="active_tab" value="servicesSection">
                                    <input type="hidden" name="pages_id" value="{{ $id }}">
                                    <div class="row">
                                        <div class="col-md-6"><div class="form-group">
                                            <label class="required">Section Title</label>
                                            <input type="text" name="title" value="{{ old('title', $serviceSection->title ?? '') }}" class="form-control @error('title') is-invalid @enderror" placeholder="Enter section title">
                                            @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div></div>
                                        <div class="col-md-6"><div class="form-group">
                                            <label class="required">Section Description</label>
                                            <textarea name="description" rows="3" class="form-control @error('description') is-invalid @enderror" placeholder="Enter section description">{{ old('description', $serviceSection->description ?? '') }}</textarea>
                                            @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div></div>
                                    </div>
                                    <div id="pharmacy-services-wrapper">
                                        @php
                                            $serviceRows = old('services', $serviceSection?->services->map(fn ($service) => ['id' => $service->id, 'icon' => $service->icon, 'title' => $service->title, 'description' => $service->description])->values()->all() ?? []);
                                            if (empty($serviceRows)) { $serviceRows = [['id' => '', 'icon' => '', 'title' => '', 'description' => '']]; }
                                        @endphp
                                        @foreach ($serviceRows as $index => $service)
                                            <div class="pharmacy-service-row feature-row border p-3 mb-3">
                                                <input type="hidden" name="services[{{ $index }}][id]" value="{{ $service['id'] ?? '' }}">
                                                <div class="row">
                                                    <div class="col-md-6"><div class="form-group">
                                                        <label class="required">Icon Class</label>
                                                        <input type="text" name="services[{{ $index }}][icon]" value="{{ $service['icon'] ?? '' }}" class="form-control @error("services.$index.icon") is-invalid @enderror" placeholder="Example: fa-solid fa-prescription-bottle-medical">
                                                        @error("services.$index.icon")<div class="invalid-feedback">{{ $message }}</div>@enderror
                                                    </div></div>
                                                    <div class="col-md-6"><div class="form-group">
                                                        <label class="required">Card Title</label>
                                                        <input type="text" name="services[{{ $index }}][title]" value="{{ $service['title'] ?? '' }}" class="form-control @error("services.$index.title") is-invalid @enderror" placeholder="Enter card title">
                                                        @error("services.$index.title")<div class="invalid-feedback">{{ $message }}</div>@enderror
                                                    </div></div>
                                                </div>
                                                <div class="form-group">
                                                    <label class="required">Card Description</label>
                                                    <textarea name="services[{{ $index }}][description]" rows="3" class="form-control @error("services.$index.description") is-invalid @enderror" placeholder="Enter card description">{{ $service['description'] ?? '' }}</textarea>
                                                    @error("services.$index.description")<div class="invalid-feedback">{{ $message }}</div>@enderror
                                                </div>
                                                <button type="button" class="btn btn-danger btn-sm remove-pharmacy-service">Remove</button>
                                            </div>
                                        @endforeach
                                    </div>
                                    <button type="button" id="addPharmacyService" class="btn btn-primary mb-3">+ Add Service</button>
                                    <div class="form-group"><button class="btn btn-success min-w-200" type="submit">{{ trans('global.save') }}</button></div>
                                </form>
                            </div></div>
                        </div>

                        <div class="tab-pane fade {{ $activeTab == 'chooseSection' ? 'show active' : '' }}" id="chooseSection" role="tabpanel">
                            <div class="row mt-4"><div class="col-md-12">
                                <h1 class="mb-3">Choose</h1><hr>
                                <form method="POST" action="{{ route('admin.pharmacy.choose.store') }}">
                                    @csrf
                                    <input type="hidden" name="active_tab" value="chooseSection">
                                    <input type="hidden" name="pages_id" value="{{ $id }}">
                                    <div class="row">
                                        <div class="col-md-6"><div class="form-group">
                                            <label class="required">Benefits Title</label>
                                            <input type="text" name="benefits_title" value="{{ old('benefits_title', $chooseSection->benefits_title ?? '') }}" class="form-control @error('benefits_title') is-invalid @enderror" placeholder="Enter benefits title">
                                            @error('benefits_title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div></div>
                                        <div class="col-md-6"><div class="form-group">
                                            <label class="required">Locations Title</label>
                                            <input type="text" name="locations_title" value="{{ old('locations_title', $chooseSection->locations_title ?? '') }}" class="form-control @error('locations_title') is-invalid @enderror" placeholder="Enter locations title">
                                            @error('locations_title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div></div>
                                    </div>
                                    <h5 class="mt-3">Benefits</h5>
                                    <div id="pharmacy-benefits-wrapper">
                                        @php
                                            $benefitRows = old('benefits', $chooseSection?->benefits->map(fn ($benefit) => ['id' => $benefit->id, 'label' => $benefit->label])->values()->all() ?? []);
                                            if (empty($benefitRows)) { $benefitRows = [['id' => '', 'label' => '']]; }
                                        @endphp
                                        @foreach ($benefitRows as $index => $benefit)
                                            <div class="pharmacy-benefit-row feature-row border p-3 mb-3">
                                                <input type="hidden" name="benefits[{{ $index }}][id]" value="{{ $benefit['id'] ?? '' }}">
                                                <div class="form-group">
                                                    <label class="required">Benefit</label>
                                                    <input type="text" name="benefits[{{ $index }}][label]" value="{{ $benefit['label'] ?? '' }}" class="form-control @error("benefits.$index.label") is-invalid @enderror" placeholder="Enter benefit">
                                                    @error("benefits.$index.label")<div class="invalid-feedback">{{ $message }}</div>@enderror
                                                </div>
                                                <button type="button" class="btn btn-danger btn-sm remove-pharmacy-benefit">Remove</button>
                                            </div>
                                        @endforeach
                                    </div>
                                    <button type="button" id="addPharmacyBenefit" class="btn btn-primary mb-3">+ Add Benefit</button>

                                    <h5 class="mt-3">Pharmacy Locations</h5>
                                    <div id="pharmacy-locations-wrapper">
                                        @php
                                            $locationRows = old('locations', $chooseSection?->locations->map(fn ($location) => ['id' => $location->id, 'title' => $location->title, 'hours' => $location->hours, 'description' => $location->description])->values()->all() ?? []);
                                            if (empty($locationRows)) { $locationRows = [['id' => '', 'title' => '', 'hours' => '', 'description' => '']]; }
                                        @endphp
                                        @foreach ($locationRows as $index => $location)
                                            <div class="pharmacy-location-row feature-row border p-3 mb-3">
                                                <input type="hidden" name="locations[{{ $index }}][id]" value="{{ $location['id'] ?? '' }}">
                                                <div class="row">
                                                    <div class="col-md-6"><div class="form-group">
                                                        <label class="required">Location Title</label>
                                                        <input type="text" name="locations[{{ $index }}][title]" value="{{ $location['title'] ?? '' }}" class="form-control @error("locations.$index.title") is-invalid @enderror" placeholder="Enter location title">
                                                        @error("locations.$index.title")<div class="invalid-feedback">{{ $message }}</div>@enderror
                                                    </div></div>
                                                    <div class="col-md-6"><div class="form-group">
                                                        <label class="required">Hours</label>
                                                        <input type="text" name="locations[{{ $index }}][hours]" value="{{ $location['hours'] ?? '' }}" class="form-control @error("locations.$index.hours") is-invalid @enderror" placeholder="Example: 24/7">
                                                        @error("locations.$index.hours")<div class="invalid-feedback">{{ $message }}</div>@enderror
                                                    </div></div>
                                                </div>
                                                <div class="form-group">
                                                    <label class="required">Location Description</label>
                                                    <textarea name="locations[{{ $index }}][description]" rows="3" class="form-control @error("locations.$index.description") is-invalid @enderror" placeholder="Enter location description">{{ $location['description'] ?? '' }}</textarea>
                                                    @error("locations.$index.description")<div class="invalid-feedback">{{ $message }}</div>@enderror
                                                </div>
                                                <button type="button" class="btn btn-danger btn-sm remove-pharmacy-location">Remove</button>
                                            </div>
                                        @endforeach
                                    </div>
                                    <button type="button" id="addPharmacyLocation" class="btn btn-primary mb-3">+ Add Location</button>
                                    <div class="form-group"><button class="btn btn-success min-w-200" type="submit">{{ trans('global.save') }}</button></div>
                                </form>
                            </div></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('admin.partials.seo-form', ['pageId' => $id, 'seo' => $seo])
    <script>
        const pharmacySuccessAlert = document.getElementById('pharmacySuccessAlert');
        if (pharmacySuccessAlert) {
            window.setTimeout(function() {
                pharmacySuccessAlert.classList.remove('show');
                window.setTimeout(function() { pharmacySuccessAlert.remove(); }, 150);
            }, 2000);
        }

        function previewImage(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const image = document.getElementById('imagePreview');
                    const triangle = document.getElementById('trianglePlaceholder');
                    image.src = e.target.result;
                    image.style.display = 'block';
                    if (triangle) triangle.style.display = 'none';
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        const nextIndex = function(wrapper, collection) {
            const indexes = Array.from(wrapper.querySelectorAll(`input[name^="${collection}["][name$="[id]"]`)).map(function(input) {
                const match = input.name.match(new RegExp(`${collection}\\[(\\d+)\\]`));
                return match ? Number(match[1]) : -1;
            });
            return indexes.length ? Math.max.apply(null, indexes) + 1 : 0;
        };

        const servicesWrapper = document.getElementById('pharmacy-services-wrapper');
        const addPharmacyService = document.getElementById('addPharmacyService');
        if (servicesWrapper && addPharmacyService) {
            addPharmacyService.addEventListener('click', function() {
                const index = nextIndex(servicesWrapper, 'services');
                servicesWrapper.insertAdjacentHTML('beforeend', `<div class="pharmacy-service-row feature-row border p-3 mb-3"><input type="hidden" name="services[${index}][id]" value=""><div class="row"><div class="col-md-6"><div class="form-group"><label class="required">Icon Class</label><input type="text" name="services[${index}][icon]" class="form-control" placeholder="Example: fa-solid fa-prescription-bottle-medical"></div></div><div class="col-md-6"><div class="form-group"><label class="required">Card Title</label><input type="text" name="services[${index}][title]" class="form-control" placeholder="Enter card title"></div></div></div><div class="form-group"><label class="required">Card Description</label><textarea name="services[${index}][description]" rows="3" class="form-control" placeholder="Enter card description"></textarea></div><button type="button" class="btn btn-danger btn-sm remove-pharmacy-service">Remove</button></div>`);
            });
        }

        const benefitsWrapper = document.getElementById('pharmacy-benefits-wrapper');
        const addPharmacyBenefit = document.getElementById('addPharmacyBenefit');
        if (benefitsWrapper && addPharmacyBenefit) {
            addPharmacyBenefit.addEventListener('click', function() {
                const index = nextIndex(benefitsWrapper, 'benefits');
                benefitsWrapper.insertAdjacentHTML('beforeend', `<div class="pharmacy-benefit-row feature-row border p-3 mb-3"><input type="hidden" name="benefits[${index}][id]" value=""><div class="form-group"><label class="required">Benefit</label><input type="text" name="benefits[${index}][label]" class="form-control" placeholder="Enter benefit"></div><button type="button" class="btn btn-danger btn-sm remove-pharmacy-benefit">Remove</button></div>`);
            });
        }

        const locationsWrapper = document.getElementById('pharmacy-locations-wrapper');
        const addPharmacyLocation = document.getElementById('addPharmacyLocation');
        if (locationsWrapper && addPharmacyLocation) {
            addPharmacyLocation.addEventListener('click', function() {
                const index = nextIndex(locationsWrapper, 'locations');
                locationsWrapper.insertAdjacentHTML('beforeend', `<div class="pharmacy-location-row feature-row border p-3 mb-3"><input type="hidden" name="locations[${index}][id]" value=""><div class="row"><div class="col-md-6"><div class="form-group"><label class="required">Location Title</label><input type="text" name="locations[${index}][title]" class="form-control" placeholder="Enter location title"></div></div><div class="col-md-6"><div class="form-group"><label class="required">Hours</label><input type="text" name="locations[${index}][hours]" class="form-control" placeholder="Example: 24/7"></div></div></div><div class="form-group"><label class="required">Location Description</label><textarea name="locations[${index}][description]" rows="3" class="form-control" placeholder="Enter location description"></textarea></div><button type="button" class="btn btn-danger btn-sm remove-pharmacy-location">Remove</button></div>`);
            });
        }

        document.addEventListener('click', function(event) {
            const removeService = event.target.closest('.remove-pharmacy-service');
            if (removeService) removeService.closest('.pharmacy-service-row').remove();
            const removeBenefit = event.target.closest('.remove-pharmacy-benefit');
            if (removeBenefit) removeBenefit.closest('.pharmacy-benefit-row').remove();
            const removeLocation = event.target.closest('.remove-pharmacy-location');
            if (removeLocation) removeLocation.closest('.pharmacy-location-row').remove();
        });
    </script>
@endsection
