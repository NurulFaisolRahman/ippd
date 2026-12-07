<?php $this->load->view('Daerah/sidebar'); ?>
<?php $this->load->view('Daerah/Cssumum'); ?>

<!-- Main Content -->
<div class="main-content">
  <div class="data-table-area">
    <div class="container-fluid">
      <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
          <div class="data-table-list" style="border-radius: 12px; box-shadow: 0 4px 18px rgba(0,0,0,0.06); padding: 25px 25px 30px; background: #fff; border: 1px solid #e2e8f0;">

            <!-- FILTER PROVINSI & KAB/KOTA -->
            <?php if (!isset($_SESSION['KodeWilayah'])) { ?>
              <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 15px 20px; margin-bottom: 20px;">
                <div style="display: flex; align-items: flex-end; gap: 15px; flex-wrap: wrap;">
                  <div style="flex: 1 1 250px; min-width: 200px;">
                    <label for="Provinsi" style="font-weight: 700; margin-bottom: 6px; display: block; color: #374151;">Provinsi</label>
                    <select class="form-control" id="Provinsi" style="height: 38px; border-radius: 6px;">
                      <option value="">Pilih Provinsi</option>
                      <?php foreach ($Provinsi as $prov) { ?>
                        <option value="<?= html_escape($prov['Kode']) ?>"
                          <?= (!empty($KodeWilayah) && substr($KodeWilayah,0,2)==$prov['Kode']) ? 'selected' : '' ?>>
                          <?= html_escape($prov['Nama']) ?>
                        </option>
                      <?php } ?>
                    </select>
                  </div>

                  <div style="flex: 1 1 250px; min-width: 200px;">
                    <label for="KabKota" style="font-weight: 700; margin-bottom: 6px; display: block; color: #374151;">Kab/Kota</label>
                    <select class="form-control" id="KabKota" style="height: 38px; border-radius: 6px;">
                      <option value="">Pilih Kab/Kota</option>
                    </select>
                  </div>

                  <div style="flex: 0 0 auto;">
                    <button class="btn btn-primary notika-btn-primary" id="FilterWilayah" style="border-radius: 8px; height: 40px; padding: 0 20px; font-weight: 600; font-size: 13px; display: inline-flex; align-items: center; justify-content: center; gap: 8px; box-shadow: 0 2px 4px rgba(59,130,246,0.25);">
                      <i class="fa fa-filter"></i> Filter
                    </button>
                  </div>
                </div>
              </div>

              <?php if (!empty($KodeWilayah)) { ?>
                <?php
                  $wil = $this->db->where('Kode', $KodeWilayah)->get('kodewilayah')->row_array();
                  $nama_wil = $wil ? html_escape($wil['Nama']) : 'Wilayah Tidak Ditemukan';
                ?>
                <div class="alert alert-info" style="margin-bottom: 20px; border-radius: 8px; background: #f0f9ff; border: 1px solid #bae6fd; color: #0369a1;">
                  <i class="fa fa-map-marker" style="margin-right: 6px;"></i> <strong>Wilayah Terpilih:</strong> <?= $nama_wil ?>
                </div>
              <?php } ?>
            <?php } ?>
            <!-- END FILTER WILAYAH -->

            <!-- HEADER MENU -->
            <div class="basic-tb-hd" style="margin-bottom: 20px; padding-bottom: 15px; border-bottom: 1px solid #e2e8f0;">
              <div class="row align-items-center">
                <div class="col-md-7 col-sm-6">
                  <h3 style="font-weight: 800; color: #1f2937; margin: 0 0 5px 0; display: flex; align-items: center; gap: 10px;">
                    <span style="display: inline-flex; align-items: center; justify-content: center; width: 38px; height: 38px; border-radius: 8px; background: #f1f5f9; color: #475569; font-size: 18px;">
                      <i class="fa fa-building-o"></i>
                    </span>
                    DAFTAR INSTANSI (PERANGKAT DAERAH)
                  </h3>
                  <div style="color: #64748b; font-size: 13px;">
                    Kelola akun instansi Perangkat Daerah, pemetaan Urusan, Induk Kementerian, dan struktur Sub Unit.
                  </div>
                </div>
                <div class="col-md-5 col-sm-6 text-right" style="display: flex; justify-content: flex-end; align-items: center; gap: 8px; flex-wrap: wrap;">
                  <?php if (isset($_SESSION['Level']) && $_SESSION['Level'] == 3) { ?>
                    <button type="button" class="btn btn-success notika-btn-success" data-toggle="modal" data-target="#ModalInputInstansi" style="border-radius: 8px; padding: 9px 20px; font-weight: 600; font-size: 13px; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 2px 6px rgba(16,185,129,0.3);">
                      <i class="fa fa-plus-circle"></i> Tambah Instansi
                    </button>
                  <?php } ?>
                </div>
              </div>
            </div>

            <div class="table-responsive">
              <table id="data-table-basic" class="table table-striped table-keselarasan">
                <thead>
                  <tr>
                    <th style="width:40px; min-width:40px;">NO</th>
                    <th style="min-width:100px;">KODE INSTANSI</th>
                    <th style="min-width:130px;">USERNAME</th>
                    <th style="min-width:200px;">NAMA PERANGKAT DAERAH</th>
                    <th style="min-width:180px;">URUSAN</th>
                    <th style="min-width:150px;">INDUK KEMENTERIAN</th>
                    <th style="width:80px;">JML SUB UNIT</th>
                    <?php if (isset($_SESSION['Level']) && $_SESSION['Level'] == 3) { ?>
                      <th style="min-width:100px;">PASSWORD</th>
                      <th style="min-width:80px;">TAHUN MULAI</th>
                      <th style="min-width:80px;">TAHUN AKHIR</th>
                      <th style="min-width:100px;">AKSI</th>
                    <?php } ?>
                  </tr>
                </thead>
                <tbody>
                  <?php if (!empty($Akun)) { ?>
                    <?php $No = 1; foreach ($Akun as $key) { ?>
                      <!-- HEADER ROW - INSTANSI -->
                      <tr class="header-row status-normal" 
                          data-instansi-id="<?= $key['id'] ?>" 
                          data-expanded="false"
                          style="cursor:pointer;">
                        <td class="text-center header-clickable no-column" onclick="toggleDetails('<?= $key['id'] ?>', this)">
                          <?= $No++ ?>
                        </td>
                        <td class="text-center header-clickable" onclick="toggleDetails('<?= $key['id'] ?>', this)" style="font-weight:bold;color:#007bff;">
                          <?= html_escape($key['kode_instansi'] ?? '-') ?>
                        </td>
                        <td class="header-clickable" onclick="toggleDetails('<?= $key['id'] ?>', this)" style="font-weight:600; color:#0f766e;">
                          <?= !empty($key['username']) ? html_escape($key['username']) : '<span class="text-muted">-</span>' ?>
                        </td>
                        <td class="uraian header-clickable" onclick="toggleDetails('<?= $key['id'] ?>', this)" style="font-weight:bold;">
                          <?= html_escape($key['nama']) ?>
                        </td>
                        <td class="uraian header-clickable" onclick="toggleDetails('<?= $key['id'] ?>', this)">
                          <?= html_escape($key['nama_urusan'] ?? '-') ?>
                        </td>
                        <td class="uraian header-clickable" onclick="toggleDetails('<?= $key['id'] ?>', this)">
                          <?= html_escape($key['nama_kementerian'] ?? '-') ?>
                        </td>
                        <td class="text-center header-clickable" onclick="toggleDetails('<?= $key['id'] ?>', this)">
                          <span class="badge badge-detail">
                            <i class="fa fa-list"></i> <?= count($key['sub_unit']) ?>
                          </span>
                        </td>
                        <?php if (isset($_SESSION['Level']) && $_SESSION['Level'] == 3) { ?>
                          <td style="vertical-align: middle; font-size:10px; word-break:break-all;">
                              <?= substr($key['password'], 0, 25) . '...' ?>
                          </td>
                          <td style="vertical-align:middle;text-align:center;"><?= $key['tahun_mulai'] ?></td>
                          <td style="vertical-align:middle;text-align:center;"><?= $key['tahun_akhir'] ?></td>
                          <td class="text-center" style="vertical-align:middle;">
                            <div class="button-icon-btn button-icon-btn-cl sm-res-mg-t-30">
                              <button
                                type="button"
                                class="btn btn-sm btn-amber amber-icon-notika btn-reco-mg btn-button-mg Edit"
                                data-toggle="modal"
                                data-target="#ModalEditInstansi"
                                data-id="<?= $key['id'] ?>"
                                data-kode-instansi="<?= htmlspecialchars($key['kode_instansi'] ?? '', ENT_QUOTES) ?>"
                                data-nama="<?= htmlspecialchars($key['nama'] ?? '', ENT_QUOTES) ?>"
                                data-username="<?= htmlspecialchars($key['username'] ?? '', ENT_QUOTES) ?>"
                                data-tahun-mulai="<?= htmlspecialchars($key['tahun_mulai'] ?? '', ENT_QUOTES) ?>"
                                data-tahun-akhir="<?= htmlspecialchars($key['tahun_akhir'] ?? '', ENT_QUOTES) ?>"
                                data-idkementerian="<?= htmlspecialchars($key['idkementerian'] ?? '', ENT_QUOTES) ?>"
                                data-urusan-ids="<?= htmlspecialchars($key['urusan_id'] ?? '', ENT_QUOTES) ?>"
                                title="Edit Instansi"
                              >
                                <i class="notika-icon notika-edit"></i>
                              </button>

                              <button class="btn btn-sm btn-danger amber-icon-notika btn-reco-mg btn-button-mg Hapus" data-id="<?= $key['id'] ?>" title="Hapus Instansi">
                                <i class="notika-icon notika-trash"></i>
                              </button>
                            </div>
                          </td>
                        <?php } ?>
                      </tr>
                      
                      <!-- DETAIL ROW - SUB UNIT -->
                      <?php if (!empty($key['sub_unit'])) { ?>
                        <tr class="detail-row detail-hidden" data-instansi-id="<?= $key['id'] ?>">
                          <td colspan="<?= (isset($_SESSION['Level']) && $_SESSION['Level'] == 3) ? '11' : '7' ?>" style="padding:0;">
                            <div class="detail-container">
                              <table class="table table-bordered table-condensed" style="margin:0; font-size:11px; min-width:850px;">
                                <thead>
                                  <tr style="background:#f8f9fa;">
                                    <th style="width:12%;vertical-align:middle;">KODE SUB UNIT</th>
                                    <th style="width:28%;vertical-align:middle;">SUB UNIT</th>
                                    <th style="width:40%;vertical-align:middle;">BIDANG URUSAN / BIDANG UNSUR</th>
                                    <?php if (isset($_SESSION['Level']) && $_SESSION['Level'] == 3) { ?>
                                      <th style="width:20%;vertical-align:middle;">AKSI</th>
                                    <?php } ?>
                                  </tr>
                                </thead>
                                <tbody>
                                  <?php foreach ($key['sub_unit'] as $su) { ?>
                                    <tr>
                                      <td class="text-center">
                                        <span class="badge badge-primary" style="background:#17a2b8;font-size:11px;">
                                          <?= html_escape($su['kode_sub_unit']) ?>
                                        </span>
                                      </td>
                                      <td>
                                        <strong><?= html_escape($su['nama_sub_unit']) ?></strong>
                                        <?php if ($su['parent_id'] > 0): ?>
                                          <span class="label label-primary" style="font-size:9px; margin-left:5px;">
                                            <i class="fa fa-level-up"></i> 
                                            <?php 
                                              // Cari nama parent
                                              $parentNama = '-';
                                              foreach ($key['sub_unit'] as $parent) {
                                                if ($parent['id'] == $su['parent_id']) {
                                                  $parentNama = $parent['nama_sub_unit'];
                                                  break;
                                                }
                                              }
                                              echo html_escape($parentNama);
                                            ?>
                                          </span>
                                        <?php endif; ?>
                                      </td>
                                      <td>
                                        <?php if (!empty($su['bidang_urusan_list'])): ?>
                                          <?php foreach ($su['bidang_urusan_list'] as $bidang): ?>
                                            <span class="label label-default" style="background:#f0f0f0;color:#333;display:inline-block;margin:1px;padding:2px 8px;border:1px solid #ddd;border-radius:3px;font-size:10px;">
                                              <?= html_escape($bidang['kode']) ?> - <?= html_escape($bidang['nama']) ?>
                                            </span>
                                          <?php endforeach; ?>
                                        <?php else: ?>
                                          <span class="text-muted">-</span>
                                        <?php endif; ?>
                                      </td>
                                      <?php if (isset($_SESSION['Level']) && $_SESSION['Level'] == 3) { ?>
                                        <td class="text-center" style="vertical-align:middle;">
                                          <div class="btn-group-aksi">
                                            <button class="btn btn-warning btn-xs BtnEditSubUnit"
                                                data-id="<?= $su['id'] ?>"
                                                data-instansi-id="<?= $key['id'] ?>"
                                                title="Edit Sub Unit"
                                                type="button">
                                                <i class="notika-icon notika-edit"></i>
                                            </button>
                                            <button class="btn btn-danger btn-xs BtnHapusSubUnit"
                                                data-id="<?= $su['id'] ?>"
                                                title="Hapus Sub Unit"
                                                type="button">
                                                <i class="notika-icon notika-trash"></i>
                                            </button>
                                          </div>
                                        </td>
                                      <?php } ?>
                                    </tr>
                                  <?php } ?>
                                </tbody>
                              </table>
                            </div>
                          </td>
                        </tr>
                      <?php } ?>
                      
                      <!-- BARIS TAMBAH SUB UNIT - HANYA ROLE 3 -->
                      <?php if (isset($_SESSION['Level']) && $_SESSION['Level'] == 3) { ?>
                        <tr class="detail-row detail-hidden" data-instansi-id="<?= $key['id'] ?>" style="background:#fafafa;">
                          <td colspan="<?= (isset($_SESSION['Level']) && $_SESSION['Level'] == 3) ? '11' : '7' ?>" class="text-center" style="padding:5px;">
                            <button class="btn btn-success btn-sm btn-add-sub-unit"
                                data-instansi-id="<?= $key['id'] ?>"
                                data-instansi-nama="<?= html_escape($key['nama']) ?>"
                                data-parent-id="0"
                                data-parent-nama="(Root)"
                                title="Tambah Sub Unit"
                                type="button">
                                <i class="notika-icon notika-plus"></i> Tambah Sub Unit
                            </button>
                          </td>
                        </tr>
                      <?php } ?>
                      
                    <?php } ?>
                  <?php } else { ?>
                    <tr>
                      <td colspan="<?= (isset($_SESSION['Level']) && $_SESSION['Level'] == 3) ? '11' : '7' ?>" class="text-center no-data">
                        <i class="fa fa-inbox" style="font-size: 40px; display: block; color: #ddd;"></i>
                        <strong>Belum ada data Instansi</strong>
                        <?php if (isset($_SESSION['Level']) && $_SESSION['Level'] == 3) { ?>
                          <br>
                          <small class="text-muted">Klik tombol <strong>"Tambah Instansi"</strong> untuk mulai mengisi data.</small>
                        <?php } ?>
                      </td>
                    </tr>
                  <?php } ?>
                </tbody>
              </table>
            </div><!-- /.table-responsive -->
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- ================================================================ -->
  <!-- MODAL INPUT INSTANSI -->
  <!-- ================================================================ -->
  <div class="modal fade" id="ModalInputInstansi" role="dialog">
    <div class="modal-dialog modal-lg" style="max-width: 740px; width: 92%;">
      <div class="modal-content" style="border-radius: 12px; overflow: hidden; box-shadow: 0 20px 45px rgba(0,0,0,0.18); border: none;">
        
        <div class="modal-header" style="background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%); border-bottom: 1px solid #e2e8f0; padding: 16px 24px; position: relative;">
          <h4 class="modal-title" style="font-weight: 700; color: #1e293b; margin: 0; display: flex; align-items: center; gap: 10px; font-size: 16px; text-align: left; padding-right: 40px;">
            <span style="display: inline-flex; align-items: center; justify-content: center; width: 32px; height: 32px; border-radius: 6px; background: #e6fcf5; color: #0ca678;">
              <i class="fa fa-building-o"></i>
            </span>
            Tambah Instansi (Perangkat Daerah)
          </h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="position: absolute; right: 20px; top: 16px; font-size: 24px; opacity: 0.6; line-height: 1; cursor: pointer; border: none; background: transparent; padding: 0; margin: 0; z-index: 10;">&times;</button>
        </div>

        <div class="modal-body" style="padding: 24px 26px; max-height: calc(85vh - 140px); overflow-y: auto;">
          <div class="row">
            <div class="col-md-6">
              <div class="form-group" style="margin-bottom: 18px;">
                <label for="KodeInstansi" style="font-weight: 700; font-size: 13px; color: #374151; margin-bottom: 6px; display: block;">
                  Kode Instansi <span class="text-danger">*</span>
                </label>
                <input type="text" class="form-control" id="KodeInstansi" placeholder="Contoh: DIN-PEND-001" style="height: 38px; border-radius: 6px; border: 1px solid #cbd5e1; font-size: 13px;">
                <small class="text-muted" style="display: block; margin-top: 4px; font-size: 11.5px;">Kode unik untuk instansi ini</small>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group" style="margin-bottom: 18px;">
                <label for="Password" style="font-weight: 700; font-size: 13px; color: #374151; margin-bottom: 6px; display: block;">
                  Password <span class="text-danger">*</span>
                </label>
                <input type="text" class="form-control" id="Password" placeholder="Isi password untuk login" style="height: 38px; border-radius: 6px; border: 1px solid #cbd5e1; font-size: 13px;">
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="form-group" style="margin-bottom: 18px;">
                <label for="Username" style="font-weight: 700; font-size: 13px; color: #374151; margin-bottom: 6px; display: block;">
                  Nama Instansi / Perangkat Daerah <span class="text-danger">*</span>
                </label>
                <input type="text" class="form-control" id="Username" placeholder="Contoh: Dinas Pendidikan" style="height: 38px; border-radius: 6px; border: 1px solid #cbd5e1; font-size: 13px;">
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group" style="margin-bottom: 18px;">
                <label for="LoginUsername" style="font-weight: 700; font-size: 13px; color: #374151; margin-bottom: 6px; display: block;">
                  Username <span class="text-muted" style="font-weight: 500; font-size: 12px;">(Opsional)</span>
                </label>
                <input type="text" class="form-control" id="LoginUsername" placeholder="Opsional, isi jika ingin login pakai username" style="height: 38px; border-radius: 6px; border: 1px solid #cbd5e1; font-size: 13px;">
                <small id="errLoginUsername" class="text-danger" style="display: none; margin-top: 4px; font-size: 11.5px; font-weight: 600;"></small>
                <small class="text-muted" style="display: block; margin-top: 4px; font-size: 11.5px;">Boleh diisi atau dikosongkan; dapat dipakai untuk login</small>
              </div>
            </div>
          </div>

          <!-- INDUK KEMENTERIAN -->
          <div class="form-group" style="margin-bottom: 18px;">
            <label style="font-weight: 700; font-size: 13px; color: #374151; margin-bottom: 6px; display: block;">
              Induk Kementerian
            </label>
            <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 14px 16px;">
              <div id="kementerianContainerAdd"></div>
              <button type="button" class="btn btn-info btn-sm" id="addKementerianRowAdd" style="margin-top: 8px; border-radius: 6px; font-weight: 600;">
                <i class="fa fa-plus"></i> Tambah Induk Kementerian
              </button>
              <div style="margin-top: 6px; font-size: 11.5px; color: #64748b;">
                * Boleh pilih lebih dari 1 kementerian
              </div>
            </div>
          </div>

          <!-- BIDANG URUSAN (NOMENKLATUR PROVINSI) -->
          <div class="form-group" style="margin-bottom: 18px;">
            <label style="font-weight: 700; font-size: 13px; color: #374151; margin-bottom: 6px; display: block;">
              Bidang Urusan (Nomenklatur Provinsi)
            </label>
            <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 14px 16px;">
              <div id="urusanContainerAdd"></div>
              <button type="button" class="btn btn-info btn-sm" id="addUrusanRowAdd" style="margin-top: 8px; border-radius: 6px; font-weight: 600;">
                <i class="fa fa-plus"></i> Tambah Bidang Urusan
              </button>
              <div style="margin-top: 6px; font-size: 11.5px; color: #64748b;">
                * Pilih Urusan pada dropdown kiri, lalu pilih Bidang Urusan pada dropdown kanan
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="form-group" style="margin-bottom: 8px;">
                <label for="TahunMulai" style="font-weight: 700; font-size: 13px; color: #374151; margin-bottom: 6px; display: block;">
                  Tahun Mulai <span class="text-danger">*</span>
                </label>
                <input type="text" class="form-control" id="TahunMulai" placeholder="Contoh: 2024" style="height: 38px; border-radius: 6px; border: 1px solid #cbd5e1; font-size: 13px;">
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group" style="margin-bottom: 8px;">
                <label for="TahunAkhir" style="font-weight: 700; font-size: 13px; color: #374151; margin-bottom: 6px; display: block;">
                  Tahun Akhir <span class="text-danger">*</span>
                </label>
                <input type="text" class="form-control" id="TahunAkhir" placeholder="Contoh: 2029" style="height: 38px; border-radius: 6px; border: 1px solid #cbd5e1; font-size: 13px;">
              </div>
            </div>
          </div>
        </div>

        <div class="modal-footer" style="background: #f8fafc; border-top: 1px solid #e2e8f0; padding: 14px 24px; display: flex; justify-content: flex-end; gap: 10px;">
          <button type="button" class="btn btn-default" data-dismiss="modal" style="border-radius: 8px; font-weight: 600; font-size: 13px; padding: 8px 18px; color: #64748b; border: 1px solid #cbd5e1; background: #fff;">
            Batal
          </button>
          <button class="btn btn-success notika-btn-success" id="Input" style="border-radius: 8px; font-weight: 600; font-size: 13px; padding: 8px 22px; box-shadow: 0 2px 6px rgba(16,185,129,0.3);">
            <i class="fa fa-save"></i> <b>Simpan</b>
          </button>
        </div>

      </div>
    </div>
  </div>

  <!-- ================================================================ -->
  <!-- MODAL EDIT INSTANSI -->
  <!-- ================================================================ -->
  <div class="modal fade" id="ModalEditInstansi" role="dialog">
    <div class="modal-dialog modal-lg" style="max-width: 740px; width: 92%;">
      <div class="modal-content" style="border-radius: 12px; overflow: hidden; box-shadow: 0 20px 45px rgba(0,0,0,0.18); border: none;">
        
        <div class="modal-header" style="background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%); border-bottom: 1px solid #e2e8f0; padding: 16px 24px; position: relative;">
          <h4 class="modal-title" style="font-weight: 700; color: #1e293b; margin: 0; display: flex; align-items: center; gap: 10px; font-size: 16px; text-align: left; padding-right: 40px;">
            <span style="display: inline-flex; align-items: center; justify-content: center; width: 32px; height: 32px; border-radius: 6px; background: #fef3c7; color: #d97706;">
              <i class="fa fa-pencil-square-o"></i>
            </span>
            Edit Instansi (Perangkat Daerah)
          </h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="position: absolute; right: 20px; top: 16px; font-size: 24px; opacity: 0.6; line-height: 1; cursor: pointer; border: none; background: transparent; padding: 0; margin: 0; z-index: 10;">&times;</button>
        </div>

        <div class="modal-body" style="padding: 24px 26px; max-height: calc(85vh - 140px); overflow-y: auto;">
          <input type="hidden" id="Id">

          <div class="row">
            <div class="col-md-6">
              <div class="form-group" style="margin-bottom: 18px;">
                <label for="_KodeInstansi" style="font-weight: 700; font-size: 13px; color: #374151; margin-bottom: 6px; display: block;">
                  Kode Instansi <span class="text-danger">*</span>
                </label>
                <input type="text" class="form-control" id="_KodeInstansi" placeholder="Contoh: DIN-PEND-001" style="height: 38px; border-radius: 6px; border: 1px solid #cbd5e1; font-size: 13px;">
                <small class="text-muted" style="display: block; margin-top: 4px; font-size: 11.5px;">Kode unik untuk instansi ini</small>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group" style="margin-bottom: 18px;">
                <label for="_Password" style="font-weight: 700; font-size: 13px; color: #374151; margin-bottom: 6px; display: block;">
                  Password Baru
                </label>
                <input type="text" class="form-control" id="_Password" placeholder="Isi Jika Ingin Mengganti Password" style="height: 38px; border-radius: 6px; border: 1px solid #cbd5e1; font-size: 13px;">
                <small class="text-muted" style="display: block; margin-top: 4px; font-size: 11.5px;">Kosongkan bila password tidak diganti</small>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="form-group" style="margin-bottom: 18px;">
                <label for="_Username" style="font-weight: 700; font-size: 13px; color: #374151; margin-bottom: 6px; display: block;">
                  Nama Instansi / Perangkat Daerah <span class="text-danger">*</span>
                </label>
                <input type="text" class="form-control" id="_Username" style="height: 38px; border-radius: 6px; border: 1px solid #cbd5e1; font-size: 13px;">
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group" style="margin-bottom: 18px;">
                <label for="_LoginUsername" style="font-weight: 700; font-size: 13px; color: #374151; margin-bottom: 6px; display: block;">
                  Username <span class="text-muted" style="font-weight: 500; font-size: 12px;">(Opsional)</span>
                </label>
                <input type="text" class="form-control" id="_LoginUsername" placeholder="Opsional, isi jika ingin login pakai username" style="height: 38px; border-radius: 6px; border: 1px solid #cbd5e1; font-size: 13px;">
                <small id="_errLoginUsername" class="text-danger" style="display: none; margin-top: 4px; font-size: 11.5px; font-weight: 600;"></small>
                <small class="text-muted" style="display: block; margin-top: 4px; font-size: 11.5px;">Boleh diisi atau dikosongkan; dapat dipakai untuk login</small>
              </div>
            </div>
          </div>

          <!-- INDUK KEMENTERIAN -->
          <div class="form-group" style="margin-bottom: 18px;">
            <label style="font-weight: 700; font-size: 13px; color: #374151; margin-bottom: 6px; display: block;">
              Induk Kementerian
            </label>
            <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 14px 16px;">
              <div id="kementerianContainerEdit"></div>
              <button type="button" class="btn btn-info btn-sm" id="addKementerianRowEdit" style="margin-top: 8px; border-radius: 6px; font-weight: 600;">
                <i class="fa fa-plus"></i> Tambah Induk Kementerian
              </button>
              <div style="margin-top: 6px; font-size: 11.5px; color: #64748b;">
                * Boleh pilih lebih dari 1 kementerian
              </div>
            </div>
          </div>

          <!-- BIDANG URUSAN (NOMENKLATUR PROVINSI) -->
          <div class="form-group" style="margin-bottom: 18px;">
            <label style="font-weight: 700; font-size: 13px; color: #374151; margin-bottom: 6px; display: block;">
              Bidang Urusan (Nomenklatur Provinsi)
            </label>
            <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 14px 16px;">
              <div id="urusanContainerEdit"></div>
              <button type="button" class="btn btn-info btn-sm" id="addUrusanRowEdit" style="margin-top: 8px; border-radius: 6px; font-weight: 600;">
                <i class="fa fa-plus"></i> Tambah Bidang Urusan
              </button>
              <div style="margin-top: 6px; font-size: 11.5px; color: #64748b;">
                * Pilih Urusan pada dropdown kiri, lalu pilih Bidang Urusan pada dropdown kanan
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="form-group" style="margin-bottom: 8px;">
                <label for="_TahunMulai" style="font-weight: 700; font-size: 13px; color: #374151; margin-bottom: 6px; display: block;">
                  Tahun Mulai <span class="text-danger">*</span>
                </label>
                <input type="text" class="form-control" id="_TahunMulai" style="height: 38px; border-radius: 6px; border: 1px solid #cbd5e1; font-size: 13px;">
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group" style="margin-bottom: 8px;">
                <label for="_TahunAkhir" style="font-weight: 700; font-size: 13px; color: #374151; margin-bottom: 6px; display: block;">
                  Tahun Akhir <span class="text-danger">*</span>
                </label>
                <input type="text" class="form-control" id="_TahunAkhir" style="height: 38px; border-radius: 6px; border: 1px solid #cbd5e1; font-size: 13px;">
              </div>
            </div>
          </div>
        </div>

        <div class="modal-footer" style="background: #f8fafc; border-top: 1px solid #e2e8f0; padding: 14px 24px; display: flex; justify-content: flex-end; gap: 10px;">
          <button type="button" class="btn btn-default" data-dismiss="modal" style="border-radius: 8px; font-weight: 600; font-size: 13px; padding: 8px 18px; color: #64748b; border: 1px solid #cbd5e1; background: #fff;">
            Batal
          </button>
          <button class="btn btn-success notika-btn-success" id="Edit" style="border-radius: 8px; font-weight: 600; font-size: 13px; padding: 8px 22px; box-shadow: 0 2px 6px rgba(16,185,129,0.3);">
            <i class="fa fa-save"></i> <b>Update</b>
          </button>
        </div>

      </div>
    </div>
  </div>

  <!-- ================================================================ -->
  <!-- MODAL SUB UNIT -->
  <!-- ================================================================ -->
  <div class="modal fade" id="ModalSubUnit" role="dialog">
    <div class="modal-dialog modal-lg" style="max-width: 740px; width: 92%;">
      <div class="modal-content" style="border-radius: 12px; overflow: hidden; box-shadow: 0 20px 45px rgba(0,0,0,0.18); border: none;">
        
        <div class="modal-header" style="background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%); border-bottom: 1px solid #e2e8f0; padding: 16px 24px; position: relative;">
          <h4 class="modal-title" id="ModalSubUnitTitle" style="font-weight: 700; color: #1e293b; margin: 0; display: flex; align-items: center; gap: 10px; font-size: 16px; text-align: left; padding-right: 40px;">
            <span style="display: inline-flex; align-items: center; justify-content: center; width: 32px; height: 32px; border-radius: 6px; background: #e0f2fe; color: #0284c7;">
              <i class="fa fa-sitemap"></i>
            </span>
            Tambah Sub Unit
          </h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="position: absolute; right: 20px; top: 16px; font-size: 24px; opacity: 0.6; line-height: 1; cursor: pointer; border: none; background: transparent; padding: 0; margin: 0; z-index: 10;">&times;</button>
        </div>

        <div class="modal-body" style="padding: 24px 26px; max-height: calc(85vh - 140px); overflow-y: auto;">
          <input type="hidden" id="sub_unit_id">
          <input type="hidden" id="sub_unit_instansi_id">
          <input type="hidden" id="sub_unit_parent_id">
          <input type="hidden" id="sub_unit_level" value="4">

          <!-- Informasi Parent -->
          <div class="form-group" style="margin-bottom: 18px;">
            <label style="font-weight: 700; font-size: 13px; color: #374151; margin-bottom: 6px; display: block;">
              Induk / Parent Sub Unit
            </label>
            <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 10px 14px; display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
              <span class="label label-info" id="sub_unit_parent_display" style="font-size: 13px; padding: 6px 12px; border-radius: 4px;">
                <i class="fa fa-database"></i> (Root)
              </span>
              <button type="button" class="btn btn-xs btn-link" id="toggleParentDropdown" style="padding: 0; font-weight: 600; text-decoration: none;">
                <i class="fa fa-edit"></i> Ubah Parent
              </button>
              <select class="form-control input-sm" id="sub_unit_parent_dropdown" style="margin-top: 5px; display: none; max-width: 300px; border-radius: 6px;">
                <option value="0">-- Pilih Parent --</option>
              </select>
            </div>
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="form-group" style="margin-bottom: 18px;">
                <label for="sub_unit_kode" style="font-weight: 700; font-size: 13px; color: #374151; margin-bottom: 6px; display: block;">
                  Kode Sub Unit <span class="text-danger">*</span>
                </label>
                <input type="text" class="form-control" id="sub_unit_kode" placeholder="Contoh: 1" style="height: 38px; border-radius: 6px; border: 1px solid #cbd5e1; font-size: 13px;">
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group" style="margin-bottom: 18px;">
                <label for="sub_unit_password" style="font-weight: 700; font-size: 13px; color: #374151; margin-bottom: 6px; display: block;">
                  Password <span class="text-danger">*</span>
                </label>
                <input type="text" class="form-control" id="sub_unit_password" placeholder="Isi password untuk login" style="height: 38px; border-radius: 6px; border: 1px solid #cbd5e1; font-size: 13px;">
              </div>
            </div>
          </div>

          <div class="form-group" style="margin-bottom: 18px;">
            <label for="sub_unit_nama" style="font-weight: 700; font-size: 13px; color: #374151; margin-bottom: 6px; display: block;">
              Nama Sub Unit <span class="text-danger">*</span>
            </label>
            <input type="text" class="form-control" id="sub_unit_nama" placeholder="Contoh: Sekretariat" style="height: 38px; border-radius: 6px; border: 1px solid #cbd5e1; font-size: 13px;">
          </div>

          <!-- BIDANG URUSAN -->
          <div class="form-group" style="margin-bottom: 8px;">
            <label style="font-weight: 700; font-size: 13px; color: #374151; margin-bottom: 6px; display: block;">
              Bidang Urusan / Bidang Unsur
            </label>
            <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 14px 16px;">
              <div id="bidangUrusanContainerSub">
                <div class="bidang-urusan-row" style="display:flex; gap:8px; margin-bottom:6px;">
                  <select class="form-control input-sm urusan-select-sub" style="flex:1;" data-level="1">
                    <option value="">-- Pilih Urusan --</option>
                  </select>
                  <select class="form-control input-sm bidang-select-sub" style="flex:1;" data-level="2" disabled>
                    <option value="">-- Pilih Bidang Urusan / Unsur --</option>
                  </select>
                  <button type="button" class="btn btn-danger btn-sm remove-bidang-urusan-sub">Hapus</button>
                </div>
              </div>
              <button type="button" class="btn btn-info btn-sm" id="addBidangUrusanRowSub" style="margin-top:8px; border-radius:6px; font-weight:600;">
                <i class="fa fa-plus"></i> Tambah Bidang Urusan / Unsur
              </button>
              <div style="margin-top:6px; font-size:11.5px; color:#64748b;">
                * Boleh pilih lebih dari 1 bidang urusan/unsur
              </div>
            </div>
          </div>
        </div>

        <div class="modal-footer" style="background: #f8fafc; border-top: 1px solid #e2e8f0; padding: 14px 24px; display: flex; justify-content: flex-end; gap: 10px;">
          <button type="button" class="btn btn-default" data-dismiss="modal" style="border-radius: 8px; font-weight: 600; font-size: 13px; padding: 8px 18px; color: #64748b; border: 1px solid #cbd5e1; background: #fff;">
            Batal
          </button>
          <button class="btn btn-danger" id="HapusSubUnit" style="display:none; border-radius: 8px; font-weight: 600; font-size: 13px; padding: 8px 20px; box-shadow: 0 2px 6px rgba(239,68,68,0.3);">
            <i class="fa fa-trash"></i> <b>Hapus</b>
          </button>
          <button class="btn btn-success notika-btn-success" id="SimpanSubUnit" style="border-radius: 8px; font-weight: 600; font-size: 13px; padding: 8px 22px; box-shadow: 0 2px 6px rgba(16,185,129,0.3);">
            <i class="fa fa-save"></i> <b>Simpan</b>
          </button>
        </div>

      </div>
    </div>
  </div>

