<?php

namespace App\Http\Controllers;

use App\Models\Audit;
use App\Services\Growth\GrowthAuditService;
use App\Support\Brand;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuditController extends Controller
{
    public function create(Brand $brand): View
    {
        return view('pages.audit.create', [
            'brand' => $brand,
        ]);
    }

    public function store(Request $request, GrowthAuditService $audits): RedirectResponse
    {
        $audit = $audits->start([
            'ip_hash' => $audits->hashIp($request->ip()),
            'user_agent' => mb_substr((string) $request->userAgent(), 0, 255),
        ]);

        $request->session()->put('current_audit_id', $audit->id);

        return redirect()->route('audit.show', $audit);
    }

    public function show(Audit $audit, Brand $brand): View
    {
        return view('pages.audit.show', [
            'brand' => $brand,
            'audit' => $audit,
        ]);
    }
}
