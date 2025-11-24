@extends('layout.app')

@section('content')

    <div class="conatiner">
        <h1 class="text-center">Dashboard Page</h1>

        @if (session('succcess'))
            <div class="">File upload</div>
        @endif
        <div class="mt-4">
            <form action="{{route('csvfile')}}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label for="file" class="form-label">File Import</label>
                    <input type="file" name="csvfile" class="form-control" id="file">
                    @error('csvfile')
                        <div class="alert alert-danger mt-2">{{$message}}</div>
                    @enderror
                </div>

            {{-- @if (session('error'))
                <div class="alert alert-danger mt-2">File not upload error</div>
            @endif --}}
            <button type="submit" class="btn btn-primary">Submit</button>
            </form>
        </div>
    </div>
@endsection