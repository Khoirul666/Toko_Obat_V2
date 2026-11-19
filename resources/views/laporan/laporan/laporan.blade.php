<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>LAPORAN KEUANGAN BULAN {{$data['bulan']}} {{$data['tahun']}}</title>

    <style>
        @page {
            margin: 15px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #222;
            margin: 0;
        }

        .receipt {
            width: 100%;
            padding: 5px;
        }

        .title {
            text-align: center;
            font-size: 18px;
            font-weight: bold;
            margin: 5px 0 18px;
        }

        .dashed-line {
            border-top: 1px dashed #b8c2cc;
            margin: 12px 0;
        }

        .date-right {
            text-align: right;
            white-space: nowrap;
        }

        .items {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
        }

        .items th {
            background: #eef3fa;
            color: #172554;
            padding: 9px 5px;
            text-align: left;
            font-size: 9px;
            white-space: nowrap;
        }

        .items td {
            padding: 10px 5px;
            border-bottom: 1px solid #ddd;
            vertical-align: top;
        }

        .center {
            text-align: center !important;
        }

        .right {
            text-align: right !important;
            white-space: nowrap;
        }

        .summary {
            width: 48%;
            margin-left: 52%;
            margin-top: 12px;
            border-collapse: collapse;
        }

        .summary td {
            padding: 5px 2px;
        }

        .summary .label {
            width: 55%;
        }

        .summary .separator {
            width: 10px;
            text-align: center;
        }

        .summary .value {
            text-align: right;
            white-space: nowrap;
        }

        .summary .total td {
            border-top: 1px solid #ccc;
            font-weight: bold;
            padding-top: 9px;
        }
    </style>
</head>

<body>
    <div class="receipt">

        <div class="title">LAPORAN PENJUALAN DAN PEMBELIAN</div>
        <div class="title">BULAN {{$data['bulan']}} {{$data['tahun']}}</div>

        <div class="dashed-line"></div>

        {{-- Daftar item --}}
        <table class="items">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>No. Transaksi</th>
                    <th>Nama</th>
                    <th>Penjualan</th>
                    <th>Pembelian</th>
                </tr>
            </thead>
            @php
            $total_diskon = 0;
            $total_harga = 0;
            @endphp
            <tbody>
                @foreach($data['laporan'] as $key => $item)
                <tr>
                    <td>{{\Carbon\Carbon::parse($item->tanggal)->format('d-m-Y')}}</td>
                    <td>{{$item->invoice}}</td>
                    <td>{{data_get(json_decode($item->nama,true),'name','-')}}</td>
                    <td>{{ $item->penjualan > 0 ? 'Rp. '.number_format($item->penjualan, 0, ',', '.') : '-' }}</td>
                    <td>{{ $item->pembelian > 0 ? 'Rp. '.number_format($item->pembelian, 0, ',', '.') : '-' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{-- Ringkasan pembayaran --}}
        <table class="summary">
            <tr>
                <td class="label">Total Penjualan</td>
                <td class="separator">:</td>
                <td class="value">
                    <strong>Rp. {{ number_format($data['total_penjualan'] ?? 0, 0, ',', '.') }}</strong>
                </td>
            </tr>

            <tr>
                <td class="label">Total Pembelian</td>
                <td class="separator">:</td>
                <td class="value">
                    <strong>Rp. {{ number_format($data['total_pembelian'] ?? 0, 0, ',', '.') }}</strong>
                </td>
            </tr>

            <tr class="total">
                <td class="label">Saldo</td>
                <td class="separator">:</td>
                <td class="value">
                    Rp. {{ number_format($data['saldo'] ?? 0, 0, ',', '.') }}
                </td>
            </tr>
        </table>

    </div>
</body>

</html>