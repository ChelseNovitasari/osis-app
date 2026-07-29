@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Detail Schedule</div>

                <div class="card-body">
                        <table class="table table-bordered">
                            <tr>
                                <th>Member Name</th>
                                <td>{{ $schedule->member_name }}</td>
                            </tr>

                            <tr>
                                <th>Task Name</th>
                                <td>{{ $schedule->task_name }}</td>
                            </tr>

                            <tr>
                                <th>Day</th>
                                <td>{{ $schedule->day }}</td>
                            </tr>

                            <tr>
                                <th>Start Time</th>
                                <td>{{ $schedule->start_time }} WIB </td>
                            </tr>
                            <tr>
                                <th>End Time</th>
                                <td>{{ $schedule->end_time }} WIB </td>
                            </tr>

                            <tr>
                                <th>Location</th>
                                <td>{{ $schedule->location }}</td>
                            </tr>

                            <tr>
                                <th>Notes</th>
                                <td>{{ $schedule->notes }}</td>
                            </tr>

                            <tr>
                                <th>Created_at</th>
                                <td>{{ $schedule->created_at}}</td>
                            </tr>
                        </table>

                        <div class="justify-content-end d-flex mt-2 gap-2">
                            <a href="{{ route('schedule.index') }}" class="btn btn-secondary mt-2">Back</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
