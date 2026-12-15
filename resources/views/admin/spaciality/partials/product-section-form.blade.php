<div class="tab-pane fade {{ $activeTab == 'productSection' ? 'show active' : '' }}" id="productSection" role="tabpanel">
    <div class="row mt-4">
        <div class="col-md-12">
            <h1 class="section-title">Tabs Section</h1>
            <p class="section-copy">Manage the department-specific tabbed section shown on the speciality page.</p>

            <form method="POST" action="{{ route('admin.Specialities.product.store') }}">
                @csrf
                <input type="hidden" name="active_tab" value="productSection">
                <input type="hidden" name="pages_id" value="{{ old('pages_id', $pageId) }}">
                <input type="hidden" name="department_id" value="{{ old('department_id', $departmentId ?? '') }}">
                <input type="hidden" name="product_section_id" value="{{ $productSection->id ?? '' }}">

                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label class="required">Section Title</label>
                            <input type="text" name="product_title"
                                value="{{ old('product_title', $productSection->title ?? '') }}"
                                class="form-control {{ $errors->has('product_title') ? 'is-invalid' : '' }}"
                                placeholder="Enter section title">
                            @if ($errors->has('product_title'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('product_title') }}
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="row mt-2">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label class="required">Section Description</label>
                            <textarea name="product_intro" rows="3"
                                class="form-control {{ $errors->has('product_intro') ? 'is-invalid' : '' }}"
                                placeholder="Enter section description">{{ old('product_intro', $productSection->intro_text ?? '') }}</textarea>
                            @if ($errors->has('product_intro'))
                                <div class="invalid-feedback">
                                    {{ $errors->first('product_intro') }}
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                @php
                    $savedTabs = $productSection ? $productSection->items->where('type', \App\Models\SpacialityProductSectionItem::TYPE_TAB)->values()->map(fn ($tab) => ['heading' => $tab->label, 'content' => $tab->value])->all() : [];
                    $tabRows = old('active_tab') === 'productSection' ? old('tabs', []) : $savedTabs;
                @endphp
                @error('tabs')<div class="text-danger">{{ $message }}</div>@enderror
                <div id="speciality-tabs-wrapper" data-next-index="{{ count($tabRows) ? max(array_keys($tabRows)) + 1 : 0 }}">
                    @foreach ($tabRows as $index => $tab)
                        @include('admin.spaciality.partials.tab-row', ['index' => $index, 'tab' => $tab])
                    @endforeach
                </div>
                <button type="button" id="addSpecialityTab" class="btn btn-primary mb-3">+ Add Tab</button>
                <div class="form-group">
                    <button type="submit" class="btn btn-success">Save Tabs Section</button>
                </div>
            </form>
            <template id="speciality-tab-template">
                @include('admin.spaciality.partials.tab-row', ['index' => '__INDEX__', 'tab' => []])
            </template>
        </div>
    </div>
</div>
