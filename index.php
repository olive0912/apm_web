<?php include "./Components/header.php"; ?>

<section class="min-vh-100 d-flex align-items-center bg-light bg-gradient py-5">
    <div class="container">
        <div class="row align-items-center g-5">

            <div class="col-lg-6 text-center text-lg-start">
                <h1 class="display-4 fw-bold text-dark mb-4">
                    보안 전문가와 함께<br>
                    <span class="text-primary d-block mt-2">미래를 만듭니다.</span>
                </h1>
                <p class="lead text-secondary mb-5">
                    Secure Company는 최첨단 보안 솔루션부터 인프라 구축까지,<br class="d-none d-md-block">
                    당신의 비즈니스를 완벽하게 보호하기 위해 전문가들이 함께합니다.
                </p>
                <div class="d-grid d-sm-flex gap-3 justify-content-center justify-content-lg-start">
                    <a href="contact.php" class="btn btn-primary btn-lg px-5 py-3 fw-bold shadow">상담 신청하기</a>
                    <a href="intro.php" class="btn btn-outline-primary btn-lg px-5 py-3 fw-bold">더 알아보기</a>
                </div>
            </div>

            <div class="col-lg-6 text-center">
                <img src="./assets/Images/main.png" alt="Main Image" class="img-fluid rounded-5 shadow-lg hover-zoom">
            </div>

        </div>

        <div class="row mt-5 pt-5 text-center g-4 justify-content-center">
            <?php
            $stats = [
                ['val' => '1,200+', 'tit' => '실습 완료'],
                ['val' => '98%', 'tit' => '보안 만족도'],
                ['val' => '15년+', 'tit' => '업계 경력'],
                ['val' => '24/7', 'tit' => '기술 지원']
            ];

            foreach ($stats as $stat): ?>
                <div class="col-6 col-md-3">
                    <div class="h2 fw-bold text-primary mb-1"><?= $stat['val'] ?></div>
                    <div class="text-muted fw-bold"><?= $stat['tit'] ?></div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php include "./Components/footer.php"; ?>