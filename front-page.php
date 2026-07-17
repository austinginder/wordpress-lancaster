<?php
/**
 * Front page — the full WordPress Lancaster landing design.
 */

get_header();

$localmeet   = wpl_theme_localmeet_url();
$directions  = wpl_theme_directions_url();
$topics      = wpl_theme_recent_topics();
$wordcamps   = wpl_theme_wordcamps();
$venue_photo = wpl_theme_venue_photo_id();
?>

<main id="top">
	<section class="wpl-container wpl-hero">
		<div>
			<p class="wpl-eyebrow">A local WordPress community</p>
			<h1>The open web, made in Lancaster.</h1>
			<p class="wpl-hero-lede">We've been meeting since 2012 to learn, share, and build with WordPress &mdash; the free, open-source software that powers over 40% of the web. Casual bloggers, business owners, designers, developers, SEO folks: everyone is welcome, and it's always free.</p>
			<div class="wpl-hero-actions">
				<a href="<?php echo esc_url( $localmeet ); ?>" class="wpl-button wpl-button-large">Join the next meetup</a>
				<a href="#meetup" class="wpl-link-underline">See what we do &darr;</a>
			</div>
		</div>
		<div class="wpl-meetup-card">
			<p class="wpl-meetup-card-label">Next meetup</p>
			<p class="wpl-meetup-card-date"><?php echo esc_html( wpl_theme_next_meetup_date() ); ?></p>
			<div class="wpl-meetup-card-facts">
				<div class="wpl-meetup-fact"><span aria-hidden="true" class="wpl-meetup-fact-icon">&#9719;</span><span>Third Thursday of every month</span></div>
				<div class="wpl-meetup-fact"><span aria-hidden="true" class="wpl-meetup-fact-icon">&#8918;</span><span><a href="<?php echo esc_url( $directions ); ?>">The Candy Factory</a>, downtown Lancaster</span></div>
				<div class="wpl-meetup-fact"><span aria-hidden="true" class="wpl-meetup-fact-icon">&#10003;</span><span>Free &mdash; no ticket, no membership, no pitch</span></div>
			</div>
			<a href="<?php echo esc_url( $localmeet ); ?>" class="wpl-meetup-card-cta">RSVP for <?php echo esc_html( wpl_theme_next_meetup_short() ); ?></a>
		</div>
	</section>

	<section aria-label="By the numbers" class="wpl-stats">
		<div class="wpl-container wpl-stats-grid">
			<div><p class="wpl-stat-number">2012</p><p class="wpl-stat-label">first meetup held</p></div>
			<div><p class="wpl-stat-number">135+</p><p class="wpl-stat-label">meetups and counting</p></div>
			<div><p class="wpl-stat-number">7</p><p class="wpl-stat-label">WordCamps organized</p></div>
			<div><p class="wpl-stat-number">$0</p><p class="wpl-stat-label">cost to attend</p></div>
		</div>
	</section>

	<section id="meetup" class="wpl-container wpl-section">
		<div class="wpl-section-intro">
			<h2 class="wpl-h2">What a meetup looks like</h2>
			<p>A presentation or demo, open Q&amp;A, and time to talk shop with people who build the web for a living &mdash; or are just getting started. Recent topics, straight from our archive:</p>
		</div>
		<div class="wpl-topics-grid">
			<?php foreach ( $topics as $topic ) : ?>
			<div class="wpl-topic-card">
				<p class="wpl-topic-when"><?php echo esc_html( $topic['when'] ); ?></p>
				<p class="wpl-topic-title"><?php echo esc_html( $topic['title'] ); ?></p>
			</div>
			<?php endforeach; ?>
		</div>
		<p class="wpl-topics-footnote">Browse all 135+ past events on <a href="<?php echo esc_url( $localmeet ); ?>">our LocalMeet group page</a>.</p>
	</section>

	<section aria-label="Who it's for" class="wpl-audience">
		<div class="wpl-container wpl-section">
			<h2 class="wpl-h2">Whatever you do with WordPress, you belong here.</h2>
			<div class="wpl-audience-grid">
				<div class="wpl-audience-item"><h3>Bloggers &amp; writers</h3><p>Publishing your first post or your thousandth &mdash; bring your questions.</p></div>
				<div class="wpl-audience-item"><h3>Business owners</h3><p>Run your own site with confidence instead of paying for guesswork.</p></div>
				<div class="wpl-audience-item"><h3>Designers &amp; developers</h3><p>The people who make things possible &mdash; themes, plugins, blocks, tooling.</p></div>
				<div class="wpl-audience-item"><h3>SEO &amp; marketing</h3><p>The people who make things visible &mdash; search, content, analytics.</p></div>
			</div>
		</div>
	</section>

	<section id="wordcamp" class="wpl-container wpl-section">
		<div class="wpl-wordcamp-grid">
			<div class="wpl-wordcamp-copy">
				<p class="wpl-eyebrow" style="margin-bottom:16px">WordCamp Lancaster</p>
				<h2 class="wpl-h2">Seven WordCamps. One small city.</h2>
				<p>From 2014 to 2020, this group organized WordCamp Lancaster &mdash; a full-day, community-run conference with talks for users, designers, and developers, plus a contributor day giving back to WordPress itself.</p>
				<p>Want to see an eighth? So do we. Come to a meetup and say so.</p>
			</div>
			<div class="wpl-wordcamp-list">
				<?php foreach ( $wordcamps as $wc ) : ?>
				<div class="wpl-wordcamp-row">
					<p class="wpl-wordcamp-year"><?php echo esc_html( $wc['year'] ); ?></p>
					<p class="wpl-wordcamp-note"><?php echo esc_html( $wc['note'] ); ?></p>
				</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section id="open-source" class="wpl-open-source">
		<div class="wpl-container wpl-open-source-inner">
			<div class="wpl-open-source-copy">
				<h2>Free as in freedom.</h2>
				<p>WordPress is licensed under the GPL: you're free to use it, study it, change it, and share it. That openness is why competitors sit in the same room here and freely trade what they've learned &mdash; and why a small city can have a big web community.</p>
				<p>We practice what we preach: this group runs on <a href="https://github.com/austinginder/LocalMeet">LocalMeet</a>, an open-source meetup tool built in Lancaster, powered by WordPress. No walled gardens required.</p>
			</div>
			<div class="wpl-freedoms">
				<div><p class="wpl-freedom-title">Freedom to run</p><p class="wpl-freedom-desc">Use the software for any purpose, no permission needed.</p></div>
				<div><p class="wpl-freedom-title">Freedom to study</p><p class="wpl-freedom-desc">Read the source, learn how it works, make it yours.</p></div>
				<div><p class="wpl-freedom-title">Freedom to change</p><p class="wpl-freedom-desc">Modify it to do what you need, not what a vendor allows.</p></div>
				<div><p class="wpl-freedom-title">Freedom to share</p><p class="wpl-freedom-desc">Pass your improvements on so the whole community benefits.</p></div>
			</div>
		</div>
	</section>

	<section id="visit" class="wpl-container wpl-section">
		<div class="wpl-visit-grid">
			<div class="wpl-visit-photo">
				<?php if ( $venue_photo ) : ?>
					<?php echo wp_get_attachment_image( $venue_photo, 'large', false, array( 'alt' => 'The Candy Factory in downtown Lancaster' ) ); ?>
				<?php else : ?>
					<div class="wpl-visit-placeholder">Photo of The Candy Factory or a recent meetup</div>
				<?php endif; ?>
			</div>
			<div class="wpl-visit-copy">
				<p class="wpl-eyebrow" style="margin-bottom:16px">Where we meet</p>
				<h2 class="wpl-h2">The Candy Factory</h2>
				<p>Our home since the early days &mdash; a coworking community in downtown Lancaster. Come early, grab a seat, introduce yourself. First-timers are the whole point.</p>
				<div class="wpl-visit-links">
					<a href="<?php echo esc_url( $directions ); ?>">Get directions &rarr;</a>
					<a href="<?php echo esc_url( $localmeet ); ?>">RSVP so we know you're coming &rarr;</a>
				</div>
			</div>
		</div>
	</section>
</main>

<?php get_footer(); ?>
