<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><?= htmlspecialchars($title) ?></h2>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createCategoryModal">
            <i class="bi bi-plus-circle"></i> Thêm danh mục mới
        </button>
    </div>

    <!-- Thông báo -->
    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php
            $message = match($_GET['success']) {
                'created' => 'Tạo danh mục thành công!',
                'updated' => 'Cập nhật danh mục thành công!',
                'deleted' => 'Xóa danh mục thành công!',
                default => 'Thao tác thành công!'
            };
            echo $message;
            ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?php
            $message = match($_GET['error']) {
                'has_articles' => 'Không thể xóa danh mục có bài viết!',
                'missing_fields' => 'Vui lòng điền đầy đủ thông tin!',
                'slug_exists' => 'Slug đã tồn tại!',
                default => 'Có lỗi xảy ra!'
            };
            echo $message;
            ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
<!-- Modal Xóa danh mục -->
<div class="modal fade" id="deleteCategoryModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-exclamation-triangle text-danger"></i> Xác nhận xóa danh mục</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Bạn có chắc chắn muốn xóa danh mục <strong id="deleteCategoryName"></strong>?</p>
                <p class="text-danger mb-0">
                    <i class="bi bi-exclamation-triangle"></i> 
                    Hành động này không thể hoàn tác!
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                <form id="deleteCategoryForm" method="POST" class="d-inline">
                    <input type="hidden" name="csrf" value="<?= $csrf ?>">
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-trash"></i> Xóa danh mục
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- Modal Thêm danh mục -->
<div class="modal fade" id="createCategoryModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="<?= BASE_URL ?>/admin/categories/create" id="createCategoryForm">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-plus-circle"></i> Thêm danh mục mới</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="csrf" value="<?= $csrf ?>">
                    
                    <div class="mb-3">
                        <label for="create_name" class="form-label">Tên danh mục <span class="text-danger">*</span></label>
                        <input type="text" 
                               class="form-control" 
                               id="create_name" 
                               name="name" 
                               required
                               placeholder="Ví dụ: Công nghệ">
                        <div class="form-text">Tên hiển thị của danh mục</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="create_slug" class="form-label">Slug <span class="text-danger">*</span></label>
                        <input type="text" 
                               class="form-control" 
                               id="create_slug" 
                               name="slug" 
                               required
                               placeholder="cong-nghe">
                        <div class="form-text">URL thân thiện (chỉ dùng chữ thường, số và dấu gạch ngang)</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle"></i> Tạo danh mục
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Sửa danh mục -->
<div class="modal fade" id="editCategoryModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" id="editCategoryForm">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-pencil"></i> Chỉnh sửa danh mục</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="csrf" value="<?= $csrf ?>">
                    
                    <div class="mb-3">
                        <label for="edit_name" class="form-label">Tên danh mục <span class="text-danger">*</span></label>
                        <input type="text" 
                               class="form-control" 
                               id="edit_name" 
                               name="name" 
                               required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="edit_slug" class="form-label">Slug <span class="text-danger">*</span></label>
                        <input type="text" 
                               class="form-control" 
                               id="edit_slug" 
                               name="slug" 
                               required>
                        <div class="form-text">Thay đổi slug có thể ảnh hưởng đến SEO</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle"></i> Cập nhật
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
    <!-- Bảng danh sách danh mục -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0"><i class="bi bi-folder"></i> Danh sách danh mục (<?= count($categories) ?>)</h5>
        </div>
        <div class="card-body">
            <?php if (empty($categories)): ?>
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-folder-x" style="font-size: 3rem;"></i>
                    <p class="mt-3">Chưa có danh mục nào</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 5%">ID</th>
                                <th style="width: 30%">Tên danh mục</th>
                                <th style="width: 25%">Slug</th>
                                <th style="width: 25%" class="text-center">Số bài viết</th>
                                <th style="width: 20%" class="text-center">Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($categories as $category): ?>
                                <tr>
                                    <td><?= $category['id'] ?></td>
                                    <td>
                                        <strong><?= htmlspecialchars($category['name']) ?></strong>
                                    </td>
                                    <td>
                                        <code><?= htmlspecialchars($category['slug']) ?></code>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-secondary">
                                            <?= number_format($category['article_count']) ?> bài
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group btn-group-sm">
                                            <button type="button" 
                                                    class="btn btn-outline-primary edit-category-btn" 
                                                    data-id="<?= $category['id'] ?>"
                                                    data-name="<?= htmlspecialchars($category['name'], ENT_QUOTES) ?>"
                                                    data-slug="<?= htmlspecialchars($category['slug'], ENT_QUOTES) ?>"
                                                    title="Sửa">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <button type="button" 
                                                    class="btn btn-outline-danger delete-category-btn" 
                                                    data-id="<?= $category['id'] ?>"
                                                    data-name="<?= htmlspecialchars($category['name'], ENT_QUOTES) ?>"
                                                    data-count="<?= $category['article_count'] ?>"
                                                    title="Xóa"
                                                    <?= $category['article_count'] > 0 ? 'disabled' : '' ?>>
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>





