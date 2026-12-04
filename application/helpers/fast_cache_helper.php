<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Lightweight file + static memory cache helper for static/master tables
 * (kodewilayah, nomenklaturkabupaten, nomenklaturprovinsi, schema flags).
 */

if (!function_exists('fc_cache_dir')) {
    function fc_cache_dir() {
        static $dir = null;
        if ($dir !== null) return $dir;
        $candidate = APPPATH . 'cache/fast/';
        if (!is_dir($candidate)) {
            @mkdir($candidate, 0755, true);
        }
        if (is_dir($candidate) && is_writable($candidate)) {
            $idx = $candidate . 'index.html';
            if (!file_exists($idx)) {
                @file_put_contents($idx, '<!DOCTYPE html><html><head><title>403 Forbidden</title></head><body></body></html>');
            }
            $dir = $candidate;
        } else {
            $dir = '';
        }
        return $dir;
    }
}

if (!function_exists('fc_remember')) {
    function fc_remember($key, $ttlSeconds, $loader) {
        static $mem = [];
        if (isset($mem[$key])) {
            return $mem[$key];
        }

        $safeKey = preg_replace('/[^a-zA-Z0-9_\-\.]/', '_', $key);
        $dir = fc_cache_dir();
        $file = $dir !== '' ? ($dir . $safeKey . '.json') : '';

        if ($file !== '' && file_exists($file)) {
            $mtime = @filemtime($file);
            if ($mtime !== false && (time() - $mtime) < $ttlSeconds) {
                $raw = @file_get_contents($file);
                if ($raw !== false) {
                    $decoded = json_decode($raw, true);
                    if (is_array($decoded)) {
                        $mem[$key] = $decoded;
                        return $decoded;
                    }
                }
            }
        }

        $data = $loader();
        $mem[$key] = $data;

        if ($file !== '' && is_array($data)) {
            $encoded = json_encode($data, JSON_UNESCAPED_UNICODE);
            if ($encoded !== false) {
                @file_put_contents($file, $encoded, LOCK_EX);
            }
        }

        return $data;
    }
}

if (!function_exists('fc_get_provinces')) {
    function fc_get_provinces($db) {
        return fc_remember('provinces_list', 86400, function() use ($db) {
            return $db->select('Kode, Nama')
                      ->where("Kode LIKE '__'")
                      ->order_by('Nama', 'ASC')
                      ->get('kodewilayah')
                      ->result_array();
        });
    }
}

if (!function_exists('fc_get_kabkota')) {
    function fc_get_kabkota($db, $provKode) {
        $provKode = preg_replace('/[^0-9]/', '', (string)$provKode);
        if ($provKode === '') return [];
        return fc_remember('kabkota_' . $provKode, 86400, function() use ($db, $provKode) {
            return $db->select('Kode, Nama')
                      ->where("Kode LIKE '" . $db->escape_like_str($provKode) . ".%' AND LENGTH(Kode) = 5", NULL, FALSE)
                      ->order_by('Nama', 'ASC')
                      ->get('kodewilayah')
                      ->result_array();
        });
    }
}

if (!function_exists('fc_get_wilayah_name')) {
    function fc_get_wilayah_name($db, $kode) {
        $kode = trim((string)$kode);
        if ($kode === '') return '';
        static $nameMem = [];
        if (isset($nameMem[$kode])) return $nameMem[$kode];

        $map = fc_remember('wilayah_names_map_v1', 86400, function() use ($db) {
            $rows = $db->select('Kode, Nama')
                       ->where("LENGTH(Kode) <= 5")
                       ->get('kodewilayah')
                       ->result_array();
            $out = [];
            foreach ($rows as $r) {
                $out[$r['Kode']] = $r['Nama'];
            }
            return $out;
        });

        if (isset($map[$kode])) {
            $nameMem[$kode] = $map[$kode];
            return $map[$kode];
        }

        $row = $db->select('Nama')->where('Kode', $kode)->limit(1)->get('kodewilayah')->row_array();
        $val = $row ? (string)$row['Nama'] : '';
        $nameMem[$kode] = $val;
        return $val;
    }
}

if (!function_exists('fc_get_nomenklatur_progs')) {
    function fc_get_nomenklatur_progs($db, $table = 'nomenklaturkabupaten') {
        $allowed = ['nomenklaturkabupaten', 'nomenklaturprovinsi'];
        if (!in_array($table, $allowed, true)) return [];
        return fc_remember('nomen_progs_' . $table, 86400, function() use ($db, $table) {
            if (!$db->table_exists($table)) return [];
            $rows = $db->select('Kode, Nomenklatur')
                       ->from($table)
                       ->where('(LENGTH(Kode) - LENGTH(REPLACE(Kode, ".", ""))) = 2', NULL, FALSE)
                       ->order_by('Kode', 'ASC')
                       ->get()
                       ->result_array();
            $map = [];
            foreach ($rows as $rn) {
                $map[$rn['Kode']] = $rn['Nomenklatur'];
            }
            return $map;
        });
    }
}

if (!function_exists('fc_schema_flag_exists')) {
    function fc_schema_flag_exists($flagName) {
        $dir = fc_cache_dir();
        if ($dir === '') return false;
        return file_exists($dir . preg_replace('/[^a-zA-Z0-9_\-]/', '_', $flagName) . '.flag');
    }
}

if (!function_exists('fc_schema_flag_set')) {
    function fc_schema_flag_set($flagName) {
        $dir = fc_cache_dir();
        if ($dir === '') return false;
        return @file_put_contents($dir . preg_replace('/[^a-zA-Z0-9_\-]/', '_', $flagName) . '.flag', date('c')) !== false;
    }
}
