<?php $this->load->view('Daerah/sidebar'); ?>
<?php $this->load->view('Daerah/Cssumum'); ?>

<!-- Dependencies -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
<script src="https://d3js.org/d3.v7.min.js"></script>

<style>
:root {
    --l1: #1e40af;
    --l1-light: #dbeafe;
    --l2: #0369a1;
    --l2-light: #e0f2fe;
    --l3: #b45309;
    --l3-light: #fef3c7;
    --l4: #6d28d9;
    --l4-light: #ede9fe;
}

* { box-sizing: border-box; margin: 0; padding: 0; }

body { font-family: 'Segoe UI', system-ui, sans-serif; }

.main-content {
    background: #f0f4f8;
    min-height: 100vh;
}

/* === CARD WRAPPER === */
.pk-card {
    margin: 16px;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 8px 40px rgba(0,0,0,0.1);
    background: #fff;
    display: flex;
    flex-direction: column;
    height: calc(100vh - 32px);
}

/* === FILTER SECTION === */
.filter-section {
    background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    padding: 16px 24px;
    border-bottom: 2px solid #e2e8f0;
    flex-shrink: 0;
}

.filter-title {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 12px;
    color: #1e293b;
    font-weight: 600;
    font-size: 14px;
}

.filter-title i {
    color: #3b82f6;
    font-size: 16px;
}

.filter-row {
    display: flex;
    gap: 16px;
    flex-wrap: wrap;
    align-items: flex-end;
}

.filter-group {
    flex: 1;
    min-width: 200px;
}

.filter-group label {
    display: block;
    font-size: 12px;
    font-weight: 600;
    color: #475569;
    margin-bottom: 4px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.filter-group select {
    width: 100%;
    padding: 10px 12px;
    border: 1px solid #cbd5e1;
    border-radius: 10px;
    font-size: 14px;
    background: white;
    transition: all 0.2s;
}

.filter-group select:focus {
    outline: none;
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59,130,246,0.1);
}

.filter-group select:disabled {
    background: #f1f5f9;
    cursor: not-allowed;
}

.btn-filter {
    background: #3b82f6;
    color: white;
    border: none;
    border-radius: 10px;
    padding: 10px 24px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 8px;
    transition: all 0.2s;
    min-width: 120px;
    justify-content: center;
}

.btn-filter:hover {
    background: #2563eb;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(37,99,235,0.2);
}

.btn-filter:disabled {
    background: #94a3b8;
    cursor: not-allowed;
    transform: none;
    box-shadow: none;
}

.wilayah-info {
    margin-top: 12px;
    padding: 10px 16px;
    background: #dbeafe;
    border-left: 4px solid #2563eb;
    border-radius: 8px;
    font-size: 14px;
    color: #1e40af;
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}

.wilayah-info i {
    font-size: 16px;
}

/* === FILTER INSTANSI SECTION === */
.filter-instansi-section {
    margin-top: 16px;
    padding-top: 16px;
    border-top: 1px dashed #cbd5e1;
}

.filter-instansi-title {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 12px;
    color: #1e293b;
    font-weight: 600;
    font-size: 13px;
}

.filter-instansi-title i {
    color: #059669;
    font-size: 14px;
}

.filter-instansi-row {
    display: flex;
    gap: 16px;
    flex-wrap: wrap;
    align-items: flex-end;
}

.filter-instansi-group {
    flex: 2;
    min-width: 250px;
}

.filter-instansi-group label {
    display: block;
    font-size: 12px;
    font-weight: 600;
    color: #475569;
    margin-bottom: 4px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.filter-instansi-group select {
    width: 100%;
    padding: 10px 12px;
    border: 1px solid #cbd5e1;
    border-radius: 10px;
    font-size: 14px;
    background: white;
    transition: all 0.2s;
}

.btn-group-instansi {
    display: flex;
    gap: 12px;
    flex: 1;
    min-width: 200px;
}

.btn-instansi {
    border: none;
    border-radius: 10px;
    padding: 10px 20px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    transition: all 0.2s;
    flex: 1;
}

.btn-instansi-filter {
    background: #059669;
    color: white;
}

.btn-instansi-filter:hover {
    background: #047857;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(5,150,105,0.2);
}

.btn-instansi-reset {
    background: #6b7280;
    color: white;
}

.btn-instansi-reset:hover {
    background: #4b5563;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(107,114,128,0.2);
}

.instansi-info {
    margin-top: 12px;
    padding: 10px 16px;
    background: #d1fae5;
    border-left: 4px solid #059669;
    border-radius: 8px;
    font-size: 13px;
    color: #065f46;
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}

.instansi-info i {
    font-size: 14px;
}

.info-readonly {
    margin-top: 12px;
    padding: 10px 16px;
    background: #fef3c7;
    border-left: 4px solid #d97706;
    border-radius: 8px;
    font-size: 13px;
    color: #92400e;
    display: flex;
    align-items: center;
    gap: 8px;
}

.info-readonly i {
    font-size: 14px;
}

/* === HEADER === */
.pk-header {
    background: linear-gradient(135deg, #1e40af 0%, #3b82f6 60%, #60a5fa 100%);
    padding: 20px 28px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-shrink: 0;
}

.pk-header-title {
    display: flex;
    align-items: center;
    gap: 14px;
    color: white;
}

.pk-header-title .icon-wrap {
    width: 44px; height: 44px;
    background: rgba(255,255,255,0.2);
    border-radius: 12px;
    display: flex; align-items: center; justify-content: center;
    font-size: 20px;
}

.pk-header-title h4 {
    font-size: 20px;
    font-weight: 700;
    letter-spacing: .3px;
}

.pk-header-title p {
    font-size: 13px;
    opacity: .8;
    margin-top: 2px;
}

.wilayah-badge {
    background: rgba(255,255,255,0.15);
    padding: 8px 16px;
    border-radius: 30px;
    font-size: 13px;
    font-weight: 500;
    backdrop-filter: blur(5px);
    border: 1px solid rgba(255,255,255,0.2);
}

/* === ULTIMATE DROPDOWN SELECTOR === */
.pk-ultimate-select-box {
    display: flex;
    align-items: center;
    gap: 10px;
    background: rgba(255, 255, 255, 0.18);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.3);
    padding: 6px 14px;
    border-radius: 12px;
    color: #ffffff;
}

.pk-ultimate-select-box label {
    margin: 0;
    font-size: 13px;
    font-weight: 600;
    white-space: nowrap;
    display: flex;
    align-items: center;
    gap: 6px;
    color: #ffffff;
}

.pk-select-ultimate {
    background: #ffffff;
    color: #1e293b;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    padding: 7px 12px;
    font-size: 13px;
    font-weight: 600;
    min-width: 300px;
    max-width: 500px;
    outline: none;
    cursor: pointer;
    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    transition: all 0.2s ease;
}

.pk-select-ultimate:focus {
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37,99,235,0.25);
}

@media (max-width: 768px) {
    .pk-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 12px;
    }
    .pk-ultimate-select-box {
        width: 100%;
    }
    .pk-select-ultimate {
        width: 100%;
        min-width: unset;
        max-width: unset;
    }
}

/* === LEGEND === */
.pk-legend {
    background: #f8fafc;
    border-bottom: 1px solid #e2e8f0;
    padding: 10px 24px;
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
    align-items: center;
    flex-shrink: 0;
}

.pk-legend span {
    font-size: 11px;
    font-weight: 600;
    color: #475569;
    margin-right: 4px;
}

.legend-item {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 12px;
    color: #374151;
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 20px;
    padding: 4px 12px;
    cursor: default;
}

.legend-dot {
    width: 10px; height: 10px;
    border-radius: 50%;
    flex-shrink: 0;
}

.legend-count {
    background: #e2e8f0;
    border-radius: 12px;
    padding: 2px 8px;
    font-size: 10px;
    font-weight: 600;
    color: #475569;
    margin-left: 4px;
}

