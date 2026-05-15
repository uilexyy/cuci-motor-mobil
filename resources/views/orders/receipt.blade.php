<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Antrian #{{ $order->queue_number }}</title>
    <style>
        :root {
            --bg: #fff;
            --text: #000;
            --muted: #555;
            --separator: #000;
            --btn-bg: #000;
            --btn-text: #fff;
            --btn-hover: #333;
            --link: #888;
            --link-hover: #555;
        }
        body.dark {
            --bg: #1a1a2e;
            --text: #e0e0e0;
            --muted: #999;
            --separator: #555;
            --btn-bg: #333;
            --btn-text: #e0e0e0;
            --btn-hover: #555;
            --link: #888;
            --link-hover: #aaa;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Courier New', 'Consolas', monospace;
            font-size: 12px;
            color: var(--text);
            background: var(--bg);
            width: 80mm;
            margin: 0 auto;
            padding: 8px 10px;
            line-height: 1.4;
            transition: background .2s, color .2s;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .fw-bold { font-weight: bold; }
        .mt-1 { margin-top: 4px; }
        .mt-2 { margin-top: 8px; }
        .mb-1 { margin-bottom: 4px; }
        .mb-2 { margin-bottom: 8px; }

        .header {
            text-align: center;
            margin-bottom: 8px;
        }
        .header .brand {
            font-size: 19px;
            font-weight: bold;
            letter-spacing: 2px;
        }
        .header .brand-dash {
            font-size: 14px;
            letter-spacing: 4px;
            color: var(--muted);
        }
        .header .sub {
            font-size: 10px;
            margin-top: 2px;
        }

        .separator-line {
            border: none;
            border-top: 2px dashed var(--separator);
            margin: 8px 0;
        }
        .separator-thin {
            border: none;
            border-top: 1px dashed var(--separator);
            margin: 6px 0;
        }

        .queue-box {
            text-align: center;
            padding: 10px 0 8px;
        }
        .queue-box .number {
            font-size: 52px;
            font-weight: bold;
            letter-spacing: 5px;
            line-height: 1;
        }
        .queue-box .label {
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 3px;
            margin-top: 2px;
            color: var(--muted);
        }

        .info-table {
            width: 100%;
            border-collapse: collapse;
        }
        .info-table tr { vertical-align: top; }
        .info-table td {
            padding: 3px 0;
        }
        .info-table td.lbl {
            width: 32%;
            font-weight: bold;
        }
        .info-table td.colon {
            width: 4%;
            text-align: center;
        }
        .info-table td.val {
            width: 64%;
        }

        .total-box {
            text-align: center;
            padding: 10px 0;
            border-top: 2px dashed var(--separator);
            border-bottom: 2px dashed var(--separator);
            margin: 8px 0;
        }
        .total-box .lbl {
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: var(--muted);
        }
        .total-box .price {
            font-size: 22px;
            font-weight: bold;
            letter-spacing: 1px;
            margin-top: 2px;
        }

        .footer {
            text-align: center;
            font-size: 10px;
            margin-top: 8px;
        }
        .footer .thanks {
            font-size: 12px;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .toggle-row {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-bottom: 10px;
        }
        .toggle-row span {
            font-size: 10px;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .toggle-btn {
            position: relative;
            width: 40px;
            height: 20px;
            background: #ccc;
            border-radius: 10px;
            border: none;
            cursor: pointer;
            transition: background .2s;
            flex-shrink: 0;
        }
        .toggle-btn::after {
            content: '';
            position: absolute;
            top: 2px;
            left: 2px;
            width: 16px;
            height: 16px;
            background: #fff;
            border-radius: 50%;
            transition: transform .2s;
        }
        body.dark .toggle-btn { background: #555; }
        body.dark .toggle-btn::after { transform: translateX(20px); }

        .no-print {
            text-align: center;
            margin-top: 12px;
        }
        .no-print .print-btn {
            padding: 10px 36px;
            font-size: 13px;
            background: var(--btn-bg);
            color: var(--btn-text);
            border: none;
            cursor: pointer;
            font-family: 'Courier New', monospace;
            text-transform: uppercase;
            letter-spacing: 2px;
            transition: background .2s;
        }
        .no-print .print-btn:hover { background: var(--btn-hover); }
        .no-print a {
            display: inline-block;
            margin-top: 6px;
            font-size: 11px;
            color: var(--link);
            transition: color .2s;
        }
        .no-print a:hover { color: var(--link-hover); }

        @media print {
            body { width: 100%; padding: 0; background: #fff; color: #000; }
            body.dark { background: #fff; color: #000; }
            .no-print, .toggle-row { display: none; }
        }
    </style>
</head>
<body>

    <div class="header">
        <div class="brand">CUCI MOBIL & MOTOR</div>
        <div class="brand-dash">= = = = = = = = = = = = =</div>
        <div class="sub">Jl. Contoh No. 123, Kota</div>
        <div class="sub">Telp: 0812-3456-7890</div>
    </div>

    <hr class="separator-line">

    <div class="queue-box">
        <div class="number">{{ $order->queue_number }}</div>
        <div class="label">— Nomor Antrian —</div>
    </div>

    <hr class="separator-line">

    <table class="info-table">
        <tr>
            <td class="lbl">Tanggal</td>
            <td class="colon">:</td>
            <td class="val">{{ $order->created_at->format('d/m/Y') }}</td>
        </tr>
        <tr>
            <td class="lbl">Jam</td>
            <td class="colon">:</td>
            <td class="val">{{ $order->created_at->format('H:i') }}</td>
        </tr>
        <tr>
            <td class="lbl">Pelanggan</td>
            <td class="colon">:</td>
            <td class="val">{{ $order->customer->name }}</td>
        </tr>
        <tr>
            <td class="lbl">No. Kendaraan</td>
            <td class="colon">:</td>
            <td class="val">{{ $order->customer->vehicle_number }}</td>
        </tr>
        <tr>
            <td class="lbl">Tipe</td>
            <td class="colon">:</td>
            <td class="val">{{ ucfirst($order->customer->vehicle_type) }}</td>
        </tr>
        <tr>
            <td class="lbl">Layanan</td>
            <td class="colon">:</td>
            <td class="val">{{ $order->service->name }}</td>
        </tr>
    </table>

    <hr class="separator-thin">

    <table class="info-table">
        <tr>
            <td class="lbl">Status</td>
            <td class="colon">:</td>
            <td class="val">
                <span class="fw-bold">
                    {{ strtoupper($order->status) }}
                </span>
            </td>
        </tr>
    </table>

    <hr class="separator-line">

    <div class="total-box">
        <div class="lbl">Total Pembayaran</div>
        <div class="price">Rp {{ number_format($order->total_price, 0, ',', '.') }}</div>
    </div>

    <hr class="separator-thin">

    <div class="footer">
        <div class="thanks">Terima Kasih</div>
        <div>Layanan Cepat &amp; Berkualitas</div>
        <div class="mt-1">~ Semoga Hari Anda Menyenangkan ~</div>
    </div>

    <div class="toggle-row">
        <span>Terang</span>
        <button class="toggle-btn" onclick="toggleDark()" aria-label="Toggle dark mode"></button>
        <span>Gelap</span>
    </div>

    <div class="no-print">
        <button class="print-btn" onclick="window.print()">Cetak Struk</button>
        <br>
        <a href="{{ route('orders.show', $order) }}">Kembali</a>
    </div>

    <script>
        function toggleDark() {
            document.body.classList.toggle('dark');
            localStorage.setItem('receiptDark', document.body.classList.contains('dark') ? '1' : '0');
        }
        if (localStorage.getItem('receiptDark') === '1') {
            document.body.classList.add('dark');
        }
        window.print();
    </script>
</body>
</html>
