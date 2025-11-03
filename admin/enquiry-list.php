<?php
if (!defined('ABSPATH')) {
    exit;
}

// Handle bulk actions
if (isset($_POST['action']) && $_POST['action'] === 'bulk_delete' && !empty($_POST['enquiry_ids'])) {
    if (isset($_POST['_wpnonce']) && wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['_wpnonce'])), 'bulk_delete_enquiries')) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'sura_product_enquiries';
        $ids = isset($_POST['enquiry_ids']) && is_array($_POST['enquiry_ids']) ? array_map('intval', wp_unslash($_POST['enquiry_ids'])) : array();

        if ( ! empty( $ids ) ) {
            $placeholders = implode( ',', array_fill( 0, count( $ids ), '%d' ) );
            $sql = "DELETE FROM `{$table_name}` WHERE id IN ( {$placeholders} )"; // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
            $wpdb->query( $wpdb->prepare( $sql, ...$ids ) );
        }

        echo '<div class="notice notice-success"><p>' . esc_html__('Selected enquiries deleted successfully!', 'sura-product-enquiry-for-woocommerce') . '</p></div>';
    }
}

// Handle status updates (form submit path; you also have AJAX below)
if (isset($_POST['update_status']) && !empty($_POST['enquiry_id'])) {
    if (isset($_POST['_wpnonce']) && wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['_wpnonce'])), 'update_enquiry_status')) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'sura_product_enquiries';
        $new_status = isset($_POST['new_status']) ? sanitize_text_field(wp_unslash($_POST['new_status'])) : '';
        $enquiry_id = isset($_POST['enquiry_id']) ? intval(wp_unslash($_POST['enquiry_id'])) : 0;

        if ($new_status !== '' && $enquiry_id > 0) {
            $wpdb->update(
                $table_name,
                array('status' => $new_status),
                array('id' => $enquiry_id),
                array('%s'),
                array('%d')
            );
        }

        echo '<div class="notice notice-success"><p>' . esc_html__('Enquiry status updated!', 'sura-product-enquiry-for-woocommerce') . '</p></div>';
    }
}

// Handle individual delete
if (isset($_GET['delete']) && !empty($_GET['delete'])) {
    if (isset($_GET['_wpnonce']) && wp_verify_nonce(sanitize_text_field(wp_unslash($_GET['_wpnonce'])), 'delete_enquiry')) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'sura_product_enquiries';
        $enquiry_id = intval($_GET['delete']);
        $wpdb->delete($table_name, array('id' => $enquiry_id), array('%d'));
        echo '<div class="notice notice-success"><p>' . esc_html__('Enquiry deleted successfully!', 'sura-product-enquiry-for-woocommerce') . '</p></div>';
    }
}

// Pagination
$page = isset($_GET['paged']) ? max(1, intval($_GET['paged'])) : 1;
$per_page = 20;
$offset = ($page - 1) * $per_page;

// Search functionality
$search = isset($_GET['s']) ? sanitize_text_field(wp_unslash($_GET['s'])) : '';
$status_filter = isset($_GET['status']) ? sanitize_text_field(wp_unslash($_GET['status'])) : '';

// Get enquiries
global $wpdb;
$table_name = $wpdb->prefix . 'sura_product_enquiries';

$where_conditions = array('1=1');
$where_values = array();

if (!empty($search)) {
    $where_conditions[] = "(customer_name LIKE %s OR customer_email LIKE %s OR message LIKE %s)";
    $search_term = '%' . $wpdb->esc_like($search) . '%';
    $where_values[] = $search_term;
    $where_values[] = $search_term;
    $where_values[] = $search_term;
}

if (!empty($status_filter)) {
    $where_conditions[] = "status = %s";
    $where_values[] = $status_filter;
}

$where_clause = implode(' AND ', $where_conditions);

// Get total count
if (empty($where_values)) {
    // No placeholders needed; run direct query (do NOT call prepare without placeholders)
    $count_sql = "SELECT COUNT(*) FROM `{$table_name}` WHERE {$where_clause}";
    $total_items = (int) $wpdb->get_var($count_sql);
} else {
    $count_sql = "SELECT COUNT(*) FROM `{$table_name}` WHERE {$where_clause}"; // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
    if ( empty( $where_values ) ) {
        $total_items = (int) $wpdb->get_var( $count_sql );
    } else {
        $total_items = (int) $wpdb->get_var( $wpdb->prepare( $count_sql, ...$where_values ) );
    }
}

