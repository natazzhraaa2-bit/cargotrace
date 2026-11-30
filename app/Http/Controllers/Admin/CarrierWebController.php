<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Carrier;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CarrierWebController extends Controller
{
    public function index()
    {
        $carriers = Carrier::withCount('shipments')->orderBy('name')->paginate(15);
        return view('admin.carriers.index', compact('carriers'));
    }

    public function create()
    {
        return view('admin.carriers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'                  => 'required|string|max:255',
            'code'                  => 'required|string|max:20|unique:carriers,code',
            'type'                  => 'required|in:air,sea,land,multimodal',
            'website'               => 'nullable|url',
            'tracking_url_template' => 'nullable|string|max:255',
            'notes'                 => 'nullable|string',
        ]);
        $validated['is_active'] = $request->boolean('is_active', true);

        $carrier = Carrier::create($validated);
        AuditLog::log('create', $carrier);

        return redirect()->route('admin.carriers.index')->with('success', 'Carrier created successfully.');
    }

    public function edit(Carrier $carrier)
    {
        return view('admin.carriers.edit', compact('carrier'));
    }

    public function update(Request $request, Carrier $carrier)
    {
        $validated = $request->validate([
            'name'                  => 'required|string|max:255',
            'code'                  => ['required', 'string', 'max:20', Rule::unique('carriers')->ignore($carrier->id)],
            'type'                  => 'required|in:air,sea,land,multimodal',
            'website'               => 'nullable|url',
            'tracking_url_template' => 'nullable|string|max:255',
            'notes'                 => 'nullable|string',
        ]);
        $validated['is_active'] = $request->boolean('is_active');

        $carrier->update($validated);
        AuditLog::log('update', $carrier);

        return redirect()->route('admin.carriers.index')->with('success', 'Carrier updated successfully.');
    }

    public function destroy(Carrier $carrier)
    {
        if ($carrier->shipments()->exists()) {
            return back()->withErrors(['error' => 'Cannot delete carrier with existing shipments.']);
        }
        $carrier->delete();
        return redirect()->route('admin.carriers.index')->with('success', 'Carrier deleted.');
    }
}
