<?php
/*
Plugin Name: Horizon Travel Booking & Destinations
Description: Provides Destination CPT, [travel_destinations], [travel_itinerary], and [travel_booking_form] shortcodes for Project 4 (CO2/CO3).
Version: 1.0.0
Author: Imtiaj Uddin Nayon
*/

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function htb_register_cpt() {
	register_post_type( 'travel_destination', array(
		'labels'      => array( 'name' => 'Destinations', 'singular_name' => 'Destination' ),
		'public'      => true,
		'menu_icon'   => 'dashicons-palmtree',
		'supports'    => array( 'title', 'editor', 'thumbnail' ),
	) );
	register_taxonomy( 'travel_region', 'travel_destination', array(
		'label'        => 'Regions',
		'hierarchical' => true,
		'public'       => true,
	) );
}
add_action( 'init', 'htb_register_cpt' );

function htb_destinations_shortcode() {
	$places = array(
		array( 'name' => 'Sajek Valley Clouds', 'region' => 'hills', 'days' => '3D / 2N', 'price' => '৳ 5,500', 'desc' => 'Sunrise views above cloud decks, Konglak Hill trek & bamboo cottages.' ),
		array( 'name' => 'Saint Martin Coral Island', 'region' => 'coast', 'days' => '3D / 2N', 'price' => '৳ 7,200', 'desc' => 'Turquoise Bay waters, Chhera Dwip boat tour & fresh beach BBQ.' ),
		array( 'name' => 'Srimangal Tea Trails', 'region' => 'heritage', 'days' => '2D / 1N', 'price' => '৳ 4,200', 'desc' => 'Lawachara rainforest walk, Baikka Beel birds & 7-layer tea.' ),
		array( 'name' => 'Bandarban Nilgiri & Boga Lake', 'region' => 'hills', 'days' => '4D / 3N', 'price' => '৳ 8,400', 'desc' => 'Highland peaks, tribal culture & crystal-clear mountain lake.' ),
	);
	ob_start();
	?>
	<div class="dest-filters">
		<button class="dest-tab active" data-region="all">All Regions</button>
		<button class="dest-tab" data-region="hills">Hill Tracts</button>
		<button class="dest-tab" data-region="coast">Coast &amp; Islands</button>
		<button class="dest-tab" data-region="heritage">Tea &amp; Heritage</button>
	</div>
	<div class="dest-grid">
		<?php foreach ( $places as $p ) : ?>
			<article class="dest-card" data-region="<?php echo esc_attr( $p['region'] ); ?>">
				<div class="dest-meta"><span><?php echo esc_html( $p['region'] ); ?></span><span><?php echo esc_html( $p['days'] ); ?></span></div>
				<h3><?php echo esc_html( $p['name'] ); ?></h3>
				<p><?php echo esc_html( $p['desc'] ); ?></p>
				<div class="dest-foot"><span>From <?php echo esc_html( $p['price'] ); ?></span><a href="#booking">Book &rarr;</a></div>
			</article>
		<?php endforeach; ?>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'travel_destinations', 'htb_destinations_shortcode' );

function htb_itinerary_shortcode() {
	$days = array(
		array( 'title' => 'Day 1: Dhaka Departure & Scenic Hill Drive', 'detail' => 'Overnight AC coach to Khagrachari, breakfast stop, and Chander Gari jeep climb to Sajek Ruilui Para.' ),
		array( 'title' => 'Day 2: Konglak Peak Sunrise & Sunset Deck', 'detail' => 'Early morning ridge trek to Konglak Hill, afternoon village walk, and acoustic bonfire evening.' ),
		array( 'title' => 'Day 3: Alutila Cave, Risang Waterfall & Return', 'detail' => 'Morning descent with Alutila natural cave exploration and comfortable evening return to Dhaka.' ),
	);
	ob_start();
	?>
	<div class="itin-list">
		<?php foreach ( $days as $idx => $d ) : ?>
			<div class="itin-day">
				<button class="itin-btn" type="button"><?php echo esc_html( $d['title'] ); ?><span><?php echo $idx === 0 ? '−' : '+'; ?></span></button>
				<div class="itin-body<?php echo $idx === 0 ? ' open' : ''; ?>"><p><?php echo esc_html( $d['detail'] ); ?></p></div>
			</div>
		<?php endforeach; ?>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'travel_itinerary', 'htb_itinerary_shortcode' );

function htb_booking_shortcode() {
	ob_start();
	?>
	<div class="booking-card">
		<form id="travelBookingForm" class="booking-form">
			<div>
				<label for="travelerName">Lead Traveler Name</label>
				<input type="text" id="travelerName" placeholder="e.g. Imtiaj Uddin Nayon" required />
			</div>
			<div>
				<label for="pkgSelect">Destination Package</label>
				<select id="pkgSelect">
					<option value="Sajek Valley Clouds" data-price="5500">Sajek Valley Clouds (৳ 5,500 / person)</option>
					<option value="Saint Martin Coral Island" data-price="7200">Saint Martin Coral Island (৳ 7,200 / person)</option>
					<option value="Srimangal Tea Trails" data-price="4200">Srimangal Tea Trails (৳ 4,200 / person)</option>
					<option value="Bandarban Nilgiri" data-price="8400">Bandarban Nilgiri &amp; Boga Lake (৳ 8,400 / person)</option>
				</select>
			</div>
			<div>
				<label for="travelersCount">Number of Travelers</label>
				<input type="number" id="travelersCount" min="1" max="30" value="2" required />
			</div>
			<button type="submit" class="tr-btn">Reserve Package</button>
		</form>
		<div class="estimate-box">
			<span>Estimated Total Package Cost</span>
			<strong id="totalEstimate">৳ 11,000</strong>
			<p>Includes transport, eco-resort stay, breakfast, and local guide.</p>
			<p id="bookStatus" class="book-status" aria-live="polite"></p>
		</div>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'travel_booking_form', 'htb_booking_shortcode' );
