@php($colors = ['paid' => 'green', 'approved' => 'green', 'pending' => 'yellow', 'failed' => 'red', 'rejected' => 'red', 'cancelled' => 'secondary'])
<span class="badge bg-{{ $colors[$status] ?? 'secondary' }}-lt text-capitalize">{{ __($status) }}</span>
