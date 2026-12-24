@php($reviews = config('testimonials'))
@if ($reviews)
    <!-- ===== Testimonials Section Start ===== -->
    <section class="sec" id="testimonials">
      <div class="wrap">
        <div class="sec-head sec-head--center reveal">
          <span class="eyebrow"><i class="ic ic-chat-round-like-linear" aria-hidden="true"></i>Testimonials</span>
          <h2>Technology that makes <span class="serif grad-text">a difference</span></h2>
        </div>
      </div>
      {{-- Three or more reviews scroll; fewer sit still in the centre --}}
      <div class="{{ count($reviews) > 2 ? 'marquee' : 'quotes-static' }}">
        @foreach (count($reviews) > 2 ? [false, true] : [false] as $isCopy)
          <div class="{{ count($reviews) > 2 ? 'marquee__track' : 'quotes-static__row' }}" @if ($isCopy) aria-hidden="true" @endif>
            @foreach ($reviews as $review)
              <figure class="quote m-0">
                <blockquote class="quote__text">“{{ $review['quote'] }}”</blockquote>
                <figcaption class="person">
                  <span class="person__av av-{{ ['a', 'b', 'c'][$loop->index % 3] }}" aria-hidden="true">{{ Str::initials($review['name'], capitalize: true) }}</span>
                  <span><span class="person__name">{{ $review['name'] }}</span><span class="person__role">{{ $review['role'] }}</span></span>
                </figcaption>
              </figure>
            @endforeach
          </div>
        @endforeach
      </div>
    </section>
    <!-- ===== Testimonials Section End ===== -->
@endif
