@extends('layouts.admin')
@section('title', 'New Shipment')
@section('content')

<div class="page-wrap">

    {{-- ─── Page Header ─── --}}
    <div class="pg-header">
        <div class="pg-header__left">
            <h1>New Shipment</h1>
            <p>Fill in the details below to create a new shipment record.</p>
        </div>
        <a href="{{ route('admin.shipments.index') }}" class="btn-action btn-action--ghost">
            <svg viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg>
            Back to Shipments
        </a>
    </div>

    {{-- ─── Validation Errors ─── --}}
    @if($errors->any())
    <div class="alert-card alert-card--error">
        <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
        <div>
            <strong>Please fix the following errors:</strong>
            <ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    </div>
    @endif

    <form method="POST" action="{{ route('admin.shipments.store') }}">
    @csrf

        <div class="form-grid">

            {{-- ─── Sender ─── --}}
            <div class="form-card" style="animation-delay:0.05s">
                <div class="form-card__header">
                    <span class="form-card__icon">
                        <svg viewBox="0 0 24 24"><path d="M22 2L11 13"/><path d="M22 2L15 22 11 13 2 9l20-7z"/></svg>
                    </span>
                    <div>
                        <h2 class="form-card__title">Sender</h2>
                        <p class="form-card__sub">Shipment origin details</p>
                    </div>
                </div>
                <div class="form-card__body">
                    <div class="field-group">
                        <label class="field-label">Sender Customer <span class="required">*</span></label>
                        <div class="select-wrap">
                            <select name="sender_customer_id" required class="field-input">
                                <option value="">— Select Sender —</option>
                                @foreach($customers as $c)
                                <option value="{{ $c->id }}" {{ old('sender_customer_id') == $c->id ? 'selected' : '' }}>
                                    {{ $c->name }} — {{ $c->phone }} ({{ $c->city }})
                                </option>
                                @endforeach
                            </select>
                            <svg class="select-chevron" viewBox="0 0 24 24"><polyline points="6 9 12 15 18 9"/></svg>
                        </div>
                    </div>
                    <div class="field-group">
                        <label class="field-label">Origin City <span class="required">*</span></label>
                        <input type="text" name="origin_city" value="{{ old('origin_city') }}" required class="field-input" placeholder="e.g. Karachi">
                    </div>
                    <div class="field-group">
                        <label class="field-label">Origin Address</label>
                        <input type="text" name="origin_address" value="{{ old('origin_address') }}" class="field-input" placeholder="Street, area…">
                    </div>
                </div>
            </div>

            {{-- ─── Receiver ─── --}}
            <div class="form-card" style="animation-delay:0.1s">
                <div class="form-card__header">
                    <span class="form-card__icon">
                        <svg viewBox="0 0 24 24"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                    </span>
                    <div>
                        <h2 class="form-card__title">Receiver</h2>
                        <p class="form-card__sub">Shipment destination details</p>
                    </div>
                </div>
                <div class="form-card__body">
                    <div class="field-group">
                        <label class="field-label">Receiver Customer <span class="required">*</span></label>
                        <div class="select-wrap">
                            <select name="receiver_customer_id" required class="field-input">
                                <option value="">— Select Receiver —</option>
                                @foreach($customers as $c)
                                <option value="{{ $c->id }}" {{ old('receiver_customer_id') == $c->id ? 'selected' : '' }}>
                                    {{ $c->name }} — {{ $c->phone }} ({{ $c->city }})
                                </option>
                                @endforeach
                            </select>
                            <svg class="select-chevron" viewBox="0 0 24 24"><polyline points="6 9 12 15 18 9"/></svg>
                        </div>
                    </div>
                    <div class="field-group">
                        <label class="field-label">Destination City <span class="required">*</span></label>
                        <input type="text" name="destination_city" value="{{ old('destination_city') }}" required class="field-input" placeholder="e.g. Lahore">
                    </div>
                    <div class="field-group">
                        <label class="field-label">Destination Address</label>
                        <input type="text" name="destination_address" value="{{ old('destination_address') }}" class="field-input" placeholder="Street, area…">
                    </div>
                </div>
            </div>

            {{-- ─── Package ─── --}}
            <div class="form-card" style="animation-delay:0.15s">
                <div class="form-card__header">
                    <span class="form-card__icon">
                        <svg viewBox="0 0 24 24"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
                    </span>
                    <div>
                        <h2 class="form-card__title">Package</h2>
                        <p class="form-card__sub">Contents &amp; physical details</p>
                    </div>
                </div>
                <div class="form-card__body">
                    <div class="field-group">
                        <label class="field-label">Shipment Type <span class="required">*</span></label>
                        <div class="select-wrap">
                            <select name="shipment_type" required class="field-input">
                                @foreach(['document','parcel','fragile','bulk'] as $t)
                                <option value="{{ $t }}" {{ old('shipment_type') == $t ? 'selected' : '' }}>{{ ucfirst($t) }}</option>
                                @endforeach
                            </select>
                            <svg class="select-chevron" viewBox="0 0 24 24"><polyline points="6 9 12 15 18 9"/></svg>
                        </div>
                    </div>
                    <div class="field-row">
                        <div class="field-group field-group--grow">
                            <label class="field-label">Weight <span class="required">*</span></label>
                            <input type="number" name="weight" value="{{ old('weight') }}" step="0.01" min="0.01" required class="field-input" placeholder="0.00">
                        </div>
                        <div class="field-group field-group--shrink">
                            <label class="field-label">Unit</label>
                            <div class="select-wrap">
                                <select name="weight_unit" class="field-input">
                                    <option value="kg" {{ old('weight_unit','kg')=='kg'?'selected':'' }}>kg</option>
                                    <option value="lbs" {{ old('weight_unit')=='lbs'?'selected':'' }}>lbs</option>
                                </select>
                                <svg class="select-chevron" viewBox="0 0 24 24"><polyline points="6 9 12 15 18 9"/></svg>
                            </div>
                        </div>
                    </div>
                    <div class="field-group">
                        <label class="field-label">Pieces <span class="required">*</span></label>
                        <input type="number" name="pieces" value="{{ old('pieces', 1) }}" min="1" required class="field-input">
                    </div>
                    <div class="field-group">
                        <label class="field-label">Description</label>
                        <textarea name="description" rows="3" class="field-input field-textarea" placeholder="Brief contents description…">{{ old('description') }}</textarea>
                    </div>
                </div>
            </div>

            {{-- ─── Billing & Assignment ─── --}}
            <div class="form-card" style="animation-delay:0.2s">
                <div class="form-card__header">
                    <span class="form-card__icon">
                        <svg viewBox="0 0 24 24"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                    </span>
                    <div>
                        <h2 class="form-card__title">Billing &amp; Assignment</h2>
                        <p class="form-card__sub">Charges, payment &amp; agent</p>
                    </div>
                </div>
                <div class="form-card__body">
                    <div class="field-row">
                        <div class="field-group field-group--grow">
                            <label class="field-label">Charges <span class="required">*</span></label>
                            <div class="input-prefix-wrap">
                                <span class="input-prefix">Rs.</span>
                                <input type="number" name="charges" value="{{ old('charges') }}" step="0.01" min="0" required class="field-input field-input--prefixed" placeholder="0.00">
                            </div>
                        </div>
                        <div class="field-group field-group--grow">
                            <label class="field-label">COD Amount</label>
                            <div class="input-prefix-wrap">
                                <span class="input-prefix">Rs.</span>
                                <input type="number" name="cod_amount" value="{{ old('cod_amount', 0) }}" step="0.01" min="0" class="field-input field-input--prefixed" placeholder="0.00">
                            </div>
                        </div>
                    </div>
                    <div class="field-group">
                        <label class="field-label">Payment Type <span class="required">*</span></label>
                        <div class="select-wrap">
                            <select name="payment_type" required class="field-input">
                                <option value="prepaid" {{ old('payment_type','prepaid')=='prepaid'?'selected':'' }}>Prepaid</option>
                                <option value="cod"     {{ old('payment_type')=='cod'?'selected':'' }}>COD</option>
                                <option value="credit"  {{ old('payment_type')=='credit'?'selected':'' }}>Credit</option>
                            </select>
                            <svg class="select-chevron" viewBox="0 0 24 24"><polyline points="6 9 12 15 18 9"/></svg>
                        </div>
                    </div>
                    <div class="field-group">
                        <label class="field-label">Assign Agent</label>
                        <div class="select-wrap">
                            <select name="agent_id" class="field-input">
                                <option value="">— Auto Assign —</option>
                                @foreach($agents as $agent)
                                <option value="{{ $agent->id }}" {{ old('agent_id') == $agent->id ? 'selected' : '' }}>
                                    {{ $agent->branch_name }} ({{ $agent->city }})
                                </option>
                                @endforeach
                            </select>
                            <svg class="select-chevron" viewBox="0 0 24 24"><polyline points="6 9 12 15 18 9"/></svg>
                        </div>
                    </div>
                    <div class="field-group">
                        <label class="field-label">Expected Delivery</label>
                        <input type="date" name="expected_delivery" value="{{ old('expected_delivery') }}" class="field-input">
                    </div>
                    <div class="field-group">
                        <label class="field-label">Notes</label>
                        <textarea name="notes" rows="3" class="field-input field-textarea" placeholder="Any special instructions…">{{ old('notes') }}</textarea>
                    </div>
                </div>
            </div>

        </div>{{-- /.form-grid --}}

        {{-- ─── Form Actions ─── --}}
        <div class="form-actions">
            <a href="{{ route('admin.shipments.index') }}" class="btn-action btn-action--ghost">Cancel</a>
            <button type="submit" class="btn-action btn-action--primary">
                <svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                Create Shipment
            </button>
        </div>

    </form>

