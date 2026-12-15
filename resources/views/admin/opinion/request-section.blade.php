<div class="tab-pane fade {{ $activeTab == 'requestSection' ? 'show active' : '' }}" id="requestSection" role="tabpanel">
    <div class="row mt-4">
        <div class="col-md-12">
            <h1 class="mb-3">Request Section</h1>
            <hr>
            <div class="section-item border p-3 mb-3">
                <form method="POST" action="{{ route('admin.second-opinion.request-section.store') }}">
                    @csrf
                    <input type="hidden" name="active_tab" value="requestSection">
                    <input type="hidden" name="pages_id" value="{{ $id }}">
                    @include('admin.opinion.text-field', ['fieldName' => 'request_subtitle', 'fieldLabel' => 'Subheading', 'fieldValue' => $requestSection->subtitle ?? ''])
                    @include('admin.opinion.text-field', ['fieldName' => 'request_heading', 'fieldLabel' => 'Heading', 'fieldValue' => $requestSection->heading ?? ''])
                    @include('admin.opinion.text-field', ['fieldName' => 'request_description', 'fieldLabel' => 'Description', 'fieldValue' => $requestSection->description ?? '', 'multiline' => true])
                    @include('admin.opinion.text-field', ['fieldName' => 'request_help_heading', 'fieldLabel' => 'Assistance Heading', 'fieldValue' => $requestSection->help_heading ?? ''])
                    @include('admin.opinion.text-field', ['fieldName' => 'request_help_description', 'fieldLabel' => 'Assistance Description', 'fieldValue' => $requestSection->help_description ?? '', 'multiline' => true])
                    @include('admin.opinion.text-field', ['fieldName' => 'request_button_text', 'fieldLabel' => 'Button Text', 'fieldValue' => $requestSection->button_text ?? ''])
                    @include('admin.opinion.text-field', ['fieldName' => 'request_button_link', 'fieldLabel' => 'Button URL', 'fieldValue' => $requestSection->button_link ?? ''])
                    <div class="form-group">
                        <button class="btn btn-success min-w-200" type="submit">{{ trans('global.save') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
