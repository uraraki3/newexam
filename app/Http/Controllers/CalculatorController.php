<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class CalculatorController extends Controller
{
    public function index(Request $request): View
    {
        $total = null;

        if ($request->filled(['area', 'rate', 'complexity'])) {
            $validated = $request->validate([
                'area' => ['required', 'numeric', 'min:1'],
                'rate' => ['required', 'numeric', 'min:1'],
                'complexity' => ['required', 'numeric', 'min:1'],
            ]);

            $total = $validated['area'] * $validated['rate'] * $validated['complexity'];
        }

        return view('calculator.index', compact('total'));
    }
}
