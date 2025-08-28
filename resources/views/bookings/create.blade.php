@extends('layouts.user')

@section('content')
<div class="container mt-5">
    <div class="card shadow-lg rounded-4">
        <div class="card-header bg-primary text-white text-center">
            <h3 class="mb-0">Booking Form</h3>
        </div>
        <div class="card-body">
            @include('layouts.message')

            <form action="{{ route('bookings.store') }}" method="POST" class="row g-3">
                @csrf

                <div class="col-md-6">
                    <label class="form-label">Customer Name</label>
                    <input type="text" name="customer_name" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Customer Email</label>
                    <input type="email" name="customer_email" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Booking Date</label>
                    <input type="date" name="booking_date" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Booking Type</label>
                    <select name="booking_type" id="booking_type" class="form-select" required>
                        <option value="full_day">Full Day</option>
                        <option value="half_day">Half Day</option>
                        <option value="custom">Custom</option>
                    </select>
                </div>

                <div class="col-md-6" id="half_day_slot" style="display:none;">
                    <label class="form-label">Booking Slot</label>
                    <select name="booking_slot" class="form-select">
                        <option value="" disabled selected></option>
                        <option value="first_half">First Half</option>
                        <option value="second_half">Second Half</option>
                    </select>
                </div>

                <div class="col-md-6" id="custom_time" style="display:none;">
                    <div class="row">
                        <div class="col-md-6">
                            <label class="form-label">From Time</label>
                            <input type="time" name="from_time" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">To Time</label>
                            <input type="time" name="to_time" class="form-control">
                        </div>
                    </div>
                </div>

                <div class="col-12 text-center mt-3">
                    <button type="submit" class="btn btn-success px-4">Book</button>
                    <a href="{{ route('dashboard') }}" type="button" class="btn btn-danger px-4">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const bookingType = document.getElementById('booking_type');
    const halfDaySlot = document.getElementById('half_day_slot');
    const customTime  = document.getElementById('custom_time');

    bookingType.addEventListener('change', function() {
        if (this.value === 'half_day') {
            halfDaySlot.style.display = 'block';
            customTime.style.display = 'none';
        } else if (this.value === 'custom') {
            customTime.style.display = 'block';
            halfDaySlot.style.display = 'none';
        } else {
            halfDaySlot.style.display = 'none';
            customTime.style.display = 'none';
        }
    });
</script>
@endsection
