<?php

class Excel {
    private const NS_MAIN = 'http://schemas.openxmlformats.org/spreadsheetml/2006/main';
    private const NS_REL = 'http://schemas.openxmlformats.org/officeDocument/2006/relationships';
    private const NS_PACKAGE = 'http://schemas.openxmlformats.org/package/2006/relationships';

    public static function baca($path) {
        if (!class_exists('ZipArchive')) {
            throw new RuntimeException('Ekstensi zip PHP belum aktif.');
        }

        $zip = new ZipArchive();

        if ($zip->open($path) !== true) {
            throw new RuntimeException('File Excel tidak bisa dibuka.');
        }

        try {
            $sheetPath = self::sheetPertama($zip);

            if ($sheetPath === null) {
                throw new RuntimeException('Lembar kerja Excel tidak ditemukan.');
            }

            $isi = $zip->getFromName($sheetPath);

            if ($isi === false) {
                throw new RuntimeException('Isi lembar kerja tidak bisa dibaca.');
            }

            $sheet = self::muatXml($isi);

            if ($sheet === null) {
                throw new RuntimeException('Format lembar kerja tidak valid.');
            }

            $shared = self::sharedStrings($zip);
            $sheet->registerXPathNamespace('m', self::NS_MAIN);
            $barisXml = $sheet->xpath('//m:sheetData/m:row');

            if ($barisXml === false) {
                return [];
            }

            $hasil = [];

            foreach ($barisXml as $baris) {
                $sel = [];
                $cells = $baris->children(self::NS_MAIN)->c;

                foreach ($cells as $cell) {
                    $kolom = self::kolomKe($cell);
                    $sel[$kolom] = self::nilaiSel($cell, $shared);
                }

                if ($sel === []) {
                    continue;
                }

                ksort($sel);
                $lebar = max(array_keys($sel)) + 1;
                $hasil[] = array_map(
                    fn ($i) => $sel[$i] ?? '',
                    range(0, $lebar - 1)
                );
            }

            return $hasil;
        } finally {
            $zip->close();
        }
    }

    public static function unduh($filename, $sheets) {
        if (!class_exists('ZipArchive')) {
            throw new RuntimeException('Ekstensi zip PHP belum aktif.');
        }

        $tmp = tempnam(sys_get_temp_dir(), 'xlsx');
        $zip = new ZipArchive();

        if ($zip->open($tmp, ZipArchive::OVERWRITE) !== true) {
            throw new RuntimeException('Gagal membuat file Excel.');
        }

        $overrides = '';
        $workbookSheets = '';
        $workbookRels = '';

        foreach ($sheets as $i => $sheet) {
            $nomor = $i + 1;
            $nama = self::namaSheet($sheet['name'] ?? 'Sheet' . $nomor);

            $zip->addFromString('xl/worksheets/sheet' . $nomor . '.xml', self::xmlSheet($sheet));
            $overrides .= '<Override PartName="/xl/worksheets/sheet' . $nomor
                . '.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>';
            $workbookSheets .= '<sheet name="' . self::xml($nama) . '" sheetId="' . $nomor
                . '" r:id="rId' . $nomor . '"/>';
            $workbookRels .= '<Relationship Id="rId' . $nomor
                . '" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet"'
                . ' Target="worksheets/sheet' . $nomor . '.xml"/>';
        }

        $zip->addFromString('[Content_Types].xml',
            '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . $overrides
            . '</Types>'
        );

        $zip->addFromString('_rels/.rels',
            '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="' . self::NS_PACKAGE . '">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '</Relationships>'
        );

        $zip->addFromString('xl/workbook.xml',
            '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<workbook xmlns="' . self::NS_MAIN . '" xmlns:r="' . self::NS_REL . '">'
            . '<sheets>' . $workbookSheets . '</sheets>'
            . '</workbook>'
        );

        $zip->addFromString('xl/_rels/workbook.xml.rels',
            '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="' . self::NS_PACKAGE . '">'
            . $workbookRels
            . '</Relationships>'
        );

        $zip->close();

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Content-Length: ' . filesize($tmp));
        header('Cache-Control: no-store');

        readfile($tmp);
        unlink($tmp);
    }

    private static function sheetPertama($zip) {
        $rels = [];
        $relsXml = self::muatXml($zip->getFromName('xl/_rels/workbook.xml.rels'));

        if ($relsXml !== null) {
            foreach ($relsXml->Relationship as $rel) {
                $rels[(string) $rel->attributes()->Id] = (string) $rel->attributes()->Target;
            }
        }

        $workbook = self::muatXml($zip->getFromName('xl/workbook.xml'));

        if ($workbook !== null) {
            $workbook->registerXPathNamespace('m', self::NS_MAIN);
            $workbook->registerXPathNamespace('r', self::NS_REL);
            $sheets = $workbook->xpath('//m:sheets/m:sheet');

            if (!empty($sheets)) {
                $id = (string) $sheets[0]->attributes(self::NS_REL)['id'];

                if (isset($rels[$id])) {
                    $target = $rels[$id];

                    if (str_starts_with($target, '/')) {
                        return self::normalisasiPath(ltrim($target, '/'));
                    }

                    return self::normalisasiPath('xl/' . $target);
                }
            }
        }

        return $zip->locateName('xl/worksheets/sheet1.xml') !== false
            ? 'xl/worksheets/sheet1.xml'
            : null;
    }

