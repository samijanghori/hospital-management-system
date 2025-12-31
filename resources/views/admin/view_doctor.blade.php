@extends('admin.maindesign')

@section('viewtable')
<table>
    <thead>
        <tr>
            <th>Name</th>
            <th>Phone</th>
            <th>Speciality</th>
            <th>RNumber</th>
            <th>image</th>
            <th>action</th>
        </tr>
    </thead>
    <tbody>
        @foreach($doctor as $doc)
        <tr>
            <td>{{ $doc->doctor_name }}</td>
            <td>{{ $doc->doctor_phone }}</td>
            <td>{{ $doc->specialty }}</td>
            <td>{{ $doc->room_number }}</td>
            <td>
                <img src="{{ asset('proj_img/'.$doc->doctor_image) }}"
                     style="width:100px; height:150px; margin:10px;">
            </td>
            <td>
                <a href="{{ route('delete_doctor', $doc->id) }}">Delete</a>
                <a href="{{ route('update_doctor', $doc->id) }}">Update</a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