</div><!-- /.main-content -->

<style>
  /* Modal Header styling - Tombol silang pojok kanan, judul pojok kiri */
  .modal-header {
    position: relative !important;
    padding: 16px 24px !important;
  }
  .modal-header:before,
  .modal-header:after {
    display: none !important;
  }
  .modal-header .close {
    position: absolute !important;
    right: 20px !important;
    top: 16px !important;
    margin: 0 !important;
    padding: 0 !important;
    font-size: 24px !important;
    opacity: 0.6 !important;
    line-height: 1 !important;
    cursor: pointer !important;
    border: none !important;
    background: transparent !important;
    z-index: 10 !important;
    transition: opacity 0.2s;
  }
  .modal-header .close:hover {
    opacity: 1 !important;
  }
  .modal-header .modal-title {
    text-align: left !important;
    margin: 0 !important;
    padding-right: 40px !important;
    display: flex !important;
    align-items: center !important;
    gap: 10px !important;
  }

  /* Styling Tabel Sesuai Tema Notika / Menu Lain */
  #data-table-basic {
    border-collapse: collapse;
    width: 100% !important;
  }
  #data-table-basic thead th {
    background-color: #f1f5f9 !important;
    color: #334155 !important;
    font-weight: 700 !important;
    border: 1px solid #cbd5e1 !important;
    font-size: 11.5px !important;
    text-transform: uppercase;
    letter-spacing: 0.3px;
    padding: 10px 8px !important;
    vertical-align: middle !important;
  }
  #data-table-basic tbody td {
    border: 1px solid #e2e8f0;
    vertical-align: middle !important;
    font-size: 12px;
  }
  
  /* Styling untuk Header Row */
  .header-row {
    background-color: #f8fafc !important;
    font-weight: bold;
    cursor: pointer;
    transition: background-color 0.15s ease;
  }
  .header-row:hover {
    background-color: #f1f5f9 !important;
  }
  .header-row.status-normal {
    border-left: 4px solid #10b981 !important;
  }
  .header-row .no-column {
    font-weight: 700;
    color: #475569;
  }
  .header-clickable {
    cursor: pointer;
  }
  
  /* Styling untuk Detail Row */
  .detail-row {
    background-color: #ffffff;
    transition: background-color 0.15s ease;
  }
  .detail-row:hover {
    background-color: #fafbfc;
  }
  .detail-row.detail-hidden {
    display: none !important;
  }
  .detail-container {
    padding: 10px 15px 12px 35px;
    background: #f8fafc;
    border-left: 3px solid #0284c7;
    overflow-x: auto;
  }
  .detail-container .table {
    min-width: 850px;
    background: #ffffff;
    border: 1px solid #cbd5e1;
    border-radius: 6px;
    margin-bottom: 0;
  }
  .detail-container .table thead th {
    background-color: #f1f5f9 !important;
    color: #475569 !important;
    font-weight: 700 !important;
    border: 1px solid #cbd5e1 !important;
    font-size: 11px !important;
  }
  
  /* Badge */
  .badge-detail {
    background-color: #e0f2fe;
    color: #0369a1;
    border: 1px solid #bae6fd;
    font-weight: 700;
    padding: 3px 8px;
    border-radius: 12px;
    font-size: 11px;
    display: inline-flex;
    align-items: center;
    gap: 4px;
  }
  
  /* ==============================================
     UNIFIED BUTTON STYLING
     ============================================== */
  .btn {
    border-radius: 8px !important;
    transition: all 0.2s ease !important;
    font-weight: 600 !important;
  }
  .btn-sm, .btn-xs {
    border-radius: 6px !important;
    font-weight: 600 !important;
  }
  .btn.Edit, .btn.EditSasaran, .btn.EditPeriodeMisi, .btn-amber {
    background-color: #f59e0b !important;
    border-color: #f59e0b !important;
    color: #ffffff !important;
    border-radius: 6px !important;
    padding: 5px 9px !important;
    font-size: 12px !important;
    line-height: 1.4 !important;
    box-shadow: 0 1px 3px rgba(245, 158, 11, 0.25) !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
  }
  .btn.Edit:hover, .btn.EditSasaran:hover, .btn.EditPeriodeMisi:hover, .btn-amber:hover {
    background-color: #d97706 !important;
    border-color: #d97706 !important;
    color: #ffffff !important;
    transform: translateY(-1px) !important;
    box-shadow: 0 3px 6px rgba(245, 158, 11, 0.35) !important;
  }
  .btn.Hapus, .btn.HapusSasaran, .btn.HapusPeriodeMisi, .btn-danger {
    background-color: #ef4444 !important;
    border-color: #ef4444 !important;
    color: #ffffff !important;
    border-radius: 6px !important;
    padding: 5px 9px !important;
    font-size: 12px !important;
    line-height: 1.4 !important;
    box-shadow: 0 1px 3px rgba(239, 68, 68, 0.25) !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
  }
  .btn.Hapus:hover, .btn.HapusSasaran:hover, .btn.HapusPeriodeMisi:hover, .btn-danger:hover {
    background-color: #dc2626 !important;
    border-color: #dc2626 !important;
    color: #ffffff !important;
    transform: translateY(-1px) !important;
    box-shadow: 0 3px 6px rgba(239, 68, 68, 0.35) !important;
  }
  .button-icon-btn {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 5px !important;
    margin: 0 !important;
  }
  .button-icon-btn .btn-reco-mg,
  .button-icon-btn .btn-button-mg {
    margin: 0 !important;
  }
  .btn-aksi { padding: 3px 6px; font-size: 0.8rem; margin: 0 1px; border-radius: 6px !important; }
  .btn-group-aksi {
    display: flex;
    justify-content: center;
    gap: 4px;
    flex-wrap: wrap;
  }
  .no-data {
    padding: 35px 0;
    color: #64748b;
  }
  
  /* Bidang Urusan Row */
  .bidang-urusan-row {
    display: flex;
    gap: 8px;
    margin-bottom: 8px;
  }
  .bidang-urusan-row select {
    flex: 1;
    border-radius: 6px;
    height: 34px;
    border: 1px solid #cbd5e1;
  }
  
  /* Kementerian Row */
  .kementerian-row {
    display: flex;
    gap: 8px;
    margin-bottom: 8px;
  }
  .kementerian-row select {
    flex: 1;
    border-radius: 6px;
    height: 34px;
    border: 1px solid #cbd5e1;
  }
  
  /* Urusan Row */
  .urusan-row {
    display: flex;
    gap: 8px;
    margin-bottom: 8px;
  }
  .urusan-row select {
    border-radius: 6px;
    height: 34px;
    border: 1px solid #cbd5e1;
  }
  
  /* Parent display di modal */
  #sub_unit_parent_display {
    font-size: 13px;
    padding: 6px 14px;
    display: inline-block;
    border-radius: 6px;
  }
  #sub_unit_parent_display .fa-database {
    color: #0284c7;
  }
  #sub_unit_parent_display .fa-level-up {
    color: #f59e0b;
  }
  #sub_unit_parent_dropdown {
    max-width: 300px;
    border-radius: 6px;
  }
  #toggleParentDropdown {
    color: #0284c7;
    text-decoration: none;
    font-size: 12px;
  }
  
  /* Label untuk bidang urusan di detail */
  .label-default {
    background: #f1f5f9;
    color: #334155;
    display: inline-block;
    margin: 2px;
    padding: 3px 8px;
    border: 1px solid #cbd5e1;
    border-radius: 4px;
    font-size: 10.5px;
    font-weight: 500;
  }
  
  /* Responsive */
  @media (max-width: 768px) {
    .table-keselarasan {
      font-size: 10px;
    }
    .table-keselarasan th, .table-keselarasan td {
      padding: 4px;
    }
    .btn-aksi {
      font-size: 0.7rem;
      padding: 2px 4px;
    }
  }
  
  /* DataTable State Save - Mempertahankan posisi */
  .dataTables_wrapper .dataTables_info {
    font-size: 12px;
  }
  .dataTables_wrapper .dataTables_paginate {
    font-size: 12px;
  }
