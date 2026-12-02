
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Peminjaman</title>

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
            font-size: 10px;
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
            font-weight: bold;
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
        <h2>Laporan Peminjaman Barang</h2>
        <p>Sistem Informasi Inventaris Sekolah</p>
    </div>

    {{-- PERIODE LAPORAN --}}
    <div class="period">
        <strong>Periode:</strong>
        {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }}
        -
        {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}
    </div>

    {{-- TABEL DATA PEMINJAMAN --}}
    <table>
        <thead>
            <tr>
                <th width="4%">No.</th>
                <th width="12%">Kode Peminjaman</th>
                <th width="10%">Tanggal</th>
                <th width="15%">Peminjam</th>
                <th width="20%">Nama Barang</th>
                <th width="9%">Jumlah Diminta</th>
                <th width="9%">Jumlah Disetujui</th>
                <th width="9%">Jumlah Diserahkan</th>
                <th width="12%">Status</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($loans as $loan)
                @forelse ($loan->details as $detail)
                    <tr>
                        <td class="center">{{ $loop->parent->iteration }}.</td>

                        <td>{{ $loan->loan_code }}</td>

                        <td class="center">
                            {{ $loan->loan_date?->format('d/m/Y') ?? '-' }}
                        </td>

                        <td>
                            {{ $loan->user?->name ?? 'Pengguna terhapus' }}
                        </td>

                        <td>
                            {{ $detail->item?->name ?? 'Barang terhapus' }}
                        </td>

                        <td class="center">
                            {{ $detail->quantity_requested }}
                        </td>

                        <td class="center">
                            {{ $detail->quantity_approved ?? 0 }}
                        </td>

                        <td class="center">
                            {{ $detail->quantity_issued ?? 0 }}
                        </td>

                        <td class="center">
                            {{ ucfirst(str_replace('_', ' ', $loan->status)) }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td class="center">{{ $loop->parent->iteration }}.</td>
                        <td>{{ $loan->loan_code }}</td>
                        <td class="center">
                            {{ $loan->loan_date?->format('d/m/Y') ?? '-' }}
                        </td>
                        <td>{{ $loan->user?->name ?? 'Pengguna terhapus' }}</td>
                        <td colspan="4" class="center">Tidak ada detail barang</td>
                        <td class="center">
                            {{ ucfirst(str_replace('_', ' ', $loan->status)) }}
                        </td>
                    </tr>
                @endforelse
            @empty
                <tr>
                    <td colspan="9" class="empty">
                        Tidak ada data peminjaman pada periode ini.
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
