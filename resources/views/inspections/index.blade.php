
@extends('layouts.app')

@section('title', 'Mural Inspections')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold">Mural Inspections</h2>
        <p class="text-muted">Manage public mural condition records.</p>
    </div>

    <a href="{{ route('inspections.create') }}"
       class="btn btn-primary">
        + Add Inspection
    </a>
</div>

@if($inspections->count() > 0)

<div class="card shadow-sm">
    <div class="card-body">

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
                        <th>Actions</th>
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

                        <td>{{ $inspection->affected_area_percent }}%</td>

                        <td>
                            @if($inspection->follow_up_priority === 'Urgent')
                                <span class="badge bg-danger">Urgent</span>

                            @elseif($inspection->follow_up_priority === 'Scheduled')
                                <span class="badge bg-warning text-dark">Scheduled</span>

                            @else
                                <span class="badge bg-success">Routine</span>
                            @endif
                        </td>

                        <td>
                            <div class="d-flex gap-1">

                                <a href="{{ route('inspections.show', $inspection->id) }}"
                                   class="btn btn-info btn-sm text-white">
                                    View
                                </a>

                                <a href="{{ route('inspections.edit', $inspection->id) }}"
                                   class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <form action="{{ route('inspections.destroy', $inspection->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Are you sure you want to delete this inspection?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-danger btn-sm">
                                        Delete
                                    </button>

                                </form>

                            </div>
                        </td>
                    </tr>

                    @endforeach
                </tbody>

            </table>
        </div>

        {{ $inspections->links('pagination::bootstrap-5') }}

    </div>
</div>

@else

<div class="alert alert-info">
    No mural inspections found. Click Add Inspection to create your first record.
</div>

@endif

@endsection
