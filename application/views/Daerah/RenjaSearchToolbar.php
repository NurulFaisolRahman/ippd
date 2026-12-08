<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<style>
  .renja-toolbar{
    flex:none;
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:12px;
    margin:14px 14px 0;
    flex-wrap:wrap;
  }
  .renja-toolbar-left,
  .renja-toolbar-right{
    display:flex;
    align-items:center;
    gap:8px;
    flex-wrap:wrap;
  }
  .renja-search-box{
    position:relative;
    min-width:290px;
    max-width:420px;
    flex:1 1 300px;
  }
  .renja-search-box .search-icon{
    position:absolute;
    left:11px;
    top:50%;
    transform:translateY(-50%);
    width:15px;
    height:15px;
    color:var(--slate-400);
    pointer-events:none;
  }
  .renja-search-box input{
    width:100%;
    height:36px;
    padding:7px 32px 7px 34px;
    font-size:12.8px;
    border:1px solid var(--slate-300);
    border-radius:8px;
    outline:none;
    background:#fff;
    color:var(--slate-800);
    box-shadow:0 1px 2px rgba(15,23,42,.04);
    transition:border-color .15s, box-shadow .15s;
  }
  .renja-search-box input:focus{
    border-color:var(--brand-green);
    box-shadow:0 0 0 3px rgba(32,201,151,.18);
  }
  .renja-search-clear{
    position:absolute;
    right:7px;
    top:50%;
    transform:translateY(-50%);
    width:22px;
    height:22px;
    border:none;
    border-radius:50%;
    background:var(--slate-200);
    color:var(--slate-600);
    font-size:14px;
    line-height:1;
    cursor:pointer;
    display:none;
    align-items:center;
    justify-content:center;
    padding:0;
  }
  .renja-search-clear:hover{
    background:var(--slate-300);
    color:var(--slate-900);
  }
  .btn-tb{
    display:inline-flex;
    align-items:center;
    gap:6px;
    height:36px;
    padding:0 12px;
    font-size:12px;
    font-weight:600;
    border-radius:8px;
    border:1px solid var(--slate-300);
    background:#fff;
    color:var(--slate-700);
    cursor:pointer;
    transition:all .15s;
  }
  .btn-tb:hover{
    background:var(--slate-100);
    border-color:var(--slate-400);
    color:var(--slate-900);
  }
  .renja-search-status{
    font-size:12px;
    font-weight:600;
    color:var(--brand-deep);
    background:var(--brand-soft);
    border:1px solid var(--brand-border);
    padding:5px 11px;
    border-radius:999px;
    display:none;
  }
</style>

<div class="renja-toolbar">
  <div class="renja-toolbar-left">
    <div class="renja-search-box">
      <svg class="search-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
        <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"/>
      </svg>
      <input type="text" id="renjaSearchInput" placeholder="Cari Kode, Program, Kegiatan, Sub Kegiatan, Indikator, Lokasi..." autocomplete="off">
      <button type="button" id="renjaSearchClear" class="renja-search-clear" title="Hapus pencarian" aria-label="Hapus pencarian">&times;</button>
    </div>
    <button type="button" class="btn-tb" id="btnExpandAll" title="Buka semua Urusan dan Program">
      <i class="fa fa-plus-square-o"></i> Buka Semua
    </button>
    <button type="button" class="btn-tb" id="btnCollapseAll" title="Tutup semua Urusan">
      <i class="fa fa-minus-square-o"></i> Tutup Semua
    </button>
  </div>
  <div class="renja-toolbar-right">
    <span id="renjaSearchStatus" class="renja-search-status"></span>
  </div>
</div>

