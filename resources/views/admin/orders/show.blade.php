@extends('admin.layouts.master')

@section('title', __('Order').' '.$order->number)

@section('actions')
    <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary"><i class="ti ti-arrow-left me-1"></i>{{ __('Back') }}</a>
@endsection

@section('content')
    <div class="row row-cards">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header"><h3 class="card-title">{{ __('Items') }}</h3></div>
                <div class="table-responsive">
                    <table class="table card-table table-vcenter">
                        <tbody>
                            @foreach ($order->items as $item)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            @if ($item->product)<img src="{{ $item->product->thumbnailUrl() }}" class="table-thumb" alt="">@endif
                                            {{ $item->title }}
                                        </div>
                                    </td>
                                    <td class="text-end text-nowrap">${{ number_format($item->price, 2) }}</td>
                                </tr>
                            @endforeach
                            <tr><td class="fw-bold">{{ __('Total') }}</td><td class="text-end fw-bold">${{ number_format($order->total, 2) }}</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card">
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-5">{{ __('Status') }}</dt><dd class="col-7">@include('admin.partials.status', ['status' => $order->status])</dd>
                        <dt class="col-5">{{ __('Customer') }}</dt><dd class="col-7">{{ $order->name }}</dd>
                        <dt class="col-5">{{ __('Email') }}</dt><dd class="col-7 text-break">{{ $order->email }}</dd>
                        <dt class="col-5">{{ __('Gateway') }}</dt><dd class="col-7">{{ $order->payment_driver }}</dd>
                        <dt class="col-5">{{ __('Reference') }}</dt><dd class="col-7 text-break small">{{ $order->payment_reference ?? '—' }}</dd>
                        <dt class="col-5">{{ __('Created') }}</dt><dd class="col-7">{{ $order->created_at->format('d M Y H:i') }}</dd>
                        <dt class="col-5">{{ __('Paid') }}</dt><dd class="col-7">{{ $order->paid_at?->format('d M Y H:i') ?? '—' }}</dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>
@endsection
