@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">Member</div>

                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif

                    <a href="{{ url('member/create') }}" class="btn btn-success btn-sm mb-3">Add Member</a>

                    <table class="table table-bordered" id="table">
                        <thead>
                            <tr class="text-center">
                                <th scope="col">No</th>
                                <th scope="col">Name</th>
                                <th scope="col">Class</th>
                                <th scope="col">Departement</th>
                                <th scope="col">Position</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                           @foreach ($members as $member)
                            <tr class="text-center">
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $member->name }}</td>
                                <td>{{ $member->osisClass->name }}</td>
                                <td>{{ $member->osisDepartement->name }}</td>
                                <td>{{ $member->position }}</td>
                                <td class="text-center">{{ $member->action }}
                                    <a href="{{ url('member/'.$member->id); }}" class="btn btn-secondary">Detail</a>
                                    <a href="{{ url('member/'.$member->id.'/edit')}}" class="btn btn-primary">Edit</a>
                                    <form action="{{ route('member.destroy', $member->id) }}" method="POST" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                                    </form>
                                </td>
                            </tr>
                           @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
