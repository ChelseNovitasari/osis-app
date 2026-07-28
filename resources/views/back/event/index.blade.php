@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">Event</div>

                <div class="card-body">
                    @if (session('status'))
                    <div class="alert alert-success" role="alert">
                        {{ session('status') }}
                    </div>
                    @endif

                    <a href="{{ url('event/create') }}" class="btn btn-success btn-sm mb-3">Add Event</a>

                    <table class="table table-bordered" id="table">
                        <thead>
                        <tr class="text-center">
                            <th scope="col" width="5%">No</th>
                            <th scope="col">Event</th>
                            <th scope="col">Departement</th>
                            <th scope="col">Description</th>
                            <th scope="col">Location</th>
                            <th scope="col">Start Date</th>
                            <th scope="col">End Date</th>
                            <th scope="col" class="text-center">Image</th>
                            <th scope="col" class="text-center" width="18%">Actions</th>
                        </tr>
                        </thead>
                        <tbody>
                            @forelse ($events as $event)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td><strong>{{ $event->event }}</strong></td>
                                <td>{{ $event->osisDepartement->name ?? '-' }}</td>
                                <td>{{ $event->description }}</td>
                                <td>{{ $event->location }}</td>
                                <td>{{ $event->start_date }}</td>
                                <td>{{ $event->end_date ?? '-' }}</td>
                                <td class="text-center">
                                    @if ($event->image)
                                    <img src="{{ asset('storage/events/' . $event->image) }}" alt="Event Image"
                                        width="60" class="img-thumbnail">
                                    @else
                                    <span class="badge bg-secondary">No Image</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-1">
                                        <a href="{{ route('event.show', $event->id) }}"
                                            class="btn btn-secondary btn-sm">Detail</a>
                                        <a href="{{ route('event.edit', $event->id) }}"
                                            class="btn btn-primary btn-sm">Edit</a>
                                        <form action="{{ route('event.destroy', $event->id) }}" method="POST"
                                            style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm"
                                                onclick="return confirm('Are you sure?')">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted py-3">Belum ada data event.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
