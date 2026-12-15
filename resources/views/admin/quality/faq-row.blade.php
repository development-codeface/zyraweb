<div class="repeatable-item faq-row">
    <div class="item-top">
        <strong>Safety Accordion Item</strong>
        <button type="button" class="btn btn-sm btn-outline-danger js-remove-row">Remove</button>
    </div>
    <input type="hidden" name="faq_item_ids[]" value="{{ $row['id'] ?? '' }}">
    <div class="form-group">
        <label class="required">Question</label>
        <input type="text" name="faq_questions[]" class="form-control {{ $errors->has('faq_questions.' . $index) ? 'is-invalid' : '' }}" value="{{ $row['question'] ?? '' }}" placeholder="Medication Safety Protocols">
        @if ($errors->has('faq_questions.' . $index))
            <div class="invalid-feedback">{{ $errors->first('faq_questions.' . $index) }}</div>
        @endif
    </div>
    <div class="form-group mb-0">
        <label class="required">Answer</label>
        <textarea name="faq_answers[]" rows="4" class="form-control {{ $errors->has('faq_answers.' . $index) ? 'is-invalid' : '' }}" placeholder="Write the safety information shown when this item opens.">{{ $row['answer'] ?? '' }}</textarea>
        @if ($errors->has('faq_answers.' . $index))
            <div class="invalid-feedback">{{ $errors->first('faq_answers.' . $index) }}</div>
        @endif
    </div>
</div>
