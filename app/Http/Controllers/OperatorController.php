<?php
namespace App\Http\Controllers;

use App\Models\Booking;

class OperatorController extends Controller
{
    public function __construct(){
        $this->middleware(['auth','verified','role:operator']);
    }

    public function dashboard(){
        $bookings = Booking::with(['user','service'])
            ->whereIn('status', ['confirmed', 'in_progress'])
            ->orderBy('date')
            ->get();

        return view('operator.dashboard', compact('bookings'));
    }

    // Mulai kerjakan
    public function startWork($id){
        $b = Booking::findOrFail($id);

        if($b->status !== 'confirmed'){
            return back()->with('error','Booking belum dikonfirmasi admin.');
        }

        $b->update(['status' => 'in_progress']);

        return back()->with('success', 'Pekerjaan dimulai.');
    }

    // Tandai selesai
    public function finishWork($id){
        $b = Booking::findOrFail($id);

        if($b->status !== 'in_progress'){
            return back()->with('error','Belum dalam proses.');
        }

        $b->update(['status' => 'finished']);

        return back()->with('success', 'Layanan selesai.');
    }
}
