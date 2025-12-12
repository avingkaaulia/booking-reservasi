<?php
namespace App\Http\Controllers;

use App\Models\Booking;
use Barryvdh\DomPDF\Facade\Pdf;

class AdminController extends Controller
{
    public function __construct(){
        $this->middleware(['auth','verified','role:admin']);
    }

    public function dashboard(){
        $total = Booking::count();
        $pending = Booking::where('status','pending')->count();
        $confirmed = Booking::where('status','confirmed')->count();
        $bookings = Booking::with(['user','service'])->orderBy('date')->get();
        return view('admin.dashboard', compact('total','pending','confirmed','bookings'));
    }

    public function confirm($id){
        $b = Booking::findOrFail($id); $b->update(['status'=>'confirmed']);
        return back()->with('success','Booking dikonfirmasi');
    }

    public function cancel($id){
        $b = Booking::findOrFail($id); $b->update(['status'=>'cancelled']);
        return back()->with('success','Booking dibatalkan');
    }

    public function report() {
    $bookings = Booking::with(['user','service'])->get();
    $pdf = Pdf::loadView('admin.report_bookings', compact('bookings'));
    return $pdf->download('laporan-reservasi.pdf');
}
}
