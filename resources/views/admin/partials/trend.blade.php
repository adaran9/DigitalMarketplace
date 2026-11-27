{{-- ▲/▼ % change with text (never colour alone). @param ?float $change  @param bool $compact --}}
@if ($change === null)
    <span class="small text-secondary">{{ ($compact ?? false) ? '—' : __('no previous data') }}</span>
@elseif ($change >= 0)
    <span class="small text-green fw-medium text-nowrap"><i class="ti ti-trending-up"></i> +{{ $change }}%</span>
@else
    <span class="small text-red fw-medium text-nowrap"><i class="ti ti-trending-down"></i> {{ $change }}%</span>
@endif
