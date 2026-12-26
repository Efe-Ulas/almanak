<?php
/** An uploaded HTML almanac, sent as the file is. */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

echo Almanak\HtmlImport::document( (int) get_queried_object_id() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Uploaded only by users with unfiltered_html.