</div>{{-- /.page-wrap --}}

<style>
/* ─── Layout ─── */
.page-wrap {
    font-family: var(--font);
    padding: 2.25rem 2.5rem 4rem;
    min-height: 100vh;
}

/* ─── Page Header ─── */
.pg-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 1.75rem;
    flex-wrap: wrap;
    gap: 0.75rem;
    animation: fadeUp 0.4s ease both;
}

.pg-header__left h1 {
    font-size: 1.6rem;
    font-weight: 600;
    letter-spacing: -0.035em;
    color: var(--text-primary);
    line-height: 1.15;
}

.pg-header__left p {
    margin-top: 0.3rem;
    font-size: 0.875rem;
    color: var(--text-secondary);
}

/* ─── Alert ─── */
.alert-card {
    display: flex;
    align-items: flex-start;
    gap: 0.85rem;
    padding: 1rem 1.25rem;
    border-radius: var(--radius-lg);
    border: 1px solid;
    margin-bottom: 1.5rem;
    animation: fadeUp 0.4s ease 0.05s both;
    font-size: 0.845rem;
}

.alert-card svg {
    width: 18px; height: 18px;
    flex-shrink: 0;
    stroke: currentColor; fill: none;
    stroke-width: 2; stroke-linecap: round; stroke-linejoin: round;
    margin-top: 1px;
}

