<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Surat Keterangan Seleksi BTQ</title>
    <style>
        body {
            font-family: "Times New Roman", serif;
            font-size: 12pt;
            line-height: 1.6;
        }

        .center { text-align: center; }
        .bold { font-weight: bold; }

        .kop {
            text-align: center;
            line-height: 1.4;
        }

        hr {
            border: 1px solid black;
            margin-top: 5px;
            margin-bottom: 20px;
        }

        .table-data {
            width: 100%;
            margin-top: 15px;
            margin-bottom: 15px;
        }

        .table-data td {
            padding: 4px 0;
        }

        .signature {
            margin-top: 40px;
            width: 100%;
        }

        .rekap-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .rekap-table th,
        .rekap-table td {
            border: 1px solid black;
            padding: 6px;
            text-align: center;
        }

        .page-break {
            page-break-before: always;
        }
        .logo {
        width: 120px;
        }

        .kop-table {
            width: 100%;
        }

        .kop-table td {
            vertical-align: middle;
        }

        .cap-img {
            width: 120px;
            position: absolute;
            margin-top: -80px;
            margin-left: 40px;
            opacity: 0.9;
        }
        .ttd-wrapper {
            position: relative;
            height: 120px;
        }
        .ttd-img { 
            width: 100px; 
            position: absolute; 
            top: -20px; /* atur naik turun */ 
            left: 20; 
            z-index: 2; }

        .ttd-kepsek {
            width: 120px;
            position: absolute;
            top: 0px;
            left: 40px;
            z-index: 2;
        }

        .cap-img {
            width: 150px;
            position: absolute;
            top: 50px;     /* sedikit lebih bawah dari ttd */
            left: -90px;     /* geser kanan agar menyatu */
            z-index: 0;     /* di atas tanda tangan */
            opacity: 0.9;
        }

        .nama-pejabat {
            margin-top: 90px;
            font-weight: bold;
            position: relative;
            z-index: 1;
        }

    </style>
</head>

<body>

<!-- ================= HALAMAN 1 ================= -->

<table class="kop-table">
    <tr>
        <td width="15%">
            <img src="{{ public_path('images/logo-jabar.png') }}" class="logo">
        </td>
        <td class="center">
            <div class="bold">PEMERINTAH DAERAH PROVINSI JAWA BARAT</div>
            <div class="bold">DINAS PENDIDIKAN</div>
            <div class="bold">CABANG DINAS PENDIDIKAN WILAYAH VIII</div>
            <div class="bold" style="font-size:14pt;">SMK NEGERI 2 SUMEDANG</div>
            Jalan Arief Rakhman Hakim No. 59 Telp. 0261-201531, Fax. 0261-210097<br>
            http://www.smkn2sumedang.sch.id - email:smkn2sumedang@yahoo.com<br>
            KABUPATEN SUMEDANG 45323
        </td>
    </tr>
</table>

<hr>

<div class="center bold" style="margin-top:20px;">
    SURAT KETERANGAN SELEKSI BACA QUR'AN
</div>

<div class="center" style="margin-bottom:20px;">
    Nomor: 068/PK.02.01.05/SMKN 2 SMD
</div>

<p>
Yang bertanda tangan di bawah ini, Kepala SMK Negeri 2 Sumedang, menerangkan bahwa:
</p>

<table class="table-data">
    <tr>
        <td width="35%">Nama Lengkap</td>
        <td width="5%">:</td>
        <td>{{ $student->nama }}</td>
    </tr>
    <tr>
        <td>NIS/NISN</td>
        <td>:</td>
        <td>{{ $student->nis }} / {{ $student->nisn }} </td>
    </tr>
    <!-- <tr>
        <td>Kelas</td>
        <td>:</td>
        <td>{{ $student->kelas}}</td>
    </tr> -->
    <tr>
        <td>Jenis Kelamin</td>
        <td>:</td>
        <td>{{ $student->jk == 'L' ? 'Laki-Laki' : 'Perempuan' }}</td>
    </tr>
</table>

