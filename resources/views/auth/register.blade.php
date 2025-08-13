@extends('layouts.layouts')

@section('title', 'register')

@section('content')


    <div class="col-12 d-flex justify-content-center align-items-center overflow-hidden" style="height: 100vh;">
        <div class="col-10 d-flex flex-column  col-md-8 col-lg-6">
            <div class="mb-5">
                <h2 class="text-light text-center display-4">Create Account</h2>
            </div>

            <div class="mt-5">
                <form method="POST" action="{{route('register')}}">


                    @csrf


                    <div class="position-relative d-flex align-items-center ">
                        <i class="fa fa-user icon position-absolute ms-3 fs-2 text-dark"></i>
                        <input
                            class="form-control py-3  fs-3 border-3 border-black rounded-pill input-text-p py-md-4"
                            placeholder="username"
                            type="text" id="name" name="data[attributes][name]"
                            value="{{ old('data.attributes.name') }}"
                        >

                        @error('data.attributes.name')
                            <div class="ms-3 border-0 rounded text-center fs-4">
                                <p class="text-warning">{{$message}}</p>
                            </div>
                        @enderror
                    </div>

                    <div class="position-relative d-flex align-items-center mt-4 mt-md-5">
                        <i class="fa-solid fa-at position-absolute ms-3 pr-2  fs-2 text-dark"></i>

                        <input class="form-control py-3  fs-3 border-3 border-black  input-text-p rounded-pill py-md-4"  placeholder="email"
                        type="email" id="email" name="data[attributes][email]"
                               value="{{ old('data.attributes.email') }}"

                        >

                        @error('data.attributes.email')
                        <div class="ms-3 border-0 rounded text-center fs-4">
                            <p class="text-warning">{{$message}}</p>
                        </div>
                        @enderror
                    </div>


                    <livewire:show-password />

                    <div class="position-relative d-flex align-items-center mt-4 mt-md-5">
                        <i class="fa-solid fa-unlock-keyhole position-absolute ms-3 fs-2 text-dark"></i>


                        <input class="form-control py-3  fs-3 border-3 border-black input-text-p rounded-pill py-md-4" placeholder="password"
                               type="password" id="password_confirmation" name="data[attributes][password_confirmation]"
                               value="{{ old('data.attributes.password_confirmation') }}"
                        >


                    </div>

                    <div class="d-flex justify-content-around align-items-center mt-5">
                        <button type="submit" class="btn btn-outline-warning fs-2 px-4 text-light rounded">Register</button>
                        <a href="{{route('login')}}" class="fs-2 px-4 btn btn-outline-warning  text-light ">Login</a>
                    </div>
                </form>
            </div>


        </div>
    </div>



@endsection
