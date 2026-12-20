<style>
    .select2-container .select2-dropdown .select2-results > .select2-results__options {
        max-height: min(220px, 35vh);
        overflow-y: auto;
        overscroll-behavior: contain;
    }
    .policy-select + .select2-container {
        min-width: 0;
        max-width: 100%;
    }
    .policy-select + .select2-container .select2-selection--single {
        height: 37px;
        border: 1px solid #d2d6da;
        border-radius: 7px;
    }
    .policy-select + .select2-container .select2-selection--single .select2-selection__rendered {
        line-height: 35px;
        padding-left: 12px;
    }
    .policy-select + .select2-container .select2-selection--single .select2-selection__arrow {
        height: 35px;
    }
    .policy-select.is-invalid + .select2-container .select2-selection {
        border-color: #dc3545 !important;
    }
</style>
<script>
jQuery(function ($) {
    const forms = '#add_policy_form, #edit_policy_form, #formFamilyGroup, #formPolicyHolder, ' +
        '#formPolicyType, #formPolicySubType, #formSegment, #formInsuranceCompany, #formImdCompany, #formBranch';
    $(forms).find('select').each(function () {
        const field = $(this);
        // Keep existing custom renderers and multi-select settings.
        if (field.data('select2')) return;
        const modal = field.closest('.modal');
        field.addClass('policy-select').select2({
            width: '100%',
            minimumResultsForSearch: 0,
            dropdownParent: modal.length ? modal : $(document.body)
        });
    });
});
</script>
