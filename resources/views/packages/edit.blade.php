@extends('layout.master')

@section('content')
    <div class="container">
        <h3>Update Package Details</h3>
        {{-- tempat message error --}}
            @if ($errors->any())
                <div class="alert alert-danger mt-3 alert-dismissible fade show">
                    <strong>Terjadi kesalahan!</strong>
                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{$error}}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif 
        <a href="/index" class="btn btn-danger mb-3">Go back</a>
        <form action="/update" method="post">
            @csrf
            @method('put')
            <div class="mb-3"> 
                <label for="">Tenant Id</label>
                <input type="number" name="user_id" id="user_id" class="form-control" value="{{$package->user_id}}">
                <input type="number" name="package_id" id="package_id" value="{{$package->id}}" hidden>
            </div>
            <div class="mb-3"> 
                <label for="">Package Description</label>
                <input type="text" name="package_description" id="package_description" class="form-control" value="{{$package->package_description}}">
            </div>
            <div class="mb-3"> 
                <label for="">Courier</label>
                <input type="text" name="courier" id="courier" class="form-control" value="{{$package->courier}}">
            </div>
            <button type="submit" class="btn btn-success">Update Package</button>
        </form>
    </div>

@endsection