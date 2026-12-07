<?php
/**
 * Interactive Handlers: REST Consultation Form, Global Modal, & PDF Generator
 *
 * @package AksaraGlobal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register REST API route for consultation, contact, and career inquiries.
 *
 * @return void
 */
function ag_register_rest_routes(): void {
	register_rest_route(
		'aksara/v1',
		'/consultation',
		array(
			'methods'             => WP_REST_Server::CREATABLE,
			'callback'            => 'ag_handle_consultation',
			'permission_callback' => 'ag_consultation_permission_check',
			'args'                => array(
				'name'       => array(
					'required'          => true,
					'type'              => 'string',
					'sanitize_callback' => 'sanitize_text_field',
					'validate_callback' => static function ( $value ): bool|WP_Error {
						if ( ! is_string( $value ) || '' === trim( $value ) ) {
							return new WP_Error(
								'ag_invalid_name',
								__( 'Nama lengkap wajib diisi.', 'aksara-global' ),
								array( 'status' => 400 )
							);
						}
						if ( mb_strlen( trim( $value ) ) > 120 ) {
							return new WP_Error(
								'ag_name_too_long',
								__( 'Nama lengkap maksimal 120 karakter.', 'aksara-global' ),
								array( 'status' => 400 )
							);
						}
						return true;
					},
				),
				'company'    => array(
					'required'          => false,
					'type'              => 'string',
					'default'           => '',
					'sanitize_callback' => 'sanitize_text_field',
					'validate_callback' => static function ( $value ): bool|WP_Error {
						if ( ! is_string( $value ) ) {
							return false;
						}
						if ( mb_strlen( $value ) > 150 ) {
							return new WP_Error(
								'ag_company_too_long',
								__( 'Nama perusahaan maksimal 150 karakter.', 'aksara-global' ),
								array( 'status' => 400 )
							);
						}
						return true;
					},
				),
				'email'      => array(
					'required'          => true,
					'type'              => 'string',
					'sanitize_callback' => 'sanitize_email',
					'validate_callback' => static function ( $value ): bool|WP_Error {
						if ( ! is_string( $value ) || ! is_email( $value ) || mb_strlen( $value ) > 160 ) {
							return new WP_Error(
								'ag_invalid_email',
								__( 'Mohon masukkan alamat email korporat yang valid.', 'aksara-global' ),
								array( 'status' => 400 )
							);
						}
						return true;
					},
				),
				'phone'      => array(
					'required'          => false,
					'type'              => 'string',
					'default'           => '',
					'sanitize_callback' => 'sanitize_text_field',
					'validate_callback' => static function ( $value ): bool|WP_Error {
						if ( ! is_string( $value ) ) {
							return false;
						}
						$trimmed = trim( $value );
						if ( '' !== $trimmed && ( mb_strlen( $trimmed ) > 40 || ! preg_match( '/^[0-9+\-\s().\/]+$/', $trimmed ) ) ) {
							return new WP_Error(
								'ag_invalid_phone',
								__( 'Format nomor telepon tidak valid.', 'aksara-global' ),
								array( 'status' => 400 )
							);
						}
						return true;
					},
				),
				'service'    => array(
					'required'          => false,
					'type'              => 'string',
					'default'           => 'Konsultasi Umum',
					'sanitize_callback' => 'sanitize_text_field',
					'validate_callback' => static function ( $value ): bool|WP_Error {
						if ( ! is_string( $value ) || mb_strlen( $value ) > 120 ) {
							return new WP_Error(
								'ag_invalid_service',
								__( 'Topik layanan tidak valid.', 'aksara-global' ),
								array( 'status' => 400 )
							);
						}
						return true;
					},
				),
				'message'    => array(
					'required'          => false,
					'type'              => 'string',
					'default'           => '',
					'sanitize_callback' => 'sanitize_textarea_field',
					'validate_callback' => static function ( $value ): bool|WP_Error {
						if ( ! is_string( $value ) ) {
							return false;
						}
						if ( mb_strlen( $value ) > 3000 ) {
							return new WP_Error(
								'ag_message_too_long',
								__( 'Ringkasan kebutuhan maksimal 3.000 karakter.', 'aksara-global' ),
								array( 'status' => 400 )
							);
						}
						return true;
					},
				),
				'website_hp' => array(
					'required'          => false,
					'type'              => 'string',
					'default'           => '',
					'sanitize_callback' => 'sanitize_text_field',
				),
			),
		)
	);
}
add_action( 'rest_api_init', 'ag_register_rest_routes' );

