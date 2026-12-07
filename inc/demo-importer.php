<?php
/**
 * One-Click Demo Content Importer
 *
 * @package AksaraGlobal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Display admin notice for demo import to administrators if not yet imported.
 *
 * @return void
 */
function ag_demo_admin_notice(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	if ( get_option( 'ag_demo_imported' ) || get_option( 'aksara_global_demo_imported' ) ) {
		return;
	}
	$screen = get_current_screen();
	if ( $screen && 'appearance_page_aksara-demo-import' === $screen->id ) {
		return;
	}
	$url = admin_url( 'themes.php?page=aksara-demo-import' );
	?>
	<div class="notice notice-info is-dismissible">
		<p>
			<strong><?php esc_html_e( 'Tema Aksara Global aktif!', 'aksara-global' ); ?></strong>
			<?php esc_html_e( 'Impor seluruh halaman korporat (11 halaman), layanan, portofolio, artikel berita, dan pengaturan beranda hanya dalam 1 klik.', 'aksara-global' ); ?>
			<a href="<?php echo esc_url( $url ); ?>" class="button button-primary" style="margin-left:10px;">
				<?php esc_html_e( 'Impor Data Demo Sekarang', 'aksara-global' ); ?>
			</a>
		</p>
	</div>
	<?php
}
add_action( 'admin_notices', 'ag_demo_admin_notice' );

/**
 * Register submenu under Appearance -> Impor Demo Aksara.
 *
 * @return void
 */
function ag_register_importer_menu(): void {
	add_theme_page(
		__( 'Impor Demo Aksara Global', 'aksara-global' ),
		__( 'Impor Demo Aksara', 'aksara-global' ),
		'manage_options',
		'aksara-demo-import',
		'ag_render_importer_page'
	);
}
add_action( 'admin_menu', 'ag_register_importer_menu' );

/**
 * Render admin demo importer page.
 *
 * @return void
 */
function ag_render_importer_page(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Anda tidak memiliki izin untuk mengakses halaman ini.', 'aksara-global' ) );
	}

	$message = '';

	if ( isset( $_POST['aksara_run_import'] ) && check_admin_referer( 'aksara_demo_import_action', 'aksara_demo_nonce' ) ) {
		$summary = ag_execute_demo_import();
		$message = sprintf(
			/* translators: 1: pages count, 2: services count, 3: portfolios count, 4: posts count */
			__( 'Impor selesai! Berhasil membuat/memperbarui %1$d halaman, %2$d layanan, %3$d studi kasus, %4$d artikel berita, serta mengonfigurasi Beranda Statis.', 'aksara-global' ),
			$summary['pages'],
			$summary['services'],
			$summary['portfolios'],
			$summary['posts']
		);
	}
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Impor Data Demo — Aksara Global', 'aksara-global' ); ?></h1>
		<?php if ( $message ) : ?>
			<div class="notice notice-success"><p><strong><?php echo esc_html( $message ); ?></strong></p></div>
		<?php endif; ?>

		<div class="card" style="max-width:720px;padding:20px;">
			<h2><?php esc_html_e( 'One-Click Database Seeder', 'aksara-global' ); ?></h2>
			<p><?php esc_html_e( 'Alat ini akan mengisi database WordPress Anda secara aman (tidak menduplikasi slug yang sudah ada) dengan:', 'aksara-global' ); ?></p>
			<ul style="list-style:disc;padding-left:20px;">
				<li><strong><?php esc_html_e( '11 Halaman Lengkap:', 'aksara-global' ); ?></strong> <?php esc_html_e( 'Beranda, Tentang Kami, Layanan, Portofolio, Wawasan, Hubungi Kami, Jajaran Direksi, Tata Kelola (GCG), Karir, Kebijakan Privasi, dan Syarat & Ketentuan.', 'aksara-global' ); ?></li>
				<li><strong><?php esc_html_e( '4 Layanan Korporat (CPT):', 'aksara-global' ); ?></strong> <?php esc_html_e( 'Strategi Bisnis, Teknologi & IT, Manajemen Risiko, dan Konsultasi ESG.', 'aksara-global' ); ?></li>
				<li><strong><?php esc_html_e( '3 Studi Kasus Portofolio (CPT):', 'aksara-global' ); ?></strong> <?php esc_html_e( 'PT Industri Prima Tbk, Nusantara Bank, dan Garuda Energi Group.', 'aksara-global' ); ?></li>
				<li><strong><?php esc_html_e( '3 Artikel Wawasan (Posts):', 'aksara-global' ); ?></strong> <?php esc_html_e( 'Lengkap dengan kategori Riset Pasar, Siaran Pers, dan Tata Kelola.', 'aksara-global' ); ?></li>
				<li><strong><?php esc_html_e( 'Pengaturan Membaca Otomatis:', 'aksara-global' ); ?></strong> <?php esc_html_e( 'Mengatur Beranda sebagai Homepage dan Wawasan sebagai Blog Page.', 'aksara-global' ); ?></li>
			</ul>
			<p><em><?php esc_html_e( 'Alternatif:', 'aksara-global' ); ?></em> <?php esc_html_e( 'File ekspor standar WordPress XML juga tersedia di', 'aksara-global' ); ?> <code>demo-data/aksara-global-demo.xml</code>.</p>

			<form method="post" style="margin-top:20px;">
				<?php wp_nonce_field( 'aksara_demo_import_action', 'aksara_demo_nonce' ); ?>
				<button type="submit" name="aksara_run_import" class="button button-primary button-hero">
					<?php esc_html_e( 'Jalankan Impor Data Demo ke Database', 'aksara-global' ); ?>
				</button>
			</form>
		</div>
	</div>
	<?php
}

