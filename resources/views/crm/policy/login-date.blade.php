<!-- Login Date -->
@if($isVisible('login_date'))
<div class="mb-3 flex-grow-1 col-lg-4">
    <label class="form-label" for="login_date">Login Date</label>
    <input type="date" class="form-control" name="login_date" id="login_date" data-allow-past-date="true">
</div>
@endif
