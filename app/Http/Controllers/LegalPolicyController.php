<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\View\View;

class LegalPolicyController extends Controller
{
    private const API_URL = 'https://admin-products.fableadtech.com/services/public/api/legal-policies';
    private const CRM_PRODUCT_ID = 2;

    private const POLICY_MAP = [
        'terms-and-conditions' => [
            'key' => 'terms_and_conditions',
            'title' => 'Terms & Conditions',
            'icon' => 'fa-solid fa-file-contract text-primary',
        ],
        'privacy-policy' => [
            'key' => 'privacy_policy',
            'title' => 'Privacy Policy',
            'icon' => 'fa-solid fa-user-shield text-success',
        ],
        'refund-cancellation-policy' => [
            'key' => 'refund_cancellation_policy',
            'title' => 'Refund & Cancellation Policy',
            'icon' => 'fa-solid fa-rotate-left text-warning',
        ],
    ];

    private function fetchPolicies(): array
    {
        $cacheKey = 'legal_policies_api_data_' . self::CRM_PRODUCT_ID;
        $cached = Cache::get($cacheKey);
        if (is_array($cached) && !empty($cached)) {
            return $cached;
        }

        try {
            $response = Http::withoutVerifying()->timeout(10)->acceptJson()->get(self::API_URL, [
                'product_id' => self::CRM_PRODUCT_ID,
            ]);

            if ($response->successful() && ($response->json('success') === true)) {
                $data = $response->json('data', []);
                if (!empty($data)) {
                    Cache::put($cacheKey, $data, now()->addMinute());
                    return $data;
                }
            }
        } catch (\Throwable $e) {
            // Fall through to empty array.
        }

        return [];
    }

    public function show(string $type): View
    {
        $meta = self::POLICY_MAP[$type] ?? abort(404);

        $policies = $this->fetchPolicies();

        $rawHtml = $policies[$meta['key']] ?? '';
        $contentHtml = $this->extractBodyHtml($rawHtml);

        return view('legal-policies.show', [
            'type' => $type,
            'title' => $meta['title'],
            'icon' => $meta['icon'],
            'contentHtml' => $contentHtml,
        ]);
    }

    public function getPoliciesData(): array
    {
        $policies = $this->fetchPolicies();

        return [
            'terms_and_conditions' => $this->extractBodyHtml($policies['terms_and_conditions'] ?? ''),
            'privacy_policy' => $this->extractBodyHtml($policies['privacy_policy'] ?? ''),
            'refund_cancellation_policy' => $this->extractBodyHtml($policies['refund_cancellation_policy'] ?? ''),
        ];
    }

    public function json(): JsonResponse
    {
        $data = $this->getPoliciesData();

        return response()->json([
            'success' => !empty(array_filter($data)),
            'data' => $data,
        ]);
    }

    private function extractBodyHtml(string $html): string
    {
        if ($html === '') {
            return '';
        }

        if (preg_match('/<body[^>]*>(.*?)<\/body>/is', $html, $matches)) {
            return trim($matches[1]);
        }

        return trim($html);
    }
}
