<?php

namespace Webkul\Requirement\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Controller;
use Illuminate\View\View;
use Webkul\Category\Repositories\CategoryRepository;
use Webkul\Requirement\Http\Requests\StoreQuoteRequest;
use Webkul\Requirement\Repositories\QuoteRequestRepository;
use Webkul\Requirement\Services\QuoteRequestService;

class QuoteRequestController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct(
        protected QuoteRequestRepository $requests,
        protected QuoteRequestService $service,
        protected CategoryRepository $categories,
    ) {}

    /**
     * List the authenticated customer's requirements, newest first.
     */
    public function index(): View
    {
        $requests = $this->requests
            ->findWhere(['customer_id' => auth()->guard('customer')->id()])
            ->sortByDesc('created_at');

        return view('requirement::requests.index', compact('requests'));
    }

    /**
     * Show the requirement form with the top-level categories of the channel.
     */
    public function create(): View
    {
        $rootId = core()->getCurrentChannel()->root_category_id;

        $categories = $this->categories->findWhere(['parent_id' => $rootId]);

        return view('requirement::requests.create', compact('categories'));
    }

    /**
     * Save the requirement and send the customer to its confirmation page.
     */
    public function store(StoreQuoteRequest $request): RedirectResponse
    {
        $quoteRequest = $this->service->submit(
            auth()->guard('customer')->id(),
            $request->safe()->except('attachments'),
            $request->file('attachments', []),
        );

        return redirect()
            ->route('shop.requirements.show', $quoteRequest->uuid)
            ->with('success', trans('requirement::app.requests.submitted'));
    }

    /**
     * Show one of the customer's requirements, including its attachments.
     */
    public function show(string $uuid): View
    {
        $quoteRequest = $this->requests->findOneWhere([
            'uuid' => $uuid,
            'customer_id' => auth()->guard('customer')->id(),
        ]);

        abort_unless($quoteRequest, 404);

        return view('requirement::requests.show', compact('quoteRequest'));
    }
}
