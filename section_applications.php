<?php
// ============================================
// includes/section_applications.php
// Lists all student applications with status actions
// ============================================

require_once __DIR__ . '/db.php';

$db = getDB();

// ---- Handle STATUS CHANGE (Approve / Decline) ----
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'], $_POST['app_id'])) {
    verifyCsrf();
    $id     = (int) $_POST['app_id'];
    $action = $_POST['action'];

    $newStatus = match($action) {
        'approve' => 'Approved',
        'decline' => 'Declined',
        default   => null,
    };

    if ($newStatus) {
        $stmt = $db->prepare('UPDATE student_applications SET status=? WHERE id=?');
        $stmt->execute([$newStatus, $id]);
        $_SESSION['flash'] = ['type' => 'success', 'msg' => "Application {$newStatus} successfully."];
    }
    // FIX: Preserve status filter on redirect
    $redirectStatus = $_POST['redirect_status'] ?? '';
    $qs = in_array($redirectStatus, ['Pending','Approved','Declined']) ? "&status=" . urlencode($redirectStatus) : '';
    header('Location: index.php?page=dashboard&section=applications' . $qs);
    exit;
}

// ---- Handle DELETE ----
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    verifyCsrf();
    $id = (int) $_POST['delete_id'];
    $db->prepare('DELETE FROM student_applications WHERE id=?')->execute([$id]);
    $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Application deleted.'];
    // FIX: Preserve status filter on redirect
    $redirectStatus = $_POST['redirect_status'] ?? '';
    $qs = in_array($redirectStatus, ['Pending','Approved','Declined']) ? "&status=" . urlencode($redirectStatus) : '';
    header('Location: index.php?page=dashboard&section=applications' . $qs);
    exit;
}

