<?php

namespace App\Services;

class PolicyHolderMatcher
{
    public function resolve(array $fields, string $source, iterable $customers): array
    {
        $labelled = $this->labelledNames($source);
        $field = $fields['holder_name'] ?? [];
        $name = trim((string) ($field['value'] ?? ''));
        $key = $this->nameKey($name);
        $result = ['name' => '', 'id' => null, 'create' => false, 'ignore' => [], 'notice' => ''];

        if (count($labelled) > 1) {
            $result['notice'] = 'Different holder names appear in this PDF. Check the policy schedule and select the correct customer.';
            return $result;
        }

        if ($labelled) {
            $name = reset($labelled);
            $key = array_key_first($labelled);
        } elseif (!$key || !$this->hasNameEvidence($key, $source)
            || !empty($field['review_required']) || ($field['confidence'] ?? 0) < 85
            || in_array($key, [$this->nameKey($fields['nominee_name']['value'] ?? ''),
                $this->nameKey($fields['broker_name']['value'] ?? '')], true)) {
            $result['notice'] = 'Holder name could not be verified. Check the PDF and select or add the customer.';
            return $result;
        }

        $result['name'] = $name;
        $email = $this->email($fields['customer_email']['value'] ?? '');
        $phone = $this->phone($fields['customer_phone']['value'] ?? '');
        $matches = [];
        $contactOwners = [];
        foreach ($customers as $customer) {
            $sameName = $this->nameKey($customer->name) === $key;
            $sameEmail = $email !== '' && $this->email($customer->email) === $email;
            $samePhone = $phone !== '' && $this->phone($customer->phone) === $phone;
            if ($sameEmail) $contactOwners['customer_email'][] = $customer->id;
            if ($samePhone) $contactOwners['customer_phone'][] = $customer->id;
            if ($sameName) $matches[$customer->id] = $customer;
        }

        // A family phone or intermediary email must never select a different name.
        $eligible = $matches;
        foreach ($contactOwners as $fieldName => $owners) {
            $sameNameOwners = array_intersect_key($matches, array_flip($owners));
            if (!$sameNameOwners) {
                $result['ignore'][] = $fieldName;
            } else {
                $eligible = array_intersect_key($eligible, $sameNameOwners);
            }
        }

        if (count($eligible) === 1) {
            $customer = reset($eligible);
            $result['id'] = $customer->id;
            if ($result['ignore']) {
                $result['notice'] = 'Matched by holder name. Contact details belonging to another customer were skipped.';
            }
        } elseif ($matches) {
            $result['notice'] = 'More than one customer matches this name. Verify the customer ID before saving.';
        } elseif ($labelled && !$contactOwners && str_contains($key, ' ')) {
            $result['create'] = true;
        } else {
            $result['notice'] = 'No unique customer match. Select an existing customer or use + to add this holder.';
        }
        return $result;
    }

    private function hasNameEvidence(string $key, string $source): bool
    {
        foreach (preg_split('/\R/u', $source) as $line) {
            if (preg_match('/\b(?:nominee|agent|broker|intermediary|advisor|dependent|beneficiary|previous policy)\b/iu', $line)) {
                continue;
            }
            if (str_contains(' '.$this->nameKey($line).' ', ' '.$key.' ')) return true;
        }
        return false;
    }

    private function labelledNames(string $source): array
    {
        $source = str_replace(["\u{00a0}", "\r\n", "\r"], [' ', "\n", "\n"], $source);
        // Prefer the contract holder, then the proposer, then a named insured.
        foreach (['policy\s*holder', 'proposer', '(?:primary\s+)?insured'] as $role) {
            $pattern = '/(?:^|[|;]|\h{2,})\h*(?:\d+[.)]\h*)?(?:name\h+of\h+(?:the\h+)?'.$role.'|'.$role.'(?:[\x{2019}\x27]s)?\h+name|'.$role.'(?=\h*[:\-]))\h*[:|\-]?\h*(?:\n\h*)?([^\n|;:]{2,125})/imu';
            preg_match_all($pattern, $source, $hits);
            $names = [];
            foreach ($hits[1] as $value) {
                $value = preg_split('/\h+(?:address|mobile|phone|email|e-mail|dob|date\h+of\h+birth|gender|age|policy\h+no|nominee|contact|client\h+id)\b|\t/iu', $value)[0];
                $value = trim(preg_replace('/\h+/u', ' ', $value), " ,-");
                $key = $this->nameKey($value);
                if (mb_strlen($key) < 3 || !preg_match('/^[\pL\pM .&\x{2019}\x27\-]+$/u', $value)
                    || preg_match('/\b(?:details|name|address|mobile|insured|proposer|signature|not available|unknown|nil)\b/iu', $key)) {
                    continue;
                }
                $names[$key] = $value;
            }
            if ($names) return $names;
        }
        return [];
    }

    private function nameKey(?string $name): string
    {
        $name = preg_replace('/^\s*(?:mr|mrs|ms|miss|dr|shri|smt|kumari)\b\.?\s*/iu', '', (string) $name);
        return trim(preg_replace('/[^\pL\pM\pN]+/u', ' ', mb_strtolower($name)));
    }

    private function phone(?string $value): string
    {
        if (!preg_match('/^[0-9+()\s-]+$/', (string) $value)) return '';
        $digits = preg_replace('/\D/', '', $value);
        return preg_match('/^(?:0|91|0091)?([6-9]\d{9})$/', $digits, $match) ? $match[1] : '';
    }

    private function email(?string $value): string
    {
        $value = strtolower(trim((string) $value));
        return !str_contains($value, '*') && filter_var($value, FILTER_VALIDATE_EMAIL) ? $value : '';
    }
}
