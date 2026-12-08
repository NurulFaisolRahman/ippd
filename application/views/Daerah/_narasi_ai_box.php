<?php
$narasiBab       = isset($narasi_bab) ? (string)$narasi_bab : '1';
$narasiTabel     = isset($narasi_tabel) ? (string)$narasi_tabel : '1.1';
$narasiTitle     = isset($narasi_title) ? (string)$narasi_title : ('Narasi & Analisis Data Bagian ' . $narasiTabel);
$narasiSubtitle  = isset($narasi_subtitle) ? (string)$narasi_subtitle : 'Lengkapi poin Apa, Mengapa, dan Bagaimana secara manual untuk menghasilkan narasi paragraf resmi LKPJ.';
$narasiTahun     = isset($narasi_tahun) ? (int)$narasi_tahun : (isset($TahunAktif) ? (int)$TahunAktif : (int)date('Y'));
$narasiInstId    = isset($narasi_instansi_id) ? (int)$narasi_instansi_id : 0;
$narasiRow       = isset($narasi_data) && is_array($narasi_data) ? $narasi_data : [];
$valNarasi       = isset($narasiRow['narasi']) ? (string)$narasiRow['narasi'] : (isset($narasi_text) ? (string)$narasi_text : '');
$valApa          = isset($narasiRow['input_apa']) ? (string)$narasiRow['input_apa'] : '';
$valMengapa      = isset($narasiRow['input_mengapa']) ? (string)$narasiRow['input_mengapa'] : '';
$valBagaimana    = isset($narasiRow['input_bagaimana']) ? (string)$narasiRow['input_bagaimana'] : '';
$valSumber       = isset($narasiRow['sumber_data']) ? (string)$narasiRow['sumber_data'] : '';
$narasiCanCrud   = isset($narasi_can_crud) ? (bool)$narasi_can_crud : !empty($CanCrud);
$narasiReadOnly  = isset($narasi_is_readonly) ? (bool)$narasi_is_readonly : !empty($IsReadOnly);
$narasiShowPills = isset($narasi_show_mode_pills) ? (bool)$narasi_show_mode_pills : true;
$syncTahunSel    = isset($narasi_sync_tahun_selector) ? (string)$narasi_sync_tahun_selector : '';
$syncInstSel     = isset($narasi_sync_instansi_selector) ? (string)$narasi_sync_instansi_selector : '';

$lblApa       = isset($narasi_labels['apa']) ? $narasi_labels['apa'] : 'Definisi indikator / pokok bahasan & gambaran capaian';
$lblMengapa   = isset($narasi_labels['mengapa']) ? $narasi_labels['mengapa'] : 'Alasan terjadi kenaikan/penurunan capaian atau kondisi tersebut';
$lblBagaimana = isset($narasi_labels['bagaimana']) ? $narasi_labels['bagaimana'] : 'Cara pencapaian indikator / strategi & langkah penyelesaian';

