<?php

namespace App\Http\Controllers;

use App\Models\ServiceRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ServiceRequestController extends Controller
{
    public function index(): View
    {
        $requests = Auth::user()->serviceRequests()->latest()->get();

        return view('requests.index', compact('requests'));
    }

    public function create(): View
    {
        return view('requests.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'service_type' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'budget' => ['required', 'numeric', 'min:0'],
        ]);

        ServiceRequest::create([
            'user_id' => Auth::id(),
            'service_type' => $validated['service_type'],
            'description' => $validated['description'],
            'budget' => $validated['budget'],
            'status' => 'new',
        ]);

        return redirect()->route('requests.index')->with('success', 'Заявка успешно создана.');
    }
}
