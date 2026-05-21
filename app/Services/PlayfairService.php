<?php

namespace App\Services;

class PlayfairService
{
    // A. Membuat Matriks 5x5
    public function generateMatrix($key)
    {
        $key = strtoupper(preg_replace('/[^a-zA-Z]/', '', $key));
        $key = str_replace('J', 'I', $key);
        $keyArray = array_values(array_unique(str_split($key)));
        $alphabet = str_split('ABCDEFGHIKLMNOPQRSTUVWXYZ');
        $matrixFlat = array_values(array_unique(array_merge($keyArray, $alphabet)));

        $matrix = [];
        for ($i = 0; $i < 5; $i++) {
            $matrix[] = array_slice($matrixFlat, $i * 5, 5);
        }
        return $matrix;
    }

    // B. Preprocessing Pesan (Sisip X & Tambah X jika ganjil)
    public function preprocess($text)
    {
        $text = strtoupper(preg_replace('/[^a-zA-Z]/', '', $text));
        $text = str_replace('J', 'I', $text);

        $processed = '';
        $len = strlen($text);

        for ($i = 0; $i < $len; $i++) {
            $processed .= $text[$i];
            if ($i + 1 < $len && $text[$i] == $text[$i + 1] && strlen($processed) % 2 != 0) {
                $processed .= 'X';
            }
        }
        if (strlen($processed) % 2 != 0) {
            $processed .= 'X';
        }
        return $processed;
    }

    // C. Proses Enkripsi
    public function encrypt($text, $key)
    {
        $matrix = $this->generateMatrix($key);
        $prepText = $this->preprocess($text);
        $cipher = '';

        for ($i = 0; $i < strlen($prepText); $i += 2) {
            $char1 = $prepText[$i];
            $char2 = $prepText[$i + 1];

            $pos1 = $this->findPos($matrix, $char1);
            $pos2 = $this->findPos($matrix, $char2);

            if ($pos1['row'] == $pos2['row']) {
                $cipher .= $matrix[$pos1['row']][($pos1['col'] + 1) % 5];
                $cipher .= $matrix[$pos2['row']][($pos2['col'] + 1) % 5];
            } elseif ($pos1['col'] == $pos2['col']) {
                $cipher .= $matrix[($pos1['row'] + 1) % 5][$pos1['col']];
                $cipher .= $matrix[($pos2['row'] + 1) % 5][$pos2['col']];
            } else {
                $cipher .= $matrix[$pos1['row']][$pos2['col']];
                $cipher .= $matrix[$pos2['row']][$pos1['col']];
            }
        }
        return trim(chunk_split($cipher, 2, ' '));
    }

    // D. Proses Dekripsi
    public function decrypt($text, $key)
    {
        $matrix = $this->generateMatrix($key);
        $text = strtoupper(preg_replace('/[^a-zA-Z]/', '', $text));
        $text = str_replace('J', 'I', $text);
        $plaintext = '';

        for ($i = 0; $i < strlen($text); $i += 2) {
            if (!isset($text[$i + 1])) break;
            $char1 = $text[$i];
            $char2 = $text[$i + 1];

            $pos1 = $this->findPos($matrix, $char1);
            $pos2 = $this->findPos($matrix, $char2);

            if ($pos1['row'] == $pos2['row']) {
                $plaintext .= $matrix[$pos1['row']][($pos1['col'] - 1 + 5) % 5];
                $plaintext .= $matrix[$pos2['row']][($pos2['col'] - 1 + 5) % 5];
            } elseif ($pos1['col'] == $pos2['col']) {
                $plaintext .= $matrix[($pos1['row'] - 1 + 5) % 5][$pos1['col']];
                $plaintext .= $matrix[($pos2['row'] - 1 + 5) % 5][$pos2['col']];
            } else {
                $plaintext .= $matrix[$pos1['row']][$pos2['col']];
                $plaintext .= $matrix[$pos2['row']][$pos1['col']];
            }
        }
        return $plaintext;
    }

    // E. Mencari Jejak Koordinat untuk Animasi Web (Get Trace)
    public function getTrace($text, $key, $action)
    {
        $matrix = $this->generateMatrix($key);
        $prepText = ($action === 'encrypt') ? $this->preprocess($text) : $this->cleanForDecrypt($text);

        $trace = [];
        for ($i = 0; $i < strlen($prepText); $i += 2) {
            if (!isset($prepText[$i + 1])) break;

            $char1 = $prepText[$i];
            $char2 = $prepText[$i + 1];

            $pos1 = $this->findPos($matrix, $char1);
            $pos2 = $this->findPos($matrix, $char2);

            $rule = '';
            $res1 = '';
            $res2 = '';

            if ($pos1['row'] == $pos2['row']) {
                $rule = 'Sebaris';
                $dir = ($action === 'encrypt') ? 'Kanan' : 'Kiri';
                if ($action === 'encrypt') {
                    $res1 = $matrix[$pos1['row']][($pos1['col'] + 1) % 5];
                    $res2 = $matrix[$pos2['row']][($pos2['col'] + 1) % 5];
                } else {
                    $res1 = $matrix[$pos1['row']][($pos1['col'] - 1 + 5) % 5];
                    $res2 = $matrix[$pos2['row']][($pos2['col'] - 1 + 5) % 5];
                }
            } elseif ($pos1['col'] == $pos2['col']) {
                $rule = 'Sekolom';
                $dir = ($action === 'encrypt') ? 'Bawah' : 'Atas';
                if ($action === 'encrypt') {
                    $res1 = $matrix[($pos1['row'] + 1) % 5][$pos1['col']];
                    $res2 = $matrix[($pos2['row'] + 1) % 5][$pos2['col']];
                } else {
                    $res1 = $matrix[($pos1['row'] - 1 + 5) % 5][$pos1['col']];
                    $res2 = $matrix[($pos2['row'] - 1 + 5) % 5][$pos2['col']];
                }
            } else {
                $rule = 'Persegi';
                $dir = 'Tukar Kolom';
                $res1 = $matrix[$pos1['row']][$pos2['col']];
                $res2 = $matrix[$pos2['row']][$pos1['col']];
            }

            // Koordinat Tujuan (Hasil)
            $res_pos1 = $this->findPos($matrix, $res1);
            $res_pos2 = $this->findPos($matrix, $res2);

            $trace[] = [
                'pair_in' => $char1 . $char2,
                'char1' => $char1,
                'char2' => $char2,
                'res1' => $res1,
                'res2' => $res2,
                'rule' => $rule,
                'direction' => $dir,
                'pair_out' => $res1 . $res2,
                'pos1' => $pos1,
                'pos2' => $pos2,
                'res_pos1' => $res_pos1,
                'res_pos2' => $res_pos2
            ];
        }
        return $trace;
    }

    // F. Fungsi Bantuan: Mencari Posisi (Row, Col)
    private function findPos($matrix, $char)
    {
        for ($r = 0; $r < 5; $r++) {
            for ($c = 0; $c < 5; $c++) {
                if ($matrix[$r][$c] == $char) return ['row' => $r, 'col' => $c];
            }
        }
        return ['row' => 0, 'col' => 0];
    }

    // G. Fungsi Bantuan: Membersihkan Teks Dekripsi
    private function cleanForDecrypt($text)
    {
        $text = strtoupper(preg_replace('/[^a-zA-Z]/', '', $text));
        return str_replace('J', 'I', $text);
    }
}
