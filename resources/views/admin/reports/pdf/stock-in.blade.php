<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Barang Masuk</title>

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
        <h2>Laporan Barang Masuk</h2>
        <p>Sistem Informasi Inventaris Sekolah</p>
    </div>

    {{-- PERIODE LAPORAN --}}
    <div class="period">
        <strong>Periode:</strong>
        {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }}
        -
        {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}
    </div>

    {{-- TABEL BARANG MASUK --}}
    <table>
        <thead>
            <tr>
                <th width="5%">No.</th>
                <th width="14%">Tanggal</th>
                <th width="15%">Kode Barang</th>
                <th width="18%">Nama Barang</th>
                <th width="13%">Jenis Transaksi</th>
                <th width="10%">Jumlah Masuk</th>
                <th width="10%">Stok Sebelum</th>
                <th width="10%">Stok Sesudah</th>
                <th width="15%">Petugas</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($movements as $movement)
                <tr>
                    <td class="center">{{ $loop->iteration }}</td>

                    <td class="center">
                        {{ $movement->created_at?->format('d/m/Y H:i') ?? '-' }}
                    </td>

                    <td>
                        {{ $movement->item?->item_code ?? '-' }}
                    </td>

                    <td>
                        {{ $movement->item?->name ?? 'Barang terhapus' }}
                    </td>

                    <td>
                        @switch($movement->movement_type)
                            @case('stock_in')
                                Barang Masuk
                                @break

                            @case('return_in')
                                Pengembalian
                                @break

                            @case('stock_adjustment')
                                Penyesuaian Stok
                                @break

                            @default
                                {{ ucfirst(str_replace('_', ' ', $movement->movement_type)) }}
                        @endswitch
                    </td>

                    <td class="center">
                        {{ $movement->quantity }}
                    </td>

                    <td class="center">
                        {{ $movement->stock_before }}
                    </td>

                    <td class="center">
                        {{ $movement->stock_after }}
                    </td>

                    <td>
                        {{ $movement->user?->name ?? '-' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="empty">
                        Tidak ada transaksi barang masuk pada periode ini.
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
