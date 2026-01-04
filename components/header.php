<?php
// 세션이 시작되지 않았다면 시작 (로그인 정보 확인용)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 로그인 세션 확인 
// (로그인 처리 페이지에서 저장한 세션 변수명이 'id'인지 'userid'인지 확인 필요. 여기선 둘 다 체크)
$user_id = $_SESSION['id'] ?? $_SESSION['userid'] ?? null;
?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure Company - 실습페이지</title>
    <link rel="stylesheet" href="/node_modules/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="/css/common.css?v=1.1">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body class="pt-5 mt-4">

    <nav class="navbar navbar-expand-lg navbar-light bg-white fixed-top shadow-sm py-3">
        <div class="container">
            <a class="navbar-brand fw-bold fs-3 text-primary" href="/index.php">
                Secure Company
            </a>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto gap-lg-3 fs-5">
                    <li class="nav-item">
                        <a class="nav-link px-3" href="/page/index.php">홈</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3" href="/page/intro/intro.php">기업 소개</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3" href="/page/board.php">업무 게시판</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3" href="/page/contact.php">문의하기</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3" href="/page/chat.php">실시간 상담</a>
                    </li>

                    <?php if ($user_id): ?>
                        <!-- 로그인 상태일 때 -->
                        <li class="nav-item">
                            <span class="nav-link px-3 fw-bold text-primary">
                                <a class="text-decoration-none" href="/page/userInfo/mypage.php">
                                    <?php echo htmlspecialchars($user_id); ?>님
                                </a>
                            </span>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link px-3" href="/page/login/logout.php">로그아웃</a>
                        </li>
                    <?php else: ?>
                        <!-- 비로그인 상태일 때 -->
                        <li class="nav-item">
                            <a class="nav-link px-3" href="/page/login/login.php">로그인</a>
                        </li>
                    <?php endif; ?>
                </ul>

                <div class="d-flex align-items-center mt-3 mt-lg-0">
                    <select class="form-select form-select-sm w-auto border-secondary-subtle"
                        onchange="location.href='?lang='+this.value">
                        <option value="ko" selected>한국어</option>
                        <option value="en">English</option>
                    </select>
                </div>
            </div>
        </div>
    </nav>

    <script src="../node_modules/bootstrap/dist/js/bootstrap.bundle.min.js"></script>