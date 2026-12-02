<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Barang Rusak</title>

    <style>
        @page {
            size: A4 landscape;
            margin: 25px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #333;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header h2 {
            margin: 0 0 5px;
            font-size: 18px;
            text-transform: uppercase;
        }

        .header p {
            margin: 3px 0;
            font-size: 10px;
        }

        .period {
            margin-bottom: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #777;
            padding: 7px 5px;
            vertical-align: top;
        }

        th {
            background-color: #eaeaea;
            text-align: center;
        }

        td.center {
            text-align: center;
        }

        .footer {
            margin-top: 20px;
            text-align: right;
            font-size: 9px;
        }

        .empty {
            text-align: center;
            padding: 15px;
        }
    </style>
</head>
<body>

    {{-- HEADER LAPORAN --}}
    <div class="header">
        <h2>Laporan Barang Rusak</h2>
        <p>Sistem Informasi Inventaris Sekolah</p>
    </div>

    {{-- PERIODE LAPORAN --}}
    <div class="period">
        <strong>Periode:</strong>
        {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }}
        -
        {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}
    </div>

    {{-- TABEL BARANG RUSAK --}}
    <table>
        <thead>
            <tr>
                <th width="5%">No.</th>
                <th width="12%">Tanggal Kembali</th>
                <th width="13%">Kode Pengembalian</th>
                <th width="13%">Kode Peminjaman</th>
                <th width="15%">Peminjam</th>
                <th width="15%">Nama Barang</th>
                <th width="10%">Jumlah Rusak</th>
                <th width="12%">Penerima</th>
                <th width="15%">Catatan</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($damagedItems as $detail)
                <tr>
                    <td class="center">
                        {{ $loop->iteration }}
                    </td>

                    <td class="center">
                        {{ $detail->itemReturn?->return_date?->format('d/m/Y') ?? '-' }}
                    </td>

                    <td>
                        {{ $detail->itemReturn?->return_code ?? '-' }}
                    </td>

                    <td>
                        {{ $detail->itemReturn?->loan?->loan_code ?? '-' }}
                    </td>

                    <td>
                        {{ $detail->itemReturn?->loan?->user?->name ?? 'Pengguna terhapus' }}
                    </td>

                    <td>
                        {{ $detail->loanDetail?->item?->name ?? 'Barang terhapus' }}
                    </td>

                    <td class="center">
                        {{ $detail->quantity_returned }}
                    </td>

                    <td>
                        {{ $detail->itemReturn?->receiver?->name ?? '-' }}
                    </td>

                    <td>
                        {{ $detail->notes ?? '-' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="empty">
                        Tidak ada data barang rusak pada periode ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- FOOTER --}}
    <div class="footer">
        Dicetak pada: {{ now()->format('d/m/Y H:i') }}
    </div>

</body>
</html>