<style>
.card {
    border: none;
    box-shadow: 0 0.125rem 0.25rem rgba(0,0,0,0.075);
}

.table th {
    font-weight: 600;
    font-size: 0.875rem;
    background-color: #f8f9fa;
}

.table td {
    vertical-align: middle;
}

.btn-group-sm .btn {
    padding: 0.25rem 0.5rem;
}

code {
    color: #6610f2;
    background-color: #f8f9fa;
    padding: 0.2rem 0.4rem;
    border-radius: 0.25rem;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-generate slug từ tên danh mục khi tạo mới
    const createNameInput = document.getElementById('create_name');
    const createSlugInput = document.getElementById('create_slug');
    
    if (createNameInput && createSlugInput) {
        createNameInput.addEventListener('input', function() {
            const slug = generateSlug(this.value);
            createSlugInput.value = slug;
        });
    }
    
    // Xử lý nút Sửa
    document.querySelectorAll('.edit-category-btn').forEach(button => {
        button.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            const name = this.getAttribute('data-name');
            const slug = this.getAttribute('data-slug');
            
            document.getElementById('edit_name').value = name;
            document.getElementById('edit_slug').value = slug;
            document.getElementById('editCategoryForm').action = '<?= BASE_URL ?>/admin/categories/' + id + '/update';
            
            new bootstrap.Modal(document.getElementById('editCategoryModal')).show();
        });
    });
    
    // Xử lý nút Xóa - FIXED VERSION
    let deleteModal = null;
    document.querySelectorAll('.delete-category-btn').forEach(button => {
        button.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            const name = this.getAttribute('data-name');
            const count = parseInt(this.getAttribute('data-count'));
            
            if (count > 0) {
                alert('Không thể xóa danh mục có ' + count + ' bài viết!');
                return;
            }
            
            document.getElementById('deleteCategoryName').textContent = name;
            document.getElementById('deleteCategoryForm').action = '<?= BASE_URL ?>/admin/categories/' + id + '/delete';
            
            // Tạo và hiển thị modal
            deleteModal = new bootstrap.Modal(document.getElementById('deleteCategoryModal'), {
                backdrop: 'static', // Ngăn đóng khi click bên ngoài
                keyboard: false     // Ngăn đóng khi nhấn ESC
            });
            deleteModal.show();
        });
    });
    
    // Xử lý submit form xóa - GIỮ MODAL MỞ
    const deleteForm = document.getElementById('deleteCategoryForm');
    if (deleteForm) {
        deleteForm.addEventListener('submit', function(e) {
            // Không đóng modal, chỉ hiển thị loading
            const submitBtn = this.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Đang xóa...';
            }
            // Form sẽ submit bình thường
        });
    }
    
    // Xử lý nút hủy trong modal xóa
    const deleteCancelBtn = document.querySelector('#deleteCategoryModal .btn-secondary');
    if (deleteCancelBtn) {
        deleteCancelBtn.addEventListener('click', function() {
            if (deleteModal) {
                deleteModal.hide();
            }
        });
    }
    
    // Hàm tạo slug từ tên
    function generateSlug(str) {
        str = str.toLowerCase();
        
        // Chuyển đổi ký tự có dấu
        const from = "àáạảãâầấậẩẫăằắặẳẵèéẹẻẽêềếệểễìíịỉĩòóọỏõôồốộổỗơờớợởỡùúụủũưừứựửữỳýỵỷỹđ";
        const to = "aaaaaaaaaaaaaaaaaeeeeeeeeeeeiiiiiooooooooooooooooouuuuuuuuuuuyyyyyd";
        
        for (let i = 0; i < from.length; i++) {
            str = str.replace(new RegExp(from[i], 'g'), to[i]);
        }
        
        // Xóa ký tự đặc biệt
        str = str.replace(/[^a-z0-9\s-]/g, '');
        // Thay khoảng trắng bằng dấu gạch ngang
        str = str.replace(/\s+/g, '-');
        // Xóa dấu gạch ngang thừa
        str = str.replace(/-+/g, '-');
        // Xóa dấu gạch ngang ở đầu và cuối
        str = str.replace(/^-+|-+$/g, '');
        
        return str;
    }
    
    // Validate slug khi nhập
    document.querySelectorAll('input[name="slug"]').forEach(input => {
        input.addEventListener('input', function() {
            this.value = this.value.toLowerCase()
                .replace(/[^a-z0-9-]/g, '')
                .replace(/-+/g, '-');
        });
    });
    
    // Auto-dismiss alerts
    setTimeout(function() {
        document.querySelectorAll('.alert').forEach(alert => {
            const alertInstance = bootstrap.Alert.getOrCreateInstance(alert);
            if (alertInstance) {
                alertInstance.close();
            }
        });
    }, 5000);
});
</script>