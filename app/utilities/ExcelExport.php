<?php
/**
 * Clase de Exportación a Excel
 */

class ExcelExport
{
    /**
     * Exportar estudiantes a CSV (compatible con Excel)
     */
    public static function exportEstudiantes($estudiantes, $filename = 'estudiantes.csv')
    {
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $output = fopen('php://output', 'w');

        // Encabezados
        fputcsv($output, ['ID', 'Nombre', 'Apellido', 'Correo', 'Edad', 'Fecha de Registro'], ';');

        // Datos
        foreach ($estudiantes as $est) {
            fputcsv($output, [
                $est['id'],
                $est['nombre'],
                $est['apellido'],
                $est['correo'],
                $est['edad'],
                $est['created_at']
            ], ';');
        }

        fclose($output);
        exit;
    }
}
