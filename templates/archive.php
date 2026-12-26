<?php
declare(strict_types=1);

use Almanak\Page;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$almanak_nav = array();
require __DIR__ . '/header.php';
?>
<section class="hero" id="top">
	<div class="hero-inner"><h1><?php esc_html_e( 'Almanaklar', 'almanak' ); ?></h1></div>
</section>
<div style="max-width: 1240px; margin: 0 auto; padding: 40px 24px 96px;">
	<?php echo Page::directory(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped while built. ?>
</div>
<?php
require __DIR__ . '/footer.php';
