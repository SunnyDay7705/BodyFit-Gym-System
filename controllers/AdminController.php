<?php
/**
 * Admin Controller
 */

class AdminController extends Controller
{
    private MemberModel     $memberModel;
    private MembershipModel $membershipModel;
    private PaymentModel    $paymentModel;
    private AttendanceModel $attendanceModel;
    private PlanModel       $planModel;
    private AdminModel      $adminModel;

    public function __construct()
    {
        $this->memberModel     = new MemberModel();
        $this->membershipModel = new MembershipModel();
        $this->paymentModel    = new PaymentModel();
        $this->attendanceModel = new AttendanceModel();
        $this->planModel       = new PlanModel();
        $this->adminModel      = new AdminModel();
    }

    // ─── Dashboard ──────────────────────────────────────────────────────────

    public function dashboard(): void
    {
        $this->requireAdmin();
        $this->membershipModel->autoExpire();

        $this->view('admin/dashboard', [
            'title'               => 'Admin Dashboard',
            'totalMembers'        => $this->memberModel->countAll(),
            'activeMembers'       => $this->memberModel->countByStatus(STATUS_ACTIVE),
            'expiredMemberships'  => $this->membershipModel->countByStatus(STATUS_EXPIRED),
            'activeMemberships'   => $this->membershipModel->countByStatus(STATUS_ACTIVE),
            'totalRevenue'        => $this->paymentModel->totalRevenue(),
            'yearlyRevenue'       => $this->paymentModel->yearlyRevenue(),
            'lastYearRevenue'     => $this->paymentModel->lastYearRevenue(),
            'monthlyRevenue'      => $this->paymentModel->currentMonthRevenue(),
            'lastMonthRevenue'    => $this->paymentModel->lastMonthRevenue(),
            'monthlySeries'       => $this->paymentModel->monthlyRevenue(),
            'todayAttendance'     => $this->attendanceModel->countToday(),
            'recentAttendance'    => $this->attendanceModel->getRecent(5),
            'expiringMemberships' => $this->membershipModel->getExpiringWithinDays(7),
            'flash'               => $this->getFlash(),
        ]);
    }

    // ─── Members ────────────────────────────────────────────────────────────

    public function members(): void
    {
        $this->requireAdmin();
        $this->view('admin/members', [
            'title'   => 'Members',
            'members' => $this->memberModel->getAll(),
            'flash'   => $this->getFlash(),
        ]);
    }

    public function addMember(): void
    {
        $this->requireAdmin();
        $error = null;

        if ($this->isPost()) {
            $email = $this->post('email');
            if ($this->memberModel->getByEmail($email)) {
                $error = "Email already in use.";
            } else {
                $planId = (int)$this->post('plan_id');
                $plan   = ($this->post('add_membership') && $planId) ? $this->planModel->getById($planId) : null;

                if ($this->post('add_membership') && !$plan) {
                    $error = "Please choose a valid plan for the membership.";
                } else {
                    $memberId = (int)$this->memberModel->create([
                        'full_name' => $this->post('full_name'),
                        'email'     => $email,
                        'password'  => $this->post('password'),
                        'status'    => $this->post('status', STATUS_ACTIVE),
                        'must_change_password' => 1,   // new member must change this password on first login
                    ]);

                    // Optional: add a membership (+ payment) right after creating the member
                    if ($plan) {
                        $membershipId = $this->membershipModel->create([
                            'plan_id'     => $planId,
                            'member_id'   => $memberId,
                            'admin_id'    => currentUserId(),
                            'start_date'  => date('Y-m-d'),
                            'expiry_date' => date('Y-m-d', strtotime("+{$plan['duration_days']} days")),
                            'status'      => STATUS_ACTIVE,
                        ]);

                        $this->paymentModel->create([
                            'membership_id'  => $membershipId,
                            'member_id'      => $memberId,
                            'amount'         => $plan['price'],
                            'payment_date'   => date('Y-m-d'),
                            'payment_status' => PAYMENT_PAID,
                            'payment_method' => $this->post('payment_method', METHOD_CASH),
                        ]);

                        $member = $this->memberModel->getById($memberId);
                        $this->memberModel->update($memberId, array_merge($member, ['status' => STATUS_ACTIVE]));

                        $this->setFlash('success', 'Member added, membership assigned and payment recorded.');
                    } else {
                        $this->setFlash('success', 'Member added successfully.');
                    }
                    $this->redirect('admin/members');
                }
            }
        }

        $this->view('admin/member_form', [
            'title'  => 'Add Member',
            'error'  => $error,
            'member' => null,
            'plans'  => $this->planModel->getAll(),
        ]);
    }

