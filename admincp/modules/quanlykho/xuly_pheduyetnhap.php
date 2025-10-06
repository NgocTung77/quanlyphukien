<?php
session_start();

// Kiểm tra session ID
if (!isset($_SESSION['id'])) {
    $_SESSION['message'] = "Lỗi: Người dùng chưa đăng nhập hoặc session không hợp lệ.";
    header("Location: ../admincp/index.php?quanly=pheduyetnhapkho");
    exit();
}

$conn = new mysqli("localhost", "root", "", "quan_ly_kho");
if ($conn->connect_error) {
    $_SESSION['message'] = "Lỗi kết nối cơ sở dữ liệu: " . $conn->connect_error;
    header("Location: ../admincp/index.php?quanly=pheduyetnhapkho");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $phieu_id = $_POST['phieu_id'];
    $action = $_POST['action'];

    // Kiểm tra phieu_id hợp lệ
    if (empty($phieu_id) || !is_numeric($phieu_id)) {
        $_SESSION['message'] = "Lỗi: ID phiếu nhập không hợp lệ.";
        header("Location: ../admincp/index.php?quanly=pheduyetnhapkho");
        exit();
    }

    if ($action == 'approve') {
        // Logic duyệt phiếu nhập
        $conn->begin_transaction();
        try {
            // Lấy kho_id từ bảng phieu_nhap
            $sql_kho = "SELECT kho_id FROM phieu_nhap WHERE id = ?";
            $stmt_kho = $conn->prepare($sql_kho);
            $stmt_kho->bind_param("i", $phieu_id);
            $stmt_kho->execute();
            $result_kho = $stmt_kho->get_result();
            if ($result_kho->num_rows == 0) {
                throw new Exception("Không tìm thấy phiếu nhập với ID: " . $phieu_id);
            }
            $kho_id = $result_kho->fetch_assoc()['kho_id'];

            // Lấy chi tiết phiếu nhập
            $sql_ct = "SELECT san_pham_id, so_luong FROM chi_tiet_phieu_nhap WHERE phieu_nhap_id = ?";
            $stmt_ct = $conn->prepare($sql_ct);
            $stmt_ct->bind_param("i", $phieu_id);
            $stmt_ct->execute();
            $result_ct = $stmt_ct->get_result();

            while ($ct = $result_ct->fetch_assoc()) {
                // Cộng số lượng vào kho
                $sql_tonkho = "INSERT INTO ton_kho (kho_id, san_pham_id, so_luong) 
                               VALUES (?, ?, ?) 
                               ON DUPLICATE KEY UPDATE so_luong = so_luong + ?";
                $stmt_tonkho = $conn->prepare($sql_tonkho);
                $stmt_tonkho->bind_param("iiii", $kho_id, $ct['san_pham_id'], $ct['so_luong'], $ct['so_luong']);
                if (!$stmt_tonkho->execute()) {
                    throw new Exception("Lỗi cập nhật tồn kho: " . $stmt_tonkho->error);
                }
            }

            // Cập nhật trạng thái phiếu nhập
            $sql_update = "UPDATE phieu_nhap SET trang_thai = 'approved', nguoi_duyet = ?, ngay_duyet = NOW() WHERE id = ?";
            $stmt_update = $conn->prepare($sql_update);
            $stmt_update->bind_param("ii", $_SESSION['id'], $phieu_id);
            if (!$stmt_update->execute()) {
                throw new Exception("Lỗi cập nhật trạng thái phiếu nhập: " . $stmt_update->error);
            }

            $conn->commit();
            $_SESSION['message'] = "Đã duyệt phiếu nhập thành công!";
            header("Location: ../admincp/index.php?quanly=pheduyetnhapkho");
            exit();
        } catch (Exception $e) {
            $conn->rollback();
            $_SESSION['message'] = "Lỗi khi duyệt phiếu: " . $e->getMessage();
            header("Location: ../admincp/index.php?quanly=pheduyetnhapkho");
            exit();
        }
    } elseif ($action == 'reject') {
        // Logic từ chối phiếu nhập
        $sql = "UPDATE phieu_nhap SET trang_thai = 'rejected', nguoi_duyet = ?, ngay_duyet = NOW() WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $_SESSION['id'], $phieu_id);
        if ($stmt->execute()) {
            // Debug: Kiểm tra xem trạng thái đã cập nhật chưa
            $sql_check = "SELECT trang_thai FROM phieu_nhap WHERE id = ?";
            $stmt_check = $conn->prepare($sql_check);
            $stmt_check->bind_param("i", $phieu_id);
            $stmt_check->execute();
            $result_check = $stmt_check->get_result();
            $row_check = $result_check->fetch_assoc();
            if ($row_check['trang_thai'] !== 'rejected') {
                $_SESSION['message'] = "Lỗi: Trạng thái không được cập nhật thành 'rejected'.";
            } else {
                $_SESSION['message'] = "Đã từ chối phiếu nhập!";
            }
            header("Location: ../admincp/index.php?quanly=pheduyetnhapkho");
            exit();
        } else {
            $_SESSION['message'] = "Lỗi khi từ chối phiếu nhập: " . $stmt->error;
            header("Location: ../admincp/index.php?quanly=pheduyetnhapkho");
            exit();
        }
    }
}

$conn->close();
?>