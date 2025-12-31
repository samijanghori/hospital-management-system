@extends('admin.maindesign')

@section('body')
<div class="row">
    <div class="col-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Add Doctor</h4>
                <p class="card-description">Enter the doctor's information</p>

                <form class="forms-sample" method="POST" action="{{route('post_add_doctor')}}" enctype="multipart/form-data">
                    @csrf
                    <div class="bg bg-primary" >
                    @if(session('doctor_added'))
                    <p class="bg bg-danger" > doctor added suucessfully </p>  
                    </div>
                    @endif
                    <!-- Doctor Name -->
                    <div class="form-group">
                        <label for="doctor_name">Doctor Name</label>
                        <input type="text" class="form-control" id="doctor_name" name="doctor_name" placeholder="Doctor Name">
                    </div>

                    <!-- Doctor Phone -->
                    <div class="form-group">
                        <label for="doctor_phone">Doctor Phone</label>
                        <input type="text" class="form-control" id="doctor_phone" name="doctor_phone" placeholder="Doctor Phone">
                    </div>

                    <!-- Specialty -->
                    <div class="form-group">
                        <label for="specialty">Specialty</label>
                        <input type="text" class="form-control" id="specialty" name="specialty" placeholder="Specialty">
                    </div>

                    <!-- Room Number -->
                    <div class="form-group">
                        <label for="room_number">Room Number</label>
                        <input type="text" class="form-control" id="room_number" name="room_number" placeholder="Room Number">
                    </div>

                    <!-- Doctor Image -->
                    <div class="form-group">
                        <label for="doctor_image">Doctor Image</label>
                        <input type="file" class="form-control" id="doctor_image" name="doctor_image">
                    </div>

                    <button type="submit" class="btn btn-primary mr-2">Save</button>
                    <button type="reset" class="btn btn-light">Reset</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
