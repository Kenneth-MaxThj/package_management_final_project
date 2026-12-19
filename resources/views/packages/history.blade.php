@extends('layout.master')

@section('content')
    <div class="container">
        <h3>Received Package History</h3>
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
        @if(session('success'))
        <div class="alert alert-success mt-3 alert-dismissible fade show">
            {{session('success')}}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif
        <table class="table table-striped">
            <thead>
                <th>#</th>
                <th>Belongs To</th>
                <th>Description</th>
                <th>Status</th>
            </thead>
            <tbody>
                @foreach($packages as $package)
                <tr>
                    <th>{{$loop->iteration}}</th>
                    <td>{{$package->user->id}} - {{$package->user->name}}</td>
                    <td>{{$package->package->id}} - {{$package->package->package_description}} <br>
                        <p>Received at: {{$package->created_at}}</p></td>
                    <td>{{$package->package->status}}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        {{ $packages->links()}}
    </div>

@endsection