<?php
$pageTitle = 'Create your organisation — Associa8';
$pageDescription = 'Register your fraternity, society or association on Associa8 and create its first administrator account.';
$plans = require __DIR__ . '/inc/plans.php';
$orgTypes = require __DIR__ . '/inc/org-types.php';
$selectedPlan = isset($_GET['plan'], $plans[$_GET['plan']]) ? (string) $_GET['plan'] : 'professional';
$status = (string) ($_GET['status'] ?? '');
$statusMessage = (string) ($_GET['msg'] ?? '');
?>
<!doctype html>
<html lang="en" class="no-js">
  <head>
    <?php include __DIR__ . '/inc/site-head.php'; ?>
  </head>
  <body class="site">
    <?php include __DIR__ . '/inc/site-header.php'; ?>

    <main id="main">
      <section class="page-hero" style="padding-bottom: clamp(5rem, 9vw, 7rem)">
        <div class="wrap">
          <nav class="crumbs" aria-label="Breadcrumb"><a href="index.php">Home</a><span>/</span><span>Create your organisation</span></nav>
          <h1 class="display h-lg">Create your organisation’s <em>workspace</em>.</h1>
          <p class="lede">Three short steps. You’ll become the organisation’s Super Admin and can invite your executives once you’re in.</p>
        </div>
      </section>

      <section class="section" style="padding-top: 0; margin-top: clamp(-4rem, -6vw, -3rem)">
        <div class="wrap">
          <?php if ($status === 'success'): ?>
            <div class="signup-card" style="max-width: 640px; margin-inline: auto; text-align: center; display: grid; gap: 1.25rem; justify-items: center">
              <span class="app-modal-icon" style="background: #e8f5ee; color: var(--ok); margin: 0">&#10003;</span>
              <h2 class="display h-md">Your workspace is ready.</h2>
              <?php $successTrial = (int) ($_GET['trial'] ?? 0); $successPlan = $plans[$_GET['plan'] ?? ''] ?? null; ?>
              <?php if ($successTrial > 0): ?>
                <p class="lede" style="margin-inline: auto">Your <strong><?php echo $successTrial; ?>-day free trial</strong> has started. Sign in with the username and password you just chose, then add your zones and titles and invite your executives.</p>
              <?php elseif ($successPlan): ?>
                <p class="lede" style="margin-inline: auto">Sign in with the username and password you just chose. You’ll be taken to Billing to activate the <strong><?php echo htmlspecialchars($successPlan['name']); ?></strong> plan (₦<?php echo number_format((int) $successPlan['price']); ?> / month) with Paystack.</p>
              <?php else: ?>
                <p class="lede" style="margin-inline: auto">Sign in with the username and password you just chose. Start by adding your zones and titles, then invite your executives.</p>
              <?php endif; ?>
              <a href="admin/index.php" class="btn btn-ink">Sign in to your workspace <iconify-icon icon="ph:arrow-right-bold"></iconify-icon></a>
            </div>
          <?php else: ?>
          <div class="signup-shell">
            <aside class="signup-steps" aria-label="Registration progress">
              <h2>Registration</h2>
              <div class="stepper-step active" data-step="1"><span class="n">1</span><div>Organisation<small>Name, type and plan</small></div></div>
              <div class="stepper-step" data-step="2"><span class="n">2</span><div>Your details<small>The first administrator</small></div></div>
              <div class="stepper-step" data-step="3"><span class="n">3</span><div>Sign-in<small>Username and password</small></div></div>
              <p class="aside-note"><iconify-icon icon="ph:lock-key-duotone" style="color: var(--brass-600)"></iconify-icon> Your organisation’s data is kept in its own private workspace.</p>
            </aside>

            <div class="signup-card">
              <?php if ($status === 'error'): ?>
                <div class="notice notice-error" role="alert" style="margin-bottom: 1.5rem"><iconify-icon icon="ph:warning-circle-fill"></iconify-icon><span><?php echo htmlspecialchars($statusMessage !== '' ? $statusMessage : 'Signup could not be completed. Please try again.', ENT_QUOTES, 'UTF-8'); ?></span></div>
              <?php endif; ?>
              <div class="notice notice-error" id="formNotice" role="alert" hidden style="margin-bottom: 1.5rem"><iconify-icon icon="ph:warning-circle-fill"></iconify-icon><span></span></div>

              <form id="signupForm" action="proc-signup.php" method="POST" novalidate>
                <!-- The person registering the organisation is its first, owning administrator. -->
                <input type="hidden" name="adminRole" value="super_admin" />

                <!-- STEP 1 -->
                <div class="form-step active" id="step-1">
                  <div class="step-head">
                    <small>Step 1 of 3</small>
                    <h3>About your organisation</h3>
                    <p>This is how your organisation will appear to its administrators and members.</p>
                  </div>
                  <div class="form-grid">
                    <div class="field full">
                      <label for="orgName">Organisation name <span class="req">*</span></label>
                      <input type="text" id="orgName" name="orgName" placeholder="e.g. Order of the Golden Key" autocomplete="organization" required maxlength="100" />
                    </div>
                    <div class="field full">
                      <span id="orgTypeLabel" style="font-size: 0.85rem; font-weight: 700">Type of organisation <span class="req" style="color: var(--brass-600)">*</span></span>
                      <div class="type-grid" role="radiogroup" aria-labelledby="orgTypeLabel" data-required="orgType">
                        <?php foreach ($orgTypes as $key => [$label, $icon]): ?>
                          <div class="type-option">
                            <input type="radio" id="type-<?php echo $key; ?>" name="orgType" value="<?php echo $key; ?>" />
                            <label for="type-<?php echo $key; ?>"><iconify-icon icon="<?php echo $icon; ?>"></iconify-icon><?php echo htmlspecialchars($label); ?></label>
                          </div>
                        <?php endforeach; ?>
                      </div>
                    </div>
                    <div class="field">
                      <label for="orgEmail">Organisation email <span class="req">*</span></label>
                      <input type="email" id="orgEmail" name="orgEmail" placeholder="secretariat@example.org" autocomplete="email" required maxlength="100" />
                    </div>
                    <div class="field">
                      <label for="orgPhone">Organisation phone <span class="req">*</span></label>
                      <input type="tel" id="orgPhone" name="orgPhone" placeholder="+234 800 000 0000" autocomplete="tel" required maxlength="30" />
                    </div>
                    <div class="field">
                      <label for="orgCountry">Country <span class="req">*</span></label>
                      <input type="text" id="orgCountry" name="orgCountry" placeholder="e.g. Nigeria" autocomplete="country-name" required maxlength="50" />
                    </div>
                    <div class="field">
                      <label for="orgState">State / province <span class="req">*</span></label>
                      <input type="text" id="orgState" name="orgState" placeholder="e.g. Lagos" autocomplete="address-level1" required maxlength="40" />
                    </div>
                    <div class="field">
                      <label for="orgMembers">Approximate number of members <span class="req">*</span></label>
                      <input type="number" id="orgMembers" name="orgMembers" placeholder="e.g. 250" min="1" inputmode="numeric" required />
                    </div>
                    <div class="field full">
                      <span id="planLabel" style="font-size: 0.85rem; font-weight: 700">Plan <span class="req" style="color: var(--brass-600)">*</span></span>
                      <div class="type-grid" role="radiogroup" aria-labelledby="planLabel" data-required="orgPricing" style="grid-template-columns: repeat(3, 1fr)">
                        <?php foreach ($plans as $key => $plan): ?>
                          <div class="type-option">
                            <input type="radio" id="plan-<?php echo $key; ?>" name="orgPricing" value="<?php echo $key; ?>"<?php echo $key === $selectedPlan ? ' checked' : ''; ?> />
                            <label for="plan-<?php echo $key; ?>">
                              <span><?php echo htmlspecialchars($plan['name']); ?></span>
                              <span style="font-family: var(--font-display); font-size: 1.5rem; font-weight: 500">₦<?php echo number_format((int) $plan['price']); ?><small style="font-family: var(--font-ui); font-size: 0.78rem; color: var(--text-3); font-weight: 600"> / month</small></span>
                              <?php if (!empty($plan['trial_days'])): ?><span class="plan-trial" style="margin: 0"><iconify-icon icon="ph:gift-duotone"></iconify-icon> <?php echo (int) $plan['trial_days']; ?> days free</span><?php endif; ?>
                              <span style="font-weight: 500; color: var(--text-2); font-size: 0.8rem"><?php echo htmlspecialchars($plan['blurb']); ?></span>
                            </label>
                          </div>
                        <?php endforeach; ?>
                      </div>
                    </div>
                  </div>
                  <div class="step-actions right-only">
                    <button type="button" class="btn btn-ink" data-goto="2">Continue <iconify-icon icon="ph:arrow-right-bold"></iconify-icon></button>
                  </div>
                </div>

                <!-- STEP 2 -->
                <div class="form-step" id="step-2">
                  <div class="step-head">
                    <small>Step 2 of 3</small>
                    <h3>Your details</h3>
                    <p>You’ll be the organisation’s Super Admin, with full control of its settings and administrators.</p>
                  </div>
                  <div class="form-grid">
                    <div class="field">
                      <label for="adminFirstName">First name <span class="req">*</span></label>
                      <input type="text" id="adminFirstName" name="adminFirstName" autocomplete="given-name" required maxlength="100" />
                    </div>
                    <div class="field">
                      <label for="adminLastName">Last name <span class="req">*</span></label>
                      <input type="text" id="adminLastName" name="adminLastName" autocomplete="family-name" required maxlength="100" />
                    </div>
                    <div class="field">
                      <label for="adminEmail">Your email <span class="req">*</span></label>
                      <input type="email" id="adminEmail" name="adminEmail" autocomplete="email" required maxlength="150" />
                      <span class="field-hint">You can also sign in with this email.</span>
                    </div>
                    <div class="field">
                      <label for="adminPhone">Your phone <span class="req">*</span></label>
                      <input type="tel" id="adminPhone" name="adminPhone" placeholder="08012345678" autocomplete="tel" inputmode="tel" required maxlength="20" />
                      <span class="field-hint">Digits only; spaces and + are removed.</span>
                    </div>
                    <div class="field full">
                      <label for="adminJobTitle">Your office in the organisation <span class="req">*</span></label>
                      <input type="text" id="adminJobTitle" name="adminJobTitle" placeholder="e.g. Grand Secretary, National President" required maxlength="200" />
                    </div>
                  </div>
                  <div class="step-actions">
                    <button type="button" class="btn btn-ghost" data-goto="1"><iconify-icon icon="ph:arrow-left-bold"></iconify-icon> Back</button>
                    <button type="button" class="btn btn-ink" data-goto="3">Continue <iconify-icon icon="ph:arrow-right-bold"></iconify-icon></button>
                  </div>
                </div>

                <!-- STEP 3 -->
                <div class="form-step" id="step-3">
                  <div class="step-head">
                    <small>Step 3 of 3</small>
                    <h3>Choose how you’ll sign in</h3>
                    <p>Use a strong password. You can change it later from your account settings.</p>
                  </div>
                  <div class="form-grid">
                    <div class="field full">
                      <label for="accUsername">Username <span class="req">*</span></label>
                      <input type="text" id="accUsername" name="accUsername" autocomplete="username" required maxlength="60" />
                    </div>
                    <div class="field">
                      <label for="accPassword">Password <span class="req">*</span></label>
                      <div class="password-wrap">
                        <input type="password" id="accPassword" name="accPassword" autocomplete="new-password" required minlength="8" />
                        <button type="button" data-toggle-password="accPassword" aria-label="Show password"><iconify-icon icon="ph:eye"></iconify-icon></button>
                      </div>
                      <span class="field-hint">At least 8 characters.</span>
                    </div>
                    <div class="field">
                      <label for="accConfirmPassword">Confirm password <span class="req">*</span></label>
                      <div class="password-wrap">
                        <input type="password" id="accConfirmPassword" name="accConfirmPassword" autocomplete="new-password" required minlength="8" />
                        <button type="button" data-toggle-password="accConfirmPassword" aria-label="Show password"><iconify-icon icon="ph:eye"></iconify-icon></button>
                      </div>
                    </div>
                  </div>
                  <div class="step-actions">
                    <button type="button" class="btn btn-ghost" data-goto="2"><iconify-icon icon="ph:arrow-left-bold"></iconify-icon> Back</button>
                    <button type="submit" class="btn btn-brass">Create organisation <iconify-icon icon="ph:check-bold"></iconify-icon></button>
                  </div>
                </div>
              </form>
              <p class="auth-foot" style="margin-top: 1.5rem">Already registered? <a href="admin/index.php">Sign in</a></p>
            </div>
          </div>
          <?php endif; ?>
        </div>
      </section>
    </main>

    <?php include __DIR__ . '/inc/site-footer.php'; ?>
    <script>
      (function () {
        var form = document.getElementById("signupForm");
        if (!form) return;
        var notice = document.getElementById("formNotice");
        var current = 1;

        function showNotice(text) {
          if (!text) { notice.hidden = true; return; }
          notice.querySelector("span").textContent = text;
          notice.hidden = false;
        }

        function stepEl(n) { return document.getElementById("step-" + n); }

        function validateStep(n) {
          var step = stepEl(n), firstInvalid = null;
          step.querySelectorAll("input:not([type=radio]):not([type=hidden])").forEach(function (field) {
            var value = field.value.trim();
            var invalid = field.required && !value;
            if (!invalid && value && field.type === "email") invalid = !field.validity.valid;
            if (!invalid && value && field.minLength > 0) invalid = value.length < field.minLength;
            if (!invalid && field.type === "number" && value) invalid = Number(value) < 1;
            field.classList.toggle("input-error", invalid);
            field.setAttribute("aria-invalid", invalid ? "true" : "false");
            if (invalid && !firstInvalid) firstInvalid = field;
          });
          step.querySelectorAll("[data-required]").forEach(function (group) {
            var checked = group.querySelector("input:checked");
            group.classList.toggle("input-error", !checked);
            if (!checked && !firstInvalid) firstInvalid = group.querySelector("input");
          });
          if (n === 3) {
            var pw = document.getElementById("accPassword"), confirm = document.getElementById("accConfirmPassword");
            if (pw.value && confirm.value && pw.value !== confirm.value) {
              confirm.classList.add("input-error");
              if (!firstInvalid) firstInvalid = confirm;
              showNotice("The passwords don’t match. Enter the same password in both fields.");
              firstInvalid.focus();
              return false;
            }
          }
          if (firstInvalid) {
            showNotice("Please complete the highlighted fields.");
            firstInvalid.focus();
            return false;
          }
          showNotice("");
          return true;
        }

        function goTo(n) {
          if (n > current) {
            for (var s = current; s < n; s++) { if (!validateStep(s)) { return; } }
          }
          stepEl(current).classList.remove("active");
          stepEl(n).classList.add("active");
          document.querySelectorAll(".signup-steps .stepper-step").forEach(function (item) {
            var i = parseInt(item.getAttribute("data-step"), 10);
            item.classList.toggle("active", i === n);
            item.classList.toggle("done", i < n);
          });
          current = n;
          var first = stepEl(n).querySelector("input:not([type=hidden])");
          if (first) first.focus({ preventScroll: true });
          document.querySelector(".signup-card").scrollIntoView({ behavior: "smooth", block: "start" });
        }

        form.querySelectorAll("[data-goto]").forEach(function (btn) {
          btn.addEventListener("click", function () { goTo(parseInt(btn.getAttribute("data-goto"), 10)); });
        });

        // Enter key advances a step instead of submitting early.
        form.addEventListener("keydown", function (event) {
          if (event.key === "Enter" && current < 3 && event.target.tagName === "INPUT") {
            event.preventDefault();
            goTo(current + 1);
          }
        });

        form.addEventListener("submit", function (event) {
          for (var s = 1; s <= 3; s++) {
            if (!validateStep(s)) {
              event.preventDefault();
              if (s !== current) goTo(s);
              validateStep(s);
              return;
            }
          }
          var submit = form.querySelector("[type=submit]");
          submit.disabled = true;
          submit.textContent = "Creating your workspace…";
        });

        form.addEventListener("change", function (event) {
          if (event.target.type === "radio") {
            var group = event.target.closest("[data-required]");
            if (group) group.classList.remove("input-error");
          }
        });

      })();
    </script>
  </body>
</html>
