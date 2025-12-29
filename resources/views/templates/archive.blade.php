<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Arsip Kelahiran - {{ $formData['anak_nama'] }}</title>

    <style>
        @page {
            size: A4;
            margin: 0;
        }

        body {
            margin: 0;
            font-family: "Times New Roman", serif;
            font-size: 10pt;
            /* DIPERKECIL */
            line-height: 1.2;
            /* DIRAPATKAN */
            color: #000;
        }

        .container {
            width: 794px;
            /* A4 */
            height: 1123px;
            /* PAKSA 1 HALAMAN */
            padding: 28px;
            /* DIPERKECIL */
            box-sizing: border-box;
        }

        h1 {
            font-size: 12pt;
            text-align: center;
            margin: 6px 0 0;
            text-decoration: underline;
        }

        h2 {
            font-size: 10pt;
            text-align: center;
            margin: 2px 0 10px;
            font-weight: bold;
        }

        .section-title {
            font-weight: bold;
            text-decoration: underline;
            margin: 8px 0 4px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td {
            padding: 2px 4px;
            /* PALING PENTING */
            vertical-align: top;
        }

        .label {
            width: 34%;
        }

        .value {
            border-bottom: 1px solid #000;
        }

        .checkbox {
            display: inline-block;
            width: 10px;
            height: 10px;
            border: 1px solid #000;
            text-align: center;
            line-height: 9px;
            margin-right: 3px;
            font-size: 9pt;
        }

        .checked::after {
            content: "✓";
        }

        .signature-table td {
            text-align: center;
            padding-top: 40px;
        }

        .footer {
            font-size: 8pt;
            text-align: right;
            margin-top: 10px;
        }
    </style>
</head>

<body>
    <div class="container">
        <table>
            @if (!empty($formData['provinsi']))
                <tr>
                    <td class="label">Provinsi</td>
                    <td class="value">{{ $formData['provinsi'] }}</td>
                </tr>
            @endif

            @if (!empty($formData['kabupaten']))
                <tr>
                    <td class="label">Kabupaten / Kota</td>
                    <td class="value">{{ $formData['kabupaten'] }}</td>
                </tr>
            @endif

            @if (!empty($formData['kecamatan']))
                <tr>
                    <td class="label">Kecamatan</td>
                    <td class="value">{{ $formData['kecamatan'] }}</td>
                </tr>
            @endif

            @if (!empty($formData['kelurahan']))
                <tr>
                    <td class="label">Desa / Kelurahan</td>
                    <td class="value">{{ $formData['kelurahan'] }}</td>
                </tr>
            @endif

            @if (!empty($formData['kode_wilayah']))
                <tr>
                    <td class="label">Kode Wilayah</td>
                    <td class="value">{{ $formData['kode_wilayah'] }}</td>
                </tr>
            @endif
        </table>

        <h1>FORMULIR PELAPORAN PENCATATAN SIPIL DI DALAM WILAYAH NKRI</h1>
        <h2>JENIS PELAPORAN PENCATATAN SIPIL : KELAHIRAN</h2>

        <!-- DATA PELAPOR -->
        <div class="section-title">DATA PELAPOR</div>
        <table>
              @if (!empty($formData['pelapor_nik']))
                <tr>
                    <td class="label">NIK</td>
                    <td class="value">{{ $formData['pelapor_nik'] }}</td>
                </tr>
            @endif

            @if (!empty($formData['pelapor_nama']))
                <tr>
                    <td class="label">Nama</td>
                    <td class="value">{{ $formData['pelapor_nama'] }}</td>
                </tr>
            @endif

            @if (!empty($formData['pelapor_no_dok_perjalanan']))
                <tr>
                    <td class="label">Nomor Dok. Perjalanan</td>
                    <td class="value">{{ $formData['pelapor_no_dok_perjalanan'] }}</td>
                </tr>
            @endif

            @if (!empty($formData['pelapor_no_kk']))
                <tr>
                    <td class="label">Nomor Kartu Keluarga</td>
                    <td class="value">{{ $formData['pelapor_no_kk'] }}</td>
                </tr>
            @endif

            @if (!empty($formData['pelapor_kewarganegaraan']))
                <tr>
                    <td class="label">Kewarganegaraan</td>
                    <td class="value">{{ $formData['pelapor_kewarganegaraan'] }}</td>
                </tr>
            @endif

            @if (!empty($formData['pelapor_no_hp']))
                <tr>
                    <td class="label">Nomor Handphone</td>
                    <td class="value">{{ $formData['pelapor_no_hp'] }}</td>
                </tr>
            @endif

            @if (!empty($formData['pelapor_email']))
                <tr>
                    <td class="label">Alamat Email</td>
                    <td class="value">{{ $formData['pelapor_email'] }}</td>
                </tr>
            @endif
        </table>

        <!-- DATA SAKSI -->
        <div class="section-title">DATA SAKSI</div>
        <table>
            @if (!empty($formData['saksi1_nama']) || !empty($formData['saksi1_nik']))
                <tr>
                    <td colspan="2"><b>SAKSI I</b></td>
                </tr>
                @if (!empty($formData['saksi1_nik']))
                    <tr>
                        <td class="label">NIK</td>
                        <td class="value">{{ $formData['saksi1_nik'] }}</td>
                    </tr>
                @endif

                @if (!empty($formData['saksi1_nama']))
                    <tr>
                        <td class="label">Nama</td>
                        <td class="value">{{ $formData['saksi1_nama'] }}</td>
                    </tr>
                @endif

                @if (!empty($formData['saksi1_no_kk']))
                    <tr>
                        <td class="label">No. KK</td>
                        <td class="value">{{ $formData['saksi1_no_kk'] }}</td>
                    </tr>
                @endif

                @if (!empty($formData['saksi1_kewarganegaraan']))
                    <tr>
                        <td class="label">Kewarganegaraan</td>
                        <td class="value">{{ $formData['saksi1_kewarganegaraan'] }}</td>
                    </tr>
                @endif

            @endif

            @if (!empty($formData['saksi2_nama']) || !empty($formData['saksi2_nik']))
                <tr>
                    <td colspan="2" style="padding-top:10px"><b>SAKSI II</b></td>
                </tr>
                @if (!empty($formData['saksi2_nik']))
                    <tr>
                        <td class="label">NIK</td>
                        <td class="value">{{ $formData['saksi2_nik'] }}</td>
                    </tr>
                @endif

                @if (!empty($formData['saksi2_nama']))
                    <tr>
                        <td class="label">Nama</td>
                        <td class="value">{{ $formData['saksi2_nama'] }}</td>
                    </tr>
                @endif

                @if (!empty($formData['saksi2_no_kk']))
                    <tr>
                        <td class="label">No. KK</td>
                        <td class="value">{{ $formData['saksi2_no_kk'] }}</td>
                    </tr>
                @endif

                @if (!empty($formData['saksi2_kewarganegaraan']))
                    <tr>
                        <td class="label">Kewarganegaraan</td>
                        <td class="value">{{ $formData['saksi2_kewarganegaraan'] }}</td>
                    </tr>
                @endif

            @endif
        </table>

        <!-- DATA ORANG TUA -->
        <div class="section-title">DATA ORANG TUA</div>
        <table>
            @if (!empty($formData['ayah_nama']) || !empty($formData['ayah_nik']))
                <tr>
                    <td colspan="2"><b>AYAH</b></td>
                </tr>
                @if (!empty($formData['ayah_nik']))
                    <tr>
                        <td class="label">NIK</td>
                        <td class="value">{{ $formData['ayah_nik'] }}</td>
                    </tr>
                @endif

                @if (!empty($formData['ayah_nama']))
                    <tr>
                        <td class="label">Nama</td>
                        <td class="value">{{ $formData['ayah_nama'] }}</td>
                    </tr>
                @endif

                @if (!empty($formData['ayah_tempat_lahir']) || !empty($formData['ayah_tanggal_lahir']))
                    <tr>
                        <td class="label">Tempat / Tgl Lahir</td>
                        <td class="value">
                            @if (!empty($formData['ayah_tempat_lahir']) && !empty($formData['ayah_tanggal_lahir']))
                                {{ $formData['ayah_tempat_lahir'] }}, {{ $formData['ayah_tanggal_lahir'] }}
                            @elseif(!empty($formData['ayah_tempat_lahir']))
                                {{ $formData['ayah_tempat_lahir'] }}
                            @elseif(!empty($formData['ayah_tanggal_lahir']))
                                {{ $formData['ayah_tanggal_lahir'] }}
                            @endif
                        </td>
                    </tr>
                @endif

                @if (!empty($formData['ayah_kewarganegaraan']))
                    <tr>
                        <td class="label">Kewarganegaraan</td>
                        <td class="value">{{ $formData['ayah_kewarganegaraan'] }}</td>
                    </tr>
                @endif

            @endif

            @if (!empty($formData['ibu_nama']) || !empty($formData['ibu_nik']))
                <tr>
                    <td colspan="2" style="padding-top:10px"><b>IBU</b></td>
                </tr>
                @if (!empty($formData['ibu_nik']))
                    <tr>
                        <td class="label">NIK</td>
                        <td class="value">{{ $formData['ibu_nik'] }}</td>
                    </tr>
                @endif

                @if (!empty($formData['ibu_nama']))
                    <tr>
                        <td class="label">Nama</td>
                        <td class="value">{{ $formData['ibu_nama'] }}</td>
                    </tr>
                @endif

                @if (!empty($formData['ibu_tempat_lahir']) || !empty($formData['ibu_tanggal_lahir']))
                    <tr>
                        <td class="label">Tempat / Tgl Lahir</td>
                        <td class="value">
                            @if (!empty($formData['ibu_tempat_lahir']) && !empty($formData['ibu_tanggal_lahir']))
                                {{ $formData['ibu_tempat_lahir'] }}, {{ $formData['ibu_tanggal_lahir'] }}
                            @elseif(!empty($formData['ibu_tempat_lahir']))
                                {{ $formData['ibu_tempat_lahir'] }}
                            @elseif(!empty($formData['ibu_tanggal_lahir']))
                                {{ $formData['ibu_tanggal_lahir'] }}
                            @endif
                        </td>
                    </tr>
                @endif

                @if (!empty($formData['ibu_kewarganegaraan']))
                    <tr>
                        <td class="label">Kewarganegaraan</td>
                        <td class="value">{{ $formData['ibu_kewarganegaraan'] }}</td>
                    </tr>
                @endif

            @endif
        </table>

        <!-- DATA ANAK -->
        <div class="section-title">DATA ANAK</div>
        <table>
            @if (!empty($formData['anak_nama']))
                <tr>
                    <td class="label">1. Nama</td>
                    <td class="value">{{ $formData['anak_nama'] }}</td>
                </tr>
            @endif

            @if (!empty($formData['anak_jenis_kelamin']))
                <tr>
                    <td class="label">2. Jenis Kelamin</td>
                    <td class="value">
                        <span
                            class="checkbox {{ $formData['anak_jenis_kelamin'] == 'Laki-laki' ? 'checked' : '' }}"></span>
                        1. Laki-laki
                        &nbsp;&nbsp;
                        <span
                            class="checkbox {{ $formData['anak_jenis_kelamin'] == 'Perempuan' ? 'checked' : '' }}"></span>
                        2. Perempuan
                    </td>
                </tr>
            @endif

            @if (!empty($formData['anak_tempat_dilahirkan']))
                <tr>
                    <td class="label">3. Tempat Dilahirkan</td>
                    <td class="value">{{ $formData['anak_tempat_dilahirkan'] }}</td>
                </tr>
            @endif

            @if (!empty($formData['anak_tempat_kelahiran']))
                <tr>
                    <td class="label">4. Tempat Kelahiran</td>
                    <td class="value">{{ $formData['anak_tempat_kelahiran'] }}</td>
                </tr>
            @endif

            @if (!empty($formData['anak_hari_tanggal_lahir']))
                <tr>
                    <td class="label">5. Hari & Tanggal Lahir</td>
                    <td class="value">{{ $formData['anak_hari_tanggal_lahir'] }}</td>
                </tr>
            @endif

            @if (!empty($formData['anak_pukul_lahir']))
                <tr>
                    <td class="label">6. Pukul / Jam</td>
                    <td class="value">{{ $formData['anak_pukul_lahir'] }}</td>
                </tr>
            @endif

            @if (!empty($formData['anak_jenis_kelahiran']))
                <tr>
                    <td class="label">7. Jenis Kelahiran</td>
                    <td class="value">{{ $formData['anak_jenis_kelahiran'] }}</td>
                </tr>
            @endif

            @if (!empty($formData['anak_kelahiran_ke']))
                <tr>
                    <td class="label">8. Kelahiran Ke</td>
                    <td class="value">{{ $formData['anak_kelahiran_ke'] }}</td>
                </tr>
            @endif

            @if (!empty($formData['anak_penolong_kelahiran']))
                <tr>
                    <td class="label">9. Penolong Kelahiran</td>
                    <td class="value">{{ $formData['anak_penolong_kelahiran'] }}</td>
                </tr>
            @endif

            @if (!empty($formData['anak_berat_bayi']))
                <tr>
                    <td class="label">10. Berat Bayi</td>
                    <td class="value">{{ $formData['anak_berat_bayi'] }}</td>
                </tr>
            @endif

            @if (!empty($formData['anak_panjang_bayi']))
                <tr>
                    <td class="label">11. Panjang Bayi</td>
                    <td class="value">{{ $formData['anak_panjang_bayi'] }}</td>
                </tr>
            @endif
        </table>

        <!-- TTD -->
        @if (!empty($formData['pelapor_nama']))
            <table class="signature-table" style="margin-top:40px">
                <tr>
                    <td>
                        Pelapor<br><br><br><br><br><br><br>
                        ( {{ $formData['pelapor_nama'] }} )
                    </td>
                    <td>
                        Mengetahui<br>
                        Kepala Desa / Lurah<br><br><br><br><br><br>
                        ( ___________________________________ )
                    </td>
                </tr>
            </table>
        @endif

        <div style="text-align:right;font-size:10pt;margin-top:20px">
            Dicetak pada: {{ now()->translatedFormat('j F Y H:i:s') }}
        </div>

    </div>
</body>

</html>
