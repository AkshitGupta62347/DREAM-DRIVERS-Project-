/* ============================================
   CSS VARIABLES & RESET
   ============================================ */
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

:root {
  --navy:       #0d1b3e;
  --navy-lt:    #162348;
  --blue:       #1a6bff;
  --blue-dk:    #0047cc;
  --blue-lt:    #e8f0ff;
  --slate:      #64748b;
  --silver:     #94a3b8;
  --smoke:      #f1f5fb;
  --white:      #ffffff;
  --border:     #e2e8f0;

  --green:      #059669;
  --green-lt:   #d1fae5;
  --amber:      #d97706;
  --amber-lt:   #fef3c7;
  --red:        #dc2626;
  --red-lt:     #fee2e2;

  --radius:     12px;
  --radius-sm:  8px;
  --shadow:     0 1px 3px rgba(0,0,0,.08), 0 4px 16px rgba(26,107,255,.06);
  --shadow-md:  0 4px 24px rgba(26,107,255,.12);
  --font:       'Plus Jakarta Sans', sans-serif;
  --trans:      all .2s ease;
}

body {
  font-family: var(--font);
  background: var(--smoke);
  color: var(--navy);
  min-height: 100vh;
  font-size: 14px;
}

a { text-decoration: none; color: inherit; }

/* ============================================
   LOGIN PAGE
   ============================================ */
