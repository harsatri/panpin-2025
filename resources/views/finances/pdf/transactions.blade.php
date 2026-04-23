<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Rincian Transaksi</title>
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 12px; color: #222; }
        .header { text-align: center; margin-bottom: 12px; }
        .title { font-size: 18px; font-weight: 700; }
        .period { font-size: 12px; color: #444; margin-top: 4px; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #ddd; padding: 6px 8px; }
        th { background: #1A2A40; color: #fff; font-size: 11px; }
        td { font-size: 11px; vertical-align: top; }
        .right { text-align: right; }
        .center { text-align: center; }
        .small { font-size: 10px; color: #555; }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">Laporan Rincian Transaksi</div>
        <div class="period">
            Periode: @if($tanggalMulai && $tanggalAkhir) {{ $tanggalMulai->format('d-m-Y') }} sampai {{ $tanggalAkhir->format('d-m-Y') }} @else Semua Periode @endif
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Tanggal</th>
                <th>Pelanggan</th>
                <th>Item / Layanan</th>
                <th>Kasir</th>
                <th class="right">Total</th>
                <th class="right">Dibayar</th>
                <th class="right">Sisa</th>
                <th class="center">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transactions as $t)
                <tr>
                    <td>{{ $t->id_transaksi ?? $t->id }}</td>
                    <td>{{ $t->tanggal_transaksi?->format('d-m-Y H:i') ?? '-' }}</td>
                    <td>{{ $t->nama_pelanggan ?? '-' }}@if($t->nomor_whatsapp)\n<small class="small">{{ $t->nomor_whatsapp }}</small>@endif</td>
                    <td>
                        @if($t->items && $t->items->count() > 0)
                            @foreach($t->items as $item)
                                <div>{{ $item->nama_barang }} @if($item->warna) ({{ $item->warna }}) @endif — {{ $item->jenis_layanan }} x{{ $item->qty }}</div>
                            @endforeach
                        @else
                            {{ $t->nama_layanan ?? $t->item ?? '-' }}
                        @endif
                    </td>
                    <td>{{ $t->kasir?->name ?? '-' }}</td>
                    <td class="right">Rp {{ number_format($t->total_harga ?? 0, 0, ',', '.') }}</td>
                    <td class="right">Rp {{ number_format($t->jumlah_dibayar ?? 0, 0, ',', '.') }}</td>
                    <td class="right">Rp {{ number_format($t->sisa_pembayaran ?? 0, 0, ',', '.') }}</td>
                    <td class="center">
                        @if($t->sisa_pembayaran == 0)
                            LUNAS
                        @elseif($t->jumlah_dibayar > 0)
                            DP
                        @else
                            PIUTANG
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div style="margin-top:12px; font-size:12px;">
        <strong>Ringkasan:</strong>
        <div>Total Transaksi: {{ $summary['total_transaction'] }}</div>
        <div>Total Pendapatan: Rp {{ number_format($summary['total_pendapatan'] ?? 0, 0, ',', '.') }}</div>
        <div>Total Piutang: Rp {{ number_format($summary['total_piutang'] ?? 0, 0, ',', '.') }}</div>
    </div>
</body>
</html>