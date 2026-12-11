<?php
/**
 * Front Page Template — 02 Modern Oceanic Sans (Desktop 4173:295 + Mobile 4173:853)
 *
 * @package SMAN_1_Namakota
 */

get_header();
?>

<!-- ========================================================================
     SECTION 1: HERO CANVAS + AKSES CEPAT PORTAL + MOBILE QUICK DOCK
     ======================================================================== -->
<section class="ws-hero-wrap">
	<div class="ws-container">
		<div class="ws-hero-canvas">
			<img src="<?php echo sman1_asset( 'img/hero-campus.png' ); ?>" alt="Gedung Utama SMA Negeri 1 Namakota" class="ws-hero-bg" loading="eager">
			<div class="ws-hero-scrim" aria-hidden="true"></div>

			<div class="ws-hero-content">
				<div class="ws-hero-left">
					<h1 class="ws-hero-title">Ruang belajar modern untuk generasi unggul</h1>
					<p class="ws-hero-desc">SMA Negeri 1 Namakota menghadirkan pembelajaran berbasis sains, teknologi digital, dan pembinaan karakter bagi 1.250 siswa aktif.</p>
					<div class="ws-hero-ctas">
						<a href="<?php echo sman1_url( '/ppdb' ); ?>" class="ws-btn ws-btn-accent">Daftar PPDB 2026/2027</a>
						<a href="<?php echo sman1_url( '/kelulusan' ); ?>" class="ws-btn ws-btn-dark">Cek Kelulusan NISN &rarr;</a>
					</div>
				</div>

				<!-- Desktop Floating Quick Campus Dock (4173:353) -->
				<aside class="ws-quick-dock" aria-label="Akses Cepat Portal">
					<div class="ws-quick-dock-title">Akses Cepat Portal</div>

					<a href="<?php echo sman1_url( '/kelulusan' ); ?>" class="ws-quick-item">
						<span class="ws-icon-slot"><img src="<?php echo sman1_asset( 'icons/frame4.svg' ); ?>" alt="" width="16" height="16"></span>
						<span>
							<strong>Cek Kelulusan NISN</strong>
							<span>Pengumuman TP 2025/2026 &rarr;</span>
						</span>
					</a>

					<a href="<?php echo sman1_url( '/agenda' ); ?>" class="ws-quick-item">
						<span class="ws-icon-slot"><img src="<?php echo sman1_asset( 'icons/frame5.svg' ); ?>" alt="" width="16" height="16"></span>
						<span>
							<strong>Agenda &amp; Kalender</strong>
							<span>MPLS &amp; PTS Semester Ganjil &rarr;</span>
						</span>
					</a>

					<a href="<?php echo sman1_url( '/dokumen' ); ?>" class="ws-quick-item">
						<span class="ws-icon-slot"><img src="<?php echo sman1_asset( 'icons/frame6.svg' ); ?>" alt="" width="16" height="16"></span>
						<span>
							<strong>Dokumen, Alumni &amp; Kontak</strong>
							<span>Panduan PPDB PDF &amp; Peta &rarr;</span>
						</span>
					</a>
				</aside>
			</div>
		</div>

		<!-- Mobile 4-Tile Quick Dock (M1 — 4173:877) -->
		<div class="ws-mobile-dock" aria-label="Akses Cepat Mobile">
			<a href="<?php echo sman1_url( '/kelulusan' ); ?>" class="ws-mobile-dock-item">
				<img src="<?php echo sman1_asset( 'icons/frame4.svg' ); ?>" alt="" width="18" height="18">
				<span>Kelulusan</span>
			</a>
			<a href="<?php echo sman1_url( '/agenda' ); ?>" class="ws-mobile-dock-item">
				<img src="<?php echo sman1_asset( 'icons/frame5.svg' ); ?>" alt="" width="18" height="18">
				<span>Agenda</span>
			</a>
			<a href="<?php echo sman1_url( '/dokumen' ); ?>" class="ws-mobile-dock-item">
				<img src="<?php echo sman1_asset( 'icons/frame6.svg' ); ?>" alt="" width="18" height="18">
				<span>Dokumen</span>
			</a>
			<a href="<?php echo sman1_url( '/kontak' ); ?>" class="ws-mobile-dock-item">
				<i class="fa-solid fa-location-dot" style="color:var(--brand-primary); font-size:16px;" aria-hidden="true"></i>
				<span>Kontak</span>
			</a>
		</div>
	</div>
</section>

<!-- ========================================================================
     SECTION 2: SAMBUTAN KEPALA SEKOLAH & 2x2 BENTO STATS (4173:376)
     ======================================================================== -->