// Get paginated rows
$enquiries_sql = "SELECT * FROM `{$table_name}` WHERE {$where_clause} ORDER BY enquiry_date DESC LIMIT %d OFFSET %d"; // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
$prepare_args  = array_merge( $where_values, array( $per_page, $offset ) );
$enquiries     = $wpdb->get_results( $wpdb->prepare( $enquiries_sql, ...$prepare_args ) );
// Calculate pagination
$total_pages = (int) ceil(($total_items ?: 0) / $per_page);

// Get status counts
// This query has no external input; call get_results directly without prepare.
$status_sql        = "SELECT status, COUNT(*) as count FROM `{$table_name}` GROUP BY status"; // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
$status_counts_raw = $wpdb->get_results( $status_sql, OBJECT );

// Normalize to associative array keyed by status for easy lookup in templates
$status_counts = array();
if (!empty($status_counts_raw)) {
    foreach ($status_counts_raw as $row) {
        $status_counts[$row->status] = $row;
    }
}
?>


<div class="wrap">
    <h1 class="wp-heading-inline"><?php esc_html_e('Product Enquiries', 'sura-product-enquiry-for-woocommerce'); ?></h1>

    <a href="<?php echo esc_url(wp_nonce_url(esc_url(admin_url('admin.php?page=sura-enquiry-list&export=csv')), 'export_enquiries')); ?>" class="page-title-action">
        <?php esc_html_e('Export CSV', 'sura-product-enquiry-for-woocommerce'); ?>
    </a>
    
    <hr class="wp-header-end">
    
    <!-- Status Filter Tabs -->
    <ul class="subsubsub">
        <li>
            <a href="<?php echo esc_url(admin_url('admin.php?page=sura-enquiry-list')); ?>" <?php echo empty($status_filter) ? 'class="current"' : ''; ?>>
                <?php esc_html_e('All', 'sura-product-enquiry-for-woocommerce'); ?>
                <span class="count">(<?php echo intval($total_items); ?>)</span>
            </a> |
        </li>
        <li>
            <a href="<?php echo esc_url(add_query_arg('status', 'new', esc_url(admin_url('admin.php?page=sura-enquiry-list')))); ?>" <?php echo $status_filter === 'new' ? 'class="current"' : ''; ?>>
                <?php esc_html_e('New', 'sura-product-enquiry-for-woocommerce'); ?>
                <span class="count">(<?php echo intval($status_counts['new']->count ?? 0); ?>)</span>
            </a> |
        </li>
        <li>
            <a href="<?php echo esc_url(add_query_arg('status', 'read', esc_url(admin_url('admin.php?page=sura-enquiry-list')))); ?>" <?php echo $status_filter === 'read' ? 'class="current"' : ''; ?>>
                <?php esc_html_e('Read', 'sura-product-enquiry-for-woocommerce'); ?>
                <span class="count">(<?php echo intval($status_counts['read']->count ?? 0); ?>)</span>
            </a> |
        </li>
        <li>
            <a href="<?php echo esc_url(add_query_arg('status', 'replied', esc_url(admin_url('admin.php?page=sura-enquiry-list')))); ?>" <?php echo $status_filter === 'replied' ? 'class="current"' : ''; ?>>
                <?php esc_html_e('Replied', 'sura-product-enquiry-for-woocommerce'); ?>
                <span class="count">(<?php echo intval($status_counts['replied']->count ?? 0); ?>)</span>
            </a>
        </li>
    </ul>
    
    <!-- Search Box -->
    <form method="get" class="search-box">
        <input type="hidden" name="page" value="sura-enquiry-list">
        <input type="search" name="s" value="<?php echo esc_attr($search); ?>" placeholder="<?php esc_attr_e('Search enquiries...', 'sura-product-enquiry-for-woocommerce'); ?>">
        <?php submit_button(__('Search', 'sura-product-enquiry-for-woocommerce'), '', '', false); ?>
    </form>
    
    <!-- Enquiries Table -->
    <form method="post">
        <?php wp_nonce_field('bulk_delete_enquiries'); ?>
        
        <table class="wp-list-table widefat fixed striped">
            <thead>
                <tr>
                    <td class="manage-column column-cb check-column">
                        <input type="checkbox" id="cb-select-all-1">
                    </td>
                    <th scope="col" class="manage-column column-customer"><?php esc_html_e('Customer', 'sura-product-enquiry-for-woocommerce'); ?></th>
                    <th scope="col" class="manage-column column-product"><?php esc_html_e('Product', 'sura-product-enquiry-for-woocommerce'); ?></th>
                    <th scope="col" class="manage-column column-message"><?php esc_html_e('Message', 'sura-product-enquiry-for-woocommerce'); ?></th>
                    <th scope="col" class="manage-column column-date"><?php esc_html_e('Date', 'sura-product-enquiry-for-woocommerce'); ?></th>
                    <th scope="col" class="manage-column column-status"><?php esc_html_e('Status', 'sura-product-enquiry-for-woocommerce'); ?></th>
                    <th scope="col" class="manage-column column-actions"><?php esc_html_e('Actions', 'sura-product-enquiry-for-woocommerce'); ?></th>
                </tr>
            </thead>
            
            <tbody>
                <?php if (empty($enquiries)): ?>
                    <tr>
                        <td colspan="7"><?php esc_html_e('No enquiries found.', 'sura-product-enquiry-for-woocommerce'); ?></td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($enquiries as $enquiry): ?>
                        <tr>
                            <th scope="row" class="check-column">
                                <input type="checkbox" name="enquiry_ids[]" value="<?php echo intval($enquiry->id); ?>">
                            </th>
                            <td class="column-customer">
                                <strong><?php echo esc_html($enquiry->customer_name); ?></strong><br>
                                <small><?php echo esc_html($enquiry->customer_email); ?></small>
                                <?php if (!empty($enquiry->customer_phone)): ?>
                                    <br><small><?php echo esc_html($enquiry->customer_phone); ?></small>
                                <?php endif; ?>
                            </td>
                            <td class="column-product">
                                <?php
                                $product = sura_get_product($enquiry->product_id);
                                if ($product) {
                                    echo '<a href="' . esc_url($product->get_permalink()) . '" target="_blank">' . esc_html($product->get_name()) . '</a>';
                                } else {
                                    echo esc_html__('Product not found', 'sura-product-enquiry-for-woocommerce');
                                }
                                ?>
                            </td>
                            <td class="column-message">
                                <?php echo esc_html(wp_trim_words($enquiry->message, 20)); ?>
                                <div class="row-actions">
                                    <span class="view">
                                        <a href="#" class="view-enquiry" data-enquiry-id="<?php echo intval($enquiry->id); ?>">
                                            <?php esc_html_e('View full message', 'sura-product-enquiry-for-woocommerce'); ?>
                                        </a>
                                    </span>
                                </div>
                            </td>
                            <td class="column-date">
                                <?php echo esc_html(date_i18n(get_option('date_format') . ' ' . get_option('time_format'), strtotime($enquiry->enquiry_date))); ?>
                            </td>
                            <td class="column-status">
                                <select name="enquiry_status_<?php echo intval($enquiry->id); ?>" class="enquiry-status-select">
                                    <option value="new" <?php selected($enquiry->status, 'new'); ?>><?php esc_html_e('New', 'sura-product-enquiry-for-woocommerce'); ?></option>
                                    <option value="read" <?php selected($enquiry->status, 'read'); ?>><?php esc_html_e('Read', 'sura-product-enquiry-for-woocommerce'); ?></option>
                                    <option value="replied" <?php selected($enquiry->status, 'replied'); ?>><?php esc_html_e('Replied', 'sura-product-enquiry-for-woocommerce'); ?></option>
                                </select>
                            </td>
                            <td class="column-actions">
                                <a href="mailto:<?php echo esc_attr($enquiry->customer_email); ?>" class="button button-small">
                                    <?php esc_html_e('Reply', 'sura-product-enquiry-for-woocommerce'); ?>
                                </a>
                                <a href="<?php echo esc_url(wp_nonce_url(add_query_arg('delete', $enquiry->id, esc_url(admin_url('admin.php?page=sura-enquiry-list')), 'delete_enquiry'))); ?>" class="button button-small button-link-delete" onclick="return confirm('<?php esc_attr_e('Are you sure you want to delete this enquiry?', 'sura-product-enquiry-for-woocommerce'); ?>')">
                                    <?php esc_html_e('Delete', 'sura-product-enquiry-for-woocommerce'); ?>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
        
        <!-- Bulk Actions -->
        <div class="tablenav bottom">
            <div class="alignleft actions bulkactions">
                <select name="action">
                    <option value="-1"><?php esc_html_e('Bulk Actions', 'sura-product-enquiry-for-woocommerce'); ?></option>
                    <option value="bulk_delete"><?php esc_html_e('Delete', 'sura-product-enquiry-for-woocommerce'); ?></option>
                </select>
                <?php submit_button(__('Apply', 'sura-product-enquiry-for-woocommerce'), 'action', '', false); ?>
            </div>
            
            <!-- Pagination -->
            <?php if ($total_pages > 1): ?>
                <div class="tablenav-pages">
                    <span class="displaying-num">
                        <?php
                        /* translators: %s: number of items */
                        printf(esc_html(_n('%s item', '%s items', $total_items, 'sura-product-enquiry-for-woocommerce')), esc_html(number_format_i18n($total_items)));
                        ?>
                    </span>
                    <?php
                    echo wp_kses_post(paginate_links(array(
                        'base' => add_query_arg('paged', '%#%'),
                        'format' => '',
                        'prev_text' => esc_html__('«', 'sura-product-enquiry-for-woocommerce'),
                        'next_text' => esc_html__('»', 'sura-product-enquiry-for-woocommerce'),
                        'total' => $total_pages,
                        'current' => $page
                    )));
                    ?>
                </div>
            <?php endif; ?>
        </div>
    </form>
