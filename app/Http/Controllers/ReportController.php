<?php

namespace App\Http\Controllers;

use App\Models\MuralInspection;
use App\Exports\MuralInspectionExport;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    // Shared filtering logic for screen, PDF, and Excel.
    private function filteredQuery(Request $request)
    {
        $filters = $request->validate([
            'report_type' => [
                'nullable',
                Rule::in(['register', 'urgent', 'site_type', 'history']),
            ],

            'site_type' => [
                'nullable',
                Rule::in([
                    'Park',
                    'School',
                    'Public Market',
                    'Community Center',
                ]),
            ],

            'priority' => [
                'nullable',
                Rule::in(['Routine', 'Scheduled', 'Urgent']),
            ],

            'mural_code' => [
                'nullable',
                'string',
                'max:255',
            ],
        ]);

        $reportType = $filters['report_type'] ?? 'register';

        $query = MuralInspection::query();

        // Urgent Follow-up Report
        if ($reportType === 'urgent') {
            $query->where('follow_up_priority', 'Urgent');
        }

        // All other report types can use combined filters.
        if (!empty($filters['site_type'])) {
            $query->where('site_type', $filters['site_type']);
        }

        if (!empty($filters['priority'])) {
            $query->where('follow_up_priority', $filters['priority']);
        }

        if (!empty($filters['mural_code'])) {
            $query->where('mural_code', $filters['mural_code']);
        }

        // Newest inspection dates first.
        return $query
            ->orderByDesc('inspection_date')
            ->orderByDesc('id');
    }

    // Display report results.
    public function index(Request $request)
    {
        $inspections = $this->filteredQuery($request)
            ->paginate(10)
            ->withQueryString();

        $filters = $request->only([
            'report_type',
            'site_type',
            'priority',
            'mural_code',
        ]);

        $reportType = $filters['report_type'] ?? 'register';

        return view('reports.index', compact(
            'inspections',
            'filters',
            'reportType'
        ));
    }

    // Export the currently filtered results as PDF.
    public function exportPdf(Request $request)
    {
        $inspections = $this->filteredQuery($request)->get();

        $filters = $request->only([
            'report_type',
            'site_type',
            'priority',
            'mural_code',
        ]);

        $pdf = Pdf::loadView('reports.pdf', compact(
            'inspections',
            'filters'
        ));

        return $pdf
            ->setPaper('a4', 'landscape')
            ->download('mural-inspection-report.pdf');
    }

    // Export the currently filtered results as Excel.
    public function exportExcel(Request $request)
    {
        $inspections = $this->filteredQuery($request)->get();

        return Excel::download(
            new MuralInspectionExport($inspections),
            'mural-inspection-report.xlsx'
        );
    }
}
