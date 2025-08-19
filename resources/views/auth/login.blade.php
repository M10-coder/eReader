@extends('layouts.layouts')

@section('title', 'login')

@section('content')

    <div class="col-12 d-flex justify-content-center align-items-center overflow-hidden" style="height: 100vh;">
        <div class="col-10 d-flex flex-column  col-md-8 col-lg-6">
            <div class="mb-5">
                <h2 class="text-light text-center display-4">Login To Account</h2>
            </div>

            @if (session('error'))
                <div class="d-flex justify-content-center align-items-center">
                    <div class=" col-6 alert alert-danger text-center fs-5 text-dark">
                        {{ session('error') }}
                    </div>
                </div>
            @endif

            @if(session('success'))
                <div class="d-flex justify-content-center align-items-center">
                    <div class=" col-6 alert alert-warning text-center fs-5 text-dark">
                        {{ session('success') }}
                    </div>
                </div>
            @endif

            <div >
                <form method="POST" action="{{route('login')}}">

                    @csrf




                    <div class="position-relative d-flex align-items-center ">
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



                    <div class="d-flex justify-content-around align-items-center mt-5">
                        <button type="submit" class="btn btn-outline-warning fs-2 px-4 text-light rounded">Login</button>
                        <a href="{{route('register')}}" class="fs-2 px-4 btn btn-outline-warning  text-light ">Register</a>
                    </div>
                </form>
            </div>


        </div>
    </div>



@endsection
