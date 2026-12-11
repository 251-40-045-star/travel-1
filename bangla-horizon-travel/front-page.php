<?php get_header(); ?>
<main>
  <section class="tr-hero">
    <div class="tr-wrap hero-box">
      <div>
        <span class="tr-pill">Curated Eco-Tours • Guided Itineraries • Trip Estimate</span>
        <h1><?php echo esc_html( get_theme_mod( 'bht_headline', 'Discover Hidden Horizons Across Bangladesh' ) ); ?></h1>
        <p>Plan coastal escapes, hill-tract treks, and heritage trails with transparent day-by-day itineraries and smart group booking.</p>
        <div class="hero-actions">
          <a href="#destinations" class="tr-btn">Browse Destinations</a>
          <a href="#booking" class="tr-btn-out">Estimate &amp; Book</a>
        </div>
      </div>
      <div class="hero-stats">
        <div class="stat-tile"><strong>18+</strong><span>Curated Routes</span></div>
        <div class="stat-tile"><strong>4.9★</strong><span>Traveler Rating</span></div>
        <div class="stat-tile"><strong>24/7</strong><span>Local Guides</span></div>
      </div>
    </div>
  </section>

  <section id="destinations" class="tr-sec">
    <div class="tr-wrap">
      <h2>Top Travel Destinations</h2>
      <?php
      if ( shortcode_exists( 'travel_destinations' ) ) {
        echo do_shortcode( '[travel_destinations]' );
      } else {
        echo '<p>Activate the <strong>Horizon Travel Booking</strong> plugin to display destinations.</p>';
      }
      ?>
    </div>
  </section>

  <section id="itinerary" class="tr-sec tr-alt">
    <div class="tr-wrap">
      <h2>3-Day Sample Itinerary — Sajek &amp; Kaptai Trail</h2>
      <?php
      if ( shortcode_exists( 'travel_itinerary' ) ) {
        echo do_shortcode( '[travel_itinerary]' );
      }
      ?>
    </div>
  </section>

  <section id="gallery" class="tr-sec">
    <div class="tr-wrap">
      <h2>Travel Visual Gallery</h2>
      <div class="tr-gal-grid">
        <div class="tr-gal card-sea"><span>Cox's Bazar &amp; Saint Martin</span><h3>Emerald Coastline</h3></div>
        <div class="tr-gal card-hill"><span>Sajek Valley</span><h3>Above the Clouds</h3></div>
        <div class="tr-gal card-tea"><span>Srimangal</span><h3>Misty Tea Gardens</h3></div>
        <div class="tr-gal card-river"><span>Sundarbans</span><h3>Mangrove Waterways</h3></div>
      </div>
    </div>
  </section>

  <section id="booking" class="tr-sec tr-alt">
    <div class="tr-wrap">
      <h2>Smart Trip Estimator</h2>
      <?php
      if ( shortcode_exists( 'travel_booking_form' ) ) {
        echo do_shortcode( '[travel_booking_form]' );
      }
      ?>
    </div>
  </section>
</main>
<?php get_footer(); ?>
