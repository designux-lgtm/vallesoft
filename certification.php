<?php include 'includes/header.php'; ?>

<?php
$certificates = [
    [
        'img'   => 'certificate-1.jpg',
        'label' => 'Certification of Incorporation:',
        'title' => 'CIN : U72900DL2003PTC122622',
        'desc'  => 'Incorporated : 14,October,2003',
        'modal' => 'Certification of Incorporation',
        'anim'  => 'scroll-left',
    ],
    [
        'img'   => 'certificate-2.jpg',
        'label' => 'Certificate of Permanent Account Number:',
        'title' => 'PAN: AABCV7890F',
        'desc'  => 'Incorporated : 14,October,2003',
        'modal' => 'Certificate of Permanent Account Number',
        'anim'  => '',
    ],
    [
        'img'   => 'certificate-3.jpg',
        'label' => '',
        'title' => 'UAM N.o: DL08E0010812',
        'desc'  => '',
        'modal' => 'Udyog Aadhaar Registration',
        'anim'  => 'scroll-right',
    ],
    [
        'img'   => 'certificate-6.jpg',
        'label' => 'Certificate of GST',
        'title' => 'GSTIN : 07AABCV7890F1Z0',
        'desc'  => 'Incorporated : 26,June,2017',
        'modal' => 'Certificate of GST',
        'anim'  => 'scroll-left',
    ],
    [
        'img'   => 'certificate-4.jpg',
        'label' => 'Certificate of NSIC',
        'title' => 'UAM: DL08E0010812',
        'desc'  => 'No. : NSIC/GP/NTO/2019/0036756',
        'modal' => 'Certificate of NSIC',
        'anim'  => '',
    ],
    [
        'img'   => 'certificate-5.jpg',
        'label' => 'Certificate of Government Purchase Enlistment',
        'title' => 'Valid from : 10,May,2019<br>Valid up to : 09,May,2021',
        'desc'  => 'Monetary Limit : 57 Lakhs.',
        'modal' => 'Certificate of Government Purchase Enlistment',
        'anim'  => 'scroll-right',
    ],
    [
        'img'   => 'ISO-IEC-27001-2013-VS-Design.png',
        'label' => '',
        'title' => 'ISO 27001:2013',
        'desc'  => 'Certificate Number: 2023022157',
        'modal' => 'ISO 27001:2013 - Certificate of Registration',
        'anim'  => 'scroll-left',
    ],
    [
        'img'   => 'ISO-9001-2015-VS-Design.png',
        'label' => '',
        'title' => 'ISO 9001:2015',
        'desc'  => 'Certificate Number: 2023022155',
        'modal' => 'ISO 9001:2015 - Certificate of Registration',
        'anim'  => '',
    ],
];
?>

<div class="min-h-screen flex flex-col bg-background">

    <div class="mb-5 relative overflow-hidden isolate bg-secondary text-secondary-foreground">
        <div class="relative z-10">
            <img class="w-100" src="assets/images/Certification.jpg" alt="Certifications">
        </div>
    </div>

    <style>
        /* ====== MODAL FIX: navbar ke upar + center ====== */
        .modal            { z-index: 200000 !important; }
        .modal-backdrop   { z-index: 199999 !important; }

        .cert-modal .modal-dialog { margin: 1rem auto; }
        .cert-modal .modal-content { border-radius: 14px; overflow: hidden; }
        .cert-modal .modal-body { padding: 0; text-align: center; background: #f5f5f5; }
        /* .cert-modal .modal-body img {
            width: 100%;
            height: auto;
            max-height: 80vh;
            object-fit: contain;
            display: block;
        } */

        /* Mobile */
        @media (max-width: 575.98px) {
            .cert-modal .modal-dialog { margin: .75rem; max-width: calc(100% - 1.5rem); }
            .cert-modal .modal-title  { font-size: 14px; }
            /* .cert-modal .modal-body img { max-height: 70vh; } */
        }
        /* Tablet */
        @media (min-width: 576px) and (max-width: 991.98px) {
            .cert-modal .modal-dialog { max-width: 90%; }
        }
        /* Desktop */
        @media (min-width: 992px) {
            .cert-modal .modal-dialog { max-width: 850px; }
        }
    </style>

    <section class="mb-5">
        <div class="post-section max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 auto-rows-[220px] gap-5">
                <?php foreach ($certificates as $i => $c): ?>
                <a class="min-h-[220px]" href="javascript:void(0)" role="button"
                   data-bs-toggle="modal" data-bs-target="#certModal<?= $i ?>">
                    <div class="scroll-animation <?= $c['anim'] ?> relative h-full overflow-hidden rounded-2xl group cursor-pointer bg-secondary">
                        <img src="assets/images/<?= $c['img'] ?>" alt="<?= htmlspecialchars($c['modal']) ?>" loading="lazy"
                             class="absolute inset-0 w-full h-full object-cover transition-transform duration-[1200ms] ease-[cubic-bezier(.2,.8,.2,1)] group-hover:scale-110">
                        <div aria-hidden="true" class="absolute inset-0 bg-gradient-to-t from-secondary via-secondary/70 to-transparent"></div>
                        <div aria-hidden="true" class="absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-500"
                             style="background: radial-gradient(80% 60% at 100% 0%, rgba(255, 171, 26, 0.35), transparent 65%);"></div>

                        <div class="absolute top-4 left-4 z-10">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-semibold tracking-wider uppercase bg-white/10 text-white border border-white/15 backdrop-blur-md">Certificate</span>
                        </div>

                        <span class="absolute top-4 right-4 z-10 w-10 h-10 rounded-full bg-white/10 border border-white/15 backdrop-blur-md flex items-center justify-center text-white opacity-0 group-hover:opacity-100 group-hover:bg-primary group-hover:border-primary group-hover:text-primary-foreground translate-y-2 group-hover:translate-y-0 transition-all duration-300">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                 stroke-linecap="round" stroke-linejoin="round" class="w-4 h-4">
                                <path d="M7 7h10v10"></path>
                                <path d="M7 17 17 7"></path>
                            </svg>
                        </span>

                        <div class="relative h-full flex flex-col justify-end p-6 z-10">
                            <p class="text-white/60 text-xs uppercase mb-2"><?= $c['label'] ?></p>
                            <p class="font-display font-semibold text-white mb-2 leading-tight"><?= $c['title'] ?></p>
                            <p class="text-white/75 text-sm leading-relaxed max-h-0 group-hover:max-h-32 overflow-hidden transition-all duration-500 ease-out"><?= $c['desc'] ?></p>
                        </div>
                    </div>
                </a>
                <?php endforeach; ?>
            </div>

            <!-- Modals -->
            <?php foreach ($certificates as $i => $c): ?>
            <div class="modal fade cert-modal" id="certModal<?= $i ?>" tabindex="-1"
                 aria-labelledby="certModalLabel<?= $i ?>" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h6 class="modal-title fw-bold" id="certModalLabel<?= $i ?>"><?= htmlspecialchars($c['modal']) ?></h6>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <img src="assets/images/<?= $c['img'] ?>" alt="<?= htmlspecialchars($c['modal']) ?>">
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>

        </div>
    </section>
</div>

<script>
    // Modals ko <body> mein shift karo, taaki navbar/parent stacking context unhe na dabaye
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.cert-modal').forEach(function (modal) {
            document.body.appendChild(modal);
        });
    });
</script>

<?php include 'includes/footer.php'; ?>