<?php
defined( 'ABSPATH' ) || exit;
$type = sh_epua_type( wp_unslash( $_GET['selected_post_type'] ?? '' ) ) ?? 'page';
$raw_page = $_GET['inventory_page'] ?? '1';
$page = is_string( $raw_page ) && ctype_digit( $raw_page ) ? max( 1, min( 1000000, (int) $raw_page ) ) : 1;
$query = sh_epua_query( $type, $page );
$base = add_query_arg( array( 'page' => 'export-post-setting-page', 'selected_post_type' => $type ), admin_url( 'admin.php' ) );
?>
<div class="wrap">
    <h1>Export Posts/Pages</h1>
    <p>Inventory published, non-password-protected posts or pages for migrations and SEO audits.</p>
    <form method="get" action="<?php echo esc_url( admin_url( 'admin.php' ) ); ?>">
        <input type="hidden" name="page" value="export-post-setting-page">
        <label for="sh-epua-type">Content type</label>
        <select id="sh-epua-type" name="selected_post_type">
            <option value="page" <?php selected( $type, 'page' ); ?>>Pages</option>
            <option value="post" <?php selected( $type, 'post' ); ?>>Posts</option>
        </select>
        <?php submit_button( 'Preview', 'secondary', 'submit', false ); ?>
    </form>
    <p><?php echo esc_html( number_format_i18n( $query->found_posts ) ); ?> matching records. Preview: up to 50 per page.</p>
    <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
        <input type="hidden" name="action" value="sh_epua_export_csv">
        <input type="hidden" name="selected_post_type" value="<?php echo esc_attr( $type ); ?>">
        <?php wp_nonce_field( 'sh_epua_export_csv' ); ?>
        <?php submit_button( 'Download all matching URLs (CSV)', 'primary', 'submit', false ); ?>
    </form>
    <table class="widefat striped" style="margin-top: 1em">
        <thead><tr><th scope="col">Title</th><th scope="col">URL</th><th scope="col">Published date (site time)</th></tr></thead>
        <tbody>
        <?php $shown = 0; foreach ( $query->posts as $post_record ) :
            $row = sh_epua_export_row( $post_record, $type );
            if ( null === $row ) { continue; }
            ++$shown;
            ?>
            <tr><td><?php echo esc_html( $row[0] ); ?></td>
                <td><a href="<?php echo esc_url( $row[1] ); ?>"><?php echo esc_html( $row[1] ); ?></a></td>
                <td><?php echo esc_html( $row[2] ); ?></td></tr>
        <?php endforeach; if ( ! $shown ) : ?>
            <tr><td colspan="3">No matching URLs on this page.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
    <p>
        <?php if ( $page > 1 ) : ?>
            <a class="button" href="<?php echo esc_url( add_query_arg( 'inventory_page', max( 1, min( $page - 1, (int) $query->max_num_pages ) ), $base ) ); ?>">Previous</a>
        <?php endif; ?>
        <?php if ( $page < (int) $query->max_num_pages ) : ?>
            <a class="button" href="<?php echo esc_url( add_query_arg( 'inventory_page', $page + 1, $base ) ); ?>">Next</a>
        <?php endif; ?>
    </p>
    <p>CSV opens in spreadsheet applications. Use browser printing for the current preview. Exports are not a snapshot; avoid editing content while exporting.</p>
</div>
