<?php 
defined('BASEPATH') OR exit('No direct script access allowed'); 
$isVerifikator = !empty($_SESSION['IsVerifikator']) || 
                 (isset($_SESSION['Level']) && (int)$_SESSION['Level'] === 4 && strtolower($_SESSION['Username'] ?? '') === 'verifikator');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visi RPJMD</title>
    
    <!-- CSS Libraries -->
    <link rel="stylesheet" href="<?=base_url()?>css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script src="<?=base_url()?>js/vendor/jquery-1.12.4.min.js"></script>
    <script src="<?=base_url()?>js/bootstrap.min.js"></script>
    <script src="<?=base_url()?>js/data-table/jquery.dataTables.min.js"></script>
    
    <!-- Custom CSS -->
    <style>
        :root {
            --sidebar-width: 280px;
            --sidebar-mini-width: 70px;
            --transition-speed: 0.3s;
        }

        .menu-icon {
            margin-right: 12px;
            width: 20px;
            text-align: center;
            color: #20c997;
        }

        .bi {
            margin-right: 12px;
            width: 20px;
            text-align: center;
            color: #20c997;
            font-size: 1.75rem;
        }
        
        /* Sidebar Styles */
        .sidebar-wrapper {
            width: var(--sidebar-width);
            background-color: #f8f9fa;
            height: calc(100vh - 64px) !important;
            position: fixed !important;
            left: 0 !important;
            top: 64px !important;
            margin-top: 0 !important;
            border-top: none !important;
            box-shadow: 2px 0 5px rgba(0,0,0,0.08);
            z-index: 999;
            overflow-y: auto;
            transition: all var(--transition-speed) ease;
        }

        .sidebar-menu {
            padding-bottom: 120px;
        }

        .sidebar-submenu.show {
            max-height: 250px;
            overflow-y: auto;
}

        
        .sidebar-mini .sidebar-wrapper {
            width: var(--sidebar-mini-width);
        }
        
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 20px;
            min-height: 100vh;
            transition: all var(--transition-speed) ease;
        }
        
        .sidebar-mini .main-content {
            margin-left: var(--sidebar-mini-width);
        }
        
        .sidebar-menu {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        
        .sidebar-menu a {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            color: #333;
            text-decoration: none;
            transition: all var(--transition-speed) ease;
            border-left: 3px solid transparent;
            position: relative;
            overflow: hidden;
            white-space: nowrap;
        }
        
        .sidebar-menu a:hover {
            background-color: #e9ecef;
            transform: translateX(5px);
        }
        
        .sidebar-menu a:before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background-color: #20c997;
            transform: scaleY(0);
            transform-origin: bottom;
            transition: transform var(--transition-speed) ease;
        }
        
        .sidebar-menu a:hover:before {
            transform: scaleY(1);
        }
        
        .sidebar-menu .active > a {
            border-left: 3px solid #20c997;
            background-color: rgba(32, 201, 151, 0.1);
        }
        
        .sidebar-submenu {
            max-height: 0;
            overflow: hidden;
            background-color: #e9ecef;
            padding-left: 15px;
            transition: max-height 0.5s ease, padding var(--transition-speed) ease;
        }
        
        .sidebar-submenu.show {
            max-height: 800px; /* Adjust based on your content */
        }
        
        .sidebar-submenu a {
            padding: 10px 15px;
            transition: all var(--transition-speed) ease;
        }
        
        .sidebar-submenu a:hover {
            padding-left: 25px;
        }
        
        .sidebar-submenu .sidebar-submenu {
            background-color: #dee2e6;
        }
        
        .sidebar-submenu .sidebar-submenu a {
            padding: 8px 15px 8px 25px;
        }

        .sidebar-submenu .sidebar-submenu a:hover {
            padding-left: 32px;
        }
        
        .fa-chevron-down {
            transition: transform var(--transition-speed) ease;
            margin-left: auto;
        }

                /* Icon repeat - Font Awesome */
        .fa-repeat {
            color: #20c997;
            font-size: 18px;
        }

        /* Icon repeat - Bootstrap Icons */
        .bi-arrow-repeat {
            color: #20c997;
            font-size: 1.5rem;
        }
        
        /* Toggle Button */
        .sidebar-toggle {
            position: fixed;
            top: 15px;
            left: 15px;
            z-index: 1000;
            background-color: #20c997;
            color: white;
            border: none;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all var(--transition-speed) ease;
            border-radius: 50%;
        }

        .sidebar-toggle:hover {
            transform: scale(1.1);
            background-color: #1aa67d;
        }
        
        
        /* Mini Sidebar Styles */
        .sidebar-mini .sidebar-menu span {
            display: none;
        }
        
        .sidebar-mini .sidebar-menu .fa-chevron-down {
            display: none;
        }
        
        .sidebar-mini .sidebar-submenu {
            position: absolute;
            left: var(--sidebar-mini-width);
            top: 0;
            width: 200px;
            background-color: #f8f9fa;
            box-shadow: 2px 2px 5px rgba(0,0,0,0.1);
            display: none !important;
            padding-left: 0;
            max-height: none !important;
        }
        
        .sidebar-mini .sidebar-dropdown:hover .sidebar-submenu {
            display: block !important;
        }
        
        .sidebar-mini .sidebar-dropdown {
            position: relative;
        }
        
        /* Table Styles */
        .data-table-list {
            margin-top: 20px;
        }
        
        .button-icon-btn {
            display: flex;
            gap: 5px;
        }
        
        /* Animation for sidebar items */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        .sidebar-menu li {
            animation: fadeIn 0.5s ease forwards;
            opacity: 0;
        }
        
        /* Delay animations for each item */
        .sidebar-menu li:nth-child(1) { animation-delay: 0.1s; }
        .sidebar-menu li:nth-child(2) { animation-delay: 0.2s; }
        .sidebar-menu li:nth-child(3) { animation-delay: 0.3s; }
        .sidebar-menu li:nth-child(4) { animation-delay: 0.4s; }
        .sidebar-menu li:nth-child(5) { animation-delay: 0.5s; }
        
        /* Responsive Styles */
        @media (max-width: 768px) {
            .sidebar-wrapper {
                transform: translateX(-100%);
                width: var(--sidebar-width);
            }
            
            .sidebar-mini .sidebar-wrapper {
                transform: translateX(0);
                width: var(--sidebar-mini-width);
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .sidebar-mini .main-content {
                margin-left: 0;
            }
            
            .sidebar-toggle {
                left: 15px;
            }

            /* Submenu level 2 */
            .sidebar-submenu .sidebar-dropdown > a{
                padding-left:25px;
                font-size:14px;
            }

            .sidebar-submenu .sidebar-submenu a{
                padding-left:45px;
                font-size:13px;
            }

            .sidebar-submenu .sidebar-dropdown .fa-chevron-down{
                margin-left:auto;
                font-size:12px;
}
            
            .sidebar-mini .sidebar-toggle {
                left: calc(var(--sidebar-mini-width) - 20px);
            }
        }

        /* Sidebar Section Header / Separator */
        .sidebar-header {
            padding: 22px 20px 8px 20px;
            font-size: 13.5px;
            text-transform: uppercase;
            font-weight: 800;
            letter-spacing: 1.2px;
            display: flex;
            align-items: center;
            background: transparent;
            user-select: none;
            list-style: none;
        }

        .sidebar-header .header-icon-box {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 28px;
            height: 28px;
            border-radius: 7px;
            margin-right: 10px;
            flex-shrink: 0;
            font-size: 14px;
        }

        .sidebar-header .header-text {
            white-space: nowrap;
            font-size: 13.5px;
            font-weight: 800;
            letter-spacing: 1.2px;
        }

        .sidebar-header::after {
            content: '';
            flex-grow: 1;
            height: 2px;
            margin-left: 12px;
            border-radius: 2px;
        }

        /* 1. Warna Pengaturan (Slate / Neutral Dark) */
        .sidebar-header.header-pengaturan {
            color: #334155;
        }
        .sidebar-header.header-pengaturan .header-icon-box {
            background: rgba(100, 116, 139, 0.15);
            color: #475569;
        }
        .sidebar-header.header-pengaturan::after {
            background: linear-gradient(to right, #94a3b8, transparent);
        }

        /* 2. Warna Perencanaan (Royal Blue) */
        .sidebar-header.header-perencanaan {
            color: #1d4ed8;
        }
        .sidebar-header.header-perencanaan .header-icon-box {
            background: rgba(37, 99, 235, 0.15);
            color: #2563eb;
        }
        .sidebar-header.header-perencanaan::after {
            background: linear-gradient(to right, #3b82f6, transparent);
        }

        /* 3. Warna Kinerja (Teal / Emerald) */
        .sidebar-header.header-kinerja {
            color: #0f766e;
        }
        .sidebar-header.header-kinerja .header-icon-box {
            background: rgba(13, 148, 136, 0.15);
            color: #0d9488;
        }
        .sidebar-header.header-kinerja::after {
            background: linear-gradient(to right, #14b8a6, transparent);
        }

        /* 4. Warna Anggaran (Vibrant Orange / Amber) */
        .sidebar-header.header-anggaran {
            color: #c2410c;
        }
        .sidebar-header.header-anggaran .header-icon-box {
            background: rgba(234, 88, 12, 0.15);
            color: #ea580c;
        }
        .sidebar-header.header-anggaran::after {
            background: linear-gradient(to right, #f97316, transparent);
        }

        /* 5. Warna Evaluasi (Royal Purple / Violet) */
        .sidebar-header.header-evaluasi {
            color: #6d28d9;
        }
        .sidebar-header.header-evaluasi .header-icon-box {
            background: rgba(124, 58, 237, 0.15);
            color: #7c3aed;
        }
        .sidebar-header.header-evaluasi::after {
            background: linear-gradient(to right, #8b5cf6, transparent);
        }

        /* Aksen Warna Ikon Tiap Kategori */
        .section-perencanaan .menu-icon, .section-perencanaan .bi { color: #2563eb !important; }
        .section-kinerja .menu-icon, .section-kinerja .bi { color: #0d9488 !important; }
        .section-anggaran .menu-icon, .section-anggaran .bi { color: #ea580c !important; }
        .section-evaluasi .menu-icon, .section-evaluasi .bi { color: #7c3aed !important; }

        /* Di mini sidebar, header menjadi garis pembatas tipis */
        .sidebar-mini .sidebar-header {
            padding: 8px 15px;
            height: 1px;
            overflow: hidden;
            border-bottom: 1px solid #e9ecef;
            margin: 6px 0;
            display: block !important;
        }
        .sidebar-mini .sidebar-header * {
            display: none !important;
        }
        .sidebar-mini .sidebar-header::after {
            display: none !important;
        }
    </style>
</head>
<?php
$isVerifikator = (
    (isset($_SESSION['Level']) && (int)$_SESSION['Level'] === 4 && (!empty($_SESSION['IsVerifikator']) || empty($_SESSION['IdInstansi']) || (isset($_SESSION['Username']) && stripos($_SESSION['Username'], 'verif') !== false))) ||
    (!empty($_SESSION['IsVerifikator']))
);
?>
<!-- Sidebar -->
<div class="sidebar-wrapper">
    <div class="sidebar-content">
        <ul class="sidebar-menu">

        <?php if ($isVerifikator): ?>
            <!-- ==============================================
                 MENU KHUSUS VERIFIKATOR (LEVEL 4)
                 Hanya Menampilkan Menu Tab IPPD
                 ============================================== -->
            <li class="sidebar-header header-evaluasi" style="color: #0d9488;">
                <span class="header-icon-box" style="background: rgba(13, 148, 136, 0.15); color: #0d9488;"><i class="fa fa-line-chart"></i></span>
                <span class="header-text">Evaluasi IPPD</span>
            </li>

            <!-- IPPD -->
            <li class="sidebar-dropdown active">
                <a href="<?=base_url('Instansi/TabelIPPD')?>" style="background: rgba(32, 201, 151, 0.08); border-left: 3px solid #20c997; font-weight: 600;">
                    <i class="menu-icon fa fa-bar-chart" style="color: #20c997;"></i>
                    <span style="color: #0f172a; font-weight: 700;">IPPD</span>
                    <i class="fa fa-chevron-down" style="transform: rotate(180deg);"></i>
                </a>
                <div class="sidebar-submenu show" style="display: block;">
                    <a href="<?=base_url('Instansi/TabelIPPD')?>" class="active" style="color: #20c997; font-weight: 700; background: #e8f8f5;">
                        <i class="fa fa-table" style="color: #20c997; margin-right: 8px;"></i> Tabel IPPD
                    </a>
                </div>
            </li>
        <?php else: ?>
            <!-- DAFTAR AKUN -->
            <li class="sidebar-header header-pengaturan">
                <span class="header-icon-box"><i class="fa fa-users"></i></span>
                <span class="header-text">Pengaturan</span>
            </li>

            <li class="sidebar-dropdown">
                <a href="#">
                    <i class="bi bi-person-circle"></i>
                    <span>Daftar Akun</span>
                    <i class="fa fa-chevron-down"></i>
                </a>
                <div class="sidebar-submenu">
                    <!--<a href="<?=base_url('Daerah/UrusanPD')?>">Daftar Urusan</a>-->
                    <a href="<?=base_url('Daerah/Instansi')?>">Daftar Instansi</a>
                    <a href="<?=base_url('Daerah/Akun_Karyawan')?>">Daftar Pegawai</a>
                </div>
            </li>

            <!-- ==============================================
                 1. PERENCANAAN
                 ============================================== -->
            <li class="sidebar-header header-perencanaan">
                <span class="header-icon-box"><i class="fa fa-calendar-check-o"></i></span>
                <span class="header-text">Perencanaan</span>
            </li>

            <!-- RPJPD -->
            <li class="sidebar-dropdown">
                <a href="#">
                    <i class="menu-icon fa fa-area-chart"></i>
                    <span>RPJPD</span>
                    <i class="fa fa-chevron-down"></i>
                </a>
                <div class="sidebar-submenu">
                    <a href="<?=base_url('Daerah/VisiRPJPD')?>">Visi</a>
                    <a href="<?=base_url('Daerah/MisiRPJPD')?>">Misi</a>
                    <!-- <a href="<?=base_url('Daerah/TujuanRPJPD')?>">Tujuan</a> -->
                    <!-- <a href="<?=base_url('Daerah/SasaranRPJPD')?>">Sasaran</a> -->
                    <a href="<?=base_url('Daerah/TahapanArahKebijakan')?>">Tahapan Arah Kebijakan</a>
                    <a href="<?=base_url('Daerah/SasaranPokok')?>">Sasaran Pokok & IUP</a>
                </div>
            </li>

            <!-- RPJMD -->
            <li class="sidebar-dropdown">
                <a href="#">
                    <i class="menu-icon fa fa-line-chart"></i>
                    <span>RPJMD</span>
                    <i class="fa fa-chevron-down"></i>
                </a>
                <div class="sidebar-submenu">
                    <a href="<?=base_url('Daerah/IsuStrategisDaerah')?>">Isu Strategis Daerah</a>
                    <a href="<?=base_url('Daerah/VisiRPJMD')?>">VMTS</a>
                    <a href="<?=base_url('Daerah/TabelKeselarasan')?>">Tabel Keselarasan</a>
                    <a href="<?=base_url('Daerah/TahapanRPJMD')?>">Tahapan</a>
                    <a href="<?=base_url('Daerah/DukunganKegiatanPrioritas')?>">Dukungan Kegiatan Prioritas</a>
                    <a href="<?=base_url('Daerah/ProgramPrioritasRPJMD')?>">Program Prioritas RPJMD</a>
                    <a href="<?=base_url('Daerah/ProgramPD')?>">Program</a>
                    <a href="<?=base_url('Daerah/Iku')?>">IKU</a>
                    <a href="<?=base_url('Daerah/Ikd')?>">IKD</a>
                    <a href="<?=base_url('Daerah/SPM')?>">SPM</a>

                    <!-- // <a href="<?=base_url('Daerah/ArahKebijakanRPJMD')?>">Arah Kebijakan</a> -->
                    <!-- // <a href="<?=base_url('Daerah/cascade')?>">Cascade</a> -->
                    <!-- // <a href="<?=base_url('Daerah/PotensiDaerah')?>">Potensi Daerah</a> -->
                    <!-- // <a href="<?=base_url('Daerah/PermasalahanPokok')?>">Permasalahan Pokok</a> -->
                    <!-- // <a href="<?=base_url('Daerah/MisiRPJMD')?>">Misi</a> -->
                    <!-- // <a href="<?=base_url('Daerah/TujuanRPJMD')?>">Tujuan</a> -->
                    <!-- // <a href="<?=base_url('Daerah/SasaranRPJMD')?>">Sasaran</a> -->
                </div>
            </li>

            <!-- Renstra -->
            <li class="sidebar-dropdown">
                <a href="#">
                    <i class="bi bi-briefcase-fill"></i>
                    <span>Renstra</span>
                    <i class="fa fa-chevron-down"></i>
                </a>
                <div class="sidebar-submenu">
                    <a href="<?=base_url('Instansi/PermasalahanPD')?>">Permasalahan PD</a>
                    <a href="<?=base_url('Instansi/IsuStrategisPD')?>">Isu Strategis PD</a>
                    <a href="<?=base_url('Instansi/TujuanPD')?>">Tujuan PD</a>
                    <a href="<?=base_url('Instansi/SasaranPD')?>">Sasaran PD</a>
                    <a href="<?=base_url('Instansi/TujuanSasaranPD')?>">NSPK, Tujuan & Sasaran PD</a>
                    <a href="<?=base_url('Instansi/ArahKebijakanPD')?>">Strategi & Arah Kebijakan</a>
                    <a href="<?=base_url('Instansi/NSPKOperasionalisasiPD')?>">Operasionalisasi NSPK</a>
                    <a href="<?=base_url('Instansi/RumusanRenstraPD')?>">Rumusan Renstra PD</a>
                    <a href="<?=base_url('Instansi/RencanaProgramPendanaan')?>">Rencana Program Pendanaan</a>
                    <a href="<?=base_url('Instansi/SubKegiatanPrioritas')?>">Sub Kegiatan Prioritas</a>
                    <a href="<?=base_url('Instansi/IkuPD')?>">IKU PD</a>
                    <a href="<?=base_url('Instansi/IkkPD')?>">IKK PD</a>
                    <a href="<?=base_url('Instansi/MenuRenstraPD')?>">Menu Renstra PD</a>
                    <a href="<?=base_url('Instansi/CascadingPD')?>">Cascading PD</a>
                </div>
            </li>

            <!-- RKPD -->
            <li class="sidebar-dropdown">
                <a href="#">
                    <i class="bi bi-file-text-fill"></i>
                    <span>RKPD</span>
                    <i class="fa fa-chevron-down"></i>
                </a>
                <div class="sidebar-submenu">
                    <a href="<?=base_url('Daerah/CascadingPermasalahan')?>">Permasalahan Daerah</a>
                    <a href="<?=base_url('Daerah/ProgramKegiatanPrioritas')?>">Program dan Kegiatan Prioritas</a>
                    <a href="<?=base_url('Daerah/TemaPembangunan')?>">Tema Pembangunan</a>
                    <a href="<?=base_url('Daerah/SasaranPembangunanDaerah')?>">Sasaran Pembangunan Daerah</a>
                    <a href="<?=base_url('Daerah/KeterkaitanIndikatorPembangunan')?>">Keterkaitan Indikator Pembangunan Daerah</a>
                    <a href="<?=base_url('Daerah/DukunganPrioritasPembangunan')?>">Dukungan Prioritas Pembangunan</a>
                    <a href="<?=base_url('Daerah/IKDTahunBerjalan')?>">IKD Tahun Berjalan</a>
                    <a href="<?=base_url('Daerah/PaguUrusan')?>">Pagu Anggaran</a>
                    <a href="<?=base_url('Daerah/PaguUrusanRankhir')?>">Pagu Urusan Rankhir RKPD</a>

                    <!-- Tabulasi RKPD -->
                    <div class="sidebar-dropdown">
                        <a href="#">
                            <span>Tabulasi RKPD</span>
                            <i class="fa fa-chevron-down"></i>
                        </a>
                        <div class="sidebar-submenu">
                            <a href="<?=base_url('Daerah/RanwalRKPD')?>">Rancangan Awal</a>
                            <a href="<?=base_url('Daerah/RancanganRKPD')?>">Rancangan</a>
                            <a href="<?=base_url('Daerah/RankhirRKPD')?>">Rancangan Akhir</a>
                            <a href="<?=base_url('Daerah/PerubahanRKPD')?>">Perubahan RKPD</a>
                        </div>
                    </div>
                </div>
            </li>

            <!-- Renja -->
            <li class="sidebar-dropdown">
                <a href="#">
                    <i class="bi bi-file-text-fill"></i>
                    <span>Renja</span>
                    <i class="fa fa-chevron-down"></i>
                </a>
                <div class="sidebar-submenu">
                    <a href="<?=base_url('Instansi/RenjaPD')?>">Ranwal Renja</a>
                    <a href="<?=base_url('Instansi/RancanganRenjaPD')?>">Rancangan Renja</a>
                    <a href="<?=base_url('Instansi/RancanganAkhirRenjaPD')?>">Rankhir Renja</a>
                    <a href="<?=base_url('Instansi/PerubahanRenjaPD')?>">Perubahan Renja</a>
                </div>
            </li>

            <!-- // Konsistensi/Keselarasan RKPD
            <li class="sidebar-dropdown">
                <a href="#">
                    <i class="menu-icon fa fa-repeat"></i>
                    <span>Konsistensi/Keselarasan RKPD </span>
                    <i class="fa fa-chevron-down"></i>
                </a>
                <div class="sidebar-submenu">
                    <a href="<?=base_url('Daerah/KonsistensiProgram')?>">Konsistensi Program RPJMD dan RKPD</a>
                    <a href="<?=base_url('Daerah/KonsistensiTujuan')?>">Konsistensi Tujuan RPJMD dan RKPD</a>
                    <a href="<?=base_url('Daerah/KeselarasanRAKORTEKBANG')?>">Keselarasan RAKORTEKBANG</a>
                    <a href="<?=base_url('Daerah/KeselarasanMakro')?>">Keselarasan Target Makro</a>
                    <a href="<?=base_url('Daerah/KeselarasanIndikatorUtama')?>">Keselarasan Indikator Utama</a>
                    <a href="<?=base_url('Daerah/KeselarasanPrioritas')?>">Keselarasan Kegiatan Prioritas Utama</a>
                    <a href="<?=base_url('Daerah/KeselarasanIntervensi')?>">Keselarasan Intervensi Kewilayahan</a>
                </div>
            </li>
            -->

            <!-- Rencana Aksi -->
            <li class="sidebar-dropdown">
                <a href="#">
                    <i class="menu-icon fa fa-tasks"></i>
                    <span>Rencana Aksi</span>
                    <i class="fa fa-chevron-down"></i>
                </a>
                <div class="sidebar-submenu">
                    <a href="<?=base_url('Instansi/TargetRenaksi')?>">Target</a>
                    <a href="<?=base_url('Instansi/RealisasiRenaksi')?>">Realisasi</a>
                </div>
            </li>

            <!-- ==============================================
                 2. KINERJA
                 ============================================== -->
            <li class="sidebar-header header-kinerja">
                <span class="header-icon-box"><i class="fa fa-tachometer"></i></span>
                <span class="header-text">Kinerja</span>
            </li>

            <!-- Perjanjian Kinerja -->
            <li class="sidebar-dropdown">
                <a href="#">
                    <i class="bi bi-file-check"></i>
                    <span>Perjanjian Kinerja</span>
                    <i class="fa fa-chevron-down"></i>
                </a>
                <div class="sidebar-submenu">
                    <a href="<?=base_url('Instansi/PerjanjianKinerjaPD')?>">Daftar PK</a>
                </div>
            </li>

            <!-- Pohon Kinerja -->
            <li class="sidebar-dropdown">
                <a href="#">
                    <i class="menu-icon fa fa-sitemap"></i>
                    <span>Pohon Kinerja</span>
                    <i class="fa fa-chevron-down"></i>
                </a>
                <div class="sidebar-submenu">
                    <a href="<?=base_url('Daerah/Ultimate_outcome')?>">Pohon Kinerja</a>
                    <a href="<?=base_url('Daerah/TampilPohonKinerja')?>">Tampilan Pohon Kinerja</a>
                    <a href="<?=base_url('Instansi/Ultimate_outcome_pd')?>">Pohon Kinerja PD</a>
                    <a href="<?=base_url('Instansi/TampilPohonKinerjaPD')?>">Tampilan Pohon Kinerja PD</a>
                </div>
            </li>

            <!-- ==============================================
                 3. ANGGARAN
                 ============================================== -->
            <li class="sidebar-header header-anggaran">
                <span class="header-icon-box"><i class="fa fa-money"></i></span>
                <span class="header-text">Anggaran</span>
            </li>

            <!-- Sub Kegiatan -->
            <li class="sidebar-dropdown">
                <a href="#">
                    <i class="menu-icon fa fa-list-alt"></i>
                    <span>Sub Kegiatan</span>
                    <i class="fa fa-chevron-down"></i>
                </a>
                <div class="sidebar-submenu">
                    <a href="<?=base_url('Instansi/BelanjaSubKegiatan')?>">Belanja Sub Kegiatan</a>
                </div>
            </li>

            <!-- Pendapatan -->
            <li class="sidebar-dropdown">
                <a href="#">
                    <i class="menu-icon fa fa-credit-card"></i>
                    <span>Pendapatan</span>
                    <i class="fa fa-chevron-down"></i>
                </a>
                <div class="sidebar-submenu">
                    <a href="<?=base_url('Instansi/Pendapatan')?>">Pendapatan</a>
                </div>
            </li>

            <!-- Pembiayaan -->
            <li class="sidebar-dropdown">
                <a href="#">
                    <i class="menu-icon fa fa-exchange"></i>
                    <span>Pembiayaan</span>
                    <i class="fa fa-chevron-down"></i>
                </a>
                <div class="sidebar-submenu">
                    <a href="<?=base_url('Instansi/PembiayaanPenerimaan')?>">Penerimaan</a>
                    <a href="<?=base_url('Instansi/PembiayaanPengeluaran')?>">Pengeluaran</a>
                </div>
            </li>

            <!-- Anggaran -->
            <li class="sidebar-dropdown">
                <a href="#">
                    <i class="bi bi-cash"></i>
                    <span>Anggaran</span>
                    <i class="fa fa-chevron-down"></i>
                </a>
                <div class="sidebar-submenu">
                    <!-- RAPBD Dropdown -->
                    <div class="sidebar-dropdown">
                        <a href="#">
                            <span>RAPBD</span>
                            <i class="fa fa-chevron-down"></i>
                        </a>
                        <div class="sidebar-submenu">
                            <a href="<?=base_url('Daerah/RAPBDTabel1')?>">Ringkasan RAPBD</a>
                            <a href="<?=base_url('Daerah/RAPBDTabel2')?>">RAPBD per Urusan</a>
                        </div>
                    </div>
                    <a href="<?=base_url('Daerah/APBD')?>">APBD</a>
                </div>
            </li>

            <!-- DPA -->
            <li class="sidebar-dropdown">
                <a href="#">
                    <i class="menu-icon fa fa-book"></i>
                    <span>DPA</span>
                    <i class="fa fa-chevron-down"></i>
                </a>
                <div class="sidebar-submenu">
                    <a href="<?=base_url('Instansi/DPA')?>">DPA</a>
                </div>
            </li>

            <!-- Laporan -->
            <li class="sidebar-dropdown">
                <a href="#">
                    <i class="menu-icon fa fa-file-text"></i>
                    <span>Laporan</span>
                    <i class="fa fa-chevron-down"></i>
                </a>
                <div class="sidebar-submenu">
                    <a href="<?=base_url('Instansi/LaporanAnggaran')?>">Laporan Anggaran</a>
                </div>
            </li>

            <!-- ==============================================
                 4. EVALUASI
                 ============================================== -->
            <li class="sidebar-header header-evaluasi">
                <span class="header-icon-box"><i class="fa fa-check-circle-o"></i></span>
                <span class="header-text">Evaluasi</span>
            </li>

            <!-- E - LKPJ -->
            <li class="sidebar-dropdown">
                <a href="#">
                    <i class="menu-icon fa fa-file-text-o"></i>
                    <span>E - LKPJ</span>
                    <i class="fa fa-chevron-down"></i>
                </a>
                <div class="sidebar-submenu">
                    <a href="<?=base_url('Daerah/PenginputanKebijakanProgramKegiatan')?>" title="Penginputan Kebijakan, Program, dan Kegiatan" style="white-space: normal; line-height: 1.35;">Penginputan Kebijakan, Program, dan Kegiatan</a>
                    <a href="<?=base_url('Instansi/BAB1')?>">BAB 1</a>
                    <a href="<?=base_url('Instansi/BAB2')?>">BAB 2</a>

                    <!-- BAB 3 Dropdown -->
                    <div class="sidebar-dropdown">
                        <a href="#">
                            <span>BAB 3</span>
                            <i class="fa fa-chevron-down"></i>
                        </a>
                        <div class="sidebar-submenu">
                            <a href="<?=base_url('Instansi/PengisianCapaianProgramKegiatan')?>">3.1 Pengisian Capaian Program Kegiatan</a>
                            <a href="<?=base_url('Instansi/PengisianKebijakanStrategis')?>">3.2 Pengisian Kebijakan Strategis</a>
                            <a href="<?=base_url('Instansi/PengisianTinjutRekomendasiDPRDn1')?>">3.3 Pengisian Tinjut Rekomendasi DPRD n-1</a>
                            <a href="<?=base_url('Instansi/BAB3_4')?>">3.4 Capaian Kinerja IKU & IKD</a>
                            <a href="<?=base_url('Instansi/BAB3_5')?>">3.5 Penghargaan</a>
                        </div>
                    </div>
                    <div class="sidebar-dropdown">
                        <a href="#">
                            <span>BAB 4</span>
                            <i class="fa fa-chevron-down"></i>
                        </a>
                        <div class="sidebar-submenu">
                            <a href="<?=base_url('Instansi/CapaianKinerjaPelaksanaanTugasPembantuan')?>">4.1 Capaian Kinerja Pelaksanaan Tugas Pembantuan</a>
                        </div>
                    </div>

                    <a href="<?=base_url('Instansi/BAB5')?>">BAB 5</a>
                </div>
            </li>

            <!-- IPPD -->
            <li class="sidebar-dropdown">
                <a href="#">
                    <i class="menu-icon fa fa-bar-chart"></i>
                    <span>IPPD</span>
                    <i class="fa fa-chevron-down"></i>
                </a>
                <div class="sidebar-submenu">
                    <a href="<?=base_url('Instansi/TabelIPPD')?>">Tabel IPPD</a>
                </div>
            </li>

            <!-- Capaian IKK -->
            <li class="sidebar-dropdown">
                <a href="#">
                    <i class="menu-icon fa fa-check-square-o"></i>
                    <span>Capaian IKK</span>
                    <i class="fa fa-chevron-down"></i>
                </a>
                <div class="sidebar-submenu">
                    <a href="<?=base_url('Instansi/CapaianIkkPD')?>">Capaian IKK PD</a>
                </div>
            </li>
        <?php endif; ?>
        </ul>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
  const body = document.body;

  function closeDropdown(li) {
    li.classList.remove('active');
    const submenu = li.querySelector(':scope > .sidebar-submenu');
    if (submenu) submenu.classList.remove('show');
    const chev = li.querySelector(':scope > a .fa-chevron-down');
    if (chev) chev.style.transform = 'rotate(0)';
  }

  function openDropdown(li) {
    li.classList.add('active');
    const submenu = li.querySelector(':scope > .sidebar-submenu');
    if (submenu) submenu.classList.add('show');
    const chev = li.querySelector(':scope > a .fa-chevron-down');
    if (chev) chev.style.transform = 'rotate(180deg)';
  }

  // Toggle dropdown klik (hanya saat sidebar tidak mini)
  // Toggle dropdown klik (hanya saat sidebar tidak mini)
document.querySelectorAll('.sidebar-dropdown > a').forEach(a => {

    a.addEventListener('click', function (e) {

        if (body.classList.contains('sidebar-mini')) return;

        e.preventDefault();

        const li = this.parentElement;
        const submenu = li.querySelector(':scope > .sidebar-submenu');

        if (!submenu) return;

        const isOpen = li.classList.contains('active');

        // Jika yang diklik adalah menu level utama
        if (li.parentElement.classList.contains('sidebar-menu')) {

            // Tutup semua menu utama
            document.querySelectorAll('.sidebar-menu > .sidebar-dropdown').forEach(item => {

                item.classList.remove('active');

                const sm = item.querySelector(':scope > .sidebar-submenu');
                if (sm) sm.classList.remove('show');

                const icon = item.querySelector(':scope > a .fa-chevron-down');
                if (icon) icon.style.transform = 'rotate(0deg)';

                // Tutup seluruh submenu level 2
                item.querySelectorAll('.sidebar-dropdown').forEach(child => {
                    child.classList.remove('active');

                    const childMenu = child.querySelector(':scope > .sidebar-submenu');
                    if (childMenu) childMenu.classList.remove('show');

                    const childIcon = child.querySelector(':scope > a .fa-chevron-down');
                    if (childIcon) childIcon.style.transform = 'rotate(0deg)';
                });

            });

        } else {

            // Jika submenu level 2 (Rancangan Awal, dll)
            li.parentElement.querySelectorAll(':scope > .sidebar-dropdown').forEach(item => {

                item.classList.remove('active');

                const sm = item.querySelector(':scope > .sidebar-submenu');
                if (sm) sm.classList.remove('show');

                const icon = item.querySelector(':scope > a .fa-chevron-down');
                if (icon) icon.style.transform = 'rotate(0deg)';
            });

        }

        if (!isOpen) {
            li.classList.add('active');
            submenu.classList.add('show');

            const icon = this.querySelector('.fa-chevron-down');
            if (icon) icon.style.transform = 'rotate(180deg)';
        }

    });

});

  // Highlight menu aktif berdasarkan URL
  let activeLink = null;
  const currentPath = window.location.pathname.toLowerCase().replace(/\/+$/, '');
  document.querySelectorAll('.sidebar-submenu a').forEach(link => {
    const href = link.getAttribute('href');
    if (!href) return;

    const linkPath = new URL(href, window.location.origin).pathname.toLowerCase().replace(/\/+$/, '');
    const isCurrent = (linkPath === currentPath);
    const isBab3_4Active = linkPath.endsWith('/instansi/bab3_4') && (
      currentPath.endsWith('/instansi/bab3_4') || 
      currentPath.endsWith('/instansi/bab3_4a') || 
      currentPath.endsWith('/instansi/bab3_4b')
    );
    const isBab3_5Active = linkPath.endsWith('/instansi/bab3_5') && (
      currentPath.endsWith('/instansi/bab3_5') ||
      currentPath.endsWith('/instansi/pengisianpenghargaan')
    );
    const isPembiayaanDefault = currentPath.endsWith('/instansi/pembiayaan') && linkPath.endsWith('/instansi/pembiayaanpenerimaan');

    if (isCurrent || isBab3_4Active || isBab3_5Active || isPembiayaanDefault) {
      link.style.color = '#20c997';
      link.style.fontWeight = 'bold';
      activeLink = link;

      // open parent dropdown
      let parent = link.closest('.sidebar-dropdown');
      while (parent) {
        openDropdown(parent);
        const next = parent.parentElement.closest('.sidebar-dropdown');
        parent = next;
      }
    }
  });

  // Simpan & Pulihkan posisi scroll sidebar agar tetap di tempatnya dan tidak ke atas saat refresh / navigasi
  const sidebarWrapper = document.querySelector('.sidebar-wrapper');
  if (sidebarWrapper) {
    sidebarWrapper.addEventListener('scroll', function() {
      sessionStorage.setItem('sidebar_scroll_top', this.scrollTop);
    });

    document.querySelectorAll('.sidebar-wrapper a').forEach(a => {
      a.addEventListener('click', function() {
        sessionStorage.setItem('sidebar_scroll_top', sidebarWrapper.scrollTop);
      });
    });

    window.addEventListener('beforeunload', function() {
      sessionStorage.setItem('sidebar_scroll_top', sidebarWrapper.scrollTop);
    });

    const savedScrollTop = sessionStorage.getItem('sidebar_scroll_top');
    if (savedScrollTop !== null) {
      sidebarWrapper.scrollTop = parseInt(savedScrollTop, 10);
      setTimeout(() => {
        sidebarWrapper.scrollTop = parseInt(savedScrollTop, 10);
      }, 50);
      setTimeout(() => {
        sidebarWrapper.scrollTop = parseInt(savedScrollTop, 10);
      }, 250);
    } else if (activeLink) {
      setTimeout(() => {
        activeLink.scrollIntoView({ block: 'center', behavior: 'auto' });
      }, 100);
    }
  }
});
</script>
</html>