@extends('layout.master')

@section('content')
    <div class="container">
        <h3>Index List</h3>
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
        @if(auth()->user()->roles=='admin')
        <a href="/create" class="btn btn-danger">+ Add Package</a>
        @endif
        <table class="table table-striped">
            <thead>
                <th>#</th>
                <th>Belongs To</th>
                <th>Description</th>
                <th>Status</th>
                <th>Actions</th>
            </thead>
            <tbody>
                @foreach($packages as $package)
                    @if($package->status != 'Not yet picked up')
                        @continue
                    @endif
                <tr>
                    <th>{{$loop->iteration}}</th>
                    <td>{{$package->user_id}} - {{$package->user->name}}</td>
                    <td>{{$package->id}} - {{$package->package_description}}</td>
                    <td>{{$package->status}}</td>
                    <td>
                        @if($package->status == 'Not yet picked up')
                            @if(auth()->user()->roles=='admin')
                            <div class="row">
                                <div class="col-7">
                                    <form action="/process" method="post">
                                        @csrf
                                        <input type="hidden" name="package_id" value="{{$package->id}}">
                                        <input type="hidden" name="user_id" value="{{$package->user->id}}">
                                        <div class="row">
                                            <div class="col-9">
                                                <input type="text" name="receive_code" id="receive_code" placeholder="Enter Code Here" required class="form-control">
                                            </div>
                                            <div class="col">
                                                <button type="submit" class="btn btn-success">Verify</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                                <div class="col">
                                    <a href="/edit/{{$package->id}}" class="btn btn-warning text-white">Edit</a>
                                </div>
                                <div class="col">
                                    <form action="/delete/{{$package->id}}" method="POST" onsubmit="return confirm('Are you sure want to delete this package?')">
                                        @csrf
                                        @method("delete")
                                        <input type="hidden" name="package_id" value="{{$package->id}}">
                                        <button type="submit" class="btn btn-danger">Delete</button>
                                    </form>
                                </div>
                            </div>
                            @else
                            <h4>{{$package->receive_code}}</h4>
                            @endif
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        {{ $packages->links()}}
    </div>

@endsection