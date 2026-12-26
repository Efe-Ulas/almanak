<?php
require __DIR__ . '/wp_stubs.php';
require dirname( __DIR__ ) . '/includes/Blocks.php';

use Almanak\Blocks;

check( 1 === Blocks::quarter( '2026-01-04' ) && 1 === Blocks::quarter( '2026-03-31' ), 'first quarter' );
check( 2 === Blocks::quarter( '2026-04-01' ) && 3 === Blocks::quarter( '2026-09-30' ) && 4 === Blocks::quarter( '2026-12-26' ), 'later quarters' );
check( 0 === Blocks::quarter( '' ) && 0 === Blocks::quarter( '2026-13-01' ), 'no quarter without a valid date' );
check( 'sayisal-bilanco' === Blocks::anchor( [ 'navLabel' => 'Sayısal Bilanço', 'title' => 'Başka' ] ), 'anchor from the menu name' );
check( 'ozel' === Blocks::anchor( [ 'anchor' => 'ozel', 'title' => 'Başlık' ] ), 'a hand-written anchor wins' );
