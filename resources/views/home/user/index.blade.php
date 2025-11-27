@extends('layouts.master')

@section('content')
<div class="content-wrapper">

    <div class="page-header">
        <h3 class="page-title">
            <span class="page-title-icon bg-gradient-primary text-white me-2">
                <i class="mdi mdi-account"></i>
            </span>
            Data User
        </h3>
    </div>

    <div class="card">
        <div class="card-body">

            {{-- Tombol Tambah User --}}
            <a href="{{ route('user.create') }}" class="btn btn-gradient-primary mb-3">
                <i class="mdi mdi-account-plus"></i> Tambah User
            </a>

            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Kasir</th>
                            <th>Email</th>
                            {{-- <th>password</th> --}}
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($user as $u)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $u->name }}</td>
                                <td>{{ $u->email }}</td>
                                {{-- <td>{{ $u->password }}</td> --}}
                                <td>

                                    <a href="{{ route('user.edit', $u->id) }}" class="btn btn-sm btn-warning">
                                        <i class="mdi mdi-pencil"></i>
                                    </a>

                                    <form action="{{ route('user.destroy', $u->id) }}"
                                          method="POST"
                                          style="display:inline-block;">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger" onclick="return confirm('Hapus user?')">
                                            <i class="mdi mdi-delete"></i>
                                        </button>
                                    </form>

                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="4" class="text-center">Belum ada data user</td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>
    </div>
</div>
@endsection