<section class="ws-intro-section">
	<div class="ws-container">
		<div class="ws-intro-grid">
			<div class="ws-sambutan-card reveal-up">
				<div class="ws-sambutan-top">
					<img src="<?php echo sman1_asset( 'img/kepala-sekolah.png' ); ?>" alt="Ahmad Hidayat Ali, M.Pd" class="ws-sambutan-photo">
					<div class="ws-sambutan-copy">
						<h2>Sambutan Kepala Sekolah &amp; Profil</h2>
						<p class="ws-sambutan-quote">&ldquo;Sekolah adalah ekosistem melatih nalar kritis, kolaborasi, dan integritas sejak berdiri tahun 1985. Portal ini membuka akses transparan terhadap seluruh agenda dan layanan.&rdquo;</p>
						<p class="ws-sambutan-author">Ahmad Hidayat Ali, M.Pd &middot; Kepala SMA Negeri 1 Namakota</p>
					</div>
				</div>

				<div class="ws-profile-subcards">
					<a href="<?php echo sman1_url( '/identitas' ); ?>" class="ws-subcard">
						<strong>Identitas Sekolah</strong>
						<span>NPSN 20219304 &middot; Negeri &middot; Kur. Merdeka</span>
					</a>
					<a href="<?php echo sman1_url( '/visi-misi' ); ?>" class="ws-subcard">
						<strong>Visi &amp; Misi</strong>
						<span>Unggul sains, berwawasan global &amp; berkarakter</span>
					</a>
					<a href="<?php echo sman1_url( '/struktur' ); ?>" class="ws-subcard">
						<strong>Struktur Organisasi</strong>
						<span>Kepsek &rarr; 4 Wakasek &rarr; Wali Kelas &amp; BK</span>
					</a>
				</div>
			</div>

			<div class="ws-stats-bento reveal-up">
				<div class="ws-stat-box ws-stat-box-primary">
					<span class="ws-stat-num">1.250</span>
					<span class="ws-stat-label">Siswa Aktif</span>
					<span class="ws-stat-sub">MIPA &middot; IPS &middot; Bahasa</span>
				</div>
				<div class="ws-stat-box">
					<span class="ws-stat-num">75</span>
					<span class="ws-stat-label">Guru &amp; Tendik</span>
					<span class="ws-stat-sub">92% bersertifikasi</span>
				</div>
				<div class="ws-stat-box">
					<span class="ws-stat-num">45</span>
					<span class="ws-stat-label">Rombel Belajar</span>
					<span class="ws-stat-sub">Kelas X, XI, XII</span>
				</div>
				<div class="ws-stat-box ws-stat-box-dark">
					<span class="ws-stat-num">A</span>
					<span class="ws-stat-label">Akreditasi Unggul</span>
					<span class="ws-stat-sub">BAN-SM &middot; Nilai 96</span>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- ========================================================================
     SECTION 3: DARK BAND — VIDEO PROFIL & PRESTASI SISWA (4173:413)
     ======================================================================== -->
<section class="ws-section ws-section-dark">
	<div class="ws-container">
		<div class="ws-video-prestasi-grid">
			<button type="button" class="ws-video-card reveal-up" data-open-video aria-label="Putar Video Profil SMA Negeri 1 Namakota">
				<img src="<?php echo sman1_asset( 'img/video-profil.png' ); ?>" alt="Cuplikan Video Profil Sekolah" class="ws-video-poster">
				<span class="ws-video-scrim" aria-hidden="true"></span>
				<span class="ws-play-trigger">
					<span class="ws-icon-slot"><img src="<?php echo sman1_asset( 'icons/frame7.svg' ); ?>" alt="" width="15" height="15"></span>
					<span>Putar Video Profil (04:18)</span>
				</span>
			</button>

			<div class="ws-prestasi-stack reveal-up">
				<h2 class="ws-section-title">Prestasi Siswa &amp; Budaya Unggul</h2>

				<a href="<?php echo sman1_url( '/prestasi' ); ?>" class="ws-prestasi-item">
					<span class="ws-icon-slot"><img src="<?php echo sman1_asset( 'icons/frame8.svg' ); ?>" alt="" width="19" height="19"></span>
					<span>
						<span class="ws-prestasi-meta">Juara 1 Nasional &middot; Ahmad Fauzi &middot; 2026</span>
						<span class="ws-prestasi-name">OSN Bidang Matematika</span>
					</span>
				</a>

				<a href="<?php echo sman1_url( '/prestasi' ); ?>" class="ws-prestasi-item">
					<span class="ws-icon-slot"><img src="<?php echo sman1_asset( 'icons/frame8.svg' ); ?>" alt="" width="19" height="19"></span>
					<span>
						<span class="ws-prestasi-meta">Juara 2 Provinsi &middot; Tim LCC SMAN 1 &middot; 2025</span>
						<span class="ws-prestasi-name">Lomba Cerdas Cermat Kebangsaan</span>
					</span>
				</a>

				<a href="<?php echo sman1_url( '/prestasi' ); ?>" class="ws-prestasi-item">
					<span class="ws-icon-slot"><img src="<?php echo sman1_asset( 'icons/frame8.svg' ); ?>" alt="" width="19" height="19"></span>
					<span>
						<span class="ws-prestasi-meta">Juara 1 Kota &middot; Tim Futsal Putra &middot; 2025</span>
						<span class="ws-prestasi-name">Kejuaraan Futsal Pelajar Antar SMA</span>
					</span>
				</a>
			</div>
		</div>
	</div>
