@extends('layout')

@section('content')
    <h1>Add New Polling Unit Result</h1>

    <form method="POST" action="{{ route('polling-unit.store') }}">
        @csrf

        <div class="grid">
            <div>
                <label>Polling Unit Name</label>
                <input type="text" name="polling_unit_name" value="{{ old('polling_unit_name') }}" required>
            </div>

            <div>
                <label>Polling Unit Number</label>
                <input type="text" name="polling_unit_number" value="{{ old('polling_unit_number') }}" required>
            </div>

            <div>
                <label>Select LGA</label>
                <select name="lga_id" required>
                    <option value="">-- Select LGA --</option>
                    @foreach($lgas as $lga)
                        <option value="{{ $lga->lga_id }}" {{ old('lga_id') == $lga->lga_id ? 'selected' : '' }}>
                            {{ $lga->lga_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label>Select Ward</label>
                <select name="ward_id" required>
                    <option value="">-- Select Ward --</option>
                    @foreach($wards as $ward)
                        <option value="{{ $ward->ward_id }}" {{ old('ward_id') == $ward->ward_id ? 'selected' : '' }}>
                            {{ $ward->ward_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label>Entered By</label>
                <input type="text" name="entered_by_user" value="{{ old('entered_by_user') }}" required>
            </div>
        </div>

        <h3>Party Scores</h3>

        <div class="grid">
            @foreach($parties as $party)
                <div>
                    <label>{{ $party }}</label>
                    <input type="number" name="party_score[{{ $party }}]" min="0" value="{{ old('party_score.' . $party, 0) }}" required>
                </div>
            @endforeach
        </div>

        <button type="submit">Save Result</button>
    </form>
@endsection