/**
 * Permission callback for the public consultation endpoint.
 * Enforces CSRF form nonce (works for both guests and logged-in users) and IP rate limiting.
 *
 * @param WP_REST_Request $request REST request instance.
 * @return bool|WP_Error
 */
function ag_consultation_permission_check( WP_REST_Request $request ): bool|WP_Error {
	$form_nonce = sanitize_text_field( (string) $request->get_header( 'X-AG-Nonce' ) );

	if ( '' === $form_nonce || ! wp_verify_nonce( $form_nonce, 'ag_consultation_submit' ) ) {
		return new WP_Error(
			'ag_invalid_nonce',
			__( 'Sesi formulir tidak valid atau kedaluwarsa. Muat ulang halaman lalu coba kembali.', 'aksara-global' ),
			array( 'status' => 403 )
		);
	}

	// Lightweight IP-based rate limit: max 5 requests per 10 minutes.
	$client_ip     = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown';
	$rate_key      = 'ag_consult_rl_' . md5( $client_ip );
	$request_count = (int) get_transient( $rate_key );

	if ( $request_count >= 5 ) {
		return new WP_Error(
			'ag_rate_limited',
			__( 'Terlalu banyak permintaan. Mohon tunggu beberapa menit sebelum mencoba kembali.', 'aksara-global' ),
			array( 'status' => 429 )
		);
	}

	set_transient( $rate_key, $request_count + 1, 10 * MINUTE_IN_SECONDS );

	return true;
}

/**
 * Strip newline characters from strings used in email headers/subjects.
 *
 * @param string $value Input string.
 * @return string
 */
function ag_strip_header_newlines( string $value ): string {
	return trim( (string) preg_replace( '/[\r\n]+/', ' ', $value ) );
}

/**
 * Handle consultation inquiry submission and notify site administrator.
 *
 * @param WP_REST_Request $request REST request instance.
 * @return WP_REST_Response|WP_Error
 */
function ag_handle_consultation( WP_REST_Request $request ): WP_REST_Response|WP_Error {
	// Honeypot anti-spam check (silent success to avoid tipping off bots).
	$honeypot = (string) $request->get_param( 'website_hp' );
	if ( '' !== $honeypot ) {
		return new WP_REST_Response(
			array(
				'success' => true,
				'message' => __( 'Terima kasih! Permintaan Anda telah kami terima.', 'aksara-global' ),
			),
			200
		);
	}

	$name    = sanitize_text_field( (string) $request->get_param( 'name' ) );
	$company = sanitize_text_field( (string) $request->get_param( 'company' ) );
	$email   = sanitize_email( (string) $request->get_param( 'email' ) );
	$phone   = sanitize_text_field( (string) $request->get_param( 'phone' ) );
	$service = sanitize_text_field( (string) $request->get_param( 'service' ) );
	$message = sanitize_textarea_field( (string) $request->get_param( 'message' ) );

	if ( '' === $service ) {
		$service = __( 'Konsultasi Umum', 'aksara-global' );
	}

	if ( '' === $name || '' === $email || ! is_email( $email ) ) {
		return new WP_Error(
			'ag_missing_required_fields',
			__( 'Mohon lengkapi nama dan alamat email korporat yang valid.', 'aksara-global' ),
			array( 'status' => 400 )
		);
	}

	$content = sprintf(
		"Nama: %s\nPerusahaan: %s\nEmail: %s\nTelepon: %s\nTopik/Layanan: %s\n\nPesan:\n%s",
		$name,
		'' !== $company ? $company : '-',
		$email,
		'' !== $phone ? $phone : '-',
		$service,
		$message
	);

	// Store confidential lead as private post (never public).
	$post_id = wp_insert_post(
		array(
			'post_type'    => 'ag_inquiry',
			'post_status'  => 'private',
			'post_title'   => sprintf( '[%s] %s - %s', $service, $name, '' !== $company ? $company : __( 'Individu', 'aksara-global' ) ),
			'post_content' => $content,
		),
		true
	);

	if ( is_wp_error( $post_id ) ) {
		return new WP_Error(
			'ag_inquiry_save_failed',
			__( 'Gagal menyimpan permintaan. Silakan coba kembali.', 'aksara-global' ),
			array( 'status' => 500 )
		);
	}

	update_post_meta( $post_id, '_ag_inquiry_email', $email );
	update_post_meta( $post_id, '_ag_inquiry_company', $company );
	update_post_meta( $post_id, '_ag_inquiry_phone', $phone );
	update_post_meta( $post_id, '_ag_inquiry_service', $service );

	$admin_email  = sanitize_email( (string) get_option( 'admin_email' ) );
	$safe_subject = ag_strip_header_newlines(
		sprintf( '[Aksara Global] %s: %s (%s)', __( 'Permintaan Baru', 'aksara-global' ), $service, $name )
	);

	if ( is_email( $admin_email ) ) {
		wp_mail( $admin_email, $safe_subject, $content );
	}

	return new WP_REST_Response(
		array(
			'success' => true,
			'id'      => $post_id,
			'message' => __( 'Terima kasih! Permintaan Anda telah kami terima. Tim konsultan senior kami akan menghubungi Anda dalam 1x24 jam kerja.', 'aksara-global' ),
		),
		201
	);
}

