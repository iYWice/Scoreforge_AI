<?php

namespace App\Services;

use RuntimeException;

class XlsxWorkbookExporter
{
    /**
     * @param  list<list<string|int|float|null>>  $rows
     */
    public function build(array $rows): string
    {
        $temporaryFile = tempnam(sys_get_temp_dir(), 'scoreforge-xlsx-');

        if ($temporaryFile === false) {
            throw new RuntimeException('Unable to create a temporary XLSX file.');
        }

        $archivePath = $temporaryFile.'.zip';
        unlink($temporaryFile);

        try {
            $archive = new \PharData($archivePath, 0, null, \Phar::ZIP);
            $archive->addFromString('[Content_Types].xml', $this->contentTypesXml());
            $archive->addFromString('_rels/.rels', $this->packageRelationshipsXml());
            $archive->addFromString('xl/workbook.xml', $this->workbookXml());
            $archive->addFromString('xl/_rels/workbook.xml.rels', $this->workbookRelationshipsXml());
            $archive->addFromString('xl/worksheets/sheet1.xml', $this->worksheetXml($rows));
            unset($archive);

            $contents = file_get_contents($archivePath);

            if ($contents === false) {
                throw new RuntimeException('Unable to read the generated XLSX workbook.');
            }

            return $contents;
        } finally {
            if (is_file($archivePath)) {
                unlink($archivePath);
            }
        }
    }

    /**
     * @param  list<list<string|int|float|null>>  $rows
     */
    private function worksheetXml(array $rows): string
    {
        $writer = new \XMLWriter;
        $writer->openMemory();
        $writer->startDocument('1.0', 'UTF-8');
        $writer->startElement('worksheet');
        $writer->writeAttribute('xmlns', 'http://schemas.openxmlformats.org/spreadsheetml/2006/main');
        $writer->startElement('sheetData');

        foreach ($rows as $rowIndex => $values) {
            $writer->startElement('row');
            $writer->writeAttribute('r', (string) ($rowIndex + 1));

            foreach ($values as $columnIndex => $value) {
                $writer->startElement('c');
                $writer->writeAttribute('r', $this->cellReference($columnIndex + 1, $rowIndex + 1));
                $writer->writeAttribute('t', 'inlineStr');
                $writer->startElement('is');
                $writer->startElement('t');
                $writer->writeAttribute('xml:space', 'preserve');
                $writer->text((string) $value);
                $writer->endElement();
                $writer->endElement();
                $writer->endElement();
            }

            $writer->endElement();
        }

        $writer->endElement();
        $writer->endElement();
        $writer->endDocument();

        return $writer->outputMemory();
    }

    private function cellReference(int $column, int $row): string
    {
        $letters = '';

        while ($column > 0) {
            $remainder = ($column - 1) % 26;
            $letters = chr(65 + $remainder).$letters;
            $column = intdiv($column - 1, 26);
        }

        return $letters.$row;
    }

    private function contentTypesXml(): string
    {
        return <<<'XML'
<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/><Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/><Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/></Types>
XML;
    }

    private function packageRelationshipsXml(): string
    {
        return <<<'XML'
<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/></Relationships>
XML;
    }

    private function workbookXml(): string
    {
        return <<<'XML'
<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"><sheets><sheet name="Students" sheetId="1" r:id="rId1"/></sheets></workbook>
XML;
    }

    private function workbookRelationshipsXml(): string
    {
        return <<<'XML'
<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/></Relationships>
XML;
    }
}
