<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../inc/db.php';
require_once __DIR__ . '/inc/info-tip.php';

$plainToken = (string) ($_POST['token'] ?? $_GET['token'] ?? '');
$validTokenShape = preg_match('/^[A-Za-z0-9_-]{40,50}$/', $plainToken) === 1;
$error = '';
$success = false;
$invitation = null;

if (!$validTokenShape) {
    $error = 'This invitation link is invalid or incomplete.';
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrf = $_POST['csrf_token'] ?? '';
    $sessionCsrf = $_SESSION['staff_invitation_csrf'] ?? '';
    $password = (string) ($_POST['password'] ?? '');
    $passwordConfirmation = (string) ($_POST['password_confirmation'] ?? '');
    if (!is_string($csrf) || !is_string($sessionCsrf) || $sessionCsrf === '' || !hash_equals($sessionCsrf, $csrf)) {
        $error = 'This form expired. Reopen your invitation link and try again.';
    } elseif (strlen($password) < 12 || strlen($password) > 72) {
        $error = 'Choose a password between 12 and 72 characters.';
    } elseif (!hash_equals($password, $passwordConfirmation)) {
        $error = 'The passwords do not match.';
    } else {
        $profileCheck = mysqli_prepare(
            $conn,
            'SELECT 1 FROM `admin-info`
             WHERE email = (
                 SELECT email FROM staff_invitations
                 WHERE token_hash = ? AND accepted_at IS NULL AND expires_at > UTC_TIMESTAMP()
                 LIMIT 1
             )
             LIMIT 1'
        );
        if (!$profileCheck) {
            error_log('Staff invitation existing profile check could not be prepared: ' . mysqli_error($conn));
            $error = 'The invitation could not be checked. Please try again.';
        } else {
            $tokenHash = hash('sha256', $plainToken);
            mysqli_stmt_bind_param($profileCheck, 's', $tokenHash);
            if (!mysqli_stmt_execute($profileCheck)) {
                error_log('Staff invitation existing profile check failed: ' . mysqli_stmt_error($profileCheck));
                $error = 'The invitation could not be checked. Please try again.';
            } else {
                $profileResult = mysqli_stmt_get_result($profileCheck);
                if ($profileResult && mysqli_num_rows($profileResult) > 0) {
                    $error = 'A staff profile already exists for this email. Ask your organization administrator to resolve the existing profile before accepting this invitation.';
                }
            }
            mysqli_stmt_close($profileCheck);

            if ($error === '') {
                $tokenHash = hash('sha256', $plainToken);
                if (!mysqli_begin_transaction($conn)) {
                    error_log('Staff invitation acceptance transaction could not start: ' . mysqli_error($conn));
                    $error = 'The invitation could not be accepted right now. Please try again.';
                } else {
                    $lookup = mysqli_prepare(
                        $conn,
                        'SELECT id, org_id, first_name, last_name, email, phone, job_title, role, zone_id, subzone_id
                         FROM staff_invitations
                         WHERE token_hash = ? AND accepted_at IS NULL AND expires_at > UTC_TIMESTAMP()
                         LIMIT 1 FOR UPDATE'
                    );
                    if (!$lookup) {
                        mysqli_rollback($conn);
                        error_log('Staff invitation lookup could not be prepared: ' . mysqli_error($conn));
                        $error = 'The invitation could not be checked. Please try again.';
                    } else {
                        mysqli_stmt_bind_param($lookup, 's', $tokenHash);
                        if (!mysqli_stmt_execute($lookup)) {
                            mysqli_rollback($conn);
                            error_log('Staff invitation lookup failed: ' . mysqli_stmt_error($lookup));
                            $error = 'The invitation could not be checked. Please try again.';
                        } else {
                            $result = mysqli_stmt_get_result($lookup);
                            $invitation = $result ? mysqli_fetch_assoc($result) : null;
                            mysqli_stmt_close($lookup);
                            if (!$invitation) {
                                mysqli_rollback($conn);
                                $error = 'This invitation has expired or has already been accepted.';
                            } else {
                                $validRoles = ['admin', 'zonal_admin', 'subzonal_admin'];
                                if (!in_array($invitation['role'], $validRoles, true)) {
                                    mysqli_rollback($conn);
                                    error_log('Staff invitation contains an invalid role.');
                                    $error = 'This invitation cannot be accepted. Contact the organization administrator.';
                                } elseif (
                                    ($invitation['role'] === 'zonal_admin'
                                        && ((int) $invitation['zone_id'] < 1 || $invitation['subzone_id'] !== null))
                                    || ($invitation['role'] === 'subzonal_admin'
                                        && ((int) $invitation['zone_id'] < 1 || (int) $invitation['subzone_id'] < 1))
                                    || (!in_array($invitation['role'], ['zonal_admin', 'subzonal_admin'], true)
                                        && ($invitation['zone_id'] !== null || $invitation['subzone_id'] !== null))
                                ) {
                                    mysqli_rollback($conn);
                                    error_log('Staff invitation contains an invalid admin location assignment.');
                                    $error = 'This invitation has an invalid location assignment. Contact the organization administrator.';
                                } else {
                                    $locationValid = true;
                                    if ($invitation['role'] === 'zonal_admin') {
                                        $locationCheck = mysqli_prepare($conn, 'SELECT id FROM zones WHERE id = ? AND org_id = ? LIMIT 1');
                                        if ($locationCheck) {
                                            $zoneId = (int) $invitation['zone_id'];
                                            $orgId = (int) $invitation['org_id'];
                                            mysqli_stmt_bind_param($locationCheck, 'ii', $zoneId, $orgId);
                                        }
                                    } elseif ($invitation['role'] === 'subzonal_admin') {
                                        $locationCheck = mysqli_prepare($conn, 'SELECT sz.id FROM subzones sz INNER JOIN zones z ON z.id = sz.zone_id WHERE sz.id = ? AND sz.zone_id = ? AND z.org_id = ? LIMIT 1');
                                        if ($locationCheck) {
                                            $subzoneId = (int) $invitation['subzone_id'];
                                            $zoneId = (int) $invitation['zone_id'];
                                            $orgId = (int) $invitation['org_id'];
                                            mysqli_stmt_bind_param($locationCheck, 'iii', $subzoneId, $zoneId, $orgId);
                                        }
                                    }
                                    if (isset($locationCheck)) {
                                        if (!mysqli_stmt_execute($locationCheck)) {
                                            error_log('Staff invitation location verification failed: ' . mysqli_stmt_error($locationCheck));
                                            $locationValid = false;
                                        } else {
                                            $locationResult = mysqli_stmt_get_result($locationCheck);
                                            $locationValid = $locationResult && mysqli_num_rows($locationResult) === 1;
                                        }
                                        mysqli_stmt_close($locationCheck);
                                    } elseif (in_array($invitation['role'], ['zonal_admin', 'subzonal_admin'], true)) {
                                        error_log('Staff invitation location verification could not be prepared: ' . mysqli_error($conn));
                                        $locationValid = false;
                                    }
                                    if (!$locationValid) {
                                        mysqli_rollback($conn);
                                        $error = 'The assigned zone or sub-zone is no longer available. Contact the organization administrator.';
                                    } else {
                                    $passwordHash = password_hash($password, PASSWORD_DEFAULT);
                                    if (!is_string($passwordHash)) {
                                        mysqli_rollback($conn);
                                        error_log('Staff invitation password hashing failed.');
                                        $error = 'Your password could not be saved. Please try again.';
                                    } else {
                                        $username = (string) $invitation['email'];
                                        $accountInsert = mysqli_prepare(
                                            $conn,
                                            "INSERT INTO `acc-info` (org_id, username, password, otp, status)
                                             VALUES (?, ?, ?, '', 'active')"
                                        );
                                        if (!$accountInsert) {
                                            mysqli_rollback($conn);
                                            error_log('Staff invitation account creation could not be prepared: ' . mysqli_error($conn));
                                            $error = 'The account could not be created. Contact the organization administrator.';
                                        } else {
                                            $orgId = (int) $invitation['org_id'];
                                            mysqli_stmt_bind_param($accountInsert, 'iss', $orgId, $username, $passwordHash);
                                            if (!mysqli_stmt_execute($accountInsert)) {
                                                mysqli_rollback($conn);
                                                error_log('Staff invitation account creation failed: ' . mysqli_stmt_error($accountInsert));
                                                $error = 'This email may already have an account. Contact the organization administrator.';
                                            } else {
                                                $accountId = mysqli_insert_id($conn);
                                                $profileInsert = mysqli_prepare(
                                                    $conn,
                                                    "INSERT INTO `admin-info`
                                                        (org_id, acc_id, `first-name`, `last-name`, email, phone, `job-title`, role, zone_id, subzone_id)
                                                     VALUES (?, ?, ?, ?, ?, NULLIF(?, ''), ?, ?, ?, ?)"
                                                );
                                                if (!$profileInsert) {
                                                    mysqli_rollback($conn);
                                                    error_log('Staff invitation profile creation could not be prepared: ' . mysqli_error($conn));
                                                    $error = 'The account profile could not be created. Contact the organization administrator.';
                                                } else {
                                                    $firstName = (string) $invitation['first_name'];
                                                    $lastName = (string) $invitation['last_name'];
                                                    $email = (string) $invitation['email'];
                                                    $phone = (string) ($invitation['phone'] ?? '');
                                                    $jobTitle = (string) $invitation['job_title'];
                                                    $role = (string) $invitation['role'];
                                                    $zoneId = $invitation['zone_id'] !== null ? (int) $invitation['zone_id'] : null;
                                                    $subzoneId = $invitation['subzone_id'] !== null ? (int) $invitation['subzone_id'] : null;
                                                    mysqli_stmt_bind_param(
                                                        $profileInsert,
                                                        'iissssssii',
                                                        $orgId,
                                                        $accountId,
                                                        $firstName,
                                                        $lastName,
                                                        $email,
                                                        $phone,
                                                        $jobTitle,
                                                        $role,
                                                        $zoneId,
                                                        $subzoneId
                                                    );
                                                    if (!mysqli_stmt_execute($profileInsert)) {
                                                        $profileErrorCode = mysqli_stmt_errno($profileInsert);
                                                        $profileError = mysqli_stmt_error($profileInsert);
                                                        mysqli_stmt_close($profileInsert);
                                                        mysqli_rollback($conn);
                                                        error_log('Staff invitation profile creation failed: ' . $profileError);
                                                        $error = $profileErrorCode === 1062
                                                            ? 'A staff profile already exists for this email. Ask your organization administrator to resolve the existing profile before accepting this invitation.'
                                                            : 'The account profile could not be created. Contact the organization administrator.';
                                                    } else {
                                                        mysqli_stmt_close($profileInsert);
                                                        $acceptUpdate = mysqli_prepare(
                                                            $conn,
                                                            'UPDATE staff_invitations SET accepted_at = UTC_TIMESTAMP()
                                                             WHERE id = ? AND accepted_at IS NULL'
                                                        );
                                                        if (!$acceptUpdate) {
                                                            mysqli_rollback($conn);
                                                            error_log('Staff invitation completion could not be prepared: ' . mysqli_error($conn));
                                                            $error = 'The invitation could not be completed. Please try again.';
                                                        } else {
                                                            $invitationId = (int) $invitation['id'];
                                                            mysqli_stmt_bind_param($acceptUpdate, 'i', $invitationId);
                                                            $accepted = mysqli_stmt_execute($acceptUpdate)
                                                                && mysqli_stmt_affected_rows($acceptUpdate) === 1;
                                                            mysqli_stmt_close($acceptUpdate);
                                                            if (!$accepted || !mysqli_commit($conn)) {
                                                                mysqli_rollback($conn);
                                                                error_log('Staff invitation completion could not commit: ' . mysqli_error($conn));
                                                                $error = 'The invitation could not be completed. Please try again.';
                                                            } else {
                                                                unset($_SESSION['staff_invitation_csrf']);
                                                                $success = true;
                                                            }
                                                        }
                                                    }
                                                }
                                            }
                                            mysqli_stmt_close($accountInsert);
                                        }
                                    }
                                    }
                                }
                            }
                        }
                    }
                }
            }
        }
    }
} else {
    $tokenHash = hash('sha256', $plainToken);
    $lookup = mysqli_prepare(
        $conn,
        'SELECT i.first_name, i.last_name, i.email, i.role, o.name AS organization_name
         FROM staff_invitations i
         INNER JOIN `org-info` o ON o.id = i.org_id
         WHERE i.token_hash = ? AND i.accepted_at IS NULL AND i.expires_at > UTC_TIMESTAMP()
         LIMIT 1'
    );
    if (!$lookup) {
        error_log('Staff invitation display lookup could not be prepared: ' . mysqli_error($conn));
        $error = 'The invitation could not be checked. Please try again later.';
    } else {
        mysqli_stmt_bind_param($lookup, 's', $tokenHash);
        if (!mysqli_stmt_execute($lookup)) {
            error_log('Staff invitation display lookup failed: ' . mysqli_stmt_error($lookup));
            $error = 'The invitation could not be checked. Please try again later.';
        } else {
            $result = mysqli_stmt_get_result($lookup);
            $invitation = $result ? mysqli_fetch_assoc($result) : null;
            if (!$invitation) {
                $error = 'This invitation has expired or has already been accepted.';
            }
        }
        mysqli_stmt_close($lookup);
    }
    $_SESSION['staff_invitation_csrf'] = bin2hex(random_bytes(32));
}

