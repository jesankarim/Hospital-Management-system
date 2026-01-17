@extends('maindesign')


@section('index_page')
    <div class="page-section">
        <div class="container">
            <h1 class="text-center mb-5 wow fadeInUp">Our Doctors</h1>

            <div class="owl-carousel wow fadeInUp" id="doctorSlideshow">

                @foreach ($doctors as $doctor)
                    <div class="item">
                        <div class="card-doctor">
                            <div class="header">
                                @if ($doctor->doctors_image)
                                    <img src="{{ asset('storage/' . $doctor->doctors_image) }}" alt="Doctor Image"
                                        width="150">
                                @else
                                    <img src="{{ asset('front_end/assets/img/doctors/default.jpg') }}" alt="No Image"
                                        width="150">
                                @endif

                                <div class="meta">
                                    <a href="#"><span class="mai-call"></span></a>
                                    <a href="#"><span class="mai-logo-whatsapp"></span></a>
                                </div>
                            </div>
                            <div class="body">
                                <p class="text-xl mb-0">{{ $doctor->doctors_name }}</p>
                                <span class="text-sm text-grey">{{ $doctor->doctors_Specialty }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection
