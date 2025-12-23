@props(['quantity' => 0])

@if ($quantity > 0)
    <span style="background:#d1fae5;color:#065f46;padding:4px 8px;border-radius:6px;font-weight:600;">In Stock</span>
@else
    <span style="background:#fee2e2;color:#991b1b;padding:4px 8px;border-radius:6px;font-weight:600;">Out of Stock</span>
@endif
