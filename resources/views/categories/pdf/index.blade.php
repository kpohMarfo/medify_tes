<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kategori - {{ $category->nama }}</title>
    <style>
        @page {
            size: A4;
            margin: 15mm 15mm 20mm 15mm;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            width: 100%;
            font-family: Arial, sans-serif;
            line-height: 1.4;
            color: #333;
            font-size: 10pt;
        }
        
        .container {
            width: 100%;
        }
        
        /* HEADER LAYOUT UTAMA */
        .header {
            width: 100%;
            border-bottom: 2px solid #007bff;
            padding-bottom: 5mm;
            margin-bottom: 8mm;
        }
        
        .header h1 {
            font-size: 18pt;
            color: #007bff;
            text-align: center;
            margin-bottom: 5mm;
            font-weight: bold;
        }
        
        /* Mengganti Flexbox dengan Table Tradisional untuk grid info */
        .info-table {
            width: 100%;
            border-collapse: collapse;
            border: none;
            margin-top: 5mm;
        }
        
        .info-table td {
            border: none;
            width: 50%;
            padding: 0 5mm;
            text-align: center;
            vertical-align: top;
        }
        
        .header-info-label {
            font-size: 9pt;
            color: #666;
            text-transform: uppercase;
            font-weight: bold;
            margin-bottom: 2mm;
            display: block;
        }
        
        .header-info-value {
            font-size: 13pt;
            font-weight: bold;
            color: #333;
            background-color: #f5f5f5;
            padding: 4mm 0;
            border: 1px solid #ddd;
            width: 100%;
            display: block;
        }
        
        /* CONTENT SECTION */
        .content {
            width: 100%;
            margin-bottom: 15mm;
        }
        
        /* Menggunakan table untuk layout title block */
        .section-header-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 4mm;
        }
        
        .section-header-table td {
            border: none;
            padding: 2mm 0;
        }
        
        .section-title {
            font-size: 12pt;
            font-weight: bold;
            color: #007bff;
            border-left: 3px solid #007bff;
            padding-left: 4mm;
        }
        
        .section-title-count {
            text-align: right;
            font-size: 10pt;
            color: #666;
        }
        
        /* DATA TABLE ITEMS */
        .data-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .data-table thead {
            background-color: #007bff;
            color: white;
        }
        
        .data-table th {
            padding: 4mm 3mm;
            text-align: left;
            font-weight: bold;
            font-size: 9pt;
            border: 1px solid #0056b3;
        }
        
        .data-table td {
            padding: 3.5mm 3mm;
            border: 1px solid #ddd;
            font-size: 9pt;
        }
        
        .data-table tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        
        .text-center {
            text-align: center;
        }
        
        .text-right {
            text-align: right;
        }
        
        .currency {
            font-weight: bold;
            color: #28a745;
        }
        
        .no-data {
            text-align: center;
            padding: 10mm;
            color: #666;
            font-style: italic;
            background-color: #f9f9f9;
            border: 1px solid #ddd;
            font-size: 10pt;
        }
        
        /* FOOTER FIXED LAYOUT */
        .footer {
            width: 100%;
            border-top: 1px solid #ddd;
            padding-top: 4mm;
            text-align: right;
            font-size: 8.5pt;
            color: #666;
            margin-top: 10mm;
        }
        
        .footer-text {
            margin-bottom: 1mm;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1> Detail Kategori</h1>
            
            <table class="info-table">
                <tr>
                    <td>
                        <span class="header-info-label">Kode Kategori</span>
                        <div class="header-info-value">{{ $category->kode }}</div>
                    </td>
                    <td>
                        <span class="header-info-label">Nama Kategori</span>
                        <div class="header-info-value">{{ $category->nama }}</div>
                    </td>
                </tr>
            </table>
        </div>

        <div class="content">
            <table class="section-header-table">
                <tr>
                    <td>
                        <div class="section-title"> Daftar Master Items</div>
                    </td>
                    <td class="section-title-count">
                        Total: {{ $category->masterItems->count() }} item(s)
                    </td>
                </tr>
            </table>

            @if($category->masterItems->count() > 0)
                <table class="data-table">
                    <thead>
                        <tr>
                            <th style="width: 5%;" class="text-center">No.</th>
                            <th style="width: 12%;">Kode</th>
                            <th style="width: 23%;">Nama</th>
                            <th style="width: 12%;">Jenis</th>
                            <th style="width: 16%;" class="text-right">Harga Beli</th>
                            <th style="width: 16%;" class="text-right">Harga Jual</th>
                            <th style="width: 16%;">Supplier</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($category->masterItems as $index => $item)
                            @php
                                $harga_jual = $item->harga_beli + ($item->harga_beli * $item->laba / 100);
                                $harga_jual = round($harga_jual);
                            @endphp
                            <tr>
                                <td class="text-center">{{ $index + 1 }}</td>
                                <td><strong>{{ $item->kode }}</strong></td>
                                <td>{{ $item->nama }}</td>
                                <td>{{ $item->jenis }}</td>
                                <td class="text-right currency">Rp {{ number_format($item->harga_beli, 0, ',', '.') }}</td>
                                <td class="text-right currency">Rp {{ number_format($harga_jual, 0, ',', '.') }}</td>
                                <td>{{ $item->supplier }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="no-data">
                     Tidak ada master item yang terhubung dengan kategori ini.
                </div>
            @endif
        </div>

        <div class="footer">
            <div class="footer-text">
                <strong>Tanggal Cetak:</strong> {{ $printed_at }}
            </div>
            <div class="footer-text">
                Dokumen ini dicetak secara otomatis oleh sistem Medify
            </div>
        </div>
    </div>
</body>
</html>