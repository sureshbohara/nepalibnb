<!-- Recent Listings and Top Categories Section -->
<div class="row mt-4">
    <div class="col-12 col-md-8 mb-4">
        <div class="card radius-10">
            <div class="card-header">
                <h5 class="card-title mb-0">Recent Listings</h5>
            </div>
            <div class="card-body">
                @if($recentListings->isEmpty())
                    <p class="text-muted">No recent listings found.</p>
                @else
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Title</th>
                                <th scope="col">Host</th>
                                <th scope="col">Category</th>
                                <th scope="col">Created At</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentListings as $index => $listing)
                                <tr>
                                    <th scope="row">{{ $index + 1 }}</th>
                                    <td>{{ $listing->title ?? 'Untitled' }}</td>
                                    <td>{{ $listing->user ? $listing->user->name : 'Unknown' }}</td>
                                    <td>{{ $listing->category ? $listing->category->name : 'Uncategorized' }}</td>
                                    <td>{{ $listing->created_at->format('M d, Y') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>
    </div>

    <div class="col-12 col-md-4 mb-4">
        <div class="card radius-10">
            <div class="card-header">
                <h5 class="card-title mb-0">Top 5 Categories</h5>
            </div>
            <div class="card-body">
                @if($topCategories->isEmpty())
                    <p class="text-muted">No categories found.</p>
                @else
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Category</th>
                                <th scope="col">Listings</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($topCategories as $index => $category)
                                <tr>
                                    <th scope="row">{{ $index + 1 }}</th>
                                    <td>{{ $category->name ?? 'Unknown' }}</td>
                                    <td>{{ $category->listings_count }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>
    </div>
</div>