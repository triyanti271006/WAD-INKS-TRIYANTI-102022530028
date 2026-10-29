<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Bahan Pembersih</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
    <h1>Data Bahan Pembersih</h1>

    @if (session('pesan'))
        <div class="alert alert-success">
            {{ session('pesan') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            Periksa kembali data yang dimasukkan.
        </div>
    @endif

    <a href="{{ route('bahan-pembersih.create') }}"
       class="btn btn-primary mb-3">
        Tambah Bahan Pembersih
    </a>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>No.</th>
                <th>Nama Bahan</th>
                <th>Merek</th>
                <th>Stok</th>
                <th>Satuan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($bahanPembersih as $bahan)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $bahan->nama_bahan }}</td>
                    <td>{{ $bahan->merek }}</td>
                    <td>{{ $bahan->stok }}</td>
                    <td>{{ $bahan->satuan }}</td>
                    <td>
                        <a href="{{ route('bahan-pembersih.edit', $bahan->id) }}"
                           class="btn btn-warning btn-sm">Edit</a>

                        <form action="{{ route('bahan-pembersih.destroy', $bahan->id) }}"
                              method="POST" class="d-inline"
                              onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">
                        Belum ada data bahan pembersih.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
</body>
</html>