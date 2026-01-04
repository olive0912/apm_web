<?php include '../../components/header.php'; ?>

<!-- 너비 반응형으로 살짝 넓힘 -->
<div class="container p-5 rounded border border-primary mt-5" style="max-width: 500px;">
    <div class="mb-4 text-center">
        <h3 class="fw-bold text-primary jump-title">Hash 회원가입</h3>
        <p class="text-muted">환영합니다. 회원가입을 진행해주세요!</p>
    </div>

    <form class="row g-3" method="post" action="afterRegister_hash.php">
        <!-- 아이디 입력 -->
        <div class="col-12">
            <label for="id" class="form-label fw-bold">아이디 (ID)</label>
            <input type="text" name="id" class="form-control" id="id" placeholder="아이디를 입력하세요" required>
        </div>

        <!-- 비밀번호 입력 -->
        <div class="col-12">
            <label for="password" class="form-label fw-bold">비밀번호 (Password)</label>
            <input type="password" class="form-control" name="password" id="password" placeholder="비밀번호를 입력하세요"
                required>
        </div>

        <!-- 이름 입력 -->
        <div class="col-12">
            <label for="name" class="form-label fw-bold">이름 (Name)</label>
            <input type="text" class="form-control" name="name" id="name" placeholder="홍길동" required>
        </div>

        <!-- 전화번호 입력 -->
        <div class="col-12">
            <label for="phone" class="form-label fw-bold">전화번호 (Phone)</label>
            <input type="tel" class="form-control" name="phone" id="phone" placeholder="010-1234-5678">
        </div>

        <!-- 버튼 영역 -->
        <div class="col-12 mt-4 d-grid">
            <button type="submit" class="btn btn-primary btn-lg">회원가입</button>
        </div>

        <div class="col-12 text-center mt-3">
            <span class="text-muted small">이미 계정이 있으신가요? </span>
            <a href="../login/login.php" class="text-decoration-none">로그인</a>
        </div>
    </form>
</div>

<?php include '../../components/footer.php'; ?>