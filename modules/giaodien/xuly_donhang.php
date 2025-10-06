<?php
session_start();
header('Content-Type: application/json');

// Hàm trả về JSON và thoát
function sendResponse($success, $message, $data = null) {
    echo json_encode(['success' => $success, 'message' => $message, 'data' => $data]);
    exit();
}

try {
    // Kết nối database
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "quan_ly_kho";

    $conn = new mysqli($servername, $username, $password, $dbname);
    if ($conn->connect_error) {
        throw new Exception('Kết nối CSDL thất bại: ' . $conn->connect_error);
    }

    // Kiểm tra đăng nhập
    if (!isset($_SESSION['user_id'])) {
        sendResponse(false, 'Vui lòng đăng nhập');
    }

    $user_id = $_SESSION['user_id'];
    $action = isset($_GET['action']) ? $_GET['action'] : '';

    if ($action === 'details' && isset($_GET['order_id'])) {
        $order_id = intval($_GET['order_id']);

        // Kiểm tra đơn hàng
        $sql_check = "SELECT id, order_code, created_at, total_amount, status, fullname, address, phone, email, payment_method, shipping_fee, discount FROM orders WHERE id = ? AND user_id = ?";
        $stmt_check = $conn->prepare($sql_check);
        if (!$stmt_check) {
            throw new Exception('Lỗi chuẩn bị truy vấn kiểm tra: ' . $conn->error);
        }
        $stmt_check->bind_param("ii", $order_id, $user_id);
        if (!$stmt_check->execute()) {
            throw new Exception('Lỗi thực thi truy vấn kiểm tra: ' . $stmt_check->error);
        }
        $result_check = $stmt_check->get_result();

        if ($result_check->num_rows > 0) {
            $order = $result_check->fetch_assoc();
            $order_data = [
                'id' => $order['id'],
                'order_code' => $order['order_code'],
                'created_at' => date('d/m/Y H:i', strtotime($order['created_at'])),
                'total_amount' => $order['total_amount'],
                'status' => $order['status'],
                'fullname' => $order['fullname'],
                'address' => $order['address'],
                'phone' => $order['phone'],
                'email' => $order['email'],
                'payment_method' => $order['payment_method'],
                'shipping_fee' => $order['shipping_fee'] ?? 0,
                'discount' => $order['discount'] ?? 0,
                'details' => []
            ];

            // Lấy chi tiết đơn hàng
            $sql_details = "SELECT product_id, product_name, quantity, price, subtotal, kho_id FROM order_details WHERE order_id = ?";
            $stmt_details = $conn->prepare($sql_details);
            if (!$stmt_details) {
                throw new Exception('Lỗi chuẩn bị truy vấn chi tiết đơn hàng: ' . $conn->error);
            }
            $stmt_details->bind_param("i", $order_id);
            if (!$stmt_details->execute()) {
                throw new Exception('Lỗi thực thi truy vấn chi tiết đơn hàng: ' . $stmt_details->error);
            }
            $result_details = $stmt_details->get_result();

            while ($detail = $result_details->fetch_assoc()) {
                $order_data['details'][] = [
                    'product_id' => $detail['product_id'],
                    'product_name' => $detail['product_name'],
                    'quantity' => $detail['quantity'],
                    'price' => $detail['price'],
                    'subtotal' => $detail['subtotal'],
                    'kho_id' => $detail['kho_id']
                ];
            }

            sendResponse(true, 'Lấy chi tiết đơn hàng thành công', $order_data);
        } else {
            sendResponse(false, 'Đơn hàng không hợp lệ hoặc không tồn tại');
        }
    }  elseif ($action === 'cancel' && isset($_GET['order_id'])) {
        $order_id = intval($_GET['order_id']);
        
        // Log hủy đơn
        error_log("Hủy đơn hàng: order_id=$order_id, user_id=$user_id");
    
        // Bắt đầu transaction
        $conn->begin_transaction();
    
        try {
            // Kiểm tra đơn hàng
            $sql_check = "SELECT status FROM orders WHERE id = ? AND user_id = ? AND status = 'pending'";
            $stmt_check = $conn->prepare($sql_check);
            if (!$stmt_check) {
                throw new Exception('Lỗi chuẩn bị truy vấn kiểm tra: ' . $conn->error);
            }
            $stmt_check->bind_param("ii", $order_id, $user_id);
            if (!$stmt_check->execute()) {
                throw new Exception('Lỗi thực thi truy vấn kiểm tra: ' . $stmt_check->error);
            }
            $result_check = $stmt_check->get_result();
            
            if ($result_check->num_rows > 0) {
                // Lấy chi tiết đơn hàng để hoàn trả số lượng
                $sql_details = "SELECT product_id, quantity, kho_id FROM order_details WHERE order_id = ?";
                $stmt_details = $conn->prepare($sql_details);
                if (!$stmt_details) {
                    throw new Exception('Lỗi chuẩn bị truy vấn chi tiết đơn hàng: ' . $conn->error);
                }
                $stmt_details->bind_param("i", $order_id);
                if (!$stmt_details->execute()) {
                    throw new Exception('Lỗi thực thi truy vấn chi tiết đơn hàng: ' . $stmt_details->error);
                }
                $result_details = $stmt_details->get_result();
    
                // Hoàn trả số lượng tồn kho
                while ($detail = $result_details->fetch_assoc()) {
                    $product_id = $detail['product_id'];
                    $quantity = $detail['quantity'];
                    $kho_id = $detail['kho_id'];
    
                    // Cập nhật số lượng trong bảng ton_kho
                    $sql_update_tonkho = "UPDATE ton_kho SET so_luong = so_luong + ? WHERE san_pham_id = ? AND kho_id = ?";
                    $stmt_update_tonkho = $conn->prepare($sql_update_tonkho);
                    if (!$stmt_update_tonkho) {
                        throw new Exception('Lỗi chuẩn bị truy vấn cập nhật tồn kho: ' . $conn->error);
                    }
                    $stmt_update_tonkho->bind_param("iii", $quantity, $product_id, $kho_id);
                    if (!$stmt_update_tonkho->execute()) {
                        throw new Exception('Lỗi cập nhật tồn kho: ' . $stmt_update_tonkho->error);
                    }
                }
    
                // Cập nhật trạng thái đơn hàng
                $sql_update = "UPDATE orders SET status = 'cancelled', updated_at = NOW() WHERE id = ?";
                $stmt_update = $conn->prepare($sql_update);
                if (!$stmt_update) {
                    throw new Exception('Lỗi chuẩn bị truy vấn cập nhật: ' . $conn->error);
                }
                $stmt_update->bind_param("i", $order_id);
                if (!$stmt_update->execute()) {
                    throw new Exception('Lỗi cập nhật trạng thái đơn hàng: ' . $stmt_update->error);
                }
    
                // Commit transaction
                $conn->commit();
                sendResponse(true, 'Hủy đơn hàng thành công');
            } else {
                sendResponse(false, 'Đơn hàng không hợp lệ hoặc không thể hủy');
            }
        } catch (Exception $e) {
            $conn->rollback();
            error_log('Lỗi hủy đơn hàng: ' . $e->getMessage());
            sendResponse(false, 'Có lỗi xảy ra khi hủy đơn hàng: ' . $e->getMessage());
        }
    } else {
        sendResponse(false, 'Hành động không hợp lệ');
    }
} catch (Exception $e) {
    error_log('Lỗi xử lý đơn hàng: ' . $e->getMessage());
    sendResponse(false, 'Có lỗi xảy ra: ' . $e->getMessage());
}

$conn->close();
?>