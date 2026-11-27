<x-mail::message>
# Thank you for your purchase, {{ $order->name }}!

Your order **{{ $order->number }}** has been paid successfully.

<x-mail::table>
| Item | Price |
|:-----|------:|
@foreach ($order->items as $item)
| {{ $item->title }} | ${{ number_format($item->price, 2) }} |
@endforeach
| **Total** | **${{ number_format($order->total, 2) }}** |
</x-mail::table>

<x-mail::button :url="route('checkout.success', $order)">
View your order
</x-mail::button>

This is a **test-mode** purchase — no real payment was taken.

Thanks,<br>
The {{ config('app.name') }} team
</x-mail::message>