    public function editMember(?string $id): void
    {
        $this->requireAdmin();
        $member = $this->memberModel->getById((int)$id);
        if (!$member) { $this->redirect('admin/members'); }

        $error = null;
        if ($this->isPost()) {
            $this->memberModel->update((int)$id, [
                'full_name' => $this->post('full_name'),
                'email'     => $this->post('email'),
                'status'    => $this->post('status'),
            ]);
            if ($this->post('password')) {
                $this->memberModel->updatePassword((int)$id, $this->post('password'));
            }
            $this->setFlash('success', 'Member updated successfully.');
            $this->redirect('admin/members');
        }

        $this->view('admin/member_form', [
            'title'  => 'Edit Member',
            'error'  => $error,
            'member' => $member,
        ]);
    }

    public function deleteMember(?string $id): void
    {
        $this->requireAdmin();

        $member = $this->memberModel->getById((int)$id);

        if ($member && $member['status'] === STATUS_ACTIVE) {
            $this->setFlash('error', 'Cannot delete an active member. Suspend or expire their membership first.');
            $this->redirect('admin/members');
        }

        $this->memberModel->delete((int)$id);
        $this->setFlash('success', 'Member deleted.');
        $this->redirect('admin/members');
    }

    // ─── Plans ──────────────────────────────────────────────────────────────

    public function plans(): void
    {
        $this->requireAdmin();
        $this->view('admin/plans', [
            'title' => 'Membership Plans',
            'plans' => $this->planModel->getAll(),
            'flash' => $this->getFlash(),
        ]);
    }

    public function addPlan(): void
    {
        $this->requireAdmin();
        if ($this->isPost()) {
            $this->planModel->create([
                'name'          => $this->post('name'),
                'price'         => $this->post('price'),
                'duration_days' => $this->post('duration_days'),
                'description'   => $this->post('description'),
            ]);
            $this->setFlash('success', 'Plan added.');
            $this->redirect('admin/plans');
        }
        $this->view('admin/plan_form', ['title' => 'Add Plan', 'plan' => null]);
    }

    public function editPlan(?string $id): void
    {
        $this->requireAdmin();
        $plan = $this->planModel->getById((int)$id);
        if (!$plan) { $this->redirect('admin/plans'); }

        if ($this->isPost()) {
            $this->planModel->update((int)$id, [
                'name'          => $this->post('name'),
                'price'         => $this->post('price'),
                'duration_days' => $this->post('duration_days'),
                'description'   => $this->post('description'),
            ]);
            $this->setFlash('success', 'Plan updated.');
            $this->redirect('admin/plans');
        }
        $this->view('admin/plan_form', ['title' => 'Edit Plan', 'plan' => $plan]);
    }

    public function deletePlan(?string $id): void
{
    $this->requireAdmin();

    // Check if any memberships are using this plan
    if ($this->planModel->isInUse((int)$id)) {
        $this->setFlash('error', 'Cannot delete this plan. It is currently being used by existing memberships.');
        $this->redirect('admin/plans');
        return;
    }

    $this->planModel->delete((int)$id);
    $this->setFlash('success', 'Plan deleted.');
    $this->redirect('admin/plans');
}

