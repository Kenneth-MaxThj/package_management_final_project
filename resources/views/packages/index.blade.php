@extends('layout.master')

@section('content')
    <div class="container">
        <h3>Index List</h3>
        @if(auth()->user()->roles=='admin')
        <a href="/create" class="btn btn-danger">Add Package</a>
        @endif
        <table class="table table-striped">
            <thead>
                <th>#</th>
                <th>Belongs To</th>
                <th>Description</th>
                <th>Status</th>
                <th></th>
            </thead>
            <tbody>
                @foreach($packages as $package)
                <tr>
                    <th>{{$loop->iteration}}</th>
                    <td>{{$package->user_id}} - {{$package->user->name}}</td>
                    <td>{{$package->package_description}}</td>
                    <td>{{$package->status}}</td>
                    <td>
                        @if($package->status == 'Not yet picked up')
                            @if(auth()->user()->roles=='admin')
                                <form action="/process" method="post">
                                    @csrf
                                    <input type="hidden" name="package_id" value="{{$package->id}}">
                                    <input type="hidden" name="user_id" value="{{$package->user->id}}">
                                    <input type="text" name="receive_code" id="receive_code" placeholder="Enter Code Here" required>
                                    <button type="submit" class="btn btn-danger">Verify</button>
                                </form>
                            @else
                            <h4>{{$package->receive_code}}</h4>
                            @endif
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

@endsection