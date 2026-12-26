<?php
require __DIR__ . '/wp_stubs.php';
require dirname( __DIR__ ) . '/includes/JsData.php';
require dirname( __DIR__ ) . '/includes/Converter.php';

use Almanak\Converter;
use Almanak\JsData;

$data = JsData::constant( "const X = [ {a:\"q\\\"uote\", 'b': 2, s: v => (v - 45) / 55, c: [1,true]}, ];", 'X' );
check( 'q"uote' === $data[0]['a'] && 2 === $data[0]['b'] && [ 1, true ] === $data[0]['c'], 'script data is read' );
check( str_contains( $data[0]['s'], '(v - 45) / 55' ), 'functions are kept as text, never run' );
check( null === JsData::constant( 'let y = 1;', 'X' ), 'missing constant' );

$html = '<html><body><h1>Başlık</h1><main><section id="sunus"><span class="section-label">Sunuş</span><h2>Giriş</h2>'
	. '<p class="lead-paragraph">Metin<sup class="fn-ref"><a href="#fn-1">1</a></sup></p><aside class="new-thing">Kalsın</aside>'
	. '<ol class="footnotes-list"><li id="fn-1">Kaynak</li></ol></section></main></body></html>';
$converter = new Converter( static fn(): array => [ 0, '' ] );
$out       = $converter->convert( $html );
check( 'Başlık' === $converter->fields['title'], 'title from the page' );
check( str_contains( $out, 'wp:almanak/section' ) && str_contains( $out, '<p class="lead-paragraph">Metin<sup' ), 'section and paragraph' );
check( str_contains( $out, 'wp:almanak/notes' ) && str_contains( $out, 'Kaynak' ), 'footnotes' );
check( str_contains( $out, 'wp:html' ) && [ 'aside.new-thing' ] === $converter->unknown, 'unknown parts are kept and reported' );
