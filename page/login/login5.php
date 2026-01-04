<?php include "../../components/header.php"; ?>

<section>
    <div class="container-fluid h-custom">
        <div class="row d-flex justify-content-center align-items-center mt-5 pb-5">

            <div class="col-md-9 col-lg-6 col-xl-5">
                <img src="https://mdbcdn.b-cdn.net/img/Photos/new-templates/bootstrap-login-form/draw2.webp"
                    class="img-fluid" alt="Sample image">
            </div>

            <div class="col-md-8 col-lg-6 col-xl-4 offset-xl-1">
                <form method="post" action="afterLogin5.php">

                    <h3 class="text-center mb-5 jump-title">
                        식별 인증 동시 (Hash And 개행)
                    </h3>

                    <div class="form-outline mb-4">
                        <input type="text" name="id" class="form-control form-control-lg" placeholder="ID">
                        <label class="form-label">아이디</label>
                    </div>

                    <div class="form-outline mb-3">
                        <input type="password" name="password" class="form-control form-control-lg"
                            placeholder="Password">
                        <label class="form-label">비밀번호</label>
                    </div>

                    <div class="d-flex justify-content-between align-items-center">
                        <div class="form-check mb-0">
                            <input class="form-check-input me-2" type="checkbox">
                            <label class="form-check-label">자동로그인</label>
                        </div>
                        <a href="#" class="text-body">비밀번호를 잊으셨나요?</a>
                    </div>

                    <div class="text-center text-lg-start mt-4 pt-2">
                        <button type="submit" class="btn btn-primary btn-lg px-5">로그인</button>
                        <p class="small fw-bold mt-2 pt-1 mb-0">
                            아직 회원이 아니신가요?
                            <a href="../register/register_hash.php" class="link-danger">회원가입</a>
                        </p>
                    </div>

                </form>
            </div>
        </div>
    </div>
</section>

<?php include "../../components/footer.php"; ?>