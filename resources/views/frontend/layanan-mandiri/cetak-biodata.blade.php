<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Biodata</title>
    <style>
        @page {
            size: A4;
            margin: 2cm;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 10pt;
            line-height: 1.3;
        }

        /* Menghapus margin atas dan bawah untuk h2 dan p */
        h2,
        .teks {
            margin: 0;
        }

        h2,
        h3,
        p {
            text-align: center;
            margin-bottom: 0em;
        }

        .header {
            position: absolute;
            top: 20px;
            left: 20px;
            font-size: 10pt;
            text-align: left;
        }

        .header p {
            margin: 0;
            display: flex;
            align-items: center;
            white-space: nowrap;
        }

        .header .label {
            display: inline-block;
            width: 70px;
            /* Pastikan NIK dan No. KK memiliki lebar yang sama */
            text-align: left;
        }

        .header .separator {
            display: inline-block;
            width: 10px;
            /* Jarak titik dua */
            text-align: left;
        }

        .header .value {
            text-align: left;
        }

        .logo-container {
            text-align: center;
            margin-top: 60px;
            /* Beri jarak agar tidak bertabrakan dengan NIK & No. KK */
        }

        .logo-container img {
            width: 2.65cm;
            height: 2.65cm;
            object-fit: contain;
        }



        .biodata-section {
            margin-bottom: 6px;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        .biodata-section p {
            margin: 0;
            text-align: left;
            display: flex;
        }

        .biodata-section h3 {
            text-align: left;
            margin-left: 0;
            font-size: 12pt;
            font-weight: bold;
            margin: 2px 0;
        }


        .biodata-section .label {
            width: 180px;
            font-weight: bold;
            display: inline-block;
        }

        .biodata-section .separator {
            flex-grow: 1;
            text-align: left;
        }

        .signature-table {
            width: 100%;
            margin-top: 50px;
            text-align: center;
        }

        .signature-table td {
            width: 50%;
            vertical-align: top;
        }

        .signature-space {
            display: block;
            height: 70px;
        }

        .signature-name {
            font-weight: bold;
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <div class="header">
        <p>
            <span class="label">NIK</span>
            <span class="separator">:</span>
            <span class="value">{{ $warga->nik }}</span>
        </p>
        <p>
            <span class="label">No. KK</span>
            <span class="separator">:</span>
            <span class="value">{{ $warga->nomor_kk }}</span>
        </p>
    </div>

    <!-- Logo -->
    <div class="logo-container">
        @if (isset($base64Logo))
            <img src="{{ $base64Logo }}" alt="Logo">
        @else
            <p>Logo tidak ditemukan</p>
        @endif
    </div>

    <h2>BIODATA PENDUDUK WARGA NEGARA INDONESIA</h2>
    <p class="teks">Kab. Bekasi, Kec. Cikarang Barat, Desa Cikedokan</p>


    <div class="biodata-section">
        <h3>DATA PERSONAL</h3>
        <p><span class="label">Nama</span> <span class="separator">: {{ $warga->nama }}</span></p>
        <p><span class="label">Tempat Lahir</span> <span class="separator">: {{ $warga->tempat_lahir }}</span></p>
        <p><span class="label">Tanggal Lahir</span> <span class="separator">: {{ $warga->tanggal_lahir }}</span></p>
        <p><span class="label">Jenis Kelamin</span> <span class="separator">: {{ $warga->jenis_kelamin }}</span></p>
        <p>
            <span class="label">Akta Lahir</span>
            <span class="separator">:
                @if ($warga->no_akta)
                    {{ $warga->no_akta }}
                @else
                    -
                @endif
            </span>
        </p>
        <p><span class="label">Agama</span> <span class="separator">: {{ $warga->agama }}</span></p>
        <p><span class="label">Pendidikan Terakhir</span> <span class="separator">: {{ $warga->pendidikan }}</span></p>
        <p><span class="label">Pekerjaan</span> <span class="separator">: {{ $warga->pekerjaan }}</span></p>
        <p><span class="label">Golongan Darah</span> <span class="separator">: {{ $warga->gol_darah }}</span></p>
        <p><span class="label">Riwayat Cacat</span> <span class="separator">: {{ $warga->riwayat_cacat }}</span></p>
        <p><span class="label">Status Kawin</span> <span class="separator">: {{ $warga->status }}</span></p>
        @php
            $hubunganMapping = [
                1 => 'Kepala Keluarga',
                2 => 'Suami',
                3 => 'Istri',
                4 => 'Anak',
                5 => 'Menantu',
                6 => 'Cucu',
                7 => 'Orang tua',
                8 => 'Mertua',
                9 => 'Famili',
                10 => 'Pembantu',
                11 => 'Lainnya',
            ];
        @endphp

        <p>
            <span class="label">Hubungan Dalam Keluarga</span>
            <span class="separator">:
                {{ strtoupper($hubunganMapping[$warga->hubungan_keluarga] ?? $warga->hubungan_keluarga) }}</span>
        </p>
        <p><span class="label">Warga Negara</span> <span class="separator">: {{ $warga->kewarganegaraan }}</span></p>
        <p><span class="label">NIK Ayah</span> <span class="separator">: {{ $warga->nik_ayah ?? '-' }}</span></p>
        <p><span class="label">Nama Ayah</span> <span class="separator">: {{ $warga->nama_ayah_kandung }}</span></p>
        <p><span class="label">NIK Ibu</span> <span class="separator">: {{ $warga->nik_ibu ?? '-' }}</span></p>
        <p><span class="label">Nama Ibu</span> <span class="separator">: {{ $warga->nama_ibu_kandung }}</span></p>
        <p><span class="label">Status Kependudukan</span> <span class="separator">:
                {{ $warga->kependudukan }}</span></p>
        <p>
            <span class="label">Alamat</span>
            <span class="separator">:
                {{ $warga->alamat_sekarang }}
                RT. {{ $warga->identitasRt->nomor_rt ?? '-' }}
                RW. {{ $warga->identitasRw->nomor_rw ?? '-' }}
                DUSUN {{ $warga->dusun->no_dusun ?? '-' }}
            </span>
        </p>


    </div>
    <div class="biodata-section">
        <h3>DATA KEPEMILIKAN DOKUMEN</h3>
        <p><span class="label">Nomor Kartu Keluarga</span> <span class="separator">:
                {{ $warga->nomor_kk ?? '-' }}</span></p>
        <p>
            <span class="label">Dokumen Paspor</span>
            <span class="separator">:
                @if ($warga->no_paspor)
                    {{ $warga->no_paspor }}
                @else
                    -
                @endif
            </span>
        </p>

        <p>
            <span class="label">Dokumen Kitas</span>
            <span class="separator">:
                @if ($warga->no_kitap_kitas)
                    {{ $warga->no_kitap_kitas }}
                @else
                    -
                @endif
            </span>
        </p>

        <p>
            <span class="label">Akta Perkawinan</span>
            <span class="separator">:
                @if ($warga->no_akta_perkawinan)
                    {{ $warga->no_akta_perkawinan }}
                @else
                    -
                @endif
            </span>
        </p>
        <p><span class="label">Tanggal Perkawinan</span> <span class="separator">:
                {{ $warga->tanggal_perkawinan == '0000-00-00' ? '-' : $warga->tanggal_perkawinan }}</span></p>
        <p>
            <span class="label">Akta Perceraian</span>
            <span class="separator">:
                @if ($warga->akta_perceraian)
                    {{ $warga->akta_perceraian }}
                @else
                    -
                @endif
            </span>
        </p>
        <p><span class="label">Tanggal Perceraian</span> <span class="separator">:
                {{ $warga->tanggal_perceraian == '0000-00-00' ? '-' : $warga->tanggal_perceraian }}</span></p>
    </div>

    <table class="signature-table">
        <tr>
            <td>Yang Bersangkutan</td>
            <td>Desa Cikedokan, {{ date('d F Y') }}<br>Kepala Desa Cikedokan</td>
        </tr>
        <tr>
            <td><span class="signature-space"></span></td>
            <td><span class="signature-space"></span></td>
        </tr>
        <tr>
            <td class="signature-name">{{ $warga->nama }}</td>
            <td class="signature-name">H. GORIN SANTOSO</td>
        </tr>
    </table>

</body>

</html>
