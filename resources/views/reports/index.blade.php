
@extends('layouts.app')

@section('title', 'Inspection Reports')

@section('content')

<div class="mb-4">
    <h2 class="fw-bold">Inspection Reports</h2>
    <p class="text-muted">
        Review mural conditions, inspection history, and follow-up requirements.
    </p>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">

        <form action="{{ route('reports.index') }}" method="GET">

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Report Type</label>

                    <select name="report_type" class="form-select">
                        <option value="register"
                            {{ $reportType == 'register' ? 'selected' : '' }}>
                            Inspection Register
                        </option>

                        <option value="urgent"
                            {{ $reportType == 'urgent' ? 'selected' : '' }}>
                            Urgent Follow-up Report
                        </option>

                        <option value="site_type"
                            {{ $reportType == 'site_type' ? 'selected' : '' }}>
                            Inspections by Site Type
                        </option>

                        <option value="history"
                            {{ $reportType == 'history' ? 'selected' : '' }}>
                            Mural Inspection History
                        </option>
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Site Type</label>

                    <select name="site_type" class="form-select">
                        <option value="">All Site Types</option>

                        @foreach(['Park', 'School', 'Public Market', 'Community Center'] as $site)
                            <option value="{{ $site }}"
                                {{ ($filters['site_type'] ?? '') == $site ? 'selected' : '' }}>
                                {{ $site }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Priority</label>

                    <select name="priority" class="form-select">
                        <option value="">All Priorities</option>

                        @foreach(['Routine', 'Scheduled', 'Urgent'] as $priority)
                            <option value="{{ $priority }}"
                                {{ ($filters['priority'] ?? '') == $priority ? 'selected' : '' }}>
                                {{ $priority }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Mural Code</label>

                    <input type="text"
                           name="mural_code"
                           class="form-control"
                           value="{{ $filters['mural_code'] ?? '' }}"
                           placeholder="Example: MUR-001">
                </div>

            </div>

            <div class="d-flex gap-2">

                <button type="submit" class="btn btn-primary">
                    Apply Filters
                </button>

                <a href="{{ route('reports.index') }}"
                   class="btn btn-secondary">
                    Reset Filters
                </a>

            </div>

        </form>

    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">

       <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">

    <div>
        <h5 class="fw-bold mb-1">Report Results</h5>

        <span class="badge bg-primary">
            {{ $inspections->total() }} Records
        </span>
    </div>

    <div class="d-flex gap-2">

        <a href="{{ route('reports.export.pdf', request()->query()) }}"
           class="btn btn-danger btn-sm">
            <i class="bi bi-file-pdf"></i> Export PDF
        </a>

        <a href="{{ route('reports.export.excel', request()->query()) }}"
           class="btn btn-success btn-sm">
            <i class="bi bi-file-earmark-excel"></i> Export Excel
        </a>

    </div>

</div>

        @if($inspections->count() > 0)

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>Mural Code</th>
                            <th>Mural Name</th>
                            <th>Site Type</th>
                            <th>Inspection Date</th>
                            <th>Condition</th>
                            <th>Affected Area</th>
                            <th>Priority</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($inspections as $inspection)

                            <tr>
                                <td>{{ $inspection->mural_code }}</td>

                                <td>{{ $inspection->mural_name }}</td>

                                <td>{{ $inspection->site_type }}</td>

                                <td>
                                    {{ $inspection->inspection_date->format('M d, Y') }}
                                </td>

                                <td>{{ $inspection->condition }}</td>

                                <td>
                                    {{ $inspection->affected_area_percent }}%
                                </td>

                                <td>
                                    @if($inspection->follow_up_priority === 'Urgent')
                                        <span class="badge bg-danger">Urgent</span>
                                    @elseif($inspection->follow_up_priority === 'Scheduled')
                                        <span class="badge bg-warning text-dark">Scheduled</span>
                                    @else
                                        <span class="badge bg-success">Routine</span>
                                    @endif
                                </td>
                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

            {{ $inspections->links('pagination::bootstrap-5') }}

        @else

            <div class="alert alert-info mb-0">
                No inspections match the selected filters.
            </div>

        @endif

    </div>
</div>

@endsection
