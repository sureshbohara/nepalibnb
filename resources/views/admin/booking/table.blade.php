<div class="col-12">
    <table class="table align-middle table-striped table-bordered">
        <thead>
            <tr>
                <th>🧑 User</th>
                <th>🏡 Listing</th>
                <th>📅 Check-In</th>
                <th>📅 Check-Out</th>
                <th>💵 Total Price</th>
                <th>📊 Status</th>
                <th>🔛 Pay Status</th>
                <th>⚙️ Dettails</th>
            </tr>
        </thead>
        <tbody>
            @forelse($bookings as $key => $data)
                <tr>
                    <td>{{ $data->user->name ?? 'N/A' }}</td>
                    <td>{{ $data->listing->title ?? 'N/A' }}</td>
                    <td>{{ $data->check_in?->format('Y-m-d') ?? 'N/A' }}</td>
                    <td>{{ $data->check_out?->format('Y-m-d') ?? 'N/A' }}</td>
                    <td>{{ number_format($data->total_price, 2) }}</td>
                    <td>
                        <select class="form-control status-type" name="status" data-type-id="{{ $data->id }}">
                            <option value="Pending" {{ $data->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                            <option value="Confirmed" {{ $data->status == 'Confirmed' ? 'selected' : '' }}>Confirmed</option>
                            <option value="Cancelled" {{ $data->status == 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </td>
                    <td>
                        <select class="form-control pay_status-type" name="pay_status" data-type-id="{{ $data->id }}">
                            <option value="Pending" {{ $data->pay_status == 'Pending' ? 'selected' : '' }}>Pending</option>
                            <option value="Paid" {{ $data->pay_status == 'Paid' ? 'selected' : '' }}>Paid</option>
                            <option value="Failed" {{ $data->pay_status == 'Failed' ? 'selected' : '' }}>Failed</option>
                        </select>
                    </td>
                    <td>
                      <div class="btn-group" role="group" aria-label="Actions">
                      <a href="{{ route('admin.booking.show', $data->id) }}" target="_blank" class="btn btn-sm btn-outline-info" data-bs-toggle="tooltip" data-bs-placement="top" title="View Details">
                      <i class="bi bi-eye"></i>
                   </a>
                   </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center">No bookings found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <nav class="float-end mt-0" aria-label="Page navigation">
        @if($bookings instanceof \Illuminate\Pagination\LengthAwarePaginator)
            {{ $bookings->appends(Illuminate\Support\Facades\Request::except('page'))->links() }}
        @endif
    </nav>
</div>