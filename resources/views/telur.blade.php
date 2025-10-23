<!DOCTYPE html>
<html>
<style>
    body {
        font-family: sans-serif;
        font-size: 12px;
    }

    h2 {
        margin-bottom: 0;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
    }

    th,
    td {
        border: 1px solid #000;
        padding: 5px;
        text-align: center;
    }
</style>
<body>
    <h2>Laporan Produksi Telur</h2>

    @foreach($data as $kodeAyam => $detail)
        <h3>Ayam: {{ $kodeAyam }}</h3>

        <p><strong>Bulanan</strong></p>
        <table>
            <tr>
                <th>Bulan</th>
                <th>Jumlah Telur</th>
            </tr>
            @foreach($detail['Bulanan'] ?? [] as $bulan => $info)
                <tr>
                    <td>{{ $bulan }}</td>
                    <td>{{ $info['jumlahTelurPerbulan'] ?? 0 }}</td>
                </tr>
            @endforeach
        </table>

        <p><strong>Harian</strong></p>
        <table>
            <tr>
                <th>Tanggal</th>
                <th>Jumlah Telur</th>
            </tr>
            @foreach($detail['Harian'] ?? [] as $tanggal => $info)
                <tr>
                    <td>{{ $tanggal }}</td>
                    <td>{{ $info['jumlahTelurPerhari'] ?? 0 }}</td>
                </tr>
            @endforeach
        </table>
        <hr>
    @endforeach
</body>
</html>