    // ─── Memberships ────────────────────────────────────────────────────────

    public function memberships(): void
    {
        $this->requireAdmin();
        $this->membershipModel->autoExpire();
        $this->view('admin/memberships', [
            'title'       => 'Memberships',
            'memberships' => $this->membershipModel->getAll(),
            'flash'       => $this->getFlash(),
        ]);
    }

    public function assignMembership(): void
    {
        $this->requireAdmin();
        if ($this->isPost()) {
            $planId     = (int)$this->post('plan_id');
            $memberId   = (int)$this->post('member_id');
            $plan       = $this->planModel->getById($planId);
            $startDate  = date('Y-m-d');
            $expiryDate = date('Y-m-d', strtotime("+{$plan['duration_days']} days"));

            $membershipId = $this->membershipModel->create([
                'plan_id'     => $planId,
                'member_id'   => $memberId,
                'admin_id'    => currentUserId(),
                'start_date'  => $startDate,
                'expiry_date' => $expiryDate,
                'status'      => STATUS_ACTIVE,
            ]);

            $this->paymentModel->create([
                'membership_id'  => $membershipId,
                'member_id'      => $memberId,
                'amount'         => $plan['price'],
                'payment_date'   => date('Y-m-d'),
                'payment_status' => PAYMENT_PAID,
                'payment_method' => $this->post('payment_method', METHOD_CASH),
            ]);

            $member = $this->memberModel->getById($memberId);
            $this->memberModel->update($memberId, array_merge($member, ['status' => STATUS_ACTIVE]));

            $this->setFlash('success', 'Membership assigned and payment recorded.');
            $this->redirect('admin/memberships');
        }

        $this->view('admin/assign_membership', [
            'title'   => 'Assign Membership',
            'members' => $this->memberModel->getAll(),
            'plans'   => $this->planModel->getAll(),
        ]);
    }

    public function suspendMembership(?string $id): void
    {
        $this->requireAdmin();
        $this->membershipModel->updateStatus((int)$id, STATUS_SUSPENDED);
        $this->setFlash('success', 'Membership suspended.');
        $this->redirect('admin/memberships');
    }

    public function activateMembership(?string $id): void
    {
        $this->requireAdmin();
        $this->membershipModel->updateStatus((int)$id, STATUS_ACTIVE);
        $this->setFlash('success', 'Membership activated.');
        $this->redirect('admin/memberships');
    }

    // ─── Payments ───────────────────────────────────────────────────────────

    public function payments(): void
    {
        $this->requireAdmin();
        $this->view('admin/payments', [
            'title'    => 'Payment History',
            'payments' => $this->paymentModel->getAll(),
            'revenue'  => $this->paymentModel->totalRevenue(),
            'flash'    => $this->getFlash(),
        ]);
    }

    // ─── Attendance ─────────────────────────────────────────────────────────

    /**
     * Works out the date range for the attendance page / CSV export.
     * range = today | week | month | custom (from & to)
     */
    private function resolveAttendanceRange(): array
    {
        $a     = $this->attendanceModel->getDateAnchors();
        $range = $this->get('range', 'today');
        $from  = $to = $a['today'];
        $short = 'Today';

        $validDate = function ($d): bool {
            if (!$d) return false;
            $dt = DateTime::createFromFormat('Y-m-d', $d);
            return $dt && $dt->format('Y-m-d') === $d;
        };

        if ($range === 'week') {
            $from = $a['week_start']; $to = $a['week_end']; $short = 'This Week';
        } elseif ($range === 'month') {
            $from = $a['month_start']; $to = $a['month_end']; $short = 'This Month';
        } elseif ($range === 'custom') {
            $f = $this->get('from'); $t = $this->get('to');
            if ($validDate($f) && $validDate($t)) {
                if ($f > $t) { [$f, $t] = [$t, $f]; }
                $from = $f; $to = $t; $short = 'Selected Range';
            } else {
                $range = 'today';
            }
        } else {
            $range = 'today';
        }

        $label = ($from === $to)
            ? date('M j, Y', strtotime($from))
            : date('M j, Y', strtotime($from)) . ' – ' . date('M j, Y', strtotime($to));

        return [
            'range' => $range, 'from' => $from, 'to' => $to,
            'short' => $short, 'label' => $label, 'today' => $a['today'],
        ];
    }

