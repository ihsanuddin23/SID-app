<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Data Warga</title>
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 5px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }
    </style>
</head>

<body>
    <h3>Data Warga</h3>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>NIK</th>
                <th>Nomor KK</th>
                <th>Jenis Kelamin</th>
                <th>Status</th>
                <th>Tempat Lahir</th>
                <th>Tanggal Lahir</th>
                <th>Pekerjaan</th>
                <th>Status Dalam Keluarga</th>
                <th>No Telepon</th>
                <th>Nama Ibu Kandung</th>
                <th>Nama Ayah Kandung</th>
                <th>Agama</th>
                <th>Pendidikan</th>
                <th>Golongan Darah</th>
                <th>Alamat</th>
                <th>Dusun ID</th>
                <th>RT</th>
                <th>RW</th>
                <th>Kelurahan</th>
                <th>Kecamatan</th>
                <th>Kewarganegaraan</th>
                <th>Kependudukan</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($warga as $data)
                <tr>
                    <td>{{ $data->id }}</td>
                    <td>{{ $data->nama }}</td>
                    <td>{{ $data->nik }}</td>
                    <td>{{ $data->nomor_kk }}</td>
                    <td>{{ $data->jenis_kelamin }}</td>
                    <td>{{ $data->status }}</td>
                    <td>{{ $data->tempat_lahir }}</td>
                    <td>{{ $data->tanggal_lahir }}</td>
                    <td>{{ $data->pekerjaan }}</td>
                    <td>{{ $data->status_dalam_keluarga }}</td>
                    <td>{{ $data->no_telepon }}</td>
                    <td>{{ $data->nama_ibu_kandung }}</td>
                    <td>{{ $data->nama_ayah_kandung }}</td>
                    <td>{{ $data->agama }}</td>
                    <td>{{ $data->pendidikan }}</td>
                    <td>{{ $data->gol_darah }}</td>
                    <td>{{ $data->alamat }}</td>
                    <td>{{ $data->dusun_id }}</td>
                    <td>{{ $data->identitas_rt_id }}</td>
                    <td>{{ $data->identitas_rw_id }}</td>
                    <td>{{ $data->kelurahan }}</td>
                    <td>{{ $data->kecamatan }}</td>
                    <td>{{ $data->kewarganegaraan }}</td>
                    <td>{{ $data->kependudukan }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>
