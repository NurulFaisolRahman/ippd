<?php
$expId          = isset($export_id) ? preg_replace('/[^a-zA-Z0-9_]/', '', (string)$export_id) : 'elkpjExp_' . substr(md5(uniqid('', true)), 0, 6);
$expBab         = isset($export_bab) ? (string)$export_bab : '1';
$expTitle       = isset($export_title) ? (string)$export_title : 'Laporan Keterangan Pertanggungjawaban (LKPJ)';
$expSubtitle    = isset($export_subtitle) ? (string)$export_subtitle : '';
$expWilayah     = isset($export_wilayah) ? (string)$export_wilayah : (isset($NamaWilayah) ? (string)$NamaWilayah : 'Pemerintah Daerah');
$expTahun       = isset($export_tahun) ? (int)$export_tahun : (isset($TahunAktif) ? (int)$TahunAktif : (isset($tahunAktif) ? (int)$tahunAktif : (int)date('Y')));
$expTahunSel    = isset($export_tahun_selector) ? (string)$export_tahun_selector : '';
$expInstSel     = isset($export_instansi_selector) ? (string)$export_instansi_selector : '';
$expTitleFn     = isset($export_title_fn) ? (string)$export_title_fn : '';
$expSubtitleFn  = isset($export_subtitle_fn) ? (string)$export_subtitle_fn : '';
$expCustomFn    = isset($export_custom_collector) ? (string)$export_custom_collector : '';
$expTables      = isset($export_tables) && is_array($export_tables) ? $export_tables : [['selector' => '#mainDataTable', 'heading' => '']];
?>
<style>
.elkpj-exp-dropdown {
  position: relative;
  display: inline-block;
  vertical-align: middle;
}
.elkpj-exp-trigger {
  display: inline-flex;
  align-items: center;
  gap: 7px;
  height: 36px;
  padding: 0 14px;
  font-size: 12.5px;
  font-weight: 700;
  border-radius: 7px;
  cursor: pointer;
  border: 1px solid #059669;
  background: linear-gradient(135deg, #059669 0%, #047857 100%);
  color: #ffffff;
  transition: all 0.16s ease;
  white-space: nowrap;
  box-shadow: 0 2px 6px rgba(5, 150, 105, 0.22);
}
.elkpj-exp-trigger:hover:not(:disabled) {
  background: linear-gradient(135deg, #047857 0%, #065f46 100%);
  transform: translateY(-1px);
  box-shadow: 0 4px 10px rgba(5, 150, 105, 0.28);
}
.elkpj-exp-trigger:disabled {
  opacity: 0.68;
  cursor: wait;
}
.elkpj-exp-trigger .elkpj-exp-caret {
  font-size: 11px;
  margin-left: 2px;
  transition: transform 0.18s ease;
}
.elkpj-exp-dropdown.open .elkpj-exp-trigger .elkpj-exp-caret {
  transform: rotate(180deg);
}
.elkpj-exp-menu {
  display: none;
  position: absolute;
  top: calc(100% + 6px);
  right: 0;
  min-width: 248px;
  background: #ffffff;
  border: 1px solid #e2e8f0;
  border-radius: 10px;
  box-shadow: 0 12px 30px rgba(15, 23, 42, 0.16);
  padding: 6px;
  z-index: 9999;
  text-align: left;
}
.elkpj-exp-dropdown.open .elkpj-exp-menu {
  display: block;
}
.elkpj-exp-menu-hdr {
  padding: 6px 10px 5px;
  font-size: 10.5px;
  font-weight: 800;
  letter-spacing: 0.05em;
  text-transform: uppercase;
  color: #64748b;
  border-bottom: 1px solid #f1f5f9;
  margin-bottom: 4px;
}
.elkpj-exp-item {
  width: 100%;
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 8px 10px;
  border: none;
  background: transparent;
  border-radius: 7px;
  cursor: pointer;
  text-align: left;
  transition: background 0.14s ease;
  color: #1e293b;
}
.elkpj-exp-item:hover {
  background: #f8fafc;
}
.elkpj-exp-item-ico {
  width: 30px;
  height: 30px;
  border-radius: 7px;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  font-size: 14px;
  flex-shrink: 0;
}
.elkpj-exp-item-ico.excel { background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; }
.elkpj-exp-item-ico.pdf   { background: #fef2f2; color: #b91c1c; border: 1px solid #fecaca; }
.elkpj-exp-item-ico.json  { background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; }
.elkpj-exp-item-txt {
  display: flex;
  flex-direction: column;
  line-height: 1.25;
}
.elkpj-exp-item-title {
  font-size: 12.5px;
  font-weight: 700;
  color: #0f172a;
}
.elkpj-exp-item-sub {
  font-size: 10.5px;
  color: #64748b;
  margin-top: 2px;
}
</style>

<div class="elkpj-exp-dropdown no-print" id="<?= $expId ?>_wrap">
  <button type="button" class="elkpj-exp-trigger" id="<?= $expId ?>_btn" aria-haspopup="true" aria-expanded="false" onclick="window['<?= $expId ?>_toggle'](event)">
    <i class="fa fa-download"></i>
    <span class="elkpj-exp-label">Download Data</span>
    <i class="fa fa-chevron-down elkpj-exp-caret"></i>
  </button>
  <div class="elkpj-exp-menu" id="<?= $expId ?>_menu" role="menu">
    <div class="elkpj-exp-menu-hdr">Pilih Format Unduhan</div>
    <button type="button" class="elkpj-exp-item" role="menuitem" onclick="window['<?= $expId ?>_download']('excel')">
      <span class="elkpj-exp-item-ico excel"><i class="fa fa-file-excel-o"></i></span>
      <span class="elkpj-exp-item-txt">
        <span class="elkpj-exp-item-title">Excel (.xls)</span>
        <span class="elkpj-exp-item-sub">Template tabel &amp; narasi rapi</span>
      </span>
    </button>
    <button type="button" class="elkpj-exp-item" role="menuitem" onclick="window['<?= $expId ?>_download']('pdf')">
      <span class="elkpj-exp-item-ico pdf"><i class="fa fa-file-pdf-o"></i></span>
      <span class="elkpj-exp-item-txt">
        <span class="elkpj-exp-item-title">PDF (.pdf)</span>
        <span class="elkpj-exp-item-sub">Dokumen resmi siap cetak</span>
      </span>
    </button>
    <button type="button" class="elkpj-exp-item" role="menuitem" onclick="window['<?= $expId ?>_download']('json')">
      <span class="elkpj-exp-item-ico json"><i class="fa fa-code"></i></span>
      <span class="elkpj-exp-item-txt">
        <span class="elkpj-exp-item-title">JSON (.json)</span>
        <span class="elkpj-exp-item-sub">Data terstruktur &amp; metadata</span>
      </span>
    </button>
  </div>
</div>

<script>
(function(){
  if (!window.elkpjExtractTable) {
    window.elkpjExtractTable = function(tableEl, heading) {
      if (typeof tableEl === 'string') {
        tableEl = document.querySelector(tableEl);
      }
      if (!tableEl) return null;

      var cleanTxt = function(str) {
        return String(str || '').replace(/\u00A0/g, ' ').replace(/\r\n/g, '\n').replace(/[ \t]+/g, ' ').trim();
      };

      var isSkipCell = function(cell) {
        if (!cell) return true;
        if (cell.classList.contains('no-print') || cell.classList.contains('col-aksi')) return true;
        var txt = cleanTxt(cell.innerText || cell.textContent).replace(/\s+/g, ' ').toLowerCase();
        if (txt === 'aksi' || txt === 'aksi & narasi ai' || txt === 'aksi / edit') return true;
        return false;
      };

      // 1. Extract thead carefully while tracking exact raw column indices for skipped action columns
      var thead = tableEl.querySelector('thead');
      var headerRows = [];
      var rawGrid = [];
      var rawOcupied = [];
      var skipRawCols = {};

      if (thead) {
        var trs = thead.querySelectorAll('tr');
        for (var r = 0; r < trs.length; r++) {
          if (trs[r].classList.contains('no-print')) continue;
          if (!rawOcupied[r]) rawOcupied[r] = [];
          if (!rawGrid[r]) rawGrid[r] = [];
          var rowMeta = [];
          var rawColCursor = 0;
          var cells = trs[r].children;
          for (var c = 0; c < cells.length; c++) {
            var cell = cells[c];
            while (rawOcupied[r][rawColCursor]) rawColCursor++;
            var cs = parseInt(cell.getAttribute('colspan') || '1', 10) || 1;
            var rs = parseInt(cell.getAttribute('rowspan') || '1', 10) || 1;
            var skip = isSkipCell(cell);
            var text = cleanTxt(cell.innerText || cell.textContent).replace(/\s+/g, ' ');

            for (var rr = 0; rr < rs; rr++) {
              if (!rawOcupied[r + rr]) rawOcupied[r + rr] = [];
              if (!rawGrid[r + rr]) rawGrid[r + rr] = [];
              for (var cc = 0; cc < cs; cc++) {
                rawOcupied[r + rr][rawColCursor + cc] = true;
                if (skip) {
                  skipRawCols[rawColCursor + cc] = true;
                } else {
                  rawGrid[r + rr][rawColCursor + cc] = text;
                }
              }
            }
            if (!skip) {
              rowMeta.push({ text: text, colspan: cs, rowspan: rs });
            }
            rawColCursor += cs;
          }
          if (rowMeta.length > 0) headerRows.push(rowMeta);
        }
      }

      var maxRawCols = 0;
      for (var gr = 0; gr < rawOcupied.length; gr++) {
        if (rawOcupied[gr] && rawOcupied[gr].length > maxRawCols) maxRawCols = rawOcupied[gr].length;
      }

      var flatHeaders = [];
      var keptRawIndices = [];
      for (var rc = 0; rc < maxRawCols; rc++) {
        if (skipRawCols[rc]) continue;
        keptRawIndices.push(rc);
        var parts = [];
        for (var gr2 = 0; gr2 < rawGrid.length; gr2++) {
          var v = rawGrid[gr2] ? rawGrid[gr2][rc] : undefined;
          if (v && (parts.length === 0 || parts[parts.length - 1] !== v)) {
            parts.push(v);
          }
        }
        flatHeaders.push(parts.join(' - '));
      }

      // 2. Extract tbody rows mapped cleanly onto kept raw column indices
      var extractCellText = function(td) {
        var cloneTd = td.cloneNode(true);
        // Preserve values from inline inputs/selects/textareas if any
        var origInputs = td.querySelectorAll('input, textarea, select');
        var cloneInputs = cloneTd.querySelectorAll('input, textarea, select');
        for (var ii = 0; ii < cloneInputs.length; ii++) {
          var orig = origInputs[ii];
          var cl = cloneInputs[ii];
          if (!orig) continue;
          var replacementText = '';
          if (orig.tagName === 'SELECT') {
            replacementText = (orig.selectedIndex >= 0 && orig.options[orig.selectedIndex]) ? orig.options[orig.selectedIndex].text : '';
          } else if (orig.type === 'checkbox' || orig.type === 'radio') {
            replacementText = orig.checked ? 'Ya' : 'Tidak';
          } else {
            replacementText = orig.value || '';
          }
          var span = document.createTextNode(replacementText);
          if (cl.parentNode) cl.parentNode.replaceChild(span, cl);
        }
        cloneTd.querySelectorAll('.no-print, button').forEach(function(n){ n.remove(); });
        // Turn <br> into newlines explicitly
        cloneTd.querySelectorAll('br').forEach(function(br){
          br.parentNode.replaceChild(document.createTextNode('\n'), br);
        });
        var raw = cloneTd.innerText || cloneTd.textContent || '';
        return raw
          .replace(/\r\n/g, '\n')
          .split('\n')
          .map(function(line){
            return line.replace(/\u00A0/g, ' ').replace(/[ \t]+/g, ' ').trim();
          })
          .filter(function(line, idx, arr){
            return line !== '' || (idx > 0 && idx < arr.length - 1 && arr[idx - 1] !== '');
          })
          .join('\n')
          .replace(/\n{3,}/g, '\n\n')
          .trim();
      };

      var tbody = tableEl.querySelector('tbody');
      var bodyRows = [];
      var activeSpans = [];
      if (tbody) {
        var bTrs = tbody.children;
        for (var br = 0; br < bTrs.length; br++) {
          var tr = bTrs[br];
          if (tr.tagName !== 'TR') continue;
          if (tr.classList.contains('no-print') || tr.classList.contains('narasi-subrow') || tr.classList.contains('subrow-narasi-item')) continue;
          if (tr.id === 'rowEmpty' || tr.style.display === 'none') continue;

          var tds = tr.children;
          if (tds.length === 1 && (parseInt(tds[0].getAttribute('colspan') || '1', 10) > 2)) {
            continue;
          }

          var rawRowVals = [];
          var rawColIdx = 0;
          var tdCursor = 0;

          while (tdCursor < tds.length || (activeSpans[rawColIdx] && activeSpans[rawColIdx].remaining > 0)) {
            if (activeSpans[rawColIdx] && activeSpans[rawColIdx].remaining > 0) {
              rawRowVals[rawColIdx] = activeSpans[rawColIdx].text;
              activeSpans[rawColIdx].remaining--;
              rawColIdx++;
              continue;
            }
            if (tdCursor >= tds.length) break;
            var td = tds[tdCursor++];
            var tdCs = parseInt(td.getAttribute('colspan') || '1', 10) || 1;
            var tdRs = parseInt(td.getAttribute('rowspan') || '1', 10) || 1;
            var skipBody = !!skipRawCols[rawColIdx] || isSkipCell(td);
            var cellTxt = skipBody ? '' : extractCellText(td);

            for (var k = 0; k < tdCs; k++) {
              rawRowVals[rawColIdx + k] = (k === 0) ? cellTxt : '';
              if (tdRs > 1) {
                activeSpans[rawColIdx + k] = { text: (k === 0 ? cellTxt : ''), remaining: tdRs - 1 };
              }
            }
            rawColIdx += tdCs;
          }

          var keptRow = [];
          if (keptRawIndices.length > 0) {
            for (var ki = 0; ki < keptRawIndices.length; ki++) {
              keptRow.push(rawRowVals[keptRawIndices[ki]] !== undefined ? rawRowVals[keptRawIndices[ki]] : '');
            }
          } else {
            for (var ri = 0; ri < rawRowVals.length; ri++) {
              if (!skipRawCols[ri]) keptRow.push(rawRowVals[ri] || '');
            }
          }

          var hasNonEmpty = keptRow.some(function(v){ return v !== ''; });
          if (hasNonEmpty) {
            bodyRows.push(keptRow);
          }
        }
      }

      if (flatHeaders.length === 0 && bodyRows.length > 0) {
        for (var cIdx = 0; cIdx < bodyRows[0].length; cIdx++) {
          flatHeaders.push('Kolom ' + (cIdx + 1));
        }
      }

      var alignments = [];
      for (var ai = 0; ai < flatHeaders.length; ai++) {
        var hLow = (flatHeaders[ai] || '').toLowerCase();
        if (ai === 0 && (hLow === 'no' || hLow === 'no.')) alignments.push('C');
        else if (
          hLow.indexOf('(rp') !== -1 ||
          hLow.indexOf('(%)') !== -1 ||
          hLow.indexOf('capaian') !== -1 ||
          hLow.indexOf('target') !== -1 ||
          hLow.indexOf('realisasi') !== -1 ||
          hLow.indexOf('anggaran') !== -1 ||
          hLow.indexOf('pagu') !== -1 ||
          hLow.indexOf('selisih') !== -1 ||
          hLow.indexOf('luas') !== -1 ||
          hLow.indexOf('jumlah') !== -1 ||
          /\b20\d{2}\b/.test(hLow)
        ) alignments.push('R');
        else alignments.push('L');
      }

      return {
        heading: heading || '',
        header_rows: headerRows,
        headers: flatHeaders,
        rows: bodyRows,
        alignments: alignments
      };
    };
  }

  var wrapEl = document.getElementById('<?= $expId ?>_wrap');
  var btnEl = document.getElementById('<?= $expId ?>_btn');

  window['<?= $expId ?>_close'] = function() {
    if (wrapEl) wrapEl.classList.remove('open');
    if (btnEl) btnEl.setAttribute('aria-expanded', 'false');
  };

  window['<?= $expId ?>_toggle'] = function(e) {
    if (e) { e.preventDefault(); e.stopPropagation(); }
    if (!wrapEl) return;
    // Close other export dropdowns if any
    document.querySelectorAll('.elkpj-exp-dropdown.open').forEach(function(el){
      if (el !== wrapEl) el.classList.remove('open');
    });
    var isOpen = wrapEl.classList.toggle('open');
    if (btnEl) btnEl.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
  };

  document.addEventListener('click', function(ev) {
    if (wrapEl && !wrapEl.contains(ev.target)) {
      window['<?= $expId ?>_close']();
    }
  });
  document.addEventListener('keydown', function(ev) {
    if (ev.key === 'Escape') {
      window['<?= $expId ?>_close']();
    }
  });

  window['<?= $expId ?>_download'] = function(format) {
    window['<?= $expId ?>_close']();

    var tahunVal = <?= (int)$expTahun ?>;
    var thSel = "<?= htmlspecialchars($expTahunSel, ENT_QUOTES, 'UTF-8') ?>";
    if (thSel) {
      var thEl = document.querySelector(thSel);
      if (thEl && thEl.value) tahunVal = thEl.value;
    } else if (typeof CURRENT_TAHUN !== 'undefined' && CURRENT_TAHUN) {
      tahunVal = CURRENT_TAHUN;
    }

    var instVal = '';
    var inSel = "<?= htmlspecialchars($expInstSel, ENT_QUOTES, 'UTF-8') ?>";
    if (inSel) {
      var inEl = document.querySelector(inSel);
      if (inEl) {
        if (inEl.tagName === 'SELECT' && inEl.selectedIndex >= 0) {
          instVal = inEl.options[inEl.selectedIndex].text;
        } else if (inEl.value) {
          instVal = inEl.getAttribute('data-nama') || '';
        }
      }
    }

    var titleVal = "<?= htmlspecialchars($expTitle, ENT_QUOTES, 'UTF-8') ?>";
    var titleFnName = "<?= htmlspecialchars($expTitleFn, ENT_QUOTES, 'UTF-8') ?>";
    if (titleFnName && typeof window[titleFnName] === 'function') {
      titleVal = window[titleFnName]();
    }

    var subVal = "<?= htmlspecialchars($expSubtitle, ENT_QUOTES, 'UTF-8') ?>";
    var subFnName = "<?= htmlspecialchars($expSubtitleFn, ENT_QUOTES, 'UTF-8') ?>";
    if (subFnName && typeof window[subFnName] === 'function') {
      subVal = window[subFnName]();
    }

    var customFnName = "<?= htmlspecialchars($expCustomFn, ENT_QUOTES, 'UTF-8') ?>";
    var sections = [];
    if (customFnName && typeof window[customFnName] === 'function') {
      sections = window[customFnName]() || [];
    } else {
      var tableSpecs = <?= json_encode($expTables) ?>;
      tableSpecs.forEach(function(spec){
        var sec = window.elkpjExtractTable(spec.selector, spec.heading || '');
        if (sec) sections.push(sec);
      });
    }

    var narasiEl = document.getElementById('narasiTabelAktif');
    var narasiVal = narasiEl ? narasiEl.value.trim() : '';

    var payload = {
      bab: "<?= htmlspecialchars($expBab, ENT_QUOTES, 'UTF-8') ?>",
      title: titleVal,
      subtitle: subVal,
      wilayah: "<?= htmlspecialchars($expWilayah, ENT_QUOTES, 'UTF-8') ?>",
      tahun: String(tahunVal),
      instansi: instVal,
      sections: sections,
      narasi: narasiVal
    };

    var jsonStr = JSON.stringify(payload);
    var b64 = btoa(unescape(encodeURIComponent(jsonStr)));
    var endpoint = "<?= base_url('Instansi/ExportElkpjDocument') ?>";

    var fallbackFormSubmit = function() {
      var form = document.createElement('form');
      form.method = 'POST';
      form.action = endpoint;
      form.target = '_blank';
      form.style.display = 'none';
      var f1 = document.createElement('input'); f1.type = 'hidden'; f1.name = 'format'; f1.value = format;
      var f2 = document.createElement('input'); f2.type = 'hidden'; f2.name = 'payload_b64'; f2.value = b64;
      form.appendChild(f1); form.appendChild(f2);
      document.body.appendChild(form);
      form.submit();
      setTimeout(function(){ document.body.removeChild(form); }, 1000);
    };

    if (!window.fetch || !window.URL || !window.URL.createObjectURL) {
      fallbackFormSubmit();
      return;
    }

    var origHtml = btnEl ? btnEl.innerHTML : '';
    if (btnEl) {
      btnEl.disabled = true;
      btnEl.innerHTML = '<i class="fa fa-spinner fa-spin"></i> <span>Menyiapkan...</span>';
    }

    var fd = new FormData();
    fd.append('format', format);
    fd.append('payload_b64', b64);

    fetch(endpoint, { method: 'POST', body: fd })
      .then(function(resp) {
        if (!resp.ok) throw new Error('HTTP ' + resp.status);
        var cd = resp.headers.get('Content-Disposition') || '';
        var m = cd.match(/filename="?([^"]+)"?/i);
        var ext = (format === 'pdf') ? 'pdf' : ((format === 'json') ? 'json' : 'xls');
        var fname = (m && m[1]) ? m[1] : ('LKPJ_BAB_' + payload.bab.replace(/[^a-zA-Z0-9_.-]/g, '_') + '_' + payload.tahun + '.' + ext);
        return resp.blob().then(function(blob) { return { blob: blob, fname: fname }; });
      })
      .then(function(res) {
        var url = window.URL.createObjectURL(res.blob);
        var a = document.createElement('a');
        a.href = url;
        a.download = res.fname;
        document.body.appendChild(a);
        a.click();
        setTimeout(function() {
          window.URL.revokeObjectURL(url);
          document.body.removeChild(a);
        }, 1200);
      })
      .catch(function() {
        fallbackFormSubmit();
      })
      .finally(function() {
        if (btnEl) {
          btnEl.disabled = false;
          btnEl.innerHTML = origHtml;
        }
      });
  };
})();
</script>
