<div class="row">
    <div class="table-responsive">
        <table class="table table-striped table-bordered align-middle">
            <thead>
                <tr>
                    <th>🖼️ Profile</th>
                    <th>👤 Name</th>
                    <th>🛡️ Phone No</th>
                    <th>📧 Email</th>
                    <th>✅ Email Verified</th>
                    <th>🔛 Status</th>
                    <th>⚙️ Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($host as $data)
                    <tr>
                        <td>
                            <img src="{{ $data->image_url ?? asset('images/default-profile.png') }}" 
                                 alt="{{ $data->name }}" 
                                 style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px;">
                        </td>
                        <td>{{ $data->name }}</td>
                        <td>{{ $data->phone_number }}</td>
                        <td>{{ $data->email }}</td>
                        <td>
                            {{ $data->email_verified_at ? $data->email_verified_at->format('Y-m-d H:i') : 'Not Verified' }}
                        </td>

                    <td>
                       <form id="status{{ $data->id }}" action="{{ route('admin.host.status') }}" method="post">@csrf
                      <input type="hidden" value="{{ $data->id }}" name="status_id">
                       <div id="checkbox{{ $data->id }}">
                         <input type="checkbox" {{ $data->status == 1 ? 'checked' : '' }} data-toggle="toggle" data-width="30">
                      </div>
                    </form>
                   </td>


                     <td>
                  <div class="btn-group" role="group" aria-label="Actions">
                    <a href="{{ route('admin.host.edit', $data['id']) }}"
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
                  </div>
                  <form action="{{ route('admin.host.destroy', $data['id']) }}" method="POST" id="deleteForm{{ $data['id'] }}" style="display: none;">
                    @csrf
                    @method('DELETE')
                  </form>

                </td>


                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="d-flex justify-content-end mt-3">
        @if($host instanceof \Illuminate\Pagination\LengthAwarePaginator)
            {{ $host->appends(request()->except('page'))->links() }}
        @endif
    </div>
</div>