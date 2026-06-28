<?php

declare(strict_types=1);

$projectRoot = dirname(__DIR__);
$sourcePath = $projectRoot.DIRECTORY_SEPARATOR.'FINAL_ERP_SYSTEM_REPORT.md';
$outputPath = $projectRoot.DIRECTORY_SEPARATOR.'FINAL_ERP_SYSTEM_REPORT.docx';

if (! is_file($sourcePath)) {
    fwrite(STDERR, "Source report not found: {$sourcePath}\n");
    exit(1);
}

if (! class_exists(ZipArchive::class)) {
    fwrite(STDERR, "The PHP zip extension is required.\n");
    exit(1);
}

function xmlText(string $value): string
{
    return htmlspecialchars($value, ENT_XML1 | ENT_QUOTES, 'UTF-8');
}

function plainMarkdown(string $value): string
{
    $value = preg_replace('/!\[([^\]]*)\]\([^)]+\)/u', '$1', $value) ?? $value;
    $value = preg_replace('/\[([^\]]+)\]\(([^)]+)\)/u', '$1 ($2)', $value) ?? $value;
    $value = str_replace(['**', '__', '`'], '', $value);

    return trim($value);
}

function paragraphXml(
    string $text,
    string $style = 'Normal',
    bool $bold = false,
    ?string $colour = null,
    ?string $alignment = null,
): string {
    $paragraphProperties = '<w:pStyle w:val="'.xmlText($style).'"/>';

    if ($alignment !== null) {
        $paragraphProperties .= '<w:jc w:val="'.xmlText($alignment).'"/>';
    }

    $runProperties = '';
    if ($bold) {
        $runProperties .= '<w:b/><w:bCs/>';
    }
    if ($colour !== null) {
        $runProperties .= '<w:color w:val="'.xmlText($colour).'"/>';
    }

    return '<w:p><w:pPr>'.$paragraphProperties.'</w:pPr><w:r>'
        .($runProperties !== '' ? '<w:rPr>'.$runProperties.'</w:rPr>' : '')
        .'<w:t xml:space="preserve">'.xmlText($text).'</w:t></w:r></w:p>';
}

function tableCellXml(string $text, bool $header = false, ?string $fill = null): string
{
    $fill ??= $header ? '1D4ED8' : 'FFFFFF';
    $colour = $header ? 'FFFFFF' : '172033';

    return '<w:tc><w:tcPr><w:tcW w:w="0" w:type="auto"/>'
        .'<w:shd w:val="clear" w:color="auto" w:fill="'.$fill.'"/>'
        .'<w:tcMar><w:top w:w="90" w:type="dxa"/><w:left w:w="100" w:type="dxa"/>'
        .'<w:bottom w:w="90" w:type="dxa"/><w:right w:w="100" w:type="dxa"/></w:tcMar>'
        .'</w:tcPr>'.paragraphXml(plainMarkdown($text), 'TableText', $header, $colour).'</w:tc>';
}

/** @param list<string> $headers @param list<list<string>> $rows */
function tableXml(array $headers, array $rows): string
{
    $columnCount = max(count($headers), 1);
    $gridWidth = (string) floor(9000 / $columnCount);
    $grid = str_repeat('<w:gridCol w:w="'.$gridWidth.'"/>', $columnCount);

    $headerCells = '';
    foreach ($headers as $header) {
        $headerCells .= tableCellXml($header, true);
    }

    $bodyRows = '';
    foreach ($rows as $index => $row) {
        $cells = '';
        $fill = $index % 2 === 0 ? 'F7FAFC' : 'FFFFFF';
        foreach ($headers as $column => $_header) {
            $cells .= tableCellXml($row[$column] ?? '', false, $fill);
        }
        $bodyRows .= '<w:tr>'.$cells.'</w:tr>';
    }

    return '<w:tbl><w:tblPr><w:tblStyle w:val="TableGrid"/>'
        .'<w:tblW w:w="0" w:type="auto"/><w:tblLayout w:type="autofit"/>'
        .'<w:tblLook w:val="04A0" w:firstRow="1" w:lastRow="0" w:firstColumn="1" w:lastColumn="0" w:noHBand="0" w:noVBand="1"/>'
        .'</w:tblPr><w:tblGrid>'.$grid.'</w:tblGrid>'
        .'<w:tr><w:trPr><w:tblHeader/></w:trPr>'.$headerCells.'</w:tr>'
        .$bodyRows.'</w:tbl>'.paragraphXml('', 'Normal');
}

