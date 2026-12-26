<?php
declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<footer class="site-footer">
	<div class="footer-inner">
		<div class="footer-brand"><?php bloginfo( 'name' ); ?></div>
		<a class="footer-link" href="<?php echo esc_url( (string) get_post_type_archive_link( 'almanak' ) ); ?>"><?php esc_html_e( 'Tüm Almanaklar', 'almanak' ); ?> →</a>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
