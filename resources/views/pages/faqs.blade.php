@extends('layouts.main')

@section('meta_title', 'FAQs | Nepali BNB')
@section('meta_description', 'Find answers to frequently asked questions about Nepali BNB.')
@section('meta_keywords', 'faq, help, support, Nepali BNB, questions')
@section('meta_image', asset('default/logo.png'))
@section('meta_robots', 'index, follow')

@section('content')

<section class="faq-simple-section section" aria-label="Frequently Asked Questions">
  <div class="container">
    <div class="row">
      <div class="col-lg-8 col-md-10 col-12 mx-auto">
        <h1 class="title">Frequently Asked Questions</h1>
        <p class="sub_title">Quick answers to common questions.</p>
        <div class="faq-list">
          @foreach ($faqs as $faq)
            <div class="faq-item">
              <h3 class="faq-question">{{ $faq->question }}</h3>
              <p class="faq-answer">{{ $faq->answer }}</p>
            </div>
          @endforeach
        </div>
      </div>
    </div>
  </div>
</section>
<style>
  .faq-simple-section {
    padding: 3rem 1rem;
  }
  .faq-item {
    margin-bottom: 1.5rem;
    border-bottom: 1px solid #ddd;
    padding-bottom: 1rem;
  }
  .faq-question {
    font-size: 1.1rem;
    font-weight: 600;
    color: var(--nepalibnb-secondary);
    margin-bottom: 0.5rem;
  }
  .faq-answer {
    font-size: 1rem;
    color: var(--nepalibnb-text-gray);
    line-height: 1.5;
    margin: 0;
  }
  @media (max-width: 480px) {

    .faq-question {
      font-size: 1rem;
    }

    .faq-answer {
      font-size: 0.95rem;
    }
  }
</style>

@endsection