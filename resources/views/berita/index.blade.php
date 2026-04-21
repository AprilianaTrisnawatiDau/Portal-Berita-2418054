@extends('layouts.Admin.admin')
@section('title', 'Berita')
@section('content')
    <div class="container-fluid">
        <!--begin::Row-->
        <div class="row">
            <div class="card mb-4">
                <div class="card-header">
                    <a href="{{ route('berita.create') }}" class="btn btn-primary">
                        <i class="fa fa-plus"></i> Tambah
                    </a>
                </div>
                <!-- /.card-header -->
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th style="width: 10px">#</th>
                                    <th>Thumbnail</th>
                                    <th>Judul</th>
                                    <th>Kategori</th>
                                    <th>Tanggal</th>
                                    <th style="text-align: right; padding-right: 10px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($berita as $key => $item)
                                    <tr class="align-middle">
                                        <td>{{ $key + 1 }}</td>
                                        <td>
                                            @if($item->image)
                                                <img src="{{ asset('storage/images/'.$item->image) }}" alt="{{ $item->title }}" style="width: 50px; height: 50px; object-fit: cover; border-radius: 5px;">
                                            @else
                                                <span class="text-muted">No Image</span>
                                            @endif
                                        </td>
                                        <td>{{ $item->title }}</td>
                                        <td>{{ $item->kategori->name ?? 'Tanpa Kategori' }}</td>
                                        <td>{{ $item->created_at->format('d M Y') }}</td>
                                        <td style="text-align: right;">
                                            <a href="{{ route('berita.edit', $item->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                            <form id="delete-form-{{ $item->id }}" action="{{ route('berita.destroy', $item->id) }}" method="POST"
                                                style="display:inline;">
                                                @csrf @method('DELETE')
                                                <button type="button" data-id="{{ $item->id }}"
                                                    class="btn btn-sm btn-danger delete-btn">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" style="text-align: center; color: #999; padding: 40px;">
                                            Belum ada data berita.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <!-- /.card-body -->
            </div>
        </div>
    </div>
@endsection

