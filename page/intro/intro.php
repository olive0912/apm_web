<?php
include "../../components/header.php";

// 연혁
$history = [
    ["year" => "2024", "event" => "AI 기반 위협 탐지 시스템 특허 출원"],
    ["year" => "2023", "event" => "글로벌 보안 관제 센터(SOC) 오픈"],
    ["year" => "2022", "event" => "정보보호관리체계(ISMS-P) 인증 획득"],
    ["year" => "2021", "event" => "화이트해커 그룹 'APM Shield' 창설"],
    ["year" => "2020", "event" => "APM Security 설립"]
];

// 핵심 가치 데이터
$values = [
    ["title" => "기밀성 (Confidentiality)", "desc" => "고객의 소중한 데이터를 외부의 위협으로부터 완벽하게 보호합니다."],
    ["title" => "무결성 (Integrity)", "desc" => "데이터의 위변조를 방지하고 신뢰할 수 있는 정보를 제공합니다."],
    ["title" => "가용성 (Availability)", "desc" => "어떤 공격 상황에서도 서비스가 중단되지 않도록 연속성을 보장합니다."]
];
?>

<style>
    /* 히어로 섹션 이미지 오버레이 효과 */
    .hero-section {
        position: relative;
        background-image: url('https://images.unsplash.com/photo-1550751827-4bd374c3f58b?q=80&w=2070&auto=format&fit=crop');
        /* 사이버 보안 이미지 */
        background-size: cover;
        background-position: center;
        height: 500px;
        border-radius: 1rem;
        overflow: hidden;
    }

    .hero-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(to bottom, rgba(0, 0, 0, 0.1), rgba(0, 0, 0, 0.8));
    }

    /* 카드 호버 효과 */
    .value-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .value-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 1rem 3rem rgba(0, 0, 0, 0.175) !important;
    }

    /* 타임라인 스타일 */
    .timeline-item {
        position: relative;
        margin-bottom: 3rem;
    }

    /* 타임라인 중앙 선 (데스크탑) */
    @media (min-width: 768px) {
        .timeline-line::before {
            content: '';
            position: absolute;
            left: 50%;
            top: 0;
            bottom: 0;
            width: 2px;
            background-color: #0d6efd;
            /* Primary Color */
            transform: translateX(-50%);
        }
    }

    .timeline-dot {
        width: 16px;
        height: 16px;
        background-color: #0d6efd;
        border-radius: 50%;
        position: absolute;
        left: 50%;
        top: 50%;
        transform: translate(-50%, -50%);
        z-index: 1;
        display: none;
        /* 모바일 숨김 */
    }

    @media (min-width: 768px) {
        .timeline-dot {
            display: block;
        }
    }
</style>

<div class="container py-5">

    <!-- 1. 히어로 섹션 -->
    <div class="hero-section mb-5 shadow-lg">
        <div class="hero-overlay"></div>
        <div class="position-absolute bottom-0 start-0 p-4 p-md-5 text-white">
            <h1 class="display-4 fw-bold mb-3">APM Security</h1>
            <p class="fs-4 fw-light">
                보이지 않는 위협까지 차단하는<br>
                당신의 디지털 요새
            </p>
        </div>
    </div>

    <!-- 2. 회사 소개 -->
    <div class="row justify-content-center mb-5 py-5">
        <div class="col-lg-8 text-center">
            <h2 class="fw-bold mb-4 text-dark">Who We Are</h2>
            <div class="lead text-secondary lh-lg">
                <p class="mb-4">
                    APM Security는 2020년 설립된 <strong>정보 보안 전문 기업</strong>으로,
                    웹 애플리케이션 보안부터 데이터베이스 암호화, 클라우드 보안에 이르기까지
                    통합 보안 솔루션을 제공합니다.
                </p>
                <p>
                    우리는 매일 새롭게 등장하는 사이버 위협에 대응하기 위해
                    <strong>AI 기반의 위협 탐지 기술</strong>을 자체 개발하였으며,
                    국내외 주요 금융기관과 공공기관의 보안 파트너로서
                    안전한 디지털 세상을 만들어가는 데 앞장서고 있습니다.
                </p>
            </div>
        </div>
    </div>

    <!-- 3. 핵심 가치 (CIA Triad) -->
    <div class="row g-4 mb-5 py-5">
        <?php foreach ($values as $val): ?>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm value-card text-center p-4">
                    <div class="card-body">
                        <h3 class="card-title fw-bold text-primary mb-3">
                            <?= $val['title'] ?>
                        </h3>
                        <p class="card-text text-muted fs-5">
                            <?= $val['desc'] ?>
                        </p>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- 4. 비전 -->
    <div class="text-center mb-5 py-5 bg-light rounded-4 p-5">
        <h2 class="fw-bold mb-4 text-dark">Our Vision</h2>
        <figure class="text-center">
            <blockquote class="blockquote">
                <p class="fs-3 fw-light fst-italic text-secondary">
                    "모든 데이터가 안전하게 흐르는 세상,<br>
                    그 중심에 APM Security가 있습니다."
                </p>
            </blockquote>
        </figure>
    </div>

    <!-- 5. 회사 연혁 -->
    <div class="mb-5 py-5 position-relative timeline-line">
        <h2 class="fw-bold mb-5 text-center text-dark">History</h2>

        <?php foreach ($history as $index => $item): ?>
            <!-- 짝수/홀수 인덱스에 따라 좌우 배치 변경 (데스크탑) -->
            <div class="row timeline-item align-items-center <?= $index % 2 === 0 ? '' : 'flex-md-row-reverse' ?>">

                <!-- 내용 박스 -->
                <div class="col-md-5 <?= $index % 2 === 0 ? 'text-md-end' : 'text-md-start' ?> text-center">
                    <div class="bg-white p-4 rounded-3 shadow-sm border border-light value-card d-inline-block w-100">
                        <h4 class="fw-bold text-primary mb-2"><?= $item['year'] ?></h4>
                        <p class="mb-0 fw-bold text-dark"><?= $item['event'] ?></p>
                    </div>
                </div>

                <!-- 중앙 점 (모바일 제외) -->
                <div class="col-md-2 position-relative" style="height: 20px;">
                    <div class="timeline-dot"></div>
                </div>

                <!-- 빈 공간 -->
                <div class="col-md-5"></div>
            </div>
        <?php endforeach; ?>
    </div>

</div>

<?php
include "../../components/footer.php";
?>