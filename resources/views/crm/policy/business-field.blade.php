@if($isVisible('business_type', true))
    @php
        $business = old('business_type', $policy->business_type ?? 'New');
    @endphp
    <div class="mb-3 flex-grow-1 col-lg-4">
        <label class="form-label" for="business_type">Business</label>
        <select class="form-control" name="business_type" id="business_type">
            <option value="" @selected(blank($business))>Auto-detect</option>
            @foreach(['New', 'Renewal', 'Rollover', 'Endorsement'] as $option)
                <option value="{{ $option }}" @selected($business === $option)>{{ $option }}</option>
            @endforeach
        </select>
    </div>
@endif