// ---- Stats: single query instead of 4 separate COUNT(*) calls ----
$statsRow = $db->query("
    SELECT
        COUNT(*)                             AS total,
        SUM(status = 'Pending')              AS pending,
        SUM(status = 'Approved')             AS approved,
        SUM(status = 'Declined')             AS declined
    FROM student_applications
")->fetch();
$total    = (int)$statsRow['total'];
$pending  = (int)$statsRow['pending'];
$approved = (int)$statsRow['approved'];
$declined = (int)$statsRow['declined'];

// ---- Pagination config ----
if (!defined('PER_PAGE')) define('PER_PAGE', 10);
$currentPage = max(1, (int)($_GET['pg'] ?? 1));

// ---- Fetch (search + filter) ----
$search       = trim($_GET['q'] ?? '');
$filterStatus = $_GET['status'] ?? '';
// Sanitise filterStatus
if (!in_array($filterStatus, ['Pending', 'Approved', 'Declined'])) {
    $filterStatus = '';
}

$whereSql = "WHERE 1=1";
$params   = [];

if ($search !== '') {
    $like      = '%' . $search . '%';
    $whereSql .= " AND (full_name LIKE ? OR email LIKE ? OR course LIKE ?)";
    $params    = array_merge($params, [$like, $like, $like]);
}

if ($filterStatus !== '') {
    $whereSql .= " AND status = ?";
    $params[]  = $filterStatus;
}

// Count filtered total for pagination
$countStmt = $db->prepare("SELECT COUNT(*) FROM student_applications $whereSql");
$countStmt->execute($params);
$filteredTotal = (int)$countStmt->fetchColumn();
$totalPages    = max(1, (int)ceil($filteredTotal / PER_PAGE));
$currentPage   = min($currentPage, $totalPages);
$offset        = ($currentPage - 1) * PER_PAGE;

// Fetch page
$sql  = "SELECT * FROM student_applications $whereSql ORDER BY applied_at DESC LIMIT " . PER_PAGE . " OFFSET $offset";
$stmt = $db->prepare($sql);
$stmt->execute($params);
$apps = $stmt->fetchAll();

// FIX: Dynamic page title/breadcrumb based on active filter
$pageLabel = match($filterStatus) {
    'Approved' => 'Approved Applications',
    'Declined' => 'Declined Applications',
    'Pending'  => 'Pending Applications',
    default    => 'Student Applications',
};

// $filteredTotal already computed via COUNT query above
?>

<!-- BREADCRUMB -->
<div class="breadcrumb">
    <a href="index.php?page=dashboard&section=dashboard">Dashboard</a>
    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"/></svg>
    <?php if ($filterStatus !== ''): ?>
        <a href="index.php?page=dashboard&section=applications">Student Applications</a>
        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"/></svg>
    <?php endif; ?>
    <span class="active"><?= htmlspecialchars($pageLabel) ?></span>
</div>

<h1 class="page-title"><?= htmlspecialchars($pageLabel) ?></h1>

<!-- STATS CARDS -->
<div class="stats-row">
    <div class="stat-card stat-total">
        <div class="stat-icon">
            <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/>
                <polyline points="14 2 14 8 20 8"/>
            </svg>
        </div>
        <div class="stat-info">
            <div class="stat-value"><?= $total ?></div>
            <div class="stat-label">Total Applications</div>
            <div class="stat-sub">All time</div>
        </div>
        <div class="stat-sparkline total-spark"></div>
    </div>
    <div class="stat-card stat-pending">
        <div class="stat-icon">
            <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
            </svg>
        </div>
        <div class="stat-info">
            <div class="stat-value"><?= $pending ?></div>
            <div class="stat-label">Pending</div>
            <div class="stat-sub">Pending review</div>
        </div>
        <div class="stat-sparkline pending-spark"></div>
    </div>
    <div class="stat-card stat-approved">
        <div class="stat-icon">
            <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path d="M22 11.08V12a10 10 0 11-5.93-9.14"/>
                <polyline points="22 4 12 14.01 9 11.01"/>
            </svg>
        </div>
        <div class="stat-info">
            <div class="stat-value"><?= $approved ?></div>
            <div class="stat-label">Approved</div>
            <div class="stat-sub">Applications</div>
        </div>
        <div class="stat-sparkline approved-spark"></div>
    </div>
    <div class="stat-card stat-declined">
        <div class="stat-icon">
            <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="10"/>
                <line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/>
            </svg>
        </div>
        <div class="stat-info">
            <div class="stat-value"><?= $declined ?></div>
            <div class="stat-label">Declined</div>
            <div class="stat-sub">Applications</div>
        </div>
        <div class="stat-sparkline declined-spark"></div>
    </div>
</div>

<!-- TABLE CARD -->
<div class="card">
    <div class="card-toolbar">
        <!-- FIX: Search form preserves the active status filter -->
        <form method="GET" action="index.php" class="search-form">
            <input type="hidden" name="page" value="dashboard">
            <input type="hidden" name="section" value="applications">
            <?php if ($filterStatus !== ''): ?>
                <input type="hidden" name="status" value="<?= htmlspecialchars($filterStatus) ?>">
            <?php endif; ?>
            <div class="search-wrap">
                <svg width="15" height="15" fill="none" stroke="#a0aec0" stroke-width="2" viewBox="0 0 24 24">
                    <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                </svg>
                <input type="text" name="q" placeholder="Search applications..."
                       value="<?= htmlspecialchars($search) ?>">
                <?php if ($search !== ''): ?>
                    <a href="?page=dashboard&section=applications<?= $filterStatus !== '' ? '&status='.urlencode($filterStatus) : '' ?>"
                       title="Clear search"
                       style="color:var(--silver);font-size:18px;line-height:1;text-decoration:none;margin-left:4px;flex-shrink:0">&#215;</a>
                <?php endif; ?>
                <button type="submit" style="background:none;border:none;cursor:pointer;padding:0 0 0 4px;display:flex;align-items:center;color:var(--blue);flex-shrink:0" title="Search">
                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <polyline points="9 18 15 12 9 6"/>
                    </svg>
                </button>
            </div>
        </form>

        <div class="toolbar-right">
            <!-- FIX: Filter tabs preserve the active search query -->
            <div class="filter-tabs">
                <?php $qParam = $search !== '' ? '&q=' . urlencode($search) : ''; ?>
                <a href="?page=dashboard&section=applications<?= $qParam ?>"
                   class="filter-tab <?= $filterStatus==='' ? 'active':'' ?>">All</a>
                <a href="?page=dashboard&section=applications&status=Pending<?= $qParam ?>"
                   class="filter-tab <?= $filterStatus==='Pending' ? 'active':'' ?>">Pending</a>
                <a href="?page=dashboard&section=applications&status=Approved<?= $qParam ?>"
                   class="filter-tab <?= $filterStatus==='Approved' ? 'active':'' ?>">Approved</a>
                <a href="?page=dashboard&section=applications&status=Declined<?= $qParam ?>"
                   class="filter-tab <?= $filterStatus==='Declined' ? 'active':'' ?>">Declined</a>
            </div>

            <a href="index.php?page=dashboard&section=new_application" class="btn-add">
                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
                </svg>
                Add New
            </a>
        </div>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Student Name</th>
                    <th>Course</th>
                    <th>Email</th>
                    <th>Date Applied</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($apps)): ?>
                    <tr>
                        <td colspan="7">
                            <div class="empty-state">
                                <svg width="48" height="48" fill="none" stroke="currentColor" stroke-width="1.2" viewBox="0 0 24 24">
                                    <circle cx="12" cy="12" r="10"/>
                                    <line x1="8" y1="12" x2="16" y2="12"/>
                                </svg>
                                <p>No applications found.</p>
                            </div>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($apps as $i => $app): ?>
                        <tr>
                            <td class="row-num"><?= str_pad($offset + $i + 1, 2, '0', STR_PAD_LEFT) ?></td>
                            <td>
                                <div class="student-info">
                                    <div class="student-avatar"><?= strtoupper(substr($app['full_name'], 0, 1)) ?></div>
                                    <span><?= htmlspecialchars($app['full_name']) ?></span>
                                </div>
                            </td>
                            <td><?= htmlspecialchars($app['course']) ?></td>
                            <td class="email-cell"><?= htmlspecialchars($app['email']) ?></td>
                            <td class="date-cell"><?= date('d M Y', strtotime($app['applied_at'])) ?></td>
                            <td>
                                <span class="status-badge status-<?= strtolower($app['status']) ?>">
                                    <?= $app['status'] ?>
                                </span>
                            </td>
                            <td>
                                <div class="action-group">
                                    <?php if ($app['status'] !== 'Approved'): ?>
                                    <form method="POST" style="display:inline-flex;align-items:center">
                                        <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
                                        <input type="hidden" name="action" value="approve">
                                        <input type="hidden" name="app_id" value="<?= $app['id'] ?>">
                                        <input type="hidden" name="redirect_status" value="<?= htmlspecialchars($filterStatus) ?>">
                                        <button type="submit" class="action-btn btn-approve" title="Approve"
                                                onclick="return confirm('Approve this application?')">
                                            <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                                <polyline points="20 6 9 17 4 12"/>
                                            </svg>
                                        </button>
                                    </form>
                                    <?php else: ?>
                                        <button class="action-btn btn-disabled" disabled title="Already Approved">
                                            <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                                <polyline points="20 6 9 17 4 12"/>
                                            </svg>
                                        </button>
                                    <?php endif; ?>

                                    <?php if ($app['status'] !== 'Declined'): ?>
                                    <form method="POST" style="display:inline-flex;align-items:center">
                                        <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
                                        <input type="hidden" name="action" value="decline">
                                        <input type="hidden" name="app_id" value="<?= $app['id'] ?>">
                                        <input type="hidden" name="redirect_status" value="<?= htmlspecialchars($filterStatus) ?>">
                                        <button type="submit" class="action-btn btn-decline" title="Decline"
                                                onclick="return confirm('Decline this application?')">
                                            <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                                <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
                                            </svg>
                                        </button>
                                    </form>
                                    <?php else: ?>
                                        <button class="action-btn btn-disabled" disabled title="Already Declined">
                                            <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                                <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
                                            </svg>
                                        </button>
                                    <?php endif; ?>

                                    <a href="index.php?page=dashboard&section=edit_application&id=<?= $app['id'] ?>"
                                       class="action-btn btn-edit" title="Edit">
                                        <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                            <path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/>
                                            <path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                        </svg>
                                    </a>

                                    <form method="POST" style="display:inline-flex;align-items:center"
                                          onsubmit="return confirm('Delete this application? This cannot be undone.')">
                                        <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
                                        <input type="hidden" name="delete_id" value="<?= $app['id'] ?>">
                                        <input type="hidden" name="redirect_status" value="<?= htmlspecialchars($filterStatus) ?>">
                                        <button type="submit" class="action-btn btn-delete" title="Delete">
                                            <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                                <polyline points="3 6 5 6 21 6"/>
                                                <path d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/>
                                                <path d="M10 11v6M14 11v6"/>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="table-footer">
        <div class="showing-info">
            Showing <?= count($apps) === 0 ? 0 : $offset + 1 ?>–<?= min($offset + count($apps), $filteredTotal) ?>
            of <?= $filteredTotal ?> entries
            <?php if ($filterStatus !== ''): ?>
                <span style="color:var(--slate);margin-left:6px">(filtered: <?= htmlspecialchars($filterStatus) ?>)</span>
            <?php endif; ?>
            <?php if ($search !== ''): ?>
                <span style="color:var(--slate);margin-left:6px">· search: "<?= htmlspecialchars($search) ?>"</span>
            <?php endif; ?>
        </div>

        <?php if ($totalPages > 1):
            $baseUrl = 'index.php?page=dashboard&section=applications'
                . ($filterStatus !== '' ? '&status=' . urlencode($filterStatus) : '')
                . ($search !== '' ? '&q=' . urlencode($search) : '');
        ?>
        <div class="pagination">
            <a href="<?= $baseUrl ?>&pg=<?= max(1, $currentPage - 1) ?>"
               class="page-btn <?= $currentPage <= 1 ? 'disabled' : '' ?>">&#8249;</a>

            <?php
            $start = max(1, $currentPage - 2);
            $end   = min($totalPages, $currentPage + 2);
            if ($start > 1): ?><a href="<?= $baseUrl ?>&pg=1" class="page-btn">1</a><?php
                if ($start > 2): echo '<span style="padding:0 4px;color:var(--silver)">…</span>'; endif;
            endif;
            for ($p = $start; $p <= $end; $p++): ?>
                <a href="<?= $baseUrl ?>&pg=<?= $p ?>"
                   class="page-btn <?= $p === $currentPage ? 'active' : '' ?>"><?= $p ?></a>
            <?php endfor;
            if ($end < $totalPages):
                if ($end < $totalPages - 1): echo '<span style="padding:0 4px;color:var(--silver)">…</span>'; endif;
                ?><a href="<?= $baseUrl ?>&pg=<?= $totalPages ?>" class="page-btn"><?= $totalPages ?></a>
            <?php endif; ?>

            <a href="<?= $baseUrl ?>&pg=<?= min($totalPages, $currentPage + 1) ?>"
               class="page-btn <?= $currentPage >= $totalPages ? 'disabled' : '' ?>">&#8250;</a>
        </div>
        <?php endif; ?>
    </div>
</div>
