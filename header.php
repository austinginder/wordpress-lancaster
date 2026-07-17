<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<?php if ( wpl_theme_show_banner() ) : ?>
<div class="wpl-banner">
	<strong>WordCamp Lancaster is coming back.</strong>&nbsp; Want to help organize the next one? Raise your hand at a meetup.
</div>
<?php endif; ?>

<header class="wpl-header">
	<a href="#top" class="wpl-brand">
		<span class="wpl-brand-mark">W</span>
		<span class="wpl-brand-text">
			<span class="wpl-brand-name">WordPress Lancaster</span>
			<span class="wpl-brand-tagline">Lancaster, Pennsylvania &middot; est. 2012</span>
		</span>
	</a>
	<nav aria-label="Main" class="wpl-nav">
		<a href="#meetup" class="wpl-nav-link">Meetups</a>
		<a href="#wordcamp" class="wpl-nav-link">WordCamp</a>
		<a href="#open-source" class="wpl-nav-link">Open Source</a>
		<a href="#visit" class="wpl-nav-link">Visit</a>
		<button type="button" class="wpl-palette-button" data-wpl-open-palette aria-label="Open command palette (Cmd+K)" title="Command palette (&#8984;K)">&#8984;K</button>
		<button type="button" class="wpl-theme-button" data-wpl-theme-toggle aria-label="Change theme" title="Change theme">&#9681;</button>
		<a href="<?php echo esc_url( wpl_theme_localmeet_url() ); ?>" class="wpl-button">RSVP on LocalMeet</a>
	</nav>
</header>
