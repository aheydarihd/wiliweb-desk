<?php
defined( 'WP_UNINSTALL_PLUGIN' ) || exit;
delete_option( 'wiliweb_desk_options' );
delete_site_transient( 'wwd_release_v2' );
delete_site_option( 'wwd_release_status' );
