<?= view('frontend/layout/header', ['title' => $title, 'company' => $company]) ?>

<!-- Page Header -->
<section style="background:linear-gradient(135deg,#0a2342,#1565C0); padding:80px 0;">
    <div class="container text-center text-white">
        <span class="badge mb-3 px-3 py-2" style="background:rgba(41,182,246,.2);color:#29B6F6;">Profil Perusahaan</span>
        <h1 class="fw-bold">Tentang Kami</h1>
        <p class="opacity-75">Mengenal lebih dekat PT Paragon Technology and Innovation</p>
    </div>
</section>

<!-- About Content -->
<section class="py-5">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="badge-blue mb-2 d-inline-block">Sejak 1985</span>
                <h2 class="section-title text-start"><?= esc($company['name'] ?? '') ?></h2>
                <p class="fw-semibold mb-3" style="color:#1565C0;"><?= esc($company['tagline'] ?? '') ?></p>
                <p class="text-muted lh-lg"><?= nl2br(esc($company['description'] ?? '')) ?></p>
                <div class="row mt-4 g-3">
                    <div class="col-6">
                        <div class="p-3 rounded-3 text-center" style="background:#E3F2FD;border-left:4px solid #1565C0;">
                            <h4 class="fw-bold mb-0" style="color:#1565C0;">1985</h4>
                            <small class="text-muted fw-semibold">Tahun Berdiri</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 rounded-3 text-center" style="background:#E3F2FD;border-left:4px solid #1565C0;">
                            <h4 class="fw-bold mb-0" style="color:#1565C0;">Jakarta</h4>
                            <small class="text-muted fw-semibold">Kantor Pusat</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 rounded-3 text-center" style="background:#E3F2FD;border-left:4px solid #1565C0;">
                            <h4 class="fw-bold mb-0" style="color:#1565C0;">12.000+</h4>
                            <small class="text-muted fw-semibold">Karyawan</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 rounded-3 text-center" style="background:#E3F2FD;border-left:4px solid #1565C0;">
                            <h4 class="fw-bold mb-0" style="color:#1565C0;">25+</h4>
                            <small class="text-muted fw-semibold">Negara Ekspor</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="rounded-4 overflow-hidden d-flex align-items-center justify-content-center" style="background:linear-gradient(135deg,#0a2342,#1565C0,#42A5F5); height:420px;">
                    <?php if (!empty($company['hero_image']) && file_exists(FCPATH . 'uploads/' . $company['hero_image'])): ?>
                        <img src="<?= base_url('uploads/' . $company['hero_image']) ?>" class="w-100 h-100" style="object-fit:cover;" alt="Paragon">
                    <?php else: ?>
                        <div class="text-center text-white p-4">
                            <?php if (!empty($company['logo'])): ?>
                                <img src="<?= base_url('uploads/' . $company['logo']) ?>" style="max-width:180px;filter:drop-shadow(0 10px 30px rgba(0,0,0,.3));" alt="Logo">
                            <?php else: ?>
                                <i class="fas fa-building fa-5x mb-3 opacity-50"></i>
                            <?php endif; ?>
                            <h4 class="mt-3 fw-bold">PT Paragon Technology<br>and Innovation</h4>
                            <p class="opacity-75 small">Purposeful Beauty Tech Company</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Sejarah Timeline -->
