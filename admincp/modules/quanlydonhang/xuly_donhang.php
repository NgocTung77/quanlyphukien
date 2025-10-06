<?php
session_start();

// Kết nối database
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "quan_ly_kho";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    $_SESSION['error'] = "Kết nối database thất bại: " . $conn->connect_error;
    header("Location: ../../index.php?quanly=quanlydonhang");
    exit();
}

// Kiểm tra phương thức gửi dữ liệu
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['error'] = "Phương thức không hợp lệ";
    header("Location: ../../index.php?quanly=quanlydonhang");
    exit();
}

// Kiểm tra tham số
if (!isset($_POST['order_id']) || !isset($_POST['status'])) {
    $_SESSION['error'] = "Thiếu thông tin đơn hàng hoặc trạng thái";
    header("Location: ../../index.php?quanly=quanlydonhang");
    exit();
}

$order_id = (int)$_POST['order_id'];
$new_status = $_POST['status'];
$admin_id = $_SESSION['admin_id'] ?? 0;

// Validate trạng thái
$allowed_statuses = ['pending', 'shipped', 'delivered', 'cancelled'];
if (!in_array($new_status, $allowed_statuses)) {
    $_SESSION['error'] = "Trạng thái không hợp lệ: $new_status";
    header("Location: ../../index.php?quanly=quanlydonhang");
    exit();
}

// Log dữ liệu nhận được
error_log("Nhận POST: order_id=$order_id, status=$new_status, admin_id=$admin_id");

// Bắt đầu transaction
$conn->begin_transaction();

