@extends('layout.app')

@section('content')

    <div class="conatiner">
        <h1 class="text-center">Login Page</h1>
        @if (session('fail'))
            <div class="alert alert-danger mt-2">With permisson not access</div>
        @endif
        <form action="{{route('login')}}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="exampleInputEmail1" class="form-label">Email address</label>
                <input type="email" name="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                @error('email')
                    <div class="alert alert-danger mt-2">{{$message}}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="exampleInputPassword1" class="form-label">Password</label>
                <input type="password" name="password" class="form-control" id="exampleInputPassword1">
                @error('password')
                    <div class="alert alert-danger mt-2">{{$message}}</div>
                @enderror
            </div>
             @if (session('error'))
                <div class="alert alert-danger mt-2">Error in login details</div>
            @endif
            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
    </div>

@endsection