function tableCells(string $line): array
{
    $line = trim($line);
    $line = trim($line, '|');

    return array_map('trim', explode('|', $line));
}

function isTableSeparator(string $line): bool
{
    $cells = tableCells($line);

    return $cells !== [] && array_reduce(
        $cells,
        fn (bool $valid, string $cell): bool => $valid && preg_match('/^:?-{3,}:?$/', $cell) === 1,
        true,
    );
}

$markdown = file_get_contents($sourcePath);
if ($markdown === false) {
    fwrite(STDERR, "Unable to read the source report.\n");
    exit(1);
}

$lines = preg_split('/\R/u', $markdown) ?: [];
$content = '';
$inCodeBlock = false;

for ($index = 0, $count = count($lines); $index < $count; $index++) {
    $line = rtrim($lines[$index]);
    $trimmed = trim($line);

    if (str_starts_with($trimmed, '```')) {
        $inCodeBlock = ! $inCodeBlock;
        continue;
    }

    if ($inCodeBlock) {
        $content .= paragraphXml($line, 'Code');
        continue;
    }

    if ($trimmed === '') {
        continue;
    }

    if ($trimmed === '---') {
        $content .= '<w:p><w:pPr><w:pBdr><w:bottom w:val="single" w:sz="8" w:space="6" w:color="CBD5E1"/></w:pBdr><w:spacing w:after="160"/></w:pPr></w:p>';
        continue;
    }

    if (str_starts_with($trimmed, '|') && isset($lines[$index + 1]) && isTableSeparator($lines[$index + 1])) {
        $headers = tableCells($trimmed);
        $rows = [];
        $index += 2;

        while ($index < $count && str_starts_with(trim($lines[$index]), '|')) {
            $rows[] = tableCells($lines[$index]);
            $index++;
        }

        $index--;
        $content .= tableXml($headers, $rows);
        continue;
    }

    if (preg_match('/^(#{1,4})\s+(.+)$/u', $trimmed, $matches) === 1) {
        $level = strlen($matches[1]);
        $style = match ($level) {
            1 => 'Title',
            2 => 'Heading1',
            3 => 'Heading2',
            default => 'Heading3',
        };
        $content .= paragraphXml(plainMarkdown($matches[2]), $style);
        continue;
    }

    if (preg_match('/^[-*]\s+(.+)$/u', $trimmed, $matches) === 1) {
        $content .= paragraphXml('• '.plainMarkdown($matches[1]), 'ListParagraph');
        continue;
    }

    if (preg_match('/^(\d+)\.\s+(.+)$/u', $trimmed, $matches) === 1) {
        $content .= paragraphXml($matches[1].'. '.plainMarkdown($matches[2]), 'ListParagraph');
        continue;
    }

    $content .= paragraphXml(plainMarkdown($trimmed));
}

$documentXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
    .'<w:document xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main" '
    .'xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
    .'<w:body>'.$content
    .'<w:sectPr><w:headerReference w:type="default" r:id="rId1"/>'
    .'<w:footerReference w:type="default" r:id="rId2"/>'
    .'<w:pgSz w:w="11906" w:h="16838"/><w:pgMar w:top="1134" w:right="1134" w:bottom="1134" w:left="1134" w:header="567" w:footer="567" w:gutter="0"/>'
    .'<w:cols w:space="708"/><w:docGrid w:linePitch="360"/></w:sectPr>'
    .'</w:body></w:document>';

