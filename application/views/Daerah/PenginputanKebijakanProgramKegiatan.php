<?php
defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * View E-LKPJ: Penginputan Kebijakan, Program, dan Kegiatan
 * Hierarki Kebijakan -> Program -> Kegiatan beserta indikator, target, dan anggaran.
 */
$this->load->view('Daerah/sidebar');
$this->load->view('Daerah/Cssumum');

$tahunAktif = isset($TahunAktif) ? (int)$TahunAktif : 2026;
$filterInstansi = isset($FilterInstansi) ? (int)$FilterInstansi : 1;
$filterUrusan = isset($FilterUrusan) ? $FilterUrusan : 'Semua Urusan';
$listTahun = isset($ListTahun) ? $ListTahun : [2027, 2026, 2025, 2024, 2023];
$listUrusan = isset($ListUrusan) ? $ListUrusan : ['Semua Urusan'];
$items = isset($Items) ? $Items : [];
$summary = isset($Summary) ? $Summary : [
    'total_kebijakan' => 0,
    'total_program' => 0,
    'total_kegiatan' => 0,
    'total_anggaran' => 0
];
$canCrud = !empty($CanCrud);
?>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Roboto+Mono:wght@500;600;700&display=swap" rel="stylesheet">

<style>
:root {
  --kpk-teal: #0f6b58;
  --kpk-teal-dark: #0b5344;
  --kpk-teal-header: #126a59;
  --kpk-teal-soft: #eef7f5;
  --kpk-teal-badge-bg: #d9f2ec;
  --kpk-teal-badge-text: #0f6b58;
  --kpk-teal-border: #c5e3dc;

  --kpk-slate-900: #0f172a;
  --kpk-slate-800: #1e293b;
  --kpk-slate-600: #475569;
  --kpk-slate-500: #64748b;
  --kpk-slate-400: #94a3b8;
  --kpk-border: #e2e8f0;
  --kpk-border-strong: #cbd5e1;
  --kpk-bg: #f6faf9;
  --kpk-white: #ffffff;

  --kpk-danger: #dc2626;
  --kpk-danger-soft: #fef2f2;
  --kpk-danger-border: #fecaca;

  --kpk-radius-sm: 8px;
  --kpk-radius-md: 12px;
  --kpk-radius-lg: 14px;
  --kpk-shadow-card: 0 1px 3px rgba(15, 23, 42, 0.05), 0 1px 2px rgba(15, 23, 42, 0.03);
  --kpk-shadow-modal: 0 25px 60px -15px rgba(15, 23, 42, 0.30);
}

* { box-sizing: border-box; }

body {
  font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
  background: var(--kpk-bg);
  color: var(--kpk-slate-800);
  margin: 0;
  padding: 0;
  font-size: 13.5px;
}

.main-content {
  margin-left: var(--sidebar-width, 280px);
  padding: 26px 32px 80px;
  min-height: 100vh;
  transition: all var(--transition-speed, 0.3s) ease;
}

.sidebar-mini .main-content {
  margin-left: var(--sidebar-mini-width, 70px);
}

/* Filter Wilayah Top */
.kpk-wilayah-card {
  background: var(--kpk-white);
  border: 1px solid var(--kpk-border);
  border-radius: var(--kpk-radius-md);
  box-shadow: var(--kpk-shadow-card);
  padding: 16px 20px;
  margin-bottom: 20px;
}
.kpk-wilayah-title {
  font-size: 13px;
  font-weight: 700;
  color: var(--kpk-teal);
  display: flex;
  align-items: center;
  gap: 8px;
  margin-bottom: 12px;
}
.kpk-wilayah-grid {
  display: flex;
  flex-wrap: wrap;
  gap: 12px;
  align-items: flex-end;
}
.kpk-wilayah-field {
  flex: 1;
  min-width: 190px;
}
.kpk-wilayah-field label {
  display: block;
  font-size: 12px;
  font-weight: 600;
  color: var(--kpk-slate-600);
  margin-bottom: 5px;
}
.kpk-wilayah-field select {
  width: 100%;
  height: 38px;
  border: 1px solid var(--kpk-border-strong);
  border-radius: var(--kpk-radius-sm);
  padding: 0 12px;
  font-size: 13px;
  color: var(--kpk-slate-800);
  background: var(--kpk-white);
  outline: none;
}
.kpk-wilayah-field select:focus {
  border-color: var(--kpk-teal);
  box-shadow: 0 0 0 3px rgba(15, 107, 88, 0.12);
}
.kpk-btn-apply {
  height: 38px;
  padding: 0 18px;
  font-size: 13px;
  font-weight: 600;
  border-radius: var(--kpk-radius-sm);
  background: var(--kpk-teal);
  color: #fff;
  border: none;
  cursor: pointer;
  display: inline-flex;
  align-items: center;
  gap: 7px;
  transition: background 0.15s ease;
}
.kpk-btn-apply:hover { background: var(--kpk-teal-dark); }

/* Page Header */
.kpk-page-header {
  margin-bottom: 22px;
}
.kpk-eyebrow {
  display: inline-flex;
  align-items: center;
  gap: 10px;
  font-size: 12px;
  font-weight: 700;
  letter-spacing: 0.08em;
  text-transform: uppercase;
  color: var(--kpk-teal);
  margin-bottom: 8px;
}
.kpk-eyebrow::before {
  content: '';
  display: inline-block;
  width: 22px;
  height: 2px;
  background: var(--kpk-teal);
  border-radius: 2px;
}
.kpk-page-title {
  font-size: 28px;
  font-weight: 800;
  color: var(--kpk-slate-900);
  margin: 0 0 6px 0;
  letter-spacing: -0.02em;
  line-height: 1.2;
}
.kpk-page-subtitle {
  font-size: 14px;
  color: var(--kpk-slate-500);
  margin: 0;
  line-height: 1.5;
}

/* Filter Toolbar Card */
.kpk-toolbar-card {
  background: var(--kpk-white);
  border: 1px solid var(--kpk-border);
  border-radius: var(--kpk-radius-md);
  box-shadow: var(--kpk-shadow-card);
  padding: 18px 22px;
  margin-bottom: 22px;
  display: flex;
  align-items: flex-end;
  justify-content: space-between;
  gap: 18px;
  flex-wrap: wrap;
}
.kpk-toolbar-left {
  display: flex;
  align-items: flex-end;
  gap: 18px;
  flex-wrap: wrap;
  flex: 1;
}
.kpk-filter-field {
  display: flex;
  flex-direction: column;
  gap: 6px;
}
.kpk-filter-field label {
  font-size: 12.5px;
  font-weight: 700;
  color: var(--kpk-slate-800);
  margin: 0;
}
.kpk-select-wrap {
  position: relative;
  display: inline-flex;
  align-items: center;
}
.kpk-select-wrap .kpk-select-ico {
  position: absolute;
  left: 12px;
  color: var(--kpk-slate-500);
  font-size: 13.5px;
  pointer-events: none;
}
.kpk-select-wrap .kpk-select-chev {
  position: absolute;
  right: 12px;
  color: var(--kpk-slate-500);
  font-size: 11px;
  pointer-events: none;
}
.kpk-select {
  appearance: none;
  -webkit-appearance: none;
  height: 40px;
  padding: 0 34px 0 34px;
  border: 1px solid var(--kpk-border-strong);
  border-radius: var(--kpk-radius-sm);
  background: var(--kpk-white);
  font-size: 13.5px;
  font-weight: 500;
  color: var(--kpk-slate-800);
  cursor: pointer;
  outline: none;
  transition: border-color 0.15s, box-shadow 0.15s;
}
.kpk-select:hover { border-color: #94a3b8; }
.kpk-select:focus {
  border-color: var(--kpk-teal);
  box-shadow: 0 0 0 3px rgba(15, 107, 88, 0.12);
}
.kpk-select-tahun { min-width: 118px; }
.kpk-select-urusan { min-width: 260px; max-width: 380px; }

/* Toggle Switch */
.kpk-toggle-wrap {
  display: inline-flex;
  align-items: center;
  gap: 10px;
  height: 40px;
  padding-left: 6px;
}
.kpk-switch {
  position: relative;
  display: inline-block;
  width: 48px;
  height: 26px;
  margin: 0;
  flex-shrink: 0;
}
.kpk-switch input {
  opacity: 0;
  width: 0;
  height: 0;
}
.kpk-slider {
  position: absolute;
  cursor: pointer;
  inset: 0;
  background-color: #cbd5e1;
  border-radius: 999px;
  transition: background-color 0.2s ease;
}
.kpk-slider::before {
  content: "";
  position: absolute;
  height: 20px;
  width: 20px;
  left: 3px;
  bottom: 3px;
  background-color: #fff;
  border-radius: 50%;
  transition: transform 0.2s ease;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.18);
}
.kpk-switch input:checked + .kpk-slider {
  background-color: var(--kpk-teal);
}
.kpk-switch input:checked + .kpk-slider::before {
  transform: translateX(22px);
}
.kpk-toggle-label {
  font-size: 13.5px;
  font-weight: 700;
  color: var(--kpk-slate-900);
  cursor: pointer;
  user-select: none;
  margin: 0;
  white-space: nowrap;
}

/* Override Download Data trigger to match clean outline style in mockup */
.kpk-toolbar-right {
  display: flex;
  align-items: center;
  gap: 10px;
}
.kpk-toolbar-right .elkpj-exp-trigger {
  height: 40px;
  padding: 0 16px;
  background: var(--kpk-white);
  color: var(--kpk-slate-800);
  border: 1px solid var(--kpk-border-strong);
  border-radius: var(--kpk-radius-sm);
  box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
  font-size: 13.5px;
  font-weight: 600;
}
.kpk-toolbar-right .elkpj-exp-trigger:hover:not(:disabled) {
  background: #f8fafc;
  border-color: var(--kpk-teal);
  color: var(--kpk-teal);
  transform: none;
  box-shadow: 0 1px 4px rgba(15, 107, 88, 0.12);
}
.kpk-toolbar-right .elkpj-exp-trigger i.fa-download {
  color: var(--kpk-slate-600);
}
.kpk-toolbar-right .elkpj-exp-trigger:hover i.fa-download {
  color: var(--kpk-teal);
}

/* Table Card */
.kpk-table-card {
  background: var(--kpk-white);
  border: 1px solid var(--kpk-border);
  border-radius: var(--kpk-radius-md);
  box-shadow: var(--kpk-shadow-card);
  overflow: hidden;
}
.kpk-card-header {
  padding: 18px 22px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 16px;
  flex-wrap: wrap;
  border-bottom: 1px solid var(--kpk-border);
}
.kpk-card-title-group {
  display: flex;
  align-items: center;
  gap: 14px;
}
.kpk-card-icon {
  width: 42px;
  height: 42px;
  border-radius: 10px;
  background: var(--kpk-teal-soft);
  border: 1px solid var(--kpk-teal-border);
  color: var(--kpk-teal);
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 18px;
  flex-shrink: 0;
}
.kpk-card-title {
  font-size: 17px;
  font-weight: 800;
  color: var(--kpk-slate-900);
  margin: 0 0 2px 0;
  letter-spacing: -0.01em;
}
.kpk-card-sub {
  font-size: 13px;
  color: var(--kpk-slate-500);
  margin: 0;
}
.kpk-header-actions {
  display: flex;
  align-items: center;
  gap: 10px;
  flex-wrap: wrap;
}
.kpk-btn-ghost-sm {
  height: 36px;
  padding: 0 12px;
  border: 1px solid var(--kpk-border-strong);
  border-radius: var(--kpk-radius-sm);
  background: var(--kpk-white);
  color: var(--kpk-slate-600);
  font-size: 12.5px;
  font-weight: 600;
  cursor: pointer;
  display: inline-flex;
  align-items: center;
  gap: 6px;
  transition: all 0.15s ease;
}
.kpk-btn-ghost-sm:hover {
  border-color: var(--kpk-teal);
  color: var(--kpk-teal);
  background: var(--kpk-teal-soft);
}
.kpk-btn-primary {
  height: 40px;
  padding: 0 18px;
  border: none;
  border-radius: var(--kpk-radius-sm);
  background: var(--kpk-teal);
  color: #fff;
  font-size: 13.5px;
  font-weight: 700;
  cursor: pointer;
  display: inline-flex;
  align-items: center;
  gap: 8px;
  transition: all 0.15s ease;
  box-shadow: 0 1px 3px rgba(15, 107, 88, 0.25);
  white-space: nowrap;
}
.kpk-btn-primary:hover {
  background: var(--kpk-teal-dark);
  box-shadow: 0 4px 10px rgba(15, 107, 88, 0.28);
}

/* Data Table */
.kpk-table-scroll {
  width: 100%;
  overflow-x: auto;
}
.kpk-table {
  width: 100%;
  min-width: 1080px;
  border-collapse: collapse;
  table-layout: auto;
}
.kpk-table thead th {
  background: var(--kpk-teal-header);
  color: #ffffff;
  font-size: 13px;
  font-weight: 700;
  padding: 15px 14px;
  text-align: left;
  border-right: 1px solid rgba(255, 255, 255, 0.14);
  vertical-align: middle;
  white-space: nowrap;
}
.kpk-table thead th:last-child { border-right: none; }
.kpk-table thead th.col-no {
  width: 54px;
  text-align: center;
}
.kpk-table thead th.col-kebijakan {
  min-width: 230px;
  width: 21%;
}
.kpk-table thead th.col-uraian {
  min-width: 250px;
  width: 23%;
}
.kpk-table thead th.col-indikator {
  min-width: 210px;
}
.kpk-table thead th.col-satuan {
  width: 78px;
  text-align: center;
}
.kpk-table thead th.col-target {
  width: 92px;
  text-align: right;
}
.kpk-table thead th.col-budget {
  width: 148px;
  text-align: right;
}
.kpk-table thead th.col-aksi {
  width: 175px;
  text-align: center;
}

.kpk-table tbody td {
  padding: 14px 14px;
  border-bottom: 1px solid var(--kpk-border);
  border-right: 1px solid #eef2f6;
  vertical-align: top;
  font-size: 13px;
  line-height: 1.5;
  color: var(--kpk-slate-800);
}
.kpk-table tbody td:last-child { border-right: none; }

.kpk-table tbody td.td-no {
  text-align: center;
  color: var(--kpk-slate-600);
  font-weight: 600;
  background: #ffffff;
}
.kpk-table tbody td.td-kebijakan {
  background: #f4faf8;
}
.kpk-table tbody td.td-satuan {
  text-align: center;
  white-space: nowrap;
  color: var(--kpk-slate-600);
  font-weight: 500;
}
.kpk-table tbody td.td-target {
  text-align: right;
  white-space: nowrap;
  font-weight: 700;
  color: var(--kpk-slate-900);
  font-variant-numeric: tabular-nums;
}
.kpk-table tbody td.td-budget {
  text-align: right;
  white-space: nowrap;
  font-weight: 600;
  color: var(--kpk-slate-900);
  font-family: 'Roboto Mono', 'Inter', monospace;
  font-size: 12.5px;
  font-variant-numeric: tabular-nums;
}
.kpk-table tbody td.td-aksi {
  vertical-align: top;
  text-align: left;
  padding: 12px 12px;
}

.kpk-row-program td:not(.td-no):not(.td-kebijakan) {
  background: #ffffff;
}
.kpk-row-kegiatan td:not(.td-no):not(.td-kebijakan) {
  background: #fcfefe;
}
.kpk-row-program:hover td:not(.td-no):not(.td-kebijakan),
.kpk-row-kegiatan:hover td:not(.td-no):not(.td-kebijakan) {
  background: #f8fbfa;
}

/* Hide budget toggle */
.kpk-table-scroll.hide-budget .col-budget,
.kpk-table-scroll.hide-budget .td-budget {
  display: none;
}

