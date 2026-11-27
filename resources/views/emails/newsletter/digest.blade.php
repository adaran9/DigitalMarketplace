<x-mail::message>
# {{ __('New on :app', ['app' => config('app.name')]) }}

@if ($products->isNotEmpty())
## {{ __('New products') }}

<x-mail::table>
| | |
|:--|--:|
@foreach ($products as $product)
| [{{ $product->title }}]({{ route('products.show', $product) }}) | ${{ number_format($product->currentPrice(), 2) }} |
@endforeach
</x-mail::table>
@endif

@if ($posts->isNotEmpty())
## {{ __('From the blog') }}

@foreach ($posts as $post)
- [{{ $post->title }}]({{ route('blog.show', $post) }})
@endforeach
@endif

<x-mail::button :url="route('products.index', ['sort' => 'latest'])">
{{ __('See everything new') }}
</x-mail::button>

<small>[{{ __('Unsubscribe') }}]({{ $subscriber->unsubscribeUrl() }})</small>
</x-mail::message>
