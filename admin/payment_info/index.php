<?php
$page_title = 'Quản Lý Thông Tin Thanh Toán';
$current_page = 'payment_info';

include '../Layout/header_sub.php';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add':
                $bank_name = $_POST['bank_name'];
                $account_number = $_POST['account_number'];
                $account_holder = $_POST['account_holder'];
                $bank_branch = $_POST['bank_branch'];
                $is_active = isset($_POST['is_active']) ? 1 : 0;

                $sql = "INSERT INTO payment_info (bank_name, account_number, account_holder, bank_branch, is_active) VALUES (?, ?, ?, ?, ?)";
                execute($sql, [$bank_name, $account_number, $account_holder, $bank_branch, $is_active]);
                break;

            case 'update':
                $id = $_POST['id'];
                $bank_name = $_POST['bank_name'];
                $account_number = $_POST['account_number'];
                $account_holder = $_POST['account_holder'];
                $bank_branch = $_POST['bank_branch'];
                $is_active = isset($_POST['is_active']) ? 1 : 0;

                $sql = "UPDATE payment_info SET bank_name = ?, account_number = ?, account_holder = ?, bank_branch = ?, is_active = ? WHERE id = ?";
                execute($sql, [$bank_name, $account_number, $account_holder, $bank_branch, $is_active, $id]);
                break;

            case 'delete':
                $id = $_POST['id'];
                $sql = "DELETE FROM payment_info WHERE id = ?";
                execute($sql, [$id]);
                break;
        }

        // Redirect to refresh the page
        header('Location: index.php');
        exit;
    }
}

// Get all payment info
$sql = "SELECT * FROM payment_info ORDER BY is_active DESC, created_at DESC";
$paymentInfos = executeResult($sql);
?>

<!-- Page Header -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm bg-gradient-primary">
            <div class="card-body p-4">
                <div class="row align-items-center">
                    <div class="col">
                        <h1 class="h3 text-white mb-0">
                            <i class="bi bi-credit-card me-2"></i>
                            Quản Lý Thông Tin Thanh Toán
                        </h1>
                        <p class="text-white-50 mb-0">Quản lý thông tin tài khoản ngân hàng cho thanh toán</p>
                    </div>
                    <div class="col-auto">
                        <button class="btn btn-light" data-bs-toggle="modal" data-bs-target="#addPaymentModal">
                            <i class="bi bi-plus-circle me-1"></i>
                            Thêm Thông Tin Thanh Toán
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Payment Info Cards -->
<div class="row g-4">
    <?php foreach ($paymentInfos as $info): ?>
        <div class="col-lg-6 col-xl-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="bi bi-bank me-2 text-primary"></i>
                            <?= htmlspecialchars($info['bank_name']) ?>
                        </h5>
                        <div class="dropdown">
                            <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                <i class="bi bi-three-dots"></i>
                            </button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="#" onclick="editPayment(<?= $info['id'] ?>)">
                                        <i class="bi bi-pencil me-2"></i>Chỉnh sửa
                                    </a></li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li><a class="dropdown-item text-danger" href="#" onclick="deletePayment(<?= $info['id'] ?>)">
                                        <i class="bi bi-trash me-2"></i>Xóa
                                    </a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-person-circle me-2 text-muted"></i>
                                <div>
                                    <small class="text-muted d-block">Chủ tài khoản</small>
                                    <strong><?= htmlspecialchars($info['account_holder']) ?></strong>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-credit-card me-2 text-muted"></i>
                                <div>
                                    <small class="text-muted d-block">Số tài khoản</small>
                                    <strong class="font-monospace"><?= htmlspecialchars($info['account_number']) ?></strong>
                                </div>
                            </div>
                        </div>
                        <?php if ($info['bank_branch']): ?>
                            <div class="col-12">
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-geo-alt me-2 text-muted"></i>
                                    <div>
                                        <small class="text-muted d-block">Chi nhánh</small>
                                        <span><?= htmlspecialchars($info['bank_branch']) ?></span>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="card-footer bg-white border-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="badge <?= $info['is_active'] ? 'bg-success' : 'bg-secondary' ?>">
                            <?= $info['is_active'] ? 'Đang sử dụng' : 'Không sử dụng' ?>
                        </span>
                        <small class="text-muted">
                            Cập nhật: <?= date('d/m/Y H:i', strtotime($info['updated_at'])) ?>
                        </small>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<!-- Add Payment Modal -->
<div class="modal fade" id="addPaymentModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-plus-circle me-2"></i>
                    Thêm Thông Tin Thanh Toán
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <input type="hidden" name="action" value="add">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="bank_name" class="form-label">Tên ngân hàng *</label>
                        <input type="text" class="form-control" id="bank_name" name="bank_name" required>
                    </div>
                    <div class="mb-3">
                        <label for="account_number" class="form-label">Số tài khoản *</label>
                        <input type="text" class="form-control" id="account_number" name="account_number" required>
                    </div>
                    <div class="mb-3">
                        <label for="account_holder" class="form-label">Chủ tài khoản *</label>
                        <input type="text" class="form-control" id="account_holder" name="account_holder" required>
                    </div>
                    <div class="mb-3">
                        <label for="bank_branch" class="form-label">Chi nhánh</label>
                        <input type="text" class="form-control" id="bank_branch" name="bank_branch">
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="is_active" name="is_active" checked>
                        <label class="form-check-label" for="is_active">
                            Đang sử dụng
                        </label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-primary">Thêm</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Payment Modal -->
<div class="modal fade" id="editPaymentModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-pencil me-2"></i>
                    Chỉnh Sửa Thông Tin Thanh Toán
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <input type="hidden" name="action" value="update">
                <input type="hidden" name="id" id="edit_id">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_bank_name" class="form-label">Tên ngân hàng *</label>
                        <input type="text" class="form-control" id="edit_bank_name" name="bank_name" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_account_number" class="form-label">Số tài khoản *</label>
                        <input type="text" class="form-control" id="edit_account_number" name="account_number" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_account_holder" class="form-label">Chủ tài khoản *</label>
                        <input type="text" class="form-control" id="edit_account_holder" name="account_holder" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_bank_branch" class="form-label">Chi nhánh</label>
                        <input type="text" class="form-control" id="edit_bank_branch" name="bank_branch">
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="edit_is_active" name="is_active">
                        <label class="form-check-label" for="edit_is_active">
                            Đang sử dụng
                        </label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-primary">Cập nhật</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function editPayment(id) {
        // Fetch payment info via AJAX
        fetch(`ajax.php?action=get_payment&id=${id}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const info = data.payment_info;
                    document.getElementById('edit_id').value = info.id;
                    document.getElementById('edit_bank_name').value = info.bank_name;
                    document.getElementById('edit_account_number').value = info.account_number;
                    document.getElementById('edit_account_holder').value = info.account_holder;
                    document.getElementById('edit_bank_branch').value = info.bank_branch;
                    document.getElementById('edit_is_active').checked = info.is_active == 1;

                    new bootstrap.Modal(document.getElementById('editPaymentModal')).show();
                }
            });
    }

    function deletePayment(id) {
        if (confirm('Bạn có chắc chắn muốn xóa thông tin thanh toán này?')) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.innerHTML = `
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="id" value="${id}">
        `;
            document.body.appendChild(form);
            form.submit();
        }
    }
</script>

