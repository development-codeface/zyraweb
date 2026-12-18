@php
    if (old('countup_value')) {
        $countupRows = collect(old('countup_value'))->map(function ($value, $index) {
            return (object) [
                'id' => old('countup_id')[$index] ?? '',
                'value' => $value ?? '',
                'label' => old('countup_label')[$index] ?? '',
            ];
        });
    } elseif (isset($countups) && $countups->count()) {
        $countupRows = $countups;
    } else {
        $countupRows = collect(range(1, 4))->map(function () {
            return (object) [
                'id' => '',
                'value' => '',
                'label' => '',
            ];
        });
    }
@endphp

<h1 class="mb-3">Countup Section</h1>
<hr>
<form method="POST" action="{{ $formAction }}">
    @csrf
    <input type="hidden" name="active_tab" value="countupSection">
    <input type="hidden" name="pages_id" value="{{ $id }}">

    <div id="countup-wrapper">
        @foreach ($countupRows as $index => $row)
            <div class="feature-row border p-3 mb-3 countup-row">
                <input type="hidden" name="countup_id[]" value="{{ $row->id ?? '' }}">

                <div class="form-group">
                    <label @if (!($countupOptional ?? false)) class="required" @endif>Value</label>
                    <input type="text" name="countup_value[]" value="{{ $row->value ?? '' }}"
                        placeholder="Examples: 93, 20M, 8.5X, 100+"
                        class="form-control {{ $errors->has('countup_value.' . $index) ? 'is-invalid' : '' }}">
                    @if ($errors->has('countup_value.' . $index))
                        <div class="invalid-feedback">{{ $errors->first('countup_value.' . $index) }}</div>
                    @endif
                </div>

                <div class="form-group mt-2">
                    <label @if (!($countupOptional ?? false)) class="required" @endif>Label</label>
                    <input type="text" name="countup_label[]" value="{{ $row->label ?? '' }}"
                        placeholder="Projects Completed."
                        class="form-control {{ $errors->has('countup_label.' . $index) ? 'is-invalid' : '' }}">
                    @if ($errors->has('countup_label.' . $index))
                        <div class="invalid-feedback">{{ $errors->first('countup_label.' . $index) }}</div>
                    @endif
                </div>

                <button type="button" class="btn btn-danger btn-sm mt-2 remove-row">
                    Remove
                </button>
            </div>
        @endforeach
    </div>

    <button type="button" id="addCountupRow" class="btn btn-primary mb-3">
        + Add Row
    </button>

    <div class="form-group">
        <button class="btn btn-success min-w-200" type="submit">
            {{ trans('global.save') }}
        </button>
    </div>
</form>
