@php $st = $coupon->state(); $cls = $st=='expired' ? 'is-expired' : ($st=='valid' ? '' : 'is-off'); @endphp
<div class="ticket-wrap" style="--i:{{ $i ?? 0 }}">
  <div class="ticket {{ $cls }}">
    <div class="ticket-left"><small>{{ $coupon->discountType == 'Percentage' ? 'Percent off' : 'Flat off' }}</small><span class="val">{{ $coupon->displayValue() }}</span><small>OFF</small></div>
    <div class="ticket-right">
        <div class="ticket-top">
            <span class="code-chip">{{ $coupon->couponCode }}
                <button class="copy-btn" data-copy="{{ $coupon->couponCode }}" title="Copy code"><i class="bi bi-clipboard"></i></button></span>
            <span class="pill pill-{{ $st }}">{{ $coupon->stateLabel() }}</span>
        </div>
        <div class="ticket-meta"><span><i class="bi bi-calendar-event"></i> {{ $coupon->validFrom->format('d M') }} - {{ $coupon->validUntil->format('d M Y') }}</span>
            <span>{{ $st=='valid' ? $coupon->daysLeft().' days left' : '' }}</span></div>
        <div class="mini-bar {{ $coupon->lifePercent() < 25 ? 'low' : '' }}" style="--w:{{ $coupon->lifePercent() }}%"><span></span></div>
        <a href="{{ route('user.coupons.show', $coupon) }}" class="small fw-semibold">Details / Check validity <i class="bi bi-arrow-right-short"></i></a>
    </div>
  </div>
</div>