<p>
Telah mengikuti <b>Seleksi Kemampuan Baca Tulis Al-Qur'an (BTQ)</b> sebagai rangkaian dari kegiatan <b>Pesantren Ekologi SMK Negeri 2 Sumedang Tahun 2026 </b> yang akan dilaksanakan pada tanggal 23 Februari 2026 s/d 13 Maret 2026
</p>

<p>
Berdasarkan hasil penilaian dewan penguji, yang bersangkutan dinyatakan:
</p>

<p style="text-align: center;"> 
Dengan predikat: <b> {{ $student->ket_label }} </b>
</p>

<p>
Surat keterangan ini diberikan sebagai bukti kompetensi dasar keagamaan dan dapat dipergunakan sebagai syarat mengikuti tahapan kegiatan Pesantren Ekologi selanjutnya.
</p>

<p>
Demikian surat keterangan ini dibuat untuk dipergunakan sebagaimana mestinya.
</p>

<table class="signature">
    <tr>
        <td width="60%"></td>
        <td>
            Sumedang, 13 Februari 2026<br>
            Mengetahui,<br>
            Kepala Sekolah<br><br>

            <div class="ttd-wrapper">

                <img src="{{ public_path('images/ttd-kepsek.png') }}" class="ttd-kepsek">
                <img src="{{ public_path('images/cap-sekolah.png') }}" class="cap-img">
                <div class="nama-pejabat">
                    Dr. Elis Herawati, M.Pd.
                </div>

            </div>

        </td>
    </tr>
</table>

<!-- ================= HALAMAN 2 ================= -->

<div class="page-break"></div>

<table class="kop-table">
    <tr>
        <td width="15%">
            <img src="{{ public_path('images/logo-jabar.png') }}" class="logo">
        </td>
        <td class="center">
            <div class="bold">PEMERINTAH DAERAH PROVINSI JAWA BARAT</div>
            <div class="bold">DINAS PENDIDIKAN</div>
            <div class="bold">CABANG DINAS PENDIDIKAN WILAYAH VIII</div>
            <div class="bold" style="font-size:14pt;">SMK NEGERI 2 SUMEDANG</div>
            Jalan Arief Rakhman Hakim No. 59 Telp. 0261-201531, Fax. 0261-210097<br>
            http://www.smkn2sumedang.sch.id - email:smkn2sumedang@yahoo.com<br>
            KABUPATEN SUMEDANG 45323
        </td>
    </tr>
</table>

<hr>

<div class="center bold" style="margin-top:20px;">
    REKAPITULASI PENILAIAN
</div>

<div class="center">
    Kemampuan Baca Tulis Al-Qur'an (BTQ)
</div>

<div class="center bold" style="margin-bottom:20px;">
    SMK NEGERI 2 SUMEDANG
</div>

<table class="rekap-table">
    <tr>
        <th width="10%">NO</th>
        <th>URAIAN</th>
        <th width="15%">NILAI</th>
        <th width="45%">KET</th>
    </tr>
    <tr>
        <td>1</td>
        <td style="text-align:left;">Makhrojul Huruf</td>
        <td>{{ $student->ket }}</td>
        <td rowspan="3">{{ $student->ket_baca }}</td>
    </tr>
    <tr>
        <td>2</td>
        <td style="text-align:left;">Shiftul huruf</td>
        <td>{{ $student->ket }}</td>
        
    </tr>
    <tr>
        <td>3</td>
        <td style="text-align:left;">Ahkamul Waqf wal- Ibtida</td>
        <td>{{ $student->ket }}</td>
        
    </tr>
    <tr>
        <td>4</td>
        <td style="text-align:left;">Berprilaku Sopan Santun</td>
        <td>{{ $student->ket }}</td>
        <td>{{ $student->ket_sikap }}</td>
    </tr>
</table>

<br><br>

<table class="signature">
    <tr>
        <td width="50%"></td>
        <td>
            Sumedang, 13 Februari 2026<br>
            Mengetahui,<br>
            Dewan Hakim/Penguji<br><br>

            <div class="ttd-wrapper">
                <img src="{{ public_path('images/ttd-said.png') }}" class="ttd-img">
                <div class="nama-pejabat">
                    Dr. Said Harismansyah, S.Pd.I., M.Pd., M.Ag.Gr
                </div>
            </div>
        </td>
    </tr>
</table>

</body>
</html>
