<!DOCTYPE html>
<html>
<head>
<title>Keuangan Harian</title>
<style>
body { font-family: Arial; background: #f4f6f9; padding: 20px; }
.card { background: white; padding: 15px; border-radius: 8px; margin-bottom: 15px; }
.saldo { font-size: 20px; font-weight: bold; color: green; }
.btn { background: blue; color: white; padding: 8px; text-decoration: none; }
.masuk { color: green; }
.keluar { color: red; }

/* tambahan untuk tabel */
table { width: 100%; border-collapse: collapse; }
th, td { padding: 10px; border-bottom: 1px solid #ddd; }
th { background: #eee; text-align: left; }
tr:hover { background: #f1f1f1; }
</style>
</head>
<body>

<h1>Catatan Keuangan</h1>

<div class="card saldo">
Saldo: Rp {{ $saldo }}
</div>

<a href="/transaksi/create" class="btn">Tambah</a>

<div class="card">
<table>
    <thead>
        <tr>
            <th>Tanggal</th>
            <th>Keterangan</th>
            <th>Jenis</th>
            <th>Jumlah</th>
        </tr>
    </thead>
    <tbody>
        @foreach($data as $t)
        <tr>
            <td>{{ $t->tanggal }}</td>
            <td>{{ $t->keterangan }}</td>
            <td>
                @if($t->jenis == 'masuk')
                    <span class="masuk">Masuk</span>
                @else
                    <span class="keluar">Keluar</span>
                @endif
            </td>
            <td>
                @if($t->jenis == 'masuk')
                    <span class="masuk">+ Rp{{ $t->jumlah }}</span>
                @else
                    <span class="keluar">- Rp{{ $t->jumlah }}</span>
                @endif
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
</div>

</body>
</html>