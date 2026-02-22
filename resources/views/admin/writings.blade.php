@extends('layouts.admin')

@section('title', 'Writings Management - Admin Antzhvfn')

@section('content')
<div class="admin-container">
    <div class="admin-header">
        <h1 class="admin-title">Writings Management</h1>
        <a href="{{ route('admin.writings.create') }}" class="btn btn-primary">Tulis Baru</a>
    </div>
    
    @if($writings->isEmpty())
        <div class="empty-state">
            <p>Belum ada tulisan.</p>
        </div>
    @else
        <div class="table-container">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Judul</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($writings as $writing)
                        <tr>
                            <td>
                                <strong>{{ $writing->title }}</strong>
                                @if($writing->summary)
                                    <br><small class="text-muted">{{ Str::limit($writing->summary, 60) }}</small>
                                @endif
                            </td>
                            <td>{{ $writing->created_at->format('d M Y') }}</td>
                            <td>
                                @if($writing->is_private)
                                    <span class="badge badge-red">Private</span>
                                @elseif($writing->is_draft)
                                    <span class="badge badge-yellow">Draft</span>
                                @else
                                    <span class="badge badge-green">Published</span>
                                @endif
                            </td>
                            <td>
                                <div class="action-buttons-inline">
                                    <a href="{{ route('admin.writings.edit', $writing->id) }}" class="btn-small btn-secondary">Edit</a>
                                    <form action="{{ route('admin.writings.delete', $writing->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Yakin ingin menghapus tulisan ini?')">
                                        @csrf
                                        <button type="submit" class="btn-small btn-danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
