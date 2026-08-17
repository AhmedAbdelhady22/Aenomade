<?php

namespace App\Http\Controllers;

use App\Enums\BusinessStage;
use App\Http\Requests\StoreContactRequest;
use App\Services\Leads\ContactLeadService;
use App\Support\Brand;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function create(Brand $brand): View
    {
        return view('pages.contact', [
            'brand' => $brand,
            'stages' => BusinessStage::cases(),
        ]);
    }

    public function store(StoreContactRequest $request, ContactLeadService $leads): RedirectResponse
    {
        $leads->store($request->validated());

        return redirect()
            ->route('contact.create')
            ->with('status', 'Thanks — we received your message and will follow up soon.');
    }
}