.alert-card--error {
    background: #fef2f2;
    border-color: #fecaca;
    color: #b91c1c;
}

.alert-card ul {
    margin: 0.35rem 0 0;
    padding-left: 1.2rem;
    color: #b91c1c;
}

.alert-card strong { font-weight: 600; }

/* ─── Form Grid ─── */
.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1.25rem;
    margin-bottom: 1.25rem;
}

/* ─── Form Card ─── */
.form-card {
    background: var(--card-bg);
    border: 1px solid var(--border);
    border-radius: var(--radius-lg);
    overflow: hidden;
    box-shadow: var(--shadow-sm);
    animation: fadeUp 0.4s ease both;
}

.form-card__header {
    display: flex;
    align-items: center;
    gap: 0.85rem;
    padding: 1.1rem 1.5rem;
    border-bottom: 1px solid var(--border);
    background: var(--muted-bg);
}

.form-card__icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 36px; height: 36px;
    border: 1px solid var(--border);
    border-radius: var(--radius-md);
    background: var(--card-bg);
    flex-shrink: 0;
}

.form-card__icon svg {
    width: 16px; height: 16px;
    stroke: var(--text-secondary); fill: none;
    stroke-width: 1.75; stroke-linecap: round; stroke-linejoin: round;
}

.form-card__title {
    font-size: 0.9rem;
    font-weight: 600;
    color: var(--text-primary);
    letter-spacing: -0.02em;
    line-height: 1.2;
}

.form-card__sub {
    font-size: 0.75rem;
    color: var(--text-muted);
    margin-top: 1px;
}

