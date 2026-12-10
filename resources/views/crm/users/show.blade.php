@extends('layouts.app')

@section('page_title', 'Sub Agent Details')

@push('styles')
    <link rel="stylesheet" href="{{ (env('PUBLIC_PATH') ? '/' . trim(env('PUBLIC_PATH'), '/') . '/css/users-show.css' : '/css/users-show.css') }}?v={{ filemtime(public_path('css/users-show.css')) }}">
@endpush

@section('content')
    <div class="container-fluid p-0">
        <div class="row g-4">
            <div class="col-lg-12">
                <div class="card shadow-sm border-0 rounded-4 overflow-hidden detail-view-card">
                    <div class="card-header bg-white border-bottom py-3 px-3 px-md-4">
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                            <div class="flex-grow-1 w-100">
                                <h1 class="h4 mb-1 fw-semibold">Sub Agent Details</h1>
                                <p class="text-muted small mb-0">Complete information about this sub agent</p>
                            </div>
                            <div class="d-flex flex-wrap gap-2 w-100 w-md-auto justify-content-lg-end justify-content-md-end">
                                <a href="{{ route('users.export_excel', $user->id) }}" class="btn btn-outline-success flex-grow-1 flex-md-grow-0">
                                    <i class="fa-solid fa-file-excel me-1"></i>Download Excel
                                </a>
                                @if(auth()->user()?->isMainAdmin())
                                    <a href="{{ route('users.edit', $user) }}" class="btn btn-dark-blue flex-grow-1 flex-md-grow-0">
                                        <i class="bi bi-pencil me-1"></i>Edit
                                    </a>
                                @endif
                                <a href="{{ route('users.index') }}" class="btn btn-dark-blue flex-grow-1 flex-md-grow-0">
                                    <i class="fa-solid fa-angle-left pe-1"></i>
                                    <span>Back</span>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-3 p-md-4">
                        <div class="detail-view-block">
                            <div class="row g-4 align-items-start">

                                <!-- Responsive Profile Image Section -->
                                <div class="col-md-4 col-lg-3 text-center text-md-start">
                                    {{-- <div class="staff-profile-wrap mx-auto mx-md-0"> --}}
                                        <div class="staff-profile-media">
                                            @php
                                                $hasValidAvatar = $user->avatar_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($user->avatar_path);
                                            @endphp

                                            @if($hasValidAvatar)
                                                <img src="{{ route('users.image', $user) }}?v={{ optional($user->updated_at)->timestamp }}"
                                                     alt="{{ $user->name }}"
                                                     class="staff-profile-img img-fluid shadow-sm"
                                                     loading="lazy">
                                            @else
                                                <span class="staff-profile-placeholder d-flex align-items-center justify-content-center">
                                                    <i class="bi bi-person-circle"></i>
                                                </span>
                                            @endif
                                        </div>
                                    {{-- </div> --}}
                                </div>

                                <!-- Sub Agent Information -->
                                <div class="col-md-8 col-lg-9">
                                    <div class="detail-view-title mb-3">{{ $user->name ?? '--' }}</div>

                                    <div class="row g-0 detail-view-grid">

                                        <!-- Created Info -->
                                        <div class="col-md-6 detail-view-row">
                                            <span class="detail-view-label pe-2"><i class="fas fa-user-tie text-muted me-2"></i>Created By:</span>
                                            <span class="detail-view-value">Admin</span>
                                        </div>
                                        <div class="col-md-6 detail-view-row">
                                            <span class="detail-view-label pe-2"><i class="fas fa-calendar-plus text-muted me-2"></i>Created At:</span>
                                            <span class="detail-view-value">
                                                {{ $user->created_at?->format('d M, Y h:i A') ?? '--' }}
                                            </span>
                                        </div>

                                        <!-- Email -->
                                        <div class="col-md-6 detail-view-row">
                                            <span class="detail-view-label pe-2"><i class="fas fa-envelope text-muted me-2"></i>Email:</span>
                                            <span class="detail-view-value">
                                                @if($user->email)
                                                    <a href="mailto:{{ $user->email }}" class="text-decoration-none link-hover">
                                                        {{ $user->email }}
                                                    </a>
                                                @else
                                                    --
                                                @endif
                                            </span>
                                        </div>

                                        <!-- Phone -->
                                        <div class="col-md-6 detail-view-row">
                                            <span class="detail-view-label pe-2"><i class="fas fa-phone-alt text-muted me-2"></i>Phone Number:</span>
                                            <span class="detail-view-value">
                                                @if($user->phone)
                                                    <a href="tel:{{ $user->phone }}" class="text-decoration-none link-hover">
                                                        {{ $user->phone }}
                                                    </a>
                                                @else
                                                    --
                                                @endif
                                            </span>
                                        </div>

                                        <!-- WhatsApp -->
                                        <div class="col-md-6 detail-view-row">
                                            <span class="detail-view-label pe-2"><i class="fab fa-whatsapp text-muted me-2"></i>WhatsApp Number:</span>
                                            <span class="detail-view-value">
                                                @if($user->whatsapp)
                                                    <a href="https://wa.me/{{ $user->whatsapp }}" 
                                                       target="_blank" 
                                                       class="text-decoration-none link-hover">
                                                        {{ $user->whatsapp }}
                                                    </a>
                                                @else
                                                    --
                                                @endif
                                            </span>
                                        </div>

                                        <!-- Role -->
                                        <div class="col-md-6 detail-view-row">
                                            <span class="detail-view-label pe-2"><i class="fas fa-user-tag text-muted me-2"></i>Role:</span>
                                            <span class="detail-view-value">
                                                {{ $user->roles->pluck('name')->map(fn($role) => ucfirst($role))->implode(', ') ?: 'Sub Agent' }}
                                            </span>
                                        </div>

                                        <!-- Address -->
                                        <div class="col-md-6 detail-view-row">
                                            <span class="detail-view-label pe-2"><i class="fas fa-map-marker-alt text-muted me-2"></i>Address:</span>
                                            <span class="detail-view-value">{{ $user->address ?: '--' }}</span>
                                        </div>

                                        <!-- Status -->
                                        <div class="col-md-6 detail-view-row">
                                            <span class="detail-view-label pe-2"><i class="fas fa-toggle-on text-muted me-2"></i>Status:</span>
                                            <span class="detail-view-value">
                                                <span class="badge {{ ($user->is_active ?? true) ? 'bg-success' : 'bg-secondary' }} rounded-pill px-3">
                                                    {{ ($user->is_active ?? true) ? 'Active' : 'Inactive' }}
                                                </span>
                                            </span>
                                        </div>

                                        <!-- Bank Detail -->
                                        <div class="col-md-6 detail-view-row">
                                            <span class="detail-view-label pe-2"><i class="fas fa-university text-muted me-2"></i>Bank Detail:</span>
                                            <span class="detail-view-value">
                                                @if(!empty($user->bank_detail_path))
                                                    <a href="{{ asset('storage/' . $user->bank_detail_path) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                                        <i class="fas fa-file-alt me-1"></i>View Bank Detail
                                                    </a>
                                                @else
                                                    --
                                                @endif
                                            </span>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Commission Financial Metrics -->
                        <div class="mt-5 pt-3 border-top">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div>
                                    <h5 class="fw-bold mb-1"><i class="fa-solid fa-wallet text-primary me-2"></i>Commission Overview</h5>
                                    <p class="text-muted small mb-0">Earnings and withdrawal summary for this sub agent</p>
                                </div>
                            </div>

                            <div class="row g-3 mb-4">
                                <div class="col-sm-6 col-lg-3">
                                    <div class="card border rounded-3 p-3 bg-light h-100 shadow-none">
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="rounded-circle bg-primary bg-opacity-10 text-primary p-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                                <i class="fa-solid fa-indian-rupee-sign fs-5"></i>
                                            </div>
                                            <div>
                                                <div class="text-muted small">Total Commission Earned</div>
                                                <div class="h5 fw-bold mb-0">₹{{ number_format($totalEarned ?? 0, 2) }}</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-lg-3">
                                    <div class="card border rounded-3 p-3 bg-light h-100 shadow-none">
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="rounded-circle bg-success bg-opacity-10 text-success p-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                                <i class="fa-solid fa-circle-check fs-5"></i>
                                            </div>
                                            <div>
                                                <div class="text-muted small">Available Balance</div>
                                                <div class="h5 fw-bold mb-0 text-success">₹{{ number_format($availableBalance ?? 0, 2) }}</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-lg-3">
                                    <div class="card border rounded-3 p-3 bg-light h-100 shadow-none">
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="rounded-circle bg-warning bg-opacity-10 text-warning p-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                                <i class="fa-solid fa-clock-rotate-left fs-5"></i>
                                            </div>
                                            <div>
                                                <div class="text-muted small">Pending Payouts</div>
                                                <div class="h5 fw-bold mb-0 text-warning">₹{{ number_format($pendingWithdrawalAmount ?? 0, 2) }}</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-lg-3">
                                    <div class="card border rounded-3 p-3 bg-light h-100 shadow-none">
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="rounded-circle bg-info bg-opacity-10 text-info p-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                                <i class="fa-solid fa-money-bill-transfer fs-5"></i>
                                            </div>
                                            <div>
                                                <div class="text-muted small">Total Withdrawn / Paid</div>
                                                <div class="h5 fw-bold mb-0">₹{{ number_format($totalWithdrawnApproved ?? 0, 2) }}</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Commission Entries List -->
                            <div class="card border rounded-3 overflow-hidden shadow-none">
                                <div class="card-header bg-white py-3 px-3 d-flex justify-content-between align-items-center">
                                    <h6 class="fw-bold mb-0"><i class="fa-solid fa-list-check me-2 text-muted"></i>Commission Entries</h6>
                                    <span class="badge bg-secondary rounded-pill">{{ count($commissionEntries ?? []) }} entries</span>
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th class="ps-3" style="width: 60px;">#</th>
                                                <th>Policy Number</th>
                                                <th>Premium (₹)</th>
                                                <th>Commission (₹)</th>
                                                <th>Commission %</th>
                                                <th>Payment Status</th>
                                                <th>Entry Date</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($commissionEntries ?? [] as $idx => $entry)
                                                <tr>
                                                    <td class="ps-3 text-muted">{{ $idx + 1 }}</td>
                                                    <td class="fw-semibold">
                                                        {{ $entry->policy?->policy_number_no ?? $entry->policy?->policy_number ?? ('Policy #' . $entry->policy_id) }}
                                                    </td>
                                                    <td>₹{{ number_format($entry->premium_amount ?? 0, 2) }}</td>
                                                    <td class="fw-bold text-dark">₹{{ number_format($entry->commission_amount ?? 0, 2) }}</td>
                                                    <td>
                                                        {{ $entry->commission_percentage !== null ? number_format($entry->commission_percentage, 2) . '%' : 'Fixed' }}
                                                    </td>
                                                    <td>
                                                        @if($entry->payment_status === 'paid')
                                                            <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2.5 py-1">Paid</span>
                                                        @elseif($entry->payment_status === 'pending')
                                                            <span class="badge bg-warning-subtle text-warning border border-warning-subtle rounded-pill px-2.5 py-1">Pending</span>
                                                        @else
                                                            <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle rounded-pill px-2.5 py-1">{{ ucfirst($entry->payment_status ?? 'Pending') }}</span>
                                                        @endif
                                                    </td>
                                                    <td class="text-muted small">
                                                        {{ $entry->entry_date ? \Carbon\Carbon::parse($entry->entry_date)->format('d M, Y') : '--' }}
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="7" class="text-center py-4 text-muted">
                                                        <i class="fa-solid fa-receipt fs-3 d-block mb-2 text-secondary opacity-50"></i>
                                                        No commission entries found for this sub agent.
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- KYC Documents Section -->
                        <div class="mt-5 pt-3 border-top">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div>
                                    <h5 class="fw-bold mb-1"><i class="fa-solid fa-id-card text-primary me-2"></i>KYC Documents</h5>
                                    <p class="text-muted small mb-0">Identity and banking proofs uploaded by this sub agent</p>
                                </div>
                                @if(!empty($kyc?->kyc_status))
                                    <span class="badge bg-success-subtle text-success fs-6 fw-normal px-3 py-1 border border-success-subtle rounded-pill">
                                        {{ ucfirst($kyc->kyc_status) }}
                                    </span>
                                @endif
                            </div>

                            @php
                                $kycFields = [
                                    'aadhaar_card' => [
                                        'title'     => 'Aadhaar Card',
                                        'icon'      => 'fa-id-card',
                                        'num_field' => 'aadhaar_number',
                                        'num_label' => 'Aadhaar No.',
                                    ],
                                    'pan_card'     => [
                                        'title'     => 'PAN Card',
                                        'icon'      => 'fa-address-card',
                                        'num_field' => 'pan_number',
                                        'num_label' => 'PAN No.',
                                    ],
                                    'passbook'     => [
                                        'title'     => 'Bank Passbook',
                                        'icon'      => 'fa-book',
                                        'num_field' => 'account_number',
                                        'num_label' => 'A/C No.',
                                    ],
                                    'cheque'       => [
                                        'title'     => 'Bank Cheque',
                                        'icon'      => 'fa-money-check',
                                        'num_field' => 'cheque_number',
                                        'num_label' => 'Cheque No.',
                                    ],
                                ];
                                $hasAnyKyc = false;
                                foreach (array_keys($kycFields) as $kKey) {
                                    if (!empty($kyc?->{$kKey}) || !empty($kyc?->{$kycFields[$kKey]['num_field']})) {
                                        $hasAnyKyc = true;
                                        break;
                                    }
                                }
                            @endphp

                            @if($hasAnyKyc)
                                <div class="row g-3">
                                    @foreach($kycFields as $fieldKey => $info)
                                        @php
                                            $val = $kyc?->{$fieldKey};
                                            $files = [];
                                            if (!empty($val)) {
                                                $decoded = is_string($val) ? json_decode($val, true) : (array) $val;
                                                $files = is_array($decoded) ? $decoded : [$val];
                                            }
                                            $numVal = $kyc?->{$info['num_field']};
                                        @endphp
                                        <div class="col-md-6 col-lg-3">
                                            <div class="border rounded-3 p-3 bg-light h-100 d-flex flex-column justify-content-between">
                                                <div>
                                                    <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                                                        <div class="d-flex align-items-center gap-2">
                                                            <i class="fa-solid {{ $info['icon'] }} text-primary"></i>
                                                            <span class="fw-bold text-dark">{{ $info['title'] }}</span>
                                                        </div>
                                                    </div>

                                                    @if(!empty($numVal))
                                                        <div class="p-2 mb-2 bg-white rounded border border-primary-subtle">
                                                            <span class="text-muted small d-block" style="font-size: 0.72rem;">{{ $info['num_label'] }}</span>
                                                            <span class="fw-bold text-dark font-monospace" style="font-size: 0.88rem;">{{ $numVal }}</span>
                                                        </div>
                                                    @endif

                                                    @if(!empty($files))
                                                        <div class="d-flex flex-column gap-2 mt-2">
                                                            @foreach($files as $fileName)
                                                                @php
                                                                    $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                                                                    $filePath = 'uploads/kyc/' . $fileName;
                                                                    $fileUrl = asset($filePath);
                                                                @endphp
                                                                <div class="border rounded-2 p-2 bg-white text-center shadow-sm">
                                                                    @if(in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'jfif']))
                                                                        <a href="{{ $fileUrl }}" target="_blank">
                                                                            <img src="{{ $fileUrl }}" alt="{{ $info['title'] }}" class="rounded mb-2" style="width: 100%; height: 110px; object-fit: cover;">
                                                                        </a>
                                                                    @elseif($ext === 'pdf')
                                                                        <div class="d-flex flex-column align-items-center justify-content-center py-3 text-danger">
                                                                            <i class="fa-solid fa-file-pdf fs-1 mb-1"></i>
                                                                            <span class="small">PDF Document</span>
                                                                        </div>
                                                                    @else
                                                                        <div class="d-flex flex-column align-items-center justify-content-center py-3 text-secondary">
                                                                            <i class="fa-solid fa-file fs-1 mb-1"></i>
                                                                            <span class="small">Attachment</span>
                                                                        </div>
                                                                    @endif
                                                                    <a href="{{ $fileUrl }}" target="_blank" class="btn btn-sm btn-outline-dark-blue w-100">
                                                                        <i class="fa-solid fa-eye me-1"></i> View Document
                                                                    </a>
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    @else
                                                        <div class="text-center py-3 text-muted small">
                                                            <i class="fa-solid fa-file-excel text-secondary opacity-50 d-block fs-5 mb-1"></i>
                                                            No document file uploaded
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-4 text-muted bg-light rounded-3 border">
                                    <i class="fa-solid fa-id-card fs-2 text-secondary opacity-50 d-block mb-2"></i>
                                    <span>No KYC documents uploaded by this sub agent yet.</span>
                                </div>
                            @endif
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