function invitationEscape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>
<?php
$pageTitle = 'Set up your account — Associa8';
$assetBase = '../';
$authQuote = 'One account. <em>Your own access.</em>';
$authBlurb = 'You have been invited to help administer your organisation on Associa8. Your sign-in is personal to you.';
?>
<!doctype html>
<html lang="en" class="no-js">
  <head>
    <?php include __DIR__ . '/../inc/site-head.php'; ?>
  </head>
  <body class="site">
    <div class="auth">
      <?php include __DIR__ . '/../inc/auth-art.php'; ?>

      <main class="auth-panel" id="main">
        <div class="auth-box">
        <?php if ($success): ?>
          <div>
            <span class="eyebrow">Account ready</span>
            <h1 style="margin-top: 0.75rem">You’re all set.</h1>
            <p class="sub">Your account is ready. Sign in with your email address and the password you just chose.</p>
          </div>
          <a class="btn btn-ink btn-block" href="index.php">Sign in <iconify-icon icon="ph:arrow-right-bold"></iconify-icon></a>
        <?php elseif ($error !== ''): ?>
          <div>
            <span class="eyebrow">Invitation</span>
            <h1 style="margin-top: 0.75rem">We couldn’t open this invitation.</h1>
          </div>
          <div class="notice notice-error" role="alert"><iconify-icon icon="ph:warning-circle-fill"></iconify-icon><span><?php echo invitationEscape($error); ?></span></div>
          <p class="auth-foot" style="text-align: left">If the link has expired, ask your organisation’s Super Admin to send you a new invitation.</p>
        <?php elseif (is_array($invitation)): ?>
          <div>
            <span class="eyebrow">Invitation</span>
            <h1 style="margin-top: 0.75rem">Set up your account</h1>
            <p class="sub">You’ve been invited to join <strong><?php echo invitationEscape((string) $invitation['organization_name']); ?></strong>. Choose a password to finish.</p>
          </div>
          <div class="notice notice-ok"><iconify-icon icon="ph:envelope-simple-fill"></iconify-icon><span>Sign-in email: <?php echo invitationEscape((string) $invitation['email']); ?></span></div>
          <form class="auth-form" method="post" action="accept-staff-invitation.php">
            <input type="hidden" name="token" value="<?php echo invitationEscape($plainToken); ?>" />
            <input type="hidden" name="csrf_token" value="<?php echo invitationEscape((string) ($_SESSION['staff_invitation_csrf'] ?? '')); ?>" />
            <div class="field">
              <label for="password">Choose a password</label>
              <div class="password-wrap">
                <input id="password" name="password" type="password" minlength="12" maxlength="72" autocomplete="new-password" required />
                <button type="button" data-toggle-password="password" aria-label="Show password" aria-pressed="false"><iconify-icon icon="ph:eye"></iconify-icon></button>
              </div>
              <span class="field-hint">12 to 72 characters. This password is yours alone, not the organisation’s.</span>
            </div>
            <div class="field">
              <label for="password_confirmation">Confirm password</label>
              <div class="password-wrap">
                <input id="password_confirmation" name="password_confirmation" type="password" minlength="12" maxlength="72" autocomplete="new-password" required />
                <button type="button" data-toggle-password="password_confirmation" aria-label="Show password" aria-pressed="false"><iconify-icon icon="ph:eye"></iconify-icon></button>
              </div>
            </div>
            <button type="submit" class="btn btn-ink btn-block">Create my account</button>
          </form>
        <?php endif; ?>
        </div>
      </main>
    </div>
    <script src="../js/site.js?v=20261130-1"></script>
  </body>
</html>
