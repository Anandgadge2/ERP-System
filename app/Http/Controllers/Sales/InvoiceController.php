<?php

namespace App\Http\Controllers\Sales;

use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Sales\Sale;
use App\Models\Sales\SaleItem;

class InvoiceController extends Controller
{
    public function download($id)
    {
        $sale = Sale::findOrFail($id);
        $items = SaleItem::with('product')->where('sale_id', $id)->get();

        $pdf = Pdf::loadView('sales.pdf', compact('sale','items'));

        return $pdf->download('invoice_'.$sale->id.'.pdf');
    }
}
