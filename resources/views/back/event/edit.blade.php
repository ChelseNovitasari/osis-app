@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Edit Event</div>

                <div class="card-body">
                    <form action="{{ route('event.update', $event->id) }}" method="post" enctype="multipart/form-data">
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
                                    <label for="event" class="form-label">Event Name</label>
                                    <input type="text" name="event" class="form-control"
                                        value="{{ old('event', $event->event)}}" required>
                                </div>

                                <div class="col-12 mb-2">
                                    <label for="departement_class_id" class="form-label">Departement</label>
                                    <select name="osis_departement_id" class="form-control">
                                        <option value="" hidden>-- Select Departement --</option>
                                        @foreach ($departements as $departement)
                                        <option value="{{$departement->id}}"
                                            {{ old('osis_departement_id', $event->osis_departement_id) == $departement->id ? 'selected' : ''}}>
                                            {{$departement->name}}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-6 mb-2">
                                    <label for="start_date" class="form-label">Start Date</label>
                                    <input type="date" name="start_date" class="form-control"
                                        value="{{ old('start_date', $event->start_date) }}" required>
                                </div>

                                <div class="col-6 mb-2">
                                    <label for="end_date" class="form-label">End Date</label>
                                    <input type="date" name="end_date" class="form-control"
                                        value="{{ old('end_date', $event->end_date) }}">
                                </div>

                                <div class="col-12 mb-2">
                                    <label for="location" class="form-label">Location</label>
                                    <input type="text" name="location" class="form-control"
                                        value="{{ old('location', $event->location) }}" required>
                                </div>

                                <div class="col-12 mb-2">
                                    <label for="description" class="form-label">Description</label>
                                    <textarea name="description" class="form-control" rows="3"
                                        required>{{ old('description', $event->description) }}</textarea>
                                </div>

                                <div class="col-12 mb-2">
                                    <label for="image" class="form-label">Image / Banner</label>
                                    <input type="file" name="image" id="image" class="form-control" accept="image/*"
                                        onchange="previewImage(this)">

                                    <div class="mt-2">
                                        <img src="{{ $event->image ? asset('storage/events/' . $event->image) : '' }}"
                                            id="img-view" width="120px" class="img-thumbnail {{ $event->image ? '' : 'd-none' }}" alt="Preview Image">
                                    </div>
                                </div>
                            </div>

                            <div class="justify-content-end d-flex gap-1 mt-3">
                                <a href="{{ route('event.index') }}" class="btn btn-secondary">Cancel</a>
                                <button type="submit" class="btn btn-success">Submit</button>
                            </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function previewImage(input) {
        const imgView = document.getElementById('img-view');

        if (input.files && input.files[0]) {
            const reader = new FileReader();

            reader.onload = function (e) {
                imgView.src = e.target.result;
                imgView.classList.remove('d-none');
            }

            reader.readAsDataURL(input.files[0]);
        }
    }

</script>
@endsection
