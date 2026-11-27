{{-- Flash toast (session "toast"). Lives inside #page-content so it also appears after in-place navigation. --}}
@if (session('toast'))
    <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 1080">
        <div class="toast show align-items-center text-bg-dark border-0" role="status" aria-live="polite" data-autohide-toast>
            <div class="d-flex">
                <div class="toast-body">{{ session('toast') }}</div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    </div>
@endif
