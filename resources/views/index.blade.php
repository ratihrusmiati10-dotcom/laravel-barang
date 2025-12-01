@extends('layout')

@section('content')

<style>
    body {
        background: #f4f7f5;
    }

    .table thead {
        background: #c8f7c5; /* hijau pastel */
        color: #2e5930;
        font-weight: bold;
    }

    .table tbody tr:hover {
        background: #e9ffe7;
    }

    .title {
        font-weight: bold;
        color: #2e5930;
    }

    .btn-primary {
        background: #7edc82;
        border: none;
        color: #1c421f;
    }
    .btn-primary:hover {
        background: #6ac56f;
        color: white;
    }

    .btn-warning {
        background: #f4c241;
        border: none;
    }
    .btn-danger {
        background: #e74a3b;
        border: none;
    }
</style>

<div class="container mt-4">

    <h2 class="title mb-3">Daftar Barang</h2>
    <div class="d-flex justify-content-end mb-3">
    <a href="{{ route('barang.create') }}" class="btn btn-primary">
        Tambah Barang
    </a>
</div>


    @if(session('primary'))
        <div class="alert alert-success shadow-sm">
            {{ session('primary') }}
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">

            <table class="table table-bordered mb-0">
                <thead>
                <tr class="table-primary">
    <th>Kode</th>
    <th>Barang</th>
    <th>Harga</th>
    <th width="150">Aksi</th>
</tr>

                </thead>
                <tbody>
                    @foreach($barang as $item)
                    <tr>
                        <td>{{ $item->kode }}</td>
                        <td>{{ $item->nama_barang }}</td>
                        <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                        <td>
                            <a href="{{ route('barang.edit', $item->id) }}" class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <form action="{{ route('barang.destroy', $item->id) }}" 
                                  method="POST" 
                                  style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button onclick="return confirm('Hapus barang ini?')" 
                                        class="btn btn-danger btn-sm">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

        </div>
    </div>

</div>

@endsection
