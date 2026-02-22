<?php

namespace App\Exports;

use App\Models\Ingredient;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class InventoryExport
{
    public function exportExcel()
    {
        return Excel::download(new InventoryExport, 'inventory.xlsx');
    }
    
    public function exportPDF()
    {
        $ingredients = Ingredient::with('stockMovements')->get();
        $pdf = Pdf::loadView('exports.inventory-pdf', compact('ingredients'));
        return $pdf->download('inventory.pdf');
    }
    
    public function exportCSV()
    {
        $callback = function() {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Name', 'Unit', 'Current Stock', 'Minimum Stock', 'Unit Price']);
            
            Ingredient::chunk(100, function($ingredients) use ($file) {
                foreach ($ingredients as $ingredient) {
                    fputcsv($file, [
                        $ingredient->name,
                        $ingredient->unit,
                        $ingredient->current_stock,
                        $ingredient->minimum_stock,
                        $ingredient->unit_price
                    ]);
                }
            });
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="inventory.csv"'
        ]);
    }
}