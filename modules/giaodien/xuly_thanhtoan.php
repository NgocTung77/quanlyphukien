<?php
session_start();

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "quan_ly_kho";

// Kết nối database
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die(json_encode(['success' => false, 'message' => 'Lỗi kết nối: ' . $conn->connect_error]));
}

// Kiểm tra đăng nhập
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Bạn cần đăng nhập để thanh toán']);
    exit();
}

$user_id = $_SESSION['user_id'];

// Lấy thông tin từ form
$fullname = $conn->real_escape_string($_POST['fullname'] ?? '');
$phone = $conn->real_escape_string($_POST['phone'] ?? '');
$email = $conn->real_escape_string($_POST['email'] ?? '');
$address = $conn->real_escape_string($_POST['address'] ?? '');
$payment_method = $conn->real_escape_string($_POST['payment_method'] ?? '');
$notes = $conn->real_escape_string($_POST['notes'] ?? '');
$kho_for_product = $_POST['kho_for_product'] ?? [];

// Validate dữ liệu
if (empty($fullname) || empty($phone) || empty($address) || empty($payment_method)) {
    echo json_encode(['success' => false, 'message' => 'Vui lòng điền đầy đủ thông tin bắt buộc']);
    exit();
}
if (!preg_match("/^[0-9]{10}$/", $phone)) {
    echo json_encode(['success' => false, 'message' => 'Số điện thoại phải có 10 chữ số']);
    exit();
}
if (!preg_match("/[A-Za-zÀ-ỹ\s]+/", $fullname)) {
    echo json_encode(['success' => false, 'message' => 'Họ tên chỉ được chứa chữ cái và khoảng trắng']);
    exit();
}

// Lấy giỏ hàng của người dùng
$sql_cart = "SELECT id FROM cart WHERE user_id = ?";
$stmt_cart = $conn->prepare($sql_cart);
$stmt_cart->bind_param("i", $user_id);
$stmt_cart->execute();
$result_cart = $stmt_cart->get_result();

if ($result_cart->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'Giỏ hàng của bạn đang trống']);
    exit();
}

$cart = $result_cart->fetch_assoc();
$cart_id = $cart['id'];

// Lấy sản phẩm trong giỏ hàng
$sql_items = "SELECT cd.*, sp.ten_san_pham, sp.hinh_anh, sp.id as product_id
              FROM cart_details cd
              JOIN san_pham sp ON cd.san_pham_id = sp.id
              WHERE cd.cart_id = ?";
$stmt_items = $conn->prepare($sql_items);
$stmt_items->bind_param("i", $cart_id);
$stmt_items->execute();
$result_items = $stmt_items->get_result();

if ($result_items->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'Giỏ hàng trống, không thể thanh toán']);
    exit();
}

// Tính tổng tiền và kiểm tra kho
$total_amount = 0;
$order_items = [];
while ($item = $result_items->fetch_assoc()) {
    $product_id = $item['product_id'];
    $kho_id = isset($kho_for_product[$product_id]) ? (int)$kho_for_product[$product_id] : 0;
    
    // Kiểm tra kho hợp lệ
    if ($kho_id === 0) {
        echo json_encode(['success' => false, 'message' => "Vui lòng chọn kho cho sản phẩm: {$item['ten_san_pham']}"]);
        exit();
    }
    
    // Kiểm tra số lượng tồn kho
    $sql_stock = "SELECT so_luong FROM ton_kho WHERE san_pham_id = ? AND kho_id = ?";
    $stmt_stock = $conn->prepare($sql_stock);
    $stmt_stock->bind_param("ii", $product_id, $kho_id);
    $stmt_stock->execute();
    $stock_result = $stmt_stock->get_result();
    $stock = $stock_result->fetch_assoc();
    
    if (!$stock || $stock['so_luong'] < $item['quantity']) {
        echo json_encode(['success' => false, 'message' => "Sản phẩm {$item['ten_san_pham']} không đủ số lượng trong kho"]);
        exit();
    }
    
    $subtotal = $item['quantity'] * $item['price'];
    $total_amount += $subtotal;
    $order_items[] = [
        'product_id' => $product_id,
        'product_name' => $item['ten_san_pham'],
        'product_image' => $item['hinh_anh'],
        'quantity' => $item['quantity'],
        'price' => $item['price'],
        'subtotal' => $subtotal,
        'kho_id' => $kho_id
    ];
}

// Tạo mã đơn hàng
$order_code = 'DH' . strtoupper(uniqid());

// Bắt đầu transaction
$conn->begin_transaction();

try {
    // Thêm đơn hàng
    $sql_order = "INSERT INTO orders (user_id, order_code, fullname, phone, email, address, 
        payment_method, notes, total_amount, status) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')";
    $stmt_order = $conn->prepare($sql_order);
    $stmt_order->bind_param("isssssssd", $user_id, $order_code, $fullname, $phone, $email,
                            $address, $payment_method, $notes, $total_amount);
    $stmt_order->execute();
    $order_id = $stmt_order->insert_id;

    // Thêm chi tiết đơn hàng và cập nhật tồn kho
    foreach ($order_items as $item) {
        // Thêm chi tiết đơn hàng
        $sql_detail = "INSERT INTO order_details 
            (order_id, product_id, product_name, product_image, quantity, price, subtotal, kho_id) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt_detail = $conn->prepare($sql_detail);
        $stmt_detail->bind_param("iissidii", $order_id, $item['product_id'], $item['product_name'],
                                $item['product_image'], $item['quantity'], $item['price'], $item['subtotal'], $item['kho_id']);
        $stmt_detail->execute();
        
        // Cập nhật tồn kho
        $sql_update_stock = "UPDATE ton_kho SET so_luong = so_luong - ? WHERE san_pham_id = ? AND kho_id = ?";
        $stmt_update_stock = $conn->prepare($sql_update_stock);
        $stmt_update_stock->bind_param("iii", $item['quantity'], $item['product_id'], $item['kho_id']);
        $stmt_update_stock->execute();
    }

    // Xóa sản phẩm khỏi giỏ hàng
    $stmt_delete = $conn->prepare("DELETE FROM cart_details WHERE cart_id = ?");
    $stmt_delete->bind_param("i", $cart_id);
    $stmt_delete->execute();

    // Lưu lịch sử trạng thái đơn hàng
    $sql_status = "INSERT INTO order_status_history (order_id, status, notes, created_by)
                   VALUES (?, 'pending', 'Đơn hàng được tạo', ?)";
    $stmt_status = $conn->prepare($sql_status);
    $stmt_status->bind_param("ii", $order_id, $user_id);
    $stmt_status->execute();

    // Commit
    $conn->commit();

    // Trả về JSON thành công
    echo json_encode([
        'success' => true,
        'message' => 'Đơn hàng đã được đặt thành công',
        'order_code' => $order_code
    ]);
} catch (Exception $e) {
    $conn->rollback();
    echo json_encode([
        'success' => false,
        'message' => 'Có lỗi khi đặt hàng: ' . $e->getMessage()
    ]);
}

$conn->close();
?>