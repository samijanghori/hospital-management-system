@extends('admin.maindesign')

@section('viewtable')
<table>
    <thead>
        <tr>
            <th>Name</th>
            <th>Phone</th>
            <th>Speciality</th>
            <th>Email</th>
            <th>message</th>
            <th>status</th>
        </tr>
    </thead>
    <tbody>
        @foreach($appoint as $app)
        <tr>
            <td>{{ $app->name }}</td>
            <td>{{ $app->phone }}</td>
            <td>{{ $app->speciality }}</td>
            <td>{{ $app->email }}</td>
            <td>{{ $app->message }}</td>
            <td>{{ $app->status }}</td>
            <td>
           <td>
    <form action="{{ route('update_status', $app->id) }}" method="POST">
        @csrf
        <select name="status" onchange="this.form.submit()">
            <option value="pending" {{ $app->status == 'pending' ? 'selected' : '' }}>pending</option>
            <option value="accept" {{ $app->status == 'accept' ? 'selected' : '' }}>accept</option>
            <option value="cancel" {{ $app->status == 'cancel' ? 'selected' : '' }}>cancel</option>
        </select>
    </form>
</td>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