    private static function sharedStrings($zip) {
        $xml = self::muatXml($zip->getFromName('xl/sharedStrings.xml'));

        if ($xml === null) {
            return [];
        }

        $xml->registerXPathNamespace('m', self::NS_MAIN);
        $items = $xml->xpath('//m:si');
        $hasil = [];

        foreach ($items ?: [] as $si) {
            $si->registerXPathNamespace('m', self::NS_MAIN);
            $teks = '';

            foreach ($si->xpath('.//m:t') ?: [] as $t) {
                $teks .= (string) $t;
            }

            $hasil[] = $teks;
        }

        return $hasil;
    }

    private static function nilaiSel($cell, $shared) {
        $tipe = (string) $cell->attributes()->t;
        $anak = $cell->children(self::NS_MAIN);

        if ($tipe === 's') {
            return $shared[(int) $anak->v] ?? '';
        }

        if ($tipe === 'inlineStr') {
            $is = $anak->is;
            $teks = '';

            if ($is !== null) {
                $is->registerXPathNamespace('m', self::NS_MAIN);

                foreach ($is->xpath('.//m:t') ?: [] as $t) {
                    $teks .= (string) $t;
                }
            }

            return trim($teks);
        }

        if ($tipe === 'b') {
            return ((string) $anak->v) === '1' ? '1' : '0';
        }

        return trim((string) $anak->v);
    }

    private static function kolomKe($cell) {
        $ref = (string) $cell->attributes()->r;

        if (preg_match('/^([A-Z]+)/', $ref, $cocok)) {
            $huruf = $cocok[1];
            $angka = 0;

            for ($i = 0; $i < strlen($huruf); $i++) {
                $angka = $angka * 26 + (ord($huruf[$i]) - 64);
            }

            return $angka - 1;
        }

        return 0;
    }

    private static function xmlSheet($sheet) {
        $headers = $sheet['headers'] ?? [];
        $rows = $sheet['rows'] ?? [];

        $lebar = [];
        $semua = array_merge([$headers], $rows);

        foreach ($semua as $row) {
            foreach (array_values($row) as $i => $nilai) {
                $lebar[$i] = max($lebar[$i] ?? 10, min(45, mb_strlen((string) $nilai) + 2));
            }
        }

        $jumlahKolom = max(1, count($headers), $lebar === [] ? 0 : max(array_keys($lebar)) + 1);
        $xml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="' . self::NS_MAIN . '">'
            . '<sheetViews><sheetView workbookViewId="0">'
            . '<pane ySplit="1" topLeftCell="A2" activePane="bottomLeft" state="frozen"/>'
            . '</sheetView></sheetViews>';

        if ($lebar !== []) {
            $xml .= '<cols>';

            for ($i = 0; $i < $jumlahKolom; $i++) {
                $xml .= '<col min="' . ($i + 1) . '" max="' . ($i + 1) . '" width="'
                    . ($lebar[$i] ?? 18) . '" customWidth="1"/>';
            }

            $xml .= '</cols>';
        }

        $xml .= '<sheetData>';
        $barisData = array_merge([$headers], $rows);

        foreach ($barisData as $r => $row) {
            $nomor = $r + 1;
            $xml .= '<row r="' . $nomor . '">';

            foreach (array_values($row) as $c => $nilai) {
                $teks = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/', '', (string) $nilai);
                $xml .= '<c r="' . self::hurufKolom($c) . $nomor . '" t="inlineStr"><is><t xml:space="preserve">'
                    . self::xml($teks) . '</t></is></c>';
            }

            $xml .= '</row>';
        }

        return $xml . '</sheetData></worksheet>';
    }

    private static function hurufKolom($index) {
        $huruf = '';
        $index++;

        while ($index > 0) {
            $sisa = ($index - 1) % 26;
            $huruf = chr(65 + $sisa) . $huruf;
            $index = (int) (($index - $sisa) / 26);
        }

        return $huruf;
    }

    private static function xml($teks) {
        return htmlspecialchars((string) $teks, ENT_QUOTES | ENT_XML1, 'UTF-8');
    }

    private static function namaSheet($nama) {
        $nama = preg_replace('/[\[\]\:\*\?\/\\\\]/', ' ', (string) $nama);
        return mb_substr(trim($nama) !== '' ? trim($nama) : 'Sheet', 0, 31);
    }

    private static function normalisasiPath($path) {
        $bagian = [];

        foreach (explode('/', $path) as $item) {
            if ($item === '' || $item === '.') {
                continue;
            }

            if ($item === '..') {
                array_pop($bagian);
                continue;
            }

            $bagian[] = $item;
        }

        return implode('/', $bagian);
    }

    private static function muatXml($isi) {
        if ($isi === false || $isi === '') {
            return null;
        }

        $sebelum = libxml_use_internal_errors(true);
        $xml = simplexml_load_string($isi);
        libxml_clear_errors();
        libxml_use_internal_errors($sebelum);

        return $xml === false ? null : $xml;
    }
}
