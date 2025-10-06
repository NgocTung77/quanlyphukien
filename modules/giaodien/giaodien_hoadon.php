<?php
session_start();
include("admincp/modules/config.php"); // Kết nối CSDL

// Kiểm tra đăng nhập
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Lấy danh sách đơn hàng
$sql = "SELECT id, order_code, created_at, total_amount, status FROM orders WHERE user_id = ? ORDER BY created_at DESC";
$stmt = $conn->prepare($sql);
if (!$stmt) {
    error_log("Lỗi chuẩn bị truy vấn đơn hàng: " . $conn->error);
    die("Lỗi truy vấn dữ liệu");
}
$stmt->bind_param("i", $user_id);
if (!$stmt->execute()) {
    error_log("Lỗi thực thi truy vấn đơn hàng: " . $stmt->error);
    die("Lỗi truy vấn dữ liệu");
}
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <title>Danh Sách Đơn Hàng</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
        }
        .order-table {
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
            margin-top: 20px;
        }
        .order-table th, .order-table td {
            vertical-align: middle;
            text-align: center;
            padding: 10px;
        }
        .btn-details, .btn-cancel {
            font-size: 0.9rem;
            padding: 5px 10px;
        }
        .status-pending { color: #f39c12; }
        .status-shipped { color: #3498db; }
        .status-delivered { color: #27ae60; }
        .status-cancelled { color: #e74c3c; }
        .status-unknown { color: #6c757d; }
    </style>
</head>
<body>
    <div class="container">
        <h2 class="my-4">Danh Sách Đơn Hàng</h2>
        <div class="order-table">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>MÃ ĐƠN HÀNG</th>
                        <th>NGÀY ĐẶT</th>
                        <th>TỔNG TIỀN</th>
                        <th>TRẠNG THÁI</th>
                        <th>HÀNH ĐỘNG</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result->num_rows > 0) { ?>
                        <?php while ($order = $result->fetch_assoc()) { ?>
                            <tr>
                                <td>#<?php echo htmlspecialchars($order['order_code']); ?></td>
                                <td><?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?></td>
                                <td><?php echo number_format($order['total_amount'], 0, ',', '.'); ?>đ</td>
                                <td class="status-<?php echo strtolower($order['status'] ?: 'unknown'); ?>">
                                    <?php
                                    // Ghi log trạng thái để debug
                                    error_log("Hiển thị đơn hàng ID: {$order['id']}, order_code: {$order['order_code']}, status: " . ($order['status'] ?: 'null'));
                                    // Hiển thị trạng thái
                                    $status = $order['status'] ?: 'unknown';
                                    switch ($status) {
                                        case 'pending':
                                            echo 'Phê duyệt';
                                            break;
                                        case 'shipped':
                                            echo 'Đang giao';
                                            break;
                                        case 'delivered':
                                            echo 'Hoàn thành';
                                            break;
                                        case 'cancelled':
                                            echo 'Hủy';
                                            break;
                                        default:
                                            echo 'Không xác định';
                                            error_log("Trạng thái không hợp lệ cho đơn hàng ID: {$order['id']}, status: " . ($order['status'] ?: 'null'));
                                    }
                                    ?>
                                </td>
                                <td>
                                    <button class="btn btn-primary btn-details" data-order-id="<?php echo $order['id']; ?>" data-bs-toggle="modal" data-bs-target="#orderDetailsModal">
                                        <i class="fas fa-eye"></i> Xem chi tiết
                                    </button>
                                    <?php if ($order['status'] == 'pending') { ?>
                                        <button class="btn btn-danger btn-cancel" onclick="cancelOrder(<?php echo $order['id']; ?>)">
                                            <i class="fas fa-times"></i> Hủy
                                        </button>
                                    <?php } ?>
                                </td>
                            </tr>
                        <?php } ?>
                    <?php } else { ?>
                        <tr>
                            <td colspan="5" class="text-center">Không có đơn hàng nào</td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Xem Chi Tiết Đơn Hàng -->
    <div class="modal fade" id="orderDetailsModal" tabindex="-1" aria-labelledby="orderDetailsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="orderDetailsModalLabel">Chi Tiết Đơn Hàng</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="orderDetailsContent">
                        <p>Đang tải thông tin...</p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // Hiển thị chi tiết đơn hàng
        $(document).on('click', '.btn-details', function() {
            const orderId = $(this).data('order-id');
            $('#orderDetailsModalLabel').text(`Chi Tiết Đơn Hàng #${orderId}`);
            $('#orderDetailsContent').html('<p>Đang tải thông tin...</p>');

            $.ajax({
                url: './modules/giaodien/xuly_donhang.php',
                method: 'GET',
                data: { action: 'details', order_id: orderId },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        const order = response.data;
                        let html = `
                            <p><strong>Mã Đơn Hàng:</strong> #${order.order_code}</p>
                            <p><strong>Ngày Đặt:</strong> ${order.created_at}</p>
                            <p><strong>Trạng Thái:</strong> ${
                                order.status == 'pending' ? 'Phê duyệt' :
                                order.status == 'shipped' ? 'Đang giao' :
                                order.status == 'delivered' ? 'Hoàn thành' :
                                order.status == 'cancelled' ? 'Hủy' : 'Không xác định'
                            }</p>
                            <p><strong>Họ Tên:</strong> ${order.fullname}</p>
                            <p><strong>Địa Chỉ:</strong> ${order.address}</p>
                            <p><strong>Số Điện Thoại:</strong> ${order.phone}</p>
                            ${order.email ? `<p><strong>Email:</strong> ${order.email}</p>` : ''}
                            <p><strong>Phương Thức Thanh Toán:</strong> ${
                                order.payment_method == 'cod' ? 'Thanh toán khi nhận hàng' :
                                order.payment_method == 'bank' ? 'Chuyển khoản ngân hàng' :
                                order.payment_method == 'momo' ? 'MoMo' : 'Không xác định'
                            }</p>
                            <h6>Chi Tiết Sản Phẩm</h6>
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Sản Phẩm</th>
                                        <th>Kho</th>
                                        <th>Số Lượng</th>
                                        <th>Giá</th>
                                        <th>Tổng</th>
                                    </tr>
                                </thead>
                                <tbody>
                        `;
                        order.details.forEach(item => {
                            html += `
                                <tr>
                                    <td>${item.product_name}</td>
                                    <td>${item.kho_id ? `Kho #${item.kho_id}` : 'Chưa xác định'}</td>
                                    <td>${item.quantity}</td>
                                    <td>${new Intl.NumberFormat('vi-VN').format(item.price)} VNĐ</td>
                                    <td>${new Intl.NumberFormat('vi-VN').format(item.subtotal)} VNĐ</td>
                                </tr>
                            `;
                        });
                        html += `
                                </tbody>
                            </table>
                            <p><strong>Phí Vận Chuyển:</strong> ${new Intl.NumberFormat('vi-VN').format(order.shipping_fee)} VNĐ</p>
                            <p><strong>Giảm Giá:</strong> ${new Intl.NumberFormat('vi-VN').format(order.discount)} VNĐ</p>
                            <p><strong>Tổng Tiền:</strong> ${new Intl.NumberFormat('vi-VN').format(order.total_amount)} VNĐ</p>
                        `;
                        $('#orderDetailsContent').html(html);
                    } else {
                        $('#orderDetailsContent').html(`<p class="text-danger">${response.message}</p>`);
                    }
                },
                error: function() {
                    $('#orderDetailsContent').html('<p class="text-danger">Lỗi khi tải chi tiết đơn hàng.</p>');
                }
            });
        });

        // Hủy đơn hàng
        function cancelOrder(orderId) {
            Swal.fire({
                title: 'Xác nhận hủy đơn hàng',
                text: 'Bạn có chắc chắn muốn hủy đơn hàng này?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Hủy đơn hàng',
                cancelButtonText: 'Không'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: './modules/giaodien/xuly_donhang.php',
                        method: 'GET',
                        data: { action: 'cancel', order_id: orderId },
                        dataType: 'json',
                        success: function(response) {
                            if (response.success) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Thành công',
                                    text: response.message,
                                    showConfirmButton: false,
                                    timer: 1500
                                }).then(() => {
                                    location.reload();
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Lỗi',
                                    text: response.message
                                });
                            }
                        },
                        error: function() {
                            Swal.fire({
                                icon: 'error',
                                title: 'Lỗi',
                                text: 'Có lỗi xảy ra khi hủy đơn hàng.'
                            });
                        }
                    });
                }
            });
        }
    </script>
</body>
</html>

<?php
$stmt->close();
$conn->close();
?>