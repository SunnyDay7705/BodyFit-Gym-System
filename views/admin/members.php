<?php require_once ROOT . 'views/layouts/header.php'; ?>

<div class="page-header">
    <h2>All Members</h2>
    <a href="<?= url('admin/addMember') ?>" class="btn btn-primary"><i class="fas fa-user-plus"></i> Add Member</a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-toolbar">
            <div class="search-wrap"><i class="fas fa-magnifying-glass"></i><input type="text" id="searchInput" class="form-control search-input" placeholder="Search members..."></div>
        </div>
        
        <div class="table-responsive">
            <table class="table table-hover table-aligned" id="membersTable">
                <thead>
                    <tr>
                        <th width="50" class="text-center">#</th>
                        <th width="25%">Full Name</th>
                        <th width="30%">Email</th>
                        <th width="15%" class="text-center">Status</th>
                        <th width="15%">Joined</th>
                        <th width="15%" class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($members)): ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted">No members found.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($members as $i => $m): ?>
                    <tr>
                        <td class="align-middle text-center"><?= $i + 1 ?></td>
                        <td class="align-middle"><?= e($m['full_name']) ?></td>
                        <td class="align-middle"><?= e($m['email']) ?></td>
                        <td class="align-middle text-center"><?= statusBadge($m['status']) ?></td>
                        <td class="align-middle"><?= formatDate($m['created_at']) ?></td>
                        <td class="align-middle text-center action-buttons">
                            <a href="<?= url('admin/editMember/' . $m['member_id']) ?>" 
                               class="btn btn-sm btn-warning" 
                               title="Edit">
                                Edit
                            </a>
                            <button type="button" 
                                    class="btn btn-sm btn-danger deleteBtn" 
                                    data-url="<?= url('admin/deleteMember/' . $m['member_id']) ?>"
                                    data-status="<?= $m['status'] === STATUS_ACTIVE ? 'active' : 'inactive' ?>"
                                    title="Delete">
                                Delete
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php if (!empty($flash)): ?>
    <div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show flash-message" role="alert">
        <i class="fas fa-circle-check"></i>
        <?= e($flash['message']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<style>
.flash-message { position: fixed; top: 20px; right: 20px; z-index: 1050; min-width: 300px; animation: slideIn 0.3s ease-out; box-shadow: 0 6px 20px rgba(10,4,24,0.5); }
.flash-message .btn-close { margin-left: auto; background: none; border: none; color: inherit; cursor: pointer; font-size: 1.1rem; }
.flash-message .btn-close::before { content: "\00d7"; }
@keyframes slideIn { from { transform: translateX(100%); opacity: 0; } to { transform: translateX(0); opacity: 1; } }
@keyframes slideOut { from { transform: translateX(0); opacity: 1; } to { transform: translateX(100%); opacity: 0; } }
.action-buttons { white-space: nowrap; }
.action-buttons .btn + .btn { margin-left: 0.5rem; }
</style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    // ==================== DELETE BUTTON HANDLER ====================
    document.querySelectorAll('.deleteBtn').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            const url = this.getAttribute('data-url');
            const status = this.getAttribute('data-status');
            
            if (status === 'active') {
                Swal.fire({
                    title: 'Cannot Delete Active Member',
                    text: 'This member has an active membership. Please suspend or expire their membership first.',
                    icon: 'error',
                    confirmButtonText: 'Got it',
                    confirmButtonColor: '#d33'
                });
                return;
            }
            
            Swal.fire({
                title: 'Are you sure?',
                text: "This action cannot be undone! The member will be permanently deleted.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Deleting...',
                        text: 'Please wait while we process your request.',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });
                    
                    window.location.href = url;
                }
            });
        });
    });
    
    // ==================== SEARCH FUNCTIONALITY ====================
    const searchInput = document.getElementById("searchInput");
    const table = document.getElementById("membersTable");
    
    if (searchInput && table) {
        const tbody = table.querySelector('tbody');
        let debounceTimer;
        
        searchInput.addEventListener("keyup", function() {
            clearTimeout(debounceTimer);
            
            debounceTimer = setTimeout(() => {
                const filter = this.value.toLowerCase().trim();
                const rows = tbody.querySelectorAll('tr');
                let hasResults = false;
                let visibleCount = 0;
                
                rows.forEach(row => {
                    if (row.id === 'noResultsMsg') return;
                    
                    const text = row.textContent.toLowerCase();
                    if (filter === '' || text.includes(filter)) {
                        row.style.display = '';
                        visibleCount++;
                        hasResults = true;
                    } else {
                        row.style.display = 'none';
                    }
                });
                
                let noResultsMsg = document.getElementById('noResultsMsg');
                if (!hasResults && filter !== '') {
                    if (!noResultsMsg) {
                        noResultsMsg = document.createElement('tr');
                        noResultsMsg.id = 'noResultsMsg';
                        noResultsMsg.innerHTML = '<td colspan="6" class="text-center text-muted py-4">No matching members found.</td>';
                        tbody.appendChild(noResultsMsg);
                    }
                } else if (noResultsMsg) {
                    noResultsMsg.remove();
                }
            }, 300);
        });
    }
    
    // ==================== AUTO-DISMISS FLASH MESSAGES ====================
    const flashAlert = document.querySelector('.flash-message');
    if (flashAlert) {
        setTimeout(() => {
            flashAlert.style.animation = 'slideOut 0.3s ease-out';
            setTimeout(() => {
                if (flashAlert && flashAlert.remove) flashAlert.remove();
            }, 300);
        }, 5000);
    }
    
    // ==================== PREVENT DOUBLE CLICK ON EDIT BUTTONS ====================
    document.querySelectorAll('.btn-warning').forEach(btn => {
        btn.addEventListener('click', function(e) {
            const icon = this.querySelector('i');
            if (icon && !this.hasAttribute('data-clicked')) {
                this.setAttribute('data-clicked', 'true');
                const originalIcon = icon.className;
                icon.className = 'fas fa-spinner fa-spin';
                setTimeout(() => {
                    icon.className = originalIcon;
                    this.removeAttribute('data-clicked');
                }, 2000);
            }
        });
    });
});
</script>

<?php require_once ROOT . 'views/layouts/footer.php'; ?>