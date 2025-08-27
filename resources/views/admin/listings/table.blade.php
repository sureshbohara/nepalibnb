<div class="col-12">
    <table class="table align-middle table-striped table-bordered">
        <thead>
            <tr>
                <th>🖼️ Image</th>
                <th>🏷️ Category</th>
                <th>🏠 Property</th>
                <th>🏘️ City</th>
                <th>💵 Price Per Night</th>
                <th>🔛 Status</th>
                <th>⚙️ Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($listings as $data)
                <tr>
                    <td>
                        <img src="{{ $data->image_url }}" alt="{{ $data->name }}" style="width: 50px; height: auto;" class="img-fluid">
                    </td>
                     <td>{{ $data->category?->name ?? '-' }}</td>
                     <td>{{ $data->title }}</td>
                     <td>{{ ucfirst($data->city) }}</td>
                     <td>{{ number_format($data->new_price, 2) }}</td>
                     
                     <td>
                         <form id="status{{ $data->id }}" action="{{ route('admin.listing.status') }}" method="post">
                              @csrf
                              <input type="hidden" value="{{ $data->id }}" name="status_id">
                              <div id="checkbox{{ $data->id }}">
                                  <input type="checkbox" {{ $data->status == 1 ? 'checked' : '' }} data-toggle="toggle" data-width="30">
                              </div>
                          </form>
                    </td>

                    <td>
                       
                            
                            <a href="{{ route('admin.listing.edit', $data->id) }}"
                           class="btn btn-sm btn-default"
                            data-bs-toggle="tooltip" data-bs-placement="top" title="Edit">
                            <i class="bi bi-pencil-square"></i>
                           </a>

                            <button type="button"
                            class="btn btn-sm btn-danger"
                            data-bs-toggle="tooltip" data-bs-placement="top" title="Delete"
                            onclick="confirmDelete(event, 'deleteForm{{ $data['id'] }}')">
                                <i class="bi bi-trash"></i>
                              </button>
                           
                        <form action="{{ route('admin.listing.destroy', $data['id']) }}" method="POST" id="deleteForm{{ $data['id'] }}" style="display: none;">
                            @csrf
                            @method('DELETE')
                        </form>


                         <a href="{{ route('admin.listing.availabilities', $data->id) }}"
                               class="btn btn-sm btn-info"
                               data-bs-toggle="tooltip" data-bs-placement="top" title="Manage Availabilities">
                                <i class="bi bi-calendar-check"></i>
                        </a>

                            <!-- Manage Pricing Rules -->
                            <a href="{{ route('admin.listing.pricing-rules', $data->id) }}"
                               class="btn btn-sm btn-warning"
                               data-bs-toggle="tooltip" data-bs-placement="top" title="Manage Pricing Rules">
                                <i class="bi bi-currency-dollar"></i>
                            </a>


                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>


     <nav class="float-end mt-0" aria-label="Page navigation">
       {{ $listings->appends(request()->except('page'))->links() }}
    </nav>
 
</div>

