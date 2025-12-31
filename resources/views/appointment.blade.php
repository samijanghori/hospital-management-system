@extends('maindesign')

@section('contact')
<div class="contact-form-main">
    <div class="container">
        <div class="row justify-content-end">
            <div class="col-xl-7 col-lg-7">
                <div class="form-wrapper">

                    <div class="form-tittle">
                        <span>Appointment Apply Form</span>
                        <h2>Appointment Form</h2>
                    </div>

                    <form action="{{ route('appointment') }}" method="POST">
                        @csrf

                        @if(session('appoint_message'))
                            <p class="bg-primary text-white p-2 mb-3">
                                your request submitted successfully
                            </p>
                        @endif

                        <div class="row">
                            <div class="col-lg-6">
                                <input type="text" name="name" placeholder="Name" required>
                            </div>

                            <div class="col-lg-6">
                                <input type="text" name="Phone" placeholder="Phone" required>
                            </div>

                            <div class="col-lg-6">
                                <select name="speciality">
                                    @foreach($doctors as $doctor)
                                        <option value="{{ $doctor->specialty }}">
                                            {{ $doctor->specialty }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-lg-6">
                                <input type="email" name="Email" placeholder="Email" required>
                            </div>

                            <div class="col-lg-12">
                                <textarea name="message" placeholder="Message"></textarea>
                            </div>

                            <div class="col-lg-12">
                                <button class="btn" type="submit">
                                    Appoint Now
                                </button>
                            </div>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