</div>

<!-- Enquiry Detail Modal -->
<div id="enquiry-detail-modal" class="modal" style="display: none;">
    <div class="modal-content">
        <span class="close">&times;</span>
        <h3><?php esc_html_e('Enquiry Details', 'sura-product-enquiry-for-woocommerce'); ?></h3>
        <div id="enquiry-detail-content"></div>
    </div>
</div>

<style>
.modal {
    position: fixed;
    z-index: 1000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0,0,0,0.5);
}

.modal-content {
    background-color: #fff;
    margin: 5% auto;
    padding: 20px;
    border-radius: 8px;
    width: 80%;
    max-width: 600px;
    position: relative;
}

.close {
    position: absolute;
    right: 20px;
    top: 15px;
    font-size: 28px;
    font-weight: bold;
    cursor: pointer;
}

.close:hover {
    color: #007cba;
}

.enquiry-status-select {
    padding: 4px 8px;
    border-radius: 4px;
    border: 1px solid #ddd;
}

.enquiry-status-select option[value="new"] {
    color: #007cba;
}

.enquiry-status-select option[value="read"] {
    color: #666;
}

.enquiry-status-select option[value="replied"] {
    color: #46b450;
}
</style>

<script>
jQuery(document).ready(function($) {
    // Status change handler
    $('.enquiry-status-select').change(function() {
        var enquiryId = $(this).attr('name').replace('enquiry_status_', '');
        var newStatus = $(this).val();
        
        $.post(ajaxurl, {
            action: 'update_enquiry_status',
            enquiry_id: enquiryId,
            new_status: newStatus,
            nonce: '<?php echo esc_attr(wp_create_nonce('update_enquiry_status_nonce')); ?>'
        }, function(response) {
            if (response.success) {
                // Show success message
                $('<div class="notice notice-success"><p><?php esc_html_e('Status updated successfully!', 'sura-product-enquiry-for-woocommerce'); ?></p></div>')
                    .insertAfter('.wrap h1')
                    .delay(3000)
                    .fadeOut();
            }
        });
    });
    
    // View enquiry details
    $('.view-enquiry').click(function(e) {
        e.preventDefault();
        var enquiryId = $(this).data('enquiry-id');
        
        $.post(ajaxurl, {
            action: 'get_enquiry_details',
            enquiry_id: enquiryId,
            nonce: '<?php echo esc_attr(wp_create_nonce('get_enquiry_details_nonce')); ?>'
        }, function(response) {
            if (response.success) {
                $('#enquiry-detail-content').html(response.data.html);
                $('#enquiry-detail-modal').show();
            }
        });
    });
    
    // Close modal
    $('.close').click(function() {
        $('#enquiry-detail-modal').hide();
    });
    
    // Close modal when clicking outside
    $(window).click(function(e) {
        if (e.target == document.getElementById('enquiry-detail-modal')) {
            $('#enquiry-detail-modal').hide();
        }
    });
});
</script>