$stylesXml = <<<'XML'
<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<w:styles xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main">
  <w:docDefaults>
    <w:rPrDefault><w:rPr><w:rFonts w:ascii="Aptos" w:hAnsi="Aptos" w:eastAsia="Aptos"/><w:sz w:val="21"/><w:szCs w:val="21"/><w:lang w:val="en-US"/></w:rPr></w:rPrDefault>
    <w:pPrDefault><w:pPr><w:spacing w:after="120" w:line="276" w:lineRule="auto"/></w:pPr></w:pPrDefault>
  </w:docDefaults>
  <w:style w:type="paragraph" w:default="1" w:styleId="Normal"><w:name w:val="Normal"/><w:qFormat/><w:pPr><w:widowControl/></w:pPr><w:rPr><w:color w:val="27364B"/></w:rPr></w:style>
  <w:style w:type="paragraph" w:styleId="Title"><w:name w:val="Title"/><w:basedOn w:val="Normal"/><w:next w:val="Normal"/><w:qFormat/><w:pPr><w:keepNext/><w:spacing w:before="0" w:after="360"/><w:jc w:val="center"/></w:pPr><w:rPr><w:b/><w:color w:val="123B73"/><w:sz w:val="56"/><w:szCs w:val="56"/></w:rPr></w:style>
  <w:style w:type="paragraph" w:styleId="Heading1"><w:name w:val="heading 1"/><w:basedOn w:val="Normal"/><w:next w:val="Normal"/><w:qFormat/><w:pPr><w:keepNext/><w:keepLines/><w:spacing w:before="320" w:after="140"/><w:outlineLvl w:val="0"/><w:pBdr><w:bottom w:val="single" w:sz="8" w:space="4" w:color="93C5FD"/></w:pBdr></w:pPr><w:rPr><w:b/><w:color w:val="1D4ED8"/><w:sz w:val="34"/><w:szCs w:val="34"/></w:rPr></w:style>
  <w:style w:type="paragraph" w:styleId="Heading2"><w:name w:val="heading 2"/><w:basedOn w:val="Normal"/><w:next w:val="Normal"/><w:qFormat/><w:pPr><w:keepNext/><w:keepLines/><w:spacing w:before="240" w:after="100"/><w:outlineLvl w:val="1"/></w:pPr><w:rPr><w:b/><w:color w:val="0F4C81"/><w:sz w:val="27"/><w:szCs w:val="27"/></w:rPr></w:style>
  <w:style w:type="paragraph" w:styleId="Heading3"><w:name w:val="heading 3"/><w:basedOn w:val="Normal"/><w:next w:val="Normal"/><w:qFormat/><w:pPr><w:keepNext/><w:spacing w:before="180" w:after="80"/><w:outlineLvl w:val="2"/></w:pPr><w:rPr><w:b/><w:color w:val="334155"/><w:sz w:val="23"/><w:szCs w:val="23"/></w:rPr></w:style>
  <w:style w:type="paragraph" w:styleId="ListParagraph"><w:name w:val="List Paragraph"/><w:basedOn w:val="Normal"/><w:qFormat/><w:pPr><w:ind w:left="360" w:hanging="180"/><w:spacing w:after="60"/></w:pPr></w:style>
  <w:style w:type="paragraph" w:styleId="TableText"><w:name w:val="Table Text"/><w:basedOn w:val="Normal"/><w:pPr><w:spacing w:after="0" w:line="240" w:lineRule="auto"/></w:pPr><w:rPr><w:sz w:val="18"/><w:szCs w:val="18"/></w:rPr></w:style>
  <w:style w:type="paragraph" w:styleId="Code"><w:name w:val="Code"/><w:basedOn w:val="Normal"/><w:pPr><w:shd w:val="clear" w:fill="F1F5F9"/><w:ind w:left="180"/><w:spacing w:after="0"/></w:pPr><w:rPr><w:rFonts w:ascii="Consolas" w:hAnsi="Consolas"/><w:sz w:val="18"/><w:szCs w:val="18"/></w:rPr></w:style>
  <w:style w:type="table" w:styleId="TableGrid"><w:name w:val="Table Grid"/><w:uiPriority w:val="59"/><w:qFormat/><w:tblPr><w:tblInd w:w="0" w:type="dxa"/><w:tblBorders><w:top w:val="single" w:sz="4" w:color="CBD5E1"/><w:left w:val="single" w:sz="4" w:color="CBD5E1"/><w:bottom w:val="single" w:sz="4" w:color="CBD5E1"/><w:right w:val="single" w:sz="4" w:color="CBD5E1"/><w:insideH w:val="single" w:sz="4" w:color="CBD5E1"/><w:insideV w:val="single" w:sz="4" w:color="CBD5E1"/></w:tblBorders></w:tblPr></w:style>
</w:styles>
XML;

$headerXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
    .'<w:hdr xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main">'
    .paragraphXml('ENTERPRISE GROCERY ERP  |  FINAL SYSTEM REPORT', 'Normal', true, '64748B', 'right')
    .'</w:hdr>';

