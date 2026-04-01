@extends('layout')

@section('content')
    <h1>Summed Result by LGA</h1>

    <form method="GET" action="{{ route('lga.result') }}">
        <label>Select Local Government</label>
        <select name="lga_id" required>
            <option value="">-- Select LGA --</option>
            @foreach ($lgas as $lga)
                <option value="{{ $lga->lga_id }}" {{ $selectedLga == $lga->lga_id ? 'selected' : '' }}>
                    {{ $lga->lga_name }}
                </option>
            @endforeach
        </select>

        <button type="submit">View Summed Result</button>
    </form>

    @if ($summedResults->count())
        <table>
            <thead>
                <tr>
                    <th>Party</th>
                    <th>Total Score</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($summedResults as $result)
                    <tr>
                        <td>{{ $result->party_abbreviation }}</td>
                        <td>{{ $result->total_score }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>No results found for the selected LGA.</p>
    @endif
@endsection
