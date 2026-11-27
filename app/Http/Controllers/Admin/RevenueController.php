<?php

namespace App\Http\Controllers\Admin;

use App\Contracts\Finance\PlatformRevenueInterface;
use App\Http\Requests\Admin\PlatformWithdrawRequest;
use App\Models\PlatformPayout;
use App\Services\Finance\Analytics\SalesMetricsFactory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RevenueController extends AdminController
{
    public function __construct(private readonly PlatformRevenueInterface $revenue) {}

    public function index(Request $request, SalesMetricsFactory $metrics): View
    {
        return view('admin.revenue.index', [
            'summary' => $this->revenue->summary(),
            'payouts' => PlatformPayout::with('admin:id,name')->latest()->paginate(10),
            'share' => (float) config('payments.author_share'),
        ] + $metrics->report($metrics->forPlatform(), $request->query('period')));
    }

    public function withdraw(PlatformWithdrawRequest $request): RedirectResponse
    {
        $payout = $this->revenue->withdraw($this->admin()->id, $request->amount(), $request->payout(), $request->validated('note'));

        return $this->backWithSuccess(__('Withdrew :amount from platform revenue (test mode).', ['amount' => '$'.number_format($payout->amount, 2)]));
    }
}