/**
 * Render global consultation modal and toast notification in footer.
 *
 * @return void
 */
function ag_render_global_modal(): void {
	?>
	<div id="ag-consultation-modal" class="ag-modal" role="dialog" aria-modal="true" aria-labelledby="ag-modal-title" hidden>
		<div class="ag-modal__backdrop" data-close-modal></div>
		<div class="ag-modal__dialog">
			<button type="button" class="ag-modal__close" data-close-modal aria-label="<?php esc_attr_e( 'Tutup Modal', 'aksara-global' ); ?>">&times;</button>
			<span class="ag-eyebrow"><?php esc_html_e( 'Konsultasi Eksekutif', 'aksara-global' ); ?></span>
			<h3 id="ag-modal-title" class="ag-modal__title"><?php esc_html_e( 'Jadwalkan Sesi Diskusi Strategis', 'aksara-global' ); ?></h3>
			<p class="ag-modal__subtitle"><?php esc_html_e( 'Sampaikan kebutuhan korporasi Anda secara rahasia. Tim kami akan merespons dalam 1 hari kerja.', 'aksara-global' ); ?></p>

			<form class="ag-form" data-ag-consultation-form>
				<input type="text" name="website_hp" style="display:none" tabindex="-1" autocomplete="off" aria-hidden="true" />

				<div class="ag-form__grid">
					<div class="ag-form__field">
						<label for="ag-modal-name"><?php esc_html_e( 'Nama Lengkap *', 'aksara-global' ); ?></label>
						<input id="ag-modal-name" type="text" name="name" autocomplete="name" maxlength="120" required placeholder="<?php esc_attr_e( 'Budi Santoso', 'aksara-global' ); ?>" />
					</div>
					<div class="ag-form__field">
						<label for="ag-modal-company"><?php esc_html_e( 'Perusahaan / Institusi', 'aksara-global' ); ?></label>
						<input id="ag-modal-company" type="text" name="company" autocomplete="organization" maxlength="150" placeholder="<?php esc_attr_e( 'PT Nusantara Sejahtera Tbk', 'aksara-global' ); ?>" />
					</div>
				</div>

				<div class="ag-form__grid">
					<div class="ag-form__field">
						<label for="ag-modal-email"><?php esc_html_e( 'Email Korporat *', 'aksara-global' ); ?></label>
						<input id="ag-modal-email" type="email" name="email" autocomplete="email" maxlength="160" required placeholder="<?php esc_attr_e( 'budi@perusahaan.co.id', 'aksara-global' ); ?>" />
					</div>
					<div class="ag-form__field">
						<label for="ag-modal-phone"><?php esc_html_e( 'Nomor Telepon', 'aksara-global' ); ?></label>
						<input id="ag-modal-phone" type="tel" name="phone" autocomplete="tel" maxlength="40" placeholder="<?php esc_attr_e( '+62 812-xxxx-xxxx', 'aksara-global' ); ?>" />
					</div>
				</div>

				<div class="ag-form__field">
					<label for="ag-modal-service"><?php esc_html_e( 'Topik / Layanan', 'aksara-global' ); ?></label>
					<select name="service" id="ag-modal-service">
						<option value="<?php esc_attr_e( 'Strategi & Transformasi Bisnis', 'aksara-global' ); ?>"><?php esc_html_e( 'Strategi & Transformasi Bisnis', 'aksara-global' ); ?></option>
						<option value="<?php esc_attr_e( 'Teknologi & Infrastruktur IT', 'aksara-global' ); ?>"><?php esc_html_e( 'Teknologi & Infrastruktur IT', 'aksara-global' ); ?></option>
						<option value="<?php esc_attr_e( 'Manajemen Risiko & Audit', 'aksara-global' ); ?>"><?php esc_html_e( 'Manajemen Risiko & Audit', 'aksara-global' ); ?></option>
						<option value="<?php esc_attr_e( 'Konsultasi ESG & Keberlanjutan', 'aksara-global' ); ?>"><?php esc_html_e( 'Konsultasi ESG & Keberlanjutan', 'aksara-global' ); ?></option>
						<option value="<?php esc_attr_e( 'Lamaran Karir', 'aksara-global' ); ?>"><?php esc_html_e( 'Lamaran Karir', 'aksara-global' ); ?></option>
						<option value="<?php esc_attr_e( 'Lainnya', 'aksara-global' ); ?>"><?php esc_html_e( 'Lainnya', 'aksara-global' ); ?></option>
					</select>
				</div>

				<div class="ag-form__field">
					<label for="ag-modal-message"><?php esc_html_e( 'Ringkasan Kebutuhan', 'aksara-global' ); ?></label>
					<textarea id="ag-modal-message" name="message" rows="3" maxlength="3000" placeholder="<?php esc_attr_e( 'Jelaskan secara singkat tantangan atau target proyek Anda...', 'aksara-global' ); ?>"></textarea>
				</div>

				<div class="ag-form__feedback" aria-live="polite"></div>

				<button type="submit" class="ag-btn ag-btn--primary ag-btn--full">
					<?php esc_html_e( 'Kirim Permintaan Konsultasi', 'aksara-global' ); ?>
				</button>
			</form>
		</div>
	</div>
	<div id="ag-toast" class="ag-toast" role="status" aria-live="polite" hidden></div>
	<?php
}
add_action( 'wp_footer', 'ag_render_global_modal' );

