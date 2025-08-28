@extends('layouts.user')

@section('content')

    <div class="d-flex justify-content-between mb-3">
        <h2>Your Bookings</h2>
        <a class="btn btn-primary" href="{{ route('bookings.create') }}">Book Now</a>
    </div>
    <table id="bookingTable" class="display" style="width:100%">
        <thead>
            <tr>
                <th>ID</th>
                <th>Customer Name</th>
                <th>Email</th>
                <th>Date</th>
                <th>Type</th>
                <th>Slot</th>
                <th>From</th>
                <th>To</th>
            </tr>
        </thead>
    </table>
@endsection

@push('scripts')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>

    <script>
    $(function () {
        $('#bookingTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('bookings.index') }}",
            columns: [
                {data: 'id', name: 'id'},
                {data: 'customer_name', name: 'customer_name'},
                {data: 'customer_email', name: 'customer_email'},
                {data: 'booking_date', name: 'booking_date'},
                {data: 'booking_type', name: 'booking_type'},
                {data: 'booking_slot', name: 'booking_slot'},
                {data: 'from_time', name: 'from_time'},
                {data: 'to_time', name: 'to_time'},
            ]
        });
    });
    </script>
@endpush
