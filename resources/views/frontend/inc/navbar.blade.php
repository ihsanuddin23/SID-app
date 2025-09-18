<nav id="navmenu" class="navmenu bold-nav">
    <ul>
        <li><a href="{{ url('/') }}" class="active">Home</a></li>
        <li class="dropdown"><a href="#"><span>Profil Desa</span> <i
                    class="bi bi-chevron-down toggle-dropdown"></i></a>
            <ul>
                <li><a href="{{ route('frontend.demografi') }}">Demografi</a></li>
                <li><a href="{{ route('frontend.visimisi') }}">Visi & Misi</a></li>
                <li><a href="{{ route('frontend.sejarah') }}">Sejarah</a></li>
            </ul>
        </li>
        <li><a href="{{ route('frontend.pemerintah') }}">Pemerintah Desa</a></li>
        <li><a href="{{ route('frontend.peta.index') }}">Peta Desa</a></li>
        <li class="dropdown"><a href="#"><span>Data Desa</span> <i
                    class="bi bi-chevron-down toggle-dropdown"></i></a>
            <ul>
                <li><a href="{{ route('frontend.wilayah') }}">Wilayah Administrasi</a></li>
                <li><a href="{{ route('frontend.identitasrt') }}">Identitas RT</a></li>
                <li><a href="{{ route('frontend.pekerjaan.index') }}">Data Pekerjaan</a></li>
                <li><a href="{{ route('frontend.perkawinan.index') }}">Data Perkawinan</a></li>
                <li><a href="{{ route('frontend.agama.index') }}">Data Agama</a></li>
                <li><a href="{{ route('frontend.jeniskelamin.index') }}">Data Jenis Kelamin</a></li>
                <li><a href="{{ route('frontend.kewarganegaraan.index') }}">Data Kewarganegaraan</a></li>
                <li><a href="{{ route('frontend.kependudukan.index') }}">Data Status Kependudukan</a></li>
                <li><a href="{{ route('frontend.goldarah.index') }}">Data Golongan Darah</a></li>
                <li><a href="{{ route('frontend.umur.index') }}">Data Statistik Umur</a></li>
                <li><a href="{{ route('frontend.pendidikan.index') }}">Data Pendidikan</a></li>
                <li><a href="{{ route('frontend.riwayatcacat.index') }}">Data Riwayat Cacat</a></li>
                <li><a href="{{ route('frontend.riwayatpenyakit.index') }}">Data Riwayat Penyakit</a></li>
                <li><a href="{{ route('frontend.akseptorkb.index') }}">Data Pengguna KB</a></li>
            </ul>
        </li>
        <li><a href="{{ route('frontend.posyandu.index') }}">Posyandu</a></li>

    </ul>
    <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
</nav>
