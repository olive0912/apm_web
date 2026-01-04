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
                        <a class="nav-link px-3" href="/index.php">홈</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3" href="/intro.php">기업 소개</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3" href="/board.php">업무 게시판</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3" href="/contact.php">문의하기</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3" href="/chat.php">실시간 상담</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3" href="/login/login.php">로그인</a>
                    </li>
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