    public function attendance(): void
    {
        $this->requireAdmin();

        $r = $this->resolveAttendanceRange();

        $this->view('admin/attendance', [
            'title'      => 'Attendance Logs',
            'attendance' => $this->attendanceModel->getByRange($r['from'], $r['to']),
            'stats'      => $this->attendanceModel->statsByRange($r['from'], $r['to']),
            'todayStats' => $this->attendanceModel->statsByRange($r['today'], $r['today']),
            'range'      => $r['range'],
            'from'       => $r['from'],
            'to'         => $r['to'],
            'rangeShort' => $r['short'],
            'rangeLabel' => $r['label'],
            'members'    => $this->memberModel->getAll(),
            'flash'      => $this->getFlash(),
        ]);
    }

    public function exportAttendance(): void
    {
        $this->requireAdmin();

        $r     = $this->resolveAttendanceRange();
        $rows  = $this->attendanceModel->getByRange($r['from'], $r['to']);
        $stats = $this->attendanceModel->statsByRange($r['from'], $r['to']);

        // Stop spreadsheet apps from running a cell that starts with = + - @
        $safe = function ($v): string {
            $v = (string)$v;
            return ($v !== '' && strpbrk($v[0], "=+-@\t\r") !== false) ? "'" . $v : $v;
        };

        while (ob_get_level()) { ob_end_clean(); }
        $filename = 'attendance_' . $r['from'] . '_to_' . $r['to'] . '.csv';
        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Pragma: no-cache');
        header('Expires: 0');

        $out = fopen('php://output', 'w');
        fwrite($out, "\xEF\xBB\xBF");   // UTF-8 BOM so Excel shows names correctly

        $put = function (array $row) use ($out) { fputcsv($out, $row, ',', '"', ''); };

        $put(['#', 'Date', 'Member', 'Email', 'Check-in', 'Check-out', 'Duration', 'Status', 'Checked in by']);
        foreach ($rows as $i => $att) {
            $put([
                $i + 1,
                date('Y-m-d', strtotime($att['checkin_time'])),
                $safe($att['full_name']),
                $safe($att['email']),
                date('h:i A', strtotime($att['checkin_time'])),
                $att['checkout_time'] ? date('h:i A', strtotime($att['checkout_time'])) : '',
                formatDuration($att['checkin_time'], $att['checkout_time']),
                $att['checkout_time'] ? 'Checked out' : 'Still in gym',
                $safe($att['admin_name'] ?? ''),
            ]);
        }

        $put([]);
        $put(['Report period', $r['label']]);
        $put(['Total check-ins', $stats['total_checkins']]);
        $put(['Total gym members (unique)', $stats['unique_members']]);
        $put(['Still in gym', $stats['still_inside']]);

        fclose($out);
        exit;
    }

    public function checkin(): void
    {
        $this->requireAdmin();

        if ($this->isPost()) {
            $memberId = (int)$this->post('member_id');

            $result = $this->attendanceModel->checkIn($memberId, currentUserId());

            if ($result === false) {
                $this->setFlash('error', 'Member already checked in today.');
            } else {
                $this->setFlash('success', 'Member checked in.');
            }
        }

        $this->redirect('admin/attendance');
    }

    public function checkout(?string $id): void
    {
        $this->requireAdmin();
        $this->attendanceModel->checkOut((int)$id);
        $this->setFlash('success', 'Member checked out.');
        $this->redirect('admin/attendance');
    }
}