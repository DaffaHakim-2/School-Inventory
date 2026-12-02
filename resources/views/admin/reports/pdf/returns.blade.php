<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pengembalian</title>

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
        <h2>Laporan Pengembalian Barang</h2>
        <p>Sistem Informasi Inventaris Sekolah</p>
    </div>

    {{-- PERIODE LAPORAN --}}
    <div class="period">
        <strong>Periode:</strong>
        {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }}
        -
        {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}
    </div>

    {{-- TABEL DATA PENGEMBALIAN --}}
    <table>
        <thead>
            <tr>
                <th width="4%">No.</th>
                <th width="12%">Kode Pengembalian</th>
                <th width="10%">Tanggal</th>
                <th width="12%">Kode Peminjaman</th>
                <th width="13%">Peminjam</th>
                <th width="13%">Barang</th>
                <th width="10%">Penerima</th>
                <th width="8%">Jumlah Kembali</th>
                <th width="8%">Kondisi</th>
                <th width="10%">Catatan</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($returns as $return)
                @forelse ($return->details as $detail)
                    <tr>
                        <td class="center">
                            {{ $loop->parent->iteration }}.
                        </td>

                        <td>
                            {{ $return->return_code }}
                        </td>

                        <td class="center">
                            {{ $return->return_date?->format('d/m/Y') ?? '-' }}
                        </td>

                        <td>
                            {{ $return->loan?->loan_code ?? '-' }}
                        </td>

                        <td>
                            {{ $return->loan?->user?->name ?? 'Pengguna terhapus' }}
                        </td>

                        <td>
                            {{ $detail->loanDetail?->item?->name ?? 'Barang terhapus' }}
                        </td>

                        <td>
                            {{ $return->receiver?->name ?? '-' }}
                        </td>

                        <td class="center">
                            {{ $detail->quantity_returned }}
                        </td>

                        <td class="center">
                            {{ ucfirst(str_replace('_', ' ', $detail->condition)) }}
                        </td>

                        <td>
                            {{ $detail->notes ?? '-' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td class="center">
                            {{ $loop->parent->iteration }}.
                        </td>

                        <td>{{ $return->return_code }}</td>

                        <td class="center">
                            {{ $return->return_date?->format('d/m/Y') ?? '-' }}
                        </td>

                        <td>{{ $return->loan?->loan_code ?? '-' }}</td>

                        <td>
                            {{ $return->loan?->user?->name ?? 'Pengguna terhapus' }}
                        </td>

                        <td colspan="5" class="center">
                            Tidak ada detail barang
                        </td>
                    </tr>
                @endforelse
            @empty
                <tr>
                    <td colspan="10" class="empty">
                        Tidak ada data pengembalian pada periode ini.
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
