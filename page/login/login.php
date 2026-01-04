<?php
include "../../components/header.php";
?>

<div class="container mt-5 pt-3 py-5">
    <h1 class="text-center my-5 fw-bold">
        로그인 로직 5종
    </h1>

    <div class="d-flex justify-content-center">
        <!-- ul/li 구조 대신 div/a 구조로 변경하여 박스 전체 클릭 가능 -->
        <div class="list-group w-50 text-center shadow-sm">

            <a href="login1.php"
                class="list-group-item list-group-item-action py-3 login-menu-item text-decoration-none text-dark">
                식별 인증 동시
            </a>

            <a href="login2.php"
                class="list-group-item list-group-item-action py-3 login-menu-item text-decoration-none text-dark">
                식별 인증 분리
            </a>

            <a href="login3.php"
                class="list-group-item list-group-item-action py-3 login-menu-item text-decoration-none text-dark">
                식별 인증 동시 (with Hash)
            </a>

            <a href="login4.php"
                class="list-group-item list-group-item-action py-3 login-menu-item text-decoration-none text-dark">
                식별 인증 분리 (with Hash)
            </a>

            <a href="login5.php"
                class="list-group-item list-group-item-action py-3 login-menu-item text-decoration-none text-dark">
                식별 인증 동시 (with Hash And 개행)
            </a>

        </div>
    </div>
</div>

<?php
include "../components/footer.php";
?>