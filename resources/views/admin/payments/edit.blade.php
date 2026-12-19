@extends('admin.layouts.app')

@section('title', 'Record Payment')
@section('page', 'Payments / Record Payment')

@section('content')

<link rel="stylesheet" href="{{ asset('css/payments.css') }}">

@php
    $reservation = $payment->reservation;

    $isCancelled = $reservation->status === 'cancelled';

    $isPaid = $payment->payment_status === 'paid';

    $totalAmount = (float) $reservation->total_price;

    $previouslyPaid = (float) $payment->amount;

    $remainingAmount = max(
        0,
        round($totalAmount - $previouslyPaid, 2)
    );

    $nights = (int) $reservation->check_in->diffInDays(
        $reservation->check_out
    );

    $selectedMethod = old(
        'payment_method',
        $payment->payment_method
    );
@endphp

<div class="page-heading">

    <div>

        <span class="eyebrow">BOOKING MANAGEMENT</span>

        <h1>Record Payment</h1>

        <p class="page-description">
            Record a new payment transaction for
            {{ $reservation->booking_code }}.
        </p>

    </div>

    <a href="{{ route('admin.payments.show', $payment) }}"
       class="py-secondary-btn">

        <i data-lucide="arrow-left"></i>
        Back to Details

    </a>

</div>

{{-- Validation Errors --}}

@if($errors->any())

    <div class="py-alert py-alert-error">

        <i data-lucide="alert-circle"></i>

        <div>

            <strong>Please check the following information:</strong>

            <ul>

                @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    </div>

@endif

@if($isCancelled || $isPaid || $remainingAmount <= 0)

    <div class="py-alert py-alert-error">

        <i data-lucide="lock"></i>

        @if($isCancelled)

            Payment cannot be recorded for a cancelled reservation.

        @else

            This reservation has no outstanding balance.

        @endif

    </div>

@else

