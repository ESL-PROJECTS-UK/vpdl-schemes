<?php
/*
Template Name: Front Page
*/

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$brand    = vpdl_schemes_brand_info();
$pulse    = vpdl_schemes_pulse_urls();
$img_base = get_stylesheet_directory_uri() . '/assets/img/';
$logo_url = $img_base . 'logo.png';

$top_banner_text = 'Serving Homeowners, Landlords & Developers All Over the UK';

$schemes = array(
	array( 'cat' => 'extension', 'badge' => 'Rear Extension', 'title' => 'Wrap-Around Family Extension', 'desc' => 'Coordinated planning, structural steelwork, and a finished garden patio.', 'img' => '22.jpg' ),
	array( 'cat' => 'extension', 'badge' => 'Ground Floor', 'title' => 'Single-Storey Rear Scheme', 'desc' => 'Full bi-fold glazed extension with Building Control sign-off.', 'img' => '5.jpg' ),
	array( 'cat' => 'loft', 'badge' => 'Loft & Roof', 'title' => 'Dormer & Mansard Conversion', 'desc' => 'Structural ridge beams, dormer elevations, and interior layout plans.', 'img' => '3.jpg' ),
	array( 'cat' => 'commercial', 'badge' => 'Class MA', 'title' => 'Multi-Unit Brick Conversion', 'desc' => 'Commercial-to-residential Prior Approval and multi-unit delivery.', 'img' => '1.jpg' ),
	array( 'cat' => 'commercial', 'badge' => 'Mixed Use', 'title' => 'Refurbishment & Roof Upgrade', 'desc' => 'Full exterior redesign with coordinated steel and glazing work.', 'img' => '2.jpg' ),
	array( 'cat' => 'extension', 'badge' => 'Full Delivery', 'title' => 'Side Return & Driveway Scheme', 'desc' => 'Measured survey, planning submission, and external works coordination.', 'img' => '4.jpg' ),
);

