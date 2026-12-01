
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">

    <title>Mural Inspection Report</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
        }

        h2 {
            text-align: center;
            margin-bottom: 5px;
        }

        .subtitle {
            text-align: center;
            margin-bottom: 20px;
            color: #555;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 7px;
            text-align: left;
        }

        th {
            background-color: #e9ecef;
        }

        .footer {
            margin-top: 20px;
            font-size: 9px;
        }
    </style>
</head>

<body>

    <h2>Public Mural Condition Monitoring System</h2>

    <p class="subtitle">
        Mural Inspection Report
    </p>

    <p>
        <strong>Generated:</strong>
        {{ now()->format('F d, Y h:i A') }}
    </p>

    @if(!empty($filters['site_type']))
        <p><strong>Site Type:</strong> {{ $filters['site_type'] }}</p>
    @endif

    @if(!empty($filters['priority']))
        <p><strong>Priority:</strong> {{ $filters['priority'] }}</p>
    @endif

    @if(!empty($filters['mural_code']))
        <p><strong>Mural Code:</strong> {{ $filters['mural_code'] }}</p>
    @endif

    <table>
        <thead>
            <tr>
                <th>Mural Code</th>
                <th>Mural Name</th>
                <th>Site Type</th>
                <th>Inspection Date</th>
                <th>Condition</th>
                <th>Affected Area</th>
                <th>Follow-up Priority</th>
            </tr>
        </thead>

        <tbody>
            @forelse($inspections as $inspection)
                <tr>
                    <td>{{ $inspection->mural_code }}</td>
                    <td>{{ $inspection->mural_name }}</td>
                    <td>{{ $inspection->site_type }}</td>
                    <td>{{ $inspection->inspection_date->format('M d, Y') }}</td>
                    <td>{{ $inspection->condition }}</td>
                    <td>{{ $inspection->affected_area_percent }}%</td>
                    <td>{{ $inspection->follow_up_priority }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">No matching inspection records found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Total matching inspections: {{ $inspections->count() }}
    </div>

</body>
</html>