/**
 * Generate a valid PDF 1.4 corporate profile without external dependencies.
 * Accessible via: /?ag_download_profile=1
 *
 * @return void
 */
function ag_download_company_profile_pdf(): void {
	$download_flag = isset( $_GET['ag_download_profile'] )
		? sanitize_text_field( wp_unslash( $_GET['ag_download_profile'] ) )
		: '';

	if ( '1' !== $download_flag ) {
		return;
	}

	$lines = array(
		array( 'F2', 20, 50, 770, 'PT AKSARA GLOBAL TBK' ),
		array( 'F1', 11, 50, 748, 'CORPORATE PROFILE 2026 | MITRA STRATEGIS PERTUMBUHAN KORPORASI' ),
		array( 'F2', 13, 50, 705, '1. TENTANG PERUSAHAAN' ),
		array( 'F1', 10, 50, 686, 'Didirikan sejak 2012, Aksara Global mendampingi lebih dari 240 perusahaan nasional dan' ),
		array( 'F1', 10, 50, 671, 'multinasional di Indonesia dan Asia Tenggara dengan tingkat retensi klien mencapai 98%.' ),
		array( 'F1', 10, 50, 656, 'Total nilai proyek strategis yang telah didampingi melampaui Rp 4,2 Triliun.' ),
		array( 'F2', 13, 50, 615, '2. LAYANAN UTAMA' ),
		array( 'F1', 10, 50, 596, '- Strategi & Transformasi Bisnis: Peta jalan pertumbuhan, restrukturisasi, ekspansi pasar.' ),
		array( 'F1', 10, 50, 580, '- Teknologi & Infrastruktur IT: Modernisasi ERP, migrasi cloud enterprise, analitik data.' ),
		array( 'F1', 10, 50, 564, '- Manajemen Risiko & Audit: Kepatuhan regulasi, mitigasi risiko finansial, keamanan siber.' ),
		array( 'F1', 10, 50, 548, '- Konsultasi ESG & Keberlanjutan: Pelaporan keberlanjutan dan transisi energi hijau.' ),
		array( 'F2', 13, 50, 507, '3. SERTIFIKASI & TATA KELOLA' ),
		array( 'F1', 10, 50, 488, '- Sertifikasi ISO 9001:2015 Standar Manajemen Mutu Internasional.' ),
		array( 'F1', 10, 50, 472, '- Penerapan prinsip Good Corporate Governance (GCG) secara menyeluruh.' ),
		array( 'F2', 13, 50, 431, '4. KANTOR PUSAT & KONTAK' ),
		array( 'F1', 10, 50, 412, 'Menara Aksara, Lt. 22, Jl. Jend. Sudirman Kav. 52-53, Jakarta Selatan 12190' ),
		array( 'F1', 10, 50, 396, 'Telepon: (021) 5088-9000 | Email: info@aksaraglobal.co.id' ),
		array( 'F1', 9, 50, 80, 'Copyright (c) 2026 PT Aksara Global Tbk. Dokumen Profil Resmi.' ),
	);

	$stream = "0.06 0.09 0.16 rg\n0 790 595 52 re f\n";
	foreach ( $lines as $item ) {
		list( $font, $size, $x, $y, $text ) = $item;
		$escaped = str_replace( array( '\\', '(', ')' ), array( '\\\\', '\(', '\)' ), $text );
		$color   = ( $y > 740 ) ? '0.06 0.09 0.16 rg' : '0.12 0.16 0.23 rg';
		$stream .= sprintf( "BT /%s %d Tf %s %d %d Td (%s) Tj ET\n", $font, $size, $color, $x, $y, $escaped );
	}

	$objects   = array();
	$objects[] = "1 0 obj\n<< /Type /Catalog /Pages 2 0 R >>\nendobj\n";
	$objects[] = "2 0 obj\n<< /Type /Pages /Kids [3 0 R] /Count 1 >>\nendobj\n";
	$objects[] = "3 0 obj\n<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Resources << /Font << /F1 4 0 R /F2 5 0 R >> >> /Contents 6 0 R >>\nendobj\n";
	$objects[] = "4 0 obj\n<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>\nendobj\n";
	$objects[] = "5 0 obj\n<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold >>\nendobj\n";
	$objects[] = "6 0 obj\n<< /Length " . strlen( $stream ) . " >>\nstream\n" . $stream . "endstream\nendobj\n";

	$pdf     = "%PDF-1.4\n";
	$offsets = array( 0 );
	foreach ( $objects as $obj ) {
		$offsets[] = strlen( $pdf );
		$pdf      .= $obj;
	}

	$xref_pos = strlen( $pdf );
	$obj_len  = count( $objects );
	$pdf     .= "xref\n0 " . ( $obj_len + 1 ) . "\n";
	$pdf     .= "0000000000 65535 f \n";
	for ( $i = 1; $i <= $obj_len; $i++ ) {
		$pdf .= sprintf( "%010d 00000 n \n", $offsets[ $i ] );
	}
	$pdf .= "trailer\n<< /Size " . ( $obj_len + 1 ) . " /Root 1 0 R >>\n";
	$pdf .= "startxref\n" . $xref_pos . "\n%%EOF";

	while ( ob_get_level() > 0 ) {
		ob_end_clean();
	}

	nocache_headers();
	header( 'Content-Type: application/pdf' );
	header( 'Content-Disposition: attachment; filename="Aksara-Global-Company-Profile-2026.pdf"' );
	header( 'Content-Length: ' . strlen( $pdf ) );
	header( 'X-Content-Type-Options: nosniff' );
	header( 'X-Robots-Tag: noindex, nofollow' );
	echo $pdf; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	exit;
}
add_action( 'template_redirect', 'ag_download_company_profile_pdf' );
