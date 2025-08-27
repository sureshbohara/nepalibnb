<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking;
use Illuminate\View\View;
use Illuminate\Support\Facades\Log;

class GuestBookingController extends Controller
{
    public function index(): View
    {
        try {
            $bookings = Booking::with(['user', 'listing'])->paginate(15);
            return view('admin.booking.index', compact('bookings'));
        } catch (\Exception $e) {
            Log::error('Failed to fetch bookings: ' . $e->getMessage());
            return view('admin.booking.index', ['bookings' => collect([]), 'error' => 'Unable to load bookings. Please try again later.']);
        }
    }


  public function show($id): View
 {
        try {
            $booking = Booking::with(['user', 'listing'])->findOrFail($id);
            return view('admin.booking.details', compact('booking'));
        } catch (\Exception $e) {
            Log::error('Failed to fetch booking details: ' . $e->getMessage());
            return redirect()->route('admin.booking.index')->with('error', 'Booking not found.');
        }
    }

    public function updateStatus(Request $request){
    $request->validate([
        'id' => 'required|exists:bookings,id',
        'status' => 'sometimes|in:Pending,Confirmed,Cancelled',
        'pay_status' => 'sometimes|in:Pending,Paid,Failed',
    ]);

    $booking = Booking::findOrFail($request->id);
    $field = $request->has('pay_status') ? 'pay_status' : 'status';
    $value = $request->has('pay_status') ? $request->pay_status : $request->status;
    $booking->$field = $value;
    $booking->save();
    return response()->json(['success' => true, 'message' => ucfirst($field) . ' updated successfully!']);
}


}