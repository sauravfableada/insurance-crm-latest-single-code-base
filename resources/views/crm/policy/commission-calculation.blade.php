function getCommissionablePremium() {
    var commOn = $('#commissionable_on').val();
    if (commOn === 'OD') {
        return parseFloat($('#premium_own_damage').val()) || 0;
    } else if (commOn === 'TP') {
        return parseFloat($('#premium_liability').val()) || 0;
    }
    @if(!empty($aiCommission))
    if ($('#net_premium').val() !== '' && $('#net_premium').length) {
        return parseFloat($('#net_premium').val()) || 0;
    }
    @endif
    return parseFloat($('#premium').val()) || 0;
}

function calculateCommissionDistribution() {
    var premium = getCommissionablePremium();
    $('#commissionable_premium').val(premium.toFixed(2));
    var companyPct = parseFloat($('#company_commission_percentage').val()) || 0;
    var agentPct = parseFloat($('#agent_commission_percentage').val()) || 0;

    // Own Commission % = Company Commission % - Agent Commission %
    var ownPct = Math.round((companyPct - agentPct) * 100) / 100;
    if (isNaN(ownPct)) ownPct = 0;
    $('#own_commission_percentage').val(ownPct >= 0 ? ownPct : 0);

    // Calculate amounts
    var companyAmt = Math.round(((premium * companyPct) / 100) * 100) / 100;
    var agentAmt = Math.round(((premium * agentPct) / 100) * 100) / 100;
    var ownAmt = Math.round(((premium * Math.max(0, ownPct)) / 100) * 100) / 100;

    $('#company_commission_amount').val(companyAmt.toFixed(2));
    $('#agent_commission_amount').val(agentAmt.toFixed(2));
    $('#agent_commission').val(agentAmt.toFixed(2));
    $('#own_commission_amount').val(ownAmt.toFixed(2));

    $('#company_commission_amt_text').text(companyAmt.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 }));
    $('#agent_commission_amt_text').text(agentAmt.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 }));
    $('#own_commission_amt_text').text(ownAmt.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 }));

    $('[data-commission-role]').each(function () {
        const gross = Number($('#' + this.dataset.commissionRole + '_commission_amount').val());
        const grossPaise = Math.round(gross * 100);
        const netPaise = Math.round(grossPaise * (100 - Number(this.dataset.tds)) / 100);
        this.value = '\u20B9' + (netPaise / 100).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    });
}

$(document).on('input change keyup', '#net_premium, #premium, #premium_own_damage, #premium_liability, #commissionable_on, #company_commission_percentage, #agent_commission_percentage', function() {
    calculateCommissionDistribution();
});