/* Guard against sidebar.php global .fa-chevron-down { margin-left: auto; } */
.main-content .fa-chevron-down {
  margin-left: 0 !important;
}

/* Collapse Chevron Button */
.kpk-chevron-btn {
  width: 24px;
  height: 24px;
  padding: 0;
  border-radius: 6px;
  border: 1px solid #cbd5e1;
  background: #ffffff;
  color: var(--kpk-teal);
  display: inline-flex;
  align-items: center;
  justify-content: center;
  font-size: 10px;
  line-height: 1;
  cursor: pointer;
  flex-shrink: 0;
  margin: 0;
  transition: all 0.15s ease;
}
.kpk-chevron-btn:hover {
  background: var(--kpk-teal-soft);
  border-color: var(--kpk-teal);
}
.kpk-chevron-btn i,
.kpk-chevron-btn svg {
  margin: 0 !important;
  display: block;
  transition: transform 0.18s ease;
}
.kpk-chevron-btn.collapsed i,
.kpk-chevron-btn.collapsed svg {
  transform: rotate(-90deg);
}

/* Kebijakan Cell */
.kpk-keb-wrap {
  display: flex;
  align-items: flex-start;
  gap: 10px;
}
.kpk-keb-meta {
  display: flex;
  align-items: center;
  gap: 6px;
  flex-wrap: wrap;
  margin-bottom: 6px;
}
.kpk-badge-keb {
  display: inline-block;
  background: var(--kpk-teal-badge-bg);
  color: var(--kpk-teal-badge-text);
  font-size: 10.5px;
  font-weight: 800;
  letter-spacing: 0.05em;
  padding: 2px 8px;
  border-radius: 5px;
  text-transform: uppercase;
}
.kpk-count-pill {
  display: inline-flex;
  align-items: center;
  gap: 4px;
  font-size: 10.5px;
  font-weight: 700;
  color: #334155;
  background: #ffffff;
  border: 1px solid #cbd5e1;
  border-radius: 999px;
  padding: 1px 7px;
  line-height: 1.5;
  white-space: nowrap;
}
.kpk-count-pill.prog {
  color: #0f6b58;
  border-color: #bfe0d8;
  background: #f0f9f7;
}
.kpk-keb-actions {
  display: flex;
  align-items: center;
  gap: 5px;
  flex-wrap: wrap;
  margin-top: 10px;
  padding-top: 9px;
  border-top: 1px dashed #cde3dc;
}
.kpk-row-program.is-next-prog td:not(.td-no):not(.td-kebijakan) {
  border-top: 2px solid #d5e2df;
}
.kpk-prog-meta {
  display: flex;
  align-items: center;
  gap: 6px;
  flex-wrap: wrap;
  margin-bottom: 5px;
}
.kpk-combo-exists {
  display: inline-block;
  font-size: 10px;
  font-weight: 700;
  color: #0f6b58;
  background: #e6f5f1;
  border: 1px solid #b9e0d7;
  border-radius: 999px;
  padding: 0 6px;
  margin-left: 6px;
  vertical-align: middle;
}
.kpk-btn-secondary {
  height: 40px;
  padding: 0 16px;
  border: 1px solid #007462;
  border-radius: 8px;
  background: #ffffff;
  color: #007462;
  font-size: 13px;
  font-weight: 700;
  cursor: pointer;
  display: inline-flex;
  align-items: center;
  gap: 6px;
  transition: all 0.15s ease;
  white-space: nowrap;
}
.kpk-btn-secondary:hover {
  background: #eef7f5;
  color: #005d4f;
  border-color: #005d4f;
}
.kpk-btn-secondary:disabled {
  opacity: 0.65;
  cursor: wait;
}
.kpk-keb-title {
  font-size: 13.5px;
  font-weight: 700;
  color: var(--kpk-slate-900);
  line-height: 1.42;
}
.kpk-keb-desc {
  font-size: 12px;
  font-weight: 400;
  color: var(--kpk-slate-500);
  line-height: 1.45;
  margin-top: 4px;
}
.kpk-urusan-tag {
  display: inline-block;
  margin-top: 6px;
  font-size: 11px;
  font-weight: 600;
  color: var(--kpk-slate-500);
  background: #ffffff;
  border: 1px solid #dce8e4;
  border-radius: 999px;
  padding: 1px 8px;
}

/* Program / Kegiatan Tree Cell */
.kpk-node-wrap {
  display: flex;
  align-items: flex-start;
  gap: 7px;
}
.kpk-node-wrap.is-kegiatan {
  padding-left: 24px;
}
.kpk-tree-connector {
  color: #94a3b8;
  font-size: 13px;
  line-height: 24px;
  flex-shrink: 0;
  user-select: none;
  font-family: monospace;
}
.kpk-code-badge {
  display: inline-block;
  background: var(--kpk-teal-soft);
  color: var(--kpk-teal);
  border: 1px solid var(--kpk-teal-border);
  font-family: 'Roboto Mono', monospace;
  font-size: 11px;
  font-weight: 700;
  padding: 1px 7px;
  border-radius: 5px;
}
.kpk-code-badge.keg {
  background: #f1f5f9;
  color: #334155;
  border-color: #cbd5e1;
}
.kpk-prog-title {
  font-size: 13px;
  font-weight: 800;
  color: var(--kpk-teal-dark);
  text-transform: uppercase;
  line-height: 1.4;
}
.kpk-keg-title {
  font-size: 13px;
  font-weight: 600;
  color: var(--kpk-slate-800);
  line-height: 1.4;
}
.kpk-rollup-note {
  display: block;
  font-size: 10.5px;
  font-weight: 500;
  color: var(--kpk-slate-500);
  font-family: 'Inter', sans-serif;
  margin-top: 2px;
}
.kpk-collapsed-hint {
  display: inline-flex;
  align-items: center;
  gap: 5px;
  font-size: 12px;
  color: var(--kpk-slate-500);
  font-style: italic;
}

/* Action Buttons inside Table */
.kpk-aksi-stack {
  display: flex;
  flex-direction: column;
  gap: 6px;
}
.kpk-aksi-group {
  display: flex;
  align-items: center;
  gap: 5px;
  flex-wrap: wrap;
}
.kpk-aksi-group.with-divider {
  padding-top: 6px;
  border-top: 1px dashed #e2e8f0;
}
.kpk-btn-act {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 5px;
  height: 30px;
  padding: 0 10px;
  border: 1px solid var(--kpk-border-strong);
  border-radius: 7px;
  background: #ffffff;
  color: var(--kpk-slate-800);
  font-size: 12px;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.15s ease;
  white-space: nowrap;
}
.kpk-btn-act:hover {
  border-color: var(--kpk-teal);
  color: var(--kpk-teal);
  background: var(--kpk-teal-soft);
}
.kpk-btn-act.icon-only {
  width: 30px;
  padding: 0;
  color: var(--kpk-teal);
}
.kpk-btn-act.danger {
  color: var(--kpk-danger);
}
.kpk-btn-act.danger:hover {
  background: var(--kpk-danger-soft);
  border-color: var(--kpk-danger-border);
  color: var(--kpk-danger);
}
.kpk-btn-act-tag {
  font-size: 10px;
  font-weight: 700;
  text-transform: uppercase;
  color: var(--kpk-slate-400);
  letter-spacing: 0.04em;
  width: 100%;
  margin-bottom: -2px;
}

/* Table Footer Summary */
.kpk-table-footer {
  padding: 14px 22px;
  background: #f8fbfa;
  border-top: 1px solid var(--kpk-border);
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 16px;
  flex-wrap: wrap;
}
.kpk-stats-pills {
  display: flex;
  align-items: center;
  gap: 10px;
  flex-wrap: wrap;
}
.kpk-stat-pill {
  font-size: 12.5px;
  color: var(--kpk-slate-600);
  background: #ffffff;
  border: 1px solid var(--kpk-border);
  border-radius: 999px;
  padding: 4px 12px;
}
.kpk-stat-pill strong {
  color: var(--kpk-teal-dark);
  font-weight: 800;
}
.kpk-total-anggaran {
  font-size: 13.5px;
  color: var(--kpk-slate-600);
  display: flex;
  align-items: center;
  gap: 8px;
}
.kpk-total-anggaran strong {
  color: var(--kpk-teal-dark);
  font-family: 'Roboto Mono', monospace;
  font-size: 14.5px;
  font-weight: 700;
}

/* Empty State */
.kpk-empty-cell {
  text-align: center !important;
  padding: 64px 24px !important;
  color: var(--kpk-slate-500) !important;
}
.kpk-empty-icon {
  width: 58px;
  height: 58px;
  border-radius: 14px;
  background: var(--kpk-teal-soft);
  color: var(--kpk-teal);
  display: inline-flex;
  align-items: center;
  justify-content: center;
  font-size: 24px;
  margin-bottom: 12px;
}
.kpk-empty-title {
  font-size: 16px;
  font-weight: 800;
  color: var(--kpk-slate-900);
  margin-bottom: 5px;
}
.kpk-empty-desc {
  font-size: 13.5px;
  color: var(--kpk-slate-500);
  max-width: 460px;
  margin: 0 auto 16px;
}

/* Modals */
body.kpk-modal-open {
  overflow: hidden !important;
}
.kpk-modal-overlay {
  position: fixed;
  inset: 0;
  background: rgba(15, 23, 42, 0.52);
  backdrop-filter: blur(2.5px);
  display: none;
  align-items: center;
  justify-content: center;
  padding: 76px 16px 20px;
  overflow: hidden;
  z-index: 999999 !important;
}
.kpk-modal-overlay.open { display: flex; }
.kpk-modal-box {
  background: #ffffff;
  width: 100%;
  max-width: 620px;
  border-radius: var(--kpk-radius-lg);
  box-shadow: var(--kpk-shadow-modal);
  padding: 24px 28px;
  position: relative;
  animation: kpkModalIn 0.18s ease-out;
}
.kpk-modal-box.sm { max-width: 440px; }
/* Clean Modal Style (sesuai referensi form Kebijakan & Program) */
.kpk-modal-box.clean {
  max-width: 660px;
  max-height: calc(100vh - 96px);
  padding: 0;
  overflow: hidden;
  border-radius: 14px;
  display: flex;
  flex-direction: column;
}
.kpk-modal-box.clean > form {
  display: flex;
  flex-direction: column;
  min-height: 0;
  flex: 1 1 auto;
  margin: 0;
}
.kpk-modal-clean-header {
  display: flex;
  align-items: flex-start;
  justify-content: space-between;
  gap: 16px;
  padding: 18px 24px 15px;
  border-bottom: 1px solid #e5eaec;
  background: #ffffff;
  flex-shrink: 0;
}
.kpk-modal-clean-title {
  font-size: 20px;
  font-weight: 800;
  color: #0e2a28;
  margin: 0 0 3px 0;
  letter-spacing: -0.015em;
  line-height: 1.25;
}
.kpk-modal-clean-sub {
  font-size: 13.5px;
  color: #556967;
  margin: 0;
}
.kpk-modal-clean-close {
  border: none;
  background: transparent;
  color: #4b615f;
  font-size: 22px;
  line-height: 1;
  padding: 4px;
  cursor: pointer;
  border-radius: 6px;
  transition: color 0.15s, background 0.15s;
}
.kpk-modal-clean-close:hover {
  color: #0e2a28;
  background: #f1f5f4;
}
.kpk-modal-clean-body {
  padding: 18px 24px 20px;
  background: #ffffff;
}
.kpk-modal-clean-body.scrollable {
  flex: 1 1 auto;
  min-height: 0;
  overflow-y: auto;
  scrollbar-width: thin;
  scrollbar-color: #cbd5e1 transparent;
}
.kpk-modal-clean-body.scrollable::-webkit-scrollbar {
  width: 7px;
}
.kpk-modal-clean-body.scrollable::-webkit-scrollbar-thumb {
  background: #cbd5e1;
  border-radius: 999px;
}
.kpk-modal-clean-body.scrollable::-webkit-scrollbar-track {
  background: transparent;
}
.kpk-modal-clean-body .kpk-form-group {
  margin-bottom: 15px;
}
.kpk-modal-clean-body .kpk-form-group:last-child {
  margin-bottom: 0;
}
.kpk-modal-clean-body .kpk-form-group label {
  display: block;
  font-size: 13px;
  font-weight: 700;
  color: #0e2a28;
  margin: 0 0 6px 0;
  line-height: 1.3;
}
.kpk-modal-clean-body .kpk-input {
  height: 42px;
  padding: 0 13px;
  border: 1px solid #cfd8dc;
  border-radius: 9px;
  font-size: 13.5px;
  color: #0e2a28;
  line-height: 1.4;
}
.kpk-modal-clean-body .kpk-textarea {
  min-height: 96px;
  padding: 10px 13px;
  border: 1px solid #cfd8dc;
  border-radius: 9px;
  font-size: 13.5px;
  color: #0e2a28;
  line-height: 1.45;
}
.kpk-modal-clean-body .kpk-textarea.kpk-preview-textarea {
  min-height: 42px;
  height: auto;
  resize: none;
  padding: 9px 13px;
  line-height: 1.42;
}
.kpk-modal-clean-body .kpk-input::placeholder,
.kpk-modal-clean-body .kpk-textarea::placeholder {
  color: #94a3b8;
}
.kpk-search-wrap {
  position: relative;
  display: flex;
  align-items: center;
}
.kpk-search-wrap .kpk-search-ico {
  position: absolute;
  left: 13px;
  color: #64748b;
  font-size: 13px;
  pointer-events: none;
}
.kpk-search-wrap .kpk-input {
  padding-left: 36px;
  padding-right: 34px;
}
.kpk-search-clear {
  position: absolute;
  right: 8px;
  width: 24px;
  height: 24px;
  border: none;
  border-radius: 50%;
  background: transparent;
  color: #64748b;
  font-size: 15px;
  line-height: 1;
  cursor: pointer;
  display: none;
  align-items: center;
  justify-content: center;
}
.kpk-search-clear:hover {
  background: #e2e8f0;
  color: #0f172a;
}
.kpk-search-clear.show { display: inline-flex; }
.kpk-currency-wrap {
  position: relative;
  display: flex;
  align-items: center;
}
.kpk-currency-prefix {
  position: absolute;
  left: 1px;
  top: 1px;
  bottom: 1px;
  width: 44px;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  font-size: 13px;
  font-weight: 700;
  color: #475569;
  background: #f1f5f4;
  border-right: 1px solid #d5dfe2;
  border-radius: 8px 0 0 8px;
  pointer-events: none;
}
.kpk-currency-wrap .kpk-input {
  padding-left: 56px;
  font-family: 'Roboto Mono', 'Inter', monospace;
  font-size: 13.5px;
  font-weight: 600;
  font-variant-numeric: tabular-nums;
}
.kpk-modal-clean-footer {
  display: flex;
  justify-content: flex-end;
  align-items: center;
  gap: 10px;
  padding: 13px 24px;
  background: #f7faf9;
  border-top: 1px solid #e5eaec;
  flex-shrink: 0;
}
.kpk-modal-clean-footer .kpk-btn-cancel {
  height: 40px;
  padding: 0 18px;
  border-radius: 8px;
  font-size: 13.5px;
  font-weight: 600;
  color: #0e2a28;
  border-color: #cfd8dc;
}
.kpk-modal-clean-footer .kpk-btn-primary {
  height: 40px;
  padding: 0 20px;
  border-radius: 8px;
  background: #007462;
  font-size: 13.5px;
  font-weight: 700;
  box-shadow: none;
}
.kpk-modal-clean-footer .kpk-btn-primary:hover {
  background: #005d4f;
  box-shadow: 0 3px 8px rgba(0, 116, 98, 0.22);
}
.kpk-modal-clean-body .kpk-parent-banner {
  background: #eef7f5;
  border: 1px solid #d2e8e2;
  border-radius: 10px;
  padding: 11px 15px;
  margin-bottom: 16px;
}
.kpk-modal-clean-body .kpk-parent-banner-label {
  font-size: 11.5px;
  font-weight: 700;
  color: #0f6b58;
  text-transform: uppercase;
  letter-spacing: 0.04em;
  margin-bottom: 3px;
}
.kpk-modal-clean-body .kpk-parent-banner-text {
  font-size: 13.5px;
  font-weight: 700;
  color: #0e2a28;
  line-height: 1.4;
}
.kpk-parent-subrow {
  margin-top: 9px;
  padding-top: 9px;
  border-top: 1px dashed #c4dfd8;
}
.kpk-nomen-card {
  background: #f9fcfb;
  border: 1px solid #d7e5e2;
  border-radius: 12px;
  padding: 15px 16px;
  margin-bottom: 16px;
}
.kpk-nomen-card .kpk-form-group {
  margin-bottom: 12px;
}
.kpk-nomen-card .kpk-form-group:last-child {
  margin-bottom: 0;
}
/* Single Searchable Dropdown (Combobox) for Nomenklatur Program */
.kpk-combo {
  position: relative;
  width: 100%;
}
.kpk-combo-trigger {
  width: 100%;
  min-height: 44px;
  padding: 7px 62px 7px 13px;
  border: 1px solid #cfd8dc;
  border-radius: 9px;
  background: #ffffff;
  color: #0e2a28;
  font-family: inherit;
  font-size: 13.5px;
  line-height: 1.35;
  text-align: left;
  cursor: pointer;
  display: flex;
  align-items: center;
  gap: 8px;
  transition: border-color 0.15s, box-shadow 0.15s;
}
.kpk-combo-trigger:hover {
  border-color: #94a3b8;
}
.kpk-combo.open .kpk-combo-trigger,
.kpk-combo-trigger:focus {
  outline: none;
  border-color: var(--kpk-teal);
  box-shadow: 0 0 0 3px rgba(15, 107, 88, 0.12);
}
.kpk-combo-value {
  display: block;
  width: 100%;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}
