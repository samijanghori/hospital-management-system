@extends('maindesign')
@section('userpart')
<table>
    <thead>
        <tr>
            <th>Name</th>
            <th>Phone</th>
            <th>Speciality</th>
            <th>Status</th>
            <th>Message</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
    @foreach($appointments as $appoint)
        <tr>
            <td>{{ $appoint->name }}</td>
            <td>{{ $appoint->phone }}</td>
            <td>{{ $appoint->speciality }}</td>
            <td>{{ $appoint->status }}</td>
            <td>{{ $appoint->message }}</td>
            <td>
                <form action="{{ route('appointments.cancel', $appoint->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to cancel this appointment?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">Cancel</button>
                </form>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>

@endsection