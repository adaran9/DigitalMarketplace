<div class="btn-list flex-nowrap">
    @unless ($product->status === 'approved')
        <form method="POST" action="{{ route('admin.products.status', $product) }}">
            @csrf @method('PATCH')
            <input type="hidden" name="status" value="approved">
            <button class="btn btn-sm btn-success" title="{{ __('Approve') }}"><i class="ti ti-check"></i></button>
        </form>
    @endunless
    @unless ($product->status === 'rejected')
        <form method="POST" action="{{ route('admin.products.status', $product) }}">
            @csrf @method('PATCH')
            <input type="hidden" name="status" value="rejected">
            <button class="btn btn-sm btn-outline-danger" title="{{ __('Reject') }}"><i class="ti ti-x"></i></button>
        </form>
    @endunless
</div>