<form action="{{ route('admin.payments.update', $payment) }}"
      method="POST"
      id="paymentForm"
      data-total="{{ $totalAmount }}"
      data-paid="{{ $previouslyPaid }}">

    @csrf
    @method('PUT')

    <div class="py-form-layout">

        <div class="py-form-main">

            {{-- Reservation Overview --}}

            <section class="py-detail-section">

                <div class="py-detail-heading">

                    <div class="py-stat-icon">

                        <i data-lucide="calendar-check"></i>

                    </div>

                    <div>

                        <h2>Reservation Overview</h2>

                        <p>
                            Booking associated with this payment.
                        </p>

                    </div>

                </div>

                <div class="py-detail-fields">

                    <div class="py-detail-field">

                        <span>Booking Code</span>

                        <a href="{{ route(
                            'admin.reservations.show',
                            $reservation
                        ) }}"
                           class="py-detail-link">

                            {{ $reservation->booking_code }}

                        </a>

                    </div>

                    <div class="py-detail-field">

                        <span>Guest Name</span>

                        <strong>
                            {{ $reservation->guest->full_name }}
                        </strong>

                    </div>

                    <div class="py-detail-field">

                        <span>Room Unit</span>

                        <strong>
                            {{ $reservation->room->room_name }}
                        </strong>

                    </div>

                    <div class="py-detail-field">

                        <span>Room Type</span>

                        <strong>
                            {{ $reservation->room->roomType->name }}
                        </strong>

                    </div>

                    <div class="py-detail-field">

                        <span>Check-in</span>

                        <strong>
                            {{ $reservation->check_in->format('d M Y') }}
                        </strong>

                    </div>

                    <div class="py-detail-field">

                        <span>Check-out</span>

                        <strong>
                            {{ $reservation->check_out->format('d M Y') }}
                        </strong>

                    </div>

                    <div class="py-detail-field">

                        <span>Current Payment Status</span>

                        <div>

                            <span class="py-status py-status-{{ $payment->payment_status }}">

                                <span class="py-status-dot"></span>

                                {{ $payment->status_label }}

                            </span>

                        </div>

                    </div>

                    <div class="py-detail-field">

                        <span>Previous Transactions</span>

                        <strong>
                            {{ $payment->transactions->count() }}
                            Transaction(s)
                        </strong>

                    </div>

                </div>

            </section>

            {{-- Payment Information --}}

            <section class="py-detail-section">

                <div class="py-detail-heading">

                    <div class="py-stat-icon">

                        <i data-lucide="wallet"></i>

                    </div>

                    <div>

                        <h2>Payment Information</h2>

                        <p>
                            Enter the details of the payment received.
                        </p>

                    </div>

                </div>

                {{-- Payment Method --}}

                <div class="py-field">

                    <label>Payment Method *</label>

                    <div class="py-option-grid">

                        <label class="py-option">

                            <input type="radio"
                                   name="payment_method"
                                   value="cash"
                                   @checked($selectedMethod === 'cash')
                                   required>

                            <div class="py-option-content">

                                <i data-lucide="banknote"></i>

                                <strong>Cash</strong>

                                <small>
                                    Direct payment at the villa.
                                </small>

                            </div>

                        </label>

                        <label class="py-option">

                            <input type="radio"
                                   name="payment_method"
                                   value="bank_transfer"
                                   @checked($selectedMethod === 'bank_transfer')
                                   required>

                            <div class="py-option-content">

                                <i data-lucide="landmark"></i>

                                <strong>Bank Transfer</strong>

                                <small>
                                    Transfer to the villa bank account.
                                </small>

                            </div>

                        </label>

                    </div>

                </div>

                {{-- Payment Amount --}}

                <div class="py-field">

                    <label for="amount">
                        Payment Amount *
                    </label>

                    <div class="py-amount-input">

                        <span>IDR</span>

                        <input type="number"
                               name="amount"
                               id="amount"
                               value="{{ old('amount') }}"
                               min="0.01"
                               max="{{ number_format($remainingAmount, 2, '.', '') }}"
                               step="0.01"
                               placeholder="Enter payment amount"
                               required>

                    </div>

                    <small>

                        Maximum payment:

                        IDR {{ number_format(
                            $remainingAmount, 2, ',', '.'
                        ) }}

                    </small>

                    <div class="py-quick-amounts">

                        <button type="button"
                                class="py-quick-btn"
                                data-percent="25">

                            25%

                        </button>

                        <button type="button"
                                class="py-quick-btn"
                                data-percent="50">

                            50%

                        </button>

                        <button type="button"
                                class="py-quick-btn"
                                data-percent="75">

                            75%

                        </button>

                        <button type="button"
                                class="py-quick-btn py-quick-full"
                                data-percent="100">

                            Full Balance

                        </button>

                    </div>

                    <small>
                        Quick amounts are calculated from the
                        current outstanding balance.
                    </small>

                    <div id="amountError"
                         class="py-amount-error"
                         role="alert"
                         hidden>
                    </div>

                </div>

             {{-- Payment Date --}}

<div class="py-field">

    <label for="payment_date">
        Payment Date & Time *
    </label>

    <input type="datetime-local"
           name="payment_date"
           id="payment_date"
           value="{{ old(
               'payment_date',
               now('Asia/Makassar')->format('Y-m-d\TH:i')
           ) }}"
           max="{{ now('Asia/Makassar')->format('Y-m-d\TH:i') }}"
           step="60"
           required>

    <small>
        Bali Local Time (WITA / UTC+8).
        Record the actual date and time
        the payment was received.
    </small>

