@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Create Member</div>

                <div class="card-body">
                    <form action="{{ route('member.store') }}" method="post" enctype="multipart/form-data">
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
                                <div class="col-6 mb-2">
                                    <label for="osis_class_id" class="form-label">Class</label>
                                    <select name="osis_class_id" class="form-control">
                                        <option value="" hidden>-- select --</option>
                                        @foreach ($classes as $class)
                                        <option value="{{$class->id}}">{{$class->name}}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-6 mb-2">
                                    <label for="departement_class_id" class="form-label">Departement</label>
                                    <select name="osis_departement_id" class="form-control">
                                        <option value="" hidden>-- select --</option>
                                        @foreach ($departements as $departement)
                                        <option value="{{$departement->id}}">{{$departement->name}}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-6 mb-2">
                                    <label for="name" class="form-label">Name</label>
                                    <input type="text" name="name" class="form-control">
                                </div>

                                <div class="col-6 mb-2">
                                    <label for="position" class="form-label">Position</label>
                                    <input type="text" name="position" class="form-control">
                                </div>
                            </div>

                            <div class="mb-2">
                                <label for="description" class="form-label">Description</label>
                                <textarea type="text-area" name="description" class="form-control"></textarea>
                            </div>

                            <div class="mb-2">
                                <label for="image">Image</label>
                                <input type="file" name="image" id="image" class="form-control" onchange="previewImage(this)">

                                <img src="" id="img-view" width="100px" class="mt-2 img-thumbnail">
                            </div>

                            <div class="mb-2">
                                <label for="phone" class="form-label">Phone</label>
                                <input type="number" min="0" name="phone" class="form-control">
                            </div>

                            <div class="mb-2">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" name="email" class="form-control">
                            </div>

                            <div class="justify-content-end d-flex gap-1 mt-2">
                                <a href="{{ route('member.index') }}" class="btn btn-secondary mt-2">Cancel</a>
                                <button type="submit" name="submit" class="btn btn-success mt-2">Submit</button>
                            </div>
                        </table>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

<script>
    function previewImage(input) {
        const imgView = document.getElementById('img-view');

        if (input.files && input.files[0]) {
            const reader = new FileReader();

            reader.onload = function(e) {
                imgView.src = e.target.result;
                imgView.classList.remove('d-none'); 
            }

            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
