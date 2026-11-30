<?php

namespace App\Http\Controllers;

use App\Services\TeamMemberService;
use App\Models\User;
use App\Models\TeamMemberDesignation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TeamMemberController extends Controller
{
    public function __construct(private readonly TeamMemberService $teamMemberService)
    {
    }

    public function index(): View
    {
        return view('TeamMember.index');
    }

    public function create(): View
    {
        return view('TeamMember.create', [
            'designations' => TeamMemberDesignation::where('is_active', true)->orderBy('name')->get(),
            'permissionMatrix' => $this->assignablePermissionMatrix(),
            'permissionActions' => config('crm_permissions.actions', []),
            'selectedPermissions' => [],
        ]);
    }

    public function edit(int $id): View
    {
        $memberData = $this->teamMemberService->getMemberWithPermissions($id);

        abort_if($memberData === null, 404, 'Team member not found');

        return view('TeamMember.edit', [
            'user' => $memberData['member'],
            'designations' => TeamMemberDesignation::orderBy('name')->get(),
            'permissionMatrix' => $this->assignablePermissionMatrix(),
            'permissionActions' => config('crm_permissions.actions', []),
            'selectedPermissions' => $this->teamMemberService->getFlatPermissions($id),
        ]);
    }

    private function assignablePermissionMatrix(): array
    {
        return collect(config('crm_permissions.modules', []))
            ->except(['users', 'roles'])
            ->all();
    }

    public function listAjax(): JsonResponse
    {
        return response()->json([
            'status' => true,
            'data' => $this->teamMemberService->listMembers(true),
        ]);
    }

    public function view(int $id): JsonResponse
    {
        $memberData = $this->teamMemberService->getMemberWithPermissions($id);

        if ($memberData === null) {
            return response()->json([
                'status' => false,
                'message' => 'Team member not found',
            ], 404);
        }

        return response()->json([
            'status' => true,
            'data' => array_merge($memberData['member'], [
                'module_permissions' => $memberData['module_permissions'],
            ]),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $payload = $this->validatedPayload($request);

        if ($this->teamMemberService->emailExists($payload['email'])) {
            return response()->json([
                'status' => false,
                'message' => 'Email already exists',
            ], 422);
        }

        $newId = $this->teamMemberService->createMember(
            $payload,
            $request->file('profile_image'),
            auth()->id()
        );

        return response()->json([
            'status' => true,
            'message' => 'Team member created successfully',
            'id' => $newId,
        ]);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $memberData = $this->teamMemberService->getMemberWithPermissions($id);
        if ($memberData === null) {
            return response()->json([
                'status' => false,
                'message' => 'Team member not found',
            ], 404);
        }

        $payload = $this->validatedPayload($request, true, $id);

        if ($this->teamMemberService->emailExists($payload['email'], $id)) {
            return response()->json([
                'status' => false,
                'message' => 'Email already exists',
            ], 422);
        }

        $this->teamMemberService->updateMember(
            $id,
            $payload,
            $request->file('profile_image')
        );

        return response()->json([
            'status' => true,
            'message' => 'Team member updated successfully',
        ]);
    }

    public function updateStatus(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id' => ['required', 'integer'],
            'status' => ['required', Rule::in(['Active', 'Inactive'])],
        ]);

        $updated = $this->teamMemberService->updateStatus((int) $validated['id'], (string) $validated['status']);

        if (!$updated) {
            return response()->json([
                'status' => false,
                'message' => 'Team member not found',
            ], 404);
        }

        return response()->json([
            'status' => true,
            'message' => 'Status updated successfully',
        ]);
    }

    public function delete(int $id): JsonResponse
    {
        $deleted = $this->teamMemberService->deleteMember($id);

        if (!$deleted) {
            return response()->json([
                'status' => false,
                'message' => 'Team member not found',
            ], 404);
        }

        return response()->json([
            'status' => true,
            'message' => 'Team member deleted successfully',
        ]);
    }

    private function validatedPayload(Request $request, bool $isUpdate = false, ?int $memberId = null): array
    {
        $countryCode = $request->input('country_code', '+91');
        $mobile = preg_replace('/\D+/', '', (string) $request->input('mobile', ''));
        $request->merge([
            'role' => 5,
            'country_code' => $countryCode,
            'mobile' => $mobile !== '' ? $countryCode . $mobile : null,
        ]);
        $passwordRule = $isUpdate
            ? ['nullable', 'string', 'min:6', 'max:20']
            : ['required', 'string', 'min:6', 'max:20'];

        $payload = $request->validate([
            'first_name' => ['required', 'string', 'max:50'],
            'last_name' => ['nullable', 'string', 'max:50'],
            'username' => ['nullable', 'string', 'max:100', Rule::unique('users', 'username')->ignore($isUpdate ? $memberId : null)],
            'email' => ['required', 'email', 'max:255'],
            'password' => $passwordRule,
            'country_code' => ['required', 'regex:/^\+[0-9]{1,4}$/'],
            'mobile' => ['nullable', 'regex:/^\+[0-9]{5,19}$/'],
            'status' => ['required', Rule::in(['Active', 'Inactive'])],
            'time_category' => ['nullable', 'string', 'max:50'],
            'designation' => ['nullable', 'string', 'max:100', Rule::exists('team_member_designations', 'name')],
            'role' => ['required', 'integer', Rule::in([3, 5])],
            'permissions' => ['nullable'],
            'profile_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        $payload['username'] = $request->filled('username') ? trim((string) $request->input('username')) : null;

        if ($payload['username']) {
            $checkResp = app(\App\Http\Controllers\UsernameCheckController::class)->check(new Request([
                'username'       => $payload['username'],
                'ignore_user_id' => $memberId,
                'context'        => 'team_member',
            ]));
            $resData = $checkResp->getData(true);
            if (!empty($resData) && isset($resData['available']) && $resData['available'] === false) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'username' => [$resData['message'] ?? 'This username is already taken.'],
                ]);
            }
        }

        return $payload;
    }

    /**
     * Download Excel report for a Team Member
     * Columns restricted to non-admin visible fields (omits total, shreeji, total pay, net total, net shreeji)
     */
    public function exportMemberPolicyExcel(int $id)
    {
        $member = \App\Models\User::findOrFail($id);

        $policyOwnerCol = \Illuminate\Support\Facades\Schema::hasColumn('policies', 'user_id') ? 'user_id' : 'created_by';
        $policies = \App\Models\Policy::with(['holder', 'company', 'policyType', 'policySubType'])
            ->where(function ($q) use ($id, $policyOwnerCol, $member) {
                $q->where($policyOwnerCol, $id)
                  ->orWhere('created_by', $id);
                if (!empty($member->name)) {
                    $q->orWhere('agent_name', $member->name)
                      ->orWhere('staff_name', $member->name);
                }
            })
            ->orderByDesc('start_date')
            ->get();

        $headers = [
            'SR NO', 'Date', 'Customer Name', 'Contact No', 'SUB IMD', 'IMD',
            'LOB', 'Reg. No.', 'Make', 'Model', 'Company', 'Expiry',
            'Payment', 'Premium', 'Net', 'OD', 'TP', 'co.pre',
            'Sub IMD%', 'Sub IMD', 'Net Sub'
        ];

        $rows = [];
        $i = 1;
        foreach ($policies as $policy) {
            $customerName = $policy->holder?->name ?? '--';
            $contactNo = $policy->holder?->phone ?? $policy->holder?->whatsapp ?? '--';
            $subImd = $member->name ?? '--';
            $imd = $policy->agent_name ?: ($policy->staff_name ?: '--');
            $lob = $policy->policyType?->name ?? '--';
            $regNo = $policy->vehicle_registration_number ?? '--';
            $make = $policy->vehicle_make ?? '--';
            $model = $policy->vehicle_model ?? '--';
            $company = $policy->company?->name ?? '--';
            $date = $policy->start_date ? date('d-m-Y', strtotime($policy->start_date)) : '--';
            $expiry = $policy->end_date ? date('d-m-Y', strtotime($policy->end_date)) : '--';
            $payment = $policy->payment_mode ?: ($policy->payment_type ?: 'ONLINE');
            $premium = (float) ($policy->premium_amount ?? 0);
            $net = (float) ($policy->net_premium ?? ($premium > 0 ? round($premium / 1.18, 2) : 0));
            $od = (float) ($policy->premium_own_damage ?? 0);
            $tp = (float) ($policy->premium_liability ?? 0);
            $coPre = $net > 0 ? $net : $premium;

            // Agent / Sub-IMD Commission values
            $subImdPct = (float) ($policy->agent_commission_percentage ?? ($policy->pay_out_percentage ?? 0));
            $subImdAmt = (float) ($policy->agent_commission_amount ?? ($policy->agent_commission ?? ($policy->pay_out_amount ?? 0)));
            if ($subImdAmt <= 0 && $subImdPct > 0 && $premium > 0) {
                $subImdAmt = round(($premium * $subImdPct) / 100, 2);
            }
            $netSub = round($subImdAmt * 0.95, 2); // 5% standard TDS/deduction matching sample

            $rows[] = [
                $i++,
                $date,
                $customerName,
                $contactNo,
                $subImd,
                $imd,
                $lob,
                $regNo,
                $make,
                $model,
                $company,
                $expiry,
                $payment,
                $premium,
                $net,
                $od,
                $tp,
                $coPre,
                $subImdPct > 0 ? ($subImdPct . '%') : '0%',
                $subImdAmt,
                $netSub,
            ];
        }

        $xlsxFile = \App\Services\ExcelExportService::createXlsx($headers, $rows);
        $downloadName = 'team_member_' . preg_replace('/[^a-zA-Z0-9_-]/', '_', $member->name) . '_policies_' . date('Y-m-d') . '.xlsx';

        return response()->download($xlsxFile, $downloadName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }
}
