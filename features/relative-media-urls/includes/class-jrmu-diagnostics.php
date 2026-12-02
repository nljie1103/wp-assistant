<?php
/**
 * 诊断工具。
 *
 * @package JiuliuRelativeMediaUrls
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * JRMU_Diagnostics
 */
class JRMU_Diagnostics {
	/** 获取环境信息。 */
	public static function get_environment() {
		$server_keys = array(
			'HTTP_HOST',
			'HTTPS',
			'REQUEST_SCHEME',
			'SERVER_PORT',
			'HTTP_X_FORWARDED_PROTO',
			'HTTP_X_FORWARDED_SSL',
			'HTTP_X_FORWARDED_HOST',
			'HTTP_X_REAL_IP',
			'HTTP_X_FORWARDED_FOR',
		);
		$server = array();
		foreach ( $server_keys as $key ) {
			$server[ $key ] = isset( $_SERVER[ $key ] ) ? sanitize_text_field( wp_unslash( $_SERVER[ $key ] ) ) : '';
		}
		$uploads = wp_get_upload_dir();
		return array(
			'home_url'          => home_url(),
			'site_url'          => site_url(),
			'content_url'       => content_url(),
			'upload_baseurl'    => isset( $uploads['baseurl'] ) ? $uploads['baseurl'] : '',
			'is_ssl'            => is_ssl() ? 'yes' : 'no',
			'php_version'       => PHP_VERSION,
			'wp_version'        => get_bloginfo( 'version' ),
			'permalink'         => get_option( 'permalink_structure' ),
			'upload_url_path'   => get_option( 'upload_url_path' ),
			'domain_debug'      => JRMU_Domain_Adapter::instance()->get_debug_info(),
			'server'            => $server,
		);
	}

	/** 检测 URL 响应头。 */
	public static function check_url_headers( $url ) {
		$url = esc_url_raw( trim( (string) $url ) );
		if ( ! $url || ! preg_match( '#^https?://#i', $url ) ) {
			return new WP_Error( 'invalid_url', '请输入有效的 http/https URL。' );
		}
		if ( ! self::is_url_host_allowed_for_check( $url ) ) {
			return new WP_Error( 'host_not_allowed', '为安全起见，只允许检测当前站点、额外源站域名或多域名白名单中的 URL。' );
		}
		// HEAD avoids downloading images/videos just to inspect cache headers.
		$response = wp_safe_remote_head(
			$url,
			array(
				'timeout'     => 10,
				'redirection' => 3,
				'sslverify'   => apply_filters( 'jrmu_diagnostics_sslverify', true ),
				'headers'     => array( 'Cache-Control' => 'no-cache' ),
			)
		);
		if ( is_wp_error( $response ) ) {
			return $response;
		}
		// Some origins disallow HEAD. Use a byte-limited GET as the fallback.
		if ( in_array( (int) wp_remote_retrieve_response_code( $response ), array( 405, 501 ), true ) ) {
			$response = wp_safe_remote_get( $url, array( 'timeout' => 10, 'redirection' => 3, 'limit_response_size' => 1024, 'headers' => array( 'Cache-Control' => 'no-cache' ) ) );
			if ( is_wp_error( $response ) ) {
				return $response;
			}
		}
		$headers = wp_remote_retrieve_headers( $response );
		$out     = array();
		foreach ( $headers as $key => $value ) {
			$out[ strtolower( $key ) ] = is_array( $value ) ? implode( ', ', $value ) : $value;
		}
		return array(
			'code'    => wp_remote_retrieve_response_code( $response ),
			'message' => wp_remote_retrieve_response_message( $response ),
			'headers' => $out,
		);
	}

	/** URL 检测白名单。 */
	private static function is_url_host_allowed_for_check( $url ) {
		$host = wp_parse_url( $url, PHP_URL_HOST );
		if ( ! $host ) {
			return false;
		}
		$host = strtolower( preg_replace( '/:\d+$/', '', $host ) );
		$allowed = array_merge(
			JRMU_Converter::instance()->get_allowed_hosts(),
			JRMU_Domain_Adapter::instance()->get_allowed_domain_hosts(),
			JRMU_Domain_Adapter::instance()->get_rewrite_source_hosts()
		);
		// HTTP_HOST alone is user-controlled and must not extend this allow-list.
		$allowed = array_unique( array_filter( $allowed ) );
		return in_array( $host, $allowed, true );
	}

}
