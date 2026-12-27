<?php
declare(strict_types=1);

use Almanak\Blocks;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Directory inside a classic theme: the theme's header and footer around the almanac cards.
get_header();
?>
<main id="primary" class="site-main">
	<header class="page-header entry-header alignwide"><h1 class="page-title entry-title"><?php post_type_archive_title(); ?></h1></header>
	<?php echo ( new Blocks() )->render_directory(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped where it is built. ?>
</main>
<?php
get_footer();