<script>
window.RenjaSearchHelper = (function(){
  var currentQuery = '';

  function normalizeText(val){
    return (val === null || val === undefined) ? '' : String(val).toLowerCase();
  }

  function matchesTerms(parts, terms){
    if (!terms.length) return true;
    var haystack = parts.map(normalizeText).join(' ');
    for (var i = 0; i < terms.length; i++){
      if (haystack.indexOf(terms[i]) === -1) return false;
    }
    return true;
  }

  function itemFields(item){
    if (!item) return [];
    return [
      item.kode, item.nama, item.indikator, item.satuan,
      item.kinerja, item.target, item.lokasi, item.lokasiPelaksanaan,
      item.sumberDana, item.prioritasDaerah, item.prioritasProvinsi,
      item.prioritasKabKota, item.prioritasNasional, item.kelompokSasaran,
      item.pengampu, item.namaPengampu
    ];
  }

  function filterUraianList(list, terms){
    if (!list || !list.length) return [];
    return list.filter(function(entry){
      var parts = [entry.uraian];
      (entry.indikator || []).forEach(function(ind){
        parts.push(ind.uraian, ind.satuan, ind.kinerja);
      });
      return matchesTerms(parts, terms);
    });
  }

  function filterTree(renjaData, terms){
    var result = [];
    var stats = { program: 0, kegiatan: 0, sub: 0 };

    (renjaData.urusan || []).forEach(function(u){
      var uSelfMatch = matchesTerms(itemFields(u), terms);
      var bidangNodes = [];

      (u.bidang || []).forEach(function(b){
        var bSelfMatch = uSelfMatch || matchesTerms(itemFields(b), terms);
        var programNodes = [];

        (b.program || []).forEach(function(p){
          var pSelfMatch = bSelfMatch || matchesTerms(itemFields(p), terms);
          var kegiatanNodes = [];

          (p.kegiatan || []).forEach(function(k){
            var kSelfMatch = pSelfMatch || matchesTerms(itemFields(k), terms);
            var matchedSubs = [];

            (k.subKegiatan || []).forEach(function(sk){
              if (kSelfMatch || matchesTerms(itemFields(sk), terms)){
                matchedSubs.push(sk);
              }
            });

            if (kSelfMatch || matchedSubs.length > 0){
              kegiatanNodes.push({ k: k, subKegiatan: matchedSubs });
              stats.kegiatan++;
              stats.sub += matchedSubs.length;
            }
          });

          if (pSelfMatch || kegiatanNodes.length > 0){
            programNodes.push({ p: p, kegiatan: kegiatanNodes });
            stats.program++;
          }
        });

        if (bSelfMatch || programNodes.length > 0){
          bidangNodes.push({ b: b, program: programNodes });
        }
      });

      if (uSelfMatch || bidangNodes.length > 0){
        result.push({ u: u, bidang: bidangNodes });
      }
    });

    return { urusan: result, stats: stats };
  }

  function updateStatusUI(isSearching, stats, extraMatches){
    var statusEl = document.getElementById('renjaSearchStatus');
    var clearBtn = document.getElementById('renjaSearchClear');
    if (clearBtn){
      clearBtn.style.display = currentQuery ? 'flex' : 'none';
    }
    if (!statusEl) return;

    if (!isSearching){
      statusEl.style.display = 'none';
      statusEl.textContent = '';
      return;
    }

    var totalFound = stats.program + stats.kegiatan + stats.sub + extraMatches;
    statusEl.style.display = 'inline-block';
    if (totalFound === 0){
      statusEl.textContent = 'Tidak ada hasil untuk "' + currentQuery + '"';
    } else {
      var parts = [];
      if (stats.program > 0) parts.push(stats.program + ' Program');
      if (stats.kegiatan > 0) parts.push(stats.kegiatan + ' Kegiatan');
      if (stats.sub > 0) parts.push(stats.sub + ' Sub Kegiatan');
      if (parts.length === 0 && extraMatches > 0) parts.push(extraMatches + ' Tujuan/Sasaran');
      statusEl.textContent = 'Ditemukan: ' + parts.join(', ');
    }
  }

  function renderTable(renjaData, collapsedKeys, fns){
    var rows = [];
    var trimmed = currentQuery.trim();
    var isSearching = trimmed.length > 0;
    var terms = isSearching ? trimmed.toLowerCase().split(/\s+/).filter(Boolean) : [];

    rows.push('<tr class="row-pd"><td colspan="15">' + fns.esc(renjaData.perangkatDaerah || 'PERANGKAT DAERAH') + '</td></tr>');

    if (!isSearching){
      rows.push(fns.sectionRow('Tujuan Perangkat Daerah'));
      if (renjaData.tujuan && renjaData.tujuan.length > 0){
        renjaData.tujuan.forEach(function(t){
          (t.indikator || []).forEach(function(ind, idx){
            rows.push(fns.uraianRow('tujuan', idx === 0 ? t.uraian : null, idx === 0 ? t.indikator.length : 0, ind));
          });
        });
      } else {
        rows.push('<tr><td></td><td colspan="14" class="text-muted" style="font-style:italic; padding:10px 14px;">Belum ada data Tujuan pada Renstra Perangkat Daerah ini.</td></tr>');
      }

      rows.push(fns.sectionRow('Sasaran Perangkat Daerah'));
      if (renjaData.sasaran && renjaData.sasaran.length > 0){
        renjaData.sasaran.forEach(function(s){
          (s.indikator || []).forEach(function(ind, idx){
            rows.push(fns.uraianRow('sasaran', idx === 0 ? s.uraian : null, idx === 0 ? s.indikator.length : 0, ind));
          });
        });
      } else {
        rows.push('<tr><td></td><td colspan="14" class="text-muted" style="font-style:italic; padding:10px 14px;">Belum ada data Sasaran pada Renstra Perangkat Daerah ini.</td></tr>');
      }

      if (renjaData.urusan && renjaData.urusan.length > 0){
        renjaData.urusan.forEach(function(u){
          rows.push(fns.urusanRow(u));
          if (collapsedKeys.has('u:' + u.kode)) return;
          (u.bidang || []).forEach(function(b){
            rows.push(fns.bidangRow(b));
            (b.program || []).forEach(function(p){
              rows.push(fns.programRow(p));
              if (collapsedKeys.has('p:' + p.kode)) return;
              (p.kegiatan || []).forEach(function(k){
                rows.push(fns.kegiatanRow(k));
                (k.subKegiatan || []).forEach(function(sk){
                  rows.push(fns.subKegiatanRow(sk, k));
                });
              });
            });
          });
        });
      } else {
        rows.push('<tr><td></td><td colspan="14" class="text-muted" style="font-style:italic; padding:10px 14px;">Belum ada data Urusan / Program / Kegiatan pada Renstra Perangkat Daerah ini.</td></tr>');
      }

      updateStatusUI(false, { program: 0, kegiatan: 0, sub: 0 }, 0);
    } else {
      var matchedTujuan = filterUraianList(renjaData.tujuan, terms);
      var matchedSasaran = filterUraianList(renjaData.sasaran, terms);
      var filtered = filterTree(renjaData, terms);

      if (matchedTujuan.length > 0){
        rows.push(fns.sectionRow('Tujuan Perangkat Daerah'));
        matchedTujuan.forEach(function(t){
          (t.indikator || []).forEach(function(ind, idx){
            rows.push(fns.uraianRow('tujuan', idx === 0 ? t.uraian : null, idx === 0 ? t.indikator.length : 0, ind));
          });
        });
      }

      if (matchedSasaran.length > 0){
        rows.push(fns.sectionRow('Sasaran Perangkat Daerah'));
        matchedSasaran.forEach(function(s){
          (s.indikator || []).forEach(function(ind, idx){
            rows.push(fns.uraianRow('sasaran', idx === 0 ? s.uraian : null, idx === 0 ? s.indikator.length : 0, ind));
          });
        });
      }

      filtered.urusan.forEach(function(uNode){
        rows.push(fns.urusanRow(uNode.u));
        uNode.bidang.forEach(function(bNode){
          rows.push(fns.bidangRow(bNode.b));
          bNode.program.forEach(function(pNode){
            rows.push(fns.programRow(pNode.p));
            pNode.kegiatan.forEach(function(kNode){
              rows.push(fns.kegiatanRow(kNode.k));
              kNode.subKegiatan.forEach(function(sk){
                rows.push(fns.subKegiatanRow(sk, kNode.k));
              });
            });
          });
        });
      });

      var extraMatches = matchedTujuan.length + matchedSasaran.length;
      if (filtered.urusan.length === 0 && extraMatches === 0){
        rows.push('<tr><td></td><td colspan="14" class="text-muted" style="text-align:center; padding:26px 14px;">Tidak ada data yang cocok dengan pencarian <strong>"' + fns.esc(trimmed) + '"</strong>.</td></tr>');
      }

      updateStatusUI(true, filtered.stats, extraMatches);
    }

    document.getElementById('renjaBody').innerHTML = rows.join('');
    fns.renderPaguSummary();
  }

  function bindToolbar(opts){
    var input = document.getElementById('renjaSearchInput');
    var clearBtn = document.getElementById('renjaSearchClear');
    var expandBtn = document.getElementById('btnExpandAll');
    var collapseBtn = document.getElementById('btnCollapseAll');
    var timer = null;

    if (input){
      input.addEventListener('input', function(){
        currentQuery = this.value;
        if (clearBtn){
          clearBtn.style.display = currentQuery ? 'flex' : 'none';
        }
        clearTimeout(timer);
        timer = setTimeout(function(){
          if (opts && opts.onRender) opts.onRender();
        }, 120);
      });
      input.addEventListener('keydown', function(e){
        if (e.key === 'Escape' && this.value !== ''){
          e.stopPropagation();
          this.value = '';
          currentQuery = '';
          if (opts && opts.onRender) opts.onRender();
        }
      });
    }

    if (clearBtn){
      clearBtn.addEventListener('click', function(){
        if (input){
          input.value = '';
          input.focus();
        }
        currentQuery = '';
        if (opts && opts.onRender) opts.onRender();
      });
    }

    if (expandBtn){
      expandBtn.addEventListener('click', function(){
        if (opts && opts.onExpandAll) opts.onExpandAll();
      });
    }

    if (collapseBtn){
      collapseBtn.addEventListener('click', function(){
        if (input && input.value !== ''){
          input.value = '';
          currentQuery = '';
        }
        if (opts && opts.onCollapseAll) opts.onCollapseAll();
      });
    }
  }

  return {
    renderTable: renderTable,
    bindToolbar: bindToolbar
  };
})();
</script>
