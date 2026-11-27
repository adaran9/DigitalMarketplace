@if ($change === null)
    <span class="trend trend--none">{{ ($compact ?? false) ? '—' : __('no previous data') }}</span>
@elseif ($change >= 0)
    <span class="trend trend--up"><i class="ti ti-trending-up"></i> +{{ $change }}%</span>
@else
    <span class="trend trend--down"><i class="ti ti-trending-down"></i> {{ $change }}%</span>
@endif
