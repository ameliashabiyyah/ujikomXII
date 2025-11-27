@extends('layouts.master')

@section('content')
<div class="content-wrapper">

    <div class="page-header">
        <h3 class="page-title">
            <span class="page-title-icon bg-gradient-primary text-white me-2">
                <i class="mdi mdi-account"></i>
            </span>
            Data Jenis
        </h3>
    </div>

    <div class="card">
        <div class="card-body">

            {{-- Tombol Tambah User --}}
            <a href="{{ route('jenis.create') }}" class="btn btn-gradient-primary mb-3">
                <i class="mdi mdi-account-plus"></i> Tambah jenis
            </a>

            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>jenis</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($jenis as $j)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $j->id_jenis }}</td>

                                <td>

                                    <a href="{{ route('jenis.edit', $j->id) }}" class="btn btn-sm btn-warning">
                                        <i class="mdi mdi-pencil"></i>
                                    </a>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="4" class="text-center">Belum ada data jenis</td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>
    </div>
</div>
@endsection
