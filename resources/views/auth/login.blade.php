@extends('layouts.app')

@section('content')
    <style>
    </style> 
    <div class="min-vh-100 d-flex align-items-center position-relative overflow-hidden"
        style="background: linear-gradient(135deg, #f8fafc 0%, #e0e7ff 100%);">

        <div class="position-absolute top-0 start-0 w-100 h-100" style="z-index: 1; opacity: 0.85;">
            <svg width="100%" height="100%" viewBox="0 0 1440 320" preserveAspectRatio="none"
                style="position: absolute; bottom: 0;">

                <!-- Dark Blue Wave Layer 1 -->
                <path fill="#1e3a8a" fill-opacity="0.75"
                    d="M0,192L48,197.3C96,203,192,213,288,213.3C384,213,480,203,576,186.7C672,171,768,149,864,154.7C960,160,1056,192,1152,197.3C1248,203,1344,181,1392,170.7L1440,160L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z">
                </path>

                <!-- Dark Blue Wave Layer 2 (slightly different shade) -->
                <path fill="#1e40af" fill-opacity="0.65"
                    d="M0,256L48,240C96,224,192,192,288,186.7C384,181,480,203,576,213.3C672,224,768,224,864,202.7C960,181,1056,139,1152,122.7C1248,107,1344,117,1392,122.7L1440,128L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z">
                </path>
            </svg>
        </div>

        <div class="container position-relative" style="z-index: 2;">
            <div class="row justify-content-center">
                <div class="col-12 d-flex justify-content-center">
                    <div class="card login-card border-0 shadow-lg rounded-4 overflow-hidden">
                        <div class="card-body p-4 p-sm-4 p-md-4 py-md-4">

                            <!-- Header -->
                            <div class="text-center">
                                <img src="{{ env('PUBLIC_PATH') ? '/' . trim(env('PUBLIC_PATH'), '/') . '/logo/fableadLogo.png' : '/logo/fableadLogo.png' }}"
                                    alt="Fablead Logo" class="mb-2 mb-md-3 logo-img">
                                <p class="text-muted mb-0 small-desc">Welcome to Fablead Insurance CRM. Manage clients,
                                    policies, and renewals with ease.</p>
                            </div>

                            <div class="my-2 my-md-2">
                                <div class="d-flex align-items-center gap-2">
                                    <hr class="flex-grow-1 border-1 border-secondary">
                                    <span class="login-title px-1" style="color: #17234a">Login</span>
                                    <hr class="flex-grow-1 border-1 border-secondary">
                                </div>
                            </div>

                            <form id="loginForm" novalidate method="POST" action="{{ route('login.post') }}">
                                @csrf
                                <div id="loginAlert" class="alert alert-danger d-none" role="alert"></div>

                                <!-- Username, Email or Mobile Number -->
                                <div class="mb-3 mb-md-3">
                                    <label for="email" class="form-label fw-medium ps-2">Username or Email</label>
                                    <input id="email" type="text" class="form-control form-control-lg" name="email"
                                        value="{{ old('username', old('email')) }}" placeholder="Enter username or email" required autofocus>
                                </div>

                                <!-- Password -->
                                <div class="mb-3 mb-md-3">
                                    <label for="password" class="form-label fw-medium ps-2">Password</label>
                                    <div class="position-relative">
                                        <input id="password" type="password" class="form-control form-control-lg pe-5"
                                            name="password" placeholder="Enter password" required>
                                        <button
                                            class="btn border-0 position-absolute end-0 top-50 translate-middle-y text-muted"
                                            type="button" id="togglePassword" style="background: transparent;">
                                            <svg id="icon-eye-slash" xmlns="http://www.w3.org/2000/svg" width="20"
                                                height="20" fill="currentColor" class="bi bi-eye-slash d-none"
                                                viewBox="0 0 16 16">
                                                <path
                                                    d="M13.359 11.238C15.06 9.72 16 8 16 8s-3-5.5-8-5.5a7 7 0 0 0-2.79.588l.77.771A6 6 0 0 1 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13 13 0 0 1 14.828 8q-.086.13-.195.288c-.335.48-.83 1.12-1.465 1.755q-.247.248-.517.486z" />
                                                <path
                                                    d="M11.297 9.176a3.5 3.5 0 0 0-4.474-4.474l.823.823a2.5 2.5 0 0 1 2.829 2.829zm-2.943 1.299.822.822a3.5 3.5 0 0 1-4.474-4.474l.823.823a2.5 2.5 0 0 0 2.829 2.829" />
                                                <path
                                                    d="M3.35 5.47q-.27.24-.518.487A13 13 0 0 0 1.172 8l.195.288c.335.48.83 1.12 1.465 1.755C4.121 11.332 5.881 12.5 8 12.5c.716 0 1.39-.133 2.02-.36l.77.772A7 7 0 0 1 8 13.5C3 13.5 0 8 0 8s.939-1.721 2.641-3.238l.708.709zm10.296 8.884-12-12 .708-.708 12 12z" />
                                            </svg>
                                            <svg id="icon-eye" xmlns="http://www.w3.org/2000/svg" width="20"
                                                height="20" fill="currentColor" class="bi bi-eye" viewBox="0 0 16 16">
                                                <path
                                                    d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8M1.173 8a13 13 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5s3.879 1.168 5.168 2.457A13 13 0 0 1 14.828 8q-.086.13-.195.288c-.335.48-.83 1.12-1.465 1.755C11.879 11.332 10.119 12.5 8 12.5s-3.879-1.168-5.168-2.457A13 13 0 0 1 1.172 8z" />
                                                <path
                                                    d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5M4.5 8a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0" />
                                            </svg>
                                        </button>
                                    </div>
                                </div>

                                <!-- Login Button -->
                                <div class="d-grid">
                                    <button type="submit" class="btn btn-lg fw-semibold text-white"
                                        style="background: linear-gradient(135deg, #2b3a69, #182244); border: none;">
                                        Sign In
                                    </button>
                                </div>
                            </form>

                            <div class="d-flex justify-content-center justify-content-sm-between align-items-center flex-wrap flex-sm-nowrap gap-2 mt-2 mb-1 px-1 login-policy-strip" style="font-size: 0.74rem;">
                                <a href="javascript:void(0)" class="text-decoration-none text-muted login-policy-link" data-policy-key="refund_cancellation_policy" data-policy-title="No Refund &amp; Cancellation Policy">
                                    No Refund &amp; Cancellation Policy
                                </a>
                                <div class="d-flex align-items-center gap-1 text-muted">
                                    <a href="javascript:void(0)" class="text-decoration-none text-muted login-policy-link" data-policy-key="terms_and_conditions" data-policy-title="Terms &amp; Conditions">
                                        Terms &amp; Conditions
                                    </a>
                                    <span>|</span>
                                    <a href="javascript:void(0)" class="text-decoration-none text-muted login-policy-link" data-policy-key="privacy_policy" data-policy-title="Privacy Policy">
                                        Privacy Policy
                                    </a>
                                </div>
                            </div>

                            @php
                                $loginHelpline = helpline_settings();
                            @endphp
                            @if($loginHelpline['is_active'] ?? true)
                                <div class="helpline-login-strip" style="gap: 8px;">
                                    <span><i class="fas fa-headset me-1"></i><strong>Helpline Support</strong>
                                        <small class="d-block mt-1" style="white-space: nowrap; font-size: 0.64rem;">Mon–Fri: {{ $loginHelpline['schedule']['mon_fri']['time_text'] ?? '10:00 AM – 6:00 PM' }} |
                                            Sat: {{ $loginHelpline['schedule']['saturday']['time_text'] ?? '10:00 AM – 1:00 PM' }}</small>
                                    </span>
                                    <a href="tel:{{ $loginHelpline['phone_href'] ?? '+919824734531' }}" style="white-space: nowrap; font-size: 0.78rem;">
                                        <i class="fas fa-phone-alt me-1"></i>{{ $loginHelpline['phone'] ?? '+91 9824734531' }}
                                    </a>
                                </div>
                            @endif

                            <footer class="mt-2 text-center text-muted login-footer">
                                &copy; {{ date('Y') }} Copyright - <a href="https://www.fableadtechnolabs.com/"
                                    target="_blank" rel="noopener noreferrer" class="text-muted">Fablead Developers
                                    Technolab</a>
                            </footer>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .card {
            border-radius: 20px !important;
        }

        .login-card {
            width: 100%;
            max-width: 450px;
        }

        .login-card .card-body {
            padding: 1.25rem 1.75rem !important;
        }

        .form-control {
            border-radius: 10px;
            border: 2px solid #e2e8f0;
            padding: 8px 14px;
        }

        @media (min-width: 768px) {
            .form-control {
                padding: 8px 16px;
            }
        }

        .form-control:focus {
            border-color: #17234a;
            box-shadow: 0 0 0 4px rgba(27, 28, 77, 0.12);
        }

        .logo-img {
            max-height: 46px;
            height: auto;
        }

        .small-desc {
            font-size: 0.85rem;
            line-height: 1.4;
        }

        .login-title {
            font-size: 1.25rem;
            font-weight: 500;
        }

        .login-footer {
            font-size: 0.75rem;
        }

        @media (min-width: 768px) {
            .logo-img {
                max-height: 80px;
            }

            .small-desc {
                font-size: 0.95rem;
            }

            .login-title {
                font-size: 1.75rem;
            }

            .login-footer {
                font-size: 0.875rem;
            }
        }
    </style>
    <script
        src="{{ (env('PUBLIC_PATH') ? '/' . trim(env('PUBLIC_PATH'), '/') . '/assets/js/login.js' : '/assets/js/login.js') }}?v={{ filemtime(public_path('assets/js/login.js')) }}">
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const togglePassword = document.getElementById('togglePassword');
            const iconEye = document.getElementById('icon-eye');
            const iconEyeSlash = document.getElementById('icon-eye-slash');

            if (togglePassword) {
                togglePassword.addEventListener('click', function(e) {
                    const password = document.getElementById('password');
                    if (password.getAttribute('type') === 'password') {
                        password.setAttribute('type', 'text');
                        iconEye.classList.add('d-none');
                        iconEyeSlash.classList.remove('d-none');
                    } else {
                        password.setAttribute('type', 'password');
                        iconEyeSlash.classList.add('d-none');
                        iconEye.classList.remove('d-none');
                    }
                });
            }
        });
    </script>

    @php
        $expData = session()->has('expired_plan_data') || isset($expiredPlanData)
            ? array_replace(session('expired_plan_data', []), $expiredPlanData ?? [])
            : null;
    @endphp
    @if($expData !== null)
        @php
            $schedule = $expData['schedule'] ?? [];
            $cycles = (int) ($schedule['total_cycles'] ?? 0);
            $unitAmount = (float) ($schedule['unit_renewal_amount'] ?? 0);
            $baseAmount = (float) ($schedule['expected_base_amount'] ?? 0);
            $taxAmount = (float) ($schedule['expected_tax_amount'] ?? 0);
            $totalAmount = (float) ($schedule['expected_total_amount'] ?? 0);
            $billingCycle = strtolower($expData['billing_cycle'] ?? '');
            $cycleLabel = match (true) {
                in_array($billingCycle, ['month', 'monthly', '1 month']) => $cycles === 1 ? 'month' : 'months',
                in_array($billingCycle, ['year', 'yearly', 'annual', 'annually', '1 year']) => $cycles === 1 ? 'year' : 'years',
                default => $cycles === 1 ? 'cycle' : 'cycles',
            };
            $formatDate = fn ($date) => preg_match('/^\d{4}-\d{2}-\d{2}$/D', (string) $date)
                ? \Carbon\Carbon::parse($date)->format('d-m-Y')
                : ($date ?: 'Unavailable');
            $canRenew = $totalAmount > 0 && $cycles > 0;
        @endphp
        <style>
            #expiredPlanModal {
                --bs-modal-width: 460px;
                --bs-modal-color: #1e293b;
                --bs-modal-border-radius: 20px;
            }
            #expiredPlanModal .expiry-icon {
                display: grid;
                width: 58px;
                height: 58px;
                place-items: center;
                border-radius: 50%;
                background: #f43f48;
                color: white;
                font-size: 30px;
                box-shadow: 0 8px 18px #f43f4840;
            }
            #expiredPlanModal .expiry-details {
                border-left: 4px solid #f43f48;
                background: #f5f7fa;
            }
            #expiredPlanModal .expiry-details dt {
                color: #475569;
                font-weight: 500;
            }
            #expiredPlanModal .expiry-details dd {
                text-align: right;
                overflow-wrap: anywhere;
            }
            #expiredPlanModal .expiry-math {
                background: #fff6eb;
                border: 1px solid #fed7aa;
                color: #9a3412;
            }
            #expiredPlanModal .expiry-renew {
                --bs-btn-color: #fff;
                --bs-btn-bg: #c2410c;
                --bs-btn-border-color: #c2410c;
                --bs-btn-hover-color: #fff;
                --bs-btn-hover-bg: #9a3412;
                --bs-btn-hover-border-color: #9a3412;
                --bs-btn-active-color: #fff;
                --bs-btn-active-bg: #9a3412;
                --bs-btn-active-border-color: #9a3412;
                --bs-btn-disabled-color: #fff;
                --bs-btn-disabled-bg: #c2410c;
                --bs-btn-disabled-border-color: #c2410c;
                --bs-btn-focus-shadow-rgb: 194, 65, 12;
            }
            #expiredPlanModal .expiry-support {
                background: #fff5f5;
                border: 1px dashed #fca5a5;
            }
            #expiredPlanModal .expiry-support h3 {
                color: #9a3412;
            }
        </style>
        <div class="modal fade" id="expiredPlanModal" tabindex="-1" aria-labelledby="expiredPlanTitle" aria-describedby="expiredPlanDescription" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content border-0 shadow-lg">
                    <div class="modal-body p-4 position-relative">
                        <button type="button" class="btn-close position-absolute end-0 top-0 m-3" data-bs-dismiss="modal" aria-label="Close"></button>
                        <div class="expiry-icon mx-auto mb-3 fw-bold" aria-hidden="true">!</div>
                        <h2 class="h4 text-center fw-bold" id="expiredPlanTitle">Subscription Plan Expired</h2>
                        <p class="small text-center text-secondary mb-3" id="expiredPlanDescription">Renew your subscription to continue using Insurance CRM.</p>

                        <div class="expiry-details rounded-3 p-3 mb-3 small">
                            <dl class="mb-0">
                                <div class="d-flex justify-content-between gap-3 mb-2">
                                    <dt>Plan</dt>
                                    <dd class="fw-bold text-danger mb-0">{{ $expData['plan_name'] ?? 'Subscription plan' }}</dd>
                                </div>
                                <div class="d-flex justify-content-between gap-3 mb-2">
                                    <dt>Expired on</dt>
                                    <dd class="fw-bold text-danger mb-0">{{ $formatDate($expData['end_date'] ?? null) }}</dd>
                                </div>
                                <div class="d-flex justify-content-between gap-3">
                                    <dt>Status</dt>
                                    <dd class="mb-0"><span class="badge text-bg-danger">Expired</span></dd>
                                </div>
                                @if($canRenew)
                                    <div class="d-flex justify-content-between gap-3 mt-2 pt-2 border-top">
                                        <dt>Renewed through</dt>
                                        <dd class="fw-bold mb-0">{{ $formatDate($schedule['suggested_end_date'] ?? null) }}</dd>
                                    </div>
                                    <div class="d-flex justify-content-between gap-3 mt-2">
                                        <dt>Total payable</dt>
                                        <dd class="fw-bold text-danger mb-0">&#8377;{{ number_format($totalAmount, 2) }}</dd>
                                    </div>
                                @endif
                            </dl>
                            @if($canRenew)
                                <div class="expiry-math d-flex flex-wrap justify-content-between gap-1 rounded-2 mt-2 px-2 py-2">
                                    <span class="fw-semibold"><i class="bi bi-calculator me-1" aria-hidden="true"></i> Renewal calculation</span>
                                    <strong>&#8377;{{ number_format($unitAmount, 2) }} &times; {{ $cycles }} {{ $cycleLabel }} = &#8377;{{ number_format($baseAmount, 2) }}</strong>
                                    @if($taxAmount > 0)
                                        <span class="w-100 text-end">GST + &#8377;{{ number_format($taxAmount, 2) }}</span>
                                    @endif
                                </div>
                            @endif
                        </div>

                        @if($canRenew)
                            <button type="button" id="expiredModalRenewBtn" class="btn expiry-renew w-100 fw-bold py-2 mb-3">
                                <i class="bi bi-arrow-repeat me-1" aria-hidden="true"></i>
                                <span>Renew Plan Now (&#8377;{{ number_format($totalAmount, 2) }})</span>
                            </button>
                            <p id="expiredPaymentMessage" class="small text-danger d-none" role="alert"></p>
                        @else
                            <p class="small text-secondary">The renewal quote is unavailable. Contact support for help renewing.</p>
                        @endif

                        <aside class="expiry-support rounded-3 p-3 small">
                            <h3 class="h6 fw-bold mb-2">Contact us to renew</h3>
                            <a class="d-block link-dark text-break mb-1" href="tel:+919824734531">
                                <i class="bi bi-telephone me-2" aria-hidden="true"></i>+91 9824734531
                            </a>
                            <a class="d-block link-dark text-break" href="mailto:info@fableadtechnolabs.com">
                                <i class="bi bi-envelope me-2" aria-hidden="true"></i>info@fableadtechnolabs.com
                            </a>
                        </aside>
                    </div>
                </div>
            </div>
        </div>
        @if($canRenew)
            <script src="https://checkout.razorpay.com/v1/checkout.js" defer></script>
        @endif
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const modal = document.getElementById('expiredPlanModal');
                bootstrap.Modal.getOrCreateInstance(modal).show();

                const renewButton = document.getElementById('expiredModalRenewBtn');
                if (!renewButton) return;

                const buttonLabel = renewButton.querySelector('span');
                const originalLabel = buttonLabel.textContent;
                const paymentMessage = document.getElementById('expiredPaymentMessage');
                let paymentToVerify = null;

                async function post(url, data) {
                    const response = await fetch(url, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': @json(csrf_token()),
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify(data),
                    });
                    const result = await response.json().catch(() => null);
                    if (!response.ok || !result?.success) {
                        throw new Error(result?.message || 'The payment service is unavailable. Please try again.');
                    }
                    return result;
                }

                function resetButton() {
                    renewButton.disabled = false;
                    buttonLabel.textContent = paymentToVerify ? 'Retry payment verification' : originalLabel;
                }

                function showError(error) {
                    paymentMessage.textContent = error.message;
                    paymentMessage.classList.remove('d-none');
                    resetButton();
                }

                async function verifyPayment() {
                    renewButton.disabled = true;
                    buttonLabel.textContent = 'Verifying payment…';
                    paymentMessage.classList.add('d-none');
                    try {
                        await post(@json(route('expired.razorpay.verify')), paymentToVerify);
                        window.location.assign(@json(route('login')));
                    } catch (error) {
                        showError(error);
                    }
                }

                renewButton.addEventListener('click', async function () {
                    if (paymentToVerify) {
                        await verifyPayment();
                        return;
                    }

                    paymentMessage.classList.add('d-none');
                    renewButton.disabled = true;
                    buttonLabel.textContent = 'Opening checkout…';

                    try {
                        if (typeof Razorpay !== 'function') {
                            throw new Error('Checkout could not load. Refresh this page and try again.');
                        }

                        const { order } = await post(@json(route('expired.razorpay.createOrder')), {});
                        const checkout = new Razorpay({
                            key: order.key,
                            order_id: order.id,
                            amount: order.amount,
                            currency: order.currency,
                            name: order.name || 'Insurance CRM',
                            description: 'Subscription renewal',
                            modal: {
                                ondismiss: function () {
                                    if (!paymentToVerify) resetButton();
                                },
                            },
                            handler: function (payment) {
                                paymentToVerify = {
                                    razorpay_order_id: payment.razorpay_order_id,
                                    razorpay_payment_id: payment.razorpay_payment_id,
                                    razorpay_signature: payment.razorpay_signature,
                                };
                                verifyPayment();
                            }
                        });
                        checkout.open();
                    } catch (error) {
                        showError(error);
                    }
                });
            });
        </script>
    @endif

    <!-- Legal Policy Modal -->
    <div class="modal fade" id="legalPolicyModal" tabindex="-1" aria-labelledby="legalPolicyModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-header border-bottom px-4 py-3">
                    <h5 class="modal-title fw-bold text-dark" id="legalPolicyModalTitle">Policy</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body px-4 py-3 login-policy-modal-body legal-policy-content" id="legalPolicyModalBody" style="font-size: 0.94rem; line-height: 1.65; color: #334155;">
                </div>
            </div>
        </div>
    </div>
    <style>
        .login-policy-link:hover {
            color: #182244 !important;
            text-decoration: underline !important;
        }
        @media (min-width: 576px) {
            .login-policy-strip {
                white-space: nowrap;
            }
        }
        @media (max-width: 575.98px) {
            .helpline-login-strip {
                flex-direction: column !important;
                align-items: center !important;
                text-align: center !important;
                gap: 6px !important;
                padding: 10px 12px !important;
            }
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
    </style>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            let cachedPolicies = @json(app(\App\Http\Controllers\LegalPolicyController::class)->getPoliciesData());
            const policyModalEl = document.getElementById('legalPolicyModal');
            const policyModalTitle = document.getElementById('legalPolicyModalTitle');
            const policyModalBody = document.getElementById('legalPolicyModalBody');

            document.querySelectorAll('.login-policy-link').forEach(function (link) {
                link.addEventListener('click', function () {
                    const key = this.getAttribute('data-policy-key');
                    const title = this.getAttribute('data-policy-title');
                    policyModalTitle.textContent = title;
                    const html = cachedPolicies && cachedPolicies[key] ? cachedPolicies[key] : '';
                    policyModalBody.innerHTML = html || '<p class="text-muted mb-0">Unable to load policy at the moment. Please try again later.</p>';

                    const modal = bootstrap.Modal.getOrCreateInstance(policyModalEl);
                    modal.show();
                });
            });
        });
    </script>
@endsection
