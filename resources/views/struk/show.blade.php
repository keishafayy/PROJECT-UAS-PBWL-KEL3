<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Struk {{ $order->kode_invoice ?? '#' . $order->id }} - {{ $setting->nama_usaha }}</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f8fafc;
            color: #0f172a;
            margin: 0;
            padding: 24px 16px;
        }
        .actions {
            max-width: 520px;
            margin: 0 auto 16px;
            display: flex;
            justify-content: space-between;
            gap: 12px;
        }
        .btn {
            display: inline-block;
            padding: 10px 16px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #334155;
            cursor: pointer;
        }
        .btn-primary {
            background: #d97706;
            border-color: #d97706;
            color: #ffffff;
        }
        .receipt {
            max-width: 520px;
            margin: 0 auto;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 28px;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.06);
        }
        .header {
            text-align: center;
            border-bottom: 2px dashed #cbd5e1;
            padding-bottom: 16px;
            margin-bottom: 16px;
        }
        .header h1 {
            margin: 0;
            font-size: 20px;
            font-weight: 800;
        }
        .header p {
            margin: 4px 0 0;
            font-size: 12px;
            color: #475569;
        }
        .meta {
            font-size: 12px;
            margin-bottom: 16px;
            border-bottom: 1px dashed #cbd5e1;
            padding-bottom: 14px;
        }
        .meta-row {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 6px;
        }
        .meta-label { color: #64748b; }
        .meta-value { font-weight: 600; text-align: right; }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
            margin-bottom: 14px;
        }
        th {
            text-align: left;
            padding: 8px 0;
            border-bottom: 1px solid #e2e8f0;
            color: #64748b;
            font-size: 11px;
            text-transform: uppercase;
        }
        td {
            padding: 8px 0;
            border-bottom: 1px solid #f1f5f9;
        }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .summary {
            border-top: 2px dashed #cbd5e1;
            padding-top: 12px;
            font-size: 13px;
        }
        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 6px;
        }
        .summary-total {
            font-size: 16px;
            font-weight: 800;
            color: #b45309;
            margin-top: 8px;
        }
        .badge-lunas {
            display: inline-block;
            background: #dcfce7;
            color: #166534;
            padding: 2px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
        }
        .footer {
            margin-top: 20px;
            padding-top: 14px;
            border-top: 1px dashed #cbd5e1;
            text-align: center;
            font-size: 11px;
            color: #64748b;
        }
        @media print {
            body {
                background: #ffffff;
                padding: 0;
            }
            .actions {
                display: none !important;
            }
            .receipt {
                border: none;
                box-shadow: none;
                max-width: 100%;
                padding: 0;
            }
        }
    </style>
</head>
<body>
    <div class="actions">
        <a href="{{ url()->previous() !== url()->current() ? url()->previous() : '/' }}" class="btn">&larr; Kembali</a>
        <button type="button" onclick="window.print()" class="btn btn-primary">Cetak Struk</button>
    </div>

    <div class="receipt">
        <div class="header">
            <h1>{{ $setting->nama_usaha }}</h1>
            @if($setting->tagline)
                <p>{{ $setting->tagline }}</p>
            @endif
            @if($setting->alamat)
                <p>{{ $setting->alamat }}</p>
            @endif
            @if($setting->no_hp)
                <p>Telp: {{ $setting->no_hp }}</p>
            @endif
        </div>

        <div class="meta">
            <div class="meta-row">
                <span class="meta-label">Kode Pesanan</span>
                <span class="meta-value">{{ $order->kode_invoice ?? '#' . $order->id }}</span>
            </div>
            <div class="meta-row">
                <span class="meta-label">Tanggal Pesan</span>
                <span class="meta-value">{{ $order->created_at?->format('d/m/Y H:i') }} WIB</span>
            </div>
            <div class="meta-row">
                <span class="meta-label">Tanggal Kirim</span>
                <span class="meta-value">{{ $order->tanggal_kirim?->format('d/m/Y') }}</span>
            </div>
            <div class="meta-row">
                <span class="meta-label">Pelanggan</span>
                <span class="meta-value">{{ $order->user?->nama ?? '-' }}</span>
            </div>
            <div class="meta-row">
                <span class="meta-label">Alamat Kirim</span>
                <span class="meta-value">{{ $order->alamat_pengiriman }}</span>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Menu</th>
                    <th class="text-center">Qty</th>
                    <th class="text-right">Harga</th>
                    <th class="text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                    <tr>
                        <td>{{ $item->menu?->nama ?? 'Menu' }}</td>
                        <td class="text-center">{{ $item->jumlah }}</td>
                        <td class="text-right">Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}</td>
                        <td class="text-right">Rp {{ number_format($item->harga_satuan * $item->jumlah, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="summary">
            <div class="summary-row">
                <span>Metode Pembayaran</span>
                <strong>{{ $order->payment?->metode ?? 'Transfer (simulasi)' }}</strong>
            </div>
            <div class="summary-row">
                <span>Status Pembayaran</span>
                <span class="badge-lunas">LUNAS</span>
            </div>
            <div class="summary-row summary-total">
                <span>Total Bayar</span>
                <span>Rp {{ number_format($order->total, 0, ',', '.') }}</span>
            </div>
        </div>

        <div class="footer">
            <p><strong>Struk contoh untuk keperluan tugas</strong></p>
            <p>Mode simulasi, tidak ada transaksi nyata.</p>
        </div>
    </div>
</body>
</html>