/* === SVG CONTAINER === */
#chart-container {
    flex: 1;
    overflow: hidden;
    position: relative;
    background:
        radial-gradient(circle at 20% 50%, rgba(59,130,246,.04) 0%, transparent 50%),
        radial-gradient(circle at 80% 20%, rgba(139,92,246,.04) 0%, transparent 50%),
        #f8fafc;
}

#chart-svg {
    width: 100%;
    height: 100%;
    cursor: grab;
}

#chart-svg:active { cursor: grabbing; }

/* === MODAL POPUP === */
.pk-modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0,0,0,0.5);
    backdrop-filter: blur(4px);
    z-index: 9999;
    display: none;
    align-items: center;
    justify-content: center;
}

.pk-modal {
    background: #1e293b;
    border-radius: 24px;
    width: 90%;
    max-width: 650px;
    max-height: 85vh;
    display: flex;
    flex-direction: column;
    box-shadow: 0 25px 50px -12px rgba(0,0,0,0.5);
    animation: modalSlideUp 0.3s ease;
    border-left: 6px solid;
}

@keyframes modalSlideUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.pk-modal-header {
    padding: 20px 24px;
    background: rgba(255,255,255,0.05);
    border-bottom: 1px solid #334155;
    display: flex;
    align-items: center;
    justify-content: space-between;
    border-radius: 24px 24px 0 0;
}

.pk-modal-header h3 {
    display: flex;
    align-items: center;
    gap: 12px;
    font-size: 18px;
    font-weight: 600;
    color: #f8fafc;
    margin: 0;
}

.pk-modal-header h3 i {
    font-size: 20px;
}

.pk-modal-close {
    background: rgba(255,255,255,0.1);
    border: none;
    color: #f8fafc;
    width: 36px;
    height: 36px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.2s;
    font-size: 18px;
}

.pk-modal-close:hover {
    background: rgba(255,255,255,0.2);
    transform: rotate(90deg);
}

.pk-modal-body {
    padding: 24px;
    overflow-y: auto;
    max-height: calc(85vh - 80px);
    color: #e2e8f0;
    scrollbar-width: thin;
    scrollbar-color: #475569 #1e293b;
}

.pk-modal-body::-webkit-scrollbar {
    width: 8px;
}

.pk-modal-body::-webkit-scrollbar-track {
    background: #1e293b;
    border-radius: 8px;
}

.pk-modal-body::-webkit-scrollbar-thumb {
    background: #475569;
    border-radius: 8px;
}

.pk-modal-body::-webkit-scrollbar-thumb:hover {
    background: #64748b;
}

.modal-section {
    margin-bottom: 20px;
    padding-bottom: 16px;
    border-bottom: 1px solid #334155;
}

.modal-section:last-child {
    margin-bottom: 0;
    padding-bottom: 0;
    border-bottom: none;
}

.modal-label {
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: #94a3b8;
    margin-bottom: 8px;
    display: flex;
    align-items: center;
    gap: 6px;
}

.modal-label i {
    font-size: 12px;
}

.modal-value {
    font-weight: 500;
    color: #f8fafc;
    word-break: break-word;
    font-size: 14px;
    line-height: 1.6;
}

.higher-link-item {
    background: rgba(255,255,255,0.05);
    border-radius: 12px;
    padding: 12px 14px;
    margin-bottom: 8px;
    border-left: 4px solid;
}

.higher-link-item:last-child {
    margin-bottom: 0;
}

.pelaksana-card {
    background: rgba(255,255,255,0.05);
    border-radius: 16px;
    padding: 16px;
    display: flex;
    gap: 16px;
    align-items: flex-start;
}

.pelaksana-avatar {
    width: 48px;
    height: 48px;
    background: linear-gradient(135deg, #3b82f6, #8b5cf6);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    color: white;
    flex-shrink: 0;
}

.pelaksana-info {
    flex: 1;
}

.pelaksana-info h4 {
    font-size: 16px;
    font-weight: 600;
    color: #f8fafc;
    margin: 0 0 4px 0;
}

.pelaksana-info p {
    margin: 4px 0;
    font-size: 12px;
    color: #cbd5e1;
    display: flex;
    align-items: center;
    gap: 6px;
}

.pelaksana-info p i {
    width: 16px;
    color: #64748b;
}

.indikator-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.indikator-list li {
    margin-bottom: 8px;
    padding: 8px 12px;
    background: rgba(255,255,255,0.03);
    border-radius: 8px;
    display: flex;
    align-items: start;
    gap: 8px;
    font-size: 13px;
}

.indikator-list li i {
    color: #3b82f6;
    font-size: 12px;
    margin-top: 3px;
}

.inovasi-item {
    background: rgba(255,255,255,0.03);
    border-radius: 12px;
    padding: 12px;
    margin-bottom: 8px;
}

.inovasi-item:last-child {
    margin-bottom: 0;
}

.inovasi-item .label {
    font-size: 11px;
    font-weight: 600;
    color: #94a3b8;
    margin-bottom: 6px;
    display: flex;
    align-items: center;
    gap: 4px;
}

.inovasi-item .label i {
    font-size: 12px;
}

.inovasi-item .value {
    font-size: 13px;
    color: #f8fafc;
}

.inovasi-item .value div {
    margin-bottom: 4px;
    padding-left: 8px;
}

/* === TABEL CROSSCUTTING === */
.crosscutting-section {
    background: rgba(255,255,255,0.02);
    border-radius: 12px;
    padding: 12px;
}

.crosscutting-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 12px;
    margin-top: 8px;
}

.crosscutting-table th {
    text-align: left;
    padding: 8px 6px;
    color: #94a3b8;
    font-weight: 600;
    font-size: 10px;
    text-transform: uppercase;
    border-bottom: 1px solid #334155;
}

.crosscutting-table td {
    padding: 8px 6px;
    border-bottom: 1px solid #2d3748;
    color: #cbd5e1;
}

.crosscutting-table tr:last-child td {
    border-bottom: none;
}

.pd-badge {
    display: inline-block;
    padding: 4px 8px;
    background: rgba(59, 130, 246, 0.2);
    border-radius: 12px;
    color: #60a5fa;
    font-weight: 500;
    font-size: 11px;
}

.id-footer {
    margin-top: 16px;
    padding-top: 12px;
    border-top: 1px solid #334155;
    display: flex;
    justify-content: space-between;
    font-size: 11px;
    color: #64748b;
}

/* === ZOOM COUNTER === */
.zoom-badge {
    position: absolute;
    bottom: 20px;
    right: 20px;
    background: rgba(30,41,59,.75);
    backdrop-filter: blur(6px);
    color: #f1f5f9;
    border-radius: 10px;
    padding: 6px 12px;
    font-size: 12px;
    font-weight: 600;
    pointer-events: none;
}

/* === EMPTY STATE === */
.pk-empty {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    height: 100%;
    gap: 16px;
    color: #94a3b8;
}

.pk-empty i { font-size: 48px; opacity: .4; }
.pk-empty p { font-size: 15px; }

/* === STATS CARD === */
.stats-card {
    background: white;
    border-radius: 12px;
    padding: 12px 20px;
    display: flex;
    gap: 24px;
    border: 1px solid #e2e8f0;
}

.stat-item {
    display: flex;
    align-items: center;
    gap: 8px;
}

.stat-dot {
    width: 10px;
    height: 10px;
    border-radius: 50%;
}

.stat-value {
    font-weight: 700;
    color: #1e293b;
}

.stat-label {
    font-size: 11px;
    color: #64748b;
}

/* === FOOTER === */
.pk-footer {
    background: #f8fafc;
    border-top: 1px solid #e2e8f0;
    padding: 12px 24px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-shrink: 0;
}

.pk-footer-info {
    font-size: 12px;
    color: #94a3b8;
}

.pk-footer-info strong {
    color: #475569;
}

.btn-group-pk {
    display: flex;
    gap: 8px;
}

.btn-pk {
    border: none;
    border-radius: 10px;
    padding: 8px 16px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 6px;
    transition: all 0.2s;
}

.btn-pk:hover {
    transform: translateY(-1px);
}

