<?php
/**
 * Status badge helper functions.
 * Renders consistent Bootstrap badge markup for laporan status values.
 */

/**
 * Get the Bootstrap badge CSS class for a given status.
 *
 * @param string $status Status value (Menunggu, Proses, Selesai)
 * @return string CSS class (e.g. 'bg-success')
 */
function get_status_badge_class($status) {
    switch ($status) {
        case 'Selesai':
            return 'bg-success';
        case 'Proses':
            return 'bg-warning';
        default:
            return 'bg-secondary';
    }
}

/**
 * Get the Bootstrap icon class for a given status.
 *
 * @param string $status Status value (Menunggu, Proses, Selesai)
 * @return string Icon class (e.g. 'bi-check-circle-fill')
 */
function get_status_icon_class($status) {
    switch ($status) {
        case 'Selesai':
            return 'bi-check-circle-fill';
        case 'Proses':
            return 'bi-arrow-repeat';
        default:
            return 'bi-clock-fill';
    }
}

/**
 * Render a full status badge HTML string.
 *
 * @param string $status Status value (Menunggu, Proses, Selesai)
 * @param bool   $with_icon Whether to include an icon in the badge
 * @return string HTML string
 */
function render_status_badge($status, $with_icon = true) {
    $class = get_status_badge_class($status);
    $icon = $with_icon ? '<i class="bi ' . get_status_icon_class($status) . '"></i> ' : '';
    return '<span class="badge ' . $class . '">' . $icon . htmlspecialchars($status) . '</span>';
}
?>
