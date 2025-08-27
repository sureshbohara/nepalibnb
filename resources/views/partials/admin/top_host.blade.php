<!-- Top 5 Hosts Section -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card radius-10">
            <div class="card-header">
                <h5 class="card-title mb-0">Top 5 Hosts</h5>
            </div>
            <div class="card-body">
                @if($topHosts->isEmpty())
                    <p class="text-muted">No hosts found.</p>
                @else
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Image</th>
                                <th scope="col">Host</th>
                                <th scope="col">Email</th>
                                <th scope="col">Listings</th>
                                <th scope="col">Verified</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($topHosts as $index => $host)
                                <tr>
                                    <th scope="row">{{ $index + 1 }}</th>
                                    <td>
                                        <img src="{{ $host->image_url }}" alt="{{ $host->name ?? 'Unknown' }}" class="rounded-circle me-2" width="40" height="40">
                                    </td>
                                    <td>{{ $host->name ?? 'Unknown' }}</td>
                                    <td>{{ $host->email ?? 'Unknown' }}</td>
                                    <td>{{ $host->listings_count }}</td>
                                    <td>
                                        <span class="badge {{ $host->is_verified ? 'bg-success' : 'bg-warning' }}">
                                            {{ $host->is_verified ? 'Verified' : 'Not Verified' }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>
    </div>
</div>