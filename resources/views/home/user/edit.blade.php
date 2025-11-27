@extends('layouts.master')
@section('content')

<div class="content-wrapper">

    <div class="page-header">
        <h3 class="page-title">
            <span class="page-title-icon bg-gradient-primary text-white me-2">
                <i class="mdi mdi-account-edit"></i>
            </span> Edit User
        </h3>
    </div>

    <div class="row">
        <div class="col-12 grid-margin stretch-card">

            <div class="card">
                <div class="card-body">

                    <form class="forms-sample" action="{{ route('user.update', $user->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label>Nama</label>
                            <input type="text" name="name" value="{{ $user->name }}" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label>Email</label>
                            <input type="text" name="email" value="{{ $user->email }}" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label>Password</label>
                            <input type="text" name="password" class="form-control">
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
