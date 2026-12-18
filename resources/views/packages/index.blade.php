@extends('layout.master')

@section('content')
    <div class="container">
        <h3>Index List</h3>
        @if(auth()->user()->roles=='admin')
        <a href="/create" class="btn btn-danger">Add Package</a>
        @endif
        <table class="table">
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
                    <td>{{$package->id}}</td>
                    <td>{{$package->user_id}} - {{$package->user->name}}</td>
                    <td>{{$package->package_description}}</td>
                    <td>{{$package->status}}</td>
                    <td>
                        @if(auth()->user()->roles=='admin')
                        <form action="">
                            @csrf
                            <input type="hidden" name="package_id" value="{{$package->id}}">
                            <input type="text" name="receive_code" id="receive_code" placeholder="Enter Code Here" required>
                            <button type="submit" class="btn btn-danger">Verify</button>
                        </form>
                        @else
                        <h4>{{$package->receive_code}}</h4>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

@endsection