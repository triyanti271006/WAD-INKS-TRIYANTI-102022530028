<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Bahan Pembersih</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
    <h1>Edit Bahan Pembersih</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('bahan-pembersih.update', $bahanPembersih->id) }}"
          method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Nama Bahan</label>
            <input type="text" name="nama_bahan" class="form-control"
                   value="{{ old('nama_bahan', $bahanPembersih->nama_bahan) }}"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Merek</label>
            <input type="text" name="merek" class="form-control"
                   value="{{ old('merek', $bahanPembersih->merek) }}"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Stok</label>
            <input type="number" name="stok" class="form-control"
                   value="{{ old('stok', $bahanPembersih->stok) }}"
                   min="0" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Satuan</label>
            <select name="satuan" class="form-select" required>
                @foreach (['kg', 'liter', 'pcs', 'botol'] as $satuan)
                    <option value="{{ $satuan }}"
                        @selected(old('satuan', $bahanPembersih->satuan) == $satuan)>
                        {{ $satuan }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-primary">
            Simpan Perubahan
        </button>
        <a href="{{ route('bahan-pembersih.index') }}"
           class="btn btn-secondary">Kembali</a>
    </form>
</div>
</body>
</html>