.form-card__body {
    padding: 1.35rem 1.5rem;
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

/* ─── Fields ─── */
.field-group {
    display: flex;
    flex-direction: column;
    gap: 0.4rem;
}

.field-group--grow { flex: 1; }
.field-group--shrink { flex: 0 0 90px; }

.field-row {
    display: flex;
    gap: 0.75rem;
    align-items: flex-end;
}

.field-label {
    font-size: 0.7rem;
    font-weight: 600;
    color: var(--text-muted);
    text-transform: uppercase;
    letter-spacing: 0.07em;
}

.required {
    color: #e11d48;
    font-size: 0.75rem;
}

.field-input {
    padding: 0.58rem 0.85rem;
    border: 1px solid var(--border);
    border-radius: var(--radius-sm);
    font-size: 0.845rem;
    font-family: var(--font);
    width: 100%;
    background: var(--muted-bg);
    color: var(--text-primary);
    transition: border-color 0.15s, box-shadow 0.15s, background 0.15s;
    outline: none;
    -webkit-appearance: none;
    appearance: none;
    box-sizing: border-box;
}

.field-input:focus {
    border-color: var(--border-strong);
    background: var(--card-bg);
    box-shadow: 0 0 0 3px rgba(0,0,0,0.05);
}

.field-textarea {
    resize: vertical;
    min-height: 72px;
    line-height: 1.5;
}

/* ─── Select wrapper ─── */
.select-wrap {
    position: relative;
}

.select-chevron {
    position: absolute;
    right: 0.75rem;
    top: 50%;
    transform: translateY(-50%);
    width: 14px; height: 14px;
    stroke: var(--text-muted); fill: none;
    stroke-width: 2; stroke-linecap: round; stroke-linejoin: round;
    pointer-events: none;
}

.select-wrap .field-input {
    padding-right: 2.25rem;
}

/* ─── Prefix input ─── */
.input-prefix-wrap {
    position: relative;
    display: flex;
    align-items: center;
}

.input-prefix {
    position: absolute;
    left: 0.75rem;
    font-size: 0.75rem;
    font-weight: 600;
    color: var(--text-muted);
    pointer-events: none;
    font-family: var(--font-mono);
}

.field-input--prefixed {
    padding-left: 2.5rem;
}

/* ─── Action Buttons ─── */
.btn-action {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    font-size: 0.845rem;
    font-weight: 500;
    padding: 0.6rem 1.2rem;
    border-radius: var(--radius-sm);
    text-decoration: none;
    border: 1px solid transparent;
    cursor: pointer;
    font-family: var(--font);
    transition: all 0.15s ease;
    line-height: 1;
    white-space: nowrap;
}

.btn-action svg {
    width: 14px; height: 14px;
    stroke: currentColor; fill: none;
    stroke-width: 2; stroke-linecap: round; stroke-linejoin: round;
    flex-shrink: 0;
}

.btn-action:active { transform: scale(0.97); }

.btn-action--ghost {
    background: var(--card-bg);
    color: var(--text-secondary);
    border-color: var(--border);
}
.btn-action--ghost:hover {
    background: var(--muted-bg);
    border-color: var(--border-strong);
    color: var(--text-primary);
}

.btn-action--primary {
    background: var(--text-primary);
    color: #fff;
    border-color: var(--text-primary);
}
.btn-action--primary:hover {
    opacity: 0.88;
}

/* ─── Form Actions Bar ─── */
.form-actions {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 0.65rem;
    padding: 1.15rem 1.5rem;
    background: var(--card-bg);
    border: 1px solid var(--border);
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-sm);
    animation: fadeUp 0.4s ease 0.25s both;
}

/* ─── Responsive ─── */
@media (max-width: 1100px) {
    .page-wrap { padding: 2rem 2rem 4rem; }
}

@media (max-width: 860px) {
    .form-grid { grid-template-columns: 1fr; }
    .page-wrap { padding: 1.5rem 1.25rem 3rem; }
}

@media (max-width: 540px) {
    .page-wrap { padding: 1.25rem 1rem 3rem; }
    .pg-header__left h1 { font-size: 1.35rem; }
    .field-row { flex-direction: column; }
    .field-group--shrink { flex: unset; }
    .form-actions { flex-direction: column-reverse; }
    .form-actions .btn-action { width: 100%; justify-content: center; }
}
</style>

@endsection