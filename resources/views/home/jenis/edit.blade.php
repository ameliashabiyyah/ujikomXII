@extends('layouts.master')
@section('content')

<div class="content-wrapper">

    <div class="page-header">
        <h3 class="page-title">
            <span class="page-title-icon bg-gradient-primary text-white me-2">
                <i class="mdi mdi-account-edit"></i>
            </span> Edit jenis
        </h3>
    </div>

    <div class="row">
        <div class="col-12 grid-margin stretch-card">

            <div class="card">
                <div class="card-body">

                    <form class="forms-sample" action="{{ route('jenis.update', $jenis->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label>jenis</label>
                            <input type="text" name="id_jenis" value="{{ $jenis->id_jenis }}" class="form-control" required>
                        </div>

                        <button type="submit" href="{{ route('user.index') }}" class="btn btn-gradient-primary me-2">Update</button>
                        <a href="{{ route('user.index') }}" class="btn btn-light">Cancel</a>

                    </form>

                </div>
            </div>

        </div>
    </div>

</div>

@endsection
