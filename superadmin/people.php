<?php
$page_title = "People management";
$active = "people";
require_once __DIR__ . "/includes/header.php";
require_once __DIR__ . "/../config/db.php";

$search = trim($_GET["q"] ?? "");
$roleFilter = $_GET["role"] ?? "";

$where = [];
$params = [];
$types = "";

if ($search !== "") {
    $where[] = "(name LIKE ? OR username LIKE ? OR email LIKE ?)";
    $like = "%" . $search . "%";
    array_push($params, $like, $like, $like);
    $types .= "sss";
}

$validRoles = ["student", "teacher", "admin", "super_admin"];
if (in_array($roleFilter, $validRoles, true)) {
    $where[] = "role = ?";
    $params[] = $roleFilter;
    $types .= "s";
}

$sql = "SELECT id, name, username, email, role, status FROM users";
if ($where) {
    $sql .= " WHERE " . implode(" AND ", $where);
}
$sql .= " ORDER BY id DESC";

$stmt = $conn->prepare($sql);
if ($params) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$users = $stmt->get_result();
$stmt->close();

// Counts per role for tabs
$counts = ["all" => 0, "student" => 0, "teacher" => 0, "admin" => 0, "super_admin" => 0];
$c = $conn->query("SELECT role, COUNT(*) AS c FROM users GROUP BY role");
while ($row = $c->fetch_assoc()) {
    $counts["all"] += (int) $row["c"];
    if (isset($counts[$row["role"]])) {
        $counts[$row["role"]] = (int) $row["c"];
    }
}
$conn->close();

function qs($overrides = []) {
    $q = array_merge(["q" => $_GET["q"] ?? "", "role" => $_GET["role"] ?? ""], $overrides);
    return "people.php?" . http_build_query(array_filter($q, function ($v) { return $v !== ""; }));
}
?>

<div class="page-header">
    <div>
        <h1>People management</h1>
        <p class="subtitle">
            Admit new members and manage student, teacher and admin access to
            UniFlow.
        </p>
    </div>
    <div class="actions">
        <a class="btn primary" href="add_person.php">+ Add person</a>
    </div>
</div>

<div class="tabs">
    <a href="<?= e(qs(["role" => ""])) ?>" class="<?= $roleFilter === "" ? "active" : "" ?>">
        All people (<?= $counts["all"] ?>)
    </a>
    <a href="<?= e(qs(["role" => "student"])) ?>" class="<?= $roleFilter === "student" ? "active" : "" ?>">
        Students (<?= $counts["student"] ?>)
    </a>
    <a href="<?= e(qs(["role" => "teacher"])) ?>" class="<?= $roleFilter === "teacher" ? "active" : "" ?>">
        Teachers (<?= $counts["teacher"] ?>)
    </a>
    <a href="<?= e(qs(["role" => "admin"])) ?>" class="<?= $roleFilter === "admin" ? "active" : "" ?>">
        Admins (<?= $counts["admin"] ?>)
    </a>
    <a href="<?= e(qs(["role" => "super_admin"])) ?>" class="<?= $roleFilter === "super_admin" ? "active" : "" ?>">
        Super admins (<?= $counts["super_admin"] ?>)
    </a>
</div>

<div class="card">

    <?php if (isset($_GET["added"])): ?>
        <div class="notice success">Person added successfully.</div>
    <?php endif; ?>

    <form method="GET" style="margin-bottom: 18px; display:flex; gap:10px;">
        <?php if ($roleFilter !== ""): ?>
            <input type="hidden" name="role" value="<?= e($roleFilter) ?>">
        <?php endif; ?>
        <div class="form-group" style="flex:1; max-width:380px; margin-bottom:0;">
            <input
                type="text"
                name="q"
                placeholder="Search name, username or email"
                value="<?= e($search) ?>"
            >
        </div>
        <button type="submit" class="btn">Search</button>
    </form>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Name &amp; email</th>
                    <th>Username</th>
                    <th>Role</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($users->num_rows > 0): ?>
                    <?php while ($u = $users->fetch_assoc()): ?>
                        <tr>
                            <td>
                                <div class="person">
                                    <div class="avatar"><?= e(initials($u["name"])) ?></div>
                                    <div>
                                        <?= e($u["name"]) ?>
                                        <div class="sub"><?= e($u["email"]) ?></div>
                                    </div>
                                </div>
                            </td>
                            <td><?= e($u["username"]) ?></td>
                            <td>
                                <span class="badge <?= e(str_replace("_", "-", $u["role"])) ?>">
                                    <?= e(ucwords(str_replace("_", " ", $u["role"]))) ?>
                                </span>
                            </td>
                            <td>
                                <span class="badge <?= $u["status"] === "active" ? "active" : "inactive" ?>">
                                    <?= e(ucfirst($u["status"])) ?>
                                </span>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="4" class="empty">No people found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

<div class="info-banner">
    <svg class="info-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
    <div>
        <div class="info-title">Privileged account changes are recorded</div>
        <div class="info-text">
            Account changes are recorded in the system activity log. Removing a
            person revokes their portal access; academic records are retained.
        </div>
    </div>
</div>

<?php
$users->close();
require_once __DIR__ . "/includes/footer.php";
?>
