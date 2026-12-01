
@extends('layouts.app')

@section('title', 'Inspection Details')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold">Inspection Details</h2>
        <p class="text-muted">View complete mural inspection information.</p>
    </div>

    <a href="{{ route('inspections.index') }}" class="btn btn-secondary">
        Back to Inspections
    </a>
</div>

<div class="card shadow-sm">
    <div class="card-body p-4">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="fw-bold mb-0">
                {{ $inspection->mural_name }}
            </h5>

            @if($inspection->follow_up_priority === 'Urgent')
                <span class="badge bg-danger fs-6">Urgent</span>
            @elseif($inspection->follow_up_priority === 'Scheduled')
                <span class="badge bg-warning text-dark fs-6">Scheduled</span>
            @else
                <span class="badge bg-success fs-6">Routine</span>
            @endif
        </div>

        <div class="row">

            <div class="col-md-6 mb-3">
                <strong>Mural Code:</strong>
                <p>{{ $inspection->mural_code }}</p>
            </div>

            <div class="col-md-6 mb-3">
                <strong>Mural Name:</strong>
                <p>{{ $inspection->mural_name }}</p>
            </div>

            <div class="col-md-6 mb-3">
                <strong>Site Type:</strong>
                <p>{{ $inspection->site_type }}</p>
            </div>

            <div class="col-md-6 mb-3">
                <strong>Inspection Date:</strong>
                <p>{{ $inspection->inspection_date->format('F d, Y') }}</p>
            </div>

            <div class="col-md-6 mb-3">
                <strong>Condition:</strong>
                <p>{{ $inspection->condition }}</p>
            </div>

            <div class="col-md-6 mb-3">
                <strong>Affected Area:</strong>
                <p>{{ $inspection->affected_area_percent }}%</p>
            </div>

            <div class="col-12 mb-3">
                <strong>Inspection Notes:</strong>
                <p>{{ $inspection->inspection_notes }}</p>
            </div>

            <div class="col-12 mb-3">
                <strong>Follow-up Priority:</strong>
                <p>{{ $inspection->follow_up_priority }}</p>
            </div>

        </div>

        <hr>

        <a href="{{ route('inspections.edit', $inspection->id) }}"
           class="btn btn-warning">
            Edit Inspection
        </a>

    </div>
</div>

@endsection
