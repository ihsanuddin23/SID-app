<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    <div class="app-brand demo py-3">
        <a href="{{ route('backend.home') }}" class="app-brand-link d-flex align-items-center gap-2">
            <span class="app-brand-logo demo">
                <img src="{{ asset('frontend/assets/logo/logo.png') }}" alt="Logo Desa Cikedokan"
                    style="height: 45px; width: auto; object-fit: contain;">
            </span>
            <span class="app-brand-text demo menu-text fw-bold text-truncate" style="font-size: 14px;">
                Desa Cikedokan
            </span>
        </a>

    </div>

    <ul class="menu-inner py-1">
        <!-- Dashboards -->
        <li class="menu-item {{ request()->routeIs('backend.home') ? 'active open' : '' }}">
            <a href="{{ route('backend.home') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-home-smile"></i>
                <div class="text-truncate" data-i18n="Dashboards">Dashboards</div>
            </a>
        </li>

        <!-- Post -->
        <li class="menu-item {{ request()->routeIs('backend.posting.*') ? 'active open' : '' }}">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-pencil"></i>
                <div class="text-truncate" data-i18n="Layouts">Postingan</div>
            </a>

            <ul class="menu-sub">
                <li class="menu-item {{ request()->routeIs('backend.posting.index') ? 'active' : '' }}">
                    <a href="{{ route('backend.posting.index') }}" class="menu-link">
                        <div class="text-truncate" data-i18n="Without menu">Daftar Postingan</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('backend.posting.create') ? 'active' : '' }}">
                    <a href="{{ route('backend.posting.create') }}" class="menu-link">
                        <div class="text-truncate" data-i18n="Without navbar">Buat Postingan</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('backend.posting.trash') ? 'active' : '' }}">
                    <a href="{{ route('backend.posting.trash') }}" class="menu-link">
                        <div class="text-truncate" data-i18n="Without navbar">Postingan Terhapus</div>
                    </a>
                </li>
            </ul>
        </li>
        <!-- Sarana Prasarana -->
        <li class="menu-item {{ request()->routeIs('backend.saranaprasarana.*') ? 'active open' : '' }}">
            <a href="javascript:void(0);"
                class="menu-link menu-toggle {{ request()->routeIs('backend.saranaprasarana.*') ? 'active' : '' }}">
                <i class="menu-icon tf-icons fas fa-building"></i>
                <div class="text-truncate" data-i18n="Without menu">Sarana Prasarana</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item {{ request()->routeIs('backend.saranaprasarana.index') ? 'active' : '' }}">
                    <a href="{{ route('backend.saranaprasarana.index') }}" class="menu-link">
                        <div class="text-truncate" data-i18n="Without menu">Daftar</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('backend.saranaprasarana.create') ? 'active' : '' }}">
                    <a href="{{ route('backend.saranaprasarana.create') }}" class="menu-link">
                        <div class="text-truncate" data-i18n="Without menu">Tambah</div>
                    </a>
                </li>
            </ul>
        </li>
        <!-- Sarana Tempat Tinggal -->
        <li class="menu-item {{ request()->routeIs('backend.saranatempattinggal.*') ? 'active open' : '' }}">
            <a href="javascript:void(0);"
                class="menu-link menu-toggle {{ request()->routeIs('backend.saranatempattinggal.*') ? 'active' : '' }}">
                <i class="menu-icon tf-icons fas fa-house-user"></i>
                <div class="text-wrap" data-i18n="Without menu">Sarana Tempat Tinggal</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item {{ request()->routeIs('backend.saranatempattinggal.index') ? 'active' : '' }}">
                    <a href="{{ route('backend.saranatempattinggal.index') }}" class="menu-link">
                        <div class="text-truncate" data-i18n="Without menu">Daftar</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('backend.saranatempattinggal.create') ? 'active' : '' }}">
                    <a href="{{ route('backend.saranatempattinggal.create') }}" class="menu-link">
                        <div class="text-truncate" data-i18n="Without menu">Tambah</div>
                    </a>
                </li>
            </ul>
        </li>
        <!-- Fasilitas Umum -->
        <li class="menu-item {{ request()->routeIs('backend.fasilitasumum.*') ? 'active open' : '' }}">
            <a href="javascript:void(0);"
                class="menu-link menu-toggle {{ request()->routeIs('backend.fasilitasumum.*') ? 'active' : '' }}">
                <i class="menu-icon tf-icons fas fa-warehouse"></i>
                <div class="text-truncate" data-i18n="Without menu">Fasilitas Umum</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item {{ request()->routeIs('backend.fasilitasumum.index') ? 'active' : '' }}">
                    <a href="{{ route('backend.fasilitasumum.index') }}" class="menu-link">
                        <div class="text-truncate" data-i18n="Without menu">Daftar</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('backend.fasilitasumum.create') ? 'active' : '' }}">
                    <a href="{{ route('backend.fasilitasumum.create') }}" class="menu-link">
                        <div class="text-truncate" data-i18n="Without menu">Tambah</div>
                    </a>
                </li>
            </ul>
        </li>
        <!-- Kemasyarakatan -->
        <li class="menu-item {{ request()->routeIs('backend.kemasyarakatan.*') ? 'active open' : '' }}">
            <a href="javascript:void(0);"
                class="menu-link menu-toggle {{ request()->routeIs('backend.kemasyarakatan.*') ? 'active' : '' }}">
                <i class="menu-icon tf-icons fas fa-users"></i>
                <div class="text-truncate" data-i18n="Without menu">Kemasyarakatan</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item {{ request()->routeIs('backend.kemasyarakatan.index') ? 'active' : '' }}">
                    <a href="{{ route('backend.kemasyarakatan.index') }}" class="menu-link">
                        <div class="text-truncate" data-i18n="Without menu">Daftar</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('backend.kemasyarakatan.create') ? 'active' : '' }}">
                    <a href="{{ route('backend.kemasyarakatan.create') }}" class="menu-link">
                        <div class="text-truncate" data-i18n="Without menu">Tambah</div>
                    </a>
                </li>
            </ul>
        </li>
        <!-- Usaha -->
        <li class="menu-item {{ request()->routeIs('backend.usaha.*') ? 'active open' : '' }}">
            <a href="javascript:void(0);"
                class="menu-link menu-toggle {{ request()->routeIs('backend.usaha.*') ? 'active' : '' }}">
                <i class="menu-icon tf-icons fas fa-briefcase"></i>
                <div class="text-truncate" data-i18n="Without menu">Usaha</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item {{ request()->routeIs('backend.usaha.index') ? 'active' : '' }}">
                    <a href="{{ route('backend.usaha.index') }}" class="menu-link">
                        <div class="text-truncate" data-i18n="Without menu">Daftar</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('backend.usaha.create') ? 'active' : '' }}">
                    <a href="{{ route('backend.usaha.create') }}" class="menu-link">
                        <div class="text-truncate" data-i18n="Without menu">Tambah</div>
                    </a>
                </li>
            </ul>
        </li>
        <!-- Sarana Pendidikan -->
        <li class="menu-item {{ request()->routeIs('backend.saranapendidikan.*') ? 'active open' : '' }}">
            <a href="javascript:void(0);"
                class="menu-link menu-toggle {{ request()->routeIs('backend.saranapendidikan.*') ? 'active' : '' }}">
                <i class="menu-icon tf-icons fas fa-school"></i>
                <div class="text-truncate" data-i18n="Without menu">Sarana Pendidikan</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item {{ request()->routeIs('backend.saranapendidikan.index') ? 'active' : '' }}">
                    <a href="{{ route('backend.saranapendidikan.index') }}" class="menu-link">
                        <div class="text-truncate" data-i18n="Without menu">Daftar</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('backend.saranapendidikan.create') ? 'active' : '' }}">
                    <a href="{{ route('backend.saranapendidikan.create') }}" class="menu-link">
                        <div class="text-truncate" data-i18n="Without menu">Tambah</div>
                    </a>
                </li>
            </ul>
        </li>
        <!-- Sarana Usaha -->
        <li class="menu-item {{ request()->routeIs('backend.saranausaha.*') ? 'active open' : '' }}">
            <a href="javascript:void(0);"
                class="menu-link menu-toggle {{ request()->routeIs('backend.saranausaha.*') ? 'active' : '' }}">
                <i class="menu-icon tf-icons fas fa-tools"></i>
                <div class="text-truncate" data-i18n="Without menu">Sarana Usaha</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item {{ request()->routeIs('backend.saranausaha.index') ? 'active' : '' }}">
                    <a href="{{ route('backend.saranausaha.index') }}" class="menu-link">
                        <div class="text-truncate" data-i18n="Without menu">Daftar</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('backend.saranausaha.create') ? 'active' : '' }}">
                    <a href="{{ route('backend.saranausaha.create') }}" class="menu-link">
                        <div class="text-truncate" data-i18n="Without menu">Tambah</div>
                    </a>
                </li>
            </ul>
        </li>
        <!-- Pemerintah -->
        <li class="menu-item {{ request()->routeIs('backend.pemerintah.*') ? 'active open' : '' }}">
            <a href="javascript:void(0);"
                class="menu-link menu-toggle {{ request()->routeIs('backend.pemerintah.*') ? 'active' : '' }}">
                <i class="menu-icon tf-icons bx bx-building"></i>
                <div class="text-truncate" data-i18n="Without menu">Pemerintah</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item {{ request()->routeIs('backend.pemerintah.index') ? 'active' : '' }}">
                    <a href="{{ route('backend.pemerintah.index') }}" class="menu-link">
                        <div class="text-truncate" data-i18n="Without menu">Daftar</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('backend.pemerintah.create') ? 'active' : '' }}">
                    <a href="{{ route('backend.pemerintah.create') }}" class="menu-link">
                        <div class="text-truncate" data-i18n="Without menu">Tambah</div>
                    </a>
                </li>
            </ul>
        </li>
        <!-- APBD -->
        <li class="menu-item {{ request()->routeIs('backend.apbd.*') ? 'active open' : '' }}">
            <a href="javascript:void(0);"
                class="menu-link menu-toggle {{ request()->routeIs('backend.apbd.*') ? 'active' : '' }}">
                <i class="menu-icon tf-icons bx bx-file"></i>
                <div class="text-truncate" data-i18n="Without menu">APBD</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item {{ request()->routeIs('backend.apbd.index') ? 'active' : '' }}">
                    <a href="{{ route('backend.apbd.index') }}" class="menu-link">
                        <div class="text-truncate" data-i18n="Without menu">Daftar</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('backend.apbd.create') ? 'active' : '' }}">
                    <a href="{{ route('backend.apbd.create') }}" class="menu-link">
                        <div class="text-truncate" data-i18n="Without menu">Tambah</div>
                    </a>
                </li>
            </ul>
        </li>
        <!-- Identitas Dusun -->
        <li class="menu-item {{ request()->routeIs('backend.dusun.*') ? 'active open' : '' }}">
            <a href="javascript:void(0);"
                class="menu-link menu-toggle {{ request()->routeIs('backend.dusun.*') ? 'active' : '' }}">
                <i class="menu-icon tf-icons bx bx-home"></i>
                <div class="text-truncate" data-i18n="Without menu">Dusun</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item {{ request()->routeIs('backend.dusun.index') ? 'active' : '' }}">
                    <a href="{{ route('backend.dusun.index') }}" class="menu-link">
                        <div class="text-truncate" data-i18n="Without menu">Daftar</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('backend.dusun.create') ? 'active' : '' }}">
                    <a href="{{ route('backend.dusun.create') }}" class="menu-link">
                        <div class="text-truncate" data-i18n="Without menu">Tambah</div>
                    </a>
                </li>
            </ul>
        </li>
        <!-- Identitas RW -->
        <li class="menu-item {{ request()->routeIs('backend.identitasrw.*') ? 'active open' : '' }}">
            <a href="javascript:void(0);"
                class="menu-link menu-toggle {{ request()->routeIs('backend.identitasrw.*') ? 'active' : '' }}">
                <i class="menu-icon tf-icons bx bx-home"></i>
                <div class="text-truncate" data-i18n="Without menu">Identitas RW</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item {{ request()->routeIs('backend.identitasrw.index') ? 'active' : '' }}">
                    <a href="{{ route('backend.identitasrw.index') }}" class="menu-link">
                        <div class="text-truncate" data-i18n="Without menu">Daftar</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('backend.identitasrw.create') ? 'active' : '' }}">
                    <a href="{{ route('backend.identitasrw.create') }}" class="menu-link">
                        <div class="text-truncate" data-i18n="Without menu">Tambah</div>
                    </a>
                </li>
            </ul>
        </li>
        <!-- Identitas RT -->
        <li class="menu-item {{ request()->routeIs('backend.identitasrt.*') ? 'active open' : '' }}">
            <a href="javascript:void(0);"
                class="menu-link menu-toggle {{ request()->routeIs('backend.identitasrt.*') ? 'active' : '' }}">
                <i class="menu-icon tf-icons bx bx-home"></i>
                <div class="text-truncate" data-i18n="Without menu">Identitas RT</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item {{ request()->routeIs('backend.identitasrt.index') ? 'active' : '' }}">
                    <a href="{{ route('backend.identitasrt.index') }}" class="menu-link">
                        <div class="text-truncate" data-i18n="Without menu">Daftar</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('backend.identitasrt.create') ? 'active' : '' }}">
                    <a href="{{ route('backend.identitasrt.create') }}" class="menu-link">
                        <div class="text-truncate" data-i18n="Without menu">Tambah</div>
                    </a>
                </li>
            </ul>
        </li>
        <!-- Identitas Warga -->
        <li class="menu-item {{ request()->routeIs('backend.warga.*') ? 'active open' : '' }}">
            <a href="javascript:void(0);"
                class="menu-link menu-toggle {{ request()->routeIs('backend.warga.*') ? 'active' : '' }}">
                <i class="menu-icon tf-icons bx bx-user"></i>
                <div class="text-truncate" data-i18n="Without menu">Identitas Warga</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item {{ request()->routeIs('backend.warga.index') ? 'active' : '' }}">
                    <a href="{{ route('backend.warga.index') }}" class="menu-link">
                        <div class="text-truncate" data-i18n="Without menu">Daftar</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('backend.warga.create') ? 'active' : '' }}">
                    <a href="{{ route('backend.warga.create') }}" class="menu-link">
                        <div class="text-truncate" data-i18n="Without menu">Tambah</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('backend.warga.inactive') ? 'active' : '' }}">
                    <a href="{{ route('backend.warga.inactive') }}" class="menu-link">
                        <div class="text-truncate" data-i18n="Without menu">Warga Tidak Aktif</div>
                    </a>
                </li>

            </ul>
        </li>
        <!-- Kartu Keluarga -->
        <li class="menu-item {{ request()->routeIs('backend.kartukeluarga.*') ? 'active open' : '' }}">
            <a href="javascript:void(0);"
                class="menu-link menu-toggle {{ request()->routeIs('backend.kartukeluarga.*') ? 'active' : '' }}">
                <i class="menu-icon tf-icons bx bx-home"></i>
                <div class="text-truncate" data-i18n="Without menu">Kartu Keluarga</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item {{ request()->routeIs('backend.kartukeluarga.index') ? 'active' : '' }}">
                    <a href="{{ route('backend.kartukeluarga.index') }}" class="menu-link">
                        <div class="text-truncate" data-i18n="Without menu">Daftar</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('backend.kartukeluarga.tidak_aktif') ? 'active' : '' }}">
                    <a href="{{ route('backend.kartukeluarga.tidak_aktif') }}" class="menu-link">
                        <div class="text-truncate" data-i18n="Without menu">Keluarga Tidak Aktif</div>
                    </a>
                </li>
            </ul>
        </li>

        <!-- Statistik Kependudukan -->
        <li
            class="menu-item {{ request()->routeIs('backend.agama.index') || request()->routeIs('backend.akseptorkb.index') || request()->routeIs('backend.goldarah.index') || request()->routeIs('backend.kewarganegaraan.index') || request()->routeIs('backend.jeniskelamin.index') || request()->routeIs('backend.pekerjaan.index') || request()->routeIs('backend.pendidikan.index') || request()->routeIs('backend.perkawinan.index') || request()->routeIs('backend.kependudukan.index') || request()->routeIs('backend.riwayatcacat.index') || request()->routeIs('backend.riwayatpenyakit.index') ? 'active open' : '' }} ">
            <a href="javascript:void(0);" class="menu-link menu-toggle active">
                <i class="menu-icon tf-icons fas fa-chart-bar"></i> <!-- Ganti ikon sesuai kebutuhan -->
                <div class="text-wrap" data-i18n="Without menu">Statistik Kependudukan</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item {{ request()->routeIs('backend.agama.index') ? 'active' : '' }}">
                    <a href="{{ route('backend.agama.index') }}" class="menu-link">
                        <div class="text-truncate" data-i18n="Without menu">Agama</div>
                    </a>
                </li>
            </ul>
            <ul class="menu-sub">
                <li class="menu-item {{ request()->routeIs('backend.akseptorkb.index') ? 'active' : '' }}">
                    <a href="{{ route('backend.akseptorkb.index') }}" class="menu-link">
                        <div class="text-truncate" data-i18n="Without menu">Akseptor KB</div>
                    </a>
                </li>
            </ul>
            <ul class="menu-sub">
                <li class="menu-item {{ request()->routeIs('backend.goldarah.index') ? 'active' : '' }}">
                    <a href="{{ route('backend.goldarah.index') }}" class="menu-link">
                        <div class="text-truncate" data-i18n="Without menu">Golongan Darah</div>
                    </a>
                </li>
            </ul>
            <ul class="menu-sub">
                <li class="menu-item {{ request()->routeIs('backend.jeniskelamin.index') ? 'active' : '' }}">
                    <a href="{{ route('backend.jeniskelamin.index') }}" class="menu-link">
                        <div class="text-truncate" data-i18n="Without menu">Jenis Kelamin</div>
                    </a>
                </li>
            </ul>
            <ul class="menu-sub">
                <li class="menu-item {{ request()->routeIs('backend.kependudukan.index') ? 'active' : '' }}">
                    <a href="{{ route('backend.kependudukan.index') }}" class="menu-link">
                        <div class="text-truncate" data-i18n="Without menu">Kependudukan</div>
                    </a>
                </li>
            </ul>
            <ul class="menu-sub">
                <li class="menu-item {{ request()->routeIs('backend.kewarganegaraan.index') ? 'active' : '' }}">
                    <a href="{{ route('backend.kewarganegaraan.index') }}" class="menu-link">
                        <div class="text-truncate" data-i18n="Without menu">Kewarganegaraan</div>
                    </a>
                </li>
            </ul>
            <ul class="menu-sub">
                <li class="menu-item {{ request()->routeIs('backend.pekerjaan.index') ? 'active' : '' }}">
                    <a href="{{ route('backend.pekerjaan.index') }}" class="menu-link">
                        <div class="text-truncate" data-i18n="Without menu">Pekerjaan</div>
                    </a>
                </li>
            </ul>
            <ul class="menu-sub">
                <li class="menu-item {{ request()->routeIs('backend.pendidikan.index') ? 'active' : '' }}">
                    <a href="{{ route('backend.pendidikan.index') }}" class="menu-link">
                        <div class="text-truncate" data-i18n="Without menu">Pendidikan</div>
                    </a>
                </li>
            </ul>
            <ul class="menu-sub">
                <li class="menu-item {{ request()->routeIs('backend.perkawinan.index') ? 'active' : '' }}">
                    <a href="{{ route('backend.perkawinan.index') }}" class="menu-link">
                        <div class="text-truncate" data-i18n="Without menu">Perkawinan</div>
                    </a>
                </li>
            </ul>
            <ul class="menu-sub">
                <li class="menu-item {{ request()->routeIs('backend.riwayatcacat.index') ? 'active' : '' }}">
                    <a href="{{ route('backend.riwayatcacat.index') }}" class="menu-link">
                        <div class="text-truncate" data-i18n="Without menu">Riwayat Cacat</div>
                    </a>
                </li>
            </ul>
            <ul class="menu-sub">
                <li class="menu-item {{ request()->routeIs('backend.riwayatpenyakit.index') ? 'active' : '' }}">
                    <a href="{{ route('backend.riwayatpenyakit.index') }}" class="menu-link">
                        <div class="text-truncate" data-i18n="Without menu">Riwayat Penyakit</div>
                    </a>
                </li>
            </ul>
        </li>

        <!-- Posyandu -->
        <li
            class="menu-item {{ request()->routeIs('backend.posyandu.*') || request()->routeIs('backend.posyanduhasil.*') ? 'active open' : '' }}">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-clinic"></i> <!-- Anda dapat mengganti ikon ini jika diperlukan -->
                <div class="text-truncate" data-i18n="Posyandu">Posyandu</div>
            </a>

            <ul class="menu-sub">
                <li class="menu-item {{ request()->routeIs('backend.posyandu.index') ? 'active' : '' }}">
                    <a href="{{ route('backend.posyandu.index') }}" class="menu-link">
                        <div class="text-truncate" data-i18n="Daftar Posyandu">Daftar Pengunjung</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('backend.posyandu.create') ? 'active' : '' }}">
                    <a href="{{ route('backend.posyandu.create') }}" class="menu-link">
                        <div class="text-truncate" data-i18n="Tambah Posyandu">Tambah Pengunjung</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('backend.posyanduhasil.index') ? 'active' : '' }}">
                    <a href="{{ route('backend.posyanduhasil.index') }}" class="menu-link">
                        <div class="text-truncate" data-i18n="Daftar Posyandu">Daftar Hasil</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('backend.posyanduhasil.create') ? 'active' : '' }}">
                    <a href="{{ route('backend.posyanduhasil.create') }}" class="menu-link">
                        <div class="text-truncate" data-i18n="Daftar Posyandu">Tambah Hasil</div>
                    </a>
                </li>
            </ul>
        </li>


        <!-- Peta -->
        <li class="menu-item {{ request()->routeIs('backend.peta.*') ? 'active open' : '' }}">
            <a href="javascript:void(0);"
                class="menu-link menu-toggle {{ request()->routeIs('backend.peta.*') ? 'active' : '' }}">
                <i class="menu-icon tf-icons fas fa-map"></i> <!-- Ganti ikon di sini -->
                <div class="text-truncate" data-i18n="Without menu">Peta</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item {{ request()->routeIs('backend.peta.index') ? 'active' : '' }}">
                    <a href="{{ route('backend.peta.index') }}" class="menu-link">
                        <div class="text-truncate" data-i18n="Without menu">Daftar</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('backend.peta.create') ? 'active' : '' }}">
                    <a href="{{ route('backend.peta.create') }}" class="menu-link">
                        <div class="text-truncate" data-i18n="Without menu">Tambah</div>
                    </a>
                </li>
            </ul>
        </li>
        <!-- Laporan -->
        <li class="menu-item {{ request()->routeIs('backend.laporan.index') ? 'active' : '' }}">
            <a href="{{ route('backend.laporan.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-file"></i>
                <div class="text-truncate" data-i18n="Laporan">Laporan</div>
            </a>
        </li>

        <!-- Surat -->
        <li
            class="menu-item
    {{ request()->routeIs('backend.surat.index') || request()->routeIs('backend.surat.cetak') || request()->routeIs('backend.surat.suratpengantar') ? 'active open' : '' }}">
            <a href="javascript:void(0);"
                class="menu-link menu-toggle
        {{ request()->routeIs('backend.surat.index') || request()->routeIs('backend.surat.cetak') || request()->routeIs('backend.surat.suratpengantar') ? 'active' : '' }}">
                <i class="menu-icon tf-icons bx bx-envelope"></i>
                <div class="text-truncate" data-i18n="Surat">Surat</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item {{ request()->routeIs('backend.surat.index') ? 'active' : '' }}">
                    <a href="{{ route('backend.surat.index') }}" class="menu-link">
                        <div class="text-truncate" data-i18n="Without menu">Arsip Layanan</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('backend.surat.cetak') ? 'active' : '' }}">
                    <a href="{{ route('backend.surat.cetak') }}" class="menu-link">
                        <div class="text-truncate" data-i18n="Without menu">Cetak Surat</div>
                    </a>
                </li>
            </ul>
        </li>

        <!-- Chatbot Letters -->
        <li class="menu-item {{ request()->routeIs('backend.chatbot-letters.index') ? 'active open' : '' }}">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-message"></i> <!-- You can change this icon if needed -->
                <div class="text-truncate" data-i18n="Chatbot Letters">Chatbot Letters</div>
            </a>

            <ul class="menu-sub">
                <li class="menu-item {{ request()->routeIs('backend.chatbot-letters.index') ? 'active' : '' }}">
                    <a href="{{ route('backend.chatbot-letters.index') }}" class="menu-link">
                        <div class="text-truncate" data-i18n="Chatbot Letter List">Daftar Chatbot Letters</div>
                    </a>
                </li>
            </ul>
        </li>


        <li class="menu-item {{ request()->routeIs('backend.comments.index') ? 'active' : '' }}">
            <a href="{{ route('backend.comments.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-comment"></i>
                <div class="text-truncate" data-i18n="Komentar">Komentar</div>
            </a>
        </li>




        <!-- Kategori -->
        <li class="menu-item {{ request()->routeIs('backend.kategori.*') ? 'active open' : '' }}">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-category"></i>
                <div class="text-truncate" data-i18n="Kategori">Kategori</div>
            </a>

            <ul class="menu-sub">
                <li class="menu-item {{ request()->routeIs('backend.kategori.index') ? 'active' : '' }}">
                    <a href="{{ route('backend.kategori.index') }}" class="menu-link">
                        <div class="text-truncate" data-i18n="Without menu">Daftar Kategori</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('backend.kategori.create') ? 'active' : '' }}">
                    <a href="{{ route('backend.kategori.create') }}" class="menu-link">
                        <div class="text-truncate" data-i18n="Without navbar">Buat Kategori</div>
                    </a>
                </li>
            </ul>
        </li>
    </ul>
</aside>
