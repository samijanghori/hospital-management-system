@extends('maindesign')

@section('doctors')
<div class="team-area section-padding30">
        <div class="container">
            <!-- Section Tittle -->
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <div class="section-tittle text-center mb-100">
                        <span>Our Doctors</span>
                        <h2>Our Specialist</h2>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- single Tem -->
                 @foreach($doctors as $doctor)
                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-">
                    <div class="single-team mb-30">
                        <div class="team-img">
                            <img src="{{asset('proj_img/'.$doctor->doctor_image)}}" alt="{{$doctor->doctor_image}}">
                        </div>
                        <div class="team-caption">
                            <h3><a href="#">{{$doctor->doctor_name}}</a></h3>
                            <span>{{$doctor->specialty}}</span>
                            <!-- Team social -->
                            <div class="team-social">
                                <a href="#"><i class="fab fa-twitter"></i></a>
                                <a href="#"><i class="fas fa-globe"></i></a>
                                <a href="#"><i class="fab fa-facebook-f"></i></a>
                                <a href="#"><i class="fab fa-pinterest-p"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
           
            </div>
        </div>
    </div>

@endsection