.kpk-combo-value.placeholder {
  color: #94a3b8;
  font-weight: 400;
}
.kpk-combo-code {
  display: inline-block;
  font-family: 'Roboto Mono', monospace;
  font-size: 11.5px;
  font-weight: 700;
  color: var(--kpk-teal);
  background: var(--kpk-teal-soft);
  border: 1px solid var(--kpk-teal-border);
  border-radius: 5px;
  padding: 1px 6px;
  margin-right: 7px;
  vertical-align: middle;
}
.kpk-combo-clear {
  position: absolute;
  right: 32px;
  top: 50%;
  transform: translateY(-50%);
  width: 22px;
  height: 22px;
  border: none;
  border-radius: 50%;
  background: transparent;
  color: #64748b;
  font-size: 15px;
  line-height: 1;
  cursor: pointer;
  display: none;
  align-items: center;
  justify-content: center;
  z-index: 2;
}
.kpk-combo-clear:hover {
  background: #e2e8f0;
  color: #0f172a;
}
.kpk-combo-clear.show { display: inline-flex; }
.kpk-combo-caret {
  position: absolute;
  right: 13px;
  top: 50%;
  transform: translateY(-50%);
  color: #64748b;
  font-size: 11px;
  pointer-events: none;
  transition: transform 0.18s ease;
}
.kpk-combo.open .kpk-combo-caret {
  transform: translateY(-50%) rotate(180deg);
  color: var(--kpk-teal);
}
.kpk-combo-panel {
  display: none;
  position: absolute;
  top: calc(100% + 5px);
  left: 0;
  right: 0;
  background: #ffffff;
  border: 1px solid #cbd5e1;
  border-radius: 10px;
  box-shadow: 0 14px 34px -8px rgba(15, 23, 42, 0.22);
  z-index: 50;
  overflow: hidden;
}
.kpk-combo.open .kpk-combo-panel {
  display: block;
}
.kpk-combo-search-box {
  padding: 9px 10px;
  border-bottom: 1px solid #e5eaec;
  background: #f8fbfa;
}
.kpk-combo-search-box .kpk-search-wrap .kpk-input {
  height: 36px;
  font-size: 13px;
  border-radius: 7px;
  background: #ffffff;
}
.kpk-combo-list {
  max-height: 230px;
  overflow-y: auto;
  padding: 5px;
  scrollbar-width: thin;
  scrollbar-color: #cbd5e1 transparent;
}
.kpk-combo-list::-webkit-scrollbar { width: 6px; }
.kpk-combo-list::-webkit-scrollbar-thumb {
  background: #cbd5e1;
  border-radius: 999px;
}
.kpk-combo-item {
  display: flex;
  align-items: flex-start;
  justify-content: space-between;
  gap: 8px;
  padding: 8px 10px;
  border-radius: 7px;
  cursor: pointer;
  transition: background 0.12s ease;
}
.kpk-combo-item:hover,
.kpk-combo-item.highlighted {
  background: #eef7f5;
}
.kpk-combo-item.selected {
  background: #e3f3ef;
}
.kpk-combo-item-main {
  min-width: 0;
  flex: 1;
}
.kpk-combo-item-top {
  font-size: 13px;
  font-weight: 600;
  color: #0e2a28;
  line-height: 1.38;
}
.kpk-combo-item-sub {
  font-size: 11.5px;
  color: #64748b;
  margin-top: 2px;
  line-height: 1.3;
}
.kpk-combo-item-check {
  color: #007462;
  font-size: 12px;
  margin-top: 3px;
  flex-shrink: 0;
}
.kpk-combo-empty {
  padding: 18px 12px;
  text-align: center;
  font-size: 12.5px;
  color: #64748b;
}
.kpk-catalog-count {
  font-size: 12px;
  color: #64748b;
  margin-top: 6px;
}
.kpk-catalog-count.loading {
  color: var(--kpk-teal);
}
.kpk-nomen-preview-grid {
  display: grid;
  grid-template-columns: 145px 1fr;
  gap: 12px;
  margin-top: 12px;
  align-items: start;
}
.kpk-readonly-field {
  background: #f1f5f4 !important;
  color: #1e293b !important;
  border-color: #d5e0de !important;
  cursor: default;
}
.kpk-readonly-field.mono {
  font-family: 'Roboto Mono', monospace;
  font-size: 13px;
  font-weight: 600;
}
.kpk-status-row {
  display: flex;
  align-items: center;
  gap: 10px;
  flex-wrap: wrap;
}
.kpk-modal-clean-body .kpk-form-group label.kpk-status-pill {
  position: relative;
  display: inline-flex !important;
  align-items: center !important;
  justify-content: center;
  gap: 8px;
  height: 40px;
  padding: 0 16px;
  border: 1px solid #cfd8dc;
  border-radius: 9px;
  background: #ffffff;
  color: #0e2a28;
  font-size: 13.5px;
  font-weight: 600;
  cursor: pointer;
  user-select: none;
  transition: all 0.15s ease;
  margin: 0 !important;
  line-height: 1;
  width: auto;
}
.kpk-modal-clean-body .kpk-form-group label.kpk-status-pill input[type="radio"] {
  appearance: none;
  -webkit-appearance: none;
  -moz-appearance: none;
  position: relative;
  width: 16px;
  height: 16px;
  border: 1.8px solid #94a3b8;
  border-radius: 50%;
  background: #ffffff;
  margin: 0 !important;
  padding: 0;
  flex-shrink: 0;
  cursor: pointer;
  transition: border-color 0.15s ease, background-color 0.15s ease;
}
.kpk-modal-clean-body .kpk-form-group label.kpk-status-pill input[type="radio"]:checked {
  border-color: #007462;
  background: #ffffff;
}
.kpk-modal-clean-body .kpk-form-group label.kpk-status-pill input[type="radio"]:checked::after {
  content: '';
  position: absolute;
  top: 50%;
  left: 50%;
  width: 8px;
  height: 8px;
  border-radius: 50%;
  background: #007462;
  transform: translate(-50%, -50%);
}
.kpk-modal-clean-body .kpk-form-group label.kpk-status-pill input[type="radio"]:focus {
  outline: none;
  box-shadow: 0 0 0 3px rgba(0, 116, 98, 0.15);
}
.kpk-modal-clean-body .kpk-form-group label.kpk-status-pill:hover {
  border-color: #007462;
  background: #f3faf8;
}
.kpk-modal-clean-body .kpk-form-group label.kpk-status-pill.active {
  border-color: #007462;
  background: #eef7f5;
  color: #005d4f;
}
.kpk-status-reset {
  border: none;
  background: transparent;
  color: #64748b;
  font-size: 12px;
  font-weight: 600;
  cursor: pointer;
  padding: 4px 8px;
  border-radius: 6px;
  display: none;
}
.kpk-status-reset:hover {
  background: #f1f5f9;
  color: #0f172a;
}
.kpk-status-reset.show { display: inline-flex; align-items: center; gap: 4px; }
.kpk-info-dot {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 20px;
  height: 20px;
  border-radius: 50%;
  border: 1px solid #94a3b8;
  color: #64748b;
  font-size: 11px;
  font-weight: 700;
  cursor: help;
}
.kpk-status-hint {
  font-size: 12px;
  color: #64748b;
  margin-top: 7px;
}
.kpk-ind-status-badge {
  display: inline-flex;
  align-items: center;
  gap: 4px;
  margin-top: 5px;
  padding: 1px 7px;
  border-radius: 999px;
  font-size: 10.5px;
  font-weight: 700;
}
.kpk-ind-status-badge.positif {
  background: #ecfdf5;
  color: #047857;
  border: 1px solid #a7f3d0;
}
.kpk-ind-status-badge.negatif {
  background: #fef2f2;
  color: #b91c1c;
  border: 1px solid #fecaca;
}
@keyframes kpkModalIn {
  from { opacity: 0; transform: translateY(10px) scale(0.98); }
  to { opacity: 1; transform: translateY(0) scale(1); }
}
.kpk-modal-header {
  display: flex;
  align-items: flex-start;
  justify-content: space-between;
  gap: 14px;
  padding-bottom: 14px;
  border-bottom: 1px solid var(--kpk-border);
  margin-bottom: 18px;
}
.kpk-modal-header-left {
  display: flex;
  align-items: flex-start;
  gap: 12px;
}
.kpk-modal-ico {
  width: 40px;
  height: 40px;
  border-radius: 10px;
  background: var(--kpk-teal-soft);
  color: var(--kpk-teal);
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 17px;
  flex-shrink: 0;
}
.kpk-modal-ico.danger {
  background: var(--kpk-danger-soft);
  color: var(--kpk-danger);
}
.kpk-modal-title {
  font-size: 17px;
  font-weight: 800;
  color: var(--kpk-slate-900);
  margin: 0 0 2px;
}
.kpk-modal-sub {
  font-size: 12.5px;
  color: var(--kpk-slate-500);
  margin: 0;
}
.kpk-modal-close {
  width: 32px;
  height: 32px;
  border: 1px solid var(--kpk-border);
  background: #fff;
  color: var(--kpk-slate-600);
  border-radius: 7px;
  font-size: 18px;
  line-height: 1;
  cursor: pointer;
}
.kpk-modal-close:hover { background: #f1f5f9; color: var(--kpk-slate-900); }

.kpk-parent-banner {
  background: var(--kpk-teal-soft);
  border: 1px solid var(--kpk-teal-border);
  border-radius: var(--kpk-radius-sm);
  padding: 10px 14px;
  margin-bottom: 16px;
}
.kpk-parent-banner-label {
  font-size: 10.5px;
  font-weight: 800;
  text-transform: uppercase;
  letter-spacing: 0.05em;
  color: var(--kpk-teal);
  margin-bottom: 2px;
}
.kpk-parent-banner-text {
  font-size: 13px;
  font-weight: 700;
  color: var(--kpk-slate-900);
}

.kpk-form-group {
  margin-bottom: 14px;
}
.kpk-form-group label {
  display: block;
  font-size: 12.5px;
  font-weight: 700;
  color: var(--kpk-slate-800);
  margin-bottom: 5px;
}
.kpk-req { color: var(--kpk-danger); }
.kpk-input, .kpk-textarea {
  width: 100%;
  border: 1px solid var(--kpk-border-strong);
  border-radius: var(--kpk-radius-sm);
  padding: 9px 12px;
  font-family: inherit;
  font-size: 13.5px;
  color: var(--kpk-slate-800);
  background: #ffffff;
  outline: none;
  transition: border-color 0.15s, box-shadow 0.15s;
}
.kpk-textarea { min-height: 76px; resize: vertical; line-height: 1.45; }
.kpk-input:focus, .kpk-textarea:focus {
  border-color: var(--kpk-teal);
  box-shadow: 0 0 0 3px rgba(15, 107, 88, 0.12);
}
.kpk-form-grid-2 {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 12px;
}
.kpk-form-grid-3 {
  display: grid;
  grid-template-columns: 1fr 1fr 1.4fr;
  gap: 12px;
}
.kpk-input-hint {
  font-size: 11.5px;
  color: var(--kpk-slate-500);
  margin-top: 4px;
}

.kpk-modal-footer {
  display: flex;
  justify-content: flex-end;
  gap: 10px;
  padding-top: 14px;
  border-top: 1px solid var(--kpk-border);
  margin-top: 18px;
}
.kpk-btn-cancel {
  height: 38px;
  padding: 0 16px;
  border: 1px solid var(--kpk-border-strong);
  border-radius: var(--kpk-radius-sm);
  background: #ffffff;
  color: var(--kpk-slate-700, #334155);
  font-size: 13px;
  font-weight: 600;
  cursor: pointer;
}
.kpk-btn-cancel:hover { background: #f8fafc; }
.kpk-btn-danger {
  height: 38px;
  padding: 0 18px;
  border: none;
  border-radius: var(--kpk-radius-sm);
  background: var(--kpk-danger);
  color: #ffffff;
  font-size: 13px;
  font-weight: 700;
  cursor: pointer;
  display: inline-flex;
  align-items: center;
  gap: 6px;
}
.kpk-btn-danger:hover { background: #b91c1c; }

/* Toast */
.kpk-toast-container {
  position: fixed;
  bottom: 24px;
  right: 24px;
  display: flex;
  flex-direction: column;
  gap: 10px;
  z-index: 1200000;
}
.kpk-toast {
  background: var(--kpk-slate-900);
  color: #fff;
  padding: 12px 18px;
  border-radius: 9px;
  font-size: 13px;
  font-weight: 600;
  display: flex;
  align-items: center;
  gap: 10px;
  box-shadow: 0 10px 25px rgba(0, 0, 0, 0.25);
  border-left: 4px solid #10b981;
  opacity: 0;
  transform: translateY(10px);
  transition: all 0.22s ease;
}
.kpk-toast.show { opacity: 1; transform: translateY(0); }
.kpk-toast.error { border-left-color: #ef4444; }

@media (max-width: 768px) {
  .main-content { padding: 18px 16px 60px; }
  .kpk-page-title { font-size: 22px; }
  .kpk-form-grid-2, .kpk-form-grid-3 { grid-template-columns: 1fr; }
  .kpk-select-urusan { min-width: 100%; }
}
</style>

<div class="main-content">
  <!-- Filter Wilayah Top (Sebelum Login & Saat Login Sebagai Daerah) -->
  <?php if (!$IsLoggedIn || !empty($IsDaerah)) {
    $provKodeCurrent = !empty($KodeWilayah) ? substr($KodeWilayah, 0, 2) : '';
    $ListKabKotaTop = [];
    if (!empty($provKodeCurrent)) {
        $ListKabKotaTop = $this->db
            ->select('Kode, Nama')
            ->from('kodewilayah')
            ->where('Kode LIKE', $provKodeCurrent . '.%')
            ->where('LENGTH(REPLACE(Kode, ".", "")) = 4', null, false)
            ->order_by('Nama', 'ASC')
            ->get()
            ->result_array();
    }
  ?>
    <div class="kpk-wilayah-card">
      <div class="kpk-wilayah-title">
        <i class="fa fa-filter"></i> <?= empty($IsLoggedIn) ? 'Filter Wilayah &amp; Perangkat Daerah' : 'Filter Perangkat Daerah' ?>
      </div>
      <div class="kpk-wilayah-grid">
        <?php if (empty($IsLoggedIn)): ?>
          <div class="kpk-wilayah-field">
            <label>Provinsi</label>
            <select id="selProvinsiTop">
              <option value="">Pilih Provinsi</option>
              <?php if (!empty($Provinsi)) { foreach ($Provinsi as $prov) { ?>
                <option value="<?= html_escape($prov['Kode']) ?>" <?= (!empty($provKodeCurrent) && $provKodeCurrent == $prov['Kode']) ? 'selected' : '' ?>>
                  <?= html_escape($prov['Nama']) ?>
                </option>
              <?php }} ?>
            </select>
          </div>
          <div class="kpk-wilayah-field">
            <label>Kabupaten / Kota</label>
            <select id="selKabKotaTop">
              <option value="">Pilih Kab/Kota</option>
              <?php if (!empty($ListKabKotaTop)) { foreach ($ListKabKotaTop as $kab) { ?>
                <option value="<?= html_escape($kab['Kode']) ?>" <?= (!empty($KodeWilayah) && $KodeWilayah == $kab['Kode']) ? 'selected' : '' ?>>
                  <?= html_escape($kab['Nama']) ?>
                </option>
              <?php }} ?>
            </select>
          </div>
        <?php else: ?>
          <input type="hidden" id="selProvinsiTop" value="<?= html_escape($provKodeCurrent) ?>">
          <input type="hidden" id="selKabKotaTop" value="<?= html_escape($KodeWilayah) ?>">
        <?php endif; ?>

        <div class="kpk-wilayah-field" id="grpInstansiTop" style="flex: 1.25; <?= (!empty($IsLoggedIn) || !empty($KodeWilayah)) ? '' : 'display:none;' ?>">
          <label>Perangkat Daerah / Instansi</label>
          <select id="selInstansiTop">
            <option value="">-- Pilih Perangkat Daerah --</option>
            <?php if (!empty($ListInstansi)) { foreach ($ListInstansi as $ins) { ?>
              <option value="<?= (int)$ins['id'] ?>" <?= ((int)$filterInstansi === (int)$ins['id']) ? 'selected' : '' ?>>
                <?= html_escape($ins['nama']) ?>
              </option>
            <?php }} ?>
          </select>
        </div>

        <div>
          <button type="button" id="btnFilterWilayahTop" class="kpk-btn-apply">
            <i class="fa fa-search"></i> <?= empty($IsLoggedIn) ? 'Terapkan Wilayah' : 'Terapkan Filter' ?>
          </button>
        </div>
      </div>
    </div>
  <?php } ?>

  <!-- Page Header -->
  <div class="kpk-page-header">
    <div class="kpk-eyebrow">E-LKPJ Perangkat Daerah</div>
    <h1 class="kpk-page-title">Penginputan Kebijakan, Program, dan Kegiatan</h1>
    <p class="kpk-page-subtitle">Pengelolaan hierarki kebijakan, program, dan kegiatan perangkat daerah beserta indikator kinerja, target, dan anggaran.</p>
  </div>

  <!-- Filter Toolbar Card -->
  <div class="kpk-toolbar-card">
    <div class="kpk-toolbar-left">
      <div class="kpk-filter-field">
        <label for="selTahun">Tahun</label>
        <div class="kpk-select-wrap">
          <i class="fa fa-calendar kpk-select-ico"></i>
          <select id="selTahun" class="kpk-select kpk-select-tahun">
            <?php foreach ($listTahun as $th): ?>
              <option value="<?= (int)$th ?>" <?= ((int)$th === $tahunAktif) ? 'selected' : '' ?>><?= (int)$th ?></option>
            <?php endforeach; ?>
          </select>
          <i class="fa fa-chevron-down kpk-select-chev"></i>
        </div>
      </div>

      <div class="kpk-filter-field">
        <label for="selUrusan">Urusan Pemerintahan</label>
        <div class="kpk-select-wrap">
          <svg class="kpk-select-ico" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <polygon points="12 2 2 7 12 12 22 7 12 2"></polygon>
            <polyline points="2 17 12 22 22 17"></polyline>
            <polyline points="2 12 12 17 22 12"></polyline>
          </svg>
          <select id="selUrusan" class="kpk-select kpk-select-urusan">
            <?php foreach ($listUrusan as $ur): ?>
              <option value="<?= html_escape($ur) ?>" <?= ($ur === $filterUrusan) ? 'selected' : '' ?>><?= html_escape($ur) ?></option>
            <?php endforeach; ?>
          </select>
          <i class="fa fa-chevron-down kpk-select-chev"></i>
        </div>
      </div>

      <input type="hidden" id="selInstansi" value="<?= (int)$filterInstansi ?>" data-nama="<?php
        $activeInstNama = '';
        if (!empty($ListInstansi)) {
          foreach ($ListInstansi as $ins) {
            if ((int)$ins['id'] === (int)$filterInstansi) { $activeInstNama = $ins['nama']; break; }
          }
        }
        echo html_escape($activeInstNama);
      ?>">

      <div class="kpk-toggle-wrap">
        <label class="kpk-switch">
          <input type="checkbox" id="toggleAnggaran" checked>
          <span class="kpk-slider"></span>
        </label>
        <label for="toggleAnggaran" class="kpk-toggle-label">Tampilkan Anggaran</label>
      </div>
    </div>

    <div class="kpk-toolbar-right">
      <?php
        $this->load->view('Daerah/_elkpj_export_buttons', [
          'export_id' => 'kpkExport',
          'export_bab' => 'Kebijakan_Program_Kegiatan',
          'export_title' => 'Penginputan Kebijakan, Program, dan Kegiatan',
          'export_subtitle' => 'Pengelolaan hierarki kebijakan, program, dan kegiatan perangkat daerah beserta indikator kinerja, target, dan anggaran.',
          'export_wilayah' => $NamaWilayah ?? 'Pemerintah Daerah',
          'export_tahun' => $tahunAktif,
          'export_tahun_selector' => '#selTahun',
          'export_instansi_selector' => '#selInstansi',
          'export_custom_collector' => 'kpkCollectExportSections'
        ]);
      ?>
    </div>
  </div>

  <!-- Table Card -->
  <div class="kpk-table-card">
    <div class="kpk-card-header">
      <div class="kpk-card-title-group">
        <div class="kpk-card-icon"><i class="fa fa-table"></i></div>
        <div>
          <h2 class="kpk-card-title">Daftar Kebijakan, Program, dan Kegiatan</h2>
          <p class="kpk-card-sub" id="kpkCardSubtitle">Hierarki perencanaan perangkat daerah &middot; Tahun <?= (int)$tahunAktif ?></p>
        </div>
      </div>

      <div class="kpk-header-actions">
        <button type="button" class="kpk-btn-ghost-sm" id="btnToggleAll" title="Expand atau Collapse semua baris">
          <i class="fa fa-compress"></i> <span>Tutup Semua</span>
        </button>
        <?php if ($canCrud): ?>
          <button type="button" class="kpk-btn-primary" id="btnAddKebijakan">
            <i class="fa fa-plus"></i> Tambah Kebijakan
          </button>
        <?php else: ?>
          <span style="display:inline-flex; align-items:center; gap:6px; height:36px; padding:0 12px; border-radius:8px; background:#f1f5f9; border:1px solid #cbd5e1; color:#475569; font-size:12.5px; font-weight:600;">
            <i class="fa fa-eye"></i> Mode Lihat Saja
          </span>
        <?php endif; ?>
      </div>
    </div>

    <div class="kpk-table-scroll" id="kpkTableScroll">
      <table class="kpk-table" id="kpkMainTable">
        <thead>
          <tr>
            <th class="col-no">No.</th>
            <th class="col-kebijakan">Kebijakan</th>
            <th class="col-uraian">Uraian Program / Kegiatan</th>
            <th class="col-indikator">Indikator</th>
            <th class="col-satuan">Satuan</th>
            <th class="col-target">Target</th>
            <th class="col-budget">Anggaran (Rp)</th>
            <?php if ($canCrud): ?>
              <th class="col-aksi">Aksi</th>
            <?php endif; ?>
          </tr>
        </thead>
        <tbody id="tbodyKPK">
          <!-- Rendered via JS -->
        </tbody>
      </table>
    </div>

    <div class="kpk-table-footer" id="kpkTableFooter">
      <div class="kpk-stats-pills">
        <span class="kpk-stat-pill">Kebijakan: <strong id="statKebijakan"><?= (int)$summary['total_kebijakan'] ?></strong></span>
        <span class="kpk-stat-pill">Program: <strong id="statProgram"><?= (int)$summary['total_program'] ?></strong></span>
        <span class="kpk-stat-pill">Kegiatan: <strong id="statKegiatan"><?= (int)$summary['total_kegiatan'] ?></strong></span>
      </div>
      <div class="kpk-total-anggaran col-budget" id="statAnggaranWrap">
        <span>Total Anggaran:</span>
        <strong id="statAnggaran">Rp <?= number_format((float)$summary['total_anggaran'], 0, ',', '.') ?></strong>
      </div>
    </div>
  </div>
</div>

<!-- ============================================================== -->
<!-- MODAL: TAMBAH / EDIT KEBIJAKAN                                 -->
<!-- ============================================================== -->
<div class="kpk-modal-overlay" id="modalKebijakan">
  <div class="kpk-modal-box clean">
    <div class="kpk-modal-clean-header">
      <div>
        <h3 class="kpk-modal-clean-title" id="modalKebTitle">Tambah Kebijakan</h3>
        <p class="kpk-modal-clean-sub" id="modalKebSub">Lengkapi informasi di bawah ini.</p>
      </div>
      <button type="button" class="kpk-modal-clean-close" data-close="modalKebijakan" aria-label="Tutup">&times;</button>
    </div>

    <form id="formKebijakan" autocomplete="off">
      <input type="hidden" id="kebId" value="0">

      <div class="kpk-modal-clean-body">
        <div class="kpk-form-group">
          <label for="kebUraian">Nama Kebijakan <span class="kpk-req">*</span></label>
          <input type="text" id="kebUraian" class="kpk-input" placeholder="Masukkan nama kebijakan" required>
        </div>

        <div class="kpk-form-group">
          <label for="kebDeskripsi">Uraian / Deskripsi Kebijakan</label>
          <textarea id="kebDeskripsi" class="kpk-textarea" placeholder="Masukkan uraian kebijakan"></textarea>
        </div>
      </div>

      <div class="kpk-modal-clean-footer">
        <button type="button" class="kpk-btn-cancel" data-close="modalKebijakan">Batal</button>
        <button type="submit" class="kpk-btn-primary" id="btnSaveKebijakan">
          <i class="fa fa-check"></i> Simpan Kebijakan
        </button>
      </div>
    </form>
  </div>
</div>

<!-- ============================================================== -->
<!-- MODAL: TAMBAH / EDIT PROGRAM ATAU KEGIATAN                     -->
<!-- ============================================================== -->
<div class="kpk-modal-overlay" id="modalNode">
  <div class="kpk-modal-box clean">
    <div class="kpk-modal-clean-header">
      <div>
        <h3 class="kpk-modal-clean-title" id="modalNodeTitle">Tambah Program</h3>
        <p class="kpk-modal-clean-sub" id="modalNodeSub">Lengkapi informasi di bawah ini.</p>
      </div>
      <button type="button" class="kpk-modal-clean-close" data-close="modalNode" aria-label="Tutup">&times;</button>
    </div>

    <form id="formNode" autocomplete="off">
      <input type="hidden" id="nodeId" value="0">
      <input type="hidden" id="nodeTipe" value="program">
      <input type="hidden" id="nodeParentId" value="0">
      <input type="hidden" id="nodeUrusan" value="">

      <div class="kpk-modal-clean-body scrollable">
        <div class="kpk-parent-banner" id="nodeParentBanner">
          <div class="kpk-parent-banner-label" id="nodeParentLabel">Kebijakan Induk</div>
          <div class="kpk-parent-banner-text" id="nodeParentText">-</div>
          <div class="kpk-parent-subrow" id="nodeParentSubRow" style="display:none;">
            <div class="kpk-parent-banner-label" id="nodeParentSubLabel">Program Induk</div>
            <div class="kpk-parent-banner-text" id="nodeParentSubText">-</div>
          </div>
        </div>

        <!-- Panel Katalog Nomenklatur (Program & Kegiatan) -->
        <div class="kpk-nomen-card" id="nomenCatalogSection">
          <div class="kpk-form-group">
            <label id="lblPilihCatalog">Pilih Program <span class="kpk-req">*</span></label>
            <div class="kpk-combo" id="programCombo">
              <button type="button" class="kpk-combo-trigger" id="programComboTrigger" aria-haspopup="listbox" aria-expanded="false">
                <span class="kpk-combo-value placeholder" id="programComboValue">Pilih atau cari program dari katalog</span>
              </button>
              <button type="button" class="kpk-combo-clear" id="programComboClear" title="Hapus pilihan">&times;</button>
              <i class="fa fa-chevron-down kpk-combo-caret"></i>

              <div class="kpk-combo-panel" id="programComboPanel">
                <div class="kpk-combo-search-box">
                  <div class="kpk-search-wrap">
                    <i class="fa fa-search kpk-search-ico"></i>
                    <input type="text" id="nodeCariProgram" class="kpk-input" placeholder="Cari berdasarkan kode, nama, atau bidang..." autocomplete="off">
                    <button type="button" class="kpk-search-clear" id="btnClearCariProgram" title="Bersihkan pencarian">&times;</button>
                  </div>
                </div>
                <div class="kpk-combo-list" id="programComboList" role="listbox"></div>
              </div>
            </div>
            <input type="hidden" id="nodeSelectProgram" value="">
            <div class="kpk-catalog-count" id="nodeCatalogCount">Memuat katalog nomenklatur...</div>
          </div>

          <div class="kpk-nomen-preview-grid">
            <div class="kpk-form-group" style="margin-bottom:0;">
              <label for="nodeKodeView" id="lblNodeKodeView">Kode Program</label>
              <input type="text" id="nodeKodeView" class="kpk-input kpk-readonly-field mono" placeholder="Otomatis terisi" readonly>
            </div>
            <div class="kpk-form-group" style="margin-bottom:0;">
              <label for="nodeNamaView" id="lblNodeNamaView">Nama Program</label>
              <textarea id="nodeNamaView" rows="2" class="kpk-textarea kpk-readonly-field kpk-preview-textarea" placeholder="Otomatis terisi" readonly></textarea>
            </div>
          </div>
        </div>

        <div class="kpk-form-group">
          <label for="nodeIndikator">Indikator</label>
          <textarea id="nodeIndikator" class="kpk-textarea" style="min-height:70px;" placeholder="Masukkan indikator kinerja"></textarea>
        </div>

        <div class="kpk-form-grid-2">
          <div class="kpk-form-group">
            <label for="nodeSatuan">Satuan</label>
            <input type="text" id="nodeSatuan" class="kpk-input" list="datalistSatuan" placeholder="Pilih atau ketik satuan">
          </div>
          <div class="kpk-form-group">
            <label for="nodeTarget">Target</label>
            <input type="text" id="nodeTarget" class="kpk-input" placeholder="Contoh: 100">
          </div>
        </div>

        <div class="kpk-form-group">
          <label>Status Indikator</label>
          <div class="kpk-status-row">
            <label class="kpk-status-pill" id="lblStatusPositif">
              <input type="radio" name="nodeStatusIndikator" value="positif">
              <span>Positif</span>
            </label>
            <label class="kpk-status-pill" id="lblStatusNegatif">
              <input type="radio" name="nodeStatusIndikator" value="negatif">
              <span>Negatif</span>
            </label>
            <span class="kpk-info-dot" title="Positif: nilai lebih tinggi lebih baik (mis. Persentase Lulusan). Negatif: nilai lebih rendah lebih baik (mis. Angka Kemiskinan).">i</span>
            <button type="button" class="kpk-status-reset" id="btnResetStatusIndikator" title="Kosongkan pilihan status indikator">
              <i class="fa fa-times"></i> Kosongkan
            </button>
          </div>
          <div class="kpk-status-hint">Opsional. Positif: nilai lebih tinggi lebih baik. Negatif: nilai lebih rendah lebih baik.</div>
        </div>

        <div class="kpk-form-group" id="nodeAnggaranGroup">
          <label for="nodeAnggaran">Anggaran (Rp)</label>
          <div class="kpk-currency-wrap">
            <span class="kpk-currency-prefix">Rp</span>
            <input type="text" id="nodeAnggaran" class="kpk-input" placeholder="938.000.000" inputmode="numeric">
          </div>
        </div>
      </div>

      <div class="kpk-modal-clean-footer">
        <button type="button" class="kpk-btn-cancel" data-close="modalNode">Batal</button>
        <button type="button" class="kpk-btn-secondary" id="btnSaveAndAddMore" style="display:none;">
          <i class="fa fa-plus"></i> Simpan &amp; Tambah Lagi
        </button>
        <button type="submit" class="kpk-btn-primary" id="btnSaveNode">
          <i class="fa fa-check"></i> Simpan Program
        </button>
      </div>
    </form>
  </div>
</div>

<!-- ============================================================== -->
<!-- MODAL: KONFIRMASI HAPUS                                        -->
<!-- ============================================================== -->
<div class="kpk-modal-overlay" id="modalDelete">
  <div class="kpk-modal-box sm">
    <div class="kpk-modal-header">
      <div class="kpk-modal-header-left">
        <div class="kpk-modal-ico danger"><i class="fa fa-trash-o"></i></div>
        <div>
          <h3 class="kpk-modal-title">Konfirmasi Hapus</h3>
          <p class="kpk-modal-sub">Tindakan ini tidak dapat dibatalkan.</p>
        </div>
      </div>
      <button type="button" class="kpk-modal-close" data-close="modalDelete">&times;</button>
    </div>

    <div id="deleteMessage" style="font-size: 13.5px; color: #334155; line-height: 1.55;"></div>

    <div class="kpk-modal-footer">
      <button type="button" class="kpk-btn-cancel" data-close="modalDelete">Batal</button>
      <button type="button" class="kpk-btn-danger" id="btnConfirmDelete">
        <i class="fa fa-trash-o"></i> Ya, Hapus
      </button>
    </div>
  </div>
</div>

<!-- Datalist Saran Satuan -->
<datalist id="datalistSatuan">
  <option value="%"></option>
  <option value="Dokumen"></option>
  <option value="Orang"></option>
  <option value="ASN"></option>
  <option value="Unit"></option>
  <option value="Laporan"></option>
  <option value="Kegiatan"></option>
  <option value="Layanan"></option>
  <option value="Paket"></option>
  <option value="Indeks"></option>
  <option value="Nilai"></option>
  <option value="Kali"></option>
  <option value="Perangkat Daerah"></option>
  <option value="Desa"></option>
  <option value="Kecamatan"></option>
  <option value="Rupiah"></option>
</datalist>

<!-- Datalist Saran Urusan -->
<datalist id="datalistUrusan">
  <?php foreach ($listUrusan as $ur): if ($ur === 'Semua Urusan') continue; ?>
    <option value="<?= html_escape($ur) ?>"></option>
  <?php endforeach; ?>
</datalist>

<div class="kpk-toast-container" id="kpkToastContainer"></div>

<script>
(function(){
  "use strict";

  var BASE_URL = "<?= base_url() ?>";
  var CSRF_NAME = "<?= $this->security->get_csrf_token_name() ?>";
  var CSRF_TOKEN = "<?= $this->security->get_csrf_hash() ?>";
  var CAN_CRUD = <?= $canCrud ? 'true' : 'false' ?>;
  var IS_LOGGED_IN = <?= !empty($IsLoggedIn) ? 'true' : 'false' ?>;
  var HAS_KODE_WILAYAH = <?= !empty($KodeWilayah) ? 'true' : 'false' ?>;

  var kpkData = <?= json_encode($items) ?>;
  var kpkSummary = <?= json_encode($summary) ?>;
  var kpkListUrusan = <?= json_encode($listUrusan) ?>;

  // Collapse state sets (keys: 'keb_<id>', 'prog_<id>')
  var collapsedKeb = {};
  var collapsedProg = {};
  var allCollapsed = false;
  var pendingDeleteId = 0;
  var pendingDeleteTipe = "";

  // DOM References
  var tbody = document.getElementById("tbodyKPK");
  var selTahun = document.getElementById("selTahun");
  var selUrusan = document.getElementById("selUrusan");
  var selInstansi = document.getElementById("selInstansi");
  var toggleAnggaran = document.getElementById("toggleAnggaran");
  var tableScroll = document.getElementById("kpkTableScroll");
  var cardSubtitle = document.getElementById("kpkCardSubtitle");
  var statAnggaranWrap = document.getElementById("statAnggaranWrap");
  var btnToggleAll = document.getElementById("btnToggleAll");

  // Helpers
  function esc(str){
    if (str === null || str === undefined) return "";
    return String(str)
      .replace(/&/g, "&amp;")
      .replace(/</g, "&lt;")
      .replace(/>/g, "&gt;")
      .replace(/"/g, "&quot;")
      .replace(/'/g, "&#039;");
  }

  function fmtRp(val){
    var n = Number(val) || 0;
    if (n === 0) return "Rp 0";
    return "Rp " + n.toLocaleString("id-ID", { minimumFractionDigits: 0, maximumFractionDigits: 2 });
  }

  function fmtRpInput(val){
    var n = Number(val) || 0;
    if (n <= 0) return "";
    var isInt = Math.floor(n) === n;
    return isInt
      ? n.toLocaleString("id-ID", { maximumFractionDigits: 0 })
      : n.toLocaleString("id-ID", { minimumFractionDigits: 2, maximumFractionDigits: 2 });
  }

  function formatBudgetTyping(input){
    var raw = input.value.replace(/[^\d]/g, "");
    if (!raw) {
      input.value = "";
      return;
    }
    input.value = Number(raw).toLocaleString("id-ID", { maximumFractionDigits: 0 });
  }

  function showToast(msg, isError){
    var container = document.getElementById("kpkToastContainer");
    var t = document.createElement("div");
    t.className = "kpk-toast" + (isError ? " error" : "");
    t.innerHTML = '<i class="fa ' + (isError ? 'fa-exclamation-circle' : 'fa-check-circle') + '"></i><span>' + esc(msg) + '</span>';
    container.appendChild(t);
    setTimeout(function(){ t.classList.add("show"); }, 15);
    setTimeout(function(){
      t.classList.remove("show");
      setTimeout(function(){ t.remove(); }, 250);
    }, 3200);
  }

  function openModal(id){
    var el = document.getElementById(id);
    if (el){
      el.classList.add("open");
      document.body.classList.add("kpk-modal-open");
    }
  }

  function closeModal(id){
    var el = document.getElementById(id);
    if (el) el.classList.remove("open");
    if (id === "modalNode") closeProgramCombo();
    if (!document.querySelector(".kpk-modal-overlay.open")){
      document.body.classList.remove("kpk-modal-open");
    }
  }

  function updateSummaryUI(){
    document.getElementById("statKebijakan").textContent = kpkSummary.total_kebijakan || 0;
    document.getElementById("statProgram").textContent = kpkSummary.total_program || 0;
    document.getElementById("statKegiatan").textContent = kpkSummary.total_kegiatan || 0;
    document.getElementById("statAnggaran").textContent = fmtRp(kpkSummary.total_anggaran || 0);
    cardSubtitle.innerHTML = "Hierarki perencanaan perangkat daerah &middot; Tahun " + esc(selTahun.value);
  }

  function refreshUrusanDropdown(list, keepVal){
    if (!Array.isArray(list)) return;
    kpkListUrusan = list;
    var current = keepVal !== undefined ? keepVal : selUrusan.value;
    var opts = "";
    var dlOpts = "";
    var found = false;
    list.forEach(function(ur){
      var isSel = (ur === current);
      if (isSel) found = true;
      opts += '<option value="' + esc(ur) + '"' + (isSel ? ' selected' : '') + '>' + esc(ur) + '</option>';
      if (ur !== "Semua Urusan") {
        dlOpts += '<option value="' + esc(ur) + '"></option>';
      }
    });
    if (!found && current && current !== "Semua Urusan") {
      opts += '<option value="' + esc(current) + '" selected>' + esc(current) + '</option>';
    }
    selUrusan.innerHTML = opts;
    var dl = document.getElementById("datalistUrusan");
    if (dl) dl.innerHTML = dlOpts;
  }

  function findItem(id, tipe){
    var targetId = Number(id);
    var targetTipe = tipe ? String(tipe).toLowerCase() : "";
    for (var i = 0; i < kpkData.length; i++){
      var keb = kpkData[i];
      if (Number(keb.id) === targetId && (!targetTipe || targetTipe === "kebijakan")){
        return { node: keb, parent: null, grandparent: null };
      }
      var progs = keb.programs || [];
      for (var j = 0; j < progs.length; j++){
        var prog = progs[j];
        if (Number(prog.id) === targetId && (!targetTipe || targetTipe === "program")){
          return { node: prog, parent: keb, grandparent: null };
        }
        var kegs = prog.kegiatans || [];
        for (var k = 0; k < kegs.length; k++){
          var keg = kegs[k];
          if (Number(keg.id) === targetId && (!targetTipe || targetTipe === "kegiatan")){
            return { node: keg, parent: prog, grandparent: keb };
          }
        }
      }
    }
    return null;
  }

  // Render Table
  function renderTable(){
    updateSummaryUI();
    tbody.innerHTML = "";

    var totalCols = CAN_CRUD ? 8 : 7;
    if (!kpkData || kpkData.length === 0){
      var emptyMsg = (!IS_LOGGED_IN && !HAS_KODE_WILAYAH)
        ? "Silakan pilih filter wilayah dan perangkat daerah di atas terlebih dahulu untuk menampilkan data."
        : "Belum ada data kebijakan, program, dan kegiatan pada tahun dan filter yang dipilih.";
      var emptyBtn = (CAN_CRUD && (IS_LOGGED_IN || HAS_KODE_WILAYAH))
        ? '<button type="button" class="kpk-btn-primary" onclick="KPK.openAddKebijakan()"><i class="fa fa-plus"></i> Tambah Kebijakan Pertama</button>'
        : "";
      tbody.innerHTML = '<tr><td colspan="' + totalCols + '" class="kpk-empty-cell">' +
        '<div class="kpk-empty-icon"><i class="fa fa-folder-open-o"></i></div>' +
        '<div class="kpk-empty-title">Belum Ada Data</div>' +
        '<div class="kpk-empty-desc">' + esc(emptyMsg) + '</div>' +
        emptyBtn +
        '</td></tr>';
      return;
    }

    var rowsHtml = [];

    kpkData.forEach(function(keb, kIdx){
      var progs = keb.programs || [];
      var isKebCollapsed = !!collapsedKeb[keb.id];

      // Hitung jumlah baris yang terlihat untuk rowspan kolom No. dan Kebijakan
      var visibleRowCount = 0;
      if (isKebCollapsed || progs.length === 0){
        visibleRowCount = 1;
      } else {
        progs.forEach(function(prog){
          var isProgCollapsed = !!collapsedProg[prog.id];
          var kegs = prog.kegiatans || [];
          visibleRowCount += 1 + (isProgCollapsed ? 0 : kegs.length);
        });
      }

      var kebActionsHtml = "";
      if (CAN_CRUD){
        kebActionsHtml =
          '<div class="kpk-aksi-group">' +
            '<button type="button" class="kpk-btn-act" onclick="KPK.openAddProgram(' + keb.id + ')" title="Tambah Program di bawah kebijakan ini">' +
              '<i class="fa fa-plus"></i> Tambah Program' +
            '</button>' +
            '<button type="button" class="kpk-btn-act icon-only" onclick="KPK.openEditKebijakan(' + keb.id + ')" title="Edit Kebijakan">' +
              '<i class="fa fa-pencil"></i>' +
            '</button>' +
            '<button type="button" class="kpk-btn-act icon-only danger" onclick="KPK.openDelete(' + keb.id + ', \'kebijakan\')" title="Hapus Kebijakan">' +
              '<i class="fa fa-trash-o"></i>' +
            '</button>' +
          '</div>';
      }

      var kebUrusanTag = (keb.urusan && keb.urusan !== "Semua Urusan")
        ? '<span class="kpk-urusan-tag">' + esc(keb.urusan) + '</span>'
        : "";

      var kebCellHtml =
        '<td class="td-no" rowspan="' + visibleRowCount + '">' + (kIdx + 1) + '</td>' +
        '<td class="td-kebijakan" rowspan="' + visibleRowCount + '">' +
          '<div class="kpk-keb-wrap">' +
            '<button type="button" class="kpk-chevron-btn' + (isKebCollapsed ? ' collapsed' : '') + '" onclick="KPK.toggleKeb(' + keb.id + ')" title="' + (isKebCollapsed ? 'Tampilkan Program' : 'Sembunyikan Program') + '">' +
              '<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"></polyline></svg>' +
            '</button>' +
            '<div style="min-width:0; flex:1;">' +
              '<div class="kpk-keb-meta">' +
                '<span class="kpk-badge-keb">KEBIJAKAN</span>' +
                '<span class="kpk-count-pill prog">' + progs.length + ' Program</span>' +
              '</div>' +
              '<div class="kpk-keb-title">' + esc(keb.uraian) + '</div>' +
              (keb.deskripsi ? '<div class="kpk-keb-desc">' + esc(keb.deskripsi) + '</div>' : '') +
              kebUrusanTag +
            '</div>' +
          '</div>' +
        '</td>';

      // Case 1: Kebijakan collapsed or has no programs yet
      if (isKebCollapsed || progs.length === 0){
        var hintText = isKebCollapsed
          ? progs.length + ' program tersembunyi — klik panah untuk menampilkan'
          : 'Belum ada program di bawah kebijakan ini';
        var budgetDisplay = isKebCollapsed ? fmtRp(keb.total_anggaran || 0) : '-';
        rowsHtml.push(
          '<tr class="kpk-row-program">' +
            kebCellHtml +
            '<td><span class="kpk-collapsed-hint"><i class="fa fa-info-circle"></i> ' + esc(hintText) + '</span></td>' +
            '<td style="color:#94a3b8;">-</td>' +
            '<td class="td-satuan" style="color:#94a3b8;">-</td>' +
            '<td class="td-target" style="color:#94a3b8;">-</td>' +
            '<td class="td-budget">' + (isKebCollapsed ? budgetDisplay : '<span style="color:#94a3b8;">-</span>') + '</td>' +
            (CAN_CRUD ? '<td class="td-aksi"><div class="kpk-aksi-stack">' + kebActionsHtml + '</div></td>' : '') +
          '</tr>'
        );
        return;
      }

      // Case 2: Expanded Kebijakan with multiple programs
      var kebCellUsed = false;
      progs.forEach(function(prog, pIdx){
        var isProgCollapsed = !!collapsedProg[prog.id];
        var isLastProg = (pIdx === progs.length - 1);
        var kegs = prog.kegiatans || [];
        var progAngDisplay = (prog.anggaran_display !== undefined) ? prog.anggaran_display : (prog.kegiatan_anggaran_sum || 0);
        var rollupNote = kegs.length > 0
          ? '<span class="kpk-rollup-note">Total ' + kegs.length + ' kegiatan</span>'
          : '<span class="kpk-rollup-note">Belum ada kegiatan</span>';

        var progActHtml = "";
        if (CAN_CRUD){
          var progGroup =
            '<div class="kpk-aksi-group' + (!kebCellUsed ? ' with-divider' : '') + '">' +
              '<button type="button" class="kpk-btn-act" onclick="KPK.openAddKegiatan(' + prog.id + ')" title="Tambah Kegiatan di bawah program ini">' +
                '<i class="fa fa-plus"></i> Tambah Kegiatan' +
              '</button>' +
              '<button type="button" class="kpk-btn-act icon-only" onclick="KPK.openEditNode(' + prog.id + ', \'program\')" title="Edit Program">' +
                '<i class="fa fa-pencil"></i>' +
              '</button>' +
              '<button type="button" class="kpk-btn-act icon-only danger" onclick="KPK.openDelete(' + prog.id + ', \'program\')" title="Hapus Program">' +
                '<i class="fa fa-trash-o"></i>' +
              '</button>' +
            '</div>';
          progActHtml = '<div class="kpk-aksi-stack">' + (!kebCellUsed ? kebActionsHtml : '') + progGroup + '</div>';
        }

        var progChevron = '<button type="button" class="kpk-chevron-btn' + (isProgCollapsed ? ' collapsed' : '') + '" onclick="KPK.toggleProg(' + prog.id + ')" title="' + (isProgCollapsed ? 'Tampilkan Kegiatan' : 'Sembunyikan Kegiatan') + '">' +
            '<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"></polyline></svg>' +
          '</button>';

        rowsHtml.push(
          '<tr class="kpk-row-program' + (pIdx > 0 ? ' is-next-prog' : '') + '">' +
            (!kebCellUsed ? kebCellHtml : '') +
            '<td>' +
              '<div class="kpk-node-wrap">' +
                '<span class="kpk-tree-connector">' + (isLastProg ? '└' : '├') + '</span>' +
                progChevron +
                '<div style="min-width:0; flex:1;">' +
                  '<div class="kpk-prog-meta">' +
                    (prog.kode ? '<span class="kpk-code-badge">' + esc(prog.kode) + '</span>' : '') +
                    '<span class="kpk-count-pill">' + kegs.length + ' Kegiatan</span>' +
                  '</div>' +
                  '<div class="kpk-prog-title">' + esc(prog.uraian) + '</div>' +
                  (isProgCollapsed && kegs.length > 0 ? '<span class="kpk-collapsed-hint" style="margin-top:4px;">' + kegs.length + ' kegiatan tersembunyi</span>' : '') +
                '</div>' +
              '</div>' +
            '</td>' +
            '<td>' + (prog.indikator
              ? esc(prog.indikator) + ((prog.status_indikator === 'positif' || prog.status_indikator === 'negatif')
                ? '<div><span class="kpk-ind-status-badge ' + prog.status_indikator + '">' + ((prog.status_indikator === 'negatif') ? '&#9660; Negatif' : '&#9650; Positif') + '</span></div>'
                : '')
              : '<span style="color:#94a3b8;">-</span>') + '</td>' +
            '<td class="td-satuan">' + (prog.satuan ? esc(prog.satuan) : '-') + '</td>' +
            '<td class="td-target">' + (prog.target !== null && prog.target !== "" ? esc(prog.target) : '-') + '</td>' +
            '<td class="td-budget">' + fmtRp(progAngDisplay) + rollupNote + '</td>' +
            (CAN_CRUD ? '<td class="td-aksi">' + progActHtml + '</td>' : '') +
          '</tr>'
        );
        kebCellUsed = true;

        // Kegiatan rows
        if (!isProgCollapsed && kegs.length > 0){
          kegs.forEach(function(keg, kgIdx){
            var isLastKeg = (kgIdx === kegs.length - 1);
            var kegActHtml = "";
            if (CAN_CRUD){
              kegActHtml =
                '<div class="kpk-aksi-group">' +
                  '<button type="button" class="kpk-btn-act icon-only" onclick="KPK.openEditNode(' + keg.id + ', \'kegiatan\')" title="Edit Kegiatan">' +
                    '<i class="fa fa-pencil"></i>' +
                  '</button>' +
                  '<button type="button" class="kpk-btn-act icon-only danger" onclick="KPK.openDelete(' + keg.id + ', \'kegiatan\')" title="Hapus Kegiatan">' +
                    '<i class="fa fa-trash-o"></i>' +
                  '</button>' +
                '</div>';
            }

            rowsHtml.push(
              '<tr class="kpk-row-kegiatan">' +
                '<td>' +
                  '<div class="kpk-node-wrap is-kegiatan">' +
                    '<span class="kpk-tree-connector">' + (isLastKeg ? '└' : '├') + '</span>' +
                    '<div style="min-width:0; flex:1;">' +
                      (keg.kode ? '<span class="kpk-code-badge keg" style="margin-bottom:4px;">' + esc(keg.kode) + '</span><br>' : '') +
                      '<div class="kpk-keg-title">' + esc(keg.uraian) + '</div>' +
                    '</div>' +
                  '</div>' +
                '</td>' +
                '<td>' + (keg.indikator
                  ? esc(keg.indikator) + ((keg.status_indikator === 'positif' || keg.status_indikator === 'negatif')
                    ? '<div><span class="kpk-ind-status-badge ' + keg.status_indikator + '">' + ((keg.status_indikator === 'negatif') ? '&#9660; Negatif' : '&#9650; Positif') + '</span></div>'
                    : '')
                  : '<span style="color:#94a3b8;">-</span>') + '</td>' +
                '<td class="td-satuan">' + (keg.satuan ? esc(keg.satuan) : '-') + '</td>' +
                '<td class="td-target">' + (keg.target !== null && keg.target !== "" ? esc(keg.target) : '-') + '</td>' +
                '<td class="td-budget">' + fmtRp(keg.anggaran) + '</td>' +
                (CAN_CRUD ? '<td class="td-aksi">' + kegActHtml + '</td>' : '') +
              '</tr>'
            );
          });
        }
      });
    });

    tbody.innerHTML = rowsHtml.join("");
  }

  // Reload data from server
  function reloadData(preserveUrusan){
    var targetUrusan = preserveUrusan !== undefined ? preserveUrusan : selUrusan.value;
    var postData = {
      tahun: selTahun.value,
      urusan: targetUrusan,
      instansi_id: selInstansi.value
    };
    postData[CSRF_NAME] = CSRF_TOKEN;

    $.ajax({
      url: BASE_URL + "Daerah/GetKebijakanProgramKegiatan",
      type: "POST",
      data: postData,
      dataType: "json",
      success: function(resp){
        if (resp && resp.status === "success"){
          kpkData = resp.data || [];
          kpkSummary = resp.summary || { total_kebijakan: 0, total_program: 0, total_kegiatan: 0, total_anggaran: 0 };
          refreshUrusanDropdown(resp.list_urusan, targetUrusan);
          renderTable();
        } else {
          showToast((resp && resp.message) || "Gagal memuat data.", true);
        }
      },
      error: function(){
        showToast("Terjadi kesalahan koneksi saat memuat data.", true);
      }
    });
  }

  // Modal Openers
  function openAddKebijakan(){
    document.getElementById("kebId").value = "0";
    document.getElementById("modalKebTitle").textContent = "Tambah Kebijakan";
    document.getElementById("modalKebSub").textContent = "Lengkapi informasi di bawah ini.";
    document.getElementById("kebUraian").value = "";
    document.getElementById("kebDeskripsi").value = "";
    document.getElementById("btnSaveKebijakan").innerHTML = '<i class="fa fa-check"></i> Simpan Kebijakan';
    openModal("modalKebijakan");
    setTimeout(function(){ document.getElementById("kebUraian").focus(); }, 100);
  }

  function openEditKebijakan(id){
    var found = findItem(id, "kebijakan");
    if (!found) return;
    var keb = found.node;
    document.getElementById("kebId").value = keb.id;
    document.getElementById("modalKebTitle").textContent = "Edit Kebijakan";
    document.getElementById("modalKebSub").textContent = "Perbarui informasi kebijakan di bawah ini.";
    document.getElementById("kebUraian").value = keb.uraian || "";
    document.getElementById("kebDeskripsi").value = keb.deskripsi || "";
    document.getElementById("btnSaveKebijakan").innerHTML = '<i class="fa fa-check"></i> Simpan Kebijakan';
    openModal("modalKebijakan");
    setTimeout(function(){ document.getElementById("kebUraian").focus(); }, 100);
  }

  // ---- Katalog Nomenklatur Program & Kegiatan ----
  var nomenCache = {
    program: null,
    kegiatan: {}
  };
  var activeCatalogItems = [];
  var activeCatalogMode = "program"; // "program" | "kegiatan"
  var activeParentKode = "";
  var KODE_WILAYAH_AKTIF = "<?= html_escape($KodeWilayah ?? '') ?>";

  function setStatusIndikatorUI(val){
    var v = (val === "positif" || val === "negatif") ? val : "";
    var radios = document.querySelectorAll('input[name="nodeStatusIndikator"]');
    radios.forEach(function(r){ r.checked = (v !== "" && r.value === v); });
    document.getElementById("lblStatusPositif").classList.toggle("active", v === "positif");
    document.getElementById("lblStatusNegatif").classList.toggle("active", v === "negatif");
    var resetBtn = document.getElementById("btnResetStatusIndikator");
    if (resetBtn) resetBtn.classList.toggle("show", v !== "");
  }

  function getSelectedStatusIndikator(){
    var checked = document.querySelector('input[name="nodeStatusIndikator"]:checked');
    return checked ? checked.value : "";
  }

  document.querySelectorAll('input[name="nodeStatusIndikator"]').forEach(function(radio){
    radio.addEventListener("change", function(){
      setStatusIndikatorUI(this.value);
    });
  });

  var btnResetStatus = document.getElementById("btnResetStatusIndikator");
  if (btnResetStatus){
    btnResetStatus.addEventListener("click", function(){
      setStatusIndikatorUI("");
    });
  }

  var programCombo = document.getElementById("programCombo");
  var programComboTrigger = document.getElementById("programComboTrigger");
  var programComboValue = document.getElementById("programComboValue");
  var programComboClear = document.getElementById("programComboClear");
  var programComboList = document.getElementById("programComboList");
  var nodeSelectHidden = document.getElementById("nodeSelectProgram");
  var nodeCariInput = document.getElementById("nodeCariProgram");
  var btnClearCari = document.getElementById("btnClearCariProgram");
  var comboFiltered = [];
  var comboHighlightIdx = -1;

  function getCatalogPlaceholder(){
    return activeCatalogMode === "kegiatan"
      ? "Pilih atau cari kegiatan dari katalog"
      : "Pilih atau cari program dari katalog";
  }

  function setProgramComboDisplay(kode, nama){
    nodeSelectHidden.value = kode || "";
    if (kode && nama){
      programComboValue.classList.remove("placeholder");
      programComboValue.innerHTML = '<span class="kpk-combo-code">' + esc(kode) + '</span>' + esc(nama);
      programComboClear.classList.add("show");
    } else {
      programComboValue.classList.add("placeholder");
      programComboValue.textContent = getCatalogPlaceholder();
      programComboClear.classList.remove("show");
    }
  }

  function openProgramCombo(){
    programCombo.classList.add("open");
    programComboTrigger.setAttribute("aria-expanded", "true");
    nodeCariInput.value = "";
    btnClearCari.classList.remove("show");
    renderProgramCatalogOptions("", nodeSelectHidden.value, document.getElementById("nodeNamaView").value);
    setTimeout(function(){ nodeCariInput.focus(); }, 30);
  }

  function closeProgramCombo(){
    if (!programCombo) return;
    programCombo.classList.remove("open");
    programComboTrigger.setAttribute("aria-expanded", "false");
    comboHighlightIdx = -1;
  }

  function applyProgramSelection(item){
    var kodeView = document.getElementById("nodeKodeView");
    var namaView = document.getElementById("nodeNamaView");
    var indInput = document.getElementById("nodeIndikator");
    var satInput = document.getElementById("nodeSatuan");
    var urInput = document.getElementById("nodeUrusan");

    if (!item){
      setProgramComboDisplay("", "");
      kodeView.value = "";
      namaView.value = "";
      return;
    }

    setProgramComboDisplay(item.kode, item.nama);
    kodeView.value = item.kode;
    namaView.value = item.nama;
    if (item.bidang_nama && activeCatalogMode === "program"){
      urInput.value = item.bidang_nama;
    }
    if (!indInput.value.trim() && item.indikator){
      indInput.value = item.indikator;
    }
    if (!satInput.value.trim() && item.satuan){
      satInput.value = item.satuan;
    }
    closeProgramCombo();
  }

  function getExistingSiblingCodes(tipe, parentId, excludeId){
    var map = {};
    var parentTipe = (tipe === "program") ? "kebijakan" : "program";
    var foundParent = findItem(parentId, parentTipe);
    if (!foundParent || !foundParent.node) return map;
    var list = (tipe === "program")
      ? (foundParent.node.programs || [])
      : (foundParent.node.kegiatans || []);
    list.forEach(function(it){
      if (it.kode && Number(it.id) !== Number(excludeId || 0)){
        map[String(it.kode).trim()] = true;
      }
    });
    return map;
  }

  function renderProgramCatalogOptions(filterText, selectedKode, fallbackNama){
    var countEl = document.getElementById("nodeCatalogCount");
    var q = (filterText || "").trim().toLowerCase();
    var isKeg = (activeCatalogMode === "kegiatan");
    var labelNoun = isKeg ? "kegiatan" : "program";
    var parentIdVal = document.getElementById("nodeParentId").value;
    var editingIdVal = document.getElementById("nodeId").value;
    var existingCodes = getExistingSiblingCodes(activeCatalogMode, parentIdVal, editingIdVal);

    var filtered = activeCatalogItems.filter(function(item){
      if (!q) return true;
      var hay = (item.kode + " " + item.nama + " " + (item.bidang_kode || "") + " " + (item.bidang_nama || "")).toLowerCase();
      return hay.indexOf(q) !== -1;
    });

    if (selectedKode && fallbackNama){
      var hasSelected = activeCatalogItems.some(function(item){ return item.kode === selectedKode; });
      if (!hasSelected && (!q || (selectedKode + " " + fallbackNama).toLowerCase().indexOf(q) !== -1)){
        filtered.unshift({ kode: selectedKode, nama: fallbackNama, bidang_nama: "" });
      }
    }

    comboFiltered = filtered;
    comboHighlightIdx = -1;

    if (filtered.length === 0){
      programComboList.innerHTML = '<div class="kpk-combo-empty">' +
        (activeCatalogItems.length === 0
          ? (isKeg ? 'Tidak ada kegiatan nomenklatur untuk program induk ini.' : 'Data katalog nomenklatur belum tersedia.')
          : 'Tidak ada ' + labelNoun + ' yang cocok dengan "<strong>' + esc(filterText) + '</strong>".') +
      '</div>';
    } else {
      var html = [];
      filtered.forEach(function(item, idx){
        var isSel = selectedKode && item.kode === selectedKode;
        var alreadyExists = !!existingCodes[String(item.kode).trim()];
        html.push(
          '<div class="kpk-combo-item' + (isSel ? ' selected' : '') + '" data-idx="' + idx + '" role="option" aria-selected="' + (isSel ? 'true' : 'false') + '">' +
            '<div class="kpk-combo-item-main">' +
              '<div class="kpk-combo-item-top"><span class="kpk-combo-code">' + esc(item.kode) + '</span>' + esc(item.nama) +
                (alreadyExists ? '<span class="kpk-combo-exists">Sudah ada</span>' : '') +
              '</div>' +
              (item.bidang_nama && !isKeg ? '<div class="kpk-combo-item-sub">' + esc((item.bidang_kode ? item.bidang_kode + ' · ' : '') + item.bidang_nama) + '</div>' : '') +
            '</div>' +
            (isSel ? '<i class="fa fa-check kpk-combo-item-check"></i>' : '') +
          '</div>'
        );
      });
      programComboList.innerHTML = html.join("");
    }

    countEl.classList.remove("loading");
    if (q){
      countEl.textContent = filtered.length + " dari " + activeCatalogItems.length + " " + labelNoun + " cocok dengan pencarian.";
    } else if (isKeg){
      countEl.textContent = activeCatalogItems.length + " kegiatan tersedia untuk program induk ini.";
    } else {
      countEl.textContent = activeCatalogItems.length + " program tersedia dalam katalog nomenklatur.";
    }
  }

  function updateComboHighlight(){
    var els = programComboList.querySelectorAll(".kpk-combo-item");
    els.forEach(function(el, i){
      var active = (i === comboHighlightIdx);
      el.classList.toggle("highlighted", active);
      if (active && el.scrollIntoView){
        el.scrollIntoView({ block: "nearest" });
      }
    });
  }

  function loadCatalog(tipe, parentKode, callback){
    var countEl = document.getElementById("nodeCatalogCount");
    var isKeg = (tipe === "kegiatan");
    activeCatalogMode = tipe;
    activeParentKode = parentKode || "";

    // Ambil dari cache jika sudah pernah dimuat
    if (!isKeg && nomenCache.program !== null){
      activeCatalogItems = nomenCache.program;
      if (callback) callback();
      return;
    }
    if (isKeg && activeParentKode && nomenCache.kegiatan[activeParentKode] !== undefined){
      activeCatalogItems = nomenCache.kegiatan[activeParentKode];
      if (callback) callback();
      return;
    }

    activeCatalogItems = [];
    countEl.classList.add("loading");
    countEl.textContent = isKeg ? "Memuat daftar kegiatan dari katalog..." : "Memuat katalog nomenklatur...";
    programComboList.innerHTML = '<div class="kpk-combo-empty"><i class="fa fa-spinner fa-spin"></i> Memuat katalog...</div>';

    var postData = {
      tipe: tipe,
      parent_kode: activeParentKode,
      kodewilayah: KODE_WILAYAH_AKTIF
    };
    postData[CSRF_NAME] = CSRF_TOKEN;

    $.ajax({
      url: BASE_URL + "Daerah/GetKpkNomenklatur",
      type: "POST",
      data: postData,
      dataType: "json",
      success: function(resp){
        var list = (resp && resp.status === "success" && Array.isArray(resp.data)) ? resp.data : [];
        if (isKeg && activeParentKode){
          nomenCache.kegiatan[activeParentKode] = list;
        } else if (!isKeg){
          nomenCache.program = list;
        }
        // Pastikan mode modal masih sama sebelum memperbarui UI
        if (activeCatalogMode === tipe && (!isKeg || activeParentKode === (parentKode || ""))){
          activeCatalogItems = list;
          if (callback) callback();
        }
      },
      error: function(){
        countEl.classList.remove("loading");
        countEl.textContent = "Gagal memuat katalog nomenklatur. Silakan coba lagi.";
        programComboList.innerHTML = '<div class="kpk-combo-empty">Gagal memuat data katalog.</div>';
      }
    });
  }

  programComboTrigger.addEventListener("click", function(e){
    e.stopPropagation();
    if (programCombo.classList.contains("open")) closeProgramCombo();
    else openProgramCombo();
  });

  programComboClear.addEventListener("click", function(e){
    e.stopPropagation();
    applyProgramSelection(null);
  });

  programComboList.addEventListener("click", function(e){
    var row = e.target.closest(".kpk-combo-item");
    if (!row) return;
    var idx = Number(row.getAttribute("data-idx"));
    if (comboFiltered[idx]) applyProgramSelection(comboFiltered[idx]);
  });

  nodeCariInput.addEventListener("input", function(){
    btnClearCari.classList.toggle("show", this.value.length > 0);
    renderProgramCatalogOptions(this.value, nodeSelectHidden.value, document.getElementById("nodeNamaView").value);
  });

  nodeCariInput.addEventListener("keydown", function(e){
    if (e.key === "ArrowDown"){
      e.preventDefault();
      if (comboFiltered.length > 0){
        comboHighlightIdx = Math.min(comboHighlightIdx + 1, comboFiltered.length - 1);
        updateComboHighlight();
      }
    } else if (e.key === "ArrowUp"){
      e.preventDefault();
      if (comboFiltered.length > 0){
        comboHighlightIdx = Math.max(comboHighlightIdx - 1, 0);
        updateComboHighlight();
      }
    } else if (e.key === "Enter"){
      e.preventDefault();
      if (comboHighlightIdx >= 0 && comboFiltered[comboHighlightIdx]){
        applyProgramSelection(comboFiltered[comboHighlightIdx]);
      } else if (comboFiltered.length === 1){
        applyProgramSelection(comboFiltered[0]);
      }
    } else if (e.key === "Escape"){
      e.stopPropagation();
      closeProgramCombo();
      programComboTrigger.focus();
    }
  });

  btnClearCari.addEventListener("click", function(e){
    e.stopPropagation();
    nodeCariInput.value = "";
    btnClearCari.classList.remove("show");
    renderProgramCatalogOptions("", nodeSelectHidden.value, document.getElementById("nodeNamaView").value);
    nodeCariInput.focus();
  });

  document.addEventListener("click", function(e){
    if (programCombo && !programCombo.contains(e.target)){
      closeProgramCombo();
    }
  });

  function configureNodeCatalogLabels(isProg){
    activeCatalogMode = isProg ? "program" : "kegiatan";
    document.getElementById("lblPilihCatalog").innerHTML = (isProg ? "Pilih Program" : "Pilih Kegiatan") + ' <span class="kpk-req">*</span>';
    document.getElementById("lblNodeKodeView").textContent = isProg ? "Kode Program" : "Kode Kegiatan";
    document.getElementById("lblNodeNamaView").textContent = isProg ? "Nama Program" : "Nama Kegiatan";
    nodeCariInput.placeholder = isProg
      ? "Cari berdasarkan kode, nama, atau bidang..."
      : "Cari berdasarkan kode atau nama kegiatan...";
    closeProgramCombo();
  }

  function toggleAnggaranMode(isProg){
    document.getElementById("nodeAnggaranGroup").style.display = isProg ? "none" : "block";
  }

  function openAddProgram(kebId){
    var found = findItem(kebId, "kebijakan");
    if (!found) return;
    var keb = found.node;

    configureNodeCatalogLabels(true);
    toggleAnggaranMode(true);
    document.getElementById("nodeId").value = "0";
    document.getElementById("nodeTipe").value = "program";
    document.getElementById("nodeParentId").value = keb.id;
    document.getElementById("modalNodeTitle").textContent = "Tambah Program";
    document.getElementById("modalNodeSub").textContent = "Lengkapi informasi di bawah ini.";
    document.getElementById("nodeParentLabel").textContent = "Kebijakan Induk";
    document.getElementById("nodeParentText").textContent = keb.uraian;
    document.getElementById("nodeParentSubRow").style.display = "none";
    document.getElementById("nodeUrusan").value = (keb.urusan && keb.urusan !== "Semua Urusan") ? keb.urusan : "";

    nodeCariInput.value = "";
    btnClearCari.classList.remove("show");
    setProgramComboDisplay("", "");
    document.getElementById("nodeKodeView").value = "";
    document.getElementById("nodeNamaView").value = "";
    document.getElementById("nodeIndikator").value = "";
    document.getElementById("nodeSatuan").value = "";
    document.getElementById("nodeTarget").value = "";
    document.getElementById("nodeAnggaran").value = "";
    setStatusIndikatorUI("");
    document.getElementById("btnSaveAndAddMore").style.display = "inline-flex";
    document.getElementById("btnSaveNode").innerHTML = '<i class="fa fa-check"></i> Simpan Program';

    openModal("modalNode");
    loadCatalog("program", "", function(){
      renderProgramCatalogOptions("", "", "");
    });
  }

  function openAddKegiatan(progId){
    var found = findItem(progId, "program");
    if (!found) return;
    var prog = found.node;
    var keb = found.parent;

    configureNodeCatalogLabels(false);
    toggleAnggaranMode(false);
    document.getElementById("nodeId").value = "0";
    document.getElementById("nodeTipe").value = "kegiatan";
    document.getElementById("nodeParentId").value = prog.id;
    document.getElementById("modalNodeTitle").textContent = "Tambah Kegiatan";
    document.getElementById("modalNodeSub").textContent = "Lengkapi informasi di bawah ini.";
    document.getElementById("nodeParentLabel").textContent = "Kebijakan Induk";
    document.getElementById("nodeParentText").textContent = keb ? keb.uraian : "-";
    document.getElementById("nodeParentSubRow").style.display = "block";
    document.getElementById("nodeParentSubLabel").textContent = "Program Induk";
    document.getElementById("nodeParentSubText").textContent = (prog.kode ? "[" + prog.kode + "] " : "") + prog.uraian;
    document.getElementById("nodeUrusan").value = (prog.urusan && prog.urusan !== "Semua Urusan") ? prog.urusan : "";

    nodeCariInput.value = "";
    btnClearCari.classList.remove("show");
    setProgramComboDisplay("", "");
    document.getElementById("nodeKodeView").value = "";
    document.getElementById("nodeNamaView").value = "";
    document.getElementById("nodeIndikator").value = "";
    document.getElementById("nodeSatuan").value = "";
    document.getElementById("nodeTarget").value = "";
    document.getElementById("nodeAnggaran").value = "";
    setStatusIndikatorUI("");
    document.getElementById("btnSaveAndAddMore").style.display = "inline-flex";
    document.getElementById("btnSaveNode").innerHTML = '<i class="fa fa-check"></i> Simpan Kegiatan';

    openModal("modalNode");
    loadCatalog("kegiatan", prog.kode || "", function(){
      renderProgramCatalogOptions("", "", "");
    });
  }

  function openEditNode(id, tipe){
    var found = findItem(id, tipe);
    if (!found) return;
    var node = found.node;
    var parent = found.parent;
    var grandparent = found.grandparent;
    var isProg = (node.tipe === "program");

    configureNodeCatalogLabels(isProg);
    toggleAnggaranMode(isProg);
    document.getElementById("nodeId").value = node.id;
    document.getElementById("nodeTipe").value = node.tipe;
    document.getElementById("nodeParentId").value = node.parent_id || 0;
    document.getElementById("modalNodeTitle").textContent = isProg ? "Edit Program" : "Edit Kegiatan";
    document.getElementById("modalNodeSub").textContent = "Perbarui informasi di bawah ini.";

    if (isProg){
      document.getElementById("nodeParentLabel").textContent = "Kebijakan Induk";
      document.getElementById("nodeParentText").textContent = parent ? parent.uraian : "-";
      document.getElementById("nodeParentSubRow").style.display = "none";
    } else {
      document.getElementById("nodeParentLabel").textContent = "Kebijakan Induk";
      document.getElementById("nodeParentText").textContent = grandparent ? grandparent.uraian : "-";
      document.getElementById("nodeParentSubRow").style.display = "block";
      document.getElementById("nodeParentSubLabel").textContent = "Program Induk";
      document.getElementById("nodeParentSubText").textContent = parent
        ? ((parent.kode ? "[" + parent.kode + "] " : "") + parent.uraian)
        : "-";
    }

    document.getElementById("nodeUrusan").value = (node.urusan && node.urusan !== "Semua Urusan") ? node.urusan : "";
    document.getElementById("nodeIndikator").value = node.indikator || "";
    document.getElementById("nodeSatuan").value = node.satuan || "";
    document.getElementById("nodeTarget").value = node.target || "";
    document.getElementById("nodeAnggaran").value = fmtRpInput(node.anggaran);
    setStatusIndikatorUI(node.status_indikator || "");
    document.getElementById("btnSaveAndAddMore").style.display = "none";
    document.getElementById("btnSaveNode").innerHTML = '<i class="fa fa-check"></i> ' + (isProg ? "Simpan Program" : "Simpan Kegiatan");

    nodeCariInput.value = "";
    btnClearCari.classList.remove("show");
    setProgramComboDisplay(node.kode || "", node.uraian || "");
    document.getElementById("nodeKodeView").value = node.kode || "";
    document.getElementById("nodeNamaView").value = node.uraian || "";
    openModal("modalNode");

    var parentKode = isProg ? "" : ((parent && parent.kode) ? parent.kode : "");
    loadCatalog(isProg ? "program" : "kegiatan", parentKode, function(){
      renderProgramCatalogOptions("", node.kode || "", node.uraian || "");
    });
  }

  function openDelete(id, tipe){
    var found = findItem(id, tipe);
    if (!found) return;
    var node = found.node;
    pendingDeleteId = node.id;
    pendingDeleteTipe = node.tipe;
    var label = node.tipe.charAt(0).toUpperCase() + node.tipe.slice(1);
    var extra = "";
    if (node.tipe === "kebijakan" && node.programs && node.programs.length > 0){
      extra = '<div style="margin-top:10px; padding:10px 12px; background:#fef2f2; border:1px solid #fecaca; border-radius:8px; color:#991b1b; font-size:12.5px;">' +
        '<i class="fa fa-warning"></i> Seluruh <strong>' + node.programs.length + ' program</strong> beserta kegiatan di bawah kebijakan ini akan ikut terhapus.' +
        '</div>';
    } else if (node.tipe === "program" && node.kegiatans && node.kegiatans.length > 0){
      extra = '<div style="margin-top:10px; padding:10px 12px; background:#fef2f2; border:1px solid #fecaca; border-radius:8px; color:#991b1b; font-size:12.5px;">' +
        '<i class="fa fa-warning"></i> Seluruh <strong>' + node.kegiatans.length + ' kegiatan</strong> di bawah program ini akan ikut terhapus.' +
        '</div>';
    }
    document.getElementById("deleteMessage").innerHTML =
      'Apakah Anda yakin ingin menghapus <strong>' + esc(label) + '</strong>:<br>' +
      '<div style="margin-top:6px; font-weight:700; color:#0f172a;">' + esc((node.kode ? node.kode + ' - ' : '') + node.uraian) + '</div>' +
      extra;
    openModal("modalDelete");
  }

  // Save Handlers
  document.getElementById("formKebijakan").addEventListener("submit", function(e){
    e.preventDefault();
    var btn = document.getElementById("btnSaveKebijakan");
    var origHtml = btn.innerHTML;
    var kebIdVal = Number(document.getElementById("kebId").value || 0);
    var postData = {
      id: kebIdVal,
      tipe: "kebijakan",
      tahun: selTahun.value,
      instansi_id: selInstansi.value,
      urusan: kebIdVal > 0 ? "" : ((selUrusan.value && selUrusan.value !== "Semua Urusan") ? selUrusan.value : "Semua Urusan"),
      uraian: document.getElementById("kebUraian").value.trim(),
      deskripsi: document.getElementById("kebDeskripsi").value.trim(),
      filter_urusan: selUrusan.value
    };
    postData[CSRF_NAME] = CSRF_TOKEN;

    btn.disabled = true;
    btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Menyimpan...';

    $.ajax({
      url: BASE_URL + "Daerah/SaveKebijakanProgramKegiatan",
      type: "POST",
      data: postData,
      dataType: "json",
      success: function(resp){
        btn.disabled = false;
        btn.innerHTML = origHtml;
        if (resp && resp.status === "success"){
          kpkData = resp.hierarchy || [];
          kpkSummary = resp.summary || kpkSummary;
          refreshUrusanDropdown(resp.list_urusan, selUrusan.value);
          renderTable();
          closeModal("modalKebijakan");
          showToast(resp.message || "Kebijakan berhasil disimpan.");
        } else {
          showToast((resp && resp.message) || "Gagal menyimpan kebijakan.", true);
        }
      },
      error: function(){
        btn.disabled = false;
        btn.innerHTML = origHtml;
        showToast("Terjadi kesalahan koneksi ke server.", true);
      }
    });
  });

  function submitNodeForm(keepOpenAndAddMore){
    var btnSave = document.getElementById("btnSaveNode");
    var btnAddMore = document.getElementById("btnSaveAndAddMore");
    var origSaveHtml = btnSave.innerHTML;
    var origMoreHtml = btnAddMore.innerHTML;
    var parentId = document.getElementById("nodeParentId").value;
    var tipeVal = document.getElementById("nodeTipe").value;
    var isProg = (tipeVal === "program");

    var kodeVal = document.getElementById("nodeKodeView").value.trim();
    var uraianVal = document.getElementById("nodeNamaView").value.trim();

    if (!kodeVal || !uraianVal){
      showToast("Silakan pilih " + (isProg ? "Program" : "Kegiatan") + " dari katalog nomenklatur terlebih dahulu.", true);
      openProgramCombo();
      return;
    }

    var postData = {
      id: document.getElementById("nodeId").value,
      tipe: tipeVal,
      parent_id: parentId,
      tahun: selTahun.value,
      instansi_id: selInstansi.value,
      kode: kodeVal,
      urusan: document.getElementById("nodeUrusan").value.trim(),
      uraian: uraianVal,
      indikator: document.getElementById("nodeIndikator").value.trim(),
      satuan: document.getElementById("nodeSatuan").value.trim(),
      target: document.getElementById("nodeTarget").value.trim(),
      status_indikator: getSelectedStatusIndikator(),
      anggaran: isProg ? "0" : document.getElementById("nodeAnggaran").value.trim(),
      filter_urusan: selUrusan.value
    };
    postData[CSRF_NAME] = CSRF_TOKEN;

    btnSave.disabled = true;
    btnAddMore.disabled = true;
    if (keepOpenAndAddMore){
      btnAddMore.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Menyimpan...';
    } else {
      btnSave.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Menyimpan...';
    }

    $.ajax({
      url: BASE_URL + "Daerah/SaveKebijakanProgramKegiatan",
      type: "POST",
      data: postData,
      dataType: "json",
      success: function(resp){
        btnSave.disabled = false;
        btnAddMore.disabled = false;
        btnSave.innerHTML = origSaveHtml;
        btnAddMore.innerHTML = origMoreHtml;
        if (resp && resp.status === "success"){
          if (postData.tipe === "program") delete collapsedKeb[parentId];
          if (postData.tipe === "kegiatan") delete collapsedProg[parentId];
          kpkData = resp.hierarchy || [];
          kpkSummary = resp.summary || kpkSummary;
          refreshUrusanDropdown(resp.list_urusan, selUrusan.value);
          renderTable();
          showToast(resp.message || "Data berhasil disimpan.");

          if (keepOpenAndAddMore){
            // Reset form agar bisa langsung menambah Program/Kegiatan berikutnya pada induk yang sama
            document.getElementById("nodeId").value = "0";
            nodeCariInput.value = "";
            btnClearCari.classList.remove("show");
            setProgramComboDisplay("", "");
            document.getElementById("nodeKodeView").value = "";
            document.getElementById("nodeNamaView").value = "";
            document.getElementById("nodeIndikator").value = "";
            document.getElementById("nodeSatuan").value = "";
            document.getElementById("nodeTarget").value = "";
            document.getElementById("nodeAnggaran").value = "";
            setStatusIndikatorUI("");
            renderProgramCatalogOptions("", "", "");
            openProgramCombo();
          } else {
            closeModal("modalNode");
          }
        } else {
          showToast((resp && resp.message) || "Gagal menyimpan data.", true);
        }
      },
      error: function(){
        btnSave.disabled = false;
        btnAddMore.disabled = false;
        btnSave.innerHTML = origSaveHtml;
        btnAddMore.innerHTML = origMoreHtml;
        showToast("Terjadi kesalahan koneksi ke server.", true);
      }
    });
  }

  document.getElementById("formNode").addEventListener("submit", function(e){
    e.preventDefault();
    submitNodeForm(false);
  });

  document.getElementById("btnSaveAndAddMore").addEventListener("click", function(){
    submitNodeForm(true);
  });

  document.getElementById("btnConfirmDelete").addEventListener("click", function(){
    if (!pendingDeleteId || !pendingDeleteTipe) return;
    var btn = this;
    var origHtml = btn.innerHTML;
    var postData = {
      id: pendingDeleteId,
      tipe: pendingDeleteTipe,
      filter_urusan: selUrusan.value
    };
    postData[CSRF_NAME] = CSRF_TOKEN;

    btn.disabled = true;
    btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Menghapus...';

    $.ajax({
      url: BASE_URL + "Daerah/DeleteKebijakanProgramKegiatan",
      type: "POST",
      data: postData,
      dataType: "json",
      success: function(resp){
        btn.disabled = false;
        btn.innerHTML = origHtml;
        if (resp && resp.status === "success"){
          pendingDeleteId = 0;
          pendingDeleteTipe = "";
          kpkData = resp.hierarchy || [];
          kpkSummary = resp.summary || kpkSummary;
          refreshUrusanDropdown(resp.list_urusan, selUrusan.value);
          renderTable();
          closeModal("modalDelete");
          showToast(resp.message || "Data berhasil dihapus.");
        } else {
          showToast((resp && resp.message) || "Gagal menghapus data.", true);
        }
      },
      error: function(){
        btn.disabled = false;
        btn.innerHTML = origHtml;
        showToast("Terjadi kesalahan koneksi ke server.", true);
      }
    });
  });

  // Budget input live formatter
  document.getElementById("nodeAnggaran").addEventListener("input", function(){
    formatBudgetTyping(this);
  });

  // Close modal triggers
  document.querySelectorAll("[data-close]").forEach(function(btn){
    btn.addEventListener("click", function(){
      closeModal(btn.getAttribute("data-close"));
    });
  });
  document.querySelectorAll(".kpk-modal-overlay").forEach(function(ov){
    ov.addEventListener("click", function(e){
      if (e.target === ov) closeModal(ov.id);
    });
  });
  document.addEventListener("keydown", function(e){
    if (e.key === "Escape"){
      if (programCombo && programCombo.classList.contains("open")){
        closeProgramCombo();
        programComboTrigger.focus();
        return;
      }
      document.querySelectorAll(".kpk-modal-overlay.open").forEach(function(ov){
        closeModal(ov.id);
      });
    }
  });

  // Toolbar bindings
  var btnAddKeb = document.getElementById("btnAddKebijakan");
  if (btnAddKeb) btnAddKeb.addEventListener("click", openAddKebijakan);

  selTahun.addEventListener("change", function(){ reloadData(selUrusan.value); });
  selUrusan.addEventListener("change", function(){ reloadData(selUrusan.value); });

  toggleAnggaran.addEventListener("change", function(){
    var show = this.checked;
    tableScroll.classList.toggle("hide-budget", !show);
    statAnggaranWrap.style.display = show ? "flex" : "none";
  });

  btnToggleAll.addEventListener("click", function(){
    allCollapsed = !allCollapsed;
    collapsedKeb = {};
    collapsedProg = {};
    if (allCollapsed){
      kpkData.forEach(function(keb){
        collapsedKeb[keb.id] = true;
        (keb.programs || []).forEach(function(p){ collapsedProg[p.id] = true; });
      });
      this.innerHTML = '<i class="fa fa-expand"></i> <span>Buka Semua</span>';
    } else {
      this.innerHTML = '<i class="fa fa-compress"></i> <span>Tutup Semua</span>';
    }
    renderTable();
  });

  // Export custom collector for _elkpj_export_buttons.php
  window.kpkCollectExportSections = function(){
    var showBudget = toggleAnggaran.checked;
    var headers = ["No.", "Kebijakan", "Kode", "Uraian Program / Kegiatan", "Level", "Indikator", "Status Indikator", "Satuan", "Target"];
    var aligns = ["C", "L", "L", "L", "C", "L", "C", "C", "R"];
    if (showBudget){
      headers.push("Anggaran (Rp)");
      aligns.push("R");
    }

    var rows = [];
    kpkData.forEach(function(keb, kIdx){
      var progs = keb.programs || [];
      var kebText = (keb.uraian || "-") + (keb.deskripsi ? "\n" + keb.deskripsi : "");
      if (progs.length === 0){
        var rEmpty = [String(kIdx + 1), kebText, "-", "-", "Kebijakan", "-", "-", "-", "-"];
        if (showBudget) rEmpty.push("Rp 0");
        rows.push(rEmpty);
        return;
      }
      progs.forEach(function(prog, pIdx){
        var progAng = (prog.anggaran_display !== undefined) ? prog.anggaran_display : prog.anggaran;
        var rProg = [
          pIdx === 0 ? String(kIdx + 1) : "",
          pIdx === 0 ? kebText : "",
          prog.kode || "-",
          prog.uraian || "-",
          "Program",
          prog.indikator || "-",
          (prog.status_indikator === "positif") ? "Positif" : ((prog.status_indikator === "negatif") ? "Negatif" : "-"),
          prog.satuan || "-",
          (prog.target !== null && prog.target !== "") ? String(prog.target) : "-"
        ];
        if (showBudget) rProg.push(fmtRp(progAng));
        rows.push(rProg);

        (prog.kegiatans || []).forEach(function(keg){
          var rKeg = [
            "",
            "",
            keg.kode || "-",
            "  " + (keg.uraian || "-"),
            "Kegiatan",
            keg.indikator || "-",
            (keg.status_indikator === "positif") ? "Positif" : ((keg.status_indikator === "negatif") ? "Negatif" : "-"),
            keg.satuan || "-",
            (keg.target !== null && keg.target !== "") ? String(keg.target) : "-"
          ];
          if (showBudget) rKeg.push(fmtRp(keg.anggaran));
          rows.push(rKeg);
        });
      });
    });

    return [{
      heading: "Daftar Kebijakan, Program, dan Kegiatan Tahun " + selTahun.value,
      headers: headers,
      rows: rows,
      alignments: aligns
    }];
  };

  // Expose public actions
  window.KPK = {
    toggleKeb: function(id){
      if (collapsedKeb[id]) delete collapsedKeb[id];
      else collapsedKeb[id] = true;
      renderTable();
    },
    toggleProg: function(id){
      if (collapsedProg[id]) delete collapsedProg[id];
      else collapsedProg[id] = true;
      renderTable();
    },
    openAddKebijakan: openAddKebijakan,
    openEditKebijakan: openEditKebijakan,
    openAddProgram: openAddProgram,
    openAddKegiatan: openAddKegiatan,
    openEditNode: openEditNode,
    openDelete: openDelete
  };

  /* ---------------- Top Wilayah Filter (Before Login / Daerah) ---------------- */
  $(function(){
    var cKodeWilayah = "<?= html_escape($KodeWilayah ?? '') ?>";
    var cInstansiId = "<?= (int)$filterInstansi ?>";

    function loadKabKotaTop(provKode, selectedKabKode, callback){
      if (!provKode){
        $("#selKabKotaTop").html('<option value="">Pilih Kab/Kota</option>');
        $("#grpInstansiTop").hide();
        return;
      }
      $.ajax({
        url: BASE_URL + "Instansi/GetListKabKota",
        type: "POST",
        data: { Kode: provKode, [CSRF_NAME]: CSRF_TOKEN },
        dataType: "json",
        beforeSend: function(){
          $("#selKabKotaTop").prop("disabled", true).html('<option value="">Memuat Kab/Kota...</option>');
        },
        success: function(data){
          var html = '<option value="">Pilih Kab/Kota</option>';
          if (data && data.length > 0){
            for (var i = 0; i < data.length; i++){
              var sel = (selectedKabKode && selectedKabKode == data[i].Kode) ? "selected" : "";
              html += '<option value="' + esc(data[i].Kode) + '" ' + sel + '>' + esc(data[i].Nama) + '</option>';
            }
          }
          $("#selKabKotaTop").html(html).prop("disabled", false);
          if (callback) callback();
        },
        error: function(){
          $("#selKabKotaTop").html('<option value="">Gagal memuat data</option>').prop("disabled", false);
        }
      });
    }

    function loadInstansiTop(kabKode, selectedInstansiId){
      if (!kabKode){
        $("#grpInstansiTop").hide();
        $("#selInstansiTop").html('<option value="">-- Pilih Perangkat Daerah --</option>');
        return;
      }
      $.ajax({
        url: BASE_URL + "Instansi/GetListInstansiLevel4",
        type: "POST",
        data: { kode_wilayah: kabKode, [CSRF_NAME]: CSRF_TOKEN },
        dataType: "json",
        beforeSend: function(){
          $("#selInstansiTop").html('<option value="">Memuat Instansi...</option>');
          $("#grpInstansiTop").show();
        },
        success: function(data){
          var html = '<option value="">-- Pilih Perangkat Daerah --</option>';
          if (data && data.length > 0){
            for (var i = 0; i < data.length; i++){
              var sel = (selectedInstansiId && String(selectedInstansiId) === String(data[i].id)) ? "selected" : "";
              html += '<option value="' + esc(data[i].id) + '" ' + sel + '>' + esc(data[i].nama) + '</option>';
            }
          }
          $("#selInstansiTop").html(html);
          $("#grpInstansiTop").show();
        },
        error: function(){
          $("#selInstansiTop").html('<option value="">-- Gagal memuat instansi --</option>');
        }
      });
    }

    $(document).on("change", "#selProvinsiTop", function(){
      if (this.tagName === "SELECT") loadKabKotaTop($(this).val(), "");
    });
    $(document).on("change", "#selKabKotaTop", function(){
      if (this.tagName === "SELECT") loadInstansiTop($(this).val(), "");
    });

    var initProv = $("#selProvinsiTop").val();
    if ($("#selProvinsiTop").is("select") && initProv){
      loadKabKotaTop(initProv, cKodeWilayah, function(){
        if (cKodeWilayah) loadInstansiTop(cKodeWilayah, cInstansiId);
      });
    }

    $(document).on("click", "#btnFilterWilayahTop", function(){
      var prov = $("#selProvinsiTop").val();
      var kab = $("#selKabKotaTop").val();
      var inst = $("#selInstansiTop").val();
      if (!prov){ alert("Mohon pilih Provinsi"); return; }
      if (!kab){ alert("Mohon pilih Kabupaten/Kota"); return; }

      var btn = $(this);
      btn.prop("disabled", true).html('<i class="fa fa-spinner fa-spin"></i> Menyimpan...');
      $.ajax({
        url: BASE_URL + "Instansi/SetTempKodeWilayah",
        type: "POST",
        data: { KodeWilayah: kab, InstansiId: inst, [CSRF_NAME]: CSRF_TOKEN },
        success: function(res){
          if (res.trim() === "1"){
            var url = window.location.pathname;
            var qp = ["tahun=" + encodeURIComponent(selTahun.value)];
            if (inst) qp.push("instansi_id=" + encodeURIComponent(inst));
            window.location.href = url + "?" + qp.join("&");
          } else {
            alert(res || "Gagal mengatur filter wilayah");
            btn.prop("disabled", false).html('<i class="fa fa-search"></i> Terapkan Wilayah');
          }
        },
        error: function(){
          alert("Terjadi kesalahan koneksi ke server");
          btn.prop("disabled", false).html('<i class="fa fa-search"></i> Terapkan Wilayah');
        }
      });
    });
  });

  // Init render
  renderTable();
})();
</script>
