<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Http\Request;

class BookingController extends Controller
{

    public function index(Request $request)
    {
        $data = Booking::query();

        return DataTables::of($data)
            ->addIndexColumn()
            ->editColumn('booking_type', function($row){
                return ucfirst(str_replace('_', ' ', $row->booking_type));
            })
            ->editColumn('booking_slot', function($row){
                return $row->booking_slot ? ucfirst(str_replace('_', ' ', $row->booking_slot)) : '-';
            })
            ->make(true);
    }

    public function create()
    {
        return view('bookings.create');
    }
    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_name'  => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'booking_date'   => 'required|date',
            'booking_type'   => 'required|in:full_day,half_day,custom',
            'booking_slot'   => 'nullable|in:first_half,second_half',
            'from_time'      => 'nullable|date_format:H:i',
            'to_time'        => 'nullable|date_format:H:i|after:from_time',
        ]);

        $query = Booking::where('booking_date', $data['booking_date']);

        if ($data['booking_type'] === 'full_day') {
            if ($query->exists()) {
                return back()->withErrors('This date already has a booking.');
            }
        }

        if ($data['booking_type'] === 'half_day') {
            if ($query->where('booking_type', 'full_day')->exists()) {
                return back()->withErrors('Full day already booked.');
            }
            if ($query->where(function($query1) use ($data) {
                $query1->where('booking_slot', $data['booking_slot'])
                  ->orWhere(function($query2) use ($data) {
                      if ($data['booking_slot'] === 'first_half') {
                          $query2->whereBetween('from_time', ['08:00', '12:59']);
                      } else {
                          $query2->whereBetween('from_time', ['13:00', '18:59']);
                      }
                  });
            })->exists()) {
                return back()->withErrors('This half-day slot already booked.');
            }
        }

        if ($data['booking_type'] === 'custom') {
            if ($query->where('booking_type', 'full_day')->exists()) {
                return back()->withErrors('Full day already booked.');
            }

            if ($query->where('booking_type', 'half_day')->where(function($query1) use ($data) {
                $fromTime = $data['from_time'];
                $toTime   = $data['to_time'];

                if ($fromTime < '13:00') {
                    $query1->where('booking_slot', 'first_half');
                }
                if ($toTime > '12:59') {
                    $query1->orWhere('booking_slot', 'second_half');
                }
            })->exists()) {
                return back()->withErrors('Custom time overlaps with half day booking.');
            }

            if ($query->where('booking_type', 'custom')->where(function($query1) use ($data) {
                $query1->whereBetween('from_time', [$data['from_time'], $data['to_time']])
                  ->orWhereBetween('to_time', [$data['from_time'], $data['to_time']])
                  ->orWhere(function($query2) use ($data) {
                      $query2->where('from_time', '<=', $data['from_time'])
                         ->where('to_time', '>=', $data['to_time']);
                  });
            })->exists()) {
                return back()->withErrors('Custom slot overlaps with existing booking.');
            }
        }
        Booking::create($data);

        return redirect()->back()->with('success', 'Booking created successfully!');
    }
}
