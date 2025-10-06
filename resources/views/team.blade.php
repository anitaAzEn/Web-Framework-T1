@extends('layout')

@section('title', 'Our Team')

@section('content')
    <h1 class="mb-4">Meet Our Team</h1>
    <p>Our amazing team members work together to make every project a success!</p>

    <div class="row mt-4">
        <div class="col-md-4 text-center">
            <img src="https://via.placeholder.com/150" class="rounded-circle mb-3" alt="Team Member">
            <h5>Anisa</h5>
            <p>Project Manager</p>
        </div>
        <div class="col-md-4 text-center">
            <img src="https://via.placeholder.com/150" class="rounded-circle mb-3" alt="Team Member">
            <h5>Andi Nur Akifah</h5>
            <p>Lead Developer</p>
        </div>
        <div class="col-md-4 text-center">
            <img src="https://via.placeholder.com/150" class="rounded-circle mb-3" alt="Team Member">
            <h5>Anita Zakiati</h5>
            <p>UI/UX Designer</p>
        </div>
    </div>
@endsection
