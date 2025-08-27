<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\BookingRequest;
use App\Models\Listing;
use App\Models\Booking;
use App\Services\ImageUploadService;
use Illuminate\Support\Facades\DB;
use App\Mail\BookingConfirmed;
use Illuminate\Support\Facades\Mail;
class BookingController extends Controller
{
    

    protected $imageUploadService;
    public function __construct(ImageUploadService $imageUploadService)
    {
        $this->imageUploadService = $imageUploadService;
    }

    public function bookingProcess(Request $request){
        $data = $request->only([
            'listing_id', 'check_in', 'check_out',
            'adults', 'children', 'infants', 'pets'
        ]);
        $listing = Listing::find($data['listing_id']);
        return view('pages.booking_process', compact('data', 'listing'));
    }


  
     public function bookingGuest(BookingRequest $request){
        $validated = $request->validated();
        $validated['user_id'] = auth()->id();
        $validated['transaction_id'] = session('transaction_uuid', \Illuminate\Support\Str::uuid()->toString());
        $validated['pay_status'] = 'unpaid';
        $validated['status'] = 'pending';
        return DB::transaction(function () use ($request, $validated) {
            $booking = Booking::create($validated);
            if ($request->hasFile('payment_screenshot')) {
                try {
                    $booking->payment_screenshot = $this->imageUploadService->uploadImage($request->file('payment_screenshot'));
                    $booking->save();
                } catch (\Exception $e) {
                    return response()->json(['error' => 'Failed to upload payment screenshot: ' . $e->getMessage()], 500);
                }
            }
            $customerEmail = auth()->user()->email;
            $ownerEmail = 'boharas371@gmail.com';
            try {
                Mail::to($customerEmail)->send(new BookingConfirmed($booking));

                if ($ownerEmail !== $customerEmail) {
                    Mail::to($ownerEmail)->send(new BookingConfirmed($booking));
                }
            } catch (\Exception $e) {
                \Log::error('Booking confirmation email failed: ' . $e->getMessage());
            }

            return response()->json([
                'message' => 'Booking created successfully',
                'booking' => $booking
            ], 201);
        });
    }
    


}
