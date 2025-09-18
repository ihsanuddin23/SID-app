@extends('backend.master')

@section('content')
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <div class="card shadow-sm">
                <div class="card-header">
                    <h3 class="card-title">Detail Data Posyandu</h3>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover mb-0">
                            <tbody>
                                <tr>
                                    <th class="w-25">Tulip</th>
                                    <td>{{ $PosyanduHasil->nomor }}</td>
                                </tr>
                                <tr>
                                    <th>Bulan</th>
                                    <td>{{ $PosyanduHasil->bulan }}</td>
                                </tr>
                                <tr>
                                    <th>Jumlah</th>
                                    <td>{{ $PosyanduHasil->jumlah }}</td>
                                </tr>
                                <tr>
                                    <th>Periksa Diri</th>
                                    <td>{{ $PosyanduHasil->periksa_diri }}</td>
                                </tr>
                                <tr>
                                    <th>Dapat Fe</th>
                                    <td>{{ $PosyanduHasil->dapat_fe }}</td>
                                </tr>
                                <tr>
                                    <th>Ibu Menyusui</th>
                                    <td>{{ $PosyanduHasil->ibu_menyusui }}</td>
                                </tr>
                                <tr>
                                    <th>Kondom</th>
                                    <td>{{ $PosyanduHasil->kondom }}</td>
                                </tr>
                                <tr>
                                    <th>Pil</th>
                                    <td>{{ $PosyanduHasil->pil }}</td>
                                </tr>
                                <tr>
                                    <th>Suntik</th>
                                    <td>{{ $PosyanduHasil->suntik }}</td>
                                </tr>
                                <tr>
                                    <th>Semua Balita</th>
                                    <td>{{ $PosyanduHasil->semua_balita }}</td>
                                </tr>
                                <tr>
                                    <th>Punya KMS</th>
                                    <td>{{ $PosyanduHasil->punya_kms }}</td>
                                </tr>
                                <tr>
                                    <th>Yang Ditimbang</th>
                                    <td>{{ $PosyanduHasil->yang_ditimbang }}</td>
                                </tr>
                                <tr>
                                    <th>Yang Naik</th>
                                    <td>{{ $PosyanduHasil->yang_naik }}</td>
                                </tr>
                                <tr>
                                    <th>Yang BGM</th>
                                    <td>{{ $PosyanduHasil->yang_bgm }}</td>
                                </tr>
                                <tr>
                                    <th>Vit A</th>
                                    <td>{{ $PosyanduHasil->vit_a }}</td>
                                </tr>
                                <tr>
                                    <th>KMS Keluar</th>
                                    <td>{{ $PosyanduHasil->kms_keluar }}</td>
                                </tr>
                                <tr>
                                    <th>Fe 1</th>
                                    <td>{{ $PosyanduHasil->fe_1 }}</td>
                                </tr>
                                <tr>
                                    <th>Fe 2</th>
                                    <td>{{ $PosyanduHasil->fe_2 }}</td>
                                </tr>
                                <tr>
                                    <th>PMT</th>
                                    <td>{{ $PosyanduHasil->pmt }}</td>
                                </tr>
                                <tr>
                                    <th>BCG</th>
                                    <td>{{ $PosyanduHasil->bcg }}</td>
                                </tr>
                                <tr>
                                    <th>DPT I</th>
                                    <td>{{ $PosyanduHasil->dpt_i }}</td>
                                </tr>
                                <tr>
                                    <th>DPT II</th>
                                    <td>{{ $PosyanduHasil->dpt_ii }}</td>
                                </tr>
                                <tr>
                                    <th>DPT III</th>
                                    <td>{{ $PosyanduHasil->dpt_iii }}</td>
                                </tr>
                                <tr>
                                    <th>Polio I</th>
                                    <td>{{ $PosyanduHasil->polio_i }}</td>
                                </tr>
                                <tr>
                                    <th>Polio II</th>
                                    <td>{{ $PosyanduHasil->polio_ii }}</td>
                                </tr>
                                <tr>
                                    <th>Polio III</th>
                                    <td>{{ $PosyanduHasil->polio_iii }}</td>
                                </tr>
                                <tr>
                                    <th>Polio IV</th>
                                    <td>{{ $PosyanduHasil->polio_iv }}</td>
                                </tr>
                                <tr>
                                    <th>Campak</th>
                                    <td>{{ $PosyanduHasil->campak }}</td>
                                </tr>
                                <tr>
                                    <th>Hepatitis I</th>
                                    <td>{{ $PosyanduHasil->hepatitis_i }}</td>
                                </tr>
                                <tr>
                                    <th>Hepatitis II</th>
                                    <td>{{ $PosyanduHasil->hepatitis_ii }}</td>
                                </tr>
                                <tr>
                                    <th>Hepatitis III</th>
                                    <td>{{ $PosyanduHasil->hepatitis_iii }}</td>
                                </tr>
                                <tr>
                                    <th>TT I</th>
                                    <td>{{ $PosyanduHasil->tt_i }}</td>
                                </tr>
                                <tr>
                                    <th>TT II</th>
                                    <td>{{ $PosyanduHasil->tt_ii }}</td>
                                </tr>
                                <tr>
                                    <th>Jumlah Balita 1</th>
                                    <td>{{ $PosyanduHasil->jumlah_balita_1 }}</td>
                                </tr>
                                <tr>
                                    <th>Diare Dapat Oralit</th>
                                    <td>{{ $PosyanduHasil->diare_dapat_oralit }}</td>
                                </tr>
                                <tr>
                                    <th>Jumlah Balita 2</th>
                                    <td>{{ $PosyanduHasil->jumlah_balita_2 }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer text-end">
                    <a href="{{ route('backend.posyandu.index') }}" class="btn btn-secondary">Kembali</a>
                </div>
            </div>
        </div>
    </div>
@endsection
