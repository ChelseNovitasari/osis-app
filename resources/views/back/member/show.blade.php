@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Detail Member</div>

                <div class="card-body">
                        <table class="table table-bordered">
                            <tr>
                                <th>Name</th>
                                <td>{{ $member->name}}</td>
                            </tr>

                            <tr>
                                <th>Class</th>
                                <td>{{ $member->osisClass->name}}</td>
                            </tr>

                            <tr>
                                <th>Departement</th>
                                <td>{{ $member->osisDepartement->name}}</td>
                            </tr>

                            <tr>
                                <th>Position</th>
                                <td>{{ $member->position}}</td>
                            </tr>

                            <tr>
                                <th>Description</th>
                                <td>{{ $member->description}}</td>
                            </tr>

                            <tr>
                                <th>Photo</th>
                                <td>
                                    @if ($member->image)
                                        <img src="{{ asset('storage/members/' . $member->image) }}" alt="Photo {{ $member->name }}" width="150px" class="img-thumbnail">
                                    @else
                                        <span class="badge bg-secondary">Nothing Image</span>
                                    @endif
                                </td>
                            </tr>

                            <tr>
                                <th>Phone</th>
                                <td>{{ $member->phone}}</td>
                            </tr>

                            <tr>
                                <th>Email</th>
                                <td>{{ $member->email}}</td>
                            </tr>

                            <tr>
                                <th>Created_at</th>
                                <td>{{ $member->created_at}}</td>
                            </tr>
                        </table>

                        <div class="justify-content-end d-flex mt-2 gap-2">
                            <a href="{{ route('member.index') }}" class="btn btn-secondary mt-2">Back</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