</section>

<!-- ========================================================================
     SECTION 4: AGENDA & KALENDER AKADEMIK (4173:440)
     ======================================================================== -->
<section class="ws-section ws-section-ground">
	<div class="ws-container">
		<div class="ws-section-head reveal-up">
			<h2 class="ws-section-title">Agenda &amp; Kalender Akademik</h2>
			<div class="ws-filter-pills" data-filter-group="home-agenda-list">
				<button type="button" class="ws-pill-btn is-active" data-filter="all">Semua</button>
				<button type="button" class="ws-pill-btn" data-filter="kegiatan">Kegiatan</button>
				<button type="button" class="ws-pill-btn" data-filter="ujian">Ujian</button>
				<button type="button" class="ws-pill-btn" data-filter="libur">Libur</button>
				<button type="button" class="ws-pill-btn" data-filter="calendar-toggle">Mode Kalender</button>
			</div>
		</div>

		<div class="ws-agenda-layout">
			<div class="ws-agenda-list reveal-up" id="home-agenda-list">
				<a href="<?php echo sman1_url( '/agenda' ); ?>" class="ws-agenda-row" data-cat="kegiatan">
					<div class="ws-agenda-date">
						<span class="ws-agenda-day">13</span>
						<span class="ws-agenda-mon">JUL</span>
					</div>
					<div class="ws-agenda-info">
						<h3>Hari Pertama Masuk Sekolah TP 2026/2027</h3>
						<p>Kelas X, XI, XII</p>
					</div>
					<span class="ws-chip">Kegiatan</span>
				</a>

				<a href="<?php echo sman1_url( '/agenda' ); ?>" class="ws-agenda-row" data-cat="kegiatan">
					<div class="ws-agenda-date">
						<span class="ws-agenda-day">13&ndash;15</span>
						<span class="ws-agenda-mon">JUL</span>
					</div>
					<div class="ws-agenda-info">
						<h3>MPLS Peserta Didik Baru 2026</h3>
						<p>Kelas X</p>
					</div>
					<span class="ws-chip">Kegiatan</span>
				</a>

				<a href="<?php echo sman1_url( '/agenda' ); ?>" class="ws-agenda-row" data-cat="libur">
					<div class="ws-agenda-date is-holiday">
						<span class="ws-agenda-day">27</span>
						<span class="ws-agenda-mon">JUL</span>
					</div>
					<div class="ws-agenda-info">
						<h3>Libur Tahun Baru Islam 1448 H</h3>
						<p>Hari libur nasional</p>
					</div>
					<span class="ws-chip ws-chip-holiday">Libur</span>
				</a>

				<a href="<?php echo sman1_url( '/agenda' ); ?>" class="ws-agenda-row" data-cat="ujian">
					<div class="ws-agenda-date">
						<span class="ws-agenda-day">21&ndash;26</span>
						<span class="ws-agenda-mon">SEP</span>
					</div>
					<div class="ws-agenda-info">
						<h3>Penilaian Tengah Semester Ganjil</h3>
						<p>Ujian serentak</p>
					</div>
					<span class="ws-chip">Ujian</span>
				</a>
			</div>

			<!-- Juli 2026 Mini Calendar (4173:492) -->
			<div class="ws-calendar-card reveal-up" id="ws-home-calendar">
				<div class="ws-calendar-title">Juli 2026 &middot; Semester Ganjil</div>
				<div class="ws-cal-weekdays">
					<span class="ws-cal-weekday">Sn</span>
					<span class="ws-cal-weekday">Sl</span>
					<span class="ws-cal-weekday">Rb</span>
					<span class="ws-cal-weekday">Km</span>
					<span class="ws-cal-weekday">Jm</span>
					<span class="ws-cal-weekday">Sb</span>
					<span class="ws-cal-weekday">Mg</span>
				</div>
				<div class="ws-cal-grid">
					<span class="ws-cal-cell is-muted">29</span>
					<span class="ws-cal-cell is-muted">30</span>
					<?php
					$cal_notes = array(
						13 => '13 Jul 2026: Hari Pertama Masuk Sekolah & Pembukaan MPLS Kelas X.',
						14 => '14 Jul 2026: MPLS Hari ke-2 — Pengenalan Kurikulum Merdeka & Ekskul.',
						15 => '15 Jul 2026: MPLS Hari ke-3 — Pengukuhan Peserta Didik Baru.',
						20 => '20 Jul 2026: Rapat Pleno Awal Tahun Pelajaran (Guru & Staf).',
						27 => '27 Jul 2026: Libur Nasional Tahun Baru Islam 1448 H.',
					);
					for ( $d = 1; $d <= 31; $d++ ) :
						$cls = 'ws-cal-cell';
						if ( in_array( $d, array( 13, 14, 15, 20 ), true ) ) {
							$cls .= ' is-event';
						} elseif ( $d === 27 ) {
							$cls .= ' is-holiday';
						}
						$note_attr = isset( $cal_notes[ $d ] ) ? ' data-cal-note="' . esc_attr( $cal_notes[ $d ] ) . '" title="' . esc_attr( $cal_notes[ $d ] ) . '"' : '';
						?>
						<span class="<?php echo esc_attr( $cls ); ?>"<?php echo $note_attr; ?>><?php echo esc_html( $d ); ?></span>
					<?php endfor; ?>
					<span class="ws-cal-cell is-muted">1</span>
					<span class="ws-cal-cell is-muted">2</span>
				</div>
				<div class="ws-cal-note" id="ws-cal-note-text">Klik tanggal bertanda biru atau oranye untuk melihat detail jadwal Juli 2026.</div>
			</div>
		</div>
	</div>
