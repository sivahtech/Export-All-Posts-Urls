<?php
if ( PHP_SAPI !== 'cli' ) { exit; }
// Lightweight mocked checks; not a WordPress integration test.
define( 'ABSPATH', __DIR__ );
class WP_Post {
    public function __construct(
        public string $post_type, public string $post_status,
        public string $post_password, public string $title, public string $url
    ) {}
}
class WP_Query {
    public static array $calls = array();
    public array $posts = array();
    public int $max_num_pages = 2;
    public function __construct( $args ) {
        self::$calls[] = $args;
        $this->posts = $args['paged'] === 1
            ? array( new WP_Post( 'page', 'publish', '', '=1+1', 'https://example.test/a' ) )
            : array( new WP_Post( 'page', 'publish', '', 'Café', 'https://example.test/b' ),
                     new WP_Post( 'page', 'private', '', 'Private', 'https://example.test/private' ) );
    }
}
function get_permalink( $post ) { return $post->url; }
function get_the_title( $post ) { return $post->title; }
function get_the_date( $format, $post ) { return '2026-12-31 12:00:00'; }
function wp_strip_all_tags( $text ) { return strip_tags( $text ); }
function esc_url_raw( $url, $protocols ) { return preg_match( '#^https?://#i', $url ) ? $url : ''; }
require __DIR__ . '/../functions.php';
function expect( $condition, $label ) {
    if ( ! $condition ) { throw new RuntimeException( $label ); }
}
expect( sh_epua_type( 'page' ) === 'page' && sh_epua_type( 'post' ) === 'post', 'allowed types' );
foreach ( array( '', 'any', 'PAGE', array( 'page' ), 1, null ) as $bad ) {
    expect( null === sh_epua_type( $bad ), 'reject invalid type' );
}
foreach ( array( '=1+1', ' +1', '-1', '@SUM(1)', "\tfoo", " \r=2", '＝1' ) as $cell ) {
    expect( sh_epua_csv_cell( $cell ) === "'" . $cell, 'formula protection' );
}
expect( sh_epua_csv_cell( 'Café' ) === 'Café', 'preserve normal Unicode' );
foreach ( array(
    new WP_Post( 'page', 'draft', '', 'Draft', 'https://example.test/draft' ),
    new WP_Post( 'page', 'publish', 'secret', 'Protected', 'https://example.test/protected' ),
    new WP_Post( 'post', 'publish', '', 'Wrong type', 'https://example.test/post' ),
    new WP_Post( 'page', 'publish', '', 'Unsafe URL', 'javascript:alert(1)' ),
) as $post ) {
    expect( null === sh_epua_export_row( $post, 'page' ), 'exclude unsafe record' );
}
sh_epua_query( 'page', 1, 100000 );
expect( WP_Query::$calls[0]['posts_per_page'] === 200, 'bounded query' );
WP_Query::$calls = array();
$stream = fopen( 'php://temp', 'w+' );
sh_epua_write_csv( $stream, 'page', 1 );
rewind( $stream );
$rows = array();
while ( false !== ( $row = fgetcsv( $stream, 0, ',', '"', '' ) ) ) { $rows[] = $row; }
fclose( $stream );
expect( count( $rows ) === 3 && $rows[1][0] === "'=1+1" && $rows[2][0] === 'Café', 'two batches, no private record' );
expect( $rows[1][1] === 'https://example.test/a' && $rows[2][1] === 'https://example.test/b', 'no duplicate URL' );
expect( count( WP_Query::$calls ) === 2 && WP_Query::$calls[1]['no_found_rows'], 'count only first batch' );
foreach ( WP_Query::$calls as $args ) {
    expect( $args['post_status'] === 'publish' && $args['has_password'] === false, 'query privacy' );
}
echo "Mocked smoke checks passed.\n";
