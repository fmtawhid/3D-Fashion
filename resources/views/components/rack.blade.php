    <section class="hero" id="top">
      <div class="hero-sky"></div>
      <div class="hero-copy">
        <h1>WINTER ESSENTIALS</h1>
      </div>
      <div class="hero-stage">
        <div class="orbit orbit-one"></div><div class="orbit orbit-two"></div>
        <div class="hero-product" id="hero-product">
          <div class="rack-rail" aria-hidden="true"></div>
          <div class="rack-window" id="rack-window" tabindex="0" role="region" aria-label="Jacket rack carousel">
            <div class="rack-jackets" aria-label="Puffer jackets displayed on a rail">
              @foreach ($rack as $item)
                <button class="jacket" type="button" aria-label="Jacket 1: hover or focus to view the front">
                  <span class="jacket-flip"><span class="jacket-face jacket-side"><img src="{{ $item->image_one ? Illuminate\Support\Facades\Storage::disk('public')->url($item->image_one) : asset('assets/img/side.png') }}" alt=""></span><span class="jacket-face jacket-front"><img src="{{ $item->image_two ? Illuminate\Support\Facades\Storage::disk('public')->url($item->image_two) : asset('assets/img/front.png') }}" alt=""></span></span>
                </button>
              @endforeach


            </div>
          </div>
        </div>

      </div>
      <div class="hero-bottom"><span>DESIGNED FOR THE EVERYDAY OUT THERE</span><span>01 — 04</span></div>
      <div class="hero-glow"></div>
    </section>
