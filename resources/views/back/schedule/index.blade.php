@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">Schedule | Jadwal Piket OSIS</div>

                <div class="card-body">
                    @if (session('status'))
                    <div class="alert alert-success" role="alert">
                        {{ session('status') }}
                    </div>
                    @endif

                    <a href="{{ url('schedule/create') }}" class="btn btn-success btn-sm mb-3">Add Schedule</a>

                    <table class="table table-bordered" id="table">
                        <thead>
                        <tr class="text-center">
                            <th scope="col" width="5%">No</th>
                                <th scope="col">Member Name</th>
                                <th scope="col">Task Name</th>
                                <th scope="col">Day</th>
                                <th scope="col">Start Time</th>
                                <th scope="col">End Time</th>
                                <th scope="col">Location</th>
                                <th scope="col"width="18%">Actions</th>
                            </th>
                        </tr>
                        </thead>
                        <tbody>
                            @foreach ($schedules as $schedule)
                            <tr class="text-center">
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $schedule->member_name }}</td>
                                <td>{{ $schedule->task_name }}</td>
                                <td>{{ $schedule->day }}</td>
                                <td>{{ $schedule->start_time }} WIB </td>
                                <td>{{ $schedule->end_time }} WIB </td>
                                <td>{{ $schedule->location }}</td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-1">
                                        <a href="{{ route('schedule.show', $schedule->id) }}"
                                            class="btn btn-secondary btn-sm">Detail</a>
                                        <a href="{{ route('schedule.edit', $schedule->id) }}"
                                            class="btn btn-primary btn-sm">Edit</a>
                                        <form action="{{ route('schedule.destroy', $schedule->id) }}" method="POST"
                                            style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm"
                                                onclick="return confirm('Are you sure?')">Delete</button>
                                        </form>
                                    </div>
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
