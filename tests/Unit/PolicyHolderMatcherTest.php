<?php

namespace Tests\Unit;

use App\Services\PolicyHolderMatcher;
use PHPUnit\Framework\TestCase;

class PolicyHolderMatcherTest extends TestCase
{
    private function customer(int $id, string $name, string $phone = '', string $email = ''): object
    {
        return (object) compact('id', 'name', 'phone', 'email');
    }

    public function test_shared_contact_and_high_confidence_wrong_ai_name_do_not_override_policyholder(): void
    {
        $result = (new PolicyHolderMatcher())->resolve([
            'holder_name' => ['value' => 'Rinaben Patel', 'confidence' => 99],
            'customer_email' => ['value' => 'shared@example.test'],
            'customer_phone' => ['value' => '9876543210'],
        ], "Insured Name: Rinaben Patel\nName of the Policy Holder: Mr. AMIT SHAH\nNominee: Rinaben Patel", [
            $this->customer(1, 'Rinaben Patel', '+91 98765 43210', 'shared@example.test'),
            $this->customer(2, 'Amit Shah'),
        ]);
        self::assertSame(2, $result['id']);
        self::assertSame(['customer_email', 'customer_phone'], $result['ignore']);
    }

    public function test_duplicate_names_require_a_unique_matching_contact(): void
    {
        $people = [$this->customer(1, 'Amit Shah', '9876543210'), $this->customer(2, 'Amit Shah', '+919876543211')];
        $text = "1. Proposer Name :\nAMIT SHAH";
        $matcher = new PolicyHolderMatcher();
        self::assertNull($matcher->resolve([], $text, $people)['id']);
        self::assertNull($matcher->resolve(['customer_phone' => ['value' => '98******11']], $text, $people)['id']);
        self::assertSame(2, $matcher->resolve(['customer_phone' => ['value' => '98765 43211']], $text, $people)['id']);
    }

    public function test_unverified_agent_or_conflicting_names_require_manual_selection(): void
    {
        $matcher = new PolicyHolderMatcher();
        foreach (["Agent: Rinaben Patel", "Nominee Name: Rinaben Patel", "Policy No: XXXX",
                  "Policyholder: Rinaben Patel\nPolicyholder: Mina Shah"] as $text) {
            $result = $matcher->resolve(['holder_name' => ['value' => 'Rinaben Patel', 'confidence' => 99]],
                $text, [$this->customer(1, 'Rinaben Patel')]);
            self::assertNull($result['id']);
            self::assertFalse($result['create']);
            self::assertNotEmpty($result['notice']);
        }
    }

    public function test_actual_holder_is_still_matched_and_new_labelled_names_can_be_added(): void
    {
        $matcher = new PolicyHolderMatcher();
        $text = "Name of Insured : Mrs. Rinaben Patel    Mobile: 9876543210";
        self::assertSame(1, $matcher->resolve([], $text, [$this->customer(1, 'Rinaben Patel')])['id']);
        self::assertTrue($matcher->resolve([], $text, [])['create']);
        $result = $matcher->resolve(['customer_phone' => ['value' => '9876543210']], $text,
            [$this->customer(2, 'Another Person', '9876543210')]);
        self::assertNull($result['id']);
        self::assertFalse($result['create']);
    }
}
