@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Detail Event</div>

                <div class="card-body">
                        <table class="table table-bordered">
                            <tr>
                                <th>Event Name</th>
                                <td>{{ $event->event}}</td>
                            </tr>

                            <tr>
                                <th>Departement</th>
                                <td>{{ $event->osisDepartement->name}}</td>
                            </tr>

                            <tr>
                                <th>Description</th>
                                <td>{{ $event->description}}</td>
                            </tr>

                            <tr>
                                <th>Location</th>
                                <td>{{ $event->location}}</td>
                            </tr>

                            <tr>
                                <th>Start_Date</th>
                                <td>{{ $event->start_date}}</td>
                            </tr>

                            <tr>
                                <th>End_date</th>
                                <td>{{ $event->end_date}}</td>
                            </tr>

                            <tr>
                                <th>Photo / Banner</th>
                                <td>
                                    @if ($event->image)
                                        <img src="{{ asset('storage/events/' . $event->image) }}" alt="Photo {{ $event->name }}" width="150px" class="img-thumbnail">
                                    @else
                                        <span class="badge bg-secondary">Nothing Image</span>
                                    @endif
                                </td>
                            </tr>

                            <tr>
                                <th>Created_at</th>
                                <td>{{ $event->created_at}}</td>
                            </tr>
                        </table>

                        <div class="justify-content-end d-flex mt-2 gap-2">
                            <a href="{{ route('event.index') }}" class="btn btn-secondary mt-2">Back</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
