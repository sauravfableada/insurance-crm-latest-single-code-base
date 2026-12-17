@extends('layouts.app')

@section('title', $title)

@section('content')
<div class="container-fluid py-3">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1 text-muted" style="font-size: 13px;">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}" class="text-decoration-none text-muted">
                            <i class="fa-solid fa-house me-1"></i> Dashboard
                        </a>
                    </li>
                    <li class="breadcrumb-item active fw-semibold" aria-current="page">{{ $title }}</li>
                </ol>
            </nav>
            <h3 class="fw-bold mb-0 d-flex align-items-center gap-2 legal-policy-title">
                <i class="{{ $icon }}"></i>
                <span>{{ $title }}</span>
            </h3>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4 p-md-5 legal-policy-content">
            @if(!empty($contentHtml))
                {!! $contentHtml !!}
            @else
                <div class="text-center py-5 text-muted">
                    <i class="fa-solid fa-circle-exclamation fa-2x mb-3 text-warning"></i>
                    <p class="mb-0">Unable to load {{ $title }} at the moment. Please try again later.</p>
                </div>
            @endif
        </div>
    </div>
</div>

<style>
    .legal-policy-title {
        color: #1e293b;
    }
    .legal-policy-content h1,
    .legal-policy-content h2 {
        font-size: 1.15rem;
        font-weight: 700;
        color: #1e293b;
        margin-top: 1.1rem;
        margin-bottom: 0.6rem;
    }
    .legal-policy-content h3,
    .legal-policy-content h4 {
        font-size: 1rem;
        font-weight: 600;
        color: #1e293b;
        margin-top: 1rem;
        margin-bottom: 0.5rem;
    }
    .legal-policy-content p {
        color: #475569;
        line-height: 1.7;
        margin-bottom: 1rem;
    }
    .legal-policy-content ol,
    .legal-policy-content ul {
        padding-left: 1.5rem;
        margin-bottom: 1.25rem;
        color: #334155;
    }
    .legal-policy-content li {
        margin-bottom: 0.65rem;
        line-height: 1.65;
    }
    .legal-policy-content .contact {
        margin-top: 1.5rem;
        padding: 1rem 1.25rem;
        background-color: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 0.75rem;
    }
    .legal-policy-content .contact p {
        margin-bottom: 0.25rem;
    }
    .legal-policy-content .note {
        font-size: 0.875rem;
        color: #64748b;
        margin-top: 1rem;
        margin-bottom: 0;
    }

    [data-theme="dark"] .legal-policy-title,
    [data-theme="dark"] .legal-policy-content h1,
    [data-theme="dark"] .legal-policy-content h2,
    [data-theme="dark"] .legal-policy-content h3,
    [data-theme="dark"] .legal-policy-content h4,
    [data-theme="dark"] .legal-policy-content h5,
    [data-theme="dark"] .legal-policy-content h6,
    [data-theme="dark"] .legal-policy-content strong {
        color: #f8fafc;
    }
    [data-theme="dark"] .legal-policy-content p,
    [data-theme="dark"] .legal-policy-content ol,
    [data-theme="dark"] .legal-policy-content ul,
    [data-theme="dark"] .legal-policy-content li {
        color: #e2e8f0;
    }
    [data-theme="dark"] .legal-policy-content .contact {
        background-color: rgba(255, 255, 255, 0.05);
        border-color: rgba(255, 255, 255, 0.12);
    }
    [data-theme="dark"] .legal-policy-content .note {
        color: #94a3b8;
    }
</style>
@endsection
