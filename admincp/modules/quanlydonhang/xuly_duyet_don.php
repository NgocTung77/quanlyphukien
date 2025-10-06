<?php
session_start();
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "quan_ly_kho";

// Tạo kết nối
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    error_log("Lỗi kết nối CSDL: " . $conn->connect_error);
    die("Connection failed: " . $conn->connect_error);
}

if (!isset($_GET['order_id']) || !isset($_GET['status'])) {
    error_log("Thiếu thông tin: order_id hoặc status");
    die("Thiếu thông tin đơn hàng hoặc trạng thái.");
}

$order_id = (int)$_GET['order_id'];
$new_status = $_GET['status'];
$admin_id = $_SESSION['user_id'] ?? 1;

// Validate trạng thái
$allowed_statuses = ['shipped', 'delivered'];
if (!in_array($new_status, $allowed_statuses)) {
    error_log("Trạng thái không hợp lệ: $new_status");
    die("Trạng thái không hợp lệ: $new_status");
}

// Log dữ liệu nhận được
error_log("Xử lý duyệt đơn: order_id=$order_id, status=$new_status, admin_id=$admin_id");

// Bắt đầu transaction
$conn->begin_transaction();

try {
    // Kiểm tra trạng thái hiện tại
    $sql_check = "SELECT status FROM orders WHERE id = ?";
    $stmt_check = $conn->prepare($sql_check);
    $stmt_check->bind_param("i", $order_id);
    $stmt_check->execute();
    $result_check = $stmt_check->get_result();
    if ($result_check->num_rows === 0) {
        throw new Exception("Không tìm thấy đơn hàng ID: $order_id");
    }
    $current_status = $result_check->fetch_assoc()['status'];

    // Xác nhận trình tự trạng thái
    $valid_transitions = [
        'pending' => ['shipped', 'delivered'],
        'shipped' => ['delivered'],
        'delivered' => [],
        'cancelled' => []
    ];
    if (!in_array($new_status, $valid_transitions[$current_status] ?? [])) {
        throw new Exception("Không thể chuyển từ '$current_status' sang '$new_status'");
    }

    // Nếu chuyển sang shipped, kiểm tra kho
    if ($new_status === 'shipped') {
        $sql_details = "SELECT od.product_id, od.quantity, sp.ten_san_pham 
                        FROM order_details od 
                        JOIN san_pham sp ON od.product_id = sp.id 
                        WHERE od.order_id = ?";
        $stmt_details = $conn->prepare($sql_details);
        $stmt_details->bind_param("i", $order_id);
        $stmt_details->execute();
        $details_result = $stmt_details->get_result();

        while ($item = $details_result->fetch_assoc()) {
            $product_id = $item['product_id'];
            $quantity = $item['quantity'];
            $sql_stock = "SELECT tk.so_luong, tk.kho_id 
                          FROM ton_kho tk 
                          WHERE tk.san_pham_id = ? AND tk.so_luong >= ? 
                          LIMIT 1";
            $stmt_stock = $conn->prepare($sql_stock);
            $stmt_stock->bind_param("ii", $product_id, $quantity);
            $stmt_stock->execute();
            $stock_result = $stmt_stock->get_result();
            if ($stock_result->num_rows === 0) {
                throw new Exception("Sản phẩm {$item['ten_san_pham']} không đủ số lượng trong kho");
            }
            $stock = $stock_result->fetch_assoc();

            // Cập nhật kho_id trong order_details
            $sql_update_detail = "UPDATE order_details 
                                  SET kho_id = ? 
                                  WHERE order_id = ? AND product_id = ?";
            $stmt_update_detail = $conn->prepare($sql_update_detail);
            $stmt_update_detail->bind_param("iii", $stock['kho_id'], $order_id, $product_id);
            $stmt_update_detail->execute();

            // Trừ tồn kho
            $sql_update_stock = "UPDATE ton_kho 
                                 SET so_luong = so_luong - ? 
                                 WHERE san_pham_id = ? AND kho_id = ?";
            $stmt_update_stock = $conn->prepare($sql_update_stock);
            $stmt_update_stock->bind_param("iii", $quantity, $product_id, $stock['kho_id']);
            $stmt_update_stock->execute();
        }
    }

    // Cập nhật trạng thái đơn
    $sql_update_order = "UPDATE orders SET status = ?, updated_at = NOW() WHERE id = ?";
    $stmt_update_order = $conn->prepare($sql_update_order);
    $stmt_update_order->bind_param("si", $new_status, $order_id);
    $stmt_update_order->execute();

    if ($stmt_update_order->affected_rows === 0) {
        throw new Exception("Không tìm thấy đơn hàng hoặc không có thay đổi");
    }

    // Ghi lịch sử trạng thái
    $note = "Admin chuyển trạng thái sang " . ($new_status == 'shipped' ? 'Đang giao' : 'Hoàn thành');
    $sql_log = "INSERT INTO order_status_history (order_id, status, notes, created_by) 
                VALUES (?, ?, ?, ?)";
    $stmt_log = $conn->prepare($sql_log);
    $stmt_log->bind_param("issi", $order_id, $new_status, $note, $admin_id);
    $stmt_log->execute();

    // Commit transaction
    $conn->commit();

    $_SESSION['success'] = "Cập nhật trạng thái đơn hàng thành công!";
    header("Location: index.php?quanly=pheduyetdonhang");
    exit();

} catch (Exception $e) {
    // Rollback nếu có lỗi
    $conn->rollback();
    error_log("Lỗi duyệt đơn ID: $order_id, status: $new_status: " . $e->getMessage());
    $_SESSION['error'] = "Lỗi khi duyệt đơn: " . $e->getMessage();
    header("Location: index.php?quanly=pheduyetdonhang");
    exit();
} finally {
    // Đóng kết nối
    $conn->close();
}
?>