<?php
$pageTitle = 'About — Associa8';
$pageDescription = 'Why Associa8 exists: administration software built around how fraternities, societies and associations are actually governed.';
$activeNav = 'about';
?>
<!doctype html>
<html lang="en" class="no-js">
  <head>
    <?php include __DIR__ . '/inc/site-head.php'; ?>
  </head>
  <body class="site">
    <?php include __DIR__ . '/inc/site-header.php'; ?>

    <main id="main">
      <section class="page-hero">
        <div class="wrap">
          <nav class="crumbs" aria-label="Breadcrumb"><a href="index.php">Home</a><span>/</span><span>About</span></nav>
          <h1 class="display h-xl">Organisations outlast their officers. <em>Their records should too.</em></h1>
          <p class="lede">Associa8 exists so that every fraternity, society and association can hand its register, its accounts and its history from one administration to the next, intact.</p>
        </div>
      </section>

      <section class="section">
        <div class="wrap split" style="align-items: start">
          <div class="reveal">
            <span class="eyebrow">Why we built it</span>
            <h2 class="display h-lg" style="margin-top: 1rem">Most organisations are run from <em>a secretary’s laptop</em>.</h2>
          </div>
          <div class="prose reveal">
            <p>Membership organisations are governed in layers: a national or grand body, regions, local chapters, and offices at every level. Yet most of them still keep their records in spreadsheets, group chats and exercise books that change hands with every election.</p>
            <p><strong>Associa8 gives each organisation a proper home.</strong> One private workspace holds the member register, the chapter structure, the intake process, dues and levies, events, attendance and documents, with access matched to each officer’s responsibilities.</p>
            <p>We built it for fraternities and sororities first, because their needs are the most demanding: strict hierarchies, formal intake, ranks and offices, and dues that fund real obligations. Professional bodies, alumni associations, faith groups, cooperatives and clubs need the same backbone.</p>
          </div>
        </div>
      </section>

      <section class="section section-white" style="padding-block: clamp(3rem, 6vw, 4.5rem)">
        <div class="wrap">
          <div class="stat-row reveal">
            <div><strong>1</strong><span>Private workspace per organisation</span></div>
            <div><strong>3</strong><span>Levels of structure: headquarters, zone and sub-zone</span></div>
            <div><strong>4</strong><span>Administrator roles, each scoped to its area</span></div>
            <div><strong>6</strong><span>Stages from application to membership</span></div>
          </div>
        </div>
      </section>

      <section class="section">
        <div class="wrap">
          <div class="section-head reveal">
            <span class="eyebrow">What we stand for</span>
            <h2 class="display h-lg">Principles we <em>build by</em>.</h2>
          </div>
          <div class="values">
            <article class="value reveal">
              <iconify-icon class="ico" icon="ph:hand-heart-duotone"></iconify-icon>
              <h3>Stewardship</h3>
              <p>Members trust their organisation with personal details and money. Every feature we ship treats that trust as the first requirement, not an afterthought.</p>
            </article>
            <article class="value reveal">
              <iconify-icon class="ico" icon="ph:eye-slash-duotone"></iconify-icon>
              <h3>Discretion</h3>
              <p>Each organisation’s affairs stay inside its own workspace, and each officer sees only what their office requires.</p>
            </article>
            <article class="value reveal">
              <iconify-icon class="ico" icon="ph:infinity-duotone"></iconify-icon>
              <h3>Continuity</h3>
              <p>Administrations change; the register, the accounts and the minutes carry on. We design for the handover, not just the first term.</p>
            </article>
          </div>
        </div>
      </section>

      <section class="section section-white" id="faq">
        <div class="wrap faq">
          <div class="reveal">
            <span class="eyebrow">FAQ</span>
            <h2 class="display h-lg" style="margin-top: 1rem">Frequently asked <em>questions</em>.</h2>
            <p class="lede" style="margin-top: 1rem">Can’t find your answer? <a href="contact.php" class="link-arrow">Contact us</a></p>
          </div>
          <div class="faq-list reveal">
            <details open>
              <summary>What kinds of organisations use Associa8?</summary>
              <p>Fraternities and sororities, professional bodies, alumni and old students’ associations, faith and cultural groups, cooperatives, clubs and community associations: any organisation with members, officers and dues.</p>
            </details>
            <details>
              <summary>What does “multi-tenant” mean for us?</summary>
              <p>Many organisations use Associa8, but each one has its own separate workspace. Your administrators and members only ever see your organisation’s records.</p>
            </details>
            <details>
              <summary>Who can administer our organisation?</summary>
              <p>The person who registers the organisation becomes its Super Admin and can invite Admins, Zonal Admins and Sub-zonal Admins. Each invitation is sent by email, and the invitee sets their own password.</p>
            </details>
            <details>
              <summary>How do members get access?</summary>
              <p>Members sign in to the member portal with their email address. Approved applicants and members added by your administrators receive their portal access from your organisation.</p>
            </details>
            <details>
              <summary>Can we bring our existing members across?</summary>
              <p>Members can be added by your administrators, and applicants can be imported in bulk from a CSV template. Contact us if you have a large historic register to migrate.</p>
            </details>
          </div>
        </div>
      </section>

      <section class="section">
        <div class="wrap">
          <div class="cta-band reveal">
            <div>
              <h2 class="display h-lg">Start your organisation’s <em>next chapter</em>.</h2>
              <p class="lede">Register in minutes, or talk to us about bringing your whole executive council on board.</p>
            </div>
            <div class="cta-actions">
              <a href="signup.php" class="btn btn-brass">Create your organisation</a>
              <a href="contact.php" class="btn btn-ghost-dark">Talk to us</a>
            </div>
          </div>
        </div>
      </section>
    </main>

    <?php include __DIR__ . '/inc/site-footer.php'; ?>
  </body>
</html>
