<?php

namespace App\Services;

use App\Models\Policy;

class PolicyDuplicateCheck
{
    public function find(array $data): ?Policy
    {
        $number = mb_strtolower(str_replace(' ', '', trim((string) ($data['policy_number_no'] ?? $data['policy_number'] ?? ''))));
        if ($number === '') return null;
        return Policy::query()->whereNull('deleted_at')
            ->where('company_id', $data['company_id'])
            ->whereRaw("LOWER(REPLACE(TRIM(COALESCE(NULLIF(policy_number_no, ''), policy_number)), ' ', '')) = ?", [$number])
            ->when($data['start_date'] ?? null, fn ($query, $date) => $query->whereDate('start_date', $date), fn ($query) => $query->whereNull('start_date'))
            ->when($data['end_date'] ?? null, fn ($query, $date) => $query->whereDate('end_date', $date), fn ($query) => $query->whereNull('end_date'))
            ->orderBy('id')->first();
    }
}
