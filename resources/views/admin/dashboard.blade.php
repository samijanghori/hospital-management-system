@extends('admin.maindesign')

@section('body')
<div class="content-wrapper">
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="font-weight-bold">Admin Dashboard 👋</h2>
            <p class="text-muted">Overview of your hospital system</p>
        </div>
    </div>

    <div class="row">
        <div class="col-md-3">
            <div class="card bg-primary text-white mb-3">
                <div class="card-body d-flex align-items-center">
                    <img src="{{ asset('proj_img/doctor-svgrepo-com.svg') }}" width="40" class="mr-3">
                    <div>
                        <h5>Total Doctors</h5>
                        <h3>{{ $totalDoctors }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-info text-white mb-3">
                <div class="card-body d-flex align-items-center">
                    <i class="mdi mdi-calendar-multiple-check mdi-36px mr-3"></i>
                    <div>
                        <h5>Total Appointments</h5>
                        <h3>{{ $totalAppointments }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-warning text-white mb-3">
                <div class="card-body d-flex align-items-center">
                    <i class="mdi mdi-timer-sand mdi-36px mr-3"></i>
                    <div>
                        <h5>Pending</h5>
                        <h3>{{ $pendingAppointments }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-success text-white mb-3">
                <div class="card-body d-flex align-items-center">
                    <i class="mdi mdi-checkbox-marked-circle-outline mdi-36px mr-3"></i>
                    <div>
                        <h5>Accepted</h5>
                        <h3>{{ $acceptedAppointments }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Latest 5 Appointments -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">Latest Appointments</div>
                <div class="card-body">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>Patient Name</th>
                                <th>Doctor</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($latestAppointments as $app)
                            <tr>
                                <td>{{ $app->name }}</td>
                                <td>{{ $app->doctor }}</td>
                                <td>{{ ucfirst($app->status) }}</td>
                                <td>{{ $app->created_at->format('d M Y') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
