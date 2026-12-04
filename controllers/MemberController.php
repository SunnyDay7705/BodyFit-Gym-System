<?php
/**
 * Member Controller
 */

class MemberController extends Controller
{
    private MemberModel     $memberModel;
    private MembershipModel $membershipModel;
    private PaymentModel    $paymentModel;
    private AttendanceModel $attendanceModel;
    private PlanModel       $planModel;

    public function __construct()
    {
        $this->memberModel     = new MemberModel();
        $this->membershipModel = new MembershipModel();
        $this->paymentModel    = new PaymentModel();
        $this->attendanceModel = new AttendanceModel();
        $this->planModel       = new PlanModel();
    }

    public function dashboard(): void
    {
        $this->requireMember();
        $memberId = currentUserId();
        $this->membershipModel->autoExpire();

        $activeMembership = $this->membershipModel->getActiveMembership($memberId);
        $daysLeft = null;
        if ($activeMembership) {
            $daysLeft = daysUntilExpiry($activeMembership['expiry_date']);
        }

        $this->view('member/dashboard', [
            'title'           => 'My Dashboard',
            'member'          => currentUser(),
            'activeMembership'=> $activeMembership,
            'daysLeft'        => $daysLeft,
            'recentPayments'  => array_slice($this->paymentModel->getByMember($memberId), 0, 3),
            'recentAttendance'=> array_slice($this->attendanceModel->getByMember($memberId), 0, 5),
            'flash'           => $this->getFlash(),
        ]);
    }

    public function membership(): void
    {
        $this->requireMember();
        $memberId = currentUserId();
        $this->membershipModel->autoExpire();

        $memberships = $this->membershipModel->getByMember($memberId);
        $active      = $this->membershipModel->getActiveMembership($memberId);
        $plans       = $this->planModel->getAll();

        $this->view('member/membership', [
            'title'       => 'My Membership',
            'memberships' => $memberships,
            'active'      => $active,
            'plans'       => $plans,
            'daysLeft'    => $active ? daysUntilExpiry($active['expiry_date']) : null,
            'flash'       => $this->getFlash(),
        ]);
    }

    public function payments(): void
    {
        $this->requireMember();
        $memberId = currentUserId();

        $this->view('member/payments', [
            'title'    => 'Payment History',
            'payments' => $this->paymentModel->getByMember($memberId),
            'flash'    => $this->getFlash(),
        ]);
    }

    public function attendance(): void
    {
        $this->requireMember();
        $memberId = currentUserId();

        $this->view('member/attendance', [
            'title'      => 'My Attendance',
            'attendance' => $this->attendanceModel->getByMember($memberId),
            'flash'      => $this->getFlash(),
        ]);
    }

    public function profile(): void
    {
        $this->requireMember();
        $memberId = currentUserId();
        $member   = $this->memberModel->getById($memberId);
        $error    = null;

        if ($this->isPost()) {
            $email = $this->post('email');
            $existing = $this->memberModel->getByEmail($email);
            if ($existing && (int)$existing['member_id'] !== $memberId) {
                $error = "Email already in use by another account.";
            } else {
                $this->memberModel->update($memberId, [
                    'full_name' => $this->post('full_name'),
                    'email'     => $email,
                    'status'    => $member['status'],
                ]);
                if ($this->post('password')) {
                    if ($this->post('password') !== $this->post('confirm_password')) {
                        $error = "Passwords do not match.";
                    } else {
                        $this->memberModel->updatePassword($memberId, $this->post('password'));
                    }
                }
                if (!$error) {
                    // Refresh session user
                    $_SESSION['user'] = $this->memberModel->getById($memberId);
                    $this->setFlash('success', 'Profile updated successfully.');
                    $this->redirect('member/profile');
                }
            }
        }

        $this->view('member/profile', [
            'title'  => 'My Profile',
            'member' => $member,
            'error'  => $error,
            'flash'  => $this->getFlash(),
        ]);
    }
}