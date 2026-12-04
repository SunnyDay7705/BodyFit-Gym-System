<?php require_once ROOT . 'views/layouts/header.php'; ?>

<div class="page-header">
    <h2>Assign Membership</h2>
    <a href="<?= url('admin/memberships') ?>" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back</a>
</div>

<div class="card form-card">
    <div class="card-body">
        <form method="POST">
            <div class="form-row">
                <div class="form-group">
                    <label>Select Member</label>
                    <select name="member_id" class="form-control" required>
                        <option value="">-- Choose Member --</option>
                        <?php foreach (($members ?? []) as $m): ?>
                            <option value="<?= $m['member_id'] ?>"><?= e($m['full_name']) ?> (<?= e($m['email']) ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Select Plan</label>
                    <select name="plan_id" class="form-control" id="planSelect" required>
                        <option value="">-- Choose Plan --</option>
                        <?php foreach (($plans ?? []) as $p): ?>
                            <option value="<?= $p['plan_id'] ?>"
                                data-price="<?= $p['price'] ?>"
                                data-days="<?= $p['duration_days'] ?>"
                                data-desc="<?= e($p['description']) ?>">
                                <?= e($p['name']) ?> — <?= formatMoney($p['price']) ?> / <?= $p['duration_days'] ?> days
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <!-- Plan Preview -->
            <div id="planPreview" class="plan-preview" style="display:none;">
                <h4><i class="fas fa-circle-info"></i> Plan Summary</h4>
                <p><strong>Price:</strong> <span id="prevPrice">—</span></p>
                <p><strong>Duration:</strong> <span id="prevDays">—</span> days</p>
                <p><strong>Description:</strong> <span id="prevDesc">—</span></p>
            </div>

            <div class="form-group">
                <label>Payment Method</label>
                <select name="payment_method" class="form-control" id="paymentMethod">
                    <option value="cash">Cash</option>
                    <option value="gcash">GCash</option>
                    <option value="card">Card</option>
                </select>
            </div>

           <!-- Card Details (shown only when Card is selected) -->
<div id="cardDetails" style="display:none;">
    <div class="form-row">
        <div class="form-group">
            <label><i class="fas fa-user"></i> Cardholder Name</label>
            <input type="text" name="card_holder" class="form-control" placeholder="Juan Dela Cruz">
        </div>
        <div class="form-group">
            <label><i class="fas fa-credit-card"></i> Card Number</label>
            <input type="text" name="card_number" class="form-control" placeholder="**** **** **** ****" maxlength="19">
        </div>
    </div>
    <div class="form-row">
        <div class="form-group">
            <label><i class="fas fa-calendar"></i> Expiry Date</label>
            <input type="text" name="card_expiry" class="form-control" placeholder="MM/YY" maxlength="5">
        </div>
        <div class="form-group">
            <label><i class="fas fa-hashtag"></i> Reference Number</label>
            <input type="text" name="card_reference" class="form-control" placeholder="e.g. 1234567890">
        </div>
    </div>
</div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary"><i class="fas fa-check"></i> Confirm & Assign</button>
                <a href="<?= url('admin/memberships') ?>" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php require_once ROOT . 'views/layouts/footer.php'; ?>

<script>
document.addEventListener("DOMContentLoaded", function() {

    const paymentMethod = document.getElementById('paymentMethod');
    const cardDetails = document.getElementById('cardDetails');
    const cardInputs = cardDetails.querySelectorAll('input');

    paymentMethod.addEventListener('change', function() {
        if (this.value === 'card') {
            cardDetails.style.display = 'block';
            cardInputs.forEach(input => input.setAttribute('required', 'required'));
        } else {
            cardDetails.style.display = 'none';
            cardInputs.forEach(input => input.removeAttribute('required'));
        }
    });

    // Card number formatting (adds spaces every 4 digits)
    document.querySelector('input[name="card_number"]').addEventListener('input', function() {
        this.value = this.value.replace(/\D/g, '').replace(/(.{4})/g, '$1 ').trim();
    });

    // Expiry formatting (adds slash after MM)
    document.querySelector('input[name="card_expiry"]').addEventListener('input', function() {
        this.value = this.value.replace(/\D/g, '').replace(/^(\d{2})(\d)/, '$1/$2');
    });

  
    
    const planSelect = document.getElementById('planSelect');
    const planPreview = document.getElementById('planPreview');

    planSelect.addEventListener('change', function() {
        const selected = this.options[this.selectedIndex];
        if (this.value) {
            document.getElementById('prevPrice').textContent = selected.getAttribute('data-price');
            document.getElementById('prevDays').textContent = selected.getAttribute('data-days');
            document.getElementById('prevDesc').textContent = selected.getAttribute('data-desc');
            planPreview.style.display = 'block';
        } else {
            planPreview.style.display = 'none';
        }
    });

    const form = document.querySelector("form");

    form.addEventListener("submit", function(e) {
        e.preventDefault();

        const member = document.querySelector("select[name='member_id']");
        const plan = document.querySelector("select[name='plan_id']");

        if (!member.value || !plan.value) {
            if (typeof Swal === 'undefined') { alert('Please select both member and plan first.'); return; }
            Swal.fire({
                icon: 'warning',
                title: 'Incomplete Selection',
                text: 'Please select both member and plan first.'
            });
            return;
        }


        if (typeof Swal === 'undefined') {
            if (confirm('Assign this membership to the selected member?')) { form.submit(); }
            return;
        }

        Swal.fire({
            title: 'Confirm Assignment?',
            text: "This will assign membership to selected member.",
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Yes, Assign',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    });

});
</script>