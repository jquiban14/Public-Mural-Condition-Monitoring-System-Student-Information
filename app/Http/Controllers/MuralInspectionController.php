<?php

namespace App\Http\Controllers;

use App\Models\MuralInspection;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MuralInspectionController extends Controller
{
    // Display all inspections
    public function index()
    {
        $inspections = MuralInspection::latest('inspection_date')
            ->paginate(10);

        return view('inspections.index', compact('inspections'));
    }

    // Show the create inspection form
    public function create()
    {
        return view('inspections.create');
    }

    // Save a new inspection
    public function store(Request $request)
    {
        $validated = $request->validate([
            'mural_code' => [
                'required',
                'string',
                'max:255',
            ],

            'mural_name' => [
                'required',
                'string',
                'max:255',
            ],

            'site_type' => [
                'required',
                Rule::in([
                    'Park',
                    'School',
                    'Public Market',
                    'Community Center',
                ]),
            ],

            'inspection_date' => [
                'required',
                'date',
                'before_or_equal:today',
                Rule::unique('mural_inspections')
                    ->where('mural_code', $request->mural_code),
            ],

            'condition' => [
                'required',
                Rule::in([
                    'Good',
                    'Faded',
                    'Peeling',
                    'Damaged',
                ]),
            ],

            'affected_area_percent' => [
                'required',
                'integer',
                'between:0,100',
            ],

            'inspection_notes' => [
                'required',
                'string',
                'max:2000',
            ],
        ]);

        // Calculate follow-up priority on the server.
        $validated['follow_up_priority'] =
            $this->calculatePriority(
                $validated['condition'],
                $validated['affected_area_percent']
            );

        // Assign the authenticated administrator's ID on the server.
        $request->user()->muralInspections()->create($validated);

        return redirect()
            ->route('inspections.index')
            ->with('success', 'Mural inspection added successfully!');
    }

    // Display one inspection
    public function show(MuralInspection $inspection)
    {
        return view('inspections.show', compact('inspection'));
    }

    // Show the edit form
    public function edit(MuralInspection $inspection)
    {
        return view('inspections.edit', compact('inspection'));
    }

    // Update an existing inspection
    public function update(Request $request, MuralInspection $inspection)
    {
        $validated = $request->validate([
            'mural_code' => [
                'required',
                'string',
                'max:255',
            ],

            'mural_name' => [
                'required',
                'string',
                'max:255',
            ],

            'site_type' => [
                'required',
                Rule::in([
                    'Park',
                    'School',
                    'Public Market',
                    'Community Center',
                ]),
            ],

            'inspection_date' => [
                'required',
                'date',
                'before_or_equal:today',
                Rule::unique('mural_inspections')
                    ->where('mural_code', $request->mural_code)
                    ->ignore($inspection->id),
            ],

            'condition' => [
                'required',
                Rule::in([
                    'Good',
                    'Faded',
                    'Peeling',
                    'Damaged',
                ]),
            ],

            'affected_area_percent' => [
                'required',
                'integer',
                'between:0,100',
            ],

            'inspection_notes' => [
                'required',
                'string',
                'max:2000',
            ],
        ]);

        // Recalculate priority whenever an inspection is updated.
        $validated['follow_up_priority'] =
            $this->calculatePriority(
                $validated['condition'],
                $validated['affected_area_percent']
            );

        $inspection->update($validated);

        return redirect()
            ->route('inspections.index')
            ->with('success', 'Mural inspection updated successfully!');
    }

    // Delete one inspection only
    public function destroy(MuralInspection $inspection)
    {
        $inspection->delete();

        return redirect()
            ->route('inspections.index')
            ->with('success', 'Mural inspection deleted successfully!');
    }

    // Follow-up priority calculation
    private function calculatePriority(string $condition, int $area): string
    {
        // Rule 1: Urgent takes precedence.
        if ($condition === 'Damaged' || $area >= 50) {
            return 'Urgent';
        }

        // Rule 2: Scheduled.
        if ($condition === 'Peeling' || $area >= 20) {
            return 'Scheduled';
        }

        // Rule 3: Remaining inspections.
        return 'Routine';
    }
}
