<x-mail::message>
# New order {{ $order->number }}

**Customer:** {{ $order->name }} &lt;{{ $order->email }}&gt;
**Total:** ${{ number_format($order->total, 2) }} ({{ strtoupper($order->currency) }})
**Gateway:** {{ $order->payment_driver }} · `{{ $order->payment_reference }}`

<x-mail::table>
| Item | Price |
|:-----|------:|
@foreach ($order->items as $item)
| {{ $item->title }} | ${{ number_format($item->price, 2) }} |
@endforeach
</x-mail::table>

{{ config('app.name') }}
</x-mail::message>