</section>

<!-- ========================================================================
     SECTION 5: BERITA, FASILITAS & EKSTRAKURIKULER (4173:569)
     ======================================================================== -->
<section class="ws-section ws-section-surface">
	<div class="ws-container">
		<div class="ws-section-head reveal-up">
			<h2 class="ws-section-title">Berita, Fasilitas &amp; Ekstrakurikuler</h2>
			<a href="<?php echo sman1_url( '/ppdb' ); ?>" class="ws-btn ws-btn-primary">
				<span>Portal PPDB, Kelulusan, Alumni &amp; Kontak</span>
				<span class="ws-icon-slot"><img src="<?php echo sman1_asset( 'icons/frame3.svg' ); ?>" alt="" width="15" height="15"></span>
			</a>
		</div>

		<div class="ws-showcase-grid">
			<a href="<?php echo sman1_url( '/berita-detail/?b=program-pertukaran-pelajar' ); ?>" class="ws-lead-card reveal-up">
				<img src="<?php echo sman1_asset( 'img/berita-utama.png' ); ?>" alt="Program Pertukaran Pelajar SMAN 1 Namakota" class="ws-lead-card-img">
				<span class="ws-lead-card-meta">Artikel &middot; 1 September 2026</span>
				<h3>Program Pertukaran Pelajar Membuka Wawasan Global Siswa</h3>
			</a>

			<div class="ws-stack-cards reveal-up">
				<a href="<?php echo sman1_url( '/fasilitas' ); ?>" class="ws-side-card">
					<img src="<?php echo sman1_asset( 'img/perpustakaan.png' ); ?>" alt="Perpustakaan Pusat & Lab IPA" class="ws-side-card-img">
					<div>
						<h3>Perpustakaan Pusat &amp; Lab IPA</h3>
						<p>18.500+ buku &amp; 3 laboratorium sains berstandar aman</p>
					</div>
				</a>

				<a href="<?php echo sman1_url( '/fasilitas' ); ?>" class="ws-side-card">
					<img src="<?php echo sman1_asset( 'img/lab-komputer.png' ); ?>" alt="Lab Komputer Fiber & Sarana Olahraga" class="ws-side-card-img">
					<div>
						<h3>Lab Komputer Fiber &amp; Sarana Olahraga</h3>
						<p>120 PC Core i7, lapangan Basket, Futsal, Voli &amp; Musholla</p>
					</div>
				</a>

				<a href="<?php echo sman1_url( '/ekskul' ); ?>" class="ws-side-card">
					<img src="<?php echo sman1_asset( 'img/ekstrakurikuler.png' ); ?>" alt="7 Ekstrakurikuler Aktif" class="ws-side-card-img">
					<div>
						<h3>7 Ekstrakurikuler Aktif</h3>
						<p>Pramuka, PMR, KIR Robotika, Paskibra, Basket, Paduan Suara &amp; Rohis</p>
					</div>
				</a>
			</div>
		</div>
	</div>
