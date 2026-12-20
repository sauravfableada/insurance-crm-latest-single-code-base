@if($isVisible('commissionable_premium'))
<div class="mb-3 flex-grow-1 col-lg-3">
    <label class="form-label" for="commissionable_premium">Commissionable Premium</label>
    <input type="number" step="0.01" class="form-control bg-light" name="commissionable_premium" id="commissionable_premium" readonly value="{{ old('commissionable_premium', '0.00') }}">
</div>
@endif