$footerXml = <<<'XML'
<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<w:ftr xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main">
  <w:p><w:pPr><w:jc w:val="center"/><w:pBdr><w:top w:val="single" w:sz="4" w:space="4" w:color="CBD5E1"/></w:pBdr></w:pPr>
    <w:r><w:rPr><w:color w:val="64748B"/><w:sz w:val="18"/></w:rPr><w:t>Enterprise Grocery ERP  •  Page </w:t></w:r>
    <w:fldSimple w:instr="PAGE"><w:r><w:rPr><w:color w:val="64748B"/><w:sz w:val="18"/></w:rPr><w:t>1</w:t></w:r></w:fldSimple>
  </w:p>
</w:ftr>
XML;

$contentTypesXml = <<<'XML'
<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">
  <Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>
  <Default Extension="xml" ContentType="application/xml"/>
  <Override PartName="/word/document.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.document.main+xml"/>
  <Override PartName="/word/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.styles+xml"/>
  <Override PartName="/word/header1.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.header+xml"/>
  <Override PartName="/word/footer1.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.footer+xml"/>
  <Override PartName="/docProps/core.xml" ContentType="application/vnd.openxmlformats-package.core-properties+xml"/>
  <Override PartName="/docProps/app.xml" ContentType="application/vnd.openxmlformats-officedocument.extended-properties+xml"/>
</Types>
XML;

$rootRelationshipsXml = <<<'XML'
<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
  <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="word/document.xml"/>
  <Relationship Id="rId2" Type="http://schemas.openxmlformats.org/package/2006/relationships/metadata/core-properties" Target="docProps/core.xml"/>
  <Relationship Id="rId3" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/extended-properties" Target="docProps/app.xml"/>
</Relationships>
XML;

$documentRelationshipsXml = <<<'XML'
<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
  <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/header" Target="header1.xml"/>
  <Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/footer" Target="footer1.xml"/>
  <Relationship Id="rId3" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>
</Relationships>
XML;

$timestamp = gmdate('Y-m-d\TH:i:s\Z');
$coreXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
    .'<cp:coreProperties xmlns:cp="http://schemas.openxmlformats.org/package/2006/metadata/core-properties" '
    .'xmlns:dc="http://purl.org/dc/elements/1.1/" xmlns:dcterms="http://purl.org/dc/terms/" '
    .'xmlns:dcmitype="http://purl.org/dc/dcmitype/" xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance">'
    .'<dc:title>Enterprise Grocery ERP — Final System Report</dc:title>'
    .'<dc:subject>Final ERP system, operations, controls, verification, and production readiness report</dc:subject>'
    .'<dc:creator>Enterprise Grocery ERP Project</dc:creator><cp:lastModifiedBy>Codex</cp:lastModifiedBy>'
    .'<dcterms:created xsi:type="dcterms:W3CDTF">'.$timestamp.'</dcterms:created>'
    .'<dcterms:modified xsi:type="dcterms:W3CDTF">'.$timestamp.'</dcterms:modified>'
    .'</cp:coreProperties>';

$appXml = <<<'XML'
<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Properties xmlns="http://schemas.openxmlformats.org/officeDocument/2006/extended-properties" xmlns:vt="http://schemas.openxmlformats.org/officeDocument/2006/docPropsVTypes">
  <Application>Microsoft Office Word</Application><AppVersion>16.0000</AppVersion><Company>Enterprise Grocery ERP</Company>
</Properties>
XML;

$zip = new ZipArchive();
if ($zip->open($outputPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
    fwrite(STDERR, "Unable to create DOCX: {$outputPath}\n");
    exit(1);
}

$parts = [
    '[Content_Types].xml' => $contentTypesXml,
    '_rels/.rels' => $rootRelationshipsXml,
    'docProps/core.xml' => $coreXml,
    'docProps/app.xml' => $appXml,
    'word/document.xml' => $documentXml,
    'word/styles.xml' => $stylesXml,
    'word/header1.xml' => $headerXml,
    'word/footer1.xml' => $footerXml,
    'word/_rels/document.xml.rels' => $documentRelationshipsXml,
];

foreach ($parts as $part => $xml) {
    $zip->addFromString($part, $xml);
}

$zip->close();

echo "Created {$outputPath}\n";
echo 'Size: '.number_format((int) filesize($outputPath))." bytes\n";