try {
    // 1. Lấy thông tin đơn hàng và trạng thái hiện tại
    $sql_order = "SELECT o.*, c.id as cart_id FROM orders o 
                  LEFT JOIN cart c ON o.user_id = c.user_id 
                  WHERE o.id = ?";
    $stmt_order = $conn->prepare($sql_order);
    if (!$stmt_order) {
        throw new Exception("Lỗi chuẩn bị truy vấn đơn hàng: " . $conn->error);
    }
    $stmt_order->bind_param("i", $order_id);
    if (!$stmt_order->execute()) {
        throw new Exception("Lỗi thực thi truy vấn đơn hàng: " . $stmt_order->error);
    }
    $order_result = $stmt_order->get_result();
    
    if ($order_result->num_rows === 0) {
        throw new Exception("Không tìm thấy đơn hàng ID: $order_id");
    }
    
    $order = $order_result->fetch_assoc();
    $current_status = $order['status'];
    $cart_id = $order['cart_id'];

    // Log trạng thái hiện tại và mới
    error_log("Đơn hàng ID: $order_id, từ '$current_status' sang '$new_status'");

    // 2. Kiểm tra trình tự trạng thái
    $valid_transitions = [
        'pending' => ['shipped', 'cancelled'],
        'shipped' => ['delivered', 'cancelled'],
        'delivered' => [],
        'cancelled' => []
    ];

    if (!in_array($new_status, $valid_transitions[$current_status])) {
        throw new Exception("Không thể chuyển từ '$current_status' sang '$new_status'. Trình tự: Chờ duyệt -> Đang giao -> Hoàn thành");
    }

    // 3. Xử lý khi duyệt đơn hàng (pending -> shipped)
    if ($new_status === 'shipped' && $current_status === 'pending') {
        // Lấy chi tiết đơn hàng
        $sql_details = "SELECT od.product_id, od.quantity, sp.ten_san_pham 
                        FROM order_details od 
                        JOIN san_pham sp ON od.product_id = sp.id 
                        WHERE od.order_id = ?";
        $stmt_details = $conn->prepare($sql_details);
        if (!$stmt_details) {
            throw new Exception("Lỗi chuẩn bị truy vấn chi tiết đơn hàng: " . $conn->error);
        }
        $stmt_details->bind_param("i", $order_id);
        if (!$stmt_details->execute()) {
            throw new Exception("Lỗi thực thi truy vấn chi tiết đơn hàng: " . $stmt_details->error);
        }
        $details_result = $stmt_details->get_result();

        // Kiểm tra và cập nhật tồn kho
        while ($item = $details_result->fetch_assoc()) {
            $product_id = $item['product_id'];
            $quantity = $item['quantity'];

            // Kiểm tra tồn kho
            $sql_stock = "SELECT tk.so_luong, tk.kho_id, k.ten_kho 
                         FROM ton_kho tk 
                         JOIN kho k ON tk.kho_id = k.id 
                         WHERE tk.san_pham_id = ? 
                         AND tk.so_luong >= ?
                         ORDER BY tk.so_luong DESC 
                         LIMIT 1";
            $stmt_stock = $conn->prepare($sql_stock);
            if (!$stmt_stock) {
                throw new Exception("Lỗi chuẩn bị truy vấn kiểm tra tồn kho: " . $conn->error);
            }
            $stmt_stock->bind_param("ii", $product_id, $quantity);
            if (!$stmt_stock->execute()) {
                throw new Exception("Lỗi thực thi truy vấn kiểm tra tồn kho: " . $stmt_stock->error);
            }
            $stock_result = $stmt_stock->get_result();
            $stock = $stock_result->fetch_assoc();

            if (!$stock) {
                $sql_check = "SELECT SUM(so_luong) as total_stock 
                            FROM ton_kho 
                            WHERE san_pham_id = ?";
                $stmt_check = $conn->prepare($sql_check);
                if (!$stmt_check) {
                    throw new Exception("Lỗi chuẩn bị truy vấn kiểm tra tổng tồn kho: " . $conn->error);
                }
                $stmt_check->bind_param("i", $product_id);
                if (!$stmt_check->execute()) {
                    throw new Exception("Lỗi thực thi truy vấn kiểm tra tổng tồn kho: " . $stmt_check->error);
                }
                $check_result = $stmt_check->get_result();
                $check = $check_result->fetch_assoc();
                
                if ($check['total_stock'] === null) {
                    throw new Exception("Sản phẩm {$item['ten_san_pham']} chưa có trong kho!");
                } else {
                    throw new Exception("Sản phẩm {$item['ten_san_pham']} không đủ số lượng (Tổng tồn: {$check['total_stock']}, cần: {$quantity})");
                }
            }

            // Log cập nhật kho
            error_log("Trừ $quantity sản phẩm ID: $product_id từ kho ID: {$stock['kho_id']}");

            // Cập nhật order_details
            $sql_update_order_detail = "UPDATE order_details 
                                      SET kho_id = ? 
                                      WHERE order_id = ? AND product_id = ?";
            $stmt_update_order_detail = $conn->prepare($sql_update_order_detail);
            if (!$stmt_update_order_detail) {
                throw new Exception("Lỗi chuẩn bị truy vấn cập nhật order_details: " . $conn->error);
            }
            $stmt_update_order_detail->bind_param("iii", $stock['kho_id'], $order_id, $product_id);
            if (!$stmt_update_order_detail->execute()) {
                throw new Exception("Lỗi thực thi cập nhật order_details: " . $stmt_update_order_detail->error);
            }

            // Trừ tồn kho
            $sql_update_stock = "UPDATE ton_kho 
                                SET so_luong = so_luong - ? 
                                WHERE san_pham_id = ? AND kho_id = ?";
            $stmt_update_stock = $conn->prepare($sql_update_stock);
            if (!$stmt_update_stock) {
                throw new Exception("Lỗi chuẩn bị truy vấn cập nhật tồn kho: " . $conn->error);
            }
            $stmt_update_stock->bind_param("iii", $quantity, $product_id, $stock['kho_id']);
            if (!$stmt_update_stock->execute()) {
                throw new Exception("Lỗi thực thi cập nhật tồn kho: " . $stmt_update_stock->error);
            }

            if ($stmt_update_stock->affected_rows === 0) {
                throw new Exception("Không thể cập nhật tồn kho cho sản phẩm {$item['ten_san_pham']}");
            }
        }
    } elseif ($new_status === 'cancelled' && in_array($current_status, ['pending', 'shipped'])) {
        // Cộng lại số lượng khi hủy từ pending hoặc shipped
        $sql_details = "SELECT od.product_id, od.kho_id, od.quantity, sp.ten_san_pham 
                        FROM order_details od 
                        JOIN san_pham sp ON od.product_id = sp.id 
                        WHERE od.order_id = ?";
        $stmt_details = $conn->prepare($sql_details);
        if (!$stmt_details) {
            throw new Exception("Lỗi chuẩn bị truy vấn chi tiết đơn hàng: " . $conn->error);
        }
        $stmt_details->bind_param("i", $order_id);
        if (!$stmt_details->execute()) {
            throw new Exception("Lỗi thực thi truy vấn chi tiết đơn hàng: " . $stmt_details->error);
        }
        $details_result = $stmt_details->get_result();

        while ($item = $details_result->fetch_assoc()) {
            $product_id = $item['product_id'];
            $kho_id = $item['kho_id'];
            $quantity = $item['quantity'];

            // Nếu kho_id chưa được gán (đơn hàng ở trạng thái pending), chọn kho mặc định
            if (!$kho_id) {
                $sql_select_kho = "SELECT tk.kho_id, k.ten_kho 
                                  FROM ton_kho tk 
                                  JOIN kho k ON tk.kho_id = k.id 
                                  WHERE tk.san_pham_id = ? 
                                  ORDER BY tk.so_luong DESC 
                                  LIMIT 1";
                $stmt_select_kho = $conn->prepare($sql_select_kho);
                if (!$stmt_select_kho) {
                    throw new Exception("Lỗi chuẩn bị truy vấn chọn kho: " . $conn->error);
                }
                $stmt_select_kho->bind_param("i", $product_id);
                if (!$stmt_select_kho->execute()) {
                    throw new Exception("Lỗi thực thi truy vấn chọn kho: " . $stmt_select_kho->error);
                }
                $result_select_kho = $stmt_select_kho->get_result();
                if ($result_select_kho->num_rows == 0) {
                    throw new Exception("Không tìm thấy kho nào cho sản phẩm {$item['ten_san_pham']} (ID: $product_id)");
                }
                $kho = $result_select_kho->fetch_assoc();
                $kho_id = $kho['kho_id'];

                // Cập nhật kho_id trong order_details
                $sql_update_order_detail = "UPDATE order_details 
                                          SET kho_id = ? 
                                          WHERE order_id = ? AND product_id = ?";
                $stmt_update_order_detail = $conn->prepare($sql_update_order_detail);
                if (!$stmt_update_order_detail) {
                    throw new Exception("Lỗi chuẩn bị truy vấn cập nhật order_details: " . $conn->error);
                }
                $stmt_update_order_detail->bind_param("iii", $kho_id, $order_id, $product_id);
                if (!$stmt_update_order_detail->execute()) {
                    throw new Exception("Không thể cập nhật kho_id cho sản phẩm {$item['ten_san_pham']} (ID: $product_id)");
                }
            }

            // Kiểm tra bản ghi tồn kho trước khi hoàn trả
            $sql_check_tonkho = "SELECT so_luong FROM ton_kho WHERE san_pham_id = ? AND kho_id = ?";
            $stmt_check_tonkho = $conn->prepare($sql_check_tonkho);
            if (!$stmt_check_tonkho) {
                throw new Exception("Lỗi chuẩn bị truy vấn kiểm tra tồn kho: " . $conn->error);
            }
            $stmt_check_tonkho->bind_param("ii", $product_id, $kho_id);
            if (!$stmt_check_tonkho->execute()) {
                throw new Exception("Lỗi thực thi truy vấn kiểm tra tồn kho: " . $stmt_check_tonkho->error);
            }
            $result_check_tonkho = $stmt_check_tonkho->get_result();
            if ($result_check_tonkho->num_rows == 0) {
                throw new Exception("Không tìm thấy bản ghi tồn kho cho sản phẩm {$item['ten_san_pham']} (ID: $product_id) tại kho ID: $kho_id");
            }

            // Log khôi phục kho
            error_log("Khôi phục $quantity sản phẩm ID: $product_id vào kho ID: $kho_id");

            // Cộng lại tồn kho
            $sql_update_stock = "UPDATE ton_kho 
                                SET so_luong = so_luong + ? 
                                WHERE san_pham_id = ? AND kho_id = ?";
            $stmt_update_stock = $conn->prepare($sql_update_stock);
            if (!$stmt_update_stock) {
                throw new Exception("Lỗi chuẩn bị truy vấn cập nhật tồn kho: " . $conn->error);
            }
            $stmt_update_stock->bind_param("iii", $quantity, $product_id, $kho_id);
            if (!$stmt_update_stock->execute()) {
                throw new Exception("Không thể cập nhật tồn kho cho sản phẩm {$item['ten_san_pham']} (ID: $product_id)");
            }
        }
    }

    // 4. Cập nhật trạng thái đơn hàng
    error_log("Bắt đầu cập nhật trạng thái đơn hàng ID: $order_id thành '$new_status'");
    $sql_update_order = "UPDATE orders SET status = ?, updated_at = NOW() WHERE id = ?";
    $stmt_update_order = $conn->prepare($sql_update_order);
    if (!$stmt_update_order) {
        throw new Exception("Lỗi chuẩn bị truy vấn cập nhật trạng thái: " . $conn->error);
    }
    $stmt_update_order->bind_param("si", $new_status, $order_id);
    if (!$stmt_update_order->execute()) {
        throw new Exception("Không thể cập nhật trạng thái đơn hàng ID: $order_id. Lỗi: " . $stmt_update_order->error);
    }
    if ($stmt_update_order->affected_rows === 0) {
        throw new Exception("Không có bản ghi nào được cập nhật cho đơn hàng ID: $order_id");
    }

    // 5. Thêm lịch sử trạng thái
    $status_messages = [
        'pending' => 'Chờ duyệt',
        'shipped' => 'Đang giao',
        'delivered' => 'Hoàn thành',
        'cancelled' => 'Đã hủy'
    ];
    $notes = "Đơn hàng chuyển từ " . $status_messages[$current_status] . " sang " . $status_messages[$new_status];
    $sql_history = "INSERT INTO order_status_history (order_id, status, notes, created_by) 
                   VALUES (?, ?, ?, ?)";
    $stmt_history = $conn->prepare($sql_history);
    if (!$stmt_history) {
        throw new Exception("Lỗi chuẩn bị truy vấn lịch sử trạng thái: " . $conn->error);
    }
    $stmt_history->bind_param("issi", $order_id, $new_status, $notes, $admin_id);
    if (!$stmt_history->execute()) {
        throw new Exception("Lỗi thực thi truy vấn lịch sử trạng thái: " . $stmt_history->error);
    }

    // 6. Xác minh trạng thái sau khi cập nhật
    $sql_verify = "SELECT status FROM orders WHERE id = ?";
    $stmt_verify = $conn->prepare($sql_verify);
    if (!$stmt_verify) {
        throw new Exception("Lỗi chuẩn bị truy vấn xác minh trạng thái: " . $conn->error);
    }
    $stmt_verify->bind_param("i", $order_id);
    if (!$stmt_verify->execute()) {
        throw new Exception("Lỗi thực thi truy vấn xác minh trạng thái: " . $stmt_verify->error);
    }
    $verify_result = $stmt_verify->get_result();
    $verified_status = $verify_result->fetch_assoc()['status'];
    error_log("Xác minh trạng thái đơn hàng ID: $order_id là '$verified_status'");
    if ($verified_status !== $new_status) {
        throw new Exception("Trạng thái xác minh ($verified_status) không khớp với trạng thái yêu cầu ($new_status)");
    }

    // Commit transaction
    $conn->commit();
    
    $_SESSION['success'] = $new_status === 'cancelled' ? "Hủy đơn hàng thành công và số lượng tồn kho đã được hoàn trả!" : "Cập nhật trạng thái đơn hàng thành công!";
    
} catch (Exception $e) {
    // Rollback nếu có lỗi
    $conn->rollback();
    error_log("Lỗi cập nhật đơn hàng ID: $order_id: " . $e->getMessage());
    $_SESSION['error'] = "Lỗi: " . $e->getMessage();
} finally {
    // Đóng kết nối
    $conn->close();
}

// Chuyển hướng về trang quản lý đơn hàng
header("Location: ../../index.php?quanly=quanlydonhang");
exit();
?>  