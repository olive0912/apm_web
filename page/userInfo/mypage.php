<?php
include("../../mysql_connect.php");

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['id']) && !isset($_SESSION['userid'])) {
    echo "<script>alert('로그인이 필요한 서비스입니다.'); location.href='/page/login/login.php';</script>";
    exit;
}

$user_id = $_SESSION['id'] ?? $_SESSION['userid'];

$safe_id = mysqli_real_escape_string($conn, $user_id);

// users 테이블과 members 테이블을 조인해서 정보 가져오기
$sql = "SELECT u.*, m.phone 
        FROM users u 
        LEFT JOIN members m ON u.id = m.user_id 
        WHERE u.id = '$safe_id'";

$result = mysqli_query($conn, $sql);

// ★ DB 에러 체크 (테이블이 없거나 컬럼이 틀리면 여기서 에러 메시지 출력)
if (!$result) {
    echo "<div style='color:red; font-weight:bold; padding:20px;'>";
    echo "DB 쿼리 오류가 발생했습니다.<br>";
    echo "내용: " . mysqli_error($conn);
    echo "</div>";
    exit;
}

$user = mysqli_fetch_array($result);

if (!$user) {
    session_destroy();
    echo "<script>alert('회원 정보를 찾을 수 없습니다.'); location.href='/page/login/login.php';</script>";
    exit;
}
?>
<?php include("../../components/header.php"); ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">

            <div class="card shadow border-0 rounded-3">
                <div class="card-header bg-primary text-white text-center py-4">
                    <div class="fs-1 mb-2"><i class="fas fa-user-circle"></i></div>
                    <h4 class="fw-bold mb-0">마이페이지</h4>
                </div>

                <div class="card-body p-4">
                    <div class="text-center mb-4">
                        <h3 class="fw-bold text-dark"><?php echo htmlspecialchars($user['name']); ?></h3>
                        <span class="badge bg-secondary rounded-pill px-3">
                            <?php echo htmlspecialchars($user['id']); ?>
                        </span>
                    </div>

                    <hr class="my-4">

                    <div class="mb-3">
                        <label class="text-muted small mb-1">전화번호</label>
                        <div class="fs-5 fw-bold text-dark">
                            <i class="fas fa-phone me-2 text-primary"></i>
                            <!-- 전화번호가 없으면 '미등록' 출력 -->
                            <?php echo htmlspecialchars($user['phone'] ?? '미등록'); ?>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="text-muted small mb-1">가입일시</label>
                        <div class="fs-5 fw-bold text-dark">
                            <i class="far fa-calendar-alt me-2 text-primary"></i>
                            <?php echo htmlspecialchars($user['created_at']); ?>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="text-muted small mb-1">계정 상태</label>
                        <div class="fs-5 fw-bold text-success">
                            <i class="fas fa-check-circle me-2"></i>활동 중
                        </div>
                    </div>

                </div>

                <div class="card-footer bg-white p-3 d-flex justify-content-between">
                    <a href="/index.php" class="btn btn-outline-secondary btn-sm">
                        <i class="fas fa-arrow-left me-1"></i> 메인으로
                    </a>
                    <button class="btn btn-primary btn-sm" onclick="alert('준비 중인 기능입니다.')">
                        정보 수정 <i class="fas fa-pen ms-1"></i>
                    </button>
                </div>
            </div>

        </div>
    </div>
</div>

<?php include("../../components/footer.php"); ?>