</div>

                {{-- Payment Notes --}}

                <div class="py-field">

                    <label for="notes">
                        Payment Notes
                    </label>

                    <textarea name="notes"
                              id="notes"
                              rows="5"
                              maxlength="2000"
                              placeholder="Enter deposit details, payment reference or additional notes...">{{ old('notes') }}</textarea>

                    <small>
                        Optional. Maximum 2,000 characters.
                    </small>

                </div>

                {{-- Manual Verification --}}

                <div class="py-form-note">

                    <i data-lucide="shield-check"></i>

                    <p>
                        Payment verification is performed manually.
                        Only record payments that have actually
                        been received. Each payment will be saved
                        as a separate transaction.
                    </p>

                </div>

            </section>

        </div>

        {{-- Payment Summary --}}

        <aside class="py-form-sidebar">

            <section class="py-detail-section">

                <div class="py-detail-heading">

                    <div class="py-stat-icon">

                        <i data-lucide="receipt"></i>

                    </div>

                    <div>

                        <h2>Payment Summary</h2>

                        <p>Review before recording payment.</p>

                    </div>

                </div>

                <div class="py-summary-row">

                    <span>Guest Name</span>

                    <strong>
                        {{ $reservation->guest->full_name }}
                    </strong>

                </div>

                <div class="py-summary-row">

                    <span>Room Unit</span>

                    <strong>
                        {{ $reservation->room->room_name }}
                    </strong>

                </div>

                <div class="py-summary-row">

                    <span>Price per Night</span>

                    <strong>

                        IDR {{ number_format(
                            $reservation->price_per_night,
                            2, ',', '.'
                        ) }}

                    </strong>

                </div>

                <div class="py-summary-row">

                    <span>Total Nights</span>

                    <strong>{{ $nights }} Nights</strong>

                </div>

                <div class="py-summary-row">

                    <span>Total Reservation</span>

                    <strong>

                        IDR {{ number_format(
                            $totalAmount, 2, ',', '.'
                        ) }}

                    </strong>

                </div>

                <div class="py-summary-row">

                    <span>Previously Paid</span>

                    <strong>

                        IDR {{ number_format(
                            $previouslyPaid, 2, ',', '.'
                        ) }}

                    </strong>

                </div>

                <div class="py-summary-row">

                    <span>Current Balance</span>

                    <strong class="py-balance-due">

                        IDR {{ number_format(
                            $remainingAmount, 2, ',', '.'
                        ) }}

                    </strong>

                </div>

                <div class="py-summary-row">

                    <span>Payment Method</span>

                    <strong id="summaryMethod">

                        {{ $selectedMethod === 'cash'
                            ? 'Cash'
                            : 'Bank Transfer' }}

                    </strong>

                </div>

                <div class="py-summary-row">

                    <span>New Payment</span>

                    <strong id="summaryNewPayment"
                            class="py-balance-complete">

                        IDR 0,00

                    </strong>

                </div>

                <div class="py-summary-row">

                    <span>Total Paid After Payment</span>

                    <strong id="summaryPaid">

                        IDR {{ number_format(
                            $previouslyPaid, 2, ',', '.'
                        ) }}

                    </strong>

                </div>

                <div class="py-summary-total">

                    <span>Remaining Balance After Payment</span>

                    <h2 id="summaryRemaining">

                        IDR {{ number_format(
                            $remainingAmount, 2, ',', '.'
                        ) }}

                    </h2>

                </div>

                {{-- New Payment Status --}}

                <div class="py-preview-status">

                    <span>New Payment Status</span>

                    <span id="summaryStatus"
                          class="py-status py-status-{{ $payment->payment_status }}">

                        {{ $payment->status_label }}

                    </span>

                </div>

                {{-- Payment Progress --}}

                <div class="py-preview-progress">

                    <div class="py-detail-progress-track">

                        <div class="py-progress-fill"
                             id="summaryProgress">
                        </div>

                    </div>

                    <small id="summaryProgressLabel">
                        0% paid
                    </small>

                </div>

                <div class="py-form-actions">

                    <button type="submit"
                            id="savePayment"
                            class="py-primary-btn">

                        <i data-lucide="save"></i>

                        Record Payment

                    </button>

                    <a href="{{ route(
                        'admin.payments.show',
                        $payment
                    ) }}"
                       class="py-secondary-btn">

                        Cancel

                    </a>

                </div>

            </section>

        </aside>

    </div>

</form>

<script>