$isReadyOnLoad = (trim($valApa) !== '' && trim($valMengapa) !== '' && trim($valBagaimana) !== '');
?>
<style>
.elkpj-narasi-card {
  background: #ffffff;
  border-radius: 10px;
  border: 1px solid #d1fae5;
  box-shadow: 0 4px 16px rgba(15, 23, 42, 0.05);
  margin-top: 24px;
  margin-bottom: 24px;
  overflow: hidden;
  font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
}
.elkpj-narasi-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  flex-wrap: wrap;
  gap: 12px;
  padding: 16px 20px;
  background: linear-gradient(135deg, #ecfdf5 0%, #f0fdfa 100%);
  border-bottom: 1px solid #d1fae5;
}
.elkpj-narasi-title-wrap {
  display: flex;
  align-items: center;
  gap: 12px;
}
.elkpj-narasi-icon {
  width: 42px;
  height: 42px;
  border-radius: 10px;
  background: linear-gradient(135deg, #00c292 0%, #008f6b 100%);
  display: flex;
  align-items: center;
  justify-content: center;
  color: #ffffff;
  font-size: 18px;
  flex-shrink: 0;
  box-shadow: 0 2px 8px rgba(0, 194, 146, 0.25);
}
.elkpj-narasi-header h4 {
  margin: 0;
  font-size: 16px;
  font-weight: 700;
  color: #065f46;
}
.elkpj-narasi-header p {
  margin: 3px 0 0;
  font-size: 12.5px;
  color: #047857;
}
.elkpj-guide-banner {
  background: #fffbeb;
  border-bottom: 1px solid #fde68a;
  padding: 12px 20px;
  display: flex;
  align-items: flex-start;
  gap: 10px;
  font-size: 12.5px;
  color: #78350f;
  line-height: 1.55;
}
.elkpj-guide-banner i {
  color: #d97706;
  font-size: 15px;
  margin-top: 2px;
  flex-shrink: 0;
}
.elkpj-guide-rules {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
  margin-top: 6px;
}
.elkpj-guide-chip {
  display: inline-flex;
  align-items: center;
  gap: 5px;
  background: #fef3c7;
  border: 1px solid #fcd34d;
  color: #92400e;
  padding: 2px 9px;
  border-radius: 999px;
  font-size: 11px;
  font-weight: 600;
}
.elkpj-structured-grid {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 14px;
  padding: 18px 20px 10px;
  background: #f8fafc;
}
@media (max-width: 992px) {
  .elkpj-structured-grid {
    grid-template-columns: 1fr;
  }
}
.elkpj-input-card {
  background: #ffffff;
  border: 1px solid #cbd5e1;
  border-radius: 8px;
  padding: 12px;
  display: flex;
  flex-direction: column;
  gap: 6px;
  transition: border-color 0.2s ease, box-shadow 0.2s ease;
}
.elkpj-input-card:focus-within {
  border-color: #00c292;
  box-shadow: 0 0 0 3px rgba(0, 194, 146, 0.12);
}
.elkpj-input-card label {
  margin: 0;
  font-size: 13px;
  font-weight: 700;
  color: #0f172a;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 6px;
}
.elkpj-input-tag {
  display: inline-flex;
  align-items: center;
  gap: 4px;
  background: #e0f2fe;
  color: #0369a1;
  padding: 2px 8px;
  border-radius: 4px;
  font-size: 11px;
  font-weight: 700;
}
.elkpj-input-hint {
  font-size: 11.5px;
  color: #64748b;
  line-height: 1.4;
}
.elkpj-structured-textarea {
  width: 100%;
  border: 1px solid #e2e8f0;
  border-radius: 6px;
  padding: 9px 11px;
  font-size: 13px;
  color: #1e293b;
  resize: vertical;
  min-height: 92px;
  line-height: 1.5;
  outline: none;
  background: #ffffff;
}
.elkpj-structured-textarea:focus {
  border-color: #00c292;
}
.elkpj-action-bar {
  padding: 10px 20px 14px;
  background: #f8fafc;
  border-bottom: 1px solid #e2e8f0;
  display: flex;
  align-items: center;
  flex-wrap: wrap;
  gap: 12px;
  justify-content: flex-end;
}
.elkpj-gen-action-area {
  display: flex;
  align-items: center;
  gap: 10px;
}
.elkpj-ready-hint {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  font-size: 12px;
  font-weight: 600;
  color: #b45309;
  background: #fef3c7;
  border: 1px dashed #f59e0b;
  padding: 7px 13px;
  border-radius: 8px;
}
.elkpj-btn-generate {
  background: linear-gradient(135deg, #00c292 0%, #009688 100%);
  border: none;
  color: #ffffff;
  padding: 9px 18px;
  border-radius: 8px;
  font-size: 13px;
  font-weight: 700;
  cursor: pointer;
  display: inline-flex;
  align-items: center;
  gap: 8px;
  box-shadow: 0 3px 10px rgba(0, 194, 146, 0.25);
  transition: transform 0.15s ease, box-shadow 0.15s ease;
}
.elkpj-btn-generate:hover {
  transform: translateY(-1px);
  box-shadow: 0 5px 14px rgba(0, 194, 146, 0.35);
}
.elkpj-btn-generate:disabled {
  opacity: 0.7;
  cursor: wait;
}
.elkpj-output-textarea {
  width: 100%;
  border: 1px solid #cbd5e1;
  border-radius: 8px;
  padding: 13px 15px;
  font-size: 13.5px;
  line-height: 1.68;
  color: #0f172a;
  resize: vertical;
  min-height: 170px;
  outline: none;
  background: #ffffff;
}
.elkpj-output-textarea:focus {
  border-color: #00c292;
  box-shadow: 0 0 0 3px rgba(0, 194, 146, 0.12);
}
</style>

<div class="elkpj-narasi-card no-print" id="elkpjNarasiBox">
  <div class="elkpj-narasi-header">
    <div class="elkpj-narasi-title-wrap">
      <div class="elkpj-narasi-icon">
        <i class="fa fa-magic"></i>
      </div>
      <div>
        <h4><?= htmlspecialchars($narasiTitle) ?></h4>
        <p><?= htmlspecialchars($narasiSubtitle) ?></p>
      </div>
    </div>
    <div style="font-size: 12px; font-weight: 600; color: #065f46; background: #ffffff; border: 1px solid #a7f3d0; padding: 5px 12px; border-radius: 999px;">
      <i class="fa fa-calendar"></i> Tahun: <span id="elkpjNarasiTahunBadge"><?= (int)$narasiTahun ?></span>
    </div>
  </div>

  <!-- Instruksi Gaya Penulisan Bahasa Kepala Daerah / Bupati -->
  <div class="elkpj-guide-banner">
    <i class="fa fa-bullhorn"></i>
    <div>
      <div>
        <strong>Panduan Penulisan Narasi:</strong> Susun penjelasan menggunakan <strong>bahasa Pak Bupati / Kepala Daerah</strong>
        (<u>perangkat daerah berperan sebagai Kepala Daerah: bersifat formal, resmi, terstruktur, dan lugas</u>) yang minimal mencakup unsur <strong>Apa</strong>, <strong>Mengapa</strong>, dan <strong>Bagaimana</strong>.
      </div>
      <div class="elkpj-guide-rules">
        <span class="elkpj-guide-chip"><i class="fa fa-check"></i> Penulisan kalimat/narasi tidak copy-paste tahun kemarin</span>
        <span class="elkpj-guide-chip"><i class="fa fa-file-text-o"></i> Disusun komprehensif dan sesuai data pada isian manual Apa, Mengapa &amp; Bagaimana</span>
      </div>
    </div>
  </div>

  <!-- Form Pengisian Manual Apa, Mengapa, Bagaimana -->
  <div class="elkpj-structured-grid">
    <div class="elkpj-input-card">
      <label for="narasiInputApa">
        <span>1. Apa <span style="color:#dc2626;">*</span></span>
        <span class="elkpj-input-tag">Definisi / Pokok Data</span>
      </label>
      <div class="elkpj-input-hint"><?= htmlspecialchars($lblApa) ?></div>
      <textarea id="narasiInputApa" class="elkpj-structured-textarea" placeholder="Tuliskan definisi indikator atau pokok bahasan serta gambaran capaian secara manual..." oninput="checkNarasiReady()" <?= (!$narasiCanCrud && $narasiReadOnly) ? 'readonly' : '' ?>><?= htmlspecialchars($valApa) ?></textarea>
    </div>

    <div class="elkpj-input-card">
      <label for="narasiInputMengapa">
        <span>2. Mengapa <span style="color:#dc2626;">*</span></span>
        <span class="elkpj-input-tag">Kenaikan / Penurunan</span>
      </label>
      <div class="elkpj-input-hint"><?= htmlspecialchars($lblMengapa) ?></div>
      <textarea id="narasiInputMengapa" class="elkpj-structured-textarea" placeholder="Jelaskan alasan terjadinya kenaikan/penurunan capaian atau faktor penyebab secara manual..." oninput="checkNarasiReady()" <?= (!$narasiCanCrud && $narasiReadOnly) ? 'readonly' : '' ?>><?= htmlspecialchars($valMengapa) ?></textarea>
    </div>

    <div class="elkpj-input-card">
      <label for="narasiInputBagaimana">
        <span>3. Bagaimana <span style="color:#dc2626;">*</span></span>
        <span class="elkpj-input-tag">Cara Pencapaian</span>
      </label>
      <div class="elkpj-input-hint"><?= htmlspecialchars($lblBagaimana) ?></div>
      <textarea id="narasiInputBagaimana" class="elkpj-structured-textarea" placeholder="Jelaskan cara pencapaian indikator, strategi, program, atau langkah penyelesaian secara manual..." oninput="checkNarasiReady()" <?= (!$narasiCanCrud && $narasiReadOnly) ? 'readonly' : '' ?>><?= htmlspecialchars($valBagaimana) ?></textarea>
    </div>
  </div>

  <!-- Bar Tombol Generate AI (Muncul setelah Apa, Mengapa, Bagaimana terisi) -->
  <div class="elkpj-action-bar">
    <div class="elkpj-gen-action-area">
      <span id="narasiReadyHint" class="elkpj-ready-hint" style="display: <?= $isReadyOnLoad ? 'none' : 'inline-flex' ?>;">
        <i class="fa fa-lock"></i>
        <span>Isi manual Apa, Mengapa &amp; Bagaimana untuk memunculkan tombol Generate AI</span>
      </span>

      <button type="button" id="btnGenerateAI" onclick="generateNarasiAI('<?= htmlspecialchars($narasiBab, ENT_QUOTES, 'UTF-8') ?>', '<?= htmlspecialchars($narasiTabel, ENT_QUOTES, 'UTF-8') ?>')" class="elkpj-btn-generate" style="display: <?= $isReadyOnLoad ? 'inline-flex' : 'none' ?>;">
        <i class="fa fa-magic"></i> <span>Generate Narasi AI</span>
      </button>
    </div>
  </div>

  <div style="padding: 18px 20px;">
    <div id="aiLoadingIndicator" style="display: none; padding: 16px; background: #f8fafc; border: 1px dashed #00c292; border-radius: 8px; margin-bottom: 14px; text-align: center;">
      <div style="display: inline-flex; align-items: center; gap: 10px; color: #065f46; font-weight: 600; font-size: 13.5px;">
        <i class="fa fa-circle-o-notch fa-spin fa-lg"></i>
        <span>Menyusun paragraf narasi resmi bergaya Bahasa Kepala Daerah... Harap tunggu sejenak.</span>
      </div>
    </div>

    <label for="narasiTabelAktif" style="display: block; font-size: 12.5px; font-weight: 700; color: #334155; margin-bottom: 6px;">
      Hasil Paragraf Narasi Resmi LKPJ (Dapat disunting sebelum disimpan):
    </label>
    <textarea id="narasiTabelAktif" class="elkpj-output-textarea narasi-textarea" rows="7" placeholder="Paragraf narasi resmi hasil Generate AI (menggunakan bahasa Kepala Daerah/Bupati, komprehensif mencakup Apa, Mengapa, dan Bagaimana) akan tampil di sini..."><?= htmlspecialchars($valNarasi) ?></textarea>

    <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 14px; flex-wrap: wrap; gap: 10px;">
      <div style="font-size: 12px; color: #64748b; display: flex; align-items: center; gap: 6px;">
        <i class="fa fa-info-circle" style="color: #00c292;"></i>
        <span>Periksa kesesuaian data dan kalimat paragraf sebelum menyimpan ke dokumen LKPJ.</span>
      </div>
      <div style="display: flex; gap: 8px; align-items: center;">
        <button type="button" onclick="copyNarasiToClipboard()" class="btn btn-default btn-sm" style="background: #f1f5f9; border: 1px solid #cbd5e1; color: #334155; font-weight: 600; border-radius: 6px; padding: 6px 14px; display: inline-flex; align-items: center; gap: 6px; cursor: pointer;">
          <i class="fa fa-copy"></i> Salin Teks
        </button>
        <?php if ($narasiCanCrud): ?>
        <button type="button" id="btnSimpanNarasi" onclick="simpanNarasi('<?= htmlspecialchars($narasiBab, ENT_QUOTES, 'UTF-8') ?>', '<?= htmlspecialchars($narasiTabel, ENT_QUOTES, 'UTF-8') ?>')" class="btn btn-success btn-sm" style="background: #00c292; border: 1px solid #00a87e; color: #fff; font-weight: 600; border-radius: 6px; padding: 6px 18px; display: inline-flex; align-items: center; gap: 6px; box-shadow: 0 2px 6px rgba(0, 194, 146, 0.2); cursor: pointer;">
          <i class="fa fa-save"></i> Simpan Narasi
        </button>
        <?php elseif ($narasiReadOnly): ?>
        <button type="button" disabled title="Akun hanya memiliki akses melihat data (Read-Only)" class="btn btn-default btn-sm" style="background: #f1f5f9; border: 1px solid #cbd5e1; color: #64748b; font-weight: 600; border-radius: 6px; padding: 6px 18px; display: inline-flex; align-items: center; gap: 6px; cursor: not-allowed;">
          <i class="fa fa-eye"></i> Simpan Narasi (Read-Only)
        </button>
        <?php else: ?>
        <button type="button" disabled title="Silakan login terlebih dahulu untuk menyimpan narasi" class="btn btn-default btn-sm" style="background: #e2e8f0; border: 1px solid #cbd5e1; color: #94a3b8; font-weight: 600; border-radius: 6px; padding: 6px 18px; display: inline-flex; align-items: center; gap: 6px; cursor: not-allowed;">
          <i class="fa fa-lock"></i> Simpan Narasi (Login Diperlukan)
        </button>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<script>
(function(){
  var ELKPJ_BASE_URL = "<?= base_url() ?>";
  var ELKPJ_BAB = "<?= htmlspecialchars($narasiBab, ENT_QUOTES, 'UTF-8') ?>";
  var ELKPJ_TABEL = "<?= htmlspecialchars($narasiTabel, ENT_QUOTES, 'UTF-8') ?>";
  var ELKPJ_DEFAULT_TAHUN = <?= (int)$narasiTahun ?>;
  var ELKPJ_DEFAULT_INST_ID = <?= (int)$narasiInstId ?>;
  var ELKPJ_SYNC_TAHUN_SEL = "<?= htmlspecialchars($syncTahunSel, ENT_QUOTES, 'UTF-8') ?>";
  var ELKPJ_SYNC_INST_SEL = "<?= htmlspecialchars($syncInstSel, ENT_QUOTES, 'UTF-8') ?>";

  function notifyNarasi(icon, title, text) {
    if (typeof Swal !== 'undefined') {
      Swal.fire({
        icon: icon,
        title: title,
        text: text,
        timer: icon === 'success' ? 2600 : undefined,
        showConfirmButton: icon !== 'success',
        confirmButtonColor: '#00c292'
      });
    } else if (typeof showToast === 'function') {
      showToast(title + (text ? ': ' + text : ''), icon === 'error' || icon === 'warning');
    } else {
      alert(title + (text ? '\n' + text : ''));
    }
  }

  function getActiveTahun() {
    if (ELKPJ_SYNC_TAHUN_SEL) {
      var el = document.querySelector(ELKPJ_SYNC_TAHUN_SEL);
      if (el && el.value) return el.value;
    }
    if (typeof CURRENT_TAHUN !== 'undefined' && CURRENT_TAHUN) return CURRENT_TAHUN;
    return ELKPJ_DEFAULT_TAHUN;
  }

  function getActiveInstansiId() {
    if (ELKPJ_SYNC_INST_SEL) {
      var el = document.querySelector(ELKPJ_SYNC_INST_SEL);
      if (el && el.value !== undefined && el.value !== '') return el.value;
    }
    return ELKPJ_DEFAULT_INST_ID;
  }

  window.checkNarasiReady = function() {
    var apa = (document.getElementById('narasiInputApa')?.value || '').trim();
    var mengapa = (document.getElementById('narasiInputMengapa')?.value || '').trim();
    var bagaimana = (document.getElementById('narasiInputBagaimana')?.value || '').trim();
    var ready = (apa.length > 0 && mengapa.length > 0 && bagaimana.length > 0);

    var btn = document.getElementById('btnGenerateAI');
    var hint = document.getElementById('narasiReadyHint');
    if (btn) btn.style.display = ready ? 'inline-flex' : 'none';
    if (hint) hint.style.display = ready ? 'none' : 'inline-flex';
    return ready;
  };

  window.generateNarasiAI = function(bab, tabel) {
    var btn = document.getElementById('btnGenerateAI');
    var loader = document.getElementById('aiLoadingIndicator');
    var textarea = document.getElementById('narasiTabelAktif');
    if (!btn || !textarea) return;

    var apa = (document.getElementById('narasiInputApa')?.value || '').trim();
    var mengapa = (document.getElementById('narasiInputMengapa')?.value || '').trim();
    var bagaimana = (document.getElementById('narasiInputBagaimana')?.value || '').trim();

    if (!apa || !mengapa || !bagaimana) {
      notifyNarasi('warning', 'Lengkapi Masukan Manual', 'Mohon isi poin Apa, Mengapa, dan Bagaimana secara manual terlebih dahulu.');
      return;
    }

    var originalBtnHtml = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> <span>Menyusun Narasi...</span>';
    if (loader) loader.style.display = 'block';

    var formData = new FormData();
    formData.append('bab', bab || ELKPJ_BAB);
    formData.append('tabel', tabel || ELKPJ_TABEL);
    formData.append('tahun', getActiveTahun());
    formData.append('instansi_id', getActiveInstansiId());
    formData.append('apa', apa);
    formData.append('mengapa', mengapa);
    formData.append('bagaimana', bagaimana);

    fetch(ELKPJ_BASE_URL + 'Instansi/generate_narasi_ai', {
      method: 'POST',
      body: formData,
      headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(function(res){ return res.json(); })
    .then(function(data){
      btn.disabled = false;
      btn.innerHTML = originalBtnHtml;
      if (loader) loader.style.display = 'none';

      if (data.status === 'success') {
        textarea.value = data.narasi;
        notifyNarasi('success', 'Narasi Berhasil Disusun!', 'Paragraf narasi resmi telah di-generate sesuai gaya Bahasa Kepala Daerah. Silakan tinjau lalu klik Simpan Narasi.');
      } else {
        notifyNarasi('error', 'Gagal Menyusun Narasi', data.message || 'Terjadi kesalahan saat memproses narasi AI.');
      }
    })
    .catch(function(){
      btn.disabled = false;
      btn.innerHTML = originalBtnHtml;
      if (loader) loader.style.display = 'none';
      notifyNarasi('error', 'Kesalahan Sistem', 'Tidak dapat terhubung ke server. Silakan periksa koneksi jaringan Anda.');
    });
  };

  window.simpanNarasi = function(bab, tabel) {
    var btn = document.getElementById('btnSimpanNarasi');
    var textarea = document.getElementById('narasiTabelAktif');
    if (!textarea) return;

    var narasiVal = textarea.value.trim();
    if (!narasiVal) {
      notifyNarasi('warning', 'Narasi Kosong', 'Silakan generate atau ketikkan narasi terlebih dahulu sebelum menyimpan.');
      return;
    }

    var originalBtnHtml = btn ? btn.innerHTML : '';
    if (btn) {
      btn.disabled = true;
      btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Menyimpan...';
    }

    var formData = new FormData();
    formData.append('bab', bab || ELKPJ_BAB);
    formData.append('tabel', tabel || ELKPJ_TABEL);
    formData.append('tahun', getActiveTahun());
    formData.append('instansi_id', getActiveInstansiId());
    formData.append('narasi', narasiVal);
    formData.append('apa', (document.getElementById('narasiInputApa')?.value || '').trim());
    formData.append('mengapa', (document.getElementById('narasiInputMengapa')?.value || '').trim());
    formData.append('bagaimana', (document.getElementById('narasiInputBagaimana')?.value || '').trim());

    fetch(ELKPJ_BASE_URL + 'Instansi/simpan_narasi', {
      method: 'POST',
      body: formData,
      headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(function(res){ return res.json(); })
    .then(function(data){
      if (btn) {
        btn.disabled = false;
        btn.innerHTML = originalBtnHtml;
      }
      if (data.status === 'success') {
        notifyNarasi('success', 'Tersimpan!', data.message || 'Narasi berhasil disimpan.');
      } else {
        notifyNarasi('error', 'Gagal Menyimpan', data.message || 'Terjadi kesalahan saat menyimpan narasi.');
      }
    })
    .catch(function(){
      if (btn) {
        btn.disabled = false;
        btn.innerHTML = originalBtnHtml;
      }
      notifyNarasi('error', 'Kesalahan Sistem', 'Gagal mengirim data ke server.');
    });
  };

  window.copyNarasiToClipboard = function() {
    var textarea = document.getElementById('narasiTabelAktif');
    if (!textarea || !textarea.value.trim()) {
      notifyNarasi('info', 'Teks Kosong', 'Belum ada narasi yang dapat disalin.');
      return;
    }
    if (navigator.clipboard && navigator.clipboard.writeText) {
      navigator.clipboard.writeText(textarea.value).then(function(){
        notifyNarasi('success', 'Berhasil Disalin!', 'Teks narasi telah disalin ke papan klip.');
      }).catch(function(){
        textarea.select();
        document.execCommand('copy');
        notifyNarasi('success', 'Berhasil Disalin!', 'Teks narasi telah disalin ke papan klip.');
      });
    } else {
      textarea.select();
      document.execCommand('copy');
      notifyNarasi('success', 'Berhasil Disalin!', 'Teks narasi telah disalin ke papan klip.');
    }
  };

  window.reloadElkpjNarasiBox = function() {
    var badge = document.getElementById('elkpjNarasiTahunBadge');
    if (badge) badge.textContent = getActiveTahun();

    var fd = new FormData();
    fd.append('bab', ELKPJ_BAB);
    fd.append('tabel', ELKPJ_TABEL);
    fd.append('tahun', getActiveTahun());
    fd.append('instansi_id', getActiveInstansiId());

    fetch(ELKPJ_BASE_URL + 'Instansi/get_narasi', {
      method: 'POST',
      body: fd,
      headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(function(res){ return res.json(); })
    .then(function(resp){
      if (resp && resp.status === 'success' && resp.data) {
        var elApa = document.getElementById('narasiInputApa');
        var elMengapa = document.getElementById('narasiInputMengapa');
        var elBagaimana = document.getElementById('narasiInputBagaimana');
        var elOut = document.getElementById('narasiTabelAktif');
        if (elApa) elApa.value = resp.data.input_apa || '';
        if (elMengapa) elMengapa.value = resp.data.input_mengapa || '';
        if (elBagaimana) elBagaimana.value = resp.data.input_bagaimana || '';
        if (elOut) elOut.value = resp.data.narasi || '';
        window.checkNarasiReady();
      }
    })
    .catch(function(){});
  };

  document.addEventListener('DOMContentLoaded', function(){
    window.checkNarasiReady();
    if (ELKPJ_SYNC_TAHUN_SEL) {
      var thEl = document.querySelector(ELKPJ_SYNC_TAHUN_SEL);
      if (thEl) thEl.addEventListener('change', window.reloadElkpjNarasiBox);
    }
    if (ELKPJ_SYNC_INST_SEL) {
      var inEl = document.querySelector(ELKPJ_SYNC_INST_SEL);
      if (inEl && inEl.tagName === 'SELECT') inEl.addEventListener('change', window.reloadElkpjNarasiBox);
    }
  });
})();
</script>
