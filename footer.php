<footer class="wpl-footer">
	<div class="wpl-container wpl-footer-main">
		<div>
			<p class="wpl-footer-title">WordPress Lancaster</p>
			<p class="wpl-footer-sub">Third Thursdays at The Candy Factory &middot; Lancaster, PA &middot; since 2012</p>
		</div>
		<nav aria-label="Footer" class="wpl-footer-nav">
			<a href="<?php echo esc_url( wpl_theme_localmeet_url() ); ?>">LocalMeet group</a>
			<a href="https://wordpress.org">WordPress.org</a>
			<a href="https://github.com/austinginder/LocalMeet">LocalMeet on GitHub</a>
			<a href="https://anchor.host/local-wordpress-meetups/">Our story</a>
		</nav>
	</div>
	<div class="wpl-container wpl-footer-note">
		<p>Built with open-source software, in the open. Be kind &mdash; everyone here works to keep meetups welcoming and free of jerk-like behavior.</p>
	</div>
</footer>

<div class="wpl-palette-overlay" data-wpl-palette-overlay hidden>
	<div class="wpl-palette" role="dialog" aria-modal="true" aria-label="Command palette">
		<input type="text" class="wpl-palette-input" data-wpl-palette-input placeholder="Type a command or search&hellip;" aria-label="Search commands">
		<div class="wpl-palette-list" data-wpl-palette-list></div>
		<div class="wpl-palette-footer">
			<span>&uarr;&darr; navigate</span><span>&crarr; select</span><span>esc close</span>
		</div>
	</div>
</div>

<script>
window.wplPaletteConfig = {
	localmeetUrl: <?php echo wp_json_encode( wpl_theme_localmeet_url() ); ?>
};
</script>

<?php wp_footer(); ?>
</body>
</html>