.login-wrap {
  min-height: 100vh;
  display: grid;
  place-items: center;
  background: linear-gradient(135deg, #0d1b3e 0%, #1040a0 60%, #1a6bff 100%);
  position: relative;
  overflow: hidden;
}

.login-wrap::before {
  content: '';
  position: absolute;
  width: 600px; height: 600px;
  background: radial-gradient(circle, rgba(26,107,255,.25) 0%, transparent 70%);
  top: -200px; right: -100px;
  pointer-events: none;
}

.login-wrap::after {
  content: '';
  position: absolute;
  width: 400px; height: 400px;
  background: radial-gradient(circle, rgba(26,107,255,.15) 0%, transparent 70%);
  bottom: -150px; left: -100px;
  pointer-events: none;
}

.login-card {
  width: 100%; max-width: 420px;
  background: var(--white);
  border-radius: 20px;
  box-shadow: 0 24px 64px rgba(0,0,0,.3);
  padding: 48px 40px 40px;
  position: relative; z-index: 1;
  animation: fadeUp .5s ease both;
}

@keyframes fadeUp {
  from { opacity: 0; transform: translateY(24px); }
  to   { opacity: 1; transform: translateY(0); }
}

.login-brand {
  text-align: center;
  margin-bottom: 36px;
}

.brand-logo {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 56px; height: 56px;
  background: linear-gradient(135deg, #1a6bff, #0d47e8);
  border-radius: 16px;
  margin-bottom: 16px;
  box-shadow: 0 8px 24px rgba(26,107,255,.35);
}

.brand-logo svg { color: white; }

.login-brand h1 {
  font-size: 22px; font-weight: 800;
  color: var(--navy); letter-spacing: -.4px;
}

.login-brand p {
  font-size: 13px; color: var(--silver); margin-top: 4px;
}

.field { margin-bottom: 18px; }

.field label {
  display: block;
  font-size: 12px; font-weight: 600;
  letter-spacing: .5px; text-transform: uppercase;
  color: var(--slate); margin-bottom: 7px;
}

.field input {
  width: 100%;
  padding: 13px 16px;
  border: 1.5px solid var(--border);
  border-radius: var(--radius-sm);
  font-family: var(--font); font-size: 15px;
  color: var(--navy); background: var(--smoke);
  transition: var(--trans);
}

.field input:focus {
  outline: none;
  border-color: var(--blue);
  background: var(--white);
  box-shadow: 0 0 0 3px rgba(26,107,255,.12);
}

.btn-login {
  width: 100%; padding: 14px;
  background: linear-gradient(135deg, #1a6bff, #0d47e8);
  color: white; border: none;
  border-radius: var(--radius-sm);
  font-family: var(--font); font-size: 15px; font-weight: 700;
  cursor: pointer; transition: var(--trans); margin-top: 8px;
  box-shadow: 0 4px 16px rgba(26,107,255,.35);
}

.btn-login:hover { transform: translateY(-1px); box-shadow: 0 8px 24px rgba(26,107,255,.45); }

.alert-error {
  background: var(--red-lt);
  border: 1px solid #fca5a5;
  color: var(--red);
  padding: 12px 16px;
  border-radius: 8px;
  font-size: 13px;
  margin-bottom: 20px;
}

/* ============================================
   MAIN LAYOUT
   ============================================ */
.layout { display: flex; min-height: 100vh; }

/* SIDEBAR */
.sidebar {
  width: 240px; flex-shrink: 0;
  background: var(--navy);
  display: flex; flex-direction: column;
  position: fixed; top: 0; left: 0; bottom: 0;
  z-index: 100; overflow-y: auto;
}

.sidebar-brand {
  padding: 24px 20px 18px;
  border-bottom: 1px solid rgba(255,255,255,.07);
  display: flex; align-items: center; gap: 10px;
}

.brand-mark {
  width: 36px; height: 36px;
  background: linear-gradient(135deg, #1a6bff, #0d47e8);
  border-radius: 10px;
  display: grid; place-items: center;
  font-size: 14px; font-weight: 800; color: white;
  flex-shrink: 0;
}

.brand-text .name {
  font-size: 14px; font-weight: 800; color: white;
  letter-spacing: -.2px; line-height: 1.1;
}

.brand-text .sub {
  font-size: 10px; color: rgba(255,255,255,.3);
  letter-spacing: .3px; margin-top: 1px;
}

.sidebar-nav { padding: 12px 10px; flex: 1; }

.nav-section-label {
  font-size: 10px; font-weight: 700;
  letter-spacing: 1px; text-transform: uppercase;
  color: rgba(255,255,255,.25);
  padding: 10px 12px 6px;
}

.nav-link {
  display: flex; align-items: center; gap: 10px;
  padding: 10px 12px;
  border-radius: 8px;
  color: rgba(255,255,255,.55);
  font-size: 13.5px; font-weight: 500;
  transition: var(--trans); margin-bottom: 2px;
  position: relative;
}

.nav-link svg { opacity: .65; flex-shrink: 0; }
.nav-link:hover { background: rgba(255,255,255,.06); color: rgba(255,255,255,.85); }
.nav-link.active { background: var(--blue); color: white; }
.nav-link.active svg { opacity: 1; }

.nav-badge {
  margin-left: auto;
  background: rgba(255,255,255,.15);
  color: white;
  font-size: 10px; font-weight: 700;
  padding: 2px 7px;
  border-radius: 99px;
}

.nav-link.active .nav-badge { background: rgba(255,255,255,.25); }

.sidebar-footer {
  padding: 12px 10px;
  border-top: 1px solid rgba(255,255,255,.07);
}

.user-row {
  display: flex; align-items: center; gap: 10px;
  padding: 10px 12px; border-radius: 8px;
  margin-bottom: 6px;
}

.user-avatar {
  width: 32px; height: 32px;
  background: var(--blue);
  border-radius: 50%;
  display: grid; place-items: center;
  font-size: 13px; font-weight: 700; color: white;
  flex-shrink: 0;
}

.user-info .uname { font-size: 13px; font-weight: 600; color: white; }
.user-info .role  { font-size: 10px; color: rgba(255,255,255,.3); margin-top: 1px; }

.logout-link {
  display: flex; align-items: center; gap: 8px;
  padding: 9px 12px; border-radius: 8px;
  color: rgba(229,62,62,.8);
  font-size: 13px; font-weight: 500;
  transition: var(--trans); cursor: pointer;
  background: none; border: none; width: 100%;
  font-family: var(--font);
}

.logout-link:hover { background: rgba(229,62,62,.1); color: #fc8181; }

/* MAIN */
.main { margin-left: 240px; flex: 1; display: flex; flex-direction: column; min-height: 100vh; }

.topbar {
  background: var(--white);
  border-bottom: 1px solid var(--border);
  padding: 0 32px;
  height: 64px;
  display: flex; align-items: center; justify-content: space-between;
  position: sticky; top: 0; z-index: 50;
}

.topbar-left { display: flex; align-items: center; gap: 10px; }

.topbar-search {
  display: flex; align-items: center; gap: 8px;
  padding: 8px 14px;
  background: var(--smoke);
  border: 1.5px solid var(--border);
  border-radius: 8px;
  font-size: 13px; color: var(--silver);
  min-width: 200px;
}

.topbar-actions { display: flex; align-items: center; gap: 12px; }

.notif-btn {
  width: 36px; height: 36px;
  display: grid; place-items: center;
  border-radius: 8px; background: var(--smoke);
  border: 1.5px solid var(--border);
  position: relative; cursor: pointer;
  transition: var(--trans); color: var(--slate);
}

.notif-btn:hover { background: var(--blue-lt); border-color: var(--blue); color: var(--blue); }

.notif-dot {
  position: absolute;
  top: 6px; right: 7px;
  width: 8px; height: 8px;
  background: var(--red);
  border-radius: 50%;
  border: 1.5px solid white;
}

.admin-chip {
  display: flex; align-items: center; gap: 8px;
  padding: 6px 12px 6px 6px;
  background: var(--smoke);
  border: 1.5px solid var(--border);
  border-radius: 99px;
  cursor: pointer;
}

.admin-chip .avatar {
  width: 26px; height: 26px;
  background: var(--blue);
  border-radius: 50%;
  display: grid; place-items: center;
  font-size: 11px; font-weight: 700; color: white;
}

.admin-chip .label { font-size: 12px; font-weight: 600; color: var(--navy); }
.admin-chip .sub   { font-size: 10px; color: var(--silver); }

/* CONTENT */
.content-area { padding: 28px 32px; flex: 1; }

/* ============================================
   BREADCRUMB & PAGE TITLE
   ============================================ */
.breadcrumb {
  display: flex; align-items: center; gap: 6px;
  font-size: 12.5px; color: var(--silver);
  margin-bottom: 8px;
}

.breadcrumb a { color: var(--silver); }
.breadcrumb a:hover { color: var(--blue); }
.breadcrumb .active { color: var(--slate); font-weight: 500; }

.page-title {
  font-size: 22px; font-weight: 800;
  color: var(--navy); letter-spacing: -.4px;
  margin-bottom: 24px;
}

/* ============================================
   STATS CARDS
   ============================================ */
.stats-row {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 16px;
  margin-bottom: 24px;
}

.stat-card {
  background: var(--white);
  border-radius: var(--radius);
  padding: 20px;
  box-shadow: var(--shadow);
  display: flex; align-items: flex-start; gap: 14px;
  position: relative; overflow: hidden;
}

.stat-icon {
  width: 44px; height: 44px;
  border-radius: 10px;
  display: grid; place-items: center;
  flex-shrink: 0;
}

.stat-total .stat-icon  { background: var(--blue-lt); color: var(--blue); }
.stat-pending .stat-icon { background: var(--amber-lt); color: var(--amber); }
.stat-approved .stat-icon { background: var(--green-lt); color: var(--green); }
.stat-declined .stat-icon { background: var(--red-lt); color: var(--red); }

.stat-info { flex: 1; min-width: 0; }

.stat-value {
  font-size: 28px; font-weight: 800;
  color: var(--navy); line-height: 1;
  margin-bottom: 4px;
}

.stat-label {
  font-size: 13px; font-weight: 600; color: var(--navy);
}

.stat-sub {
  font-size: 11px; color: var(--silver); margin-top: 2px;
}

.stat-sparkline {
  position: absolute;
  bottom: 0; right: 0; left: 0;
  height: 3px;
  border-radius: 0 0 var(--radius) var(--radius);
}

.total-spark   { background: linear-gradient(90deg, transparent, rgba(26,107,255,.3)); }
.pending-spark { background: linear-gradient(90deg, transparent, rgba(217,119,6,.3)); }
.approved-spark { background: linear-gradient(90deg, transparent, rgba(5,150,105,.3)); }
.declined-spark { background: linear-gradient(90deg, transparent, rgba(220,38,38,.3)); }

/* ============================================
   TABLE CARD
   ============================================ */
.card {
  background: var(--white);
  border-radius: var(--radius);
  box-shadow: var(--shadow);
  overflow: hidden;
}

.card-toolbar {
  display: flex; align-items: center; justify-content: space-between;
  padding: 16px 20px;
  border-bottom: 1px solid var(--border);
  gap: 12px; flex-wrap: wrap;
}

.search-form { display: contents; }

.search-wrap {
  display: flex; align-items: center; gap: 8px;
  padding: 9px 14px;
  border: 1.5px solid var(--border);
  border-radius: 8px; background: var(--smoke);
  min-width: 220px;
}

.search-wrap input {
  border: none; background: none;
  font-family: var(--font); font-size: 13.5px;
  color: var(--navy); width: 100%;
}

.search-wrap input:focus { outline: none; }
.search-wrap input::placeholder { color: var(--silver); }

.toolbar-right { display: flex; align-items: center; gap: 10px; }

.filter-tabs {
  display: flex; gap: 4px;
  background: var(--smoke);
  border: 1.5px solid var(--border);
  border-radius: 8px;
  padding: 3px;
}

.filter-tab {
  padding: 5px 12px;
  border-radius: 6px;
  font-size: 12.5px; font-weight: 600;
  color: var(--slate); transition: var(--trans);
}

.filter-tab:hover { background: white; color: var(--navy); }
.filter-tab.active { background: white; color: var(--navy); box-shadow: var(--shadow); }

.btn-add {
  display: flex; align-items: center; gap: 6px;
  padding: 9px 16px;
  background: var(--blue);
  color: white; border-radius: 8px;
  font-size: 13px; font-weight: 700;
  transition: var(--trans);
}

.btn-add:hover { background: var(--blue-dk); transform: translateY(-1px); box-shadow: var(--shadow-md); }

/* TABLE */
.table-wrap { overflow-x: auto; }

table { width: 100%; border-collapse: collapse; }

thead tr { background: #f8fafd; border-bottom: 1.5px solid var(--border); }

thead th {
  padding: 12px 16px;
  text-align: left;
  font-size: 11px; font-weight: 700;
  letter-spacing: .7px; text-transform: uppercase;
  color: var(--slate); white-space: nowrap;
}

tbody tr { border-bottom: 1px solid #f1f5fb; transition: background .12s; }
tbody tr:hover { background: #f8fafd; }
tbody tr:last-child { border-bottom: none; }

tbody td {
  padding: 13px 16px;
  font-size: 13.5px; color: var(--navy);
  vertical-align: middle;
}

.row-num { font-size: 12px; color: var(--silver); font-weight: 600; }

.student-info { display: flex; align-items: center; gap: 10px; }

.student-avatar {
  width: 32px; height: 32px;
  border-radius: 50%;
  background: linear-gradient(135deg, #1a6bff, #7c3aed);
  display: grid; place-items: center;
  font-size: 12px; font-weight: 700; color: white;
  flex-shrink: 0;
}

.email-cell { color: var(--slate); font-size: 13px; }
.date-cell  { color: var(--silver); font-size: 12.5px; white-space: nowrap; }

/* STATUS BADGE */
.status-badge {
  display: inline-flex; align-items: center; gap: 5px;
  padding: 4px 10px;
  border-radius: 99px;
  font-size: 11.5px; font-weight: 700; white-space: nowrap;
}

.status-badge::before {
  content: '';
  width: 5px; height: 5px;
  border-radius: 50%;
}

.status-pending  { background: var(--amber-lt); color: #92400e; }
.status-pending::before  { background: var(--amber); }
.status-approved { background: var(--green-lt);  color: #065f46; }
.status-approved::before { background: var(--green); }
.status-declined { background: var(--red-lt);    color: #991b1b; }
.status-declined::before { background: var(--red); }

/* ACTION BUTTONS */
.action-group { display: flex; align-items: center; gap: 6px; }
.action-group form { display: inline-flex; align-items: center; margin: 0; }

.action-btn {
  width: 30px; height: 30px;
  display: inline-flex; align-items: center; justify-content: center;
  border-radius: 7px; border: none;
  cursor: pointer; transition: var(--trans);
  text-decoration: none; flex-shrink: 0;
  padding: 0; line-height: 1;
}

.btn-approve { background: var(--green-lt); color: var(--green); }
.btn-approve:hover { background: var(--green); color: white; }

.btn-decline { background: var(--red-lt); color: var(--red); }
.btn-decline:hover { background: var(--red); color: white; }

.btn-edit { background: var(--blue-lt); color: var(--blue); }
.btn-edit:hover { background: var(--blue); color: white; }

.btn-delete { background: #fff1f2; color: #be123c; }
.btn-delete:hover { background: #be123c; color: white; }

.btn-disabled { background: #f1f5fb; color: #cbd5e1; cursor: not-allowed; }

/* TABLE FOOTER */
.table-footer {
  padding: 14px 20px;
  border-top: 1px solid var(--border);
  display: flex; align-items: center; justify-content: space-between;
}

.showing-info { font-size: 12.5px; color: var(--silver); }

/* EMPTY STATE */
.empty-state {
  text-align: center; padding: 60px 20px;
  color: var(--silver);
}

.empty-state svg { display: block; margin: 0 auto 14px; opacity: .3; }

/* ============================================
   FLASH MESSAGES
   ============================================ */
.flash {
  padding: 13px 18px;
  border-radius: 9px; font-size: 13.5px;
  margin-bottom: 20px;
  display: flex; align-items: flex-start; gap: 8px;
}

.flash-success { background: var(--green-lt); border: 1px solid #6ee7b7; color: #065f46; }
.flash-error   { background: var(--red-lt);   border: 1px solid #fca5a5; color: var(--red); }

/* ============================================
   FORM (ADD/EDIT)
   ============================================ */
.card-header {
  padding: 18px 24px;
  border-bottom: 1px solid var(--border);
  display: flex; align-items: center; justify-content: space-between;
}

.card-title { font-size: 16px; font-weight: 700; color: var(--navy); }

.back-link { font-size: 13px; color: var(--silver); }
.back-link:hover { color: var(--blue); }

.card-body { padding: 24px; }

.form-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 16px;
}

.form-grid .full { grid-column: 1 / -1; }

.form-group { display: flex; flex-direction: column; gap: 6px; }

.form-group label {
  font-size: 11.5px; font-weight: 700;
  letter-spacing: .5px; text-transform: uppercase;
  color: var(--slate);
}

.req { color: var(--red); }

.form-group input,
.form-group select,
.form-group textarea {
  padding: 11px 14px;
  border: 1.5px solid var(--border);
  border-radius: 8px;
  font-family: var(--font); font-size: 14px;
  color: var(--navy); background: var(--smoke);
  transition: var(--trans); resize: vertical;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
  outline: none;
  border-color: var(--blue);
  background: var(--white);
  box-shadow: 0 0 0 3px rgba(26,107,255,.1);
}

.form-group textarea { height: 120px; }

.form-actions { display: flex; gap: 10px; margin-top: 22px; }

.btn {
  padding: 11px 22px;
  border: none; border-radius: 8px;
  font-family: var(--font); font-size: 13.5px; font-weight: 700;
  cursor: pointer; transition: var(--trans);
  display: inline-flex; align-items: center; gap: 7px;
  text-decoration: none;
}

.btn-save { background: var(--blue); color: white; }
.btn-save:hover { background: var(--blue-dk); }

.btn-cancel { background: var(--smoke); color: var(--slate); border: 1.5px solid var(--border); }
.btn-cancel:hover { background: var(--border); }

/* ============================================
   RESPONSIVE
   ============================================ */
@media (max-width: 900px) {
  .stats-row { grid-template-columns: 1fr 1fr; }
}

@media (max-width: 768px) {
  .main { margin-left: 0; }
  .content-area { padding: 20px 16px; }
  .stats-row { grid-template-columns: 1fr; }
}
/* ============================================
   MOBILE NAV DRAWER (Fix #3)
   ============================================ */
.sidebar-overlay {
  display: none;
  position: fixed; inset: 0;
  background: rgba(0,0,0,.45);
  z-index: 99;
}

.sidebar-overlay.open { display: block; }

@media (max-width: 768px) {
  .sidebar {
    display: flex;
    transform: translateX(-100%);
    transition: transform .25s ease;
  }
  .sidebar.open {
    transform: translateX(0);
  }
  .hamburger-btn {
    display: flex;
    align-items: center; justify-content: center;
    width: 36px; height: 36px;
    background: var(--smoke);
    border: 1.5px solid var(--border);
    border-radius: 8px;
    cursor: pointer;
    color: var(--slate);
    transition: var(--trans);
  }
  .hamburger-btn:hover { background: var(--blue-lt); color: var(--blue); }
}

@media (min-width: 769px) {
  .hamburger-btn { display: none; }
  .sidebar-overlay { display: none !important; }
}

/* ============================================
   LOCKOUT ALERT (Fix #1)
   ============================================ */
.alert-lockout {
  background: #fff3cd;
  border: 1px solid #ffc107;
  color: #856404;
  padding: 12px 16px;
  border-radius: 8px;
  font-size: 13px;
  margin-bottom: 20px;
}

/* ============================================
   PAGINATION (Fix #4)
   ============================================ */
.pagination {
  display: flex; align-items: center; gap: 4px;
}

.page-btn {
  display: inline-flex; align-items: center; justify-content: center;
  min-width: 32px; height: 32px;
  padding: 0 8px;
  border: 1.5px solid var(--border);
  border-radius: 7px;
  background: var(--white);
  font-family: var(--font); font-size: 12.5px; font-weight: 600;
  color: var(--slate);
  text-decoration: none;
  transition: var(--trans);
}

.page-btn:hover { background: var(--blue-lt); border-color: var(--blue); color: var(--blue); }
.page-btn.active { background: var(--blue); border-color: var(--blue); color: white; }
.page-btn.disabled { opacity: .4; pointer-events: none; }
