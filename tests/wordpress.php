<?php
// Exercises the known CSRF mitigation on a disposable WordPress site.
require_once ABSPATH . 'wp-admin/includes/user.php';
wp_set_current_user( 1 );
wp_get_current_user()->add_cap( 'edit_dashboard_notes' );
update_option( 'dashboard_notepad', array( 'notes' => 'original', 'notepad_title' => 'Original' ) );
$_POST = array( 'dashboard_notepad_submit' => 'true', 'dashboard_notepad' => 'forged', 'dashboard_notepad_nonce' => 'invalid' );
ob_start(); dashboard_notepad_widget(); ob_end_clean();
if ( get_option( 'dashboard_notepad' )['notes'] !== 'original' ) throw new RuntimeException( 'Invalid nonce changed notes' );
$_POST['dashboard_notepad'] = 'legitimate';
$_POST['dashboard_notepad_nonce'] = wp_create_nonce( 'dashboard_notepad_save' );
ob_start(); dashboard_notepad_widget(); ob_end_clean();
if ( get_option( 'dashboard_notepad' )['notes'] !== 'legitimate' ) throw new RuntimeException( 'Valid note save failed' );
wp_set_current_user( 0 );
$_POST['dashboard_notepad'] = 'unauthorized';
ob_start(); dashboard_notepad_widget(); ob_end_clean();
if ( get_option( 'dashboard_notepad' )['notes'] !== 'legitimate' ) throw new RuntimeException( 'Unauthorized user changed notes' );
wp_set_current_user( 1 );
$_SERVER['REQUEST_METHOD'] = 'POST';
$_POST = array( 'widget_id' => 'dashboard_notepad_widget_id', 'dashboard-widget-nonce' => 'invalid', 'notepad_title' => 'Forged', 'autop' => 'no' );
ob_start(); dashboard_notepad_widget_control(); ob_end_clean();
if ( get_option( 'dashboard_notepad' )['notepad_title'] !== 'Original' ) throw new RuntimeException( 'Invalid nonce changed settings' );
$_POST['dashboard-widget-nonce'] = wp_create_nonce( 'edit-dashboard-widget_dashboard_notepad_widget_id' );
$_POST['notepad_title'] = 'Legitimate';
ob_start(); dashboard_notepad_widget_control(); ob_end_clean();
if ( get_option( 'dashboard_notepad' )['notepad_title'] !== 'Legitimate' ) throw new RuntimeException( 'Valid dashboard settings save failed' );
echo "PASS note and settings nonce checks\n";
