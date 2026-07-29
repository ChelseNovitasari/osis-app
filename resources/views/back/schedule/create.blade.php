@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Create Schedule</div>

                <div class="card-body">
                    <form action="{{ route('schedule.store') }}" method="post">
                        @csrf

                        @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                        @endif

                        @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                        @endif

                        <table class="table table-bordered">
                        <div class="row">

                            <div class="col-12 mb-2">
                                <label for="member_name" class="form-label">Member Name</label>
                                <input type="text" name="member_name" class="form-control" required>
                            </div>

                            <div class="col-12 mb-2">
                                <label for="task_name" class="form-label">Task Name</label>
                                <input type="text" name="task_name" class="form-control" required>
                            </div>

                            <div class="col-12 mb-2">
                                <label for="day" class="form-label">Day</label>
                                <select name="day" class="form-select @error('day') is-invalid @enderror" required>
                                    <option value="" hidden>-- Select Day --</option>
                                    <option value="Monday">Monday</option>
                                    <option value="Thuesday">Thuesday</option>
                                    <option value="Wednesday">Wednesday</option>
                                    <option value="Thursday">Thursday</option>
                                    <option value="Friday">Friday</option>
                                </select>
                            </div>

                            <div class="col-6 mb-2">
                                <label for="start_time" class="form-label">Start Time</label>
                                <input type="time" name="start_time"  id="start_time" class="form-control" required>
                            </div>

                            <div class="col-6 mb-2">
                                <label for="end_time" class="form-label">End Time</label>
                                <input type="time" name="end_time" id="end_time" class="form-control">
                            </div>

                            <div class="col-12 mb-2">
                                <label for="location" class="form-label">Location</label>
                                <input type="text" name="location" class="form-control" required>
                            </div>

                            <div class="col-12 mb-2">
                                <label for="notes" class="form-label">Notes</label>
                                <textarea name="notes" class="form-control" rows="3" required></textarea>
                            </div>
                        </div>

                        <div class="justify-content-end d-flex gap-1 mt-3">
                            <a href="{{ route('schedule.index') }}" class="btn btn-secondary">Cancel</a>
                            <button type="submit" class="btn btn-success">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