</style>

<script src="../js/vendor/jquery-1.12.4.min.js"></script>
<script src="../js/bootstrap.min.js"></script>
<script src="../js/wow.min.js"></script>
<script src="../js/jquery-price-slider.js"></script>
<script src="../js/owl.carousel.min.js"></script>
<script src="../js/jquery.scrollUp.min.js"></script>
<script src="../js/meanmenu/jquery.meanmenu.js"></script>
<script src="../js/scrollbar/jquery.mCustomScrollbar.concat.min.js"></script>
<script src="../js/data-table/jquery.dataTables.min.js"></script>
<script src="../js/data-table/data-table-act.js"></script>
<script src="../js/main.js"></script>
<!-- jQuery UI untuk Sortable -->
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>

<script>
  
  var BaseURL = '<?=base_url()?>';
  var CSRF_TOKEN = '<?= $this->security->get_csrf_hash() ?>';
  var CSRF_NAME  = '<?= $this->security->get_csrf_token_name() ?>';
  var IS_ROLE_3 = '<?= (isset($_SESSION['Level']) && $_SESSION['Level'] == 3) ? '1' : '0' ?>';

  // =====================================================
  // TOGGLE DETAILS
  // =====================================================
  function toggleDetails(instansiId, element) {
    var $headerRow = $('tr.header-row[data-instansi-id="' + instansiId + '"]');
    var $detailRows = $('tr.detail-row[data-instansi-id="' + instansiId + '"]');
    
    var isExpanded = $headerRow.data('expanded') === true;
    
    if (isExpanded) {
      $detailRows.addClass('detail-hidden');
      $headerRow.data('expanded', false);
      var noText = $headerRow.find('.no-column').text().replace('▼', '');
      $headerRow.find('.no-column').html(noText);
    } else {
      $detailRows.removeClass('detail-hidden');
      $headerRow.data('expanded', true);
      var noText = $headerRow.find('.no-column').text().trim();
      if (!noText.includes('▼')) {
        $headerRow.find('.no-column').html(noText + ' ▼');
      }
    }
  }

  // =====================================================
  // DATA KEMENTERIAN
  // =====================================================
  var KEMENTERIAN_LIST = <?= json_encode($Kementerian) ?>;
  
  function buildKementerianSelect(nameAttr, selectedVal) {
    var html = '<div class="kementerian-row" style="display:flex; gap:8px; margin-bottom:6px;">';
    html += '<select class="form-control input-sm kementerian-select" name="'+nameAttr+'[]" style="flex:1;">';
    html += '<option value="">-- Pilih Kementerian --</option>';

    KEMENTERIAN_LIST.forEach(function(k){
      var sel = (selectedVal && String(selectedVal) === String(k.username)) ? 'selected' : '';
      html += '<option value="'+k.username+'" '+sel+'>'+k.username+'</option>';
    });

    html += '</select>';
    html += '<button type="button" class="btn btn-danger btn-sm remove-kementerian">Hapus</button>';
    html += '</div>';

    return html;
  }

  function initKementerianContainer(containerId, nameAttr, selectedVals) {
    var $c = $('#'+containerId);
    $c.html('');

    if (!selectedVals || selectedVals.length === 0) {
      $c.append(buildKementerianSelect(nameAttr, null));
    } else {
      selectedVals.forEach(function(val){
        $c.append(buildKementerianSelect(nameAttr, val));
      });
    }
  }

  function collectKementerian(containerId) {
    var arr = [];
    $('#'+containerId+' select.kementerian-select').each(function(){
      var v = $(this).val();
      if (v) arr.push(v);
    });
    return arr.filter(function(v, i, a){ return a.indexOf(v) === i; });
  }

  // init saat load
  initKementerianContainer('kementerianContainerAdd', 'idkementerian', []);

  $(document).on('click', '#addKementerianRowAdd', function(){
    $('#kementerianContainerAdd').append(buildKementerianSelect('idkementerian', null));
  });

  $(document).on('click', '#addKementerianRowEdit', function(){
    $('#kementerianContainerEdit').append(buildKementerianSelect('idkementerian', null));
  });

  $(document).on('click', '.remove-kementerian', function(){
    $(this).closest('.kementerian-row').remove();
  });

  // =====================================================
  // URUSAN & BIDANG URUSAN NOMENKLATUR (UNTUK INSTANSI)
  // =====================================================
  var URUSAN_LIST = <?= json_encode($Urusan ?? []) ?>;
  var BIDANG_URUSAN_LIST = <?= json_encode($BidangUrusan ?? []) ?>;

  function buildUrusanSelect(nameAttr, selectedBidangKode) {
    var selectedUrusanKode = '';
    var selectedBidangVal = '';

    if (selectedBidangKode) {
      selectedBidangKode = String(selectedBidangKode).trim();
      if (selectedBidangKode.indexOf('.') !== -1) {
        selectedUrusanKode = selectedBidangKode.split('.')[0];
        selectedBidangVal = selectedBidangKode;
      } else {
        selectedUrusanKode = selectedBidangKode;
        selectedBidangVal = '';
      }
    }

    var html = '<div class="urusan-row" style="display:flex; gap:8px; margin-bottom:6px;">';
    
    // Dropdown 1: Urusan
    html += '<select class="form-control input-sm urusan-select-instansi" style="flex:1;">';
    html += '<option value="">-- Pilih Urusan --</option>';
    if (URUSAN_LIST && URUSAN_LIST.length > 0) {
      URUSAN_LIST.forEach(function(u){
        var val = (u.Kode !== undefined && u.Kode !== null) ? u.Kode : u.id;
        var text = u.nama_urusan ? u.nama_urusan : (u.Kode + ' - ' + u.Nomenklatur);
        var sel = (selectedUrusanKode && String(selectedUrusanKode) === String(val)) ? 'selected' : '';
        html += '<option value="'+val+'" '+sel+'>'+text+'</option>';
      });
    }
    html += '</select>';

    // Dropdown 2: Bidang Urusan (di sebelah dropdown urusan)
    var isBidangDisabled = !selectedUrusanKode ? 'disabled' : '';
    html += '<select class="form-control input-sm bidang-select-instansi" style="flex:1;" '+isBidangDisabled+'>';
    html += '<option value="">-- Pilih Bidang Urusan --</option>';

    if (selectedUrusanKode && BIDANG_URUSAN_LIST && BIDANG_URUSAN_LIST.length > 0) {
      var filtered = BIDANG_URUSAN_LIST.filter(function(b){
        return b.Kode.startsWith(selectedUrusanKode + '.');
      });
      filtered.forEach(function(b){
        var selB = (selectedBidangVal && String(selectedBidangVal) === String(b.Kode)) ? 'selected' : '';
        html += '<option value="'+b.Kode+'" '+selB+'>'+b.Kode+' - '+b.Nomenklatur+'</option>';
      });
    }
    html += '</select>';

    html += '<button type="button" class="btn btn-danger btn-sm remove-urusan" style="white-space:nowrap;">Hapus</button>';
    html += '</div>';
    return html;
  }

  function initUrusanContainer(containerId, nameAttr, selectedIds) {
    var $c = $('#'+containerId);
    $c.html('');

    if (!selectedIds || selectedIds.length === 0) {
      $c.append(buildUrusanSelect(nameAttr, null));
    } else {
      selectedIds.forEach(function(id){
        $c.append(buildUrusanSelect(nameAttr, id));
      });
    }
  }

  // Event saat dropdown urusan instansi diubah
  $(document).on('change', '.urusan-select-instansi', function(){
    var kodeUrusan = $(this).val();
    var $bidangSelect = $(this).closest('.urusan-row').find('.bidang-select-instansi');
    $bidangSelect.find('option:not(:first)').remove();

    if (!kodeUrusan) {
      $bidangSelect.val('').prop('disabled', true);
      return;
    }

    var filtered = BIDANG_URUSAN_LIST.filter(function(b){
      return b.Kode.startsWith(kodeUrusan + '.');
    });

    if (filtered.length > 0) {
      filtered.forEach(function(b){
        $bidangSelect.append('<option value="'+b.Kode+'">'+b.Kode+' - '+b.Nomenklatur+'</option>');
      });
      $bidangSelect.prop('disabled', false);
    } else {
      $bidangSelect.append('<option value="">-- Tidak ada bidang urusan --</option>');
      $bidangSelect.prop('disabled', true);
    }
  });

  function collectUrusan(containerId) {
    var arr = [];
    $('#'+containerId+' .urusan-row').each(function(){
      var bidangVal = $(this).find('.bidang-select-instansi').val();
      var urusanVal = $(this).find('.urusan-select-instansi').val();
      // Yang tersimpan adalah bidang urusannya
      var val = bidangVal ? bidangVal : urusanVal;
      if (val) arr.push(val);
    });
    return arr.filter(function(v, i, a){ return a.indexOf(v) === i; });
  }

  // init urusan saat load
  initUrusanContainer('urusanContainerAdd', 'urusan_id', []);

  $(document).on('click', '#addUrusanRowAdd', function(){
    $('#urusanContainerAdd').append(buildUrusanSelect('urusan_id', null));
  });

  $(document).on('click', '#addUrusanRowEdit', function(){
    $('#urusanContainerEdit').append(buildUrusanSelect('urusan_id', null));
  });

  $(document).on('click', '.remove-urusan', function(){
    var container = $(this).closest('.urusan-row').parent();
    if (container.find('.urusan-row').length > 1) {
      $(this).closest('.urusan-row').remove();
    } else {
      $(this).closest('.urusan-row').find('.urusan-select-instansi').val('');
      $(this).closest('.urusan-row').find('.bidang-select-instansi').find('option:not(:first)').remove().end().val('').prop('disabled', true);
    }
  });

  // =====================================================
  // NOMENKLATUR - DROPDOWN HIERARKI (UNTUK SUB UNIT)
  // =====================================================

  function loadUrusan(selectElement) {
    $.ajax({
      url: BaseURL + 'Daerah/getUrusanNomenklatur',
      type: 'POST',
      data: { [CSRF_NAME]: CSRF_TOKEN },
      success: function(res) {
        var data = typeof res === 'string' ? JSON.parse(res) : res;
        var select = $(selectElement);
        select.find('option:not(:first)').remove();
        
        if (data.length > 0) {
          $.each(data, function(i, item) {
            select.append('<option value="' + item.Kode + '">' + item.Kode + ' - ' + item.Nomenklatur + '</option>');
          });
        }
        select.prop('disabled', false);
      },
      error: function() {
        $(selectElement).html('<option value="">-- Gagal memuat data --</option>');
      }
    });
  }

  function loadBidangUrusan(urusanSelect, bidangSelect) {
    var kodeUrusan = $(urusanSelect).val();
    
    if (!kodeUrusan) {
      $(bidangSelect).html('<option value="">-- Pilih Bidang Urusan / Unsur --</option>');
      $(bidangSelect).prop('disabled', true);
      return;
    }
    
    $(bidangSelect).html('<option value="">Memuat...</option>');
    $(bidangSelect).prop('disabled', true);
    
    $.ajax({
      url: BaseURL + 'Daerah/getBidangUrusanNomenklatur',
      type: 'POST',
      data: {
        kode_urusan: kodeUrusan,
        [CSRF_NAME]: CSRF_TOKEN
      },
      success: function(res) {
        var data = typeof res === 'string' ? JSON.parse(res) : res;
        var select = $(bidangSelect);
        select.find('option:not(:first)').remove();
        select.prop('disabled', false);
        
        if (data.length > 0) {
          $.each(data, function(i, item) {
            select.append('<option value="' + item.Kode + '">' + item.Kode + ' - ' + item.Nomenklatur + '</option>');
          });
        } else {
          select.append('<option value="">-- Tidak ada bidang urusan / unsur --</option>');
        }
      },
      error: function() {
        $(bidangSelect).html('<option value="">-- Gagal memuat data --</option>');
        $(bidangSelect).prop('disabled', false);
      }
    });
  }

  $(document).on('change', '.urusan-select-sub', function() {
    var row = $(this).closest('.bidang-urusan-row');
    var bidangSelect = row.find('.bidang-select-sub');
    loadBidangUrusan(this, bidangSelect);
  });

  // =====================================================
  // BIDANG URUSAN - TAMBAH ROW
  // =====================================================

  $(document).on('click', '#addBidangUrusanRowSub', function() {
    var row = `
      <div class="bidang-urusan-row" style="display:flex; gap:8px; margin-bottom:6px;">
        <select class="form-control input-sm urusan-select-sub" style="flex:1;" data-level="1">
          <option value="">-- Pilih Urusan --</option>
        </select>
        <select class="form-control input-sm bidang-select-sub" style="flex:1;" data-level="2" disabled>
          <option value="">-- Pilih Bidang Urusan / Unsur --</option>
        </select>
        <button type="button" class="btn btn-danger btn-sm remove-bidang-urusan-sub">Hapus</button>
      </div>
    `;
    $('#bidangUrusanContainerSub').append(row);
    loadUrusan($('#bidangUrusanContainerSub .urusan-select-sub:last'));
  });

  $(document).on('click', '.remove-bidang-urusan-sub', function() {
    var container = $(this).closest('.bidang-urusan-row').parent();
    if (container.find('.bidang-urusan-row').length > 1) {
      $(this).closest('.bidang-urusan-row').remove();
    } else {
      alert('Minimal harus ada 1 pilihan bidang urusan / unsur!');
    }
  });

  function collectBidangUrusan() {
    var arr = [];
    $('#bidangUrusanContainerSub .bidang-select-sub').each(function() {
      var val = $(this).val();
      if (val) arr.push(val);
    });
    return arr;
  }

  // =====================================================
  // PARENT SUB UNIT
  // =====================================================

  function loadParentOptions(instansiId, currentId, selectedParentId) {
    $.ajax({
      url: BaseURL + 'Daerah/GetSubUnitForParent',
      type: 'POST',
      data: {
        instansi_id: instansiId,
        current_id: currentId,
        [CSRF_NAME]: CSRF_TOKEN
      },
      success: function(res) {
        var data = typeof res === 'string' ? JSON.parse(res) : res;
        var select = $('#sub_unit_parent_dropdown');
        select.find('option:not(:first)').remove();
        
        if (data.length > 0) {
          $.each(data, function(i, item) {
            var sel = (selectedParentId && item.id == selectedParentId) ? 'selected' : '';
            var levelText = item.level ? ' (Lv.' + item.level + ')' : '';
            select.append('<option value="' + item.id + '" ' + sel + '>' + 
              item.kode_sub_unit + ' - ' + item.nama_sub_unit + levelText + '</option>');
          });
        }
      }
    });
  }

  $(document).on('click', '#toggleParentDropdown', function() {
    $('#sub_unit_parent_dropdown').slideToggle(200);
    $(this).find('i').toggleClass('fa-edit fa-check');
    if ($(this).find('i').hasClass('fa-check')) {
      $(this).html('<i class="fa fa-check"></i> Selesai');
    } else {
      $(this).html('<i class="fa fa-edit"></i> Ubah Parent');
    }
  });

  $(document).on('change', '#sub_unit_parent_dropdown', function() {
    var val = $(this).val();
    var text = $(this).find('option:selected').text();
    var instansiNama = $('.btn-add-sub-unit').data('instansi-nama') || 'Instansi';
    
    if (val == '0') {
      $('#sub_unit_parent_display').html('<i class="fa fa-database"></i> ' + instansiNama + ' (Root)').removeClass('label-primary').addClass('label-info');
      $('#sub_unit_parent_id').val(0);
    } else {
      $('#sub_unit_parent_display').html('<i class="fa fa-level-up"></i> ' + text).removeClass('label-info').addClass('label-primary');
      $('#sub_unit_parent_id').val(val);
    }
  });

  // =====================================================
  // SUB UNIT CRUD - BUTTONS
  // =====================================================

  // Tombol Tambah Sub Unit (di baris detail)
  $(document).on('click', '.btn-add-sub-unit', function(e) {
    e.preventDefault();
    var instansiId = $(this).data('instansi-id');
    var instansiNama = $(this).data('instansi-nama');
    var parentId = $(this).data('parent-id') || 0;
    var parentNama = $(this).data('parent-nama') || '(Root)';
    
    $('#sub_unit_id').val('');
    $('#sub_unit_instansi_id').val(instansiId);
    $('#sub_unit_parent_id').val(parentId);
    
    if (parentId == 0) {
      $('#sub_unit_parent_display').html('<i class="fa fa-database"></i> ' + instansiNama + ' (Root)').removeClass('label-primary').addClass('label-info');
    } else {
      $('#sub_unit_parent_display').html('<i class="fa fa-level-up"></i> ' + parentNama).removeClass('label-info').addClass('label-primary');
    }
    
    $('#sub_unit_kode, #sub_unit_nama, #sub_unit_password').val('');
    // Level otomatis 4 (hidden)
    $('#sub_unit_level').val('4');
    $('#sub_unit_parent_dropdown').val(parentId).hide();
    $('#toggleParentDropdown').html('<i class="fa fa-edit"></i> Ubah Parent');
    
    // Reset bidang urusan
    var container = $('#bidangUrusanContainerSub');
    container.html(`
      <div class="bidang-urusan-row" style="display:flex; gap:8px; margin-bottom:6px;">
        <select class="form-control input-sm urusan-select-sub" style="flex:1;" data-level="1">
          <option value="">-- Pilih Urusan --</option>
        </select>
        <select class="form-control input-sm bidang-select-sub" style="flex:1;" data-level="2" disabled>
          <option value="">-- Pilih Bidang Urusan / Unsur --</option>
        </select>
        <button type="button" class="btn btn-danger btn-sm remove-bidang-urusan-sub">Hapus</button>
      </div>
    `);
    loadUrusan(container.find('.urusan-select-sub'));
    
    loadParentOptions(instansiId, 0, parentId);
    
    $('#ModalSubUnitTitle').text('Tambah Sub Unit - ' + instansiNama + ' (di bawah ' + parentNama + ')');
    $('#HapusSubUnit').hide();
    $('#ModalSubUnit').modal('show');
  });

  // Tombol Edit Sub Unit (di baris detail)
  $(document).on('click', '.BtnEditSubUnit', function(e) {
    e.preventDefault();
    var id = $(this).data('id');
    var instansiId = $(this).data('instansi-id');
    var instansiNama = $(this).closest('tr.header-row').find('td:eq(1)').text().trim();
    
    $.ajax({
      url: BaseURL + 'Daerah/GetSubUnitById',
      type: 'POST',
      data: {
        id: id,
        [CSRF_NAME]: CSRF_TOKEN
      },
      success: function(res) {
        var data = typeof res === 'string' ? JSON.parse(res) : res;
        if (data.status === 'success') {
          var item = data.data;
          
          $('#sub_unit_id').val(item.id);
          $('#sub_unit_instansi_id').val(item.instansi_id);
          $('#sub_unit_parent_id').val(item.parent_id || 0);
          $('#sub_unit_kode').val(item.kode_sub_unit);
          $('#sub_unit_nama').val(item.nama_sub_unit);
          // Level otomatis 4
          $('#sub_unit_level').val('4');
          $('#sub_unit_password').val('');
          
          if (item.parent_id == 0 || !item.parent_id) {
            $('#sub_unit_parent_display').html('<i class="fa fa-database"></i> ' + instansiNama + ' (Root)').removeClass('label-primary').addClass('label-info');
          } else {
            // Cari nama parent
            $.ajax({
              url: BaseURL + 'Daerah/GetSubUnitById',
              type: 'POST',
              data: {
                id: item.parent_id,
                [CSRF_NAME]: CSRF_TOKEN
              },
              async: false,
              success: function(parentRes) {
                var parentData = typeof parentRes === 'string' ? JSON.parse(parentRes) : parentRes;
                if (parentData.status === 'success') {
                  $('#sub_unit_parent_display').html('<i class="fa fa-level-up"></i> ' + parentData.data.nama_sub_unit).removeClass('label-info').addClass('label-primary');
                }
              }
            });
          }
          
          $('#sub_unit_parent_dropdown').val(item.parent_id || 0).hide();
          $('#toggleParentDropdown').html('<i class="fa fa-edit"></i> Ubah Parent');
          
          // Set bidang urusan
          var bidangIds = item.bidang_urusan_ids || [];
          setBidangUrusanEdit(bidangIds);
          
          loadParentOptions(item.instansi_id, item.id, item.parent_id || 0);
          
          $('#ModalSubUnitTitle').text('Edit Sub Unit - ' + instansiNama);
          $('#HapusSubUnit').show();
          $('#ModalSubUnit').modal('show');
        } else {
          alert(data.message || 'Gagal mengambil data!');
        }
      },
      error: function() {
        alert('Gagal menghubungi server!');
      }
    });
  });

  function setBidangUrusanEdit(bidangIds) {
    var container = $('#bidangUrusanContainerSub');
    container.html('');
    
    if (bidangIds && bidangIds.length > 0) {
      $.each(bidangIds, function(i, kode) {
        var row = `
          <div class="bidang-urusan-row" style="display:flex; gap:8px; margin-bottom:6px;">
            <select class="form-control input-sm urusan-select-sub" style="flex:1;" data-level="1">
              <option value="">-- Pilih Urusan --</option>
            </select>
            <select class="form-control input-sm bidang-select-sub" style="flex:1;" data-level="2">
              <option value="">-- Pilih Bidang Urusan / Unsur --</option>
            </select>
            <button type="button" class="btn btn-danger btn-sm remove-bidang-urusan-sub">Hapus</button>
          </div>
        `;
        container.append(row);
        
        var urusanSelect = container.find('.urusan-select-sub:last');
        var bidangSelect = container.find('.bidang-select-sub:last');
        
        loadUrusan(urusanSelect);
        setTimeout(function() {
          $.ajax({
            url: BaseURL + 'Daerah/getNomenklaturByKode',
            type: 'POST',
            data: {
              kode: kode,
              [CSRF_NAME]: CSRF_TOKEN
            },
            async: false,
            success: function(res) {
              var data = typeof res === 'string' ? JSON.parse(res) : res;
              if (data.status === 'success') {
                var kodeUrusan = kode.split('.')[0];
                urusanSelect.val(kodeUrusan).trigger('change');
                setTimeout(function() {
                  bidangSelect.val(kode);
                }, 200);
              }
            }
          });
        }, 300);
      });
    } else {
      container.html(`
        <div class="bidang-urusan-row" style="display:flex; gap:8px; margin-bottom:6px;">
          <select class="form-control input-sm urusan-select-sub" style="flex:1;" data-level="1">
            <option value="">-- Pilih Urusan --</option>
          </select>
          <select class="form-control input-sm bidang-select-sub" style="flex:1;" data-level="2" disabled>
            <option value="">-- Pilih Bidang Urusan / Unsur --</option>
          </select>
          <button type="button" class="btn btn-danger btn-sm remove-bidang-urusan-sub">Hapus</button>
        </div>
      `);
      loadUrusan(container.find('.urusan-select-sub'));
    }
  }

  // Tombol Hapus Sub Unit (di baris detail)
  $(document).on('click', '.BtnHapusSubUnit', function(e) {
    e.preventDefault();
    var id = $(this).data('id');
    
    if (!id) {
      alert('ID tidak valid!');
      return;
    }
    
    if (!confirm("Yakin hapus Sub Unit ini?")) return;
    
    $.post(BaseURL + 'Daerah/HapusSubUnit', {
      id: id,
      [CSRF_NAME]: CSRF_TOKEN
    }).done(function(res) {
      var response = typeof res === 'string' ? JSON.parse(res) : res;
      if (response.status === 'success') {
        location.reload();
      } else {
        alert(response.message || "Gagal hapus!");
      }
    });
  });

  // =====================================================
  // SIMPAN SUB UNIT
  // =====================================================

  $('#SimpanSubUnit').click(function() {
    var id = $('#sub_unit_id').val();
    var instansiId = $('#sub_unit_instansi_id').val();
    var kode = $('#sub_unit_kode').val().trim();
    var nama = $('#sub_unit_nama').val().trim();
    var password = $('#sub_unit_password').val().trim();
    var parentId = $('#sub_unit_parent_dropdown').val() || 0;
    var bidangUrusan = collectBidangUrusan();
    // Level OTOMATIS 4
    var level = 4;
    
    if (!instansiId) {
      alert('Instansi tidak valid!');
      return;
    }
    if (!kode) {
      alert('Kode Sub Unit harus diisi!');
      return;
    }
    if (!nama) {
      alert('Nama Sub Unit harus diisi!');
      return;
    }
    if (!password && !id) {
      alert('Password harus diisi!');
      return;
    }
    
    var url = id ? BaseURL + 'Daerah/EditSubUnit' : BaseURL + 'Daerah/InputSubUnit';
    var data = {
      instansi_id: instansiId,
      kode_sub_unit: kode,
      nama_sub_unit: nama,
      level: level,
      parent_id: parentId || 0,
      bidang_urusan_id: bidangUrusan,
      [CSRF_NAME]: CSRF_TOKEN
    };
    
    if (id) {
      data.id = id;
    }
    if (password) {
      data.password = password;
    }
    
    $('#SimpanSubUnit').prop('disabled', true).text('Menyimpan...');
    
    $.post(url, data).done(function(res) {
      var response = typeof res === 'string' ? JSON.parse(res) : res;
      if (response.status === 'success') {
        $('#ModalSubUnit').modal('hide');
        location.reload();
      } else {
        alert(response.message || 'Gagal menyimpan data!');
      }
    }).fail(function() {
      alert('Gagal menghubungi server!');
    }).always(function() {
      $('#SimpanSubUnit').prop('disabled', false).text('SIMPAN');
    });
  });

  // =====================================================
  // HAPUS SUB UNIT (di modal)
  // =====================================================

  $('#HapusSubUnit').click(function() {
    var id = $('#sub_unit_id').val();
    if (!id) return;
    if (!confirm('Yakin ingin menghapus Sub Unit ini?')) return;
    
    $('#HapusSubUnit').prop('disabled', true).text('Menghapus...');
    
    $.post(BaseURL + 'Daerah/HapusSubUnit', {
      id: id,
      [CSRF_NAME]: CSRF_TOKEN
    }).done(function(res) {
      var response = typeof res === 'string' ? JSON.parse(res) : res;
      if (response.status === 'success') {
        $('#ModalSubUnit').modal('hide');
        location.reload();
      } else {
        alert(response.message || 'Gagal menghapus data!');
      }
    }).fail(function() {
      alert('Gagal menghubungi server!');
    }).always(function() {
      $('#HapusSubUnit').prop('disabled', false).text('HAPUS');
    });
  });

  // =====================================================
  // CRUD INSTANSI
  // =====================================================
  var EXISTING_INSTANSI_USERNAMES = <?= json_encode(array_values(array_map(function($item) {
    return [
      'id' => (int)($item['id'] ?? 0),
      'username' => trim((string)($item['username'] ?? ''))
    ];
  }, array_filter(!empty($Akun) ? $Akun : [], function($item) {
    return !empty($item['username']) && trim((string)$item['username']) !== '';
  })))); ?>;

  function findDuplicateInstansiUsername(username, excludeId) {
    var norm = (username || '').trim().toLowerCase();
    if (!norm) return false;
    return EXISTING_INSTANSI_USERNAMES.some(function(item) {
      if (excludeId && Number(item.id) === Number(excludeId)) return false;
      return (item.username || '').trim().toLowerCase() === norm;
    });
  }

  function setUsernameError(inputSel, errSel, msg) {
    if (msg) {
      $(inputSel).css('border-color', '#dc2626');
      $(errSel).text(msg).show();
    } else {
      $(inputSel).css('border-color', '#cbd5e1');
      $(errSel).text('').hide();
    }
  }

  $("#LoginUsername").on('input', function() {
    var val = $(this).val().trim();
    if (findDuplicateInstansiUsername(val, 0)) {
      setUsernameError('#LoginUsername', '#errLoginUsername', 'Username "' + val + '" sudah digunakan! Nama username tidak boleh sama.');
    } else {
      setUsernameError('#LoginUsername', '#errLoginUsername', '');
    }
  });

  $("#_LoginUsername").on('input', function() {
    var val = $(this).val().trim();
    var currentId = $("#Id").val();
    if (findDuplicateInstansiUsername(val, currentId)) {
      setUsernameError('#_LoginUsername', '#_errLoginUsername', 'Username "' + val + '" sudah digunakan! Nama username tidak boleh sama.');
    } else {
      setUsernameError('#_LoginUsername', '#_errLoginUsername', '');
    }
  });

  // SIMPAN INSTANSI
  $("#Input").click(function() {
    var kodeInstansi = $("#KodeInstansi").val().trim();
    var nama = $("#Username").val().trim();
    var loginUsername = $("#LoginUsername").val().trim();
    var password = $("#Password").val().trim();
    var tahunMulai = $("#TahunMulai").val().trim();
    var tahunAkhir = $("#TahunAkhir").val().trim();

    if (kodeInstansi == "") return alert('Kode Instansi harus diisi!');
    if (nama == "") return alert('Nama Instansi harus diisi!');
    if (findDuplicateInstansiUsername(loginUsername, 0)) {
      var dupMsg = 'Username "' + loginUsername + '" sudah digunakan! Nama username tidak boleh sama.';
      setUsernameError('#LoginUsername', '#errLoginUsername', dupMsg);
      alert(dupMsg);
      $("#LoginUsername").focus();
      return;
    }
    if (password == "") return alert('Password harus diisi!');
    if (tahunMulai == "") return alert('Tahun Mulai harus diisi!');
    if (tahunAkhir == "") return alert('Tahun Akhir harus diisi!');

    var payload = {
      kode_instansi: kodeInstansi,
      nama: nama,
      username: loginUsername,
      password: password,
      tahun_mulai: tahunMulai,
      tahun_akhir: tahunAkhir,
      idkementerian: collectKementerian('kementerianContainerAdd'),
      urusan_id: collectUrusan('urusanContainerAdd'),
      [CSRF_NAME]: CSRF_TOKEN
    };

    $("#Input").prop('disabled', true).text('Menyimpan...');

    $.post(BaseURL+"Daerah/InputInstansi", payload).done(function(res){
      var response = typeof res === 'string' ? JSON.parse(res) : res;
      if (response.status === 'success' || res == '1') {
        // Reload dengan mempertahankan posisi
        window.location.reload();
      } else {
        var errMsg = response.message || res || 'Gagal menyimpan data!';
        if (errMsg.toLowerCase().indexOf('username') !== -1) {
          setUsernameError('#LoginUsername', '#errLoginUsername', errMsg);
          $("#LoginUsername").focus();
        }
        alert(errMsg);
      }
    }).fail(function() {
      alert('Gagal menghubungi server!');
    }).always(function() {
      $("#Input").prop('disabled', false).text('SIMPAN');
    });
  });

  // EDIT INSTANSI
  $(document).on("click", ".Edit", function(e){
    var $btn = $(this).closest('.Edit');
    var id = $btn.attr('data-id') || $btn.data('id');
    var kodeInstansi = $btn.attr('data-kode-instansi') || '';
    var nama = $btn.attr('data-nama') || '';
    var loginUsername = $btn.attr('data-username') || '';
    var tm = $btn.attr('data-tahun-mulai') || '';
    var ta = $btn.attr('data-tahun-akhir') || '';
    var idKem = $btn.attr('data-idkementerian') || '';
    var urusanIds = $btn.attr('data-urusan-ids') || '';

    $("#Id").val(id);
    $("#_KodeInstansi").val(kodeInstansi);
    $("#_Username").val(nama);
    $("#_LoginUsername").val(loginUsername);
    setUsernameError('#_LoginUsername', '#_errLoginUsername', '');
    $("#_Password").val("");
    $("#_TahunMulai").val(tm);
    $("#_TahunAkhir").val(ta);

    var selectedKem = [];
    if (idKem) {
      selectedKem = String(idKem).split(',').map(function(x){ return x.trim(); }).filter(Boolean);
    }
    initKementerianContainer('kementerianContainerEdit', 'idkementerian', selectedKem);

    var selectedUrusan = [];
    if (urusanIds) {
      selectedUrusan = String(urusanIds).split(',').map(function(x){ return x.trim(); }).filter(Boolean);
    }
    initUrusanContainer('urusanContainerEdit', 'urusan_id', selectedUrusan);

    $('#ModalEditInstansi').modal("show");
  });

  // SIMPAN EDIT INSTANSI
  $("#Edit").click(function() {
    var kodeInstansi = $("#_KodeInstansi").val().trim();
    var nama = $("#_Username").val().trim();
    var loginUsername = $("#_LoginUsername").val().trim();
    var password = $("#_Password").val().trim();
    var tahunMulai = $("#_TahunMulai").val().trim();
    var tahunAkhir = $("#_TahunAkhir").val().trim();
    var currentId = $("#Id").val();

    if (kodeInstansi == "") return alert('Kode Instansi harus diisi!');
    if (nama == "") return alert('Nama Instansi harus diisi!');
    if (findDuplicateInstansiUsername(loginUsername, currentId)) {
      var dupMsg = 'Username "' + loginUsername + '" sudah digunakan! Nama username tidak boleh sama.';
      setUsernameError('#_LoginUsername', '#_errLoginUsername', dupMsg);
      alert(dupMsg);
      $("#_LoginUsername").focus();
      return;
    }
    if (tahunMulai == "") return alert('Tahun Mulai harus diisi!');
    if (tahunAkhir == "") return alert('Tahun Akhir harus diisi!');

    var payload = {
      id: currentId,
      kode_instansi: kodeInstansi,
      nama: nama,
      username: loginUsername,
      password: password,
      tahun_mulai: tahunMulai,
      tahun_akhir: tahunAkhir,
      idkementerian: collectKementerian('kementerianContainerEdit'),
      urusan_id: collectUrusan('urusanContainerEdit'),
      [CSRF_NAME]: CSRF_TOKEN
    };

    $("#Edit").prop('disabled', true).text('Menyimpan...');

    $.post(BaseURL+"Daerah/EditInstansi", payload).done(function(res){
      var response = typeof res === 'string' ? JSON.parse(res) : res;
      if (response.status === 'success' || res == '1') {
        // Reload dengan mempertahankan posisi
        window.location.reload();
      } else {
        var errMsg = response.message || res || 'Gagal update data!';
        if (errMsg.toLowerCase().indexOf('username') !== -1) {
          setUsernameError('#_LoginUsername', '#_errLoginUsername', errMsg);
          $("#_LoginUsername").focus();
        }
        alert(errMsg);
      }
    }).fail(function() {
      alert('Gagal menghubungi server!');
    }).always(function() {
      $("#Edit").prop('disabled', false).text('SIMPAN');
    });
  });

  // HAPUS INSTANSI
  $(document).on('click', '.Hapus', function () {
    if(!confirm("Yakin ingin menghapus data ini?")) return;
    
    var btn = $(this);
    btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i>');
    
    $.post(BaseURL+"Daerah/HapusInstansi", { 
      id: $(this).data('id'), 
      [CSRF_NAME]: CSRF_TOKEN 
    }).done(function(res){
      var response = typeof res === 'string' ? JSON.parse(res) : res;
      if (response.status === 'success' || res == '1') {
        window.location.reload();
      } else {
        alert(response.message || res || 'Gagal menghapus data!');
        btn.prop('disabled', false).html('<i class="notika-icon notika-trash"></i>');
      }
    }).fail(function() {
      alert('Gagal menghubungi server!');
      btn.prop('disabled', false).html('<i class="notika-icon notika-trash"></i>');
    });
  });

  // =====================================================
  // INIT DATATABLE DENGAN STATE SAVE
  // =====================================================
  $(document).ready(function() {
    // Inisialisasi DataTable dengan stateSave
    if ($('#data-table-basic').length > 0) {
      try {
        if ($.fn.DataTable.isDataTable('#data-table-basic')) {
          $('#data-table-basic').DataTable().destroy();
        }
        
        $('#data-table-basic').DataTable({
          "pageLength": 10,
          "ordering": true,
          "order": [[1, "asc"]], // Urutkan berdasarkan Kode Instansi (kolom ke-2) secara ascending
          "stateSave": true, // Menyimpan state (posisi, filter, sorting)
          "stateDuration": -1, // Menyimpan state selamanya di localStorage
          "scrollX": true,
          "scrollY": "400px",
          "scrollCollapse": true,
          "language": {
            "emptyTable": "Tidak ada data",
            "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
            "infoEmpty": "Tidak ada",
            "paginate": {
              "first": "Pertama",
              "last": "Terakhir",
              "next": "Berikutnya",
              "previous": "Sebelumnya"
            }
          },
          "drawCallback": function(settings) {
            // Setelah draw, pastikan tombol-tombol tetap berfungsi
            $('.btn-add-sub-unit, .BtnEditHeader, .BtnHapusHeader, .BtnEditSubUnit, .BtnHapusSubUnit, .Edit, .Hapus').css({
              'cursor': 'pointer',
              'pointer-events': 'auto'
            });
          }
        });
      } catch(e) {
        console.log("DataTable error:", e);
      }
    }
  });

  // =====================================================
  // FILTER WILAYAH
  // =====================================================

  <?php if (!isset($_SESSION['KodeWilayah'])) { ?>
    $("#Provinsi").change(function() {
      if ($(this).val() === "") {
        $("#KabKota").html('<option value="">Pilih Kab/Kota</option>');
        return;
      }
      $.ajax({
        url: BaseURL + "Daerah/GetListKabKota",
        type: "POST",
        data: { Kode: $(this).val(), [CSRF_NAME]: CSRF_TOKEN },
        beforeSend: function() { $("#KabKota").prop('disabled', true); },
        success: function(res) {
          var Data = (typeof res === 'string') ? JSON.parse(res) : res;
          var KabKota = '<option value="">Pilih Kab/Kota</option>';
          if (Data.length > 0) {
            for (let i = 0; i < Data.length; i++) {
              KabKota += '<option value="' + Data[i].Kode + '">' + Data[i].Nama + '</option>';
            }
          } else {
            alert("Belum Ada Data Kab/Kota");
          }
          $("#KabKota").html(KabKota).prop('disabled', false);
        },
        error: function() {
          alert("Gagal memuat data Kab/Kota");
          $("#KabKota").prop('disabled', false);
        }
      });
    });

    $("#FilterWilayah").click(function() {
      if ($("#Provinsi").val() === "") return alert("Mohon Pilih Provinsi");
      if ($("#KabKota").val() === "") return alert("Mohon Pilih Kab/Kota");

      var kodeWilayah = $("#KabKota").val();

      $.ajax({
        url: BaseURL + "Daerah/SetTempKodeWilayah",
        type: "POST",
        data: { KodeWilayah: kodeWilayah, [CSRF_NAME]: CSRF_TOKEN },
        beforeSend: function() { $("#FilterWilayah").prop('disabled', true).text('Memuat...'); },
        success: function(res) {
          if (res === '1') {
            window.location.reload();
          } else {
            alert(res || "Gagal menyimpan filter wilayah!");
            $("#FilterWilayah").prop('disabled', false).text('Filter');
          }
        },
        error: function() {
          alert("Gagal menghubungi server!");
          $("#FilterWilayah").prop('disabled', false).text('Filter');
        }
      });
    });

    <?php if (!empty($KodeWilayah)) { ?>
      var kodeProv = "<?= substr($KodeWilayah, 0, 2) ?>";
      var kodeKab  = "<?= $KodeWilayah ?>";
      $("#Provinsi").val(kodeProv);

      $.ajax({
        url: BaseURL + "Daerah/GetListKabKota",
        type: "POST",
        data: { Kode: kodeProv, [CSRF_NAME]: CSRF_TOKEN },
        success: function(res) {
          var Data = (typeof res === 'string') ? JSON.parse(res) : res;
          var KabKota = '<option value="">Pilih Kab/Kota</option>';
          if (Data.length > 0) {
            for (let i = 0; i < Data.length; i++) {
              var selected = (Data[i].Kode === kodeKab) ? 'selected' : '';
              KabKota += '<option value="' + Data[i].Kode + '" ' + selected + '>' + Data[i].Nama + '</option>';
            }
          }
          $("#KabKota").html(KabKota);
        }
      });
    <?php } ?>
  <?php } ?>

</script>

</body>
</html>