$whatsapp_expert_url = add_query_arg( 'text', rawurlencode( 'Hi VPDL, I would like to speak to an expert about a construction scheme.' ), $brand['whatsapp'] );
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

	<div class="sch-topbar">
		<div class="sch-wrap sch-topbar-inner">
			<span><?php echo esc_html( $top_banner_text ); ?></span>
			<span>
				<a href="<?php echo esc_url( $whatsapp_expert_url ); ?>" target="_blank" rel="noopener noreferrer">WhatsApp: <?php echo esc_html( $brand['phone'] ); ?></a>
				·
				<a href="mailto:<?php echo esc_attr( $brand['email'] ); ?>"><?php echo esc_html( $brand['email'] ); ?></a>
			</span>
		</div>
	</div>

	<header class="sch-header">
		<div class="sch-wrap sch-nav-inner">
			<a class="sch-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<?php if ( has_custom_logo() ) : ?>
					<?php the_custom_logo(); ?>
				<?php else : ?>
					<img src="<?php echo esc_url( $logo_url ); ?>" alt="VPDL Construction Schemes Logo">
				<?php endif; ?>
				<span class="sch-brand-tag"><?php echo esc_html( $brand['code'] ); ?></span>
			</a>
			<div class="sch-actions">
				<a class="sch-btn sch-btn-ghost" href="<?php echo esc_url( $whatsapp_expert_url ); ?>" target="_blank" rel="noopener noreferrer">Speak to an Expert</a>
				<a class="sch-btn sch-btn-ghost" href="<?php echo esc_url( $pulse['contact'] ); ?>">Contact Us</a>
				<a class="sch-btn sch-btn-primary" id="schHeaderEstimateBtn" href="<?php echo esc_url( $pulse['estimate'] ); ?>">Create Your Budget Estimate</a>
			</div>
		</div>
	</header>

	<main>
		<!-- Section 1: Full-Width Visual Hero -->
		<section class="sch-hero">
			<img class="sch-hero-bg" src="<?php echo esc_url( $img_base . '11.jpg' ); ?>" alt="VPDL UK Residential and Commercial Construction Schemes">
			<div class="sch-hero-overlay" aria-hidden="true"></div>
			<div class="sch-wrap">
				<div class="sch-hero-content">
					<span class="sch-kicker">Construction Schemes &amp; Delivery · All Over the UK</span>
					<h1>Well-planned UK residential &amp; commercial schemes.</h1>
					<p class="sch-lead">From early checks and planning through structural calculations and build delivery, everything is kept together in your Pulse account.</p>
					<div class="sch-actions">
						<a class="sch-btn sch-btn-primary" href="<?php echo esc_url( $whatsapp_expert_url ); ?>" target="_blank" rel="noopener noreferrer">Speak to an Expert</a>
						<a class="sch-btn sch-btn-purple" id="schHeroEstimateBtn" href="<?php echo esc_url( $pulse['estimate'] ); ?>">Create Your Budget Estimate</a>
						<a class="sch-btn sch-btn-outline-light" href="<?php echo esc_url( $pulse['dashboard'] ); ?>">Create Your Project Concept Designs</a>
					</div>
				</div>
			</div>
		</section>

		<!-- Section 2: Filterable Scheme Showcase -->
		<section class="sch-section">
			<div class="sch-wrap">
				<div class="sch-section-head">
					<h2>Delivered &amp; Active Schemes</h2>
					<p>Filter our recent projects by type to explore how we work and create your budget estimate online.</p>
				</div>

				<div class="sch-filter-bar" role="group" aria-label="Filter schemes">
					<button type="button" class="sch-filter-btn is-active" data-filter="all" aria-pressed="true">All Schemes</button>
					<button type="button" class="sch-filter-btn" data-filter="extension" aria-pressed="false">Extensions</button>
					<button type="button" class="sch-filter-btn" data-filter="loft" aria-pressed="false">Loft &amp; Roof</button>
					<button type="button" class="sch-filter-btn" data-filter="commercial" aria-pressed="false">Commercial / Class MA</button>
				</div>

				<div class="sch-portfolio-grid">
					<?php foreach ( $schemes as $item ) : ?>
						<article class="sch-card" data-category="<?php echo esc_attr( $item['cat'] ); ?>">
							<div class="sch-card-media">
								<img src="<?php echo esc_url( $img_base . $item['img'] ); ?>" alt="<?php echo esc_attr( $item['title'] . ' — UK ' . $item['badge'] ); ?>">
								<span class="sch-card-badge"><?php echo esc_html( $item['badge'] ); ?></span>
							</div>
							<div class="sch-card-body">
								<small>VPDL Scheme</small>
								<h3><?php echo esc_html( $item['title'] ); ?></h3>
								<p><?php echo esc_html( $item['desc'] ); ?></p>
							</div>
						</article>
					<?php endforeach; ?>
				</div>
			</div>
		</section>

		<!-- Section 3: Pulse Customer Band -->
		<section class="sch-cta-section">
			<div class="sch-wrap">
				<div class="sch-cta-band">
					<div>
						<span class="sch-kicker">Start Your Project</span>
						<h2>View &amp; download your scheme estimate.</h2>
						<p>Get started online below, or reach our team at <?php echo esc_html( $brand['email'] ); ?> and WhatsApp <?php echo esc_html( $brand['phone'] ); ?>.</p>
					</div>
					<div class="sch-actions">
						<a class="sch-btn sch-btn-primary" href="<?php echo esc_url( $pulse['dashboard'] ); ?>">Create Your Project Concept Designs ↗</a>
						<a class="sch-btn sch-btn-outline-light" href="<?php echo esc_url( $whatsapp_expert_url ); ?>" target="_blank" rel="noopener noreferrer">WhatsApp Desk</a>
					</div>
				</div>
			</div>
		</section>
	</main>

	<footer class="sch-footer">
		<div class="sch-wrap sch-topbar-inner">
			<span>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> VPDL · <?php echo esc_html( $brand['host'] ); ?> · Registered in England · All Over the UK</span>
			<span class="sch-footer-links">
				<a href="<?php echo esc_url( $pulse['estimate'] ); ?>">Create Your Budget Estimate</a>
				·
				<a href="<?php echo esc_url( $pulse['dashboard'] ); ?>">Create Your Project Concept Designs</a>
				·
				<a href="mailto:<?php echo esc_attr( $brand['email'] ); ?>"><?php echo esc_html( $brand['email'] ); ?></a>
			</span>
		</div>
	</footer>

	<script>
	(function() {
		var btns = document.querySelectorAll('.sch-filter-btn');
		var cards = document.querySelectorAll('.sch-card');
		btns.forEach(function(btn) {
			btn.addEventListener('click', function() {
				var filter = btn.getAttribute('data-filter');
				btns.forEach(function(b) {
					b.classList.remove('is-active');
					b.setAttribute('aria-pressed', 'false');
				});
				btn.classList.add('is-active');
				btn.setAttribute('aria-pressed', 'true');
				cards.forEach(function(card) {
					var match = filter === 'all' || card.getAttribute('data-category') === filter;
					card.classList.toggle('is-hidden', !match);
				});
			});
		});
	})();
	</script>

<?php wp_footer(); ?>
</body>
</html>