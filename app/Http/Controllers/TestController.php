<?php
 
namespace App\Http\Controllers;
 
use Session;
use App\Models\Shirka;
use App\Models\Company;
use App\Models\Journal;
use App\Models\InvoiceHotel;
use Illuminate\Http\Request;
use App\Models\InvoiceMaster;
use App\Models\InvoiceTransport;
use Illuminate\Support\Facades\DB;
use App\Models\UmrahInvoicePassenger;
 
class TestController extends Controller
{
    public function index($id)
    {
        $company = Company::first();
        $passengerWithShirka = UmrahInvoicePassenger::with('shirka')
        ->where('umrah_invoice_master_id', $id)
        ->whereHas('shirka', function ($query) {
            $query->whereNotNull('logo');
        })
        ->first();
        $shirka = $passengerWithShirka?->shirka;
        $invoice_master = InvoiceMaster::find($id);
        $invoice_passanger = UmrahInvoicePassenger::with(['shirka'])->where('umrah_invoice_master_id',$id)->get();
        $invoice_hotel = InvoiceHotel::with(['hotel_name'])->where('InvoiceMasterID',$id)->get();
        $invoice_transport = InvoiceTransport::where('InvoiceMasterID',$id)->get();
        $journal = Journal::where('InvoiceMasterID',$id)->where('ChartOfAccountID',110400)->Sum('Cr');
       
 
        $balance = Journal::where('InvoiceMasterID', $id)
            ->where('ChartOfAccountID', 110400)
            ->select(DB::raw('IFNULL(SUM(Dr), 0) - IFNULL(SUM(Cr), 0) AS balance'))
            ->value('balance');
 
 
        $summary = $this->getPassengerSummary($id);
 
        return view('umrah_invoice',compact('company','invoice_master','invoice_passanger','invoice_hotel','invoice_transport','summary','journal','balance','shirka'));
    }
 
    public function getPassengerSummary($invoiceMasterId)
    {
        $summary = [
            'Adult' => UmrahInvoicePassenger::where('umrah_invoice_master_id', $invoiceMasterId)->where('type', 'Adult')->count(),
            'Child' => UmrahInvoicePassenger::where('umrah_invoice_master_id', $invoiceMasterId)->where('type', 'Child')->count(),
            'Infant' => UmrahInvoicePassenger::where('umrah_invoice_master_id', $invoiceMasterId)->where('type', 'Infant')->count(),
            'Total' => UmrahInvoicePassenger::where('umrah_invoice_master_id', $invoiceMasterId)->count(),
        ];
 
        return $summary;
    }
 
    // public function umrah_voucher_invoice($id)
    // {
    //     $company = Company::first();
    //     $invoice_master = InvoiceMaster::find($id);
    //     $invoice_passanger = UmrahInvoicePassenger::with(['shirka'])->where('umrah_invoice_master_id',$id)->get();
    //     $invoice_hotel = InvoiceHotel::with(['hotel_name'])->where('InvoiceMasterID',$id)->get();
    //     $invoice_transport = InvoiceTransport::where('InvoiceMasterID',$id)->get();
    //     $journal = Journal::where('InvoiceMasterID',$id)->where('ChartOfAccountID',110400)->Sum('Cr');
       
 
    //     $balance = Journal::where('InvoiceMasterID', $id)
    //         ->where('ChartOfAccountID', 110400)
    //         ->select(DB::raw('IFNULL(SUM(Dr), 0) - IFNULL(SUM(Cr), 0) AS balance'))
    //         ->value('balance');
 
 
    //     $summary = $this->getPassengerSummary($id);
 
    //     return view('umrah.umrah_voucher_invoice',compact('company','invoice_master','invoice_passanger','invoice_hotel','invoice_transport','summary','journal','balance'));
    // }
}