<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Dokumen SIPADU</title>

    <style>
        @page {
            size: A4 portrait;
            margin: 18mm 15mm 18mm 15mm;
        }

        body {
            font-family: DejaVu Sans, Arial, Helvetica, sans-serif;
            font-size: 9.5px;
            color: #0f172a;
            margin: 0;
            padding: 0;
        }

        /* KOP SURAT RESMI */
        .kop {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 6px;
        }

        .kop td {
            vertical-align: middle;
        }

        .kop-logo {
            width: 72px;
            text-align: center;
        }

        .kop-logo img {
            width: 64px;
            height: 64px;
        }

        .kop-text {
            text-align: center;
            padding-right: 72px;
        }

        .kop-text p {
            margin: 2px 0;
            line-height: 1.25;
        }

        .kop-text .pemerintah {
            font-size: 11px;
            font-weight: bold;
            color: #334155;
        }

        .kop-text .dinas {
            font-size: 13.5px;
            font-weight: bold;
            color: #0f2942;
        }

        .kop-text .bagian {
            font-size: 10.5px;
            font-weight: bold;
            color: #0f2942;
        }

        .garis-kop {
            border-top: 2.5px solid #0f2942;
            border-bottom: 0.8px solid #0f2942;
            height: 2px;
            margin-top: 4px;
            margin-bottom: 14px;
        }

        .judul-laporan {
            text-align: center;
            margin-bottom: 12px;
        }

        .judul-laporan h2 {
            font-size: 14px;
            color: #0f2942;
            margin: 0 0 3px;
            letter-spacing: 0.3px;
        }

        .judul-laporan p {
            margin: 0;
            font-size: 9.5px;
            color: #475569;
        }

        .filter-box {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
            background-color: #f8fafc;
            border: 1px solid #cbd5e1;
        }

        .filter-box td {
            padding: 6px 10px;
            font-size: 9px;
            color: #334155;
        }

        .summary {
            width: 100%;
            margin-bottom: 14px;
            border-collapse: collapse;
        }

        .summary td {
            width: 33.33%;
            border: 1px solid #cbd5e1;
            border-top: 2.5px solid #0f2942;
            padding: 8px 6px;
            text-align: center;
            background-color: #ffffff;
        }

        .summary strong {
            display: block;
            font-size: 15px;
            color: #0f2942;
            margin-bottom: 2px;
        }

        .summary span {
            font-size: 8.5px;
            color: #475569;
        }

        h3.section-title {
            font-size: 11px;
            color: #0f2942;
            margin: 14px 0 6px;
            padding-bottom: 3px;
            border-bottom: 1px solid #cbd5e1;
        }

        table.data {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
            table-layout: fixed;
        }

        table.data thead {
            display: table-header-group;
        }

        table.data tr {
            page-break-inside: avoid;
        }

        table.data th,
        table.data td {
            border: 1px solid #cbd5e1;
            padding: 6px 7px;
            text-align: left;
            vertical-align: top;
            word-wrap: break-word;
        }

        table.data th {
            background-color: #0f2942;
            color: #ffffff;
            font-weight: bold;
            font-size: 8.8px;
        }

        table.data tbody tr:nth-child(even) td {
            background-color: #f8fafc;
        }

        .center {
            text-align: center !important;
        }

        .footer {
            margin-top: 18px;
            padding-top: 8px;
            border-top: 1px solid #cbd5e1;
            text-align: right;
            font-size: 8.5px;
            color: #475569;
        }

        .footer p {
            margin: 2px 0;
        }
    </style>
</head>

<body>
    <!-- KOP SURAT -->
    <table class="kop">
        <tr>
            <td class="kop-logo">
                <img src="{{ public_path('images/Logo-Subang.jpeg') }}" alt="Logo Kabupaten Subang">
            </td>

            <td class="kop-text">
                <p class="pemerintah">PEMERINTAH KABUPATEN SUBANG</p>
                <p class="dinas">DINAS KEPENDUDUKAN DAN PENCATATAN SIPIL</p>
                <p class="bagian">BAGIAN PERENCANAAN</p>
            </td>
        </tr>
    </table>

    <div class="garis-kop"></div>

    <!-- JUDUL LAPORAN -->
    <div class="judul-laporan">
        <h2>LAPORAN ARSIP DOKUMEN SIPADU</h2>
        <p>SISTEM INFORMASI PENGARSIPAN DOKUMEN PERENCANAAN</p>
    </div>

    <!-- KETERANGAN FILTER -->
    <table class="filter-box">
        <tr>
            <td>
                <strong>Filter Tahun:</strong> {{ $selectedYear ?? 'Semua Tahun' }}
                &nbsp;&nbsp;|&nbsp;&nbsp;
                <strong>Filter Kategori:</strong> {{ $selectedCategory?->name ?? 'Semua Kategori' }}
            </td>
            <td style="text-align: right;">
                <strong>Jumlah Data:</strong> {{ $totalDocuments }} Dokumen
            </td>
        </tr>
    </table>

    <!-- RINGKASAN -->
    <table class="summary">
        <tr>
            <td>
                <strong>{{ $totalDocuments }}</strong>
                <span>Dokumen Sesuai Filter</span>
            </td>

            <td>
                <strong>{{ $activeCategoryCount }}</strong>
                <span>Kategori Tercakup</span>
            </td>

            <td>
                <strong>{{ $activeYearCount }}</strong>
                <span>Tahun Arsip Tercakup</span>
            </td>
        </tr>
    </table>

    <!-- DATA DOKUMEN -->
    <h3 class="section-title">A. Data Laporan Dokumen</h3>

    <table class="data">
        <thead>
            <tr>
                <th class="center" style="width: 6%;">No.</th>
                <th style="width: 20%;">Nomor Dokumen</th>
                <th style="width: 34%;">Judul Dokumen</th>
                <th style="width: 19%;">Kategori</th>
                <th class="center" style="width: 13%;">Tanggal</th>
                <th class="center" style="width: 8%;">Tahun</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($documents as $index => $document)
                <tr>
                    <td class="center">{{ $index + 1 }}</td>
                    <td>{{ $document->document_number ?? '-' }}</td>
                    <td>{{ $document->title }}</td>
                    <td>{{ $document->category->name ?? '-' }}</td>
                    <td class="center">
                        {{ $document->document_date
                            ? \Carbon\Carbon::parse($document->document_date)->locale('id')->translatedFormat('d M Y')
                            : '-' }}
                    </td>
                    <td class="center">{{ $document->year ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="center">
                        Tidak ada dokumen yang sesuai dengan filter laporan.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- REKAPITULASI KATEGORI -->
    <h3 class="section-title">B. Rekapitulasi Dokumen per Kategori</h3>

    <table class="data">
        <thead>
            <tr>
                <th class="center" style="width: 8%;">No.</th>
                <th style="width: 67%;">Nama Kategori</th>
                <th class="center" style="width: 25%;">Jumlah Dokumen</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($categoryReports as $category)
                <tr>
                    <td class="center">{{ $loop->iteration }}</td>
                    <td>{{ $category->name }}</td>
                    <td class="center">{{ $category->documents_count }} Dokumen</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="center">
                        Belum ada data rekapitulasi kategori.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- FOOTER -->
    <div class="footer">
        <p>
            Dicetak oleh:
            <strong>{{ auth()->user()->name ?? 'Pengguna' }}</strong>
        </p>

        <p>
            Tanggal cetak:
            {{ now()->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d F Y, H:i') }} WIB
        </p>
    </div>
</body>
</html>
