<?php
$pageTitle = 'Associa8 — Administration for fraternities, societies & associations';
$activeNav = 'home';
$plans = require __DIR__ . '/inc/plans.php';
?>
<!doctype html>
<html lang="en" class="no-js">
  <head>
    <?php include __DIR__ . '/inc/site-head.php'; ?>
  </head>
  <body class="site">
    <?php include __DIR__ . '/inc/site-header.php'; ?>

    <main id="main">
      <!-- HERO ============================================================ -->
      <section class="hero on-dark">
        <div class="wrap hero-grid">
          <div class="hero-copy">
            <span class="hero-badge"><b>Multi-tenant</b> One platform, every fellowship</span>
            <h1 class="display h-xl">
              Govern every chapter. Admit every candidate. <em>Account for every due.</em>
            </h1>
            <p class="lede">
              Associa8 is the administration platform for fraternities, sororities, societies
              and associations. Each organisation gets its own secure workspace for its members,
              chapters, admissions, dues, events and records.
            </p>
            <div class="hero-ctas">
              <a href="signup.php" class="btn btn-brass">
                Create your organisation <iconify-icon icon="ph:arrow-right-bold"></iconify-icon>
              </a>
              <a href="contact.php" class="btn btn-ghost-dark">Book a walkthrough</a>
            </div>
            <div class="hero-assurances">
              <span><iconify-icon icon="ph:check-circle-fill"></iconify-icon> 30 days free on Basic</span>
              <span><iconify-icon icon="ph:check-circle-fill"></iconify-icon> Data isolated per organisation</span>
              <span><iconify-icon icon="ph:check-circle-fill"></iconify-icon> Online dues via Paystack</span>
            </div>
          </div>

          <div class="mock" aria-hidden="true">
            <div class="mock-window">
              <div class="mock-bar"><i></i><i></i><i></i><span>associa8 · Grand Chapter</span></div>
              <div class="mock-body">
                <div class="mock-side">
                  <b>Order of the Golden Key</b>
                  <span class="on">Overview</span>
                  <span>Members</span>
                  <span>Chapters</span>
                  <span>Admissions</span>
                  <span>Dues &amp; levies</span>
                  <span>Events</span>
                  <span>Documents</span>
                </div>
                <div class="mock-main">
                  <div class="mock-title">Good evening, Worthy Grand Secretary</div>
                  <div class="mock-stats">
                    <div class="mock-stat"><small>Members</small><strong>1,248</strong><em>+36 this term</em></div>
                    <div class="mock-stat"><small>Dues collected</small><strong>₦18.4m</strong><em>72% of target</em></div>
                    <div class="mock-stat"><small>Candidates</small><strong>37</strong><em>12 awaiting CBT</em></div>
                  </div>
                  <div class="mock-table">
                    <div class="mock-row head"><span>Chapter</span><span>Members</span><span>Dues paid</span></div>
                    <div class="mock-row"><b>Lagos Chapter</b><span>412</span><span class="bar"><i style="width: 84%"></i></span></div>
                    <div class="mock-row"><b>Abuja Chapter</b><span>288</span><span class="bar"><i style="width: 71%"></i></span></div>
                    <div class="mock-row"><b>London Chapter</b><span>164</span><span class="bar"><i style="width: 92%"></i></span></div>
                    <div class="mock-row"><b>Accra Chapter</b><span>131</span><span class="bar"><i style="width: 58%"></i></span></div>
                  </div>
                </div>
              </div>
            </div>
            <div class="float-card float-a">
              <span class="ico"><iconify-icon icon="ph:check-fat-fill"></iconify-icon></span>
              <div><strong>Annual dues received</strong><small>Bro. Tunde A. · Lagos · ₦25,000</small></div>
            </div>
            <div class="float-card float-b">
              <span class="ico"><iconify-icon icon="ph:exam-duotone"></iconify-icon></span>
              <div><strong>Candidate passed CBT</strong><small>Scored 82% · ready for approval</small></div>
            </div>
          </div>
        </div>
      </section>

      <!-- AUDIENCE STRIP ===================================================== -->
      <section class="strip" aria-label="Organisations served">
        <div class="wrap strip-inner">
          <span class="strip-label">Built for</span>
          <div class="strip-items">
            <span><iconify-icon icon="ph:shield-chevron-duotone"></iconify-icon> Fraternities</span>
            <span><iconify-icon icon="ph:flower-lotus-duotone"></iconify-icon> Sororities</span>
            <span><iconify-icon icon="ph:scroll-duotone"></iconify-icon> Learned societies</span>
            <span><iconify-icon icon="ph:briefcase-duotone"></iconify-icon> Professional bodies</span>
            <span><iconify-icon icon="ph:graduation-cap-duotone"></iconify-icon> Alumni associations</span>
            <span><iconify-icon icon="ph:church-duotone"></iconify-icon> Faith &amp; cultural groups</span>
          </div>
        </div>
      </section>

      <!-- WHO IT'S FOR ======================================================= -->
      <section class="section" id="who">
        <div class="wrap">
          <div class="section-head split reveal">
            <div>
              <span class="eyebrow">Who it’s for</span>
              <h2 class="display h-lg" style="margin-top: 1rem">One platform, shaped to <em>how your organisation is governed</em>.</h2>
            </div>
            <p class="lede">
              Brotherhoods, sisterhoods, guilds and associations share the same backbone:
              a register of members, offices and ranks, local chapters, an intake process
              and dues. Associa8 gives each of them that backbone, in its own private workspace.
            </p>
          </div>

          <div class="audience-grid">
            <article class="audience-card featured reveal">
              <span class="ico"><iconify-icon icon="ph:shield-chevron-duotone"></iconify-icon></span>
              <h3>Fraternities &amp; sororities</h3>
              <p>Run the grand chapter and every local chapter from one register, with an intake process that keeps candidates moving.</p>
              <ul class="ticks">
                <li>Chapters as zones &amp; sub-zones</li>
                <li>Offices and ranks at every level</li>
                <li>Candidate review and entrance exams</li>
                <li>Chapter dues and special levies</li>
              </ul>
            </article>
            <article class="audience-card reveal">
              <span class="ico"><iconify-icon icon="ph:briefcase-duotone"></iconify-icon></span>
              <h3>Professional bodies</h3>
              <p>Admit members against a standard, keep the register current and publish guidance to the right branches.</p>
              <ul class="ticks">
                <li>Timed CBT admission exams</li>
                <li>Branch-level administrators</li>
                <li>Circulars in the document library</li>
              </ul>
            </article>
            <article class="audience-card reveal">
              <span class="ico"><iconify-icon icon="ph:graduation-cap-duotone"></iconify-icon></span>
              <h3>Alumni &amp; old students</h3>
              <p>Organise by set, region or house, raise project levies and fill reunion seats without a spreadsheet.</p>
              <ul class="ticks">
                <li>Project levies by group</li>
                <li>Paid events with waitlists</li>
                <li>Attendance history</li>
              </ul>
            </article>
            <article class="audience-card reveal">
              <span class="ico"><iconify-icon icon="ph:users-three-duotone"></iconify-icon></span>
              <h3>Societies, clubs &amp; groups</h3>
              <p>Faith, cultural and community groups get a clear register, meeting attendance and one place for members to pay.</p>
              <ul class="ticks">
                <li>Parishes, branches or districts</li>
                <li>Meeting attendance records</li>
                <li>Member portal on any phone</li>
              </ul>
            </article>
          </div>
        </div>
      </section>

      <!-- GOVERNANCE / HIERARCHY ============================================ -->
      <section class="section section-ink on-dark" id="governance">
        <div class="wrap hierarchy">
          <div class="reveal">
            <span class="eyebrow">Governance</span>
            <h2 class="display h-lg" style="margin-top: 1rem">Your structure, <em>mirrored</em> — and every office sees only what it should.</h2>
            <p class="lede" style="margin-top: 1.25rem">
              Model headquarters, regions and local chapters, assign titles at each level,
              and invite executives with access scoped to their part of the organisation.
            </p>
            <div class="role-list">
              <div class="role">
                <span class="ico"><iconify-icon icon="ph:crown-simple-duotone"></iconify-icon></span>
                <div><strong>Super Admin</strong><p>The organisation’s owner. Controls settings and decides who administers what.</p></div>
              </div>
              <div class="role">
                <span class="ico"><iconify-icon icon="ph:identification-badge-duotone"></iconify-icon></span>
                <div><strong>Admin</strong><p>The secretariat. Runs members, admissions, finance and events across the organisation.</p></div>
              </div>
              <div class="role">
                <span class="ico"><iconify-icon icon="ph:map-pin-area-duotone"></iconify-icon></span>
                <div><strong>Zonal &amp; sub-zonal admins</strong><p>Chapter and regional officers who see and manage only the members in their area.</p></div>
              </div>
            </div>
          </div>

          <div class="tree reveal" aria-label="Example organisation structure">
            <div class="tree-level">
              <div class="node root"><small>Headquarters</small><strong>Grand Chapter</strong><span>Super Admin · Admins</span></div>
            </div>
            <div class="tree-level">
              <div class="node"><small>Zone</small><strong>West Region</strong><span>Zonal Admin</span></div>
              <div class="node"><small>Zone</small><strong>North Region</strong><span>Zonal Admin</span></div>
              <div class="node"><small>Zone</small><strong>Diaspora</strong><span>Zonal Admin</span></div>
            </div>
            <div class="tree-level leaves">
              <div class="node leaf"><small>Sub-zone</small><strong>Lagos</strong></div>
              <div class="node leaf"><small>Sub-zone</small><strong>Ibadan</strong></div>
              <div class="node leaf"><small>Sub-zone</small><strong>Abuja</strong></div>
              <div class="node leaf"><small>Sub-zone</small><strong>Kaduna</strong></div>
              <div class="node leaf"><small>Sub-zone</small><strong>London</strong></div>
            </div>
          </div>
        </div>
      </section>

      <!-- MODULES =========================================================== -->
      <section class="section section-white" id="platform">
        <div class="wrap">
          <div class="section-head center reveal">
            <span class="eyebrow">The platform</span>
            <h2 class="display h-lg">Everything the secretariat does, <em>in one place</em>.</h2>
            <p class="lede">From the first application to the annual general meeting, every record lives in one workspace your executives can share.</p>
          </div>

          <div class="modules reveal">
            <article class="module">
              <span class="ico"><iconify-icon icon="ph:address-book-duotone"></iconify-icon></span>
              <h3>Member register</h3>
              <p>A searchable directory with member codes, offices, chapters, status and dues standing for every member.</p>
            </article>
            <article class="module">
              <span class="ico"><iconify-icon icon="ph:tree-structure-duotone"></iconify-icon></span>
              <h3>Chapters &amp; offices</h3>
              <p>Zones and sub-zones for your regions and chapters, with titles and offices defined at each level.</p>
            </article>
            <article class="module">
              <span class="ico"><iconify-icon icon="ph:user-plus-duotone"></iconify-icon></span>
              <h3>Admissions</h3>
              <p>Capture applications singly or in bulk, review candidates and move them from applicant to member.</p>
            </article>
            <article class="module">
              <span class="ico"><iconify-icon icon="ph:exam-duotone"></iconify-icon></span>
              <h3>CBT entrance exams</h3>
              <p>Build question banks, schedule exams and email access codes. Scoring is automatic and results go on file.</p>
            </article>
            <article class="module">
              <span class="ico"><iconify-icon icon="ph:coins-duotone"></iconify-icon></span>
              <h3>Dues, levies &amp; payments</h3>
              <p>Annual dues per chapter, one-off levies, online payments through Paystack and audited offline receipts.</p>
            </article>
            <article class="module">
              <span class="ico"><iconify-icon icon="ph:calendar-star-duotone"></iconify-icon></span>
              <h3>Events &amp; attendance</h3>
              <p>Publish meetings and functions with capacity, paid bookings and waitlists, and keep attendance records.</p>
            </article>
            <article class="module">
              <span class="ico"><iconify-icon icon="ph:folder-lock-duotone"></iconify-icon></span>
              <h3>Document library</h3>
              <p>Share constitutions, minutes and circulars with the whole organisation or a single chapter.</p>
            </article>
            <article class="module">
              <span class="ico"><iconify-icon icon="ph:chats-circle-duotone"></iconify-icon></span>
              <h3>Secretariat inbox</h3>
              <p>Members write to the organisation privately; any active admin can pick up and reply.</p>
            </article>
            <article class="module">
              <span class="ico"><iconify-icon icon="ph:gavel-duotone"></iconify-icon></span>
              <h3>Discipline records</h3>
              <p>Record suspensions and reinstatements with reasons, and member status updates automatically.</p>
            </article>
          </div>
        </div>
      </section>

      <!-- ADMISSIONS PIPELINE =============================================== -->
      <section class="section section-paper2" id="admissions">
        <div class="wrap">
          <div class="section-head center reveal">
            <span class="eyebrow">Intake</span>
            <h2 class="display h-lg">From application to <em>initiation</em>, without the paper trail.</h2>
            <p class="lede">A complete intake process for any organisation that admits members against a standard.</p>
          </div>
          <ol class="pipeline reveal">
            <li class="stage"><span class="dot"><iconify-icon icon="ph:file-text-duotone"></iconify-icon></span><small>01</small><strong>Application</strong><p>Entered by staff or imported from CSV.</p></li>
            <li class="stage"><span class="dot"><iconify-icon icon="ph:magnifying-glass-duotone"></iconify-icon></span><small>02</small><strong>Review</strong><p>Candidates are screened and placed under review.</p></li>
            <li class="stage"><span class="dot"><iconify-icon icon="ph:envelope-simple-open-duotone"></iconify-icon></span><small>03</small><strong>Exam scheduled</strong><p>An access code is emailed for the set date.</p></li>
            <li class="stage"><span class="dot"><iconify-icon icon="ph:timer-duotone"></iconify-icon></span><small>04</small><strong>Timed CBT</strong><p>Answers are scored the moment they’re submitted.</p></li>
            <li class="stage"><span class="dot"><iconify-icon icon="ph:seal-check-duotone"></iconify-icon></span><small>05</small><strong>Approval</strong><p>The admissions office approves or declines.</p></li>
            <li class="stage"><span class="dot"><iconify-icon icon="ph:user-circle-check-duotone"></iconify-icon></span><small>06</small><strong>Member</strong><p>A member record and portal account are created.</p></li>
          </ol>
        </div>
      </section>

      <!-- MEMBER PORTAL ===================================================== -->
      <section class="section" id="portal">
        <div class="wrap split">
          <div class="split-copy reveal">
            <span class="eyebrow">Member portal</span>
            <h2 class="display h-lg">Members serve themselves. <em>The secretariat breathes.</em></h2>
            <p class="lede">Every member gets a private portal that works on any phone, so the questions that used to land on the secretary’s desk answer themselves.</p>
            <ul class="feature-list">
              <li><span class="ico"><iconify-icon icon="ph:wallet-duotone"></iconify-icon></span><div><strong>Dues and levies, paid online</strong><p>Members see exactly what they owe and settle it by card or transfer.</p></div></li>
              <li><span class="ico"><iconify-icon icon="ph:ticket-duotone"></iconify-icon></span><div><strong>Book seats at functions</strong><p>Reserve a place, join the waitlist, or cancel to free a seat for a brother or sister.</p></div></li>
              <li><span class="ico"><iconify-icon icon="ph:files-duotone"></iconify-icon></span><div><strong>Records in their pocket</strong><p>Profile, attendance history, documents and messages to the secretariat.</p></div></li>
            </ul>
            <div><a class="link-arrow" href="member-login.php">Open the member portal <iconify-icon icon="ph:arrow-right-bold"></iconify-icon></a></div>
          </div>

          <div class="phone reveal" aria-hidden="true">
            <div class="phone-screen">
              <div class="phone-head">
                <small>Lagos Chapter · Member since 2019</small>
                <strong>Welcome back, Bro. Chidi</strong>
                <span class="chip">Good standing</span>
              </div>
              <div class="phone-body">
                <div class="p-card">
                  <small>Annual dues 2026</small>
                  <strong>₦16,000 <span style="font-size: 0.75rem; color: var(--text-3); font-weight: 600">of ₦25,000 paid</span></strong>
                  <div class="bar"><i></i></div>
                  <span class="p-btn">Pay balance</span>
                </div>
                <div class="p-card">
                  <small>Upcoming</small>
                  <div class="p-row"><span class="d">DEC<b>12</b></span><div><strong style="font-size: 0.82rem; margin: 0">Founders’ Day dinner</strong>Eko Hotel</div><em>Booked</em></div>
                  <div class="p-row"><span class="d">JAN<b>18</b></span><div><strong style="font-size: 0.82rem; margin: 0">Chapter meeting</strong>Ikoyi</div></div>
                </div>
                <div class="p-card">
                  <small>Latest documents</small>
                  <div class="p-row"><iconify-icon icon="ph:file-pdf-duotone" style="font-size: 1.3rem; color: var(--bad)"></iconify-icon>Constitution (2025 rev.)</div>
                  <div class="p-row"><iconify-icon icon="ph:file-doc-duotone" style="font-size: 1.3rem; color: var(--ink-600)"></iconify-icon>AGM minutes — November</div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- TRUST ============================================================= -->
      <section class="section section-ink on-dark">
        <div class="wrap">
          <div class="section-head reveal">
            <span class="eyebrow">Trust</span>
            <h2 class="display h-lg">Built for records that <em>outlive every administration</em>.</h2>
          </div>
          <div class="trust-grid">
            <article class="trust-card reveal">
              <iconify-icon class="ico" icon="ph:buildings-duotone"></iconify-icon>
              <h3>Every organisation is its own tenant</h3>
              <p>Members, finances and documents belong to one organisation’s workspace and are never shown to another.</p>
            </article>
            <article class="trust-card reveal">
              <iconify-icon class="ico" icon="ph:lock-key-duotone"></iconify-icon>
              <h3>Access follows your hierarchy</h3>
              <p>Executives join by invitation, and their access is limited to their own region or chapter.</p>
            </article>
            <article class="trust-card reveal">
              <iconify-icon class="ico" icon="ph:receipt-duotone"></iconify-icon>
              <h3>Money you can reconcile</h3>
              <p>Online payments are verified with Paystack. Offline receipts are recorded against the member who paid, with an audit entry.</p>
            </article>
          </div>
        </div>
      </section>

      <!-- HOW IT WORKS ====================================================== -->
      <section class="section">
        <div class="wrap">
          <div class="section-head center reveal">
            <span class="eyebrow">Getting started</span>
            <h2 class="display h-lg">Up and running <em>before your next meeting</em>.</h2>
          </div>
          <div class="steps">
            <article class="step reveal"><span class="num">I</span><h3>Create your organisation</h3><p>Register your organisation and its first administrator. Your private workspace is ready straight away.</p></article>
            <article class="step reveal"><span class="num">II</span><h3>Shape your structure</h3><p>Add regions and chapters, define offices and titles, set annual dues, and invite your executives.</p></article>
            <article class="step reveal"><span class="num">III</span><h3>Bring members in</h3><p>Add members, import applicants and open the portal, so dues, bookings and records start flowing.</p></article>
          </div>
        </div>
      </section>

      <!-- PRICING =========================================================== -->
      <section class="section section-white" id="pricing">
        <div class="wrap">
          <div class="section-head split reveal">
            <div>
              <span class="eyebrow">Pricing</span>
              <h2 class="display h-lg" style="margin-top: 1rem">Plans that grow <em>with your roll</em>.</h2>
            </div>
            <div>
              <p class="lede">One flat monthly price per organisation, with no per-chapter fees. Start on Basic free for 30 days.</p>
              <p style="margin-top: 1rem"><a class="link-arrow" href="pricing.php">Compare every feature <iconify-icon icon="ph:arrow-right-bold"></iconify-icon></a></p>
            </div>
          </div>
          <div class="plans">
            <?php foreach ($plans as $planKey => $plan): ?>
              <article class="plan reveal<?php echo !empty($plan['featured']) ? ' featured' : ''; ?>">
                <?php if (!empty($plan['featured'])): ?><span class="plan-tag">Most chosen</span><?php endif; ?>
                <h3><?php echo htmlspecialchars($plan['name']); ?></h3>
                <p class="plan-desc"><?php echo htmlspecialchars($plan['blurb']); ?></p>
                <div class="plan-price"><strong>₦<?php echo number_format((int) $plan['price']); ?></strong><span>/ month</span></div>
                <?php if (!empty($plan['trial_days'])): ?><p class="plan-trial"><iconify-icon icon="ph:gift-duotone"></iconify-icon> First <?php echo (int) $plan['trial_days']; ?> days free</p><?php endif; ?>
                <ul class="ticks">
                  <?php foreach ($plan['features'] as $feature): ?><li><?php echo htmlspecialchars($feature); ?></li><?php endforeach; ?>
                </ul>
                <a href="signup.php?plan=<?php echo urlencode($planKey); ?>" class="btn <?php echo !empty($plan['featured']) ? 'btn-brass' : 'btn-ink'; ?> btn-block">Choose <?php echo htmlspecialchars($plan['name']); ?></a>
              </article>
            <?php endforeach; ?>
          </div>
        </div>
      </section>

      <!-- TESTIMONIALS ====================================================== -->
      <section class="section">
        <div class="wrap">
          <div class="section-head reveal">
            <span class="eyebrow">In their words</span>
            <h2 class="display h-lg">From the people who <em>keep the books</em>.</h2>
          </div>
          <div class="quotes">
            <figure class="quote reveal">
              <blockquote>Associa8 has completely transformed the way we manage our association. From member registration and attendance tracking to financial management, everything is finally in one place.</blockquote>
              <figcaption><img src="images/client1.png" alt="" /><div><strong>Mark W.</strong><span>Chairman, Charlton Group</span></div></figcaption>
            </figure>
            <figure class="quote reveal">
              <blockquote>We were drowning in spreadsheets for membership renewals. Associa8 let us track payments and send reminders in one place. Saves us hours each month.</blockquote>
              <figcaption><img src="images/client2.png" alt="" /><div><strong>Nneka O.</strong><span>Secretary, Community Association</span></div></figcaption>
            </figure>
            <figure class="quote reveal">
              <blockquote>Attendance tracking used to mean passing a sheet around meetings. Now members check in on their phones. Simple and no more lost data.</blockquote>
              <figcaption><img src="images/client3.png" alt="" /><div><strong>Joseph R.</strong><span>Treasurer, Professional Group</span></div></figcaption>
            </figure>
            <figure class="quote reveal">
              <blockquote>Setting up our organization took less than ten minutes. Adding members and assigning roles was straightforward. Exactly what a small association needs.</blockquote>
              <figcaption><img src="images/client4.png" alt="" /><div><strong>Adekemi K.</strong><span>President, Alumni Network</span></div></figcaption>
            </figure>
          </div>
        </div>
      </section>

      <!-- FAQ ================================================================ -->
      <section class="section section-white" id="faq">
        <div class="wrap faq">
          <div class="reveal">
            <span class="eyebrow">Questions</span>
            <h2 class="display h-lg" style="margin-top: 1rem">Asked by <em>secretaries</em> before they sign up.</h2>
            <p class="lede" style="margin-top: 1rem">Still unsure? <a href="contact.php" class="link-arrow">Talk to us</a></p>
          </div>
          <div class="faq-list reveal">
            <details open>
              <summary>Is our organisation’s data kept separate from others?</summary>
              <p>Yes. Each organisation is its own tenant on Associa8. Your administrators only ever see your members, payments and documents, and regional or chapter admins only see their own area.</p>
            </details>
            <details>
              <summary>Can it mirror our chapters and offices?</summary>
              <p>Zones and sub-zones map to whatever you call your levels: regions and chapters, provinces and branches, deaneries and parishes. Titles and offices can be defined at headquarters, zone and sub-zone level.</p>
            </details>
            <details>
              <summary>How do members pay their dues?</summary>
              <p>Annual dues are set per zone and sub-zone, and one-off levies can target the whole organisation or a single chapter. Members pay online through Paystack from their portal, and treasurers can record cash or transfer payments received offline.</p>
            </details>
            <details>
              <summary>How does the admissions process work?</summary>
              <p>Applicants are added individually or by CSV import and reviewed by your admissions office. Candidates can be scheduled for a timed CBT exam with an emailed access code. Scores are calculated automatically, and approved applicants become members.</p>
            </details>
            <details>
              <summary>Can our executives at different levels sign in?</summary>
              <p>Yes. The Super Admin invites Admins, Zonal Admins and Sub-zonal Admins by email. Each sets their own password and works only within the area they’ve been given.</p>
            </details>
            <details>
              <summary>How long does it take to get started?</summary>
              <p>Creating the organisation takes a few minutes. Most teams then add their zones, titles and dues, invite a few executives and start adding members the same day.</p>
            </details>
          </div>
        </div>
      </section>

      <!-- CTA =============================================================== -->
      <section class="section" style="padding-top: 0">
        <div class="wrap">
          <div class="cta-band reveal">
            <div>
              <h2 class="display h-lg">Give your organisation the administration it <em>deserves</em>.</h2>
              <p class="lede">Create your workspace now, or let us walk your executive council through it.</p>
            </div>
            <div class="cta-actions">
              <a href="signup.php" class="btn btn-brass">Create your organisation</a>
              <a href="contact.php" class="btn btn-ghost-dark">Book a walkthrough</a>
            </div>
          </div>
        </div>
      </section>
    </main>

    <?php include __DIR__ . '/inc/site-footer.php'; ?>
  </body>
</html>
