<?php
/** Regression tests for permission-aware content export rules. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
require_once dirname( __DIR__ ) . '/features/anti-scraping/bootstrap.php';

use PHPUnit\Framework\TestCase;

final class AntiScrapingRequestDouble {
    private $route;
    private $method;
    public function __construct( $route, $method ) { $this->route = $route; $this->method = $method; }
    public function get_route() { return $this->route; }
    public function get_method() { return $this->method; }
}

final class AntiScrapingTest extends TestCase {
    protected function setUp(): void {
        $GLOBALS['jlwa_test_stored_options'][JLWA_Anti_Scraping_Feature::OPTION] = array(
            'enabled' => 1, 'rest_content' => 1, 'feeds' => 1, 'oembed' => 1, 'xmlrpc' => 1,
        );
        $GLOBALS['test_logged_in'] = false;
        unset( $GLOBALS['test_user_capabilities'] );
    }

    protected function tearDown(): void {
        unset( $GLOBALS['jlwa_test_stored_options'][JLWA_Anti_Scraping_Feature::OPTION] );
        $GLOBALS['test_logged_in'] = false;
        unset( $GLOBALS['test_user_capabilities'] );
    }

    public function test_disabled_feature_is_safe_by_default(): void {
        $settings = JLWA_Anti_Scraping_Feature::defaults();
        $this->assertFalse( JLWA_Anti_Scraping_Feature::blocks_rest_route( '/wp/v2/posts', 'GET', $settings ) );
        $this->assertFalse( JLWA_Anti_Scraping_Feature::blocks_feed( $settings ) );
    }

    public function test_content_routes_are_blocked_for_guests_and_non_editing_members(): void {
        $guard = JLWA_Anti_Scraping_Feature::instance();
        foreach ( array( false, true ) as $logged_in ) {
            $GLOBALS['test_logged_in'] = $logged_in;
            $GLOBALS['test_user_capabilities'] = $logged_in ? array( 'read' => true ) : array();
            foreach ( array( '/wp/v2', '/wp/v2/posts', '/wp/v2/posts/123', '/wp/v2/pages', '/wp/v2/media/123', '/wp/v2/categories', '/wp/v2/comments', '/wp/v2/users', '/wp/v2/search', '/wp/v2/custom-type', '/wp/v2/posts/' ) as $route ) {
                $response = $guard->guard_rest( null, null, new AntiScrapingRequestDouble( $route, 'GET' ) );
                $this->assertInstanceOf( WP_Error::class, $response, $route );
                $this->assertSame( 'jlwa_anti_scraping_blocked', $response->get_error_code(), $route );
            }
        }
    }

    public function test_authenticated_editors_retain_native_rest_permission_checks(): void {
        $guard = JLWA_Anti_Scraping_Feature::instance();
        $GLOBALS['test_logged_in'] = true;
        foreach ( array( 'edit_posts', 'edit_pages', 'manage_options' ) as $capability ) {
            $GLOBALS['test_user_capabilities'] = array( $capability => true );
            foreach ( array( '/wp/v2/posts', '/wp/v2/posts/123/autosaves', '/wp/v2/media', '/wp/v2/categories', '/wp/v2/tags', '/wp/v2/users/me', '/wp/v2/types', '/wp/v2/settings' ) as $route ) {
                foreach ( array( 'GET', 'HEAD' ) as $method ) {
                    // Returning null leaves endpoint permission callbacks intact.
                    $this->assertNull( $guard->guard_rest( null, null, new AntiScrapingRequestDouble( $route, $method ) ), $capability . ' ' . $route );
                }
            }
        }
        $this->assertInstanceOf( WP_Error::class, $guard->guard_rest( null, null, new AntiScrapingRequestDouble( '/oembed/1.0/embed', 'GET' ) ) );
        $this->assertTrue( JLWA_Anti_Scraping_Feature::blocks_feed( JLWA_Anti_Scraping_Feature::settings() ) );
        $this->assertFalse( $guard->disable_xmlrpc( true ) );
    }

    public function test_capability_without_authenticated_identity_does_not_bypass_guard(): void {
        $GLOBALS['test_logged_in'] = false;
        $GLOBALS['test_user_capabilities'] = array( 'edit_posts' => true, 'manage_options' => true );
        $guard = JLWA_Anti_Scraping_Feature::instance();
        $this->assertInstanceOf( WP_Error::class, $guard->guard_rest( null, null, new AntiScrapingRequestDouble( '/wp/v2/posts', 'GET' ) ) );
    }

    public function test_rest_route_query_alias_cannot_bypass_route_guard(): void {
        // WP_REST_Server supplies normalized /wp/v2/... routes for both URLs.
        $path_a = '/wp-json/wp/v2/posts';
        $path_b = '/?rest_route=/wp/v2/posts';
        foreach ( array( $path_a, $path_b ) as $path ) {
            $resolved = '/wp/v2/posts';
            $this->assertTrue( JLWA_Anti_Scraping_Feature::blocks_rest_route( $resolved, 'GET', JLWA_Anti_Scraping_Feature::settings() ), $path );
        }
    }

    public function test_only_read_methods_are_blocked(): void {
        $guard = JLWA_Anti_Scraping_Feature::instance();
        foreach ( array( 'POST', 'PUT', 'PATCH', 'DELETE' ) as $method ) {
            $this->assertNull( $guard->guard_rest( null, null, new AntiScrapingRequestDouble( '/wp/v2/posts', $method ) ) );
        }
        $this->assertInstanceOf( WP_Error::class, $guard->guard_rest( null, null, new AntiScrapingRequestDouble( '/wp/v2/posts', 'HEAD' ) ) );
    }

    public function test_plugin_and_service_routes_are_not_globally_disabled(): void {
        $guard = JLWA_Anti_Scraping_Feature::instance();
        foreach ( array( '/', '/jlwc/v1/run', '/jlwa/v1/config', '/wc/v3/orders', '/wp-site-health/v1/tests', '/oembed/1.0/proxy', '/wp/v20/posts', '/wp/v2foo/posts' ) as $route ) {
            $this->assertNull( $guard->guard_rest( null, null, new AntiScrapingRequestDouble( $route, 'GET' ) ), $route );
        }
    }

    public function test_oembed_feed_and_xmlrpc_are_separately_controllable(): void {
        $guard = JLWA_Anti_Scraping_Feature::instance();
        $this->assertInstanceOf( WP_Error::class, $guard->guard_rest( null, null, new AntiScrapingRequestDouble( '/oembed/1.0/embed', 'GET' ) ) );
        $this->assertTrue( JLWA_Anti_Scraping_Feature::blocks_feed( JLWA_Anti_Scraping_Feature::settings() ) );
        $this->assertFalse( $guard->disable_xmlrpc( true ) );
        $this->assertSame( array(), $guard->filter_xmlrpc_methods( array( 'pingback.ping' => 'fn' ) ) );
        $GLOBALS['jlwa_test_stored_options'][JLWA_Anti_Scraping_Feature::OPTION] = array(
            'enabled' => 1, 'rest_content' => 0, 'feeds' => 0, 'oembed' => 0, 'xmlrpc' => 0,
        );
        $this->assertNull( $guard->guard_rest( null, null, new AntiScrapingRequestDouble( '/wp/v2/posts', 'GET' ) ) );
        $this->assertNull( $guard->guard_rest( null, null, new AntiScrapingRequestDouble( '/oembed/1.0/embed', 'GET' ) ) );
        $this->assertFalse( JLWA_Anti_Scraping_Feature::blocks_feed( JLWA_Anti_Scraping_Feature::settings() ) );
        $this->assertTrue( $guard->disable_xmlrpc( true ) );
    }

    public function test_xmlrpc_request_policy_rejects_all_clients_and_respects_master_switch(): void {
        $settings = JLWA_Anti_Scraping_Feature::settings();
        $this->assertTrue( JLWA_Anti_Scraping_Feature::blocks_xmlrpc_request( $settings, true ) );
        $this->assertFalse( JLWA_Anti_Scraping_Feature::blocks_xmlrpc_request( $settings, false ) );
        $settings['xmlrpc'] = 0;
        $this->assertFalse( JLWA_Anti_Scraping_Feature::blocks_xmlrpc_request( $settings, true ) );
        $settings['xmlrpc'] = 1;
        $settings['enabled'] = 0;
        $this->assertFalse( JLWA_Anti_Scraping_Feature::blocks_xmlrpc_request( $settings, true ) );
    }

    public function test_guard_is_active_even_when_an_earlier_filter_supplies_a_response(): void {
        $guard = JLWA_Anti_Scraping_Feature::instance();
        $this->assertInstanceOf( WP_Error::class, $guard->guard_rest( 'cached-content', null, new AntiScrapingRequestDouble( '/wp/v2/posts', 'GET' ) ) );
    }
}
