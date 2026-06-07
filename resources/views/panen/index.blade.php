<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Hasil Panen</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        .error { color: red; font-size: 13px; display: block; }
        input { padding: 6px; margin-bottom: 8px; width: 260px; display: block; }
        button { padding: 7px 18px; background: #4CAF50; color: white; border: none; cursor: pointer; }
    </style>
</head>
<body>
    <h2>Daftar Hasil Panen Pertanian</h2>

    <form method="POST" action="/data-panen">
        @csrf
        <div>
            <input type="text" name="nama_komoditas"
                placeholder="Nama Komoditas"
                value="{{ old('nama_komoditas') }}">
            @error('nama_komoditas')
                <span class="error">{{ $message }}</span>
            @enderror
        </div>
        <div>
            <input type="number" name="jumlah_kg"
                placeholder="Jumlah (Kg)"
                value="{{ old('jumlah_kg') }}">
            @error('jumlah_kg')
                <span class="error">{{ $message }}</span>
            @enderror
        </div>
        <div>
            <input type="date" name="tanggal_panen">
        </div>
        <button type="submit">Tambah Data</button>
    </form>

    <hr>

    <table border="1" cellpadding="10" cellspacing="0" width="100%">
        <thead style="background-color: #f2f2f2;">
            <tr>
                <th>No</th>
                <th>Nama Komoditas</th>
                <th>Jumlah (Kg)</th>
                <th>Tanggal Panen</th>
            </tr>
        </thead>
        <tbody>
            @foreach($dataPanen as $index => $item)
            <tr>
                <td align="center">{{ $index + 1 }}</td>
                <td>{{ $item->nama_komoditas }}</td>
                <td align="center">{{ $item->jumlah_kg }}</td>
                <td align="center">{{ $item->tanggal_panen }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>