@extends('layouts.main')

@section('meta_title', $metaTitle)
@section('meta_description', $metaDescription)
@section('meta_keywords', $metaKeywords)
@section('meta_robots', 'index, follow')

@section('content')
<section class="inner-section section">
    <div class="container">

        {{-- Page Title --}}
        <header class="">
            <h1 class="fw-bold">{{ $page->name }}</h1>
        </header>
        @if ($page->image)
        <figure class="text-center">
            <img src="{{ $page->image_url }}" alt="{{ $page->name }}" 
                class="img-fluid rounded shadow-sm mb-3" 
                style="max-height: 400px; object-fit: cover;"
                loading="lazy"
            >
        </figure>
        @endif

        <div class="row">
            {{-- Excerpt --}}
            @if ($page->excerpt)
            <div class="col-12">
                <p class="lead text-secondary">{{ $page->excerpt }}</p>
            </div>
            @endif
            @if (!empty($page->feature_list))
            <section class="col-md-12" aria-labelledby="featuresHeading">
                <ul class="list-unstyled">
                    @foreach ($page->feature_list as $feature)
                    <li><i class="fa fa-check text-success me-2"></i>  {{ $feature }}</li>
                    @endforeach
                </ul>
            </section>
            @endif

            {{-- Main Content --}}
            <article class="col-md-12">
                <div class="content-body">
                    {!! $page->description !!}
                </div>
            </article>
        </div>

        {{-- FAQs Accordion --}}
        @if (!empty($page->faqs))
        <section class="" aria-label="Frequently Asked Questions">
            <h2 class="mb-3">Frequently Asked Questions</h2>
            <div class="accordion" id="pageFaqAccordion">
                @foreach ($page->faqs as $index => $faq)
                <div class="accordion-item">
                    <h3 class="accordion-header" id="heading{{ $index }}">
                        <button class="accordion-button {{ $index > 0 ? 'collapsed' : '' }}" type="button"
                            data-bs-toggle="collapse" data-bs-target="#collapse{{ $index }}"
                            aria-expanded="{{ $index === 0 ? 'true' : 'false' }}"
                            aria-controls="collapse{{ $index }}">
                            {{ $faq['question'] }}
                        </button>
                    </h3>
                    <div id="collapse{{ $index }}" 
                        class="accordion-collapse collapse {{ $index === 0 ? 'show' : '' }}" 
                        aria-labelledby="heading{{ $index }}" 
                        data-bs-parent="#pageFaqAccordion">
                        <div class="accordion-body">
                            {{ $faq['answer'] }}
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </section>
        @endif

    </div>
</section>
@endsection
