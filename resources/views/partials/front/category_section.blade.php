<section class="popular-homes-section section">
  <div class="container">
    <div class="text-center mb-4">
      <h2 class="title">Find spaces that suit your style</h2>
      <p class="sub_title">Discover the best places to stay in Kathmandu, Nepal, handpicked by guests.</p>
    </div>

    <div class="row g-4 justify-content-center">
      @forelse($subcategories as $subcategory)
        <div class="col-4 col-sm-4 col-md-2 col-lg-1 d-flex flex-column align-items-center">
          <a href="{{ route('search', ['category_slug' => $subcategory->slug]) }}" class="circle-card">
            <div class="circle-card__image-wrapper">
              <img src="{{ $subcategory->image_url }}" alt="{{ $subcategory->name }}" loading="lazy">
              <span class="circle-card__badge">+{{ $subcategory->listings()->count() }}</span>
            </div>
          </a>
          <p class="circle-card__title">{{ $subcategory->name }}</p>
        </div>
      @empty
        <div class="col-12 text-center">
          <p>No subcategories found.</p>
        </div>
      @endforelse
    </div>
  </div>
</section>