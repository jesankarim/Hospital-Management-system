@extends('admin.maindesign')

@section('add_doctor')
<h2 class="text-center align-center" style="padding: 20px">Add Doctor here</h2>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

    <form method="POST" action="{{ route('PostAddDoctor') }}" enctype="multipart/form-data">

        @csrf

        <div class="mb-3">
            <label class="form-label">Doctor Name</label>
            <input type="text" class="form-control" name="doctors_name">

        </div>
        <div class="mb-3">
            <label class="form-label">Doctor phone</label>
            <input type="text" class="form-control" name="doctors_phone">

        </div>
        <div class="mb-3">
            <label class="form-label">Doctor Specialty</label>
            <input type="text" class="form-control" name="doctors_Specialty">

        </div>
        <div class="mb-3">
            <label class="form-label">Doctor Room No</label>
            <input type="text" class="form-control" name="doctors_room_no">

        </div>
        <div class="mb-3">
            <label class="form-label">Doctor Image</label>
            <input type="file" class="form-control" name="doctors_image">

        </div>

        <div class="mb-3">
            <input class="btn btn-primary" type="submit" name="submit" id="add_doctor">

        </div>

    </form>
@endsection
