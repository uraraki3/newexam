<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RequestComment;
use App\Models\ServiceRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ServiceRequestAdminController extends Controller
{
    public function index(): View
    {
        $requests = ServiceRequest::with(['user', 'comments.user'])->latest()->get();

        return view('admin.requests.index', compact('requests'));
    }

    public function updateStatus(Request $request, ServiceRequest $serviceRequest): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:new,in_progress,completed'],
        ]);

        $serviceRequest->update(['status' => $validated['status']]);

        return back()->with('success', 'Статус заявки обновлен.');
    }

    public function addComment(Request $request, ServiceRequest $serviceRequest): RedirectResponse
    {
        $validated = $request->validate([
            'comment' => ['required', 'string'],
        ]);

        RequestComment::create([
            'service_request_id' => $serviceRequest->id,
            'user_id' => $request->user()->id,
            'comment' => $validated['comment'],
        ]);

        return back()->with('success', 'Комментарий добавлен.');
    }
}
