@if($isVisible('policy_mode', true))
<div class="mb-3 flex-grow-1 col-lg-4">
    <label class="form-label" for="policy_mode">{{ $fieldLabel('policy_mode', 'Payment Mode') }} @if($isRequired('policy_mode', false))<span class="text-danger">*</span>@else<span class="text-muted small">(Optional)</span>@endif</label>
    <select class="form-control" name="policy_mode" id="policy_mode">
        <option value="">-- {{ $fieldLabel('policy_mode', 'Select Payment Mode') }} --</option>
        <option value="Monthly">Monthly</option>
        <option value="Quarterly">Quarterly</option>
        <option value="Half-Yearly">Half-Yearly</option>
        <option value="Yearly">Yearly</option>
    </select>
    <div class="invalid-feedback" id="policy_mode_err"></div>
</div>
@endif
