<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="tr-header">
  <div class="tr-wrap tr-nav-row">
    <a class="tr-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
      <span>🧭</span> <span>Bangla <strong>Horizon</strong></span>
    </a>
    <button class="tr-burger" id="trBurger" aria-label="Menu">☰</button>
    <nav class="tr-nav" id="trNav">
      <a href="#destinations">Destinations</a>
      <a href="#itinerary">Itineraries</a>
      <a href="#gallery">Gallery</a>
      <a href="#booking" class="tr-cta">Book Trip</a>
    </nav>
  </div>
</header>
