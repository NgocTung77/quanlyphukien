<?php


// Kết nối database
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "quan_ly_kho";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

// Kiểm tra đăng nhập
if (!isset($_SESSION['user_id'])) {
    $_SESSION['error'] = "Bạn cần đăng nhập để xem đơn hàng.";
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Lấy danh sách đơn hàng của user
$sql_orders = "SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC";
$stmt_orders = $conn->prepare($sql_orders);
$stmt_orders->bind_param("i", $user_id);
$stmt_orders->execute();
$orders_result = $stmt_orders->get_result();

// Khởi tạo biến để lưu thông tin chi tiết đơn hàng nếu có
$order = null;
$order_details = null;

// Nếu có order_id trong URL thì lấy chi tiết đơn hàng
if (isset($_GET['order_id'])) {
    $order_id = intval($_GET['order_id']);
    
    // Kiểm tra đơn hàng này có thuộc về user hay không
    $sql_order = "SELECT * FROM orders WHERE id = ? AND user_id = ?";
    $stmt_order = $conn->prepare($sql_order);
    $stmt_order->bind_param("ii", $order_id, $user_id);
    $stmt_order->execute();
    $result_order = $stmt_order->get_result();
    
    if ($result_order->num_rows > 0) {
        $order = $result_order->fetch_assoc();
        
        // Lấy chi tiết đơn hàng
        $sql_details = "SELECT * FROM order_details WHERE order_id = ?";
        $stmt_details = $conn->prepare($sql_details);
        $stmt_details->bind_param("i", $order_id);
        $stmt_details->execute();
        $order_details = $stmt_details->get_result();
    } else {
        $_SESSION['error'] = "Không tìm thấy đơn hàng của bạn.";
        header("Location: index.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đơn hàng của tôi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <style>
        :root {
            --primary-color: #4e73df;
            --secondary-color: #858796;
            --success-color: #1cc88a;
            --info-color: #36b9cc;
            --warning-color: #f6c23e;
            --danger-color: #e74a3b;
            --spacing-unit: 1.5rem;
        }

        body {
            background-color: #f8f9fc;
            font-family: 'Nunito', sans-serif;
            line-height: 1.6;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: var(--spacing-unit);
        }

        .main-content {
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
            overflow: hidden;
        }

        .section-header {
            background: linear-gradient(135deg, var(--primary-color), #2e59d9);
            color: white;
            padding: calc(var(--spacing-unit) * 1.5);
            margin-bottom: var(--spacing-unit);
        }

        .section-body {
            padding: var(--spacing-unit);
        }

        .section-title {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 0;
        }

        .table th {
            background-color: #f8f9fc;
            color: var(--secondary-color);
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.1em;
            padding: 1rem;
            border-bottom: 2px solid #e3e6f0;
        }

        .table td {
            vertical-align: middle;
            padding: 1rem;
            border-bottom: 1px solid #e3e6f0;
        }

        .table tr:hover {
            background-color: rgba(78, 115, 223, 0.05);
            transform: translateY(-1px);
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .status-badge {
            padding: 0.5em 1em;
            font-size: 0.875rem;
            font-weight: 600;
            border-radius: 50px;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .status-pending {
            background-color: #fff3cd;
            color: #856404;
            border: 1px solid #ffeeba;
        }

        .status-shipped {
            background-color: #cce5ff;
            color: #004085;
            border: 1px solid #b8daff;
        }

        .status-delivered {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .status-cancelled {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .status-unknown {
            background-color: #e9ecef;
            color: #6c757d;
            border: 1px solid #dee2e6;
        }

        .order-timeline {
            background: #f8f9fc;
            padding: 1.5rem;
            border-radius: 8px;
        }

        .timeline {
            display: flex;
            justify-content: space-between;
            position: relative;
            padding: 1rem 0;
        }

        .timeline::before {
            content: '';
            position: absolute;
            top: 20px;
            left: 0;
            right: 0;
            height: 4px;
            background: #e3e6f0;
        }

        .timeline-step {
            flex: 1;
            text-align: center;
            position: relative;
            z-index: 1;
        }

        .timeline-icon {
            width: 40px;
            height: 40px;
            background: #e3e6f0;
            color: #858796;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 0.5rem;
            font-size: 1.2rem;
            transition: all 0.3s;
        }

        .timeline-step.active .timeline-icon {
            background: var(--primary-color);
            color: white;
        }

        .timeline-step.completed .timeline-icon {
            background: var(--success-color);
            color: white;
        }

        .timeline-title {
            font-size: 0.9rem;
            font-weight: 600;
            margin-bottom: 0.25rem;
        }

        .timeline-desc {
            font-size: 0.8rem;
            color: #6c757d;
            margin-bottom: 0.25rem;
        }

        .timeline-time {
            font-size: 0.75rem;
            color: #858796;
        }

        .product-card {
            transition: all 0.3s;
        }

        .product-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 16px rgba(0,0,0,0.1);
        }

        .product-image-container {
            position: relative;
            width: 100px;
            height: 100px;
            overflow: hidden;
            border-radius: 8px;
        }

        .product-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s;
        }

        .product-image:hover {
            transform: scale(1.1);
        }

        .product-name {
            font-size: 1rem;
            font-weight: 600;
            color: #1f2937;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 600;
            padding: 0.5rem 1rem;
            background-color: #f8f9fc;
            border-radius: 8px;
            transition: all 0.2s;
        }

        .back-link:hover {
            color: #2e59d9;
            background-color: #e3e6f0;
        }

        .btn-primary, .btn-outline-success, .btn-outline-info {
            border-radius: 8px;
            padding: 0.5rem 1rem;
            transition: all 0.3s ease;
        }

        .btn-primary:hover, .btn-outline-success:hover, .btn-outline-info:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }

        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.9);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            transition: opacity 0.3s ease-out;
        }

        .loading-spinner {
            width: 50px;
            height: 50px;
            border: 5px solid #f3f3f3;
            border-top: 5px solid var(--primary-color);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        @media (max-width: 768px) {
            .container {
                padding: calc(var(--spacing-unit) / 2);
            }
            .table {
                font-size: 0.9rem;
            }
            .table th, .table td {
                padding: 0.75rem 0.5rem;
            }
            .timeline {
                flex-direction: column;
                align-items: flex-start;
            }
            .timeline::before {
                left: 20px;
                top: 0;
                bottom: 0;
                width: 4px;
            }
            .timeline-step {
                display: flex;
                align-items: center;
                margin-bottom: 1rem;
                text-align: left;
            }
            .timeline-icon {
                margin: 0 1rem 0 0;
            }
            .product-card {
                flex-direction: column;
                align-items: flex-start;
            }
            .product-image-container {
                width: 80px;
                height: 80px;
            }
        }
    </style>
</head>
<body>
<div class="loading-overlay" id="loadingOverlay">
    <div class="loading-spinner"></div>
</div>

<div class="container">
    <div class="main-content">
        <div class="section-header">
            <h2 class="section-title">
                <i class="fas fa-shopping-bag me-2"></i>Danh sách đơn hàng của bạn
            </h2>
        </div>
        <div class="section-body">
            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle me-2"></i><?= $_SESSION['error']; unset($_SESSION['error']); ?>
                </div>
            <?php endif; ?>
            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle me-2"></i><?= $_SESSION['success']; unset($_SESSION['success']); ?>
                </div>
            <?php endif; ?>

            <div class="table-container">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Mã đơn hàng</th>
                                <th>Ngày đặt</th>
                                <th>Tổng tiền</th>
                                <th>Trạng thái</th>
                                <th>Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $orders_result->fetch_assoc()): ?>
                                <tr <?= (isset($_GET['order_id']) && $_GET['order_id'] == $row['id']) ? 'class="highlight"' : '' ?>>
                                    <td><?= htmlspecialchars($row['order_code']) ?></td>
                                    <td><?= date('d/m/Y H:i', strtotime($row['created_at'])) ?></td>
                                    <td class="fw-bold text-primary"><?= number_format($row['total_amount'], 0, ',', '.') ?>đ</td>
                                    <td>
                                        <?php
                                        // Chuẩn hóa trạng thái
                                        $status = trim(strtolower($row['status'] ?? ''));
                                        // Ghi log trạng thái để debug
                                        error_log("Hiển thị đơn hàng ID: {$row['id']}, order_code: {$row['order_code']}, status: " . ($status ?: 'empty'));
                                        ?>
                                        <span class="status-badge status-<?= $status ?: 'unknown' ?>">
                                            <?php
                                            switch ($status) {
                                                case 'pending':
                                                    echo '<i class="fas fa-clock me-1"></i>Chờ xác nhận';
                                                    break;
                                                case 'shipped':
                                                    echo '<i class="fas fa-truck me-1"></i>Đang giao';
                                                    break;
                                                case 'delivered':
                                                    echo '<i class="fas fa-check-circle me-1"></i>Hoàn thành';
                                                    break;
                                                case 'cancelled':
                                                    echo '<i class="fas fa-times-circle me-1"></i>Đã hủy';
                                                    break;
                                                default:
                                                    echo '<i class="fas fa-question-circle me-1"></i>Không xác định';
                                                    error_log("Trạng thái không hợp lệ cho đơn hàng ID: {$row['id']}, status: " . ($status ?: 'empty'));
                                            }
                                            ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="index.php?xem=donhangnguoidung&order_id=<?= $row['id'] ?>" 
                                           class="btn btn-primary btn-sm me-1">
                                            <i class="fas fa-eye me-1"></i>Xem chi tiết
                                        </a>
                                        <?php if ($status === 'pending'): ?>
                                            <button onclick="cancelOrder(<?= $row['id'] ?>)" 
                                                    class="btn btn-outline-danger btn-sm">
                                                <i class="fas fa-times me-1"></i>Hủy
                                            </button>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <?php if ($order && $order_details): ?>
                <a href="index.php?xem=donhangnguoidung" class="back-link mb-3">
                    <i class="fas fa-arrow-left me-2"></i>Quay lại danh sách đơn hàng
                </a>

                <div class="order-details">
                    <h3 class="section-title mb-4">Chi tiết đơn hàng: <?= htmlspecialchars($order['order_code']) ?></h3>

                    <!-- Timeline trạng thái -->
                    <div class="order-timeline mb-4">
                        <div class="timeline">
                            <?php
                            $statuses = [
                                ['key' => 'pending', 'label' => 'Chờ xác nhận', 'icon' => 'fa-clock', 'desc' => 'Đơn hàng đã được đặt'],
                                ['key' => 'shipped', 'label' => 'Đang giao', 'icon' => 'fa-truck', 'desc' => 'Đơn hàng đang được vận chuyển'],
                                ['key' => 'delivered', 'label' => 'Hoàn thành', 'icon' => 'fa-check-circle', 'desc' => 'Đơn hàng đã giao thành công'],
                                ['key' => 'cancelled', 'label' => 'Đã hủy', 'icon' => 'fa-times-circle', 'desc' => 'Đơn hàng đã bị hủy']
                            ];
                            // Log trạng thái để debug
                            error_log("Timeline đơn hàng ID: {$order['id']}, order_code: {$order['order_code']}, status: " . ($order['status'] ?? 'empty'));
                            // Xác định trạng thái hiện tại
                            $currentStatusIndex = array_search(strtolower($order['status'] ?? ''), array_column($statuses, 'key'));
                            if ($currentStatusIndex === false) {
                                $currentStatusIndex = -1;
                                error_log("Trạng thái không hợp lệ trong timeline đơn hàng ID: {$order['id']}, status: " . ($order['status'] ?? 'empty'));
                            }
                            foreach ($statuses as $index => $status):
                                $isActive = $index <= $currentStatusIndex && $order['status'] !== 'cancelled' || $status['key'] === 'cancelled' && $order['status'] === 'cancelled';
                                $isCompleted = $index < $currentStatusIndex && $order['status'] !== 'cancelled' || $status['key'] === 'cancelled' && $order['status'] === 'cancelled';
                            ?>
                                <div class="timeline-step <?= $isActive ? 'active' : '' ?> <?= $isCompleted ? 'completed' : '' ?>">
                                    <div class="timeline-icon">
                                        <i class="fas <?= $status['icon'] ?>"></i>
                                    </div>
                                    <div class="timeline-content">
                                        <h6 class="timeline-title"><?= $status['label'] ?></h6>
                                        <p class="timeline-desc"><?= $status['desc'] ?></p>
                                        <p class="timeline-time"><?= $isActive ? date('d/m/Y H:i', strtotime($order['created_at'])) : '' ?></p>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Thông tin đơn hàng -->
                    <div class="accordion mb-4" id="orderInfoAccordion">
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingInfo">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" 
                                        data-bs-target="#collapseInfo" aria-expanded="true" aria-controls="collapseInfo">
                                    <i class="fas fa-info-circle me-2"></i>Thông tin đơn hàng
                                </button>
                            </h2>
                            <div id="collapseInfo" class="accordion-collapse collapse show" aria-labelledby="headingInfo">
                                <div class="accordion-body">
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <p><i class="fas fa-calendar me-2"></i><strong>Ngày đặt:</strong> <?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></p>
                                            <p><i class="fas fa-user me-2"></i><strong>Họ tên:</strong> <?= htmlspecialchars($order['fullname']) ?></p>
                                            <p><i class="fas fa-map-marker-alt me-2"></i><strong>Địa chỉ:</strong> <?= htmlspecialchars($order['address']) ?></p>
                                        </div>
                                        <div class="col-md-6">
                                            <p><i class="fas fa-credit-card me-2"></i><strong>Thanh toán:</strong> <?= htmlspecialchars($order['payment_method']) ?></p>
                                            <p><i class="fas fa-money-bill-wave me-2"></i><strong>Tổng tiền:</strong> <?= number_format($order['total_amount'], 0, ',', '.') ?>đ</p>
                                            <p><i class="fas fa-info-circle me-2"></i><strong>Trạng thái:</strong> 
                                                <span class="status-badge status-<?= strtolower($order['status'] ?: 'unknown') ?>">
                                                    <?php
                                                    $status = trim(strtolower($order['status'] ?? ''));
                                                    switch ($status) {
                                                        case 'pending':
                                                            echo 'Chờ xác nhận';
                                                            break;
                                                        case 'shipped':
                                                            echo 'Đang giao';
                                                            break;
                                                        case 'delivered':
                                                            echo 'Hoàn thành';
                                                            break;
                                                        case 'cancelled':
                                                            echo 'Đã hủy';
                                                            break;
                                                        default:
                                                            echo 'Không xác định';
                                                            error_log("Trạng thái không hợp lệ trong chi tiết đơn hàng ID: {$order['id']}, status: " . ($status ?: 'empty'));
                                                    }
                                                    ?>
                                                </span>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Danh sách sản phẩm -->
                    <h4 class="section-title mb-4"><i class="fas fa-boxes me-2"></i>Sản phẩm trong đơn hàng</h4>
                    <div class="row g-3">
                        <?php while ($item = $order_details->fetch_assoc()): ?>
                            <div class="col-12">
                                <div class="card product-card shadow-sm">
                                    <div class="card-body d-flex align-items-center">
                                        <div class="product-image-container me-3">
                                            <img src="admincp/modules/quanlychitietsp/uploads/<?= htmlspecialchars($item['product_image']) ?>" 
                                                 alt="<?= htmlspecialchars($item['product_name']) ?>" 
                                                 class="product-image">
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="product-name mb-1"><?= htmlspecialchars($item['product_name']) ?></h6>
                                            <p class="text-muted mb-1">Số lượng: <?= $item['quantity'] ?></p>
                                            <p class="text-muted mb-1">Đơn giá: <?= number_format($item['price'], 0, ',', '.') ?>đ</p>
                                            <p class="fw-bold text-primary mb-0">Thành tiền: <?= number_format($item['subtotal'], 0, ',', '.') ?>đ</p>
                                        </div>
                                        <div>
                                            <?php if (isset($item['product_id'])): ?>
                                                <a href="index.php?xem=sanpham&id=<?= $item['product_id'] ?>" 
                                                   class="btn btn-outline-success btn-sm">
                                                    <i class="fas fa-shopping-cart me-1"></i>Mua lại
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>

                    <!-- Nút hành động -->
                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <button class="btn btn-outline-primary" onclick="showSupportPopup()">
                            <i class="fas fa-headset me-1"></i>Liên hệ hỗ trợ
                        </button>
                        <button class="btn btn-outline-info" onclick="trackOrder(<?= $order['id'] ?>)">
                            <i class="fas fa-truck me-1"></i>Theo dõi giao hàng
                        </button>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // Loading animation
    window.addEventListener('load', function() {
        const loadingOverlay = document.getElementById('loadingOverlay');
        loadingOverlay.style.opacity = '0';
        setTimeout(() => {
            loadingOverlay.style.display = 'none';
        }, 300);
    });

    // Hủy đơn hàng
    function cancelOrder(orderId) {
        Swal.fire({
            title: 'Xác nhận hủy đơn hàng',
            text: 'Bạn có chắc chắn muốn hủy đơn hàng này?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Hủy đơn',
            cancelButtonText: 'Giữ lại'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch(`./modules/giaodien/xuly_donhang.php?action=cancel&order_id=${orderId}`, {
                    method: 'POST'
                })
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
                        text: 'Có lỗi xảy ra khi hủy đơn hàng'
                    });
                });
            }
        });
    }

    // Liên hệ hỗ trợ
    function showSupportPopup() {
        Swal.fire({
            title: 'Liên hệ hỗ trợ',
            html: `
                <p><i class="fas fa-phone me-2"></i>Hotline: 1800-1234</p>
                <p><i class="fas fa-envelope me-2"></i>Email: support@shop.com</p>
                <p><i class="fas fa-clock me-2"></i>Thời gian: 8:00 - 17:00, Thứ 2 - Thứ 6</p>
            `,
            icon: 'info',
            confirmButtonText: 'Đóng'
        });
    }

    // Theo dõi giao hàng (giả lập)
    function trackOrder(orderId) {
        Swal.fire({
            title: 'Theo dõi giao hàng',
            html: `
                <p>Đơn hàng đang ở trạng thái: <strong>${document.querySelector('.status-badge').textContent}</strong></p>
                <p>Vui lòng liên hệ hỗ trợ để biết thêm chi tiết.</p>
            `,
            icon: 'info',
            confirmButtonText: 'Đóng'
        });
    }
</script>
</body>
</html>
<?php
$stmt_orders->close();
if (isset($stmt_order)) $stmt_order->close();
if (isset($stmt_details)) $stmt_details->close();
$conn->close();
?>