document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('paymentForm');

    const amountInput = document.getElementById('amount');

    const saveButton = document.getElementById('savePayment');

    const amountError = document.getElementById('amountError');

    const methods = document.querySelectorAll(
        'input[name="payment_method"]'
    );

    const quickButtons = document.querySelectorAll(
        '.py-quick-btn'
    );

    // Use integer cents for calculations

    const totalAmount = Math.round(
        Number(form.dataset.total) * 100
    );

    const previouslyPaid = Math.round(
        Number(form.dataset.paid) * 100
    );

    const remainingAmount = Math.max(
        0,
        totalAmount - previouslyPaid
    );

    let submitting = false;

    function formatCurrency(amount) {

        return 'IDR ' + (amount / 100).toLocaleString(
            'id-ID',
            {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            }
        );

    }

    function getPaymentAmount() {

        return Math.round(
            Number(amountInput.value || 0) * 100
        );

    }

    function updateSummary() {

        const newPayment = getPaymentAmount();

        const selectedMethod = document.querySelector(
            'input[name="payment_method"]:checked'
        );

        const isValid =
            Number.isFinite(newPayment) &&
            newPayment > 0 &&
            newPayment <= remainingAmount &&
            amountInput.validity.valid;

        let errorMessage = '';

        if (amountInput.value !== '' && newPayment <= 0) {

            errorMessage =
                'Payment amount must be greater than zero.';

        } else if (newPayment > remainingAmount) {

            errorMessage =
                'Payment cannot exceed the outstanding balance.';

        } else if (
            amountInput.value !== '' &&
            !amountInput.validity.valid
        ) {

            errorMessage =
                'Please enter a valid payment amount.';

        }

        amountError.textContent = errorMessage;

        amountError.hidden = errorMessage === '';

        const previewAmount = isValid ? newPayment : 0;

        const totalPaid = previouslyPaid + previewAmount;

        const newRemaining = Math.max(
            0,
            totalAmount - totalPaid
        );

        let newStatus = 'unpaid';

        let statusLabel = 'Unpaid';

        if (totalPaid >= totalAmount) {

            newStatus = 'paid';

            statusLabel = 'Paid';

        } else if (totalPaid > 0) {

            newStatus = 'partially_paid';

            statusLabel = 'Partially Paid';

        }

        document.getElementById('summaryMethod').textContent =
            selectedMethod &&
            selectedMethod.value === 'bank_transfer'
                ? 'Bank Transfer'
                : 'Cash';

        document.getElementById('summaryNewPayment').textContent =
            formatCurrency(previewAmount);

        document.getElementById('summaryPaid').textContent =
            formatCurrency(totalPaid);

        document.getElementById('summaryRemaining').textContent =
            formatCurrency(newRemaining);

        const summaryStatus = document.getElementById(
            'summaryStatus'
        );

        summaryStatus.textContent = statusLabel;

        summaryStatus.className =
            'py-status py-status-' + newStatus;

        const progress = totalAmount > 0
            ? Math.min(100, (totalPaid / totalAmount) * 100)
            : 0;

        const progressBar = document.getElementById(
            'summaryProgress'
        );

        progressBar.style.width = progress + '%';

        progressBar.classList.toggle(
            'py-progress-complete',
            newStatus === 'paid'
        );

        document.getElementById(
            'summaryProgressLabel'
        ).textContent = progress.toFixed(1) + '% paid';

        saveButton.disabled = !isValid || submitting;

    }

    // Quick payment amount buttons

    quickButtons.forEach(function (button) {

        button.addEventListener('click', function () {

            const percent = Number(button.dataset.percent);

            const selectedAmount = Math.round(
                remainingAmount * percent / 100
            );

            amountInput.value = (
                selectedAmount / 100
            ).toFixed(2);

            updateSummary();

        });

    });

    amountInput.addEventListener(
        'input',
        updateSummary
    );

    methods.forEach(function (method) {

        method.addEventListener(
            'change',
            updateSummary
        );

    });

    form.addEventListener('submit', function (event) {

        if (submitting) {

            event.preventDefault();

            return;

        }

        const newPayment = getPaymentAmount();

        if (
            !Number.isFinite(newPayment) ||
            newPayment <= 0 ||
            newPayment > remainingAmount ||
            !form.checkValidity()
        ) {

            event.preventDefault();

            updateSummary();

            form.reportValidity();

            return;

        }

        const confirmed = confirm(
            'Confirm that you have received ' +
            formatCurrency(newPayment) +
            '? This payment will be saved as a new transaction.'
        );

        if (!confirmed) {

            event.preventDefault();

            return;

        }

        submitting = true;

        saveButton.disabled = true;

        saveButton.textContent = 'Recording Payment...';

    });

    updateSummary();

});

</script>

@endif

@endsection
