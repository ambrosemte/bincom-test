@extends('layout')

@section('content')
    <h1>Polling Unit Result</h1>

    <form method="GET" action="{{ route('polling-unit.result') }}">
        <label>Select Polling Unit</label>
        <select name="polling-unit-id" required>
            <option value="">-- Select Polling Unit --</option>
            @foreach ($pollingUnits as $unit)
                <option value="{{ $unit->uniqueid }}" {{ $selectedPollingUnit == $unit->uniqueid ? 'selected' : '' }}>
                    {{ $unit->polling_unit_name }} ({{ $unit->polling_unit_number }})
                </option>
            @endforeach
        </select>

        <button type="submit">View Result</button>
    </form>

    @if (count($results))
        <table>
            <thead>
                <tr>
                    <th>Party</th>
                    <th>Score</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($results as $result)
                    <tr>
                        <td>{{ $result->party_abbreviation }}</td>
                        <td>{{ $result->party_score }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>No results found for the selected polling unit.</p>
    @endif
@endsection
