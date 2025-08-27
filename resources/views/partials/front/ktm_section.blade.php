<section class="homes-section kathmandu-homes-section section" aria-labelledby="kathmandu-homes-title">
  <div class="container">
    <header class="text-center mb-4">
      <h2 id="kathmandu-homes-title" class="title">Experience the Best of the Kathmandu Valley</h2>
      <p class="sub_title">Browse homes in Kathmandu, Lalitpur, and Bhaktapur — the cultural gems of Nepal.</p>
    </header>
    <div class="owl-carousel owl-theme packageSolution" role="region" aria-label="Kathmandu homes carousel">
      @foreach ($ktmListing as $listing)
        <x-home-card :listing="$listing" altText="a vibrant urban stay" />
      @endforeach
    </div>
  </div>
</section>



<section class="homes-section pokhara-homes-section section" aria-labelledby="pokhara-homes-title">
  <div class="container">
    <header class="text-center mb-4">
      <h2 id="pokhara-homes-title" class="title text-light">Stay near Phewa Lake</h2>
      <p class="sub_title text-light">Discover the best places to stay in Pokhara, handpicked by guests.</p>
    </header>
    <div class="owl-carousel owl-theme packageSolution" role="region" aria-label="Pokhara homes carousel">
      @foreach ($pokharaListing as $listing)
        <x-home-card :listing="$listing" altText="a serene lakeside stay" />
      @endforeach
    </div>
  </div>
</section>
