<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use PhpOffice\PhpSpreadsheet\Cell\DefaultValueBinder;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\Cell\DataType;

class WargaValueBinder extends DefaultValueBinder implements WithCustomValueBinder
{
    public function bindValue(Cell $cell, $value)
    {
        // Ambil huruf kolom (misalnya "C", "D")
        $column = preg_replace('/[0-9]/', '', $cell->getCoordinate());

        // Jika kolom adalah C (NIK) atau D (Nomor KK), set nilai sebagai string
        if (in_array($column, ['C', 'D'])) {
            $cell->setValueExplicit((string)$value, DataType::TYPE_STRING);
            return true;
        }
        return parent::bindValue($cell, $value);
    }
}