/**
 * Upsert post by slug so demo import can be run repeatedly without duplicating records.
 *
 * @param array<string, mixed> $args Post arguments for wp_insert_post / wp_update_post.
 * @return int|WP_Error
 */
function ag_upsert_post( array $args ): int|WP_Error {
	$existing = get_page_by_path( (string) $args['post_name'], OBJECT, (string) $args['post_type'] );
	if ( $existing ) {
		$args['ID'] = $existing->ID;
		return wp_update_post( $args, true );
	}
	return wp_insert_post( $args, true );
}

/**
 * Execute demo content import into the database.
 *
 * @return array<string, int>
 */
function ag_execute_demo_import(): array {
	$counts = array(
		'pages'      => 0,
		'services'   => 0,
		'portfolios' => 0,
		'posts'      => 0,
	);

	// 1. News categories.
	$cats = array(
		'riset-pasar' => 'Riset Pasar',
		'siaran-pers' => 'Siaran Pers',
		'tata-kelola' => 'Tata Kelola',
	);
	$cat_ids = array();
	foreach ( $cats as $slug => $name ) {
		$term = term_exists( $slug, 'category' );
		if ( ! $term ) {
			$term = wp_insert_term( $name, 'category', array( 'slug' => $slug ) );
		}
		if ( ! is_wp_error( $term ) ) {
			$cat_ids[ $slug ] = is_array( $term ) ? (int) $term['term_id'] : (int) $term;
		}
	}

	// 2. Portfolio sectors.
	$sectors = array(
		'manufaktur' => 'Manufaktur & Otomasi',
		'perbankan'  => 'Perbankan & Finansial',
		'energi'     => 'Energi Terbarukan',
	);
	$sector_ids = array();
	foreach ( $sectors as $slug => $name ) {
		$term = term_exists( $slug, 'ag_sector' );
		if ( ! $term ) {
			$term = wp_insert_term( $name, 'ag_sector', array( 'slug' => $slug ) );
		}
		if ( ! is_wp_error( $term ) ) {
			$sector_ids[ $slug ] = is_array( $term ) ? (int) $term['term_id'] : (int) $term;
		}
	}

	// 3. 11 Halaman Lengkap (sesuai seluruh tautan di mockup)
	$pages = array(
		array(
			'slug'    => 'beranda',
			'title'   => 'Beranda',
			'content' => '<!-- wp:paragraph --><p>Halaman utama dikelola otomatis oleh template Front Page Aksara Global.</p><!-- /wp:paragraph -->',
		),
		array(
			'slug'    => 'tentang-kami',
			'title'   => 'Tentang Kami',
			'content' => '<!-- wp:pattern {"slug":"aksara-global/about-section"} /--><!-- wp:heading --><h2>Visi &amp; Misi Korporasi</h2><!-- /wp:heading --><!-- wp:columns --><div class="wp-block-columns"><div class="wp-block-column"><h3>Visi</h3><p>Menjadi mitra konsultasi strategis dan transformasi bisnis paling terpercaya di Asia Tenggara yang mendorong pertumbuhan berkelanjutan.</p></div><div class="wp-block-column"><h3>Misi</h3><p>Menghadirkan rekomendasi berbasis data, mempercepat adopsi teknologi enterprise, serta menegakkan tata kelola perusahaan yang transparan (GCG &amp; ESG).</p></div></div><!-- /wp:columns --><!-- wp:pattern {"slug":"aksara-global/cta-banner"} /-->',
		),
		array(
			'slug'    => 'layanan',
			'title'   => 'Layanan',
			'content' => '<!-- wp:pattern {"slug":"aksara-global/services-grid"} /--><!-- wp:pattern {"slug":"aksara-global/cta-banner"} /-->',
		),
		array(
			'slug'    => 'portofolio',
			'title'   => 'Portofolio',
			'content' => '<!-- wp:pattern {"slug":"aksara-global/case-studies-grid"} /--><!-- wp:pattern {"slug":"aksara-global/cta-banner"} /-->',
		),
		array(
			'slug'    => 'wawasan',
			'title'   => 'Wawasan',
			'content' => '<!-- wp:paragraph --><p>Kumpulan publikasi riset pasar, siaran pers, dan panduan tata kelola dari para konsultan senior Aksara Global.</p><!-- /wp:paragraph -->',
		),
		array(
			'slug'    => 'hubungi-kami',
			'title'   => 'Hubungi Kami',
			'content' => '<div class="ag-contact-layout"><div class="ag-contact-info"><span class="ag-eyebrow">Kantor Pusat</span><h2>Menara Aksara Jakarta</h2><p>Jl. Jend. Sudirman Kav. 52-53, Lt. 22, Jakarta Selatan 12190, Indonesia</p><ul class="ag-checklist"><li><strong>Telepon:</strong> (021) 5088-9000</li><li><strong>Email:</strong> info@aksaraglobal.co.id</li><li><strong>Jam Operasional:</strong> Senin &ndash; Jumat, 08.30 &ndash; 17.30 WIB</li></ul><a href="' . esc_url( add_query_arg( 'ag_download_profile', '1', home_url( '/' ) ) ) . '" class="ag-btn ag-btn--outline">Unduh Company Profile (PDF)</a></div><div class="ag-contact-form-card"><h3>Kirim Pesan Langsung</h3><form class="ag-form" data-ag-consultation-form><input type="text" name="website_hp" style="display:none" /><div class="ag-form__grid"><div class="ag-form__field"><label>Nama Lengkap *</label><input type="text" name="name" required placeholder="Nama Anda" /></div><div class="ag-form__field"><label>Perusahaan</label><input type="text" name="company" placeholder="Nama Perusahaan" /></div></div><div class="ag-form__grid"><div class="ag-form__field"><label>Email Korporat *</label><input type="email" name="email" required placeholder="email@perusahaan.co.id" /></div><div class="ag-form__field"><label>Telepon</label><input type="tel" name="phone" placeholder="(021) / +62" /></div></div><div class="ag-form__field"><label>Layanan yang Dibutuhkan</label><select name="service"><option>Strategi &amp; Transformasi Bisnis</option><option>Teknologi &amp; Infrastruktur IT</option><option>Manajemen Risiko &amp; Audit</option><option>Konsultasi ESG</option></select></div><div class="ag-form__field"><label>Pesan *</label><textarea name="message" rows="4" required placeholder="Tuliskan kebutuhan strategis perusahaan Anda..."></textarea></div><div class="ag-form__feedback"></div><button type="submit" class="ag-btn ag-btn--primary ag-btn--full">Kirim Pesan Sekarang</button></form></div></div>',
		),
		array(
			'slug'    => 'jajaran-direksi',
			'title'   => 'Jajaran Direksi',
			'content' => '<div class="ag-grid ag-grid--3"><div class="ag-card"><span class="ag-eyebrow">Direktur Utama</span><h3>Ir. Hendra Wijaya, MBA</h3><p>Memiliki lebih dari 22 tahun pengalaman dalam restrukturisasi korporasi dan strategi ekspansi regional di Asia Tenggara.</p></div><div class="ag-card"><span class="ag-eyebrow">Direktur Transformasi Digital</span><h3>Dr. Nadya Kusuma</h3><p>Pakar arsitektur enterprise, migrasi cloud perbankan, dan implementasi analitik berbasis kecerdasan buatan.</p></div><div class="ag-card"><span class="ag-eyebrow">Direktur Risiko &amp; Kepatuhan</span><h3>Raka Pratama, CFA</h3><p>Spesialis manajemen risiko finansial, audit tata kelola (GCG), dan kerangka pelaporan keberlanjutan ESG.</p></div></div>',
		),
		array(
			'slug'    => 'tata-kelola-gcg',
			'title'   => 'Tata Kelola (GCG)',
			'content' => '<h2>Prinsip Good Corporate Governance</h2><p>PT Aksara Global Tbk menerapkan lima prinsip dasar tata kelola perusahaan: <strong>Transparansi, Akuntabilitas, Responsibilitas, Independensi, dan Kewajaran (TARIF)</strong>.</p><ul><li>Sertifikasi ISO 9001:2015 untuk Sistem Manajemen Mutu.</li><li>Komite Audit Independen yang melaporkan kinerja secara kuartalan.</li><li>Sistem Pelaporan Pelanggaran (Whistleblowing System) yang aman dan rahasia.</li><li>Laporan Keberlanjutan (ESG) tahunan sesuai standar GRI.</li></ul>',
		),
		array(
			'slug'    => 'karir',
			'title'   => 'Karir',
			'content' => '<p>Bergabunglah bersama tim konsultan lintas industri untuk memecahkan tantangan strategis paling kompleks di Indonesia.</p><div class="ag-grid ag-grid--2"><div class="ag-card"><span class="ag-eyebrow">Jakarta &bull; Full-Time</span><h3>Senior Management Consultant</h3><p>Memimpin proyek transformasi bisnis dan menyusun peta jalan pertumbuhan bersama jajaran C-Level klien.</p><button type="button" class="ag-btn ag-btn--primary" data-open-consultation data-service="Lamaran: Senior Management Consultant">Lamar Posisi Ini</button></div><div class="ag-card"><span class="ag-eyebrow">Jakarta / Hybrid &bull; Full-Time</span><h3>Enterprise Cloud Architect</h3><p>Merancang migrasi sistem ERP, integrasi data enterprise, dan penguatan keamanan infrastruktur cloud.</p><button type="button" class="ag-btn ag-btn--primary" data-open-consultation data-service="Lamaran: Enterprise Cloud Architect">Lamar Posisi Ini</button></div></div>',
		),
		array(
			'slug'    => 'kebijakan-privasi',
			'title'   => 'Kebijakan Privasi',
			'content' => '<p>PT Aksara Global Tbk berkomitmen melindungi kerahasiaan data pribadi dan informasi korporat Anda sesuai dengan UU Pelindungan Data Pribadi (UU PDP) Republik Indonesia.</p><h3>1. Data yang Kami Kumpulkan</h3><p>Kami hanya mengumpulkan informasi yang Anda berikan secara sukarela melalui formulir konsultasi, seperti nama, perusahaan, alamat email, dan nomor telepon.</p><h3>2. Penggunaan Informasi</h3><p>Data digunakan semata-mata untuk menanggapi permintaan konsultasi dan tidak pernah diperjualbelikan kepada pihak ketiga.</p>',
		),
		array(
			'slug'    => 'syarat-ketentuan',
			'title'   => 'Syarat & Ketentuan',
			'content' => '<p>Dengan mengakses situs resmi PT Aksara Global Tbk, Anda menyetujui syarat dan ketentuan penggunaan konten berikut ini.</p><h3>1. Hak Kekayaan Intelektual</h3><p>Seluruh publikasi riset, grafis, dan dokumen profil merupakan hak cipta milik PT Aksara Global Tbk.</p><h3>2. Kerahasiaan Informasi</h3><p>Seluruh diskusi awal melalui formulir konsultasi dilindungi oleh standar kerahasiaan profesional (NDA).</p>',
		),
	);

	$page_ids = array();
	foreach ( $pages as $p ) {
		$id = ag_upsert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_name'    => $p['slug'],
				'post_title'   => $p['title'],
				'post_content' => $p['content'],
			)
		);
		if ( $id && ! is_wp_error( $id ) ) {
			$page_ids[ $p['slug'] ] = $id;
			$counts['pages']++;
		}
	}

	// Set Homepage & Posts Page
	if ( ! empty( $page_ids['beranda'] ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $page_ids['beranda'] );
	}
	if ( ! empty( $page_ids['wawasan'] ) ) {
		update_option( 'page_for_posts', $page_ids['wawasan'] );
	}

	// 4. 4 Layanan (CPT: ag_service)
	$services = array(
		array(
			'slug'    => 'strategi-transformasi-bisnis',
			'title'   => 'Strategi & Transformasi Bisnis',
			'excerpt' => 'Penyusunan peta jalan pertumbuhan jangka panjang, restrukturisasi organisasi, dan ekspansi pasar baru.',
			'icon'    => 'chart',
			'content' => '<p>Kami mendampingi direksi dalam merumuskan strategi pertumbuhan berbasis data, optimalisasi portofolio bisnis, serta penyelarasan struktur organisasi untuk daya saing jangka panjang.</p><h3>Ruang Lingkup Utama</h3><ul><li>Penyusunan Rencana Jangka Panjang Perusahaan (RJPP)</li><li>Restrukturisasi Organisasi &amp; Efisiensi Operasional</li><li>Studi Kelayakan Ekspansi Pasar &amp; M&amp;A</li></ul>',
		),
		array(
			'slug'    => 'teknologi-infrastruktur-it',
			'title'   => 'Teknologi & Infrastruktur IT',
			'excerpt' => 'Modernisasi sistem ERP, migrasi cloud enterprise, serta integrasi analitik data secara menyeluruh.',
			'icon'    => 'code',
			'content' => '<p>Akselerasi kapabilitas digital perusahaan Anda melalui pembaruan arsitektur teknologi yang aman, skalabel, dan terintegrasi real-time.</p><h3>Ruang Lingkup Utama</h3><ul><li>Implementasi &amp; Modernisasi Sistem ERP</li><li>Migrasi Cloud Enterprise Zero-Downtime</li><li>Business Intelligence &amp; Data Warehouse</li></ul>',
		),
		array(
			'slug'    => 'manajemen-risiko-audit',
			'title'   => 'Manajemen Risiko & Audit',
			'excerpt' => 'Evaluasi kepatuhan regulasi, mitigasi risiko finansial, dan penguatan sistem keamanan siber perusahaan.',
			'icon'    => 'shield',
			'content' => '<p>Melindungi aset strategis dan reputasi korporasi melalui kerangka manajemen risiko terpadu (ERM) dan audit kepatuhan berstandar internasional.</p><h3>Ruang Lingkup Utama</h3><ul><li>Enterprise Risk Management (ISO 31000)</li><li>Audit Kepatuhan Regulasi &amp; GCG</li><li>Penilaian Ketahanan Keamanan Siber</li></ul>',
		),
		array(
			'slug'    => 'konsultasi-esg',
			'title'   => 'Konsultasi ESG & Keberlanjutan',
			'excerpt' => 'Penyusunan peta jalan transisi energi, dekarbonisasi, dan pelaporan keberlanjutan standar global.',
			'icon'    => 'leaf',
			'content' => '<p>Membantu korporasi menyelaraskan target bisnis dengan standar Environmental, Social, and Governance (ESG) untuk membuka akses pendanaan hijau internasional.</p>',
		),
	);

	foreach ( $services as $s ) {
		$id = ag_upsert_post(
			array(
				'post_type'    => 'ag_service',
				'post_status'  => 'publish',
				'post_name'    => $s['slug'],
				'post_title'   => $s['title'],
				'post_excerpt' => $s['excerpt'],
				'post_content' => $s['content'],
			)
		);
		if ( $id && ! is_wp_error( $id ) ) {
			update_post_meta( $id, '_ag_service_icon', $s['icon'] );
			$counts['services']++;
		}
	}

	// 5. 3 Portofolio / Studi Kasus (CPT: ag_portfolio)
	$portfolios = array(
		array(
			'slug'    => 'efisiensi-rantai-pasok-12-pabrik',
			'title'   => 'Efisiensi Rantai Pasok Terintegrasi di 12 Pabrik Nasional',
			'excerpt' => 'Menurunkan biaya operasional logistik sebesar 24% melalui implementasi dashboard analitik real-time.',
			'client'  => 'PT Industri Prima Tbk',
			'metric'  => '+24% Efisiensi',
			'sector'  => 'manufaktur',
			'image'   => 'https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=800&q=80',
			'content' => '<p>Melalui integrasi sistem pelacakan inventaris dan analitik prediktif di 12 fasilitas produksi, PT Industri Prima Tbk berhasil memangkas waktu tunggu pengiriman dan menghemat biaya logistik tahunan hingga 24%.</p>',
		),
		array(
			'slug'    => 'modernisasi-core-banking-nusantara',
			'title'   => 'Modernisasi Core Banking & Kepatuhan Keamanan Data',
			'excerpt' => 'Mempercepat waktu pemrosesan transaksi korporat hingga 3x lipat dengan zero-downtime migration.',
			'client'  => 'Nusantara Bank',
			'metric'  => '3x Lebih Cepat',
			'sector'  => 'perbankan',
			'image'   => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=800&q=80',
			'content' => '<p>Aksara Global memimpin migrasi infrastruktur core banking tanpa gangguan layanan bagi jutaan nasabah serta memenuhi seluruh regulasi keamanan data perbankan terbaru.</p>',
		),
		array(
			'slug'    => 'peta-jalan-transisi-energi-esg-2030',
			'title'   => 'Peta Jalan Transisi Energi & Pelaporan ESG 2030',
			'excerpt' => 'Menyusun kerangka keberlanjutan yang berhasil membuka akses pendanaan hijau internasional.',
			'client'  => 'Garuda Energi Group',
			'metric'  => 'Rating ESG AA',
			'sector'  => 'energi',
			'image'   => 'https://images.unsplash.com/photo-1473341304170-971dccb5ac1e?auto=format&fit=crop&w=800&q=80',
			'content' => '<p>Penyusunan strategi dekarbonisasi bertahap dan standarisasi laporan keberlanjutan yang membawa Garuda Energi Group meraih peringkat ESG AA dari lembaga pemeringkat global.</p>',
		),
	);

	foreach ( $portfolios as $pf ) {
		$id = ag_upsert_post(
			array(
				'post_type'    => 'ag_portfolio',
				'post_status'  => 'publish',
				'post_name'    => $pf['slug'],
				'post_title'   => $pf['title'],
				'post_excerpt' => $pf['excerpt'],
				'post_content' => $pf['content'],
			)
		);
		if ( $id && ! is_wp_error( $id ) ) {
			update_post_meta( $id, '_ag_client', $pf['client'] );
			update_post_meta( $id, '_ag_metric', $pf['metric'] );
			update_post_meta( $id, '_ag_image_url', $pf['image'] );
			if ( ! empty( $sector_ids[ $pf['sector'] ] ) ) {
				wp_set_object_terms( $id, array( $sector_ids[ $pf['sector'] ] ), 'ag_sector' );
			}
			$counts['portfolios']++;
		}
	}

	// 6. 3 Artikel Berita / Wawasan (Posts)
	$posts = array(
		array(
			'slug'     => 'prospek-ekonomi-digital-infrastruktur-2027',
			'title'    => 'Prospek Ekonomi Digital & Investasi Infrastruktur Indonesia 2027',
			'excerpt'  => 'Analisis mendalam mengenai tren belanja modal korporasi dan peluang akselerasi efisiensi berbasis AI di sektor industri.',
			'category' => 'riset-pasar',
			'date'     => '2026-11-28 09:00:00',
			'content'  => '<p>Belanja modal korporasi di Indonesia memasuki fase baru yang berfokus pada otomatisasi proses inti, penguatan infrastruktur cloud domestik, dan efisiensi rantai pasok berbasis data real-time.</p><p>Riset Aksara Global menunjukkan bahwa perusahaan yang mengintegrasikan analitik AI pada perencanaan operasional mencatat peningkatan margin operasional rata-rata 11% hingga 18%.</p>',
		),
		array(
			'slug'     => 'aksara-global-raih-best-corporate-advisory-2026',
			'title'    => 'Aksara Global Raih Penghargaan Best Corporate Advisory 2026',
			'excerpt'  => 'Apresiasi atas konsistensi dalam mendampingi transformasi tata kelola di lebih dari 40 perusahaan besar sepanjang tahun.',
			'category' => 'siaran-pers',
			'date'     => '2026-11-15 10:00:00',
			'content'  => '<p>PT Aksara Global Tbk resmi menerima penghargaan Best Corporate Advisory 2026 atas kontribusi nyata dalam mendampingi transformasi bisnis dan tata kelola korporasi di sektor perbankan, energi, dan manufaktur.</p>',
		),
		array(
			'slug'     => '5-langkah-strategis-laporan-keberlanjutan-esg',
			'title'    => '5 Langkah Strategis Mempersiapkan Laporan Keberlanjutan (ESG)',
			'excerpt'  => 'Panduan praktis bagi manajemen dalam menyelaraskan metrik operasional perusahaan dengan standar pelaporan global.',
			'category' => 'tata-kelola',
			'date'     => '2026-11-02 08:30:00',
			'content'  => '<ol><li>Pemetaan materialitas dampak lingkungan dan sosial perusahaan.</li><li>Penyelarasan kerangka kerja dengan standar GRI dan ISSB.</li><li>Digitalisasi pengumpulan data emisi karbon dan ketenagakerjaan.</li><li>Verifikasi independen (assurance) untuk meningkatkan kepercayaan investor.</li><li>Integrasi target ESG ke dalam KPI manajemen puncak.</li></ol>',
		),
	);

	foreach ( $posts as $post ) {
		$id = ag_upsert_post(
			array(
				'post_type'     => 'post',
				'post_status'   => 'publish',
				'post_name'     => $post['slug'],
				'post_title'    => $post['title'],
				'post_excerpt'  => $post['excerpt'],
				'post_content'  => $post['content'],
				'post_date'     => $post['date'],
				'post_category' => array( $cat_ids[ $post['category'] ] ),
			)
		);
		if ( $id && ! is_wp_error( $id ) ) {
			$counts['posts']++;
		}
	}

	$imported_at = current_time( 'mysql' );
	update_option( 'ag_demo_imported', $imported_at );
	update_option( 'aksara_global_demo_imported', $imported_at );
	flush_rewrite_rules();

	return $counts;
}
