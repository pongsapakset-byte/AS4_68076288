<?php
include('condb.php');

$track_no = "";
$parcel = null;
$history_list = array();
$error_msg = "";

if (isset($_GET['track_no']) && trim($_GET['track_no']) != "") {
    $track_no = trim($_GET['track_no']);

    // 1. ค้นหาข้อมูลหลักของพัสดุ
    $sql = "SELECT * FROM Parcels WHERE tracking_number = ?";
    $params = array($track_no);
    $stmt = sqlsrv_query($conn, $sql, $params);

    if ($stmt && sqlsrv_has_rows($stmt)) {
        $parcel = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);

        // 2. ค้นหาประวัติสถานะการขนส่ง (เรียงจากขั้นตอนล่าสุดลงไป)
        $sql_hist = "SELECT * FROM Tracking_History WHERE tracking_number = ? ORDER BY status_step DESC";
        $stmt_hist = sqlsrv_query($conn, $sql_hist, $params);
        while ($row = sqlsrv_fetch_array($stmt_hist, SQLSRV_FETCH_ASSOC)) {
            $history_list[] = $row;
        }
    } else {
        $error_msg = "ไม่พบหมายเลขพัสดุ: " . htmlspecialchars($track_no);
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เช็กสถานะพัสดุ - Jiw Span Logistics</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f6f9; font-family: sans-serif; }
        .navbar-brand { font-weight: bold; letter-spacing: 1px; }
        .timeline-item { border-left: 3px solid #0d6efd; padding-left: 15px; margin-bottom: 15px; position: relative; }
        .timeline-item.latest { border-left-color: #198754; }
    </style>
</head>
<body>

<nav class="navbar navbar-dark bg-primary shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="track.php">🚚 JIW SPAN LOGISTICS</a>
        <a href="login.php" class="btn btn-outline-light btn-sm">เข้าสู่ระบบพนักงาน</a>
    </div>
</nav>

<div class="container mt-5" style="max-width: 750px;">
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body p-4">
            <h4 class="text-center mb-3">ติดตามสถานะพัสดุ</h4>
            <form method="GET" action="track.php" class="d-flex gap-2">
                <input type="text" name="track_no" class="form-control form-control-lg" 
                       placeholder="กรอกเลขพัสดุ เช่น JS100001TH" 
                       value="<?php echo htmlspecialchars($track_no); ?>" required>
                <button type="submit" class="btn btn-primary btn-lg px-4">ค้นหา</button>
            </form>
        </div>
    </div>

    <?php if ($error_msg != ""): ?>
        <div class="alert alert-danger text-center"><?php echo $error_msg; ?></div>
    <?php endif; ?>

    <?php if ($parcel != null): ?>
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white fw-bold">
                ข้อมูลพัสดุหมายเลข: <span class="text-primary"><?php echo $parcel['tracking_number']; ?></span>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-2">
                        <small class="text-muted">ผู้ส่ง:</small><br>
                        <strong><?php echo $parcel['sender_name']; ?></strong> (<?php echo $parcel['sender_phone']; ?>)
                    </div>
                    <div class="col-md-6 mb-2">
                        <small class="text-muted">ผู้รับ:</small><br>
                        <strong><?php echo $parcel['receiver_name']; ?></strong> (<?php echo $parcel['receiver_phone']; ?>)
                    </div>
                    <div class="col-12 mt-2">
                        <small class="text-muted">ที่อยู่จัดส่ง:</small><br>
                        <?php echo $parcel['receiver_address']; ?> (น้ำหนัก <?php echo $parcel['weight']; ?> กก.)
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-header bg-white fw-bold">ไทม์ไลน์การจัดส่ง</div>
            <div class="card-body">
                <?php foreach ($history_list as $index => $item): ?>
                    <div class="timeline-item <?php echo ($index == 0) ? 'latest' : ''; ?>">
                        <span class="badge <?php echo ($index == 0) ? 'bg-success' : 'bg-secondary'; ?> mb-1">
                            ขั้นที่ <?php echo $item['status_step']; ?> : <?php echo $item['status_title']; ?>
                        </span>
                        <p class="mb-0 text-dark"><?php echo $item['location_detail']; ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

</body>
</html>