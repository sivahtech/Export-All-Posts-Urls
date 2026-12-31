<?php
defined( 'ABSPATH' ) || exit;

function sh_epua_type( $value ) {
    return is_string( $value ) && in_array( $value, array( 'post', 'page' ), true ) ? $value : null;
}

function sh_epua_query( $type, $page = 1, $size = 50, $count = true ) {
    if ( ! sh_epua_type( $type ) ) {
        throw new InvalidArgumentException( 'Invalid post type.' );
    }
    return new WP_Query( array(
        'post_type'              => $type,
        'post_status'            => 'publish',
        'has_password'           => false,
        'ignore_sticky_posts'    => true,
        'orderby'                => 'ID',
        'order'                  => 'ASC',
        'paged'                  => max( 1, (int) $page ),
        'posts_per_page'         => min( 200, max( 1, (int) $size ) ),
        'no_found_rows'          => ! $count,
        'cache_results'          => false,
        'update_post_meta_cache' => false,
        'update_post_term_cache' => false,
    ) );
}

// Recheck each result in case another plugin modifies the query.
function sh_epua_export_row( $post, $type ) {
    if ( ! $post instanceof WP_Post || ! sh_epua_type( $type ) ||
        $post->post_type !== $type || $post->post_status !== 'publish' ||
        '' !== $post->post_password ) {
        return null;
    }
    $url = get_permalink( $post );
    if ( ! is_string( $url ) ) {
        return null;
    }
    $url = esc_url_raw( $url, array( 'http', 'https' ) );
    if ( ! $url || ! preg_match( '#^https?://#i', $url ) ) {
        return null;
    }
    return array( wp_strip_all_tags( get_the_title( $post ) ), $url, get_the_date( 'Y-m-d H:i:s', $post ) );
}

// Spreadsheet formula-injection mitigation. The apostrophe is intentional.
function sh_epua_csv_cell( $value ) {
    $value = (string) $value;
    if ( preg_match( '/^(?:[\t\r\n]|[\x00-\x20\x{FEFF}]*[=+\-@\x{FF1D}\x{FF0B}\x{FF0D}\x{FF20}])/u', $value ) ) {
        return "'" . $value;
    }
    return $value;
}

function sh_epua_write_csv( $stream, $type, $size = 200 ) {
    if ( ! sh_epua_type( $type ) ) {
        throw new InvalidArgumentException( 'Invalid post type.' );
    }
    fputcsv( $stream, array( 'Title', 'URL', 'Published date (site time)' ), ',', '"', '' );
    $page = 1;
    $query = sh_epua_query( $type, $page, $size, true );
    $last_page = max( 1, (int) $query->max_num_pages );
    do {
        foreach ( $query->posts as $post ) {
            $row = sh_epua_export_row( $post, $type );
            if ( null !== $row ) {
                fputcsv( $stream, array_map( 'sh_epua_csv_cell', $row ), ',', '"', '' );
            }
        }
        ++$page;
        if ( $page > $last_page ) {
            break;
        }
        $query = sh_epua_query( $type, $page, $size, false );
    } while ( ! empty( $query->posts ) );
}
