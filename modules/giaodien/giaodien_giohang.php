<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "quan_ly_kho";

// Kết nối CSDL
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Kiểm tra đăng nhập
if (!isset($_SESSION['user_id'])) {
    $_SESSION['error'] = "Bạn cần đăng nhập để xem giỏ hàng";
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Lấy thông tin user
$sql_user = "SELECT ten_user, email, sodienthoai, dia_chi FROM user WHERE id_user = ?";
$stmt_user = $conn->prepare($sql_user);
$stmt_user->bind_param("i", $user_id);
$stmt_user->execute();
$user_result = $stmt_user->get_result();
$user = $user_result->num_rows > 0 ? $user_result->fetch_assoc() : [
    'ten_user' => '',
    'email' => '',
    'sodienthoai' => '',
    'dia_chi' => ''
];

// Lấy cart của user
$sql_cart = "SELECT id FROM cart WHERE user_id = ?";
$stmt_cart = $conn->prepare($sql_cart);
$stmt_cart->bind_param("i", $user_id);
$stmt_cart->execute();
$cart_result = $stmt_cart->get_result();

$cart_id = null;
$has_items = false;
if ($cart_result->num_rows > 0) {
    $cart = $cart_result->fetch_assoc();
    $cart_id = $cart['id'];

    // Kiểm tra xem cart_details có bản ghi nào không
    $sql_check_items = "SELECT COUNT(*) as item_count FROM cart_details WHERE cart_id = ?";
    $stmt_check_items = $conn->prepare($sql_check_items);
    $stmt_check_items->bind_param("i", $cart_id);
    $stmt_check_items->execute();
    $check_items_result = $stmt_check_items->get_result();
    $item_count = $check_items_result->fetch_assoc()['item_count'];
    $has_items = $item_count > 0;

    if ($has_items) {
        // Lấy sản phẩm trong cart
        $sql_items = "SELECT cd.id, sp.ten_san_pham, sp.hinh_anh, cd.quantity, cd.price, sp.id as product_id, 
                             (SELECT SUM(tk.so_luong) FROM ton_kho tk WHERE tk.san_pham_id = sp.id AND tk.so_luong > 0) as max_quantity
                      FROM cart_details cd
                      JOIN san_pham sp ON cd.san_pham_id = sp.id
                      WHERE cd.cart_id = ?";
        $stmt_items = $conn->prepare($sql_items);
        $stmt_items->bind_param("i", $cart_id);
        $stmt_items->execute();
        $result_items = $stmt_items->get_result();
        
        // Tính tổng tiền và lưu thông tin sản phẩm
        $total_price = 0;
        $order_items = [];
        while ($row = $result_items->fetch_assoc()) {
            $subtotal = $row['quantity'] * $row['price'];
            $total_price += $subtotal;
            $order_items[] = $row;
        }
        
        // Lấy danh sách kho
        $sql_kho = "SELECT DISTINCT k.id, k.ten_kho, k.dia_chi
                    FROM cart_details cd
                    JOIN ton_kho tk ON cd.san_pham_id = tk.san_pham_id
                    JOIN kho k ON tk.kho_id = k.id
                    WHERE cd.cart_id = ? 
                      AND tk.so_luong > 0";
        $stmt_kho = $conn->prepare($sql_kho);
        $stmt_kho->bind_param("i", $cart_id);
        $stmt_kho->execute();
        $result_kho = $stmt_kho->get_result();
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giỏ Hàng | Hệ thống Quản lý Kho</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f4f6f9;
        }

        .cart-container {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            margin-bottom: 2rem;
            overflow: hidden;
        }

        .cart-header {
            background: linear-gradient(135deg, #1e3a8a, #3b82f6);
            color: #fff;
            padding: 1.5rem;
            border-radius: 12px 12px 0 0;
        }

        .total-display {
            font-size: 1.25rem;
            font-weight: 600;
            color: #1e3a8a;
            background-color: #e6f0ff;
            padding: 1rem;
            border-radius: 8px;
            text-align: right;
        }

        .product-image {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #e5e7eb;
        }

        .quantity-control {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .quantity-btn {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            border: 1px solid #d1d5db;
            background: #f9fafb;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
        }

        .quantity-btn:hover {
            background: #e5e7eb;
        }

        .quantity-input {
            width: 60px;
            text-align: center;
            border-radius: 8px;
            border: 1px solid #d1d5db;
            padding: 6px;
            font-size: 0.875rem;
        }

        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            margin-bottom: 1.5rem;
        }

        .card-header {
            background: #f9fafb;
            border-bottom: none;
            padding: 1rem;
            border-radius: 12px 12px 0 0;
        }

        .btn-checkout {
            background: linear-gradient(135deg, #22c55e, #16a34a);
            border: none;
            padding: 12px;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .btn-checkout:hover {
            background: linear-gradient(135deg, #16a34a, #15803d);
        }

        .btn-clear-cart {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: #fff;
            border: none;
            padding: 10px;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .btn-clear-cart:hover {
            background: linear-gradient(135deg, #dc2626, #b91c1c);
        }

        .empty-cart {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            min-height: calc(100vh - 100px); /* Trừ chiều cao header/footer nếu có */
            background: #fff;
            text-align: center;
        }

        .empty-cart i {
            font-size: 3.5rem;
            color: #6b7280;
            margin-bottom: 1rem;
        }

        .empty-cart h3 {
            font-size: 1.5rem;
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 0.5rem;
        }

        .empty-cart p {
            font-size: 1rem;
            color: #6b7280;
            margin-bottom: 1.5rem;
        }

        .empty-cart .btn-primary {
            background-color: #3b82f6;
            border: none;
            padding: 0.75rem 1.5rem;
            font-weight: 500;
            border-radius: 8px;
        }

        .empty-cart .btn-primary:hover {
            background-color: #2563eb;
        }

        .product-info {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .product-name {
            font-weight: 600;
            color: #1f2937;
            font-size: 0.95rem;
        }

        .product-code {
            color: #6b7280;
            font-size: 0.8rem;
        }

        .price {
            font-weight: 600;
            color: #16a34a;
        }

        .subtotal {
            font-weight: 700;
            color: #1e3a8a;
        }

        .remove-btn {
            color: #ef4444;
            background: none;
            border: none;
            outline: none;
            padding: 0;
            transition: all 0.3s ease;
        }

        .remove-btn:hover {
            color: #dc2626;
            transform: scale(1.1);
        }

        .payment-method {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px;
            border-radius: 8px;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .payment-method:hover {
            background-color: #f3f4f6;
        }

        .payment-method i {
            font-size: 1.25rem;
        }

        .warehouse-select {
            border-radius: 8px;
            padding: 8px;
            border: 1px solid #d1d5db;
            width: 100%;
            font-size: 0.875rem;
        }

        .warehouse-info {
            font-size: 0.8rem;
            color: #6b7280;
            margin-top: 4px;
        }

        .form-control:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 0.2rem rgba(59, 130, 246, 0.25);
        }

        .form-label {
            font-weight: 500;
            color: #1f2937;
            margin-bottom: 0.25rem;
        }

        .invalid-feedback {
            font-size: 0.75rem;
            display: none;
        }

        .form-control.is-invalid ~ .invalid-feedback {
            display: block;
        }

        .spinner {
            display: none;
            width: 20px;
            height: 20px;
            border: 2px solid #3b82f6;
            border-top: 2px solid transparent;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        @media (max-width: 768px) {
            .cart-container, .card {
                margin-bottom: 1rem;
            }
            .total-display {
                text-align: center;
            }
            .quantity-control {
                justify-content: center;
            }
            .form-control, .warehouse-select {
                font-size: 0.9rem;
            }
            .btn-checkout {
                padding: 10px;
            }
            .empty-cart {
                min-height: calc(100vh - 80px);
                padding: 2rem;
            }
        }
    </style>
</head>
<body>
    <div class="container py-4">
        <?php if (!$has_items): ?>
        <div class="empty-cart">
            <i class="fas fa-shopping-cart"></i>
            <h3>Giỏ hàng của bạn đang trống</h3>
            <p>Hãy thêm sản phẩm để tiếp tục mua sắm</p>
            <a href="index.php" class="btn btn-primary">
                <i class="fas fa-arrow-left me-2"></i>Tiếp tục mua sắm
            </a>
        </div>
        <?php else: ?>
        <div class="row g-3">
            <!-- Giỏ hàng -->
            <div class="col-lg-8">
                <div class="cart-container">
                    <?php if (isset($_SESSION['success'])): ?>
                    <div class="alert alert-success alert-dismissible fade show m-3" role="alert">
                        <i class="fas fa-check-circle me-2"></i>
                        <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    <?php endif; ?>
                    <?php if (isset($_SESSION['error'])): ?>
                    <div class="alert alert-danger alert-dismissible fade show m-3" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    <?php endif; ?>

                    <div class="cart-header">
                        <h4 class="mb-0"><i class="fas fa-shopping-cart me-2"></i>Giỏ hàng của bạn</h4>
                    </div>
                    <div class="p-3">
                        <div class="d-flex justify-content-end mb-3">
                            <button class="btn btn-clear-cart" onclick="clearCart()">
                                <i class="fas fa-trash me-2"></i>Xóa toàn bộ
                            </button>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 100px">Sản phẩm</th>
                                        <th>Thông tin</th>
                                        <th>Đơn giá</th>
                                        <th>Số lượng</th>
                                        <th>Thành tiền</th>
                                        <th style="width: 50px"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($order_items as $item): 
                                        $subtotal = $item['quantity'] * $item['price'];
                                    ?>
                                    <tr data-id="<?php echo $item['id']; ?>" data-price="<?php echo $item['price']; ?>">
                                        <td>
                                            <img src="admincp/modules/quanlychitietsp/uploads/<?php echo $item['hinh_anh']; ?>"
                                                 alt="<?php echo htmlspecialchars($item['ten_san_pham']); ?>"
                                                 class="product-image">
                                        </td>
                                        <td>
                                            <div class="product-info">
                                                <span class="product-name"><?php echo htmlspecialchars($item['ten_san_pham']); ?></span>
                                                <span class="product-code">Mã SP: #<?php echo $item['product_id']; ?></span>
                                                <span class="product-code">Tồn kho: <?php echo $item['max_quantity']; ?></span>
                                            </div>
                                        </td>
                                        <td class="price"><?php echo number_format($item['price'], 0, ',', '.'); ?>₫</td>
                                        <td>
                                            <div class="quantity-control">
                                                <button type="button" class="quantity-btn" 
                                                        onclick="decreaseQuantity(<?php echo $item['id']; ?>, <?php echo $item['max_quantity']; ?>)">-</button>
                                                <input type="number" class="quantity-input" 
                                                       id="quantity-<?php echo $item['id']; ?>" 
                                                       value="<?php echo $item['quantity']; ?>" 
                                                       min="1" max="<?php echo $item['max_quantity']; ?>"
                                                       onchange="updateQuantity(<?php echo $item['id']; ?>, this.value, <?php echo $item['max_quantity']; ?>)">
                                                <button type="button" class="quantity-btn" 
                                                        onclick="increaseQuantity(<?php echo $item['id']; ?>, <?php echo $item['max_quantity']; ?>)">+</button>
                                            </div>
                                        </td>
                                        <td class="subtotal"><?php echo number_format($subtotal, 0, ',', '.'); ?>₫</td>
                                        <td>
                                            <button class="remove-btn" onclick="deleteItem(<?php echo $item['id']; ?>)">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="total-display">
                            Tổng tiền: <span id="total-price"><?php echo number_format($total_price, 0, ',', '.'); ?>₫</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form thanh toán -->
            <div class="col-lg-4">
                <form id="checkout-form">
                    <!-- Thông tin giao hàng -->
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="fas fa-truck me-2"></i>Thông tin giao hàng</h5>
                        </div>
                        <div class="card-body p-3">
                            <div class="mb-3">
                                <label for="fullname" class="form-label">Họ và tên <span class="text-danger">*</span></label>
                                <input type="text" name="fullname" id="fullname" class="form-control" required 
                                       pattern="[A-Za-zÀ-ỹ\s]+" title="Chỉ nhập chữ cái và khoảng trắng"
                                       value="<?php echo htmlspecialchars($user['ten_user']); ?>">
                                <div class="invalid-feedback">Vui lòng nhập tên hợp lệ (chỉ chữ cái và khoảng trắng)</div>
                            </div>
                            <div class="mb-3">
                                <label for="phone" class="form-label">Số điện thoại <span class="text-danger">*</span></label>
                                <input type="tel" name="phone" id="phone" class="form-control" required 
                                       pattern="[0-9]{10}" title="Số điện thoại phải có 10 chữ số"
                                       value="<?php echo htmlspecialchars($user['sodienthoai']); ?>">
                                <div class="invalid-feedback">Số điện thoại phải có 10 chữ số</div>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" name="email" id="email" class="form-control"
                                       value="<?php echo htmlspecialchars($user['email']); ?>">
                                <div class="invalid-feedback">Vui lòng nhập email hợp lệ</div>
                            </div>
                            <div class="mb-3">
                                <label for="address" class="form-label">Địa chỉ <span class="text-danger">*</span></label>
                                <textarea name="address" id="address" class="form-control" rows="2" required><?php echo htmlspecialchars($user['dia_chi']); ?></textarea>
                                <div class="invalid-feedback">Vui lòng nhập địa chỉ</div>
                            </div>
                            <div class="mb-0">
                                <label for="notes" class="form-label">Ghi chú đơn hàng</label>
                                <textarea name="notes" id="notes" class="form-control" rows="2"></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Phương thức thanh toán -->
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="fas fa-credit-card me-2"></i>Phương thức thanh toán</h5>
                        </div>
                        <div class="card-body p-3">
                            <div class="payment-method mb-2">
                                <input type="radio" name="payment_method" id="cod" value="cod" class="form-check-input" checked>
                                <label for="cod" class="form-check-label w-100">
                                    <i class="fas fa-money-bill-wave text-success me-2"></i>Thanh toán khi nhận hàng (COD)
                                </label>
                            </div>
                            <div class="payment-method mb-2">
                                <input type="radio" name="payment_method" id="bank" value="bank" class="form-check-input">
                                <label for="bank" class="form-check-label w-100">
                                    <i class="fas fa-university text-primary me-2"></i>Chuyển khoản ngân hàng
                                </label>
                            </div>
                            <div class="payment-method mb-2">
                                <input type="radio" name="payment_method" id="momo" value="momo" class="form-check-input">
                                <label for="momo" class="form-check-label w-100">
                                    <i class="fas fa-wallet text-danger me-2"></i>Ví MoMo
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Chọn kho giao hàng -->
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="fas fa-warehouse me-2"></i>Chọn kho giao hàng</h5>
                        </div>
                        <div class="card-body p-3">
                            <?php foreach ($order_items as $item): 
                                $product_id = $item['product_id'];
                                // Lấy danh sách kho, ưu tiên kho có số lượng lớn nhất
                                $sql_tonkho = "SELECT tk.kho_id, k.ten_kho, k.dia_chi, tk.so_luong 
                                              FROM ton_kho tk 
                                              JOIN kho k ON tk.kho_id = k.id
                                              WHERE tk.san_pham_id = ? AND tk.so_luong > 0
                                              ORDER BY tk.so_luong DESC";
                                $stmt_tonkho = $conn->prepare($sql_tonkho);
                                $stmt_tonkho->bind_param("i", $product_id);
                                $stmt_tonkho->execute();
                                $result_tonkho = $stmt_tonkho->get_result();
                                $kho_list = [];
                                while ($kho = $result_tonkho->fetch_assoc()) {
                                    $kho_list[] = $kho;
                                }
                                $default_kho_id = !empty($kho_list) ? $kho_list[0]['kho_id'] : '';
                            ?>
                            <div class="mb-3">
                                <label class="form-label"><?php echo htmlspecialchars($item['ten_san_pham']); ?></label>
                                <select name="kho_for_product[<?php echo $product_id; ?>]" class="warehouse-select" required>
                                    <option value="">Chọn kho</option>
                                    <?php foreach ($kho_list as $kho): ?>
                                    <option value="<?php echo $kho['kho_id']; ?>" 
                                            <?php echo $kho['kho_id'] == $default_kho_id ? 'selected' : ''; ?>>
                                        <?php echo $kho['ten_kho']; ?> (Còn <?php echo $kho['so_luong']; ?> sản phẩm)
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                                <div class="warehouse-info">
                                    <i class="fas fa-info-circle me-1"></i>Chọn kho gần bạn để giao hàng nhanh hơn
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-checkout w-100" id="checkout-btn">
                        <i class="fas fa-shopping-bag me-2"></i>Đặt hàng
                        <span class="spinner ms-2"></span>
                    </button>
                </form>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // Định dạng giá tiền
        const formatPrice = (price) => new Intl.NumberFormat('vi-VN').format(parseInt(price)) + '₫';

        // Hàm giảm số lượng
        function decreaseQuantity(cartDetailId, maxQuantity) {
            const input = document.getElementById(`quantity-${cartDetailId}`);
            let currentValue = parseInt(input.value);
            if (currentValue > 1) {
                currentValue--;
                input.value = currentValue;
                updateQuantity(cartDetailId, currentValue, maxQuantity);
            }
        }

        // Hàm tăng số lượng
        function increaseQuantity(cartDetailId, maxQuantity) {
            const input = document.getElementById(`quantity-${cartDetailId}`);
            let currentValue = parseInt(input.value);
            if (currentValue < maxQuantity) {
                currentValue++;
                input.value = currentValue;
                updateQuantity(cartDetailId, currentValue, maxQuantity);
            } else {
                Swal.fire({
                    icon: 'warning',
                    title: 'Số lượng tối đa!',
                    text: `Sản phẩm này chỉ còn ${maxQuantity} trong kho`
                });
            }
        }

        // Hàm cập nhật số lượng
        function updateQuantity(cartDetailId, newQuantity, maxQuantity) {
            newQuantity = parseInt(newQuantity);
            if (newQuantity < 1) newQuantity = 1;
            if (newQuantity > maxQuantity) {
                newQuantity = maxQuantity;
                Swal.fire({
                    icon: 'warning',
                    title: 'Số lượng tối đa!',
                    text: `Sản phẩm này chỉ còn ${maxQuantity} trong kho`
                });
            }

            const row = document.querySelector(`tr[data-id="${cartDetailId}"]`);
            const price = parseInt(row.dataset.price);
            const spinner = document.createElement('span');
            spinner.className = 'spinner';
            spinner.style.display = 'inline-block';
            const button = row.querySelector('.quantity-btn');
            button.appendChild(spinner);

            fetch(`./modules/giaodien/xuly_giohang.php?action=update&id=${cartDetailId}&quantity=${newQuantity}`)
                .then(response => response.json())
                .then(data => {
                    spinner.remove();
                    if (data.success) {
                        // Cập nhật thành tiền của sản phẩm
                        const subtotal = parseInt(data.subtotal);
                        const subtotalElement = row.querySelector('.subtotal');
                        subtotalElement.textContent = formatPrice(subtotal);

                        // Cập nhật tổng tiền
                        const totalPriceElement = document.getElementById('total-price');
                        totalPriceElement.textContent = formatPrice(data.total);

                        // Cập nhật số lượng
                        const quantityInput = document.getElementById(`quantity-${cartDetailId}`);
                        quantityInput.value = newQuantity;
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Lỗi!',
                            text: data.message
                        });
                    }
                })
                .catch(error => {
                    spinner.remove();
                    console.error('Fetch error:', error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Lỗi!',
                        text: 'Có lỗi xảy ra khi cập nhật số lượng'
                    });
                });
        }

        // Hàm xóa sản phẩm
        function deleteItem(cartDetailId) {
            Swal.fire({
                title: 'Xác nhận xóa',
                text: 'Bạn có chắc chắn muốn xóa sản phẩm này?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3b82f6',
                cancelButtonColor: '#ef4444',
                confirmButtonText: 'Xóa',
                cancelButtonText: 'Hủy'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch(`./modules/giaodien/xuly_giohang.php?action=delete&id=${cartDetailId}`)
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Thành công!',
                                    text: data.message,
                                    timer: 1500,
                                    showConfirmButton: false
                                }).then(() => {
                                    location.reload();
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Lỗi!',
                                    text: data.message
                                });
                            }
                        })
                        .catch(error => {
                            console.error('Fetch error:', error);
                            Swal.fire({
                                icon: 'error',
                                title: 'Lỗi!',
                                text: 'Có lỗi xảy ra khi xóa sản phẩm'
                            });
                        });
                }
            });
        }

        // Hàm xóa toàn bộ giỏ hàng
        function clearCart() {
            Swal.fire({
                title: 'Xóa toàn bộ giỏ hàng?',
                text: 'Tất cả sản phẩm trong giỏ hàng sẽ bị xóa!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3b82f6',
                cancelButtonColor: '#ef4444',
                confirmButtonText: 'Xóa tất cả',
                cancelButtonText: 'Hủy'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch(`./modules/giaodien/xuly_giohang.php?action=clear&cart_id=<?php echo $cart_id; ?>`)
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Thành công!',
                                    text: data.message,
                                    timer: 1500,
                                    showConfirmButton: false
                                }).then(() => {
                                    location.reload();
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Lỗi!',
                                    text: data.message
                                });
                            }
                        })
                        .catch(error => {
                            console.error('Fetch error:', error);
                            Swal.fire({
                                icon: 'error',
                                title: 'Lỗi!',
                                text: 'Có lỗi xảy ra khi xóa giỏ hàng'
                            });
                        });
                }
            });
        }

        // Xử lý form thanh toán
        document.getElementById('checkout-form').addEventListener('submit', function(e) {
            e.preventDefault(); // Ngăn submit mặc định

            const btn = document.getElementById('checkout-btn');
            const spinner = btn.querySelector('.spinner');
            btn.disabled = true;
            spinner.style.display = 'inline-block';

            const formData = new FormData(this);

            fetch('./modules/giaodien/xuly_thanhtoan.php', {
                method: 'POST',
                body: formData
            })
                .then(response => response.json())
                .then(data => {
                    btn.disabled = false;
                    spinner.style.display = 'none';

                    if (data.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Thành công!',
                            html: `${data.message}<br>Mã đơn hàng: <strong>${data.order_code}</strong>`,
                            timer: 2000,
                            showConfirmButton: false
                        }).then(() => {
                            location.reload(); // Reload để cập nhật giỏ hàng trống
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Lỗi!',
                            text: data.message
                        });
                    }
                })
                .catch(error => {
                    btn.disabled = false;
                    spinner.style.display = 'none';
                    console.error('Fetch error:', error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Lỗi!',
                        text: 'Có lỗi xảy ra khi đặt hàng'
                    });
                });
        });
    </script>
</body>
</html>