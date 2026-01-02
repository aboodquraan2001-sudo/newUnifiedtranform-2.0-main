<?php

namespace App\Http\Controllers\Finance;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\User;
use App\Models\SchoolClass;
use App\Models\SchoolSession;
use App\Models\Payment;
use Illuminate\Http\Request;
// إضافة مكتبة الـ PDF
use PDF;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $query = Invoice::with(['student', 'class']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $query->whereHas('student', function($q) use ($request) {
                $q->where('first_name', 'like', '%' . $request->search . '%')
                    ->orWhere('last_name', 'like', '%' . $request->search . '%');
            });
        }

        $invoices = $query->latest()->paginate(15);
        return view('finance.invoices.index', compact('invoices'));
    }

    public function quickPayment(Request $request, Invoice $invoice)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0.01',
        ]);

        $payAmount = $request->amount;
        $invoice->paid_amount += $payAmount;

        if ($invoice->paid_amount >= $invoice->amount) {
            $invoice->status = 'paid';
        } else {
            $invoice->status = 'partial';
        }

        $invoice->save();

        Payment::create([
            'invoice_id' => $invoice->id,
            'amount' => $payAmount,
            'payment_method' => 'Cash',
            'date' => now(),
        ]);

        return redirect()->back()->with('status', 'Payment recorded and balance updated! ✅');
    }

    /**
     * وظيفة الطباعة المعدلة لتحويل الفاتورة إلى PDF
     */
    public function printInvoice(Invoice $invoice)
    {
        // تحميل البيانات المرتبطة بالفاتورة
        $invoice->load(['student', 'class', 'payments']);

        $data = [
            'invoice' => $invoice,
            'title'   => 'Official Invoice #' . ($invoice->invoice_number ?? $invoice->id),
            'date'    => now()->format('d/m/Y'),
        ];

        // تحميل ملف التصميم وتحويله إلى PDF
        $pdf = PDF::loadView('finance.reports.invoice_pdf', $data);

        // عرض ملف PDF في المتصفح
        return $pdf->stream('Invoice_'.$invoice->id.'.pdf');
    }

    // تقرير ملخص التحصيل المالي (إضافة جديدة لليوم الثالث)
    public function collectionSummary()
    {
        $totalInvoiced = Invoice::sum('amount');
        $totalPaid = Invoice::sum('paid_amount');
        $totalDue = $totalInvoiced - $totalPaid;

        return view('finance.reports.summary', compact('totalInvoiced', 'totalPaid', 'totalDue'));
    }
}
