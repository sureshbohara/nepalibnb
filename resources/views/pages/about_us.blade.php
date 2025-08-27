@extends('layouts.main')

@section('meta_title', 'About Us | Nepali BNB')
@section('meta_description', 'Learn more about Nepali BNB, our mission, and our story.')
@section('meta_keywords', 'vacation rentals Nepal, homestays Kathmandu, affordable lodging Kathmandu, Nepali BNB, travel Nepal, guest houses Pokhara, booking vacation home')
@section('meta_image', asset('default/logo.png'))
@section('meta_robots', 'index, follow')

@section('content')

<section class="mission-vision-section section" aria-label="Mission, Vision, and Values">
  <div class="container">
    <center>
      <div class="row">
        <h1 class="title">{{ old('process_title', $setting->process_title ?? 'Our Mission, Vision & Values') }}</h1>
        <p class="sub_title">{{ old('process_sub_title', $setting->process_sub_title ?? 'Discover what drives Nepali BNB.') }}</p>
      </div>
    </center>

    <div class="row g-4 card-row">
      @if(isset($setting) && !empty($setting->process_item) && is_array($setting->process_item))
        @foreach($setting->process_item as $index => $process)
          <div class="col-12 col-md-4">
            <article class="card card-{{ $index == 0 ? 'mission' : ($index == 1 ? 'vision' : 'values') }}" role="region" aria-labelledby="card-{{ $index }}">
              <div class="card-icon" aria-hidden="true">{!! $process['icon'] ?? '' !!}</div>
              <h2 class="card-title" id="card-{{ $index }}">{{ e($process['title'] ?? '') }}</h2>
              <hr class="card-divider" />
              <p class="card-text">
                {{ e($process['content'] ?? '') }}
              </p>
            </article>
          </div>
        @endforeach
      @else
        <p>No mission, vision, or values available at the moment.</p>
      @endif
    </div>
  </div>
</section>

<section class="onsite-it-media section" aria-label="Vacation Rentals and Homestays in Nepal" role="region" aria-labelledby="vacation-rentals-title">
  <div class="container">
    @if(isset($setting) && $setting->info1 && $setting->info2 && $setting->info3)
      <h2 id="vacation-rentals-title" class="title">{{ old('info1', $setting->info1) }}</h2>
      <p class="sub_title">{{ old('info2', $setting->info2) }}</p>
      <p>{{ old('info3', $setting->info3) }}</p>
    @else
      <h2 id="vacation-rentals-title" class="title">Explore Vacation Rentals in Nepal</h2>
      <p class="sub_title">Experience Nepal with unique stays.</p>
      <p>Nepali BNB offers a range of accommodations to suit every traveler’s needs.</p>
    @endif
  </div>
</section>

<style>

  .card {
    padding: 1.5rem;
    border-radius: 12px;
    box-shadow: var(--nepalibnb-shadow);
    background: var(--nepalibnb-white);
    display: flex;
    flex-direction: column;
    justify-content: flex-start;
    transition: var(--nepalibnb-transition);
    position: relative;
    overflow: hidden;
    min-height: auto;
    height: auto;
    color: var(--nepalibnb-secondary);
  }

  .card-row.g-4 {
    display: flex;
    flex-wrap: wrap;
    gap: 1.5rem;
  }

  .card-row.g-4 .col-12.col-md-4 {
    display: flex;
    flex: 1 1 30%;
  }

  .card-row.g-4 .card {
    flex: 1;
  }

  .card-mission {
    background: linear-gradient(135deg, var(--nepalibnb-primary), var(--nepalibnb-secondary));
    color: var(--nepalibnb-white);
  }

  .card-vision {
    background: linear-gradient(135deg, var(--nepalibnb-secondary), var(--nepalibnb-light-gray));
    color: var(--nepalibnb-dark);
  }

  .card-values {
    background: linear-gradient(135deg, var(--nepalibnb-primary), var(--nepalibnb-light-gray));
    color: var(--nepalibnb-dark);
  }

  .card:hover {
    transform: translateY(-6px);
    box-shadow: var(--nepalibnb-shadow-hover);
  }

  .card:focus-within {
    outline: 2px solid var(--nepalibnb-primary);
    outline-offset: 2px;
  }

  .card-icon {
    font-size: 2.25rem;
    margin-bottom: 0.75rem;
    color: inherit;
    transition: var(--nepalibnb-transition);
  }

  .card:hover .card-icon {
    transform: scale(1.1);
  }

  .card-title {
    font-size: clamp(1.4rem, 3.5vw, 1.6rem);
    font-weight: 600;
    text-transform: uppercase;
    margin-bottom: 0.5rem;
    color: inherit;
  }

  .card-divider {
    border: 2px solid rgba(255, 255, 255, 0.7);
    margin: 0.5rem 0 1rem 0;
    width: 60px;
    transition: width var(--nepalibnb-transition);
  }

  .card:hover .card-divider {
    width: 100px;
  }

  .card-text {
    font-size: clamp(0.85rem, 2.5vw, 0.95rem);
    line-height: 1.7;
    text-align: left;
    color: inherit;
  }

  .onsite-it-media {
    background: var(--nepalibnb-light-gray);
    padding: 3rem 0;
    color: var(--nepalibnb-secondary);
  }

  .onsite-it-media p {
    max-width: 700px;
    margin: 0 auto 1.5rem;
    font-size: 1.1rem;
    line-height: 1.7;
    text-align: center;
  }

  @media (max-width: 768px) {
    .card {
      padding: 1rem;
    }

    .card-title {
      font-size: clamp(1.2rem, 3vw, 1.4rem);
    }

    .card-text {
      font-size: clamp(0.8rem, 2.2vw, 0.9rem);
    }

    .card-row.g-4 {
      flex-direction: column;
    }
  }
</style>

@endsection