.btn-back {
    background: #f1f5f9;
    color: #475569;
}
.btn-back:hover {
    background: #e2e8f0;
}

.btn-zoom {
    background: #eff6ff;
    color: #2563eb;
}
.btn-zoom:hover {
    background: #dbeafe;
}

.btn-reset {
    background: #f0fdf4;
    color: #15803d;
}
.btn-reset:hover {
    background: #dcfce7;
}
</style>

<div class="main-content">
    <div class="pk-card">

        <!-- FILTER WILAYAH SECTION - HANYA UNTUK SEBELUM LOGIN -->
        <?php if (!$IsLoggedIn): ?>
        <div class="filter-section">
            <div class="filter-title">
                <i class="fa fa-map-filter"></i>
                <span>Pilih Wilayah untuk Melihat Pohon Kinerja</span>
            </div>
            
            <div class="filter-row">
                <div class="filter-group">
                    <label><i class="fa fa-map"></i> Provinsi</label>
                    <select id="Provinsi">
                        <option value="">Pilih Provinsi</option>
                        <?php foreach ($Provinsi as $prov) { ?>
                            <option value="<?= html_escape($prov['Kode']) ?>"
                                <?= (!empty($KodeWilayah) && substr($KodeWilayah,0,2)==$prov['Kode']) ? 'selected' : '' ?>>
                                <?= html_escape($prov['Nama']) ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
                
                <div class="filter-group">
                    <label><i class="fa fa-city"></i> Kabupaten/Kota</label>
                    <select id="KabKota" disabled>
                        <option value="">Pilih Kab/Kota</option>
                    </select>
                </div>

                <!-- FILTER INSTANSI SEBELUM LOGIN -->
                <div class="filter-group" id="FilterInstansiGroupBefore" style="display: none;">
                    <label><i class="fa fa-building"></i> Filter Instansi</label>
                    <select id="FilterInstansiBeforeLogin">
                        <option value="">-- Semua Instansi --</option>
                    </select>
                </div>
                
                <div class="filter-group">
                    <button class="btn-filter" id="Filter">
                        <i class="fa fa-search"></i>
                        Tampilkan
                    </button>
                </div>
            </div>

            <!-- Wilayah Info (ditampilkan jika sudah pilih) -->
            <?php if (!empty($NamaWilayah)): ?>
                <div class="wilayah-info">
                    <i class="fa fa-map-pin"></i>
                    <span><strong>Wilayah terpilih:</strong> <?= html_escape($NamaWilayah) ?></span>
                    <?php if (!empty($FilterInstansiId)): 
                        $instansi_terpilih = $this->db->select('nama')->from('akun_instansi')->where('id', $FilterInstansiId)->get()->row_array();
                    ?>
                        <span style="margin-left: 16px;"><strong>Instansi terpilih:</strong> <?= htmlspecialchars($instansi_terpilih['nama'] ?? '-') ?></span>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <!-- FILTER INSTANSI (UNTUK YANG SUDAH LOGIN DAN BUKAN ROLE 4) -->
        <?php if ($IsLoggedIn && !$IsRole4 && !empty($KodeWilayah) && !empty($ListInstansi)): ?>
            <div class="filter-section">
                <div class="filter-instansi-section" style="margin-top:0; border-top:none;">
                    <div class="filter-instansi-title">
                        <i class="fa fa-building"></i>
                        <span>Filter Instansi</span>
                    </div>
                    <div class="filter-instansi-row">
                        <div class="filter-instansi-group">
                            <select id="FilterInstansi">
                                <option value="">-- Semua Instansi --</option>
                                <?php foreach ($ListInstansi as $ins): ?>
                                    <option value="<?= $ins['id'] ?>" <?= ($FilterInstansiId == $ins['id']) ? 'selected' : '' ?>>
                                        <?= html_escape($ins['nama']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="btn-group-instansi">
                            <button class="btn-instansi btn-instansi-filter" id="FilterInstansiBtn">
                                <i class="fa fa-filter"></i> Tampilkan
                            </button>
                            <button class="btn-instansi btn-instansi-reset" id="ResetFilterBtn">
                                <i class="fa fa-undo"></i> Reset
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>


        <!-- HEADER CHART -->
        <div class="pk-header">
            <div class="pk-header-title">
                <div class="icon-wrap"><i class="fa fa-sitemap"></i></div>
                <div>
                    <h4>Pohon Kinerja Perangkat Daerah <?= !empty($NamaInstansi) ? '- ' . html_escape($NamaInstansi) : '' ?></h4>
                    <p>Visualisasi hierarki kinerja 4 level - Klik node untuk melihat detail</p>
                </div>
            </div>

            <!-- Ultimate Outcome Selector Dropdown -->
            <div class="pk-ultimate-select-box">
                <label for="select-ultimate-outcome-pd"><i class="fa fa-crown"></i> Pilih Ultimate:</label>
                <select id="select-ultimate-outcome-pd" class="pk-select-ultimate">
                    <option value="">-- Pilih Ultimate Outcome --</option>
                </select>
            </div>
        </div>

        <!-- LEGEND & STATS -->
        <div class="pk-legend">
            <span>Level:</span>
            <div class="legend-item">
                <div class="legend-dot" style="background:var(--l1)"></div> 
                Ultimate Outcome
                <span class="legend-count"><?= $TotalData['level1'] ?? 0 ?></span>
            </div>
            <div class="legend-item">
                <div class="legend-dot" style="background:var(--l2)"></div> 
                Intermediate Outcome
                <span class="legend-count"><?= $TotalData['level2'] ?? 0 ?></span>
            </div>
            <div class="legend-item">
                <div class="legend-dot" style="background:var(--l3)"></div> 
                Immediate Outcome
                <span class="legend-count"><?= $TotalData['level3'] ?? 0 ?></span>
            </div>
            <div class="legend-item">
                <div class="legend-dot" style="background:var(--l4)"></div> 
                Output
                <span class="legend-count"><?= $TotalData['level4'] ?? 0 ?></span>
            </div>
        </div>

        <!-- CHART -->
        <div id="chart-container">
            <svg id="chart-svg"></svg>
            <div class="zoom-badge" id="zoom-badge">100%</div>
        </div>

        <!-- MODAL POPUP -->
        <div class="pk-modal-overlay" id="modalOverlay">
            <div class="pk-modal" id="modal">
                <div class="pk-modal-header">
                    <h3>
                        <i class="fa fa-info-circle"></i>
                        <span id="modalTitle">Detail Kinerja</span>
                    </h3>
                    <button class="pk-modal-close" id="modalClose">
                        <i class="fa fa-times"></i>
                    </button>
                </div>
                <div class="pk-modal-body" id="modalBody">
                    <!-- Content will be inserted by JavaScript -->
                </div>
            </div>
        </div>

        <!-- FOOTER -->
        <div class="pk-footer">
            <div class="pk-footer-info">
                <i class="fa fa-info-circle"></i> 
                Scroll / Pinch untuk zoom &bull; Drag untuk pan &bull; <strong>Klik node untuk melihat detail</strong>
            </div>
            <div class="btn-group-pk">
                <button class="btn-pk btn-back" onclick="location.href='<?= base_url('Instansi') ?>'">
                    <i class="fa fa-arrow-left"></i> Kembali
                </button>
                <button class="btn-pk btn-zoom" id="zoomIn"><i class="fa fa-search-plus"></i></button>
                <button class="btn-pk btn-zoom" id="zoomOut"><i class="fa fa-search-minus"></i></button>
                <button class="btn-pk btn-reset" id="btnReset"><i class="fa fa-rotate"></i> Reset</button>
            </div>
        </div>

    </div>
</div>

<script>
var BaseURL = "<?= base_url() ?>";
var CSRF_NAME = "<?= $this->security->get_csrf_token_name() ?>";
var CSRF_TOKEN = "<?= $this->security->get_csrf_hash() ?>";
var IS_ROLE_4 = '<?= $IsRole4 ?>';
var IS_LOGGED_IN = '<?= $IsLoggedIn ?>';
var CURRENT_FILTER_INSTANSI = '<?= $FilterInstansiId ?? '' ?>';
var KODE_WILAYAH = '<?= $KodeWilayah ?? '' ?>';

// Data perangkat daerah untuk mapping crosscutting
var perangkatDaerah = <?= json_encode($perangkat_daerah ?? []) ?>;

// Buat mapping ID ke nama perangkat daerah
var pdMap = {};
if (perangkatDaerah && perangkatDaerah.length > 0) {
    perangkatDaerah.forEach(function(pd) {
        pdMap[pd.id] = pd.nama;
    });
}

$(document).ready(function() {
    
    // Setup AJAX CSRF
    $.ajaxSetup({
        beforeSend: function(xhr, settings) {
            if (settings.type.toUpperCase() === 'POST') {
                settings.data = (settings.data || '') + (settings.data ? '&' : '') + CSRF_NAME + '=' + encodeURIComponent(CSRF_TOKEN);
            }
        }
    });

    <?php if (!$IsLoggedIn): ?>
    // Load Kab/Kota saat Provinsi dipilih (hanya untuk belum login)
    $("#Provinsi").change(function() {
        var prov = $(this).val();
        
        if (prov === "") {
            $("#KabKota").html('<option value="">Pilih Kab/Kota</option>').prop('disabled', true);
            $("#FilterInstansiGroupBefore").hide();
            return;
        }

        $.ajax({
            url: BaseURL + "Instansi/GetListKabKota",
            type: "POST",
            data: { Kode: prov },
            dataType: 'json',
            beforeSend: function() { 
                $("#KabKota").prop('disabled', true).html('<option value="">Memuat...</option>');
                $("#FilterInstansiGroupBefore").hide();
            },
            success: function(Data) {
                var options = '<option value="">Pilih Kab/Kota</option>';

                if (Data && Data.length > 0) {
                    for (let i = 0; i < Data.length; i++) {
                        options += '<option value="' + Data[i].Kode + '">' + Data[i].Nama + '</option>';
                    }
                }

                $("#KabKota").html(options).prop('disabled', false);
            },
            error: function() {
                alert("Gagal memuat data Kab/Kota");
                $("#KabKota").html('<option value="">Pilih Kab/Kota</option>').prop('disabled', false);
            }
        });
    });

    // Load Instansi saat Kab/Kota dipilih (SEBELUM LOGIN)
    $("#KabKota").change(function() {
        var kabKotaKode = $(this).val();
        if (kabKotaKode === "") {
            $("#FilterInstansiGroupBefore").hide();
            $("#FilterInstansiBeforeLogin").html('<option value="">-- Semua Instansi --</option>');
            return;
        }

        $.ajax({
            url: BaseURL + "Instansi/GetListInstansiLevel4",
            type: "POST",
            data: { kode_wilayah: kabKotaKode },
            dataType: 'json',
            beforeSend: function() {
                $("#FilterInstansiBeforeLogin").html('<option value="">Memuat...</option>');
                $("#FilterInstansiGroupBefore").show();
            },
            success: function(Data) {
                var options = '<option value="">-- Semua Instansi --</option>';
                if (Data && Data.length > 0) {
                    for (let i = 0; i < Data.length; i++) {
                        var selected = (CURRENT_FILTER_INSTANSI == Data[i].id) ? 'selected' : '';
                        options += '<option value="' + Data[i].id + '" ' + selected + '>' + Data[i].nama + '</option>';
                    }
                }
                $("#FilterInstansiBeforeLogin").html(options);
                $("#FilterInstansiGroupBefore").show();
            },
            error: function() {
                alert("Gagal memuat data Instansi");
            }
        });
    });

    <?php if (!empty($KodeWilayah)): ?>
        var kodeProv = "<?= substr($KodeWilayah, 0, 2) ?>";
        var kodeKab = "<?= $KodeWilayah ?>";
        $("#Provinsi").val(kodeProv).trigger('change');
        setTimeout(function() {
            $("#KabKota").val(kodeKab).trigger('change');
            <?php if (!empty($FilterInstansiId)): ?>
                setTimeout(function() {
                    if ($("#FilterInstansiBeforeLogin option[value='<?= $FilterInstansiId ?>']").length > 0) {
                        $("#FilterInstansiBeforeLogin").val("<?= $FilterInstansiId ?>");
                    }
                }, 800);
            <?php endif; ?>
        }, 500);
    <?php endif; ?>

    // Filter button click (SEBELUM LOGIN)
    $("#Filter").click(function() {
        var provinsi = $("#Provinsi").val();
        var kabkota = $("#KabKota").val();
        var instansiId = $("#FilterInstansiBeforeLogin").val();

        if (provinsi === "") {
            alert("Mohon pilih Provinsi terlebih dahulu");
            $("#Provinsi").focus();
            return;
        }

        if (kabkota === "") {
            alert("Mohon pilih Kabupaten/Kota terlebih dahulu");
            $("#KabKota").focus();
            return;
        }

        var $btn = $(this);
        $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Memuat...');

        $.ajax({
            url: BaseURL + "Instansi/SetTempKodeWilayah",
            type: "POST",
            data: { KodeWilayah: kabkota },
            success: function(res) {
                if (res === '1') {
                    var url = BaseURL + "Instansi/TampilPohonKinerjaPD";
                    if (instansiId && instansiId != '') {
                        url += "?instansi_id=" + instansiId;
                    }
                    window.location.href = url;
                } else {
                    alert(res || "Gagal menyimpan filter wilayah!");
                    $btn.prop('disabled', false).html('<i class="fa fa-search"></i> Tampilkan');
                }
            },
            error: function() {
                alert("Gagal menghubungi server!");
                $btn.prop('disabled', false).html('<i class="fa fa-search"></i> Tampilkan');
            }
        });
    });
    <?php endif; // end if !$IsLoggedIn ?>

    // Filter Instansi untuk non role 4 (setelah login)
    <?php if ($IsLoggedIn && !$IsRole4 && !empty($KodeWilayah)): ?>
        $("#FilterInstansiBtn").click(function() {
            var instansiId = $("#FilterInstansi").val();
            var url = BaseURL + "Instansi/TampilPohonKinerjaPD";
            if (instansiId && instansiId != '') {
                url += "?instansi_id=" + instansiId;
            }
            window.location.href = url;
        });
        
        $("#ResetFilterBtn").click(function() {
            window.location.href = BaseURL + "Instansi/TampilPohonKinerjaPD";
        });
    <?php endif; ?>

    // ========== PERBAIKAN: MODAL CLOSE HANDLER DENGAN EVENT DELEGATION ==========
    // Gunakan event delegation karena modal dibuat secara dinamis oleh D3
    $(document).on('click', '#modalClose, #modalOverlay', function(e) {
        if (e.target === this || $(e.target).closest('#modalClose').length) {
            $("#modalOverlay").fadeOut(200);
            $("#modalBody").empty();
        }
    });

    // Close modal with ESC key
    $(document).keydown(function(e) {
        if (e.key === "Escape" && $("#modalOverlay").is(":visible")) {
            $("#modalOverlay").fadeOut(200);
            $("#modalBody").empty();
        }
    });
});
</script>

<script>
(function () {
    // Ambil data dari PHP
    const chartData = <?= $ChartData ?? 'null' ?>;
    const totalData = <?= json_encode($TotalData ?? []) ?>;

    const container = document.getElementById('chart-container');
    const modalOverlay = document.getElementById('modalOverlay');
    const modalTitle = document.getElementById('modalTitle');
    const modalBody = document.getElementById('modalBody');
    const zoomBadge = document.getElementById('zoom-badge');

    // Helper functions
    function safe(v, fb = '—') {
        if (!v || String(v).trim() === '' || v === 'null') return fb;
        return String(v).trim();
    }

    function truncate(str, len = 60) {
        if (!str) return '—';
        str = String(str);
        if (str.length <= len) return str;
        return str.substr(0, len) + '...';
    }

    function formatIndikator(ind) {
        if (!ind) return [];
        if (typeof ind === 'string') {
            return ind.split('|||').filter(i => i && i.trim() !== '');
        }
        if (Array.isArray(ind)) return ind;
        return [];
    }

    function formatCrosscutting(pd, ket) {
        if (!pd) return [];
        
        try {
            let pdList = [];
            let ketList = [];
            
            if (typeof pd === 'string') {
                try {
                    pdList = JSON.parse(pd);
                } catch(e) {
                    return [];
                }
            } else if (Array.isArray(pd)) {
                pdList = pd;
            }
            
            if (typeof ket === 'string') {
                try {
                    ketList = JSON.parse(ket);
                } catch(e) {
                    ketList = [];
                }
            } else if (Array.isArray(ket)) {
                ketList = ket;
            }
            
            if (!Array.isArray(pdList)) return [];
            
            return pdList.map((item, index) => ({
                pd: item,
                ket: (ketList && ketList[index]) ? ketList[index] : ''
            }));
            
        } catch (e) {
            console.error('Error parsing crosscutting:', e);
            return [];
        }
    }

    // Level configuration for 4 levels
    const LEVELS = {
        1: { 
            label: 'ULTIMATE OUTCOME',       
            fill: '#1e40af', 
            light: '#dbeafe', 
            text: '#fff',    
            badge: '#60a5fa',
            icon: 'fa-crown'
        },
        2: { 
            label: 'INTERMEDIATE OUTCOME',   
            fill: '#0369a1', 
            light: '#e0f2fe', 
            text: '#fff',    
            badge: '#38bdf8',
            icon: 'fa-chart-line'
        },
        3: { 
            label: 'IMMEDIATE OUTCOME',      
            fill: '#b45309', 
            light: '#fef3c7', 
            text: '#fff',    
            badge: '#fbbf24',
            icon: 'fa-bolt'
        },
        4: { 
            label: 'OUTPUT',                  
            fill: '#6d28d9', 
            light: '#ede9fe', 
            text: '#fff',    
            badge: '#a78bfa',
            icon: 'fa-check-circle'
        }
    };

    // Fungsi untuk mendapatkan path ke atas (higher level links)
    function getHigherLevelLinks(node) {
        const links = [];
        let currentNode = node.parent;
        
        while (currentNode && currentNode.data && currentNode.data.nama !== 'ROOT') {
            links.push({
                level: currentNode.data.level,
                nama: currentNode.data.nama,
                id: currentNode.data.id,
                color: LEVELS[currentNode.data.level]?.fill || '#94a3b8',
                original_id: currentNode.data.original_id
            });
            currentNode = currentNode.parent;
        }
        
        return links;
    }

    // Fungsi untuk menampilkan modal dengan data node
    function showNodeDetails(nodeData, level, node) {
        const lv = LEVELS[level];
        const levelName = lv ? lv.label : 'Level ' + level;
        const levelColor = lv ? lv.fill : '#94a3b8';
        
        const indikatorList = formatIndikator(nodeData.indikator);
        const crosscuttingList = formatCrosscutting(nodeData.crosscutting_pd, nodeData.crosscutting_ket);
        
        const inovasiList = nodeData.inovasi ? String(nodeData.inovasi).split('|||').filter(i => i.trim()) : [];
        const outcomeInovasiList = nodeData.outcome_inovasi ? String(nodeData.outcome_inovasi).split('|||').filter(o => o.trim()) : [];
        const outputInovasiList = nodeData.output_inovasi ? String(nodeData.output_inovasi).split('|||').filter(o => o.trim()) : [];
        
        const higherLinks = node ? getHigherLevelLinks(node) : [];
        const pelaksanaDetail = nodeData.pelaksana_detail;
        
        modalTitle.innerHTML = `${levelName}`;
        document.querySelector('.pk-modal').style.borderLeftColor = levelColor;
        
        let modalHtml = '';
        
        // Tautan kinerja yang lebih tinggi
        if (higherLinks.length > 0) {
            modalHtml += `
                <div class="modal-section">
                    <div class="modal-label">
                        <i class="fa fa-link"></i> Tautan Kinerja yang Lebih Tinggi
                    </div>
            `;
            
            higherLinks.forEach(link => {
                modalHtml += `
                    <div class="higher-link-item" style="border-left-color: ${link.color};">
                        <div style="display:flex; align-items:center; gap:6px; margin-bottom:6px;">
                            <i class="fa ${LEVELS[link.level]?.icon || 'fa-sitemap'}" style="color: ${link.color};"></i>
                            <span style="font-size:11px; font-weight:600; color:${link.color};">${LEVELS[link.level]?.label || 'Level ' + link.level}</span>
                        </div>
                        <div style="font-size:13px; margin-left:6px;">${safe(link.nama)}</div>
                    </div>
                `;
            });
            
            modalHtml += `</div>`;
        }
        
        // Kinerja
        modalHtml += `
            <div class="modal-section">
                <div class="modal-label">
                    <i class="fa fa-tag"></i> Kinerja
                </div>
                <div class="modal-value">${safe(nodeData.nama)}</div>
            </div>
        `;
        
        // Indikator Kinerja
        if (indikatorList.length > 0) {
            modalHtml += `
                <div class="modal-section">
                    <div class="modal-label">
                        <i class="fa fa-list-check"></i> Indikator Kinerja
                    </div>
                    <ul class="indikator-list">
            `;
            
            indikatorList.forEach(ind => {
                modalHtml += `<li><i class="fa fa-circle" style="color:${levelColor}; font-size:8px;"></i> ${safe(ind)}</li>`;
            });
            
            modalHtml += `</ul></div>`;
        }
        
        // Pelaksana / Dinas dengan detail
        if (pelaksanaDetail && (pelaksanaDetail.nama || pelaksanaDetail.dinas)) {
            const pelaksanaNama = pelaksanaDetail.nama ? safe(pelaksanaDetail.nama) : 'Pelaksana belum diisi';
            modalHtml += `
                <div class="modal-section">
                    <div class="modal-label">
                        <i class="fa fa-users"></i> Pelaksana / Dinas
                    </div>
                    <div class="pelaksana-card">
                        <div class="pelaksana-avatar">
                            <i class="fa ${pelaksanaDetail.nama ? 'fa-user' : 'fa-building'}"></i>
                        </div>
                        <div class="pelaksana-info">
                            <h4>${pelaksanaNama}</h4>
                            ${pelaksanaDetail.nip ? `<p><i class="fa fa-id-card"></i> NIP: ${safe(pelaksanaDetail.nip)}</p>` : ''}
                            ${pelaksanaDetail.jabatan ? `<p><i class="fa fa-briefcase"></i> ${safe(pelaksanaDetail.jabatan)}</p>` : ''}
                            ${pelaksanaDetail.dinas ? `<p><i class="fa fa-building"></i> ${safe(pelaksanaDetail.dinas)}</p>` : ''}
                        </div>
                    </div>
                </div>
            `;
        } else if (nodeData.pelaksana && nodeData.pelaksana !== 'null' && nodeData.pelaksana !== '') {
            modalHtml += `
                <div class="modal-section">
                    <div class="modal-label">
                        <i class="fa fa-users"></i> Pelaksana / Urusan
                    </div>
                    <div class="modal-value">${safe(nodeData.pelaksana)}</div>
                </div>
            `;
        }
        
        // Inovasi Daerah
        if (inovasiList.length > 0 || outcomeInovasiList.length > 0 || outputInovasiList.length > 0) {
            modalHtml += `
                <div class="modal-section">
                    <div class="modal-label">
                        <i class="fa fa-lightbulb"></i> Inovasi Daerah
                    </div>
            `;
            
            if (inovasiList.length > 0) {
                modalHtml += `
                    <div class="inovasi-item">
                        <div class="label"><i class="fa fa-star" style="color:#eab308;"></i> Inovasi</div>
                        <div class="value">
                `;
                inovasiList.forEach(inv => {
                    modalHtml += `<div>• ${safe(inv)}</div>`;
                });
                modalHtml += `</div></div>`;
            }
            
            if (outcomeInovasiList.length > 0) {
                modalHtml += `
                    <div class="inovasi-item">
                        <div class="label"><i class="fa fa-chart-line" style="color:#3b82f6;"></i> Outcome Inovasi</div>
                        <div class="value">
                `;
                outcomeInovasiList.forEach(out => {
                    modalHtml += `<div>• ${safe(out)}</div>`;
                });
                modalHtml += `</div></div>`;
            }
            
            if (outputInovasiList.length > 0) {
                modalHtml += `
                    <div class="inovasi-item">
                        <div class="label"><i class="fa fa-check-circle" style="color:#10b981;"></i> Output Inovasi</div>
                        <div class="value">
                `;
                outputInovasiList.forEach(out => {
                    modalHtml += `<div>• ${safe(out)}</div>`;
                });
                modalHtml += `</div></div>`;
            }
            
            modalHtml += `</div>`;
        }
        
        // Crosscutting dengan Perangkat Daerah
        if (crosscuttingList.length > 0) {
            modalHtml += `
                <div class="modal-section">
                    <div class="modal-label">
                        <i class="fa fa-share-alt"></i> Crosscutting Dengan Perangkat Daerah
                    </div>
                    <div class="crosscutting-section">
                        <table class="crosscutting-table">
                            <thead>
                                <tr>
                                    <th>Perangkat Daerah</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
            `;
            
            crosscuttingList.forEach(cc => {
                let pdId = cc.pd;
                let pdName = pdId;
                
                if (pdMap && pdMap[pdId]) {
                    pdName = pdMap[pdId];
                } else {
                    let numericId = parseInt(pdId);
                    if (!isNaN(numericId) && pdMap && pdMap[numericId]) {
                        pdName = pdMap[numericId];
                    }
                }
                
                modalHtml += `
                    <tr>
                        <td><span class="pd-badge"><i class="fa fa-building" style="margin-right:4px;"></i> ${safe(pdName)}</span></td>
                        <td>${safe(cc.ket)}</span></td>
                    </tr>
                `;
            });
            
            modalHtml += `</tbody></table></div></div>`;
        } else {
            modalHtml += `
                <div class="modal-section">
                    <div class="modal-label">
                        <i class="fa fa-share-alt"></i> Crosscutting Dengan Perangkat Daerah
                    </div>
                    <div class="modal-value" style="color:#94a3b8; font-style:italic;">
                        Tidak ada data crosscutting
                    </div>
                </div>
            `;
        }
        
        // ID
        modalHtml += `
            <div class="id-footer">
                <span><i class="fa fa-hashtag"></i> ID: ${nodeData.id}</span>
                <span><i class="fa fa-layer-group"></i> Level ${level}</span>
            </div>
        `;
        
        modalBody.innerHTML = modalHtml;
        modalOverlay.style.display = 'flex';
    }

    // Helper function to calculate level counts for any data subtree
    function calculateSubtreeCounts(dataRoot) {
        const counts = { level1: 0, level2: 0, level3: 0, level4: 0 };
        function traverse(node) {
            if (!node) return;
            if (node.level && counts['level' + node.level] !== undefined) {
                counts['level' + node.level]++;
            }
            if (node.children && Array.isArray(node.children)) {
                node.children.forEach(traverse);
            }
        }
        if (dataRoot && dataRoot.children) {
            dataRoot.children.forEach(traverse);
        }
        return counts;
    }

    // Helper function to update the legend count badges
    function updateLegendCounts(counts) {
        document.querySelectorAll('.pk-legend .legend-item').forEach(item => {
            const text = item.textContent.toLowerCase();
            let key = '';
            if (text.includes('ultimate')) key = 'level1';
            else if (text.includes('intermediate')) key = 'level2';
            else if (text.includes('immediate')) key = 'level3';
            else if (text.includes('output')) key = 'level4';
            
            if (key && counts[key] !== undefined) {
                const countEl = item.querySelector('.legend-count');
                if (countEl) countEl.textContent = counts[key];
            }
        });
    }

    const selectUltimatePdEl = document.getElementById('select-ultimate-outcome-pd');

    // Cek data kosong
    if (!chartData || !chartData.children || chartData.children.length === 0) {
        document.getElementById('chart-svg').style.display = 'none';
        if (selectUltimatePdEl) {
            selectUltimatePdEl.innerHTML = '<option value="">-- Tidak Ada Data --</option>';
            selectUltimatePdEl.disabled = true;
        }
        
        let emptyHtml = `
            <div class="pk-empty">
                <i class="fa fa-diagram-project"></i>
                <p>Tidak ada data Pohon Kinerja untuk wilayah ini.</p>
        `;
        
        if (totalData.level1 > 0 || totalData.level2 > 0 || totalData.level3 > 0 || totalData.level4 > 0) {
            emptyHtml += `
                <div class="stats-card" style="margin-top:16px;">
                    <div class="stat-item">
                        <div class="stat-dot" style="background:var(--l1)"></div>
                        <span class="stat-value">${totalData.level1 || 0}</span>
                        <span class="stat-label">Ultimate</span>
                    </div>
                    <div class="stat-item">
                        <div class="stat-dot" style="background:var(--l2)"></div>
                        <span class="stat-value">${totalData.level2 || 0}</span>
                        <span class="stat-label">Intermediate</span>
                    </div>
                    <div class="stat-item">
                        <div class="stat-dot" style="background:var(--l3)"></div>
                        <span class="stat-value">${totalData.level3 || 0}</span>
                        <span class="stat-label">Immediate</span>
                    </div>
                    <div class="stat-item">
                        <div class="stat-dot" style="background:var(--l4)"></div>
                        <span class="stat-value">${totalData.level4 || 0}</span>
                        <span class="stat-label">Output</span>
                    </div>
                </div>
            `;
        } else {
            emptyHtml += `<p style="margin-top:8px;">Silahkan pilih wilayah terlebih dahulu.</p>`;
        }
        
        emptyHtml += `</div>`;
        container.insertAdjacentHTML('beforeend', emptyHtml);
        return;
    }

    // Populate dropdown Ultimate Outcome PD
    if (selectUltimatePdEl) {
        selectUltimatePdEl.innerHTML = '<option value="">-- Pilih Ultimate Outcome --</option>' +
                                      '<option value="all">-- Tampilkan Semua Ultimate Outcome --</option>';
        chartData.children.forEach((child, index) => {
            const opt = document.createElement('option');
            opt.value = child.id;
            opt.textContent = `[${index + 1}] ` + truncate(child.nama, 85);
            selectUltimatePdEl.appendChild(opt);
        });
    }

    // Node dimensions
    const NODE_WIDTH = 280;
    const NODE_HEIGHT = 120;
    const NODE_RADIUS = 16;
    const LEVEL_HEIGHT = 190;
    const HORIZONTAL_GAP = 48;
    const HORIZONTAL_SPACING = NODE_WIDTH + HORIZONTAL_GAP;
    const OUTPUT_LEVEL = 4;
    const OUTPUT_VERTICAL_GAP = 24;
    const OUTPUT_OFFSET_X = 22;

    let originalTransform = null;
    let currentScale = 1;
    let currentFitView = null;

    // Main render function for a given data tree
    function renderTreeForData(activeData) {
        const svg = d3.select('#chart-svg');
        svg.selectAll('*').remove();

        // Remove any existing empty prompts
        const existingPrompt = document.getElementById('empty-select-prompt-pd');
        if (existingPrompt) existingPrompt.remove();

        // If no children to render (prompt state)
        if (!activeData || !activeData.children || activeData.children.length === 0) {
            document.getElementById('chart-svg').style.display = 'none';
            if (zoomBadge) zoomBadge.style.display = 'none';
            
            const promptHtml = `
                <div class="pk-empty" id="empty-select-prompt-pd">
                    <div style="width:70px; height:70px; border-radius:50%; background:#eff6ff; display:flex; align-items:center; justify-content:center; margin-bottom:12px; border:2px dashed #3b82f6;">
                        <i class="fa fa-sitemap" style="font-size: 32px; color: #2563eb;"></i>
                    </div>
                    <h4 style="font-weight: 700; color: #1e293b; margin: 0 0 6px 0; font-size: 18px;">Pilih Ultimate Outcome</h4>
                    <p style="color: #64748b; font-size: 14px; max-width: 460px; text-align: center; line-height: 1.5; margin: 0;">
                        Silakan pilih <strong>Ultimate Outcome (Level 1)</strong> pada dropdown di bagian atas untuk menampilkan bagan pohon kinerja PD beserta seluruh rantai turunannya.
                    </p>
                </div>
            `;
            container.insertAdjacentHTML('beforeend', promptHtml);
            updateLegendCounts({ level1: 0, level2: 0, level3: 0, level4: 0 });
            return;
        }

        // Show SVG and zoom badge
        document.getElementById('chart-svg').style.display = 'block';
        if (zoomBadge) zoomBadge.style.display = 'block';

        // Update counts
        const activeCounts = calculateSubtreeCounts(activeData);
        updateLegendCounts(activeCounts);

        const W = container.clientWidth || 1200;
        const H = container.clientHeight || 700;
        svg.attr('width', W).attr('height', H);

        const root = d3.hierarchy(activeData, d => d.children);

        // Detach Output (Level 4) children before horizontal tree layout so Outputs stack vertically downwards
        const stackedParents = [];
        root.descendants().forEach(node => {
            if (node.children && node.children.length > 0) {
                const outputChildren = node.children.filter(c => Number(c.data.level) === OUTPUT_LEVEL);
                if (outputChildren.length > 0 && outputChildren.length === node.children.length) {
                    node._stackedOutputs = outputChildren;
                    node.children = null;
                    stackedParents.push(node);
                }
            }
        });

        // Calculate layout for upper levels (1..3)
        const treeLayout = d3.tree()
            .nodeSize([HORIZONTAL_SPACING, LEVEL_HEIGHT])
            .separation((a, b) => (a.parent === b.parent ? 1.08 : 1.18));

        treeLayout(root);

        const validLinks = root.links().filter(link => link.source.data.nama !== 'ROOT');

        const nodes = [];
        root.descendants().forEach(node => {
            if (node.data.nama !== 'ROOT') {
                node.displayX = node.x;
                node.displayY = (node.depth - 1) * LEVEL_HEIGHT + 60;
                nodes.push(node);
            }
        });

        // Position stacked Output children vertically beneath each parent Immediate Outcome
        stackedParents.forEach(parent => {
            const outputs = parent._stackedOutputs;
            parent.children = outputs;
            const stepY = NODE_HEIGHT + OUTPUT_VERTICAL_GAP;
            outputs.forEach((outNode, idx) => {
                outNode.displayX = outputs.length > 1 ? (parent.displayX + OUTPUT_OFFSET_X) : parent.displayX;
                outNode.displayY = parent.displayY + LEVEL_HEIGHT + idx * stepY;
                nodes.push(outNode);
            });
        });

        const zoom = d3.zoom()
            .scaleExtent([0.05, 3])
            .on('zoom', e => {
                g.attr('transform', e.transform);
                currentScale = e.transform.k;
                if (zoomBadge) zoomBadge.textContent = Math.round(currentScale * 100) + '%';
            });

        svg.call(zoom);
        const g = svg.append('g');

        const defs = svg.append('defs');

        const filter = defs.append('filter')
            .attr('id', 'shadow')
            .attr('x', '-20%')
            .attr('y', '-20%')
            .attr('width', '140%')
            .attr('height', '140%');

        filter.append('feDropShadow')
            .attr('dx', 0)
            .attr('dy', 4)
            .attr('stdDeviation', 6)
            .attr('flood-color', 'rgba(0,0,0,0.15)');

        Object.entries(LEVELS).forEach(([lv, cfg]) => {
            const grad = defs.append('linearGradient')
                .attr('id', `grad-${lv}`)
                .attr('x1', '0%')
                .attr('y1', '0%')
                .attr('x2', '100%')
                .attr('y2', '100%');
            
            grad.append('stop')
                .attr('offset', '0%')
                .attr('stop-color', cfg.fill);
            
            grad.append('stop')
                .attr('offset', '100%')
                .attr('stop-color', d3.color(cfg.fill).brighter(0.5));
        });

        // Draw links grouped by parent
        const parentGroups = new Map();
        validLinks.forEach(link => {
            if (!parentGroups.has(link.source)) {
                parentGroups.set(link.source, []);
            }
            parentGroups.get(link.source).push(link.target);
        });

        parentGroups.forEach((children, parent) => {
            const pX = parent.displayX;
            const pY = parent.displayY + NODE_HEIGHT;
            const firstChildLevel = children[0]?.data?.level;
            const strokeColor = LEVELS[firstChildLevel]?.fill || '#94a3b8';
            const midY = pY + (LEVEL_HEIGHT - NODE_HEIGHT) / 2;

            if (children.length === 1) {
                const cX = children[0].displayX;
                const cY = children[0].displayY;
                if (Math.abs(pX - cX) < 1) {
                    g.append('line')
                        .attr('x1', pX).attr('y1', pY)
                        .attr('x2', cX).attr('y2', cY)
                        .attr('stroke', strokeColor)
                        .attr('stroke-width', 2)
                        .attr('stroke-opacity', 0.4);
                } else {
                    g.append('path')
                        .attr('d', `M ${pX},${pY} V ${midY} H ${cX} V ${cY}`)
                        .attr('fill', 'none')
                        .attr('stroke', strokeColor)
                        .attr('stroke-width', 2)
                        .attr('stroke-opacity', 0.4);
                }
            } else {
                const childXs = children.map(c => c.displayX);
                const minX = Math.min(pX, ...childXs);
                const maxX = Math.max(pX, ...childXs);

                // Vertical stem from parent to midY
                g.append('line')
                    .attr('x1', pX).attr('y1', pY)
                    .attr('x2', pX).attr('y2', midY)
                    .attr('stroke', strokeColor)
                    .attr('stroke-width', 2)
                    .attr('stroke-opacity', 0.4);

                // Horizontal branch bar
                g.append('line')
                    .attr('x1', minX).attr('y1', midY)
                    .attr('x2', maxX).attr('y2', midY)
                    .attr('stroke', strokeColor)
                    .attr('stroke-width', 2)
                    .attr('stroke-opacity', 0.4);

                // Vertical drop to each child
                children.forEach(child => {
                    const cX = child.displayX;
                    const cY = child.displayY;
                    const childColor = LEVELS[child.data.level]?.fill || strokeColor;
                    g.append('line')
                        .attr('x1', cX).attr('y1', midY)
                        .attr('x2', cX).attr('y2', cY)
                        .attr('stroke', childColor)
                        .attr('stroke-width', 2)
                        .attr('stroke-opacity', 0.4);
                });
            }
        });

        // Draw vertical-stack connectors for Output (Level 4) nodes
        stackedParents.forEach(parent => {
            const outputs = parent._stackedOutputs;
            if (!outputs || outputs.length === 0) return;

            const pX = parent.displayX;
            const pY = parent.displayY + NODE_HEIGHT;
            const strokeColor = LEVELS[OUTPUT_LEVEL]?.fill || '#6d28d9';

            if (outputs.length === 1) {
                const child = outputs[0];
                g.append('line')
                    .attr('x1', pX).attr('y1', pY)
                    .attr('x2', child.displayX).attr('y2', child.displayY)
                    .attr('stroke', strokeColor)
                    .attr('stroke-width', 2)
                    .attr('stroke-opacity', 0.4);
            } else {
                const spineX = pX - NODE_WIDTH / 2 + 4;
                const midY = pY + 24;
                const lastOut = outputs[outputs.length - 1];
                const lastMidY = lastOut.displayY + NODE_HEIGHT / 2;

                // Vertical stem from parent -> horizontal step left to spineX -> vertical spine down
                g.append('path')
                    .attr('d', `M ${pX},${pY} V ${midY} H ${spineX} V ${lastMidY}`)
                    .attr('fill', 'none')
                    .attr('stroke', strokeColor)
                    .attr('stroke-width', 2)
                    .attr('stroke-opacity', 0.4);

                // Horizontal tick from spine to left edge of each Output card
                outputs.forEach(outNode => {
                    const oMidY = outNode.displayY + NODE_HEIGHT / 2;
                    const oLeftX = outNode.displayX - NODE_WIDTH / 2;
                    g.append('line')
                        .attr('x1', spineX).attr('y1', oMidY)
                        .attr('x2', oLeftX).attr('y2', oMidY)
                        .attr('stroke', strokeColor)
                        .attr('stroke-width', 2)
                        .attr('stroke-opacity', 0.4);
                });
            }
        });

        // Draw nodes
        const node = g.selectAll('.node')
            .data(nodes)
            .join('g')
            .attr('class', 'node')
            .attr('transform', d => `translate(${d.displayX - NODE_WIDTH/2}, ${d.displayY})`)
            .style('cursor', 'pointer');

        node.append('rect')
            .attr('width', NODE_WIDTH)
            .attr('height', NODE_HEIGHT)
            .attr('rx', NODE_RADIUS)
            .attr('ry', NODE_RADIUS)
            .attr('fill', '#ffffff')
            .attr('stroke', d => LEVELS[d.data.level]?.fill || '#94a3b8')
            .attr('stroke-width', 2)
            .attr('filter', 'url(#shadow)');

        node.append('rect')
            .attr('width', NODE_WIDTH)
            .attr('height', 32)
            .attr('rx', NODE_RADIUS)
            .attr('ry', NODE_RADIUS)
            .attr('fill', d => `url(#grad-${d.data.level})`);

        node.append('text')
            .attr('x', NODE_WIDTH / 2)
            .attr('y', 20)
            .attr('text-anchor', 'middle')
            .attr('fill', '#ffffff')
            .attr('font-size', '10px')
            .attr('font-weight', '700')
            .attr('letter-spacing', '1px')
            .attr('text-transform', 'uppercase')
            .text(d => LEVELS[d.data.level]?.label || '');

        node.append('circle')
            .attr('cx', 25)
            .attr('cy', 16)
            .attr('r', 10)
            .attr('fill', d => LEVELS[d.data.level]?.badge || '#94a3b8')
            .attr('stroke', '#ffffff')
            .attr('stroke-width', 2);

        node.append('text')
            .attr('x', 25)
            .attr('y', 20)
            .attr('text-anchor', 'middle')
            .attr('fill', '#ffffff')
            .attr('font-size', '10px')
            .attr('font-weight', '800')
            .text(d => d.data.level);

        node.each(function(d) {
            const el = d3.select(this);
            const words = d.data.nama.split(' ');
            const maxWidth = NODE_WIDTH - 40;
            const lineHeight = 18;
            const startY = 45;
            const maxLines = 4;

            let lines = [];
            let currentLine = '';
            
            const temp = document.createElementNS('http://www.w3.org/2000/svg', 'text');
            temp.setAttribute('font-size', '12');
            temp.setAttribute('font-family', 'Segoe UI, system-ui, sans-serif');
            svg.node().appendChild(temp);

            words.forEach(word => {
                const testLine = currentLine ? currentLine + ' ' + word : word;
                temp.textContent = testLine;
                
                if (temp.getComputedTextLength() > maxWidth && currentLine) {
                    lines.push(currentLine);
                    currentLine = word;
                } else {
                    currentLine = testLine;
                }
            });
            
            if (currentLine) lines.push(currentLine);
            svg.node().removeChild(temp);

            if (lines.length > maxLines) {
                lines = lines.slice(0, maxLines);
                lines[lines.length-1] = lines[lines.length-1].substring(0, 25) + '...';
            }

            const totalHeight = lines.length * lineHeight;
            const yStart = startY + (NODE_HEIGHT - 32 - totalHeight) / 2;

            lines.forEach((line, i) => {
                el.append('text')
                    .attr('x', NODE_WIDTH / 2)
                    .attr('y', yStart + i * lineHeight)
                    .attr('text-anchor', 'middle')
                    .attr('fill', '#1e293b')
                    .attr('font-size', i === 0 ? '13px' : '12px')
                    .attr('font-weight', i === 0 ? '600' : '400')
                    .text(line);
            });

            el.append('text')
                .attr('x', NODE_WIDTH - 15)
                .attr('y', NODE_HEIGHT - 10)
                .attr('text-anchor', 'end')
                .attr('fill', '#94a3b8')
                .attr('font-size', '8px')
                .attr('font-weight', '500')
                .text(d.data.id.split('_')[1] || '');
        });

        node.on('click', function(event, d) {
            event.stopPropagation();
            showNodeDetails(d.data, d.data.level, d);
        });

        function fitView() {
            if (nodes.length === 0) return;

            let minX = Infinity, minY = Infinity, maxX = -Infinity, maxY = -Infinity;
            
            nodes.forEach(node => {
                minX = Math.min(minX, node.displayX - NODE_WIDTH/2);
                minY = Math.min(minY, node.displayY);
                maxX = Math.max(maxX, node.displayX + NODE_WIDTH/2);
                maxY = Math.max(maxY, node.displayY + NODE_HEIGHT);
            });
            
            const bounds = {
                x: minX,
                y: minY,
                width: Math.max(maxX - minX, 1),
                height: Math.max(maxY - minY, 1)
            };
            
            const W2 = container.clientWidth || 1200;
            const H2 = container.clientHeight || 700;
            const pad = 60;
            
            const scale = Math.min(
                (W2 - pad * 2) / bounds.width, 
                (H2 - pad * 2) / bounds.height, 
                1.2
            );
            
            const clampedScale = Math.max(0.08, Math.min(scale, 1.2));
            
            const tx = W2 / 2 - (bounds.x + bounds.width / 2) * clampedScale;
            const ty = Math.max(20, (H2 - bounds.height * clampedScale) / 2) - bounds.y * clampedScale;
            
            const transform = d3.zoomIdentity.translate(tx, ty).scale(clampedScale);
            originalTransform = transform;
            
            svg.transition().duration(400).call(zoom.transform, transform);
        }

        currentFitView = fitView;
        setTimeout(fitView, 120);
    }

    // Event listener for dropdown selection
    if (selectUltimatePdEl) {
        selectUltimatePdEl.addEventListener('change', function() {
            const selectedId = this.value;
            if (!selectedId) {
                renderTreeForData({ nama: 'ROOT', children: [] });
            } else if (selectedId === 'all') {
                renderTreeForData(chartData);
            } else {
                const foundChild = chartData.children.find(c => String(c.id) === String(selectedId));
                if (foundChild) {
                    renderTreeForData({ nama: 'ROOT', children: [foundChild] });
                } else {
                    renderTreeForData({ nama: 'ROOT', children: [] });
                }
            }
        });
    }

    // Zoom and pan button handlers
    document.getElementById('zoomIn').addEventListener('click', () => {
        const svg = d3.select('#chart-svg');
        svg.transition().duration(300).call(d3.zoom().scaleBy, 1.3);
    });

    document.getElementById('zoomOut').addEventListener('click', () => {
        const svg = d3.select('#chart-svg');
        svg.transition().duration(300).call(d3.zoom().scaleBy, 1 / 1.3);
    });

    document.getElementById('btnReset').addEventListener('click', () => {
        if (originalTransform) {
            d3.select('#chart-svg').transition().duration(400).call(d3.zoom().transform, originalTransform);
        } else if (currentFitView) {
            currentFitView();
        }
    });

    window.addEventListener('resize', () => {
        const svg = d3.select('#chart-svg');
        const newW = container.clientWidth;
        const newH = container.clientHeight;
        svg.attr('width', newW).attr('height', newH);
        if (currentFitView) currentFitView();
    });

    // Initial render: empty prompt by default so nodes are not immediately dumped
    renderTreeForData({ nama: 'ROOT', children: [] });

})();
</script>
</body>
</html>