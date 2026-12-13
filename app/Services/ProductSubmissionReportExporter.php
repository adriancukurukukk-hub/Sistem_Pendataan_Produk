<?php

namespace App\Services;

use Illuminate\Support\Collection;
use ZipArchive;

class ProductSubmissionReportExporter
{
    /** @param Collection<int, mixed> $submissions */
    public function excel(Collection $submissions): string
    {
        $path = tempnam(sys_get_temp_dir(), 'ucic-submissions-');
        if ($path === false) {
            throw new \RuntimeException('Berkas laporan sementara tidak dapat dibuat.');
        }

        $archive = new ZipArchive;
        if ($archive->open($path, ZipArchive::OVERWRITE) !== true) {
            @unlink($path);
            throw new \RuntimeException('Berkas Excel tidak dapat dibuat.');
        }

        $rows = [
            ['Nomor Pengajuan', 'Nama Produk', 'Nama Pengaju', 'Email', 'Kategori', 'Status', 'Tanggal Pengajuan', 'Catatan Admin'],
        ];

        foreach ($submissions as $submission) {
            $rows[] = [
                $submission->number,
                $submission->name,
                $submission->user?->name,
                $submission->user?->email,
                $submission->technology_category,
                match ($submission->status) {
                    'waiting_review' => 'Pending',
                    'under_review', 'testing' => 'Under Review',
                    'needs_changes' => 'Revision Required',
                    'approved' => 'Approved',
                    'rejected' => 'Rejected',
                    default => $submission->status,
                },
                $submission->created_at?->format('Y-m-d H:i:s'),
                $submission->admin_note,
            ];
        }

        $sheetRows = '';
        foreach ($rows as $rowIndex => $cells) {
            $cellXml = '';
            foreach ($cells as $columnIndex => $value) {
                $reference = $this->columnName($columnIndex + 1).($rowIndex + 1);
                $content = htmlspecialchars((string) ($value ?? ''), ENT_XML1 | ENT_QUOTES, 'UTF-8');
                $cellXml .= '<c r="'.$reference.'" t="inlineStr"><is><t xml:space="preserve">'.$content.'</t></is></c>';
            }
            $sheetRows .= '<row r="'.($rowIndex + 1).'">'.$cellXml.'</row>';
        }

        $archive->addFromString('[Content_Types].xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/><Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/><Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/></Types>');
        $archive->addFromString('_rels/.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/></Relationships>');
        $archive->addFromString('xl/workbook.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"><sheets><sheet name="Pengajuan Produk" sheetId="1" r:id="rId1"/></sheets></workbook>');
        $archive->addFromString('xl/_rels/workbook.xml.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/></Relationships>');
        $archive->addFromString('xl/worksheets/sheet1.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><sheetData>'.$sheetRows.'</sheetData></worksheet>');
        $archive->close();

        return $path;
    }

    /** @param list<string> $lines */
    public function pdf(array $lines): string
    {
        $pages = array_chunk($lines, 48);
        if ($pages === []) {
            $pages = [[]];
        }

        $objects = [
            '<< /Type /Catalog /Pages 2 0 R >>',
            '',
            '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>',
        ];
        $pageReferences = [];

        foreach ($pages as $pageIndex => $pageLines) {
            $pageObject = count($objects) + 1;
            $contentObject = $pageObject + 1;
            $pageReferences[] = $pageObject.' 0 R';
            $text = "BT\n/F1 10 Tf\n40 800 Td\n14 TL\n";

            foreach ($pageLines as $line) {
                $line = iconv('UTF-8', 'Windows-1252//TRANSLIT//IGNORE', $line) ?: '';
                $line = str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $line);
                $text .= '('.$line.") Tj\nT*\n";
            }

            $text .= "ET\n";
            $objects[] = '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Resources << /Font << /F1 3 0 R >> >> /Contents '.$contentObject.' 0 R >>';
            $objects[] = '<< /Length '.strlen($text).">>\nstream\n".$text.'endstream';
        }

        $objects[1] = '<< /Type /Pages /Kids ['.implode(' ', $pageReferences).'] /Count '.count($pages).' >>';
        $pdf = "%PDF-1.4\n%UCIC\n";
        $offsets = [0];

        foreach ($objects as $index => $object) {
            $offsets[] = strlen($pdf);
            $pdf .= ($index + 1)." 0 obj\n".$object."\nendobj\n";
        }

        $xrefOffset = strlen($pdf);
        $pdf .= "xref\n0 ".(count($objects) + 1)."\n0000000000 65535 f \n";
        foreach (array_slice($offsets, 1) as $offset) {
            $pdf .= sprintf("%010d 00000 n \n", $offset);
        }
        $pdf .= "trailer\n<< /Size ".(count($objects) + 1)." /Root 1 0 R >>\nstartxref\n".$xrefOffset."\n%%EOF";

        return $pdf;
    }

    private function columnName(int $columnNumber): string
    {
        $columnName = '';
        while ($columnNumber > 0) {
            $remainder = ($columnNumber - 1) % 26;
            $columnName = chr(65 + $remainder).$columnName;
            $columnNumber = intdiv($columnNumber - 1, 26);
        }

        return $columnName;
    }
}
