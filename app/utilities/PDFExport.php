<?php
/**
 * Clase de Exportación a PDF
 */

require_once __DIR__ . '/../../vendor/autoload.php';

class PDFExport
{
    /**
     * Exportar estudiantes a PDF
     */
    public static function exportEstudiantes($estudiantes, $filename = 'estudiantes.pdf')
    {
        // Crear documento PDF simple sin librería externa
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $pdf_content = self::generatePDF($estudiantes);
        echo $pdf_content;
        exit;
    }

    /**
     * Generar contenido PDF
     */
    private static function generatePDF($estudiantes)
    {
        $pdf = "%PDF-1.4\n";

        // Objeto 1: Catálogo
        $pdf .= "1 0 obj\n<< /Type /Catalog /Pages 2 0 R >>\nendobj\n";

        // Objeto 2: Páginas
        $pdf .= "2 0 obj\n<< /Type /Pages /Kids [3 0 R] /Count 1 >>\nendobj\n";

        // Objeto 3: Página
        $pdf .= "3 0 obj\n<< /Type /Page /Parent 2 0 R /Resources 4 0 R /MediaBox [0 0 612 792] /Contents 5 0 R >>\nendobj\n";

        // Objeto 4: Recursos
        $pdf .= "4 0 obj\n<< /Font << /F1 << /Type /Font /Subtype /Type1 /BaseFont /Helvetica >> >> >>\nendobj\n";

        // Objeto 5: Contenido
        $content = "BT /F1 12 Tf 50 750 Td (REPORTE DE ESTUDIANTES) Tj\n";
        $content .= "0 -30 Td (Generated: " . date('Y-m-d H:i:s') . ") Tj\n";
        $content .= "0 -40 Td (Total: " . count($estudiantes) . " estudiantes) Tj\n";

        $y_position = 650;
        foreach ($estudiantes as $est) {
            $content .= "0 -20 Td (ID: " . $est['id'] . " | Nombre: " . $est['nombre'] . " " . $est['apellido'] . " | Correo: " . $est['correo'] . " | Edad: " . $est['edad'] . ") Tj\n";
        }
        $content .= "ET\n";

        $pdf .= "5 0 obj\n<< /Length " . strlen($content) . " >>\nstream\n$content\nendstream\nendobj\n";

        // Tabla de referencias
        $xref_position = strlen($pdf);
        $pdf .= "xref\n0 6\n";
        $pdf .= "0000000000 65535 f\n";
        $pdf .= "0000000009 00000 n\n";
        $pdf .= "0000000058 00000 n\n";
        $pdf .= "0000000115 00000 n\n";
        $pdf .= "0000000214 00000 n\n";
        $pdf .= "0000000317 00000 n\n";

        $pdf .= "trailer\n<< /Size 6 /Root 1 0 R >>\n";
        $pdf .= "startxref\n$xref_position\n%%EOF";

        return $pdf;
    }
}
