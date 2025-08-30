<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    public function index()
    {
        $reports = Report::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(10); // Changed from get() to paginate()
            
        return view('reports', compact('reports'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'location' => 'required|string|max:255',
            'density' => 'required|in:low,medium,high',
            'area' => 'required|numeric|min:1',
            'notes' => 'nullable|string',
            'photo' => 'nullable|image|max:2048'
        ]);

        // Handle file upload
        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('reports', 'public');
        }

        // Create report
        $report = Report::create([
            'user_id' => Auth::id(),
            'location' => $validated['location'],
            'density' => $validated['density'],
            'area' => $validated['area'],
            'notes' => $validated['notes'],
            'photo_path' => $photoPath,
            'status' => 'pending'
        ]);

        return redirect()->route('reports')
            ->with('success', 'Report submitted successfully! It will be reviewed by our team.');
    }
}