
@extends('layouts.app')

@section('title', 'Edit Inspection')

@section('content')

<div class="row justify-content-center">
    <div class="col-lg-9">

        <div class="card shadow-sm">

            <div class="card-header bg-white py-3">
                <h4 class="fw-bold mb-0">Edit Mural Inspection</h4>
            </div>

            <div class="card-body p-4">

                <form action="{{ route('inspections.update', $inspection->id) }}"
                      method="POST">

                    @csrf
                    @method('PUT')

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Mural Code</label>

                            <input type="text"
                                   name="mural_code"
                                   class="form-control"
                                   value="{{ old('mural_code', $inspection->mural_code) }}"
                                   required>

                            @error('mural_code')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Mural Name</label>

                            <input type="text"
                                   name="mural_name"
                                   class="form-control"
                                   value="{{ old('mural_name', $inspection->mural_name) }}"
                                   required>

                            @error('mural_name')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Site Type</label>

                            <select name="site_type" class="form-select" required>
                                <option value="">Select Site Type</option>

                                @foreach(['Park', 'School', 'Public Market', 'Community Center'] as $site)
                                    <option value="{{ $site }}"
                                        {{ old('site_type', $inspection->site_type) == $site ? 'selected' : '' }}>
                                        {{ $site }}
                                    </option>
                                @endforeach
                            </select>

                            @error('site_type')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Inspection Date</label>

                            <input type="date"
                                   name="inspection_date"
                                   class="form-control"
                                   value="{{ old('inspection_date', $inspection->inspection_date->format('Y-m-d')) }}"
                                   max="{{ date('Y-m-d') }}"
                                   required>

                            @error('inspection_date')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Condition</label>

                            <select name="condition" class="form-select" required>
                                <option value="">Select Condition</option>

                                @foreach(['Good', 'Faded', 'Peeling', 'Damaged'] as $condition)
                                    <option value="{{ $condition }}"
                                        {{ old('condition', $inspection->condition) == $condition ? 'selected' : '' }}>
                                        {{ $condition }}
                                    </option>
                                @endforeach
                            </select>

                            @error('condition')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">
                                Affected Area (%)
                            </label>

                            <input type="number"
                                   name="affected_area_percent"
                                   class="form-control"
                                   min="0"
                                   max="100"
                                   step="1"
                                   value="{{ old('affected_area_percent', $inspection->affected_area_percent) }}"
                                   required>

                            @error('affected_area_percent')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="col-12 mb-3">
                            <label class="form-label fw-semibold">Inspection Notes</label>

                            <textarea name="inspection_notes"
                                      class="form-control"
                                      rows="4"
                                      required>{{ old('inspection_notes', $inspection->inspection_notes) }}</textarea>

                            @error('inspection_notes')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                    </div>

                    <div class="alert alert-info">
                        Follow-up priority will automatically be recalculated when you save.
                    </div>

                    <div class="d-flex justify-content-end gap-2">

                        <a href="{{ route('inspections.index') }}"
                           class="btn btn-secondary">
                            Cancel
                        </a>

                        <button type="submit" class="btn btn-primary">
                            Update Inspection
                        </button>

                    </div>

                </form>

            </div>
        </div>

    </div>
</div>

@endsection
