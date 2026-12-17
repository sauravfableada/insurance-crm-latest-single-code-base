// Keep the original step indices because validation uses them.
const stepNav = document.getElementById('policyFormSteps');
const steps = Array.from(stepNav.closest('form').querySelectorAll('.step'));
const tabs = Array.from(stepNav.querySelectorAll('[data-step]'));
let currentStep = 0;

function hasFields(step) {
    return Array.from(step.querySelectorAll('input:not([type=hidden]), select, textarea, output, #togglePolicyPdf'))
        .some(field => !field.closest('.d-none:not(.step)'));
}

function refreshSteps() {
    const available = steps.map(hasFields);
    if (!available[currentStep]) currentStep = available.indexOf(true);
    steps.forEach((step, index) => {
        step.classList.toggle('d-none', index !== currentStep);
        tabs[index].classList.toggle('d-none', !available[index]);
        tabs[index].classList.toggle('active', index === currentStep);
    });
    $('#prevBtn').toggleClass('d-none', currentStep === 0);
    if (!$('#nextBtn').prop('disabled')) {
        $('#nextBtn').text(available.lastIndexOf(true) === currentStep ? 'Submit' : 'Next');
    }
}

function goToStep(target) {
    if (target > currentStep && !validateStep(currentStep)) return;
    if (target >= steps.length) {
        submitForm();
        return;
    }
    currentStep = Math.max(0, target);
    refreshSteps();
}

tabs.forEach(tab => tab.addEventListener('click', () => goToStep(Number(tab.dataset.step))));
function moveStep(direction) {
    let target = currentStep + direction;
    while (steps[target] && !hasFields(steps[target])) target += direction;
    goToStep(target);
}
$('#nextBtn').on('click', () => moveStep(1));
$('#prevBtn').on('click', () => moveStep(-1));

// Vehicle fields can appear after a category change or PDF extraction.
const fieldObserver = new MutationObserver(refreshSteps);
stepNav.closest('form').querySelectorAll('.insurance-fields, .vehicle-only-field, .non-vehicle-field')
    .forEach(group => fieldObserver.observe(group, { attributes: true, attributeFilter: ['class'] }));
refreshSteps();