</section>

<!-- ========================================================================
     SECTION 6: STAF PENGAJAR, TENDIK, 6 UNIT KERJA & TESTIMONI (4173:597)
     ======================================================================== -->
<section class="ws-section ws-section-ground">
	<div class="ws-container">
		<div class="ws-section-head reveal-up" style="margin-bottom:20px;">
			<h2 class="ws-section-title">Staf Pengajar, Tendik, 6 Unit Kerja &amp; Testimoni</h2>
		</div>

		<div class="ws-unit-pills reveal-up">
			<a href="<?php echo sman1_url( '/kurikulum' ); ?>" class="ws-unit-pill">Wakasek Kurikulum</a>
			<a href="<?php echo sman1_url( '/kesiswaan' ); ?>" class="ws-unit-pill">Wakasek Kesiswaan</a>
			<a href="<?php echo sman1_url( '/humas' ); ?>" class="ws-unit-pill">Wakasek Humas</a>
			<a href="<?php echo sman1_url( '/sarpras' ); ?>" class="ws-unit-pill">Wakasek Sarpras</a>
			<a href="<?php echo sman1_url( '/walikelas' ); ?>" class="ws-unit-pill">Wali Kelas X&ndash;XII</a>
			<a href="<?php echo sman1_url( '/bk' ); ?>" class="ws-unit-pill">Bimbingan Konseling</a>
		</div>

		<div class="ws-staff-row-4 reveal-up">
			<a href="<?php echo sman1_url( '/staf-pengajar' ); ?>" class="ws-staff-mini">
				<img src="<?php echo sman1_asset( 'img/guru-dian.png' ); ?>" alt="Dian Sulastri, M.Pd" class="ws-staff-avatar">
				<div>
					<h3>Dian Sulastri, M.Pd</h3>
					<span class="ws-staff-role">Seni Budaya &middot; Gol. III/D</span>
					<span class="ws-staff-nip">NIP 198203042009042001</span>
				</div>
			</a>

			<a href="<?php echo sman1_url( '/staf-pengajar' ); ?>" class="ws-staff-mini">
				<img src="<?php echo sman1_asset( 'img/guru-dinda.png' ); ?>" alt="Dinda Oktaviani, M.Pd" class="ws-staff-avatar">
				<div>
					<h3>Dinda Oktaviani, M.Pd</h3>
					<span class="ws-staff-role">Matematika &middot; Gol. III/B</span>
					<span class="ws-staff-nip">NIP 198305122010012003</span>
				</div>
			</a>

			<a href="<?php echo sman1_url( '/staf-pengajar' ); ?>" class="ws-staff-mini">
				<img src="<?php echo sman1_asset( 'img/kepala-sekolah.png' ); ?>" alt="Fadli Ramadhan, S.Pd" class="ws-staff-avatar">
				<div>
					<h3>Fadli Ramadhan, S.Pd</h3>
					<span class="ws-staff-role">Bahasa Inggris &middot; Gol. IV/A</span>
					<span class="ws-staff-nip">NIP 197808172005011002</span>
				</div>
			</a>

			<a href="<?php echo sman1_url( '/staf-tendik' ); ?>" class="ws-staff-mini">
				<img src="<?php echo sman1_asset( 'img/staf-rizky.png' ); ?>" alt="Rizky Hermawan" class="ws-staff-avatar">
				<div>
					<h3>Rizky Hermawan</h3>
					<span class="ws-staff-role">Operator (Tendik) &middot; Gol. II/D</span>
					<span class="ws-staff-nip">NIP 199509202020111004</span>
				</div>
			</a>
		</div>

		<div class="ws-testimonial-bar reveal-up">
			<p>&ldquo;Guru-guru SMAN 1 sangat suportif dan membentuk karakter saya hingga diterima di Ilmu Komputer UI.&rdquo; &mdash; Ari Kusumawardhani, Alumni 2023</p>
			<span class="ws-rating-badge">&#9733;&#9733;&#9733;&#9733;&#9733; 4.9 / 5</span>
		</div>
	</div>
</section>

<?php
get_footer();
