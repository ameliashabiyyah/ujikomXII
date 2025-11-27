@extends('layouts.master')
@section('content')

<div class="content-wrapper">

    <div class="page-header">
        <h3 class="page-title">
            <span class="page-title-icon bg-gradient-primary text-white me-2">
                <i class="mdi mdi-account-plus"></i>
            </span> Tambah jenis
        </h3>
    </div>

    <div class="row">
        <div class="col-12 grid-margin stretch-card">

            <div class="card">
                <div class="card-body">

                    <form class="forms-sample" action="{{ route('jenis.store') }}" method="POST">
                        @csrf

                        <div class="form-group">
                            <label>jenis</label>
                            <input type="text" name="id_jenis" class="form-control" required>
                        </div>

                        <button type="submit" class="btn btn-gradient-primary me-2">Submit</button>
                        <a href="{{ route('jenis.index') }}" class="btn btn-light">Cancel</a>

                    </form>

                </div>
            </div>

        </div>
    </div>

</div>

@endsection