<section class="py-5 bg-soft-blue">
    <div class="container">
        <div class="text-center mb-5">
            <span class="badge-blue mb-2 d-inline-block">Perjalanan Kami</span>
            <h2 class="section-title">Sejarah Paragon</h2>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="timeline">
                    <?php
                    $milestones = [
                        ['year'=>'1985','event'=>'Didirikan oleh Nurhayati Subakat dengan nama PT Pusaka Tradisi Ibu di Jakarta.'],
                        ['year'=>'1995','event'=>'Meluncurkan brand Wardah — kosmetik halal pertama di Indonesia yang menjadi pionir industri.'],
                        ['year'=>'2010','event'=>'Berganti nama menjadi PT Paragon Technology and Innovation, memperluas visi ke inovasi teknologi kecantikan.'],
                        ['year'=>'2015','event'=>'Meluncurkan Make Over (premium) dan Emina (remaja), memperluas portofolio brand.'],
                        ['year'=>'2020','event'=>'Meluncurkan Kahf — brand perawatan pria halal pertama dari Paragon.'],
                        ['year'=>'2023','event'=>'Meraih 3 penghargaan LPPOM MUI Halal Award dan WIPO National Award for Enterprise.'],
                        ['year'=>'2025','event'=>'Merayakan 40 tahun dengan BST 2026, menegaskan posisi sebagai purposeful beauty tech company global.'],
                    ];
                    foreach ($milestones as $i => $m):
                    ?>
                    <div class="d-flex gap-4 mb-4">
                        <div class="text-center flex-shrink-0" style="width:80px;">
                            <div class="rounded-circle d-flex align-items-center justify-content-center mx-auto" style="width:48px;height:48px;background:linear-gradient(135deg,#1565C0,#42A5F5);">
                                <span class="text-white fw-bold small"><?= $m['year'] ?></span>
                            </div>
                            <?php if ($i < count($milestones)-1): ?>
                            <div style="width:2px;height:40px;background:linear-gradient(#1565C0,#42A5F5);margin:4px auto;"></div>
                            <?php endif; ?>
                        </div>
                        <div class="card p-3 flex-grow-1 mb-0">
                            <p class="mb-0 text-muted small"><?= esc($m['event']) ?></p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Vision & Mission -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <span class="badge-blue mb-2 d-inline-block">Arah Perusahaan</span>
            <h2 class="section-title">Visi & Misi</h2>
        </div>
        <div class="row g-4">
            <div class="col-md-6">
                <div class="card h-100 p-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="icon-circle me-3">
                            <i class="fas fa-eye text-white"></i>
                        </div>
                        <h4 class="mb-0 fw-bold">Visi</h4>
                    </div>
                    <p class="text-muted lh-lg"><?= nl2br(esc($company['vision'] ?? '')) ?></p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card h-100 p-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="icon-circle me-3">
                            <i class="fas fa-bullseye text-white"></i>
                        </div>
                        <h4 class="mb-0 fw-bold">Misi</h4>
                    </div>
                    <p class="text-muted lh-lg"><?= nl2br(esc($company['mission'] ?? '')) ?></p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Values -->
<section class="py-5 bg-soft-blue">
    <div class="container">
        <div class="text-center mb-5">
            <span class="badge-blue mb-2 d-inline-block">Nilai Kami</span>
            <h2 class="section-title">Nilai-Nilai Paragon</h2>
        </div>
        <div class="row g-4 text-center">
            <div class="col-md-3 col-6">
                <div class="card p-4 h-100">
                    <div class="icon-circle mx-auto mb-3"><i class="fas fa-lightbulb text-white"></i></div>
                    <h6 class="fw-bold">Inovasi</h6>
                    <p class="text-muted small mb-0">Terus berinovasi dalam sains dan teknologi kecantikan</p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="card p-4 h-100">
                    <div class="icon-circle mx-auto mb-3"><i class="fas fa-mosque text-white"></i></div>
                    <h6 class="fw-bold">Halal</h6>
                    <p class="text-muted small mb-0">Komitmen pada standar halal tertinggi bersertifikat MUI</p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="card p-4 h-100">
                    <div class="icon-circle mx-auto mb-3"><i class="fas fa-leaf text-white"></i></div>
                    <h6 class="fw-bold">Keberlanjutan</h6>
                    <p class="text-muted small mb-0">Praktik bisnis ramah lingkungan dan berkelanjutan</p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="card p-4 h-100">
                    <div class="icon-circle mx-auto mb-3"><i class="fas fa-users text-white"></i></div>
                    <h6 class="fw-bold">Pemberdayaan</h6>
                    <p class="text-muted small mb-0">Memberdayakan perempuan dan masyarakat Indonesia</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Penghargaan -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <span class="badge-blue mb-2 d-inline-block">Pencapaian</span>
            <h2 class="section-title">Penghargaan & Sertifikasi</h2>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card p-4 text-center h-100">
                    <i class="fas fa-trophy fa-3x mb-3" style="color:#1565C0;"></i>
                    <h6 class="fw-bold">LPPOM MUI Halal Award 2023</h6>
                    <p class="text-muted small">Favourite Halal Brand, Longlife Achievement & Best Social Contribution on Halal Ecosystem</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-4 text-center h-100">
                    <i class="fas fa-certificate fa-3x mb-3" style="color:#1565C0;"></i>
                    <h6 class="fw-bold">WIPO National Award for Enterprise</h6>
                    <p class="text-muted small">Penghargaan atas kontribusi pengembangan kekayaan intelektual menggunakan sistem halal terintegrasi</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-4 text-center h-100">
                    <i class="fas fa-shield-alt fa-3x mb-3" style="color:#1565C0;"></i>
                    <h6 class="fw-bold">Sertifikasi GMP & HAS</h6>
                    <p class="text-muted small">Good Manufacturing Practice dan Halal Assurance System — standar produksi kosmetik internasional tertinggi</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?= view('frontend/layout/footer', ['company' => $company]) ?>
