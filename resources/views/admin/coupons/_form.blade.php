@php $c = $coupon ?? null; @endphp
<div class="row g-4">
  <div class="col-lg-7">
    <div class="row g-3">
        <div class="col-12"><label class="form-label">Coupon Code</label>
            <div class="input-group">
                <input name="couponCode" value="{{ old('couponCode', $c?->couponCode) }}" class="form-control text-uppercase @error('couponCode') is-invalid @enderror" placeholder="e.g. SAVE20">
                <button type="button" class="btn-soft" id="genCode"><i class="bi bi-magic"></i> Generate</button>
            </div>
            @error('couponCode')<div class="text-danger small mt-1">{{ $message }}</div>@enderror</div>
        <div class="col-md-6"><label class="form-label">Discount Type</label>
            <select name="discountType" class="form-select @error('discountType') is-invalid @enderror">
                <option value="">-- Select --</option>
                @foreach(['Percentage','Fixed'] as $t)<option value="{{ $t }}" @selected(old('discountType', $c?->discountType)==$t)>{{ $t }}</option>@endforeach
            </select>
            @error('discountType')<div class="text-danger small mt-1">{{ $message }}</div>@enderror</div>
        <div class="col-md-6"><label class="form-label">Discount Value</label>
            <input type="number" step="0.01" name="discountValue" value="{{ old('discountValue', $c?->discountValue) }}" class="form-control @error('discountValue') is-invalid @enderror">
            @error('discountValue')<div class="text-danger small mt-1">{{ $message }}</div>@enderror</div>
        <div class="col-md-6"><label class="form-label">Valid From</label>
            <input type="date" name="validFrom" value="{{ old('validFrom', $c?->validFrom?->format('Y-m-d')) }}" class="form-control @error('validFrom') is-invalid @enderror">
            @error('validFrom')<div class="text-danger small mt-1">{{ $message }}</div>@enderror</div>
        <div class="col-md-6"><label class="form-label">Valid Until</label>
            <input type="date" name="validUntil" value="{{ old('validUntil', $c?->validUntil?->format('Y-m-d')) }}" class="form-control @error('validUntil') is-invalid @enderror">
            @error('validUntil')<div class="text-danger small mt-1">{{ $message }}</div>@enderror</div>
        <div class="col-12"><label class="form-label">Status</label>
            <select name="status" class="form-select @error('status') is-invalid @enderror">
                @foreach(['Active','Inactive'] as $s)<option value="{{ $s }}" @selected(old('status', $c?->status ?? 'Active')==$s)>{{ $s }}</option>@endforeach
            </select>
            @error('status')<div class="text-danger small mt-1">{{ $message }}</div>@enderror</div>
    </div>
  </div>
  <div class="col-lg-5">
    <div class="preview-sticky">
        <div class="form-label mb-2">Live Preview</div>
        <div class="ticket-wrap"><div class="ticket" id="pvTicket">
            <div class="ticket-left"><small id="pvType">Discount</small><span class="val" id="pvVal">0</span><small>OFF</small></div>
            <div class="ticket-right">
                <div class="ticket-top"><span class="code-chip" id="pvCode">YOURCODE</span><span class="small text-secondary" id="pvStatus">Active</span></div>
                <div class="ticket-meta"><span id="pvDates">-- → --</span></div>
            </div></div></div>
    </div>
  </div>
</div>
