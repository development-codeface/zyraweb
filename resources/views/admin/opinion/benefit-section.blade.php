<div class="tab-pane fade {{ $activeTab == 'benefitSection' ? 'show active' : '' }}" id="benefitSection" role="tabpanel">
    <div class="row mt-4">
        <div class="col-md-12">
            <h1 class="mb-3">Why Second Opinion</h1>
            <hr>
            <div class="section-item border p-3 mb-3">
                <form method="POST" action="{{ route('admin.second-opinion.benefit.store') }}" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="active_tab" value="benefitSection">
                    <input type="hidden" name="pages_id" value="{{ $id }}">
                    @include('admin.opinion.text-field', ['fieldName' => 'benefit_section_heading', 'fieldLabel' => 'Section Heading', 'fieldValue' => $benefitSection->heading ?? ''])
                    <div class="form-group">
                        <label for="benefit_image">Image</label>
                        <div class="image-box" onclick="document.getElementById('benefit_image').click();">
                            <div class="triangle-placeholder" id="benefitImagePlaceholder" @if ($benefitSection?->image) style="display:none;" @endif></div>
                            <img id="benefitImagePreview" src="{{ $benefitSection?->image ? asset($benefitSection->image) : '' }}"
                                style="{{ $benefitSection?->image ? 'width:100%; display:block;' : 'display:none;' }}" alt="">
                        </div>
                        <input type="file" name="benefit_image" id="benefit_image" accept="image/jpeg,image/png,image/webp"
                            class="d-none {{ $errors->has('benefit_image') ? 'is-invalid' : '' }}" onchange="previewOpinionBenefitImage(this)">
                        @error('benefit_image')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                    @include('admin.opinion.text-field', ['fieldName' => 'benefit_image_alt', 'fieldLabel' => 'Image Description', 'fieldValue' => $benefitSection->image_alt ?? '', 'required' => false])
                    @php
                        if (is_array(old('benefit_heading'))) {
                            $benefitRows = collect(old('benefit_heading'))->map(function ($heading, $index) {
                                return [
                                    'id' => old('benefit_id')[$index] ?? '',
                                    'heading' => $heading,
                                    'description' => old('benefit_description')[$index] ?? '',
                                ];
                            });
                        } else {
                            $benefitRows = $benefitSection?->benefits->map(fn ($benefit) => $benefit->toArray()) ?? collect();
                            if ($benefitRows->isEmpty()) {
                                $benefitRows = collect([[]]);
                            }
                        }
                    @endphp
                    <div id="benefit-wrapper">
                        @foreach ($benefitRows as $index => $benefitRow)
                            @include('admin.opinion.benefit-row', ['benefitRow' => $benefitRow, 'index' => $index])
                        @endforeach
                    </div>
                    <template id="benefit-row-template">
                        @include('admin.opinion.benefit-row', ['benefitRow' => [], 'index' => '__new__'])
                    </template>
                    <button type="button" id="addBenefitRow" class="btn btn-primary mb-3">+ Add Row</button>
                    <div class="form-group">
                        <button class="btn btn-success min-w-200" type="submit">{{ trans('global.save') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
