<?php
$company_name = "Secure Company";
$current_year = date("Y");
?>

<footer class="bg-dark text-white-50 py-5 mt-5">
    <div class="container">
        <div class="row">

            <!-- 회사 소개 -->
            <div class="col-md-3 mb-4">
                <h5 class="fw-bold mb-4 text-white"><?php echo $company_name; ?></h5>
                <p class="small">
                    안전한 웹 환경을 위해 보안 취약점을 연구하고 실습하는 공간입니다.<br>
                    <span class="opacity-75">(본 페이지는 교육용 해킹 실습장입니다.)</span>
                </p>
            </div>

            <!-- 빠른 링크 -->
            <div class="col-md-3 mb-4">
                <h5 class="fw-bold mb-4 text-white">빠른 링크</h5>
                <ul class="list-unstyled">
                    <li class="mb-2">
                        <a href="/index.php" class="link-light text-decoration-none opacity-75">홈</a>
                    </li>
                    <li class="mb-2">
                        <a href="/intro.php" class="link-light text-decoration-none opacity-75">기업 소개</a>
                    </li>
                    <li class="mb-2">
                        <a href="/board.php" class="link-light text-decoration-none opacity-75">업무 게시판</a>
                    </li>
                    <li class="mb-2">
                        <a href="/contact.php" class="link-light text-decoration-none opacity-75">문의하기</a>
                    </li>
                    <li class="mb-2">
                        <a href="/chat.php" class="link-light text-decoration-none opacity-75">실시간 상담</a>
                    </li>
                </ul>
            </div>

            <!-- 연락처 -->
            <div class="col-md-3 mb-4">
                <h5 class="fw-bold mb-4 text-white">연락처</h5>
                <ul class="list-unstyled small">
                    <li class="mb-2">해킹 실습 연구소</li>
                    <li class="mb-2 text-nowrap">전화: 02-1234-5678</li>
                    <li class="mb-2">이메일: admin@hackable.web</li>
                </ul>
            </div>

            <!-- 소셜 -->
            <div class="col-md-3 mb-4">
                <h5 class="fw-bold mb-4 text-white">소셜 미디어</h5>
                <div class="d-flex flex-column gap-2">
                    <a href="https://velog.io/@olive0912/posts" target="_blank"
                        class="link-light text-decoration-none opacity-75">
                        <i class="fa-solid fa-blog me-2"></i>Velog
                    </a>

                    <div class="d-flex gap-3 mt-2">
                        <a href="#" class="link-light opacity-75">
                            <i class="fab fa-facebook fs-5"></i>
                        </a>
                        <a href="#" class="link-light opacity-75">
                            <i class="fab fa-instagram fs-5"></i>
                        </a>
                        <a href="#" class="link-light opacity-75">
                            <i class="fab fa-twitter fs-5"></i>
                        </a>
                    </div>
                </div>
            </div>

        </div>

        <div class="border-top border-secondary mt-4 pt-4 text-center small">
            <p class="mb-0">
                &copy; <?php echo $current_year; ?> <?php echo $company_name; ?>. All rights reserved.
            </p>
        </div>
    </div>
</footer>


<script src="/node_modules/bootstrap/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>