<?php
namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Mail\BookingCreatedMail;
use Illuminate\Support\Facades\Mail;

class BookingController extends Controller
{
    public function __construct(){
        $this->middleware(['auth','verified']);
    }

    public function index(){
        $bookings = Booking::with('service')->where('user_id', Auth::id())->orderBy('date')->get();
        return view('bookings.index', compact('bookings'));
        
    }

    public function create(){
        $services = Service::all();
        return view('bookings.create', compact('services'));
    }

    public function store(Request $r){
        $data = $r->validate([
            'service_id'=>'required|exists:services,id',
            'date'=>'required|date|after_or_equal:today',
            'time'=>'required',
            'note'=>'nullable|string',
        ]);

         $data['user_id'] = Auth::id();
            $data['status'] = 'pending';   
            $data['payment_status'] = 'unpaid';
            $data['payment_amount'] = 0;

            
            $booking = Booking::create($data);
        // kirim notifikasi email via Mailtrap
        Mail::to(Auth::user()->email)->send(new BookingCreatedMail($booking));

        return redirect()->route('bookings.index')->with('success','Booking berhasil dibuat! Email notifikasi dikirim.');
    }
    public function calendar() 
{
    $events = Booking::where('user_id', Auth::id())
        ->get(['id','date','time'])
        ->map(function($b) {
            return [
                'title' => 'Booking #' . $b->id,
                'start' => $b->date . 'T' . $b->time,
            ];
        })->toArray(); // ← KUNCI: ubah ke array biasa

    return view('bookings.calendar', [
        'events' => json_encode($events) // ← KUNCI: encode manual
    ]);
}


// Tampilkan form pembayaran
public function showPayForm($id) {
    $booking = Booking::findOrFail($id);
    return view('bookings.pay', compact('booking'));
}

// Proses pembayaran
public function pay(Request $request, $id) {
    $booking = Booking::findOrFail($id);

    $data = $request->validate([
        'payment_amount' => 'required|integer|min:0'
    ]);

    $booking->update([
        'payment_status' => 'paid',
        'payment_amount' => $data['payment_amount']
    ]);

    return redirect()->route('bookings.index')
        ->with('success','Pembayaran berhasil! Status berubah menjadi Sudah Dibayar.');
}


}