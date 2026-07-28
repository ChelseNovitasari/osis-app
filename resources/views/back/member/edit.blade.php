@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Update Member</div>

                <div class="card-body">
                    <form action="{{ route('member.update', $member->id) }}" method="post"
                        enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <input type="hidden" name="oldPhoto" value="{{ $member->photo }}">

                        @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                        @endif

                        <table class="table table-bordered">
                            <div class="row">
                                <div class="col-6 mb-2">
                                    <label for="osis_class_id" class="form-label">Class</label>
                                    <select name="osis_class_id" class="form-control">
                                        <option value="" hidden>-- select --</option>
                                        @foreach ($classes as $class)
                                        <option value="{{$class->id}}"
                                            {{ old('osis_class_id', $member->osis_class_id) == $class->id ? 'selected' : ''}}>
                                            {{$class->name}}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-6 mb-2">
                                    <label for="departement_class_id" class="form-label">Departement</label>
                                    <select name="osis_departement_id" class="form-control">
                                        <option value="" hidden>-- select --</option>
                                        @foreach ($departements as $departement)
                                        <option value="{{$departement->id}}"
                                            {{ old('osis_departement_id', $member->osis_departement_id) == $departement->id ? 'selected' : ''}}>
                                            {{$departement->name}}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-6 mb-2">
                                    <label for="name" class="form-label">Name</label>
                                    <input type="text" name="name" class="form-control"
                                        value="{{ old('name', $member->name) }}">
                                </div>

                                <div class="col-6 mb-2">
                                    <label for="position" class="form-label">Position</label>
                                    <input type="text" name="position" class="form-control"
                                        value="{{ old('position', $member->position) }}">
                                </div>
                            </div>

                            <div class="mb-2">
                                <label for="description" class="form-label">Description</label>
                                <textarea name="description" class="form-control"
                                    rows="3">{{ old('description', $member->description) }}</textarea>
                            </div>

                            <div class="mb-2">
                                <label for="image" class="form-label">Photo</label>
                                <input type="file" name="image" id="image" class="form-control" accept="image/*" value="{{ old('image', $member->image) }}>

                                <div class="mt-2">
                                    @if ($member->image)
                                        <img src="{{ asset('storage/members/'.$member->image) }}" id="img-view" width="100px" class="img-thumbnail">
                                    @else
                                        <img src="#" id="img-view" width="100px" class="img-thumbnail d-none">
                                        <small src="text-muted d-block mt-1" id="no-img-text">Nothing old photo</small>
                                    @endif
                                </div>
                            </div>

                            <div class="mb-2">
                                <label for="phone" class="form-label">Phone</label>
                                <input type="number" min="0" name="phone" class="form-control"
                                    value="{{ old('phone', $member->phone) }}">
                            </div>

                            <div class="mb-2">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" name="email" class="form-control"
                                    value="{{ old('email', $member->email) }}">
                            </div>

                            <div class="justify-content-end d-flex gap-1 mt-2">
                                <a href="{{ route('member.index') }}" class="btn btn-secondary mt-2">Cancel</a>
                                <button type="submit" name="submit" class="btn btn-success mt-2">Update</button>
                            </div>
                        </table>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('image').addEventListener('change', function(e) {
        const file = e.target.files[0];
        const imgView = document.getElementById('img-view');
        const noImgText = document.getElementById('no-img-text');

        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                imgView.src = e.target.result;
                imgView.classList.remove('d-none');
            }
            reader.readAsDataURL(file);
        }
    });
</script>
@endsection
