<?php

namespace Tests\Unit;

use App\Services\FieldCustomizationService;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use PHPUnit\Framework\TestCase;

class PolicyFieldVisibilityTest extends TestCase
{
    private function fields(array $hidden): FieldCustomizationService
    {
        return new class($hidden) extends FieldCustomizationService {
            public function __construct(private array $hidden) {}

            protected function getSavedCustomizations(string $module): Collection
            {
                return collect($this->hidden)->mapWithKeys(fn ($key) => [
                    $key => (object) ['is_visible' => false, 'is_required' => true, 'custom_label' => null, 'validation_message' => null],
                ]);
            }
        };
    }

    public function test_hidden_fields_are_optional_and_system_fields_stay_visible(): void
    {
        $fields = $this->fields(['premium', 'policy_number', 'user_id']);
        self::assertSame(['premium'], $fields->hiddenPolicyFields());
        self::assertFalse($fields->isFieldRequired('policies', 'premium'));
        self::assertTrue($fields->isFieldRequired('policies', 'user_id'));
    }

    public function test_hidden_fields_do_not_overwrite_saved_policy_or_vehicle_values(): void
    {
        $fields = $this->fields(['staff_id', 'premium', 'engine_no', 'payment_mode', 'agent_commission', 'company_commission', 'own_commission']);
        self::assertSame(['remarks' => 'Updated'], $fields->visiblePolicyUpdates([
            'user_id' => null, 'staff_name' => null, 'engine_no' => null, 'engine_number' => null,
            'premium_amount' => null, 'payment_type' => null, 'payment_mode' => null,
            'company_commission_amount' => 0, 'own_commission_percentage' => 0, 'remarks' => 'Updated',
        ]));
    }

    public function test_ai_and_manual_forms_use_different_net_premium_input_names(): void
    {
        $fields = $this->fields(['premium', 'company_id']);
        $ai = Request::create('/', 'POST', ['company_id' => 1, 'net_premium' => 100, 'premium' => 118]);
        $fields->omitHiddenPolicyInputs($ai, true);
        self::assertSame(['premium' => 118], $ai->all());

        $manual = Request::create('/', 'POST', ['premium' => 100, 'total_premium' => 118]);
        $fields->omitHiddenPolicyInputs($manual);
        self::assertSame(['total_premium' => 118], $manual->all());
    }

    public function test_ai_review_omits_disabled_fields_but_keeps_the_two_locked_inputs(): void
    {
        $template = file_get_contents(__DIR__ . '/../../resources/views/crm/policy/fablead_ai_upload.blade.php');
        $start = strpos($template, '{{-- POLICY DETAILS --}}');
        $end = strpos($template, '{{-- /form-body --}}');
        $blade = new \Illuminate\View\Compilers\BladeCompiler(new \Illuminate\Filesystem\Filesystem, sys_get_temp_dir());
        $fields = $this->fields([]);
        $hidden = $this->fields(array_keys($fields->getDefaultFields('policies')))->hiddenPolicyFields();
        $isVisible = fn ($key) => !in_array($key, $hidden, true);
        $customers = [];
        ob_start();
        try {
            eval('?>' . $blade->compileString(substr($template, $start, $end - $start)));
            $html = ob_get_contents();
        } finally {
            ob_end_clean();
        }
        preg_match_all('/name="([^"]+)"/', $html, $matches);
        self::assertSame(['policy_number', 'user_id'], $matches[1]);
    }
}
