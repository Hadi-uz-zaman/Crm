<?php
// =====================================================================
// Jannat Fashion Ultimate ERP — cPanel PHP + MySQL API Backend
// Replaces Supabase PostgREST with PDO Prepared SQL + Secure Sessions
// =====================================================================

require_once __DIR__ . '/config.php';

$isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || (($_SERVER['SERVER_PORT'] ?? '') == 443)
    || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');

session_set_cookie_params([
    'lifetime' => 86400 * 30,
    'path'     => '/',
    'secure'   => $isHttps,
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();

$raw = file_get_contents('php://input');
$input = $raw ? json_decode($raw, true) : [];
if (!is_array($input)) $input = [];

$action = $_GET['action'] ?? ($input['action'] ?? '');

// Whitelisted schema for all 18 ERP tables
$TABLE_SCHEMA = [
    'users' => [
        'pk'    => 'uuid',
        'cols'  => ['id','name','email','password','role','salary','join_date','monthly_target','target_commission_rate','permissions','created_at'],
        'hide'  => ['password'],
        'json'  => ['permissions'],
        'int'   => ['monthly_target'],
        'num'   => ['salary','target_commission_rate'],
        'bool'  => [],
        'date'  => ['join_date'],
        'dt'    => ['created_at'],
        'defaults' => [],
    ],
    'orders' => [
        'pk'    => 'uuid',
        'cols'  => ['id','employee_id','employee_name','order_number','customer_name','status','order_date','cross_sell','cross_sell_status','hold_count','no_response_count','cancelled_count','create_count','created_at'],
        'hide'  => [],
        'int'   => ['cross_sell','hold_count','no_response_count','cancelled_count','create_count'],
        'num'   => [],
        'bool'  => [],
        'date'  => ['order_date'],
        'dt'    => ['created_at'],
        'defaults' => ['order_date' => 'TODAY'],
    ],
    'attendance' => [
        'pk'    => 'uuid',
        'cols'  => ['id','employee_id','employee_name','date','check_in','check_out','lunch_out','lunch_in','checkin_call','checkout_call','is_late','late_minutes','work_note','created_at'],
        'hide'  => [],
        'int'   => ['late_minutes'],
        'num'   => [],
        'bool'  => ['is_late'],
        'date'  => ['date'],
        'dt'    => ['check_in','check_out','lunch_out','lunch_in','created_at'],
        'defaults' => ['date' => 'TODAY'],
    ],
    'notices' => [
        'pk'    => 'auto',
        'cols'  => ['id','message','created_at'],
        'hide'  => [],
        'int'   => ['id'],
        'num'   => [],
        'bool'  => [],
        'date'  => [],
        'dt'    => ['created_at'],
        'defaults' => [],
    ],
    'courier_stores' => [
        'pk'    => 'uuid',
        'cols'  => ['id','store_name','created_at'],
        'hide'  => [],
        'int'   => [],
        'num'   => [],
        'bool'  => [],
        'date'  => [],
        'dt'    => ['created_at'],
        'defaults' => [],
    ],
    'courier_dispatches' => [
        'pk'    => 'uuid',
        'cols'  => ['id','store_id','store_name','parcel_count','dispatch_date','created_at'],
        'hide'  => [],
        'int'   => ['parcel_count'],
        'num'   => [],
        'bool'  => [],
        'date'  => ['dispatch_date'],
        'dt'    => ['created_at'],
        'defaults' => ['dispatch_date' => 'TODAY'],
    ],
    'office_expenses' => [
        'pk'    => 'uuid',
        'cols'  => ['id','expense_name','amount','expense_date','created_at'],
        'hide'  => [],
        'int'   => [],
        'num'   => ['amount'],
        'bool'  => [],
        'date'  => ['expense_date'],
        'dt'    => ['created_at'],
        'defaults' => ['expense_date' => 'TODAY'],
    ],
    'assets' => [
        'pk'    => 'uuid',
        'cols'  => ['id','asset_name','asset_type','assigned_to','assigned_to_name','status','purchase_date','cost','created_at'],
        'hide'  => [],
        'int'   => [],
        'num'   => ['cost'],
        'bool'  => [],
        'date'  => ['purchase_date'],
        'dt'    => ['created_at'],
        'defaults' => ['status' => 'active'],
    ],
    'daily_targets' => [
        'pk'    => 'auto',
        'cols'  => ['id','employee_id','employee_name','target_date','confirmed_target','rate_per_confirm','bonus_amount','set_by','created_at'],
        'hide'  => [],
        'int'   => ['id','confirmed_target'],
        'num'   => ['rate_per_confirm','bonus_amount'],
        'bool'  => [],
        'date'  => ['target_date'],
        'dt'    => ['created_at'],
        'defaults' => [],
    ],
    'commission_settings' => [
        'pk'    => 'fixed',
        'cols'  => ['id','rate_per_confirm','bonus_amount','updated_at'],
        'hide'  => [],
        'int'   => ['id'],
        'num'   => ['rate_per_confirm','bonus_amount'],
        'bool'  => [],
        'date'  => [],
        'dt'    => ['updated_at'],
        'defaults' => ['id' => 1],
    ],
    'bank_cheques' => [
        'pk'    => 'auto',
        'cols'  => ['id','type','mode','party','party_id','phone','bank','branch','number','account','amount','date','issue_date','status','note','created_by','created_at','updated_at'],
        'hide'  => [],
        'int'   => ['id','party_id'],
        'num'   => ['amount'],
        'bool'  => [],
        'date'  => ['date','issue_date'],
        'dt'    => ['created_at','updated_at'],
        'defaults' => ['date' => 'TODAY'],
    ],
    'accounts_transactions' => [
        'pk'    => 'auto',
        'cols'  => ['id','tx_date','tx_type','category','account_head','to_account_head','party_name','party_id','amount','reference_no','note','created_by','created_at'],
        'hide'  => [],
        'int'   => ['id','party_id'],
        'num'   => ['amount'],
        'bool'  => [],
        'date'  => ['tx_date'],
        'dt'    => ['created_at'],
        'defaults' => ['tx_date' => 'TODAY'],
    ],
    'account_parties' => [
        'pk'    => 'auto',
        'cols'  => ['id','name','party_type','phone','address','opening_balance','balance_type','note','created_at'],
        'hide'  => [],
        'int'   => ['id'],
        'num'   => ['opening_balance'],
        'bool'  => [],
        'date'  => [],
        'dt'    => ['created_at'],
        'defaults' => [],
    ],
    'party_ledger_entries' => [
        'pk'    => 'auto',
        'cols'  => ['id','party_id','party_name','entry_date','entry_type','payment_method','cheque_id','amount','note','created_by','created_at'],
        'hide'  => [],
        'int'   => ['id','party_id','cheque_id'],
        'num'   => ['amount'],
        'bool'  => [],
        'date'  => ['entry_date'],
        'dt'    => ['created_at'],
        'defaults' => ['entry_date' => 'TODAY'],
    ],
    'payroll_records' => [
        'pk'    => 'auto',
        'cols'  => ['id','pay_month','employee_id','employee_name','employee_role','base_salary','cross_commission','confirm_commission','bonus','advance_deduction','late_deduction','net_payable','status','paid_amount','payment_method','paid_date','note','updated_by','updated_at'],
        'hide'  => [],
        'int'   => ['id'],
        'num'   => ['base_salary','cross_commission','confirm_commission','bonus','advance_deduction','late_deduction','net_payable','paid_amount'],
        'bool'  => [],
        'date'  => ['paid_date'],
        'dt'    => ['updated_at'],
        'defaults' => [],
    ],
    'leave_requests' => [
        'pk'    => 'auto',
        'cols'  => ['id','employee_id','employee_name','leave_type','start_date','end_date','days','reason','status','reviewed_by','review_note','created_at'],
        'hide'  => [],
        'int'   => ['id','days'],
        'num'   => [],
        'bool'  => [],
        'date'  => ['start_date','end_date'],
        'dt'    => ['created_at'],
        'defaults' => [],
    ],
    'employee_tasks' => [
        'pk'    => 'auto',
        'cols'  => ['id','title','description','assigned_to_id','assigned_to_name','assigned_by','priority','due_date','status','completed_at','created_at'],
        'hide'  => [],
        'int'   => ['id'],
        'num'   => [],
        'bool'  => [],
        'date'  => ['due_date'],
        'dt'    => ['completed_at','created_at'],
        'defaults' => [],
    ],
    'audit_logs' => [
        'pk'    => 'auto',
        'cols'  => ['id','actor_name','actor_role','module','action','summary','created_at'],
        'hide'  => [],
        'int'   => ['id'],
        'num'   => [],
        'bool'  => [],
        'date'  => [],
        'dt'    => ['created_at'],
        'defaults' => [],
    ],
];

function hydrate_row(array $row, array $meta): array {
    foreach ($meta['hide'] as $hc) {
        unset($row[$hc]);
    }
    foreach (($meta['json'] ?? []) as $jc) {
        if (array_key_exists($jc, $row)) {
            if (is_string($row[$jc]) && trim($row[$jc]) !== '') {
                $dec = json_decode($row[$jc], true);
                $row[$jc] = is_array($dec) ? $dec : null;
            } elseif ($row[$jc] === '') {
                $row[$jc] = null;
            }
        }
    }
    foreach ($meta['int'] as $ic) {
        if (array_key_exists($ic, $row) && $row[$ic] !== null) {
            $row[$ic] = (int)$row[$ic];
        }
    }
    foreach ($meta['num'] as $nc) {
        if (array_key_exists($nc, $row) && $row[$nc] !== null) {
            $row[$nc] = (float)$row[$nc];
        }
    }
    foreach ($meta['bool'] as $bc) {
        if (array_key_exists($bc, $row) && $row[$bc] !== null) {
            $row[$bc] = (bool)(int)$row[$bc];
        }
    }
    foreach ($meta['dt'] as $dc) {
        if (!empty($row[$dc]) && is_string($row[$dc]) && strpos($row[$dc], ' ') !== false) {
            $row[$dc] = str_replace(' ', 'T', $row[$dc]);
        }
    }
    return $row;
}

function get_session_user(PDO $pdo): ?array {
    $uid = $_SESSION['erp_user_id'] ?? null;
    if (!$uid) return null;
    $st = $pdo->prepare('SELECT * FROM `users` WHERE `id` = ? LIMIT 1');
    $st->execute([$uid]);
    $u = $st->fetch();
    if (!$u) {
        unset($_SESSION['erp_user_id']);
        return null;
    }
    return $u;
}

try {
    $pdo = erp_pdo();
    // Safe one-time auto-migration: ensure `users.permissions` column exists for granular access control
    $colChk = $pdo->query("SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'users' AND COLUMN_NAME = 'permissions'")->fetchColumn();
    if (!(int)$colChk) {
        $pdo->exec("ALTER TABLE `users` ADD COLUMN `permissions` TEXT DEFAULT NULL AFTER `target_commission_rate`");
    }
} catch (Throwable $e) {
    erp_json_out([
        'ok'    => false,
        'data'  => null,
        'error' => ['message' => 'MySQL কানেকশন ব্যর্থ: ' . $e->getMessage()],
    ], 500);
}

/* ============= HEALTH CHECK ============= */
if ($action === 'ping') {
    $cnt = (int)$pdo->query('SELECT COUNT(*) FROM `users`')->fetchColumn();
    erp_json_out(['ok' => true, 'database' => DB_NAME, 'users' => $cnt]);
}

/* ============= AUTH ENDPOINTS ============= */
if ($action === 'auth_me') {
    $u = get_session_user($pdo);
    if (!$u) {
        erp_json_out(['user' => null]);
    }
    erp_json_out(['user' => hydrate_row($u, $TABLE_SCHEMA['users'])]);
}

if ($action === 'auth_login') {
    $email = trim((string)($input['email'] ?? ''));
    $pass  = (string)($input['password'] ?? '');
    if ($email === '' || $pass === '') {
        erp_json_out(['user' => null, 'error' => ['message' => 'Email এবং Password দিন!']], 400);
    }
    $st = $pdo->prepare('SELECT * FROM `users` WHERE LOWER(`email`) = LOWER(?) LIMIT 10');
    $st->execute([$email]);
    $rows = $st->fetchAll();
    $matched = null;
    foreach ($rows as $u) {
        $stored = (string)($u['password'] ?? '');
        if (hash_equals($stored, $pass) || hash_equals(trim($stored), trim($pass))) {
            $matched = $u;
            break;
        }
        if (substr($stored, 0, 4) === '$2y$' && password_verify($pass, $stored)) {
            $matched = $u;
            break;
        }
    }
    if (!$matched) {
        erp_json_out(['user' => null, 'error' => ['message' => 'ভুল Email অথবা Password!']], 401);
    }
    session_regenerate_id(true);
    $_SESSION['erp_user_id'] = $matched['id'];
    erp_json_out(['user' => hydrate_row($matched, $TABLE_SCHEMA['users']), 'error' => null]);
}

if ($action === 'auth_logout') {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
    erp_json_out(['ok' => true]);
}

/* ============= AUTHENTICATED DB OPERATIONS ============= */
$me = get_session_user($pdo);
if (!$me) {
    erp_json_out(['data' => null, 'error' => ['message' => 'সেশন শেষ হয়ে গেছে — আবার লগইন করুন।', 'code' => 'UNAUTHORIZED']], 401);
}

if ($action !== 'db') {
    erp_json_out(['data' => null, 'error' => ['message' => 'Unknown action']], 400);
}

$table = (string)($input['table'] ?? '');
$op    = (string)($input['op'] ?? 'select');
if (!isset($TABLE_SCHEMA[$table])) {
    erp_json_out(['data' => null, 'error' => ['message' => 'Invalid table: ' . $table]], 400);
}
$meta = $TABLE_SCHEMA[$table];
$allowedCols = $meta['cols'];

function build_where(array $filters, array $allowedCols, array &$params): string {
    $clauses = [];
    foreach ($filters as $f) {
        $col = (string)($f['col'] ?? '');
        $type = (string)($f['type'] ?? 'eq');
        if (!in_array($col, $allowedCols, true)) continue;
        $val = $f['val'] ?? null;

        switch ($type) {
            case 'eq':
                if ($val === null) {
                    $clauses[] = "`$col` IS NULL";
                } else {
                    $clauses[] = "`$col` = ?";
                    $params[] = $val;
                }
                break;
            case 'neq':
                if ($val === null) {
                    $clauses[] = "`$col` IS NOT NULL";
                } else {
                    $clauses[] = "(`$col` IS NULL OR `$col` != ?)";
                    $params[] = $val;
                }
                break;
            case 'gt':
                $clauses[] = "`$col` > ?";
                $params[] = $val;
                break;
            case 'gte':
                $clauses[] = "`$col` >= ?";
                $params[] = $val;
                break;
            case 'lt':
                $clauses[] = "`$col` < ?";
                $params[] = $val;
                break;
            case 'lte':
                $clauses[] = "`$col` <= ?";
                $params[] = $val;
                break;
            case 'like':
                $clauses[] = "`$col` LIKE ?";
                $params[] = $val;
                break;
            case 'ilike':
                $clauses[] = "LOWER(`$col`) LIKE LOWER(?)";
                $params[] = $val;
                break;
            case 'is':
                if ($val === null) $clauses[] = "`$col` IS NULL";
                else { $clauses[] = "`$col` = ?"; $params[] = $val ? 1 : 0; }
                break;
            case 'in':
                if (is_array($val) && count($val) > 0) {
                    $ph = implode(',', array_fill(0, count($val), '?'));
                    $clauses[] = "`$col` IN ($ph)";
                    foreach ($val as $v) $params[] = $v;
                } else {
                    $clauses[] = '1 = 0';
                }
                break;
        }
    }
    return count($clauses) ? (' WHERE ' . implode(' AND ', $clauses)) : '';
}

function sanitize_row(array $row, array $meta, bool $isInsert): array {
    $clean = [];
    foreach ($row as $k => $v) {
        if (!in_array($k, $meta['cols'], true)) continue;
        if ($k === 'id' && $meta['pk'] === 'auto' && ($v === null || $v === '')) continue;

        if (in_array($k, $meta['json'] ?? [], true)) {
            if ($v === null || $v === '') {
                $clean[$k] = null;
            } else {
                $clean[$k] = is_string($v) ? $v : json_encode($v, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            }
        } elseif (in_array($k, $meta['bool'], true)) {
            $clean[$k] = $v ? 1 : 0;
        } elseif (in_array($k, $meta['int'], true)) {
            $clean[$k] = ($v === null || $v === '') ? null : (int)$v;
        } elseif (in_array($k, $meta['num'], true)) {
            $clean[$k] = ($v === null || $v === '') ? null : (float)$v;
        } elseif (in_array($k, $meta['date'], true)) {
            $clean[$k] = erp_clean_date($v === null ? null : (string)$v);
        } elseif (in_array($k, $meta['dt'], true)) {
            $clean[$k] = erp_iso_to_mysql($v === null ? null : (string)$v);
        } else {
            $clean[$k] = $v;
        }
    }

    if ($isInsert) {
        foreach ($meta['defaults'] as $dk => $dv) {
            if (!array_key_exists($dk, $clean) || $clean[$dk] === null || $clean[$dk] === '') {
                $clean[$dk] = ($dv === 'TODAY') ? date('Y-m-d') : $dv;
            }
        }
        if ($meta['pk'] === 'uuid' && empty($clean['id'])) {
            $clean['id'] = erp_uuid();
        }
    }
    return $clean;
}

try {
    $filters = is_array($input['filters'] ?? null) ? $input['filters'] : [];
    $colsSql = implode(',', array_map(fn($c) => "`$c`", $allowedCols));

    if ($op === 'select') {
        $params = [];
        $where = build_where($filters, $allowedCols, $params);

        $orderParts = [];
        $orders = $input['orders'] ?? [];
        if (empty($orders) && !empty($input['order']['col'])) {
            $orders = [$input['order']];
        }
        foreach ($orders as $ord) {
            if (!empty($ord['col']) && in_array($ord['col'], $allowedCols, true)) {
                $dir = !empty($ord['asc']) ? 'ASC' : 'DESC';
                $orderParts[] = '`' . $ord['col'] . '` ' . $dir;
            }
        }
        $orderSql = count($orderParts) ? (' ORDER BY ' . implode(', ', $orderParts)) : '';

        $limitSql = '';
        if (isset($input['range']) && is_array($input['range'])) {
            $from = max(0, (int)($input['range']['from'] ?? 0));
            $to   = max($from, (int)($input['range']['to'] ?? ($from + 999)));
            $cnt  = min(5000, $to - $from + 1);
            $limitSql = " LIMIT $from, $cnt";
        } elseif (!empty($input['limit'])) {
            $lim = max(1, min(5000, (int)$input['limit']));
            $limitSql = " LIMIT $lim";
        }

        $st = $pdo->prepare("SELECT $colsSql FROM `$table`$where$orderSql$limitSql");
        $st->execute($params);
        $rows = array_map(fn($r) => hydrate_row($r, $meta), $st->fetchAll());

        if (!empty($input['single'])) {
            erp_json_out(['data' => $rows[0] ?? null, 'error' => null]);
        }
        erp_json_out(['data' => $rows, 'error' => null]);
    }

    if ($op === 'insert' || $op === 'upsert') {
        $payload = $input['payload'] ?? [];
        $rowsIn = (isset($payload[0]) && is_array($payload[0])) ? $payload : [$payload];
        $inserted = [];
        $pdo->beginTransaction();

        foreach ($rowsIn as $rawRow) {
            if (!is_array($rawRow)) continue;
            $clean = sanitize_row($rawRow, $meta, true);
            $cols = array_keys($clean);
            if (!$cols) continue;

            $colSql = implode(',', array_map(fn($c) => "`$c`", $cols));
            $phSql  = implode(',', array_fill(0, count($cols), '?'));
            if ($op === 'upsert') {
                $updParts = [];
                foreach ($cols as $c) {
                    if ($c === 'id') continue;
                    $updParts[] = "`$c` = VALUES(`$c`)";
                }
                $sql = "INSERT INTO `$table` ($colSql) VALUES ($phSql) ON DUPLICATE KEY UPDATE " . implode(', ', $updParts);
            } else {
                $sql = "INSERT INTO `$table` ($colSql) VALUES ($phSql)";
            }

            $st = $pdo->prepare($sql);
            $st->execute(array_values($clean));

            $rowId = ($meta['pk'] === 'auto') ? (int)$pdo->lastInsertId() : ($clean['id'] ?? null);
            if ($rowId) {
                $sel = $pdo->prepare("SELECT $colsSql FROM `$table` WHERE `id` = ? LIMIT 1");
                $sel->execute([$rowId]);
                $fetched = $sel->fetch();
                $inserted[] = $fetched ? hydrate_row($fetched, $meta) : hydrate_row($clean, $meta);
            } else {
                $inserted[] = hydrate_row($clean, $meta);
            }
        }
        $pdo->commit();

        if (!empty($input['single'])) {
            erp_json_out(['data' => $inserted[0] ?? null, 'error' => null]);
        }
        erp_json_out(['data' => $inserted, 'error' => null]);
    }

    if ($op === 'update') {
        $payload = is_array($input['payload'] ?? null) ? $input['payload'] : [];
        $clean = sanitize_row($payload, $meta, false);
        if (!$clean) erp_json_out(['data' => [], 'error' => null]);

        $setParts = [];
        $params = [];
        foreach ($clean as $c => $v) {
            $setParts[] = "`$c` = ?";
            $params[] = $v;
        }
        $where = build_where($filters, $allowedCols, $params);
        if ($where === '') {
            erp_json_out(['data' => null, 'error' => ['message' => 'Update requires a filter']], 400);
        }
        $st = $pdo->prepare("UPDATE `$table` SET " . implode(', ', $setParts) . $where);
        $st->execute($params);

        $selParams = [];
        $selWhere = build_where($filters, $allowedCols, $selParams);
        $sel = $pdo->prepare("SELECT $colsSql FROM `$table`$selWhere");
        $sel->execute($selParams);
        $rows = array_map(fn($r) => hydrate_row($r, $meta), $sel->fetchAll());

        if (!empty($input['single'])) {
            erp_json_out(['data' => $rows[0] ?? null, 'error' => null]);
        }
        erp_json_out(['data' => $rows, 'error' => null]);
    }

    if ($op === 'delete') {
        $params = [];
        $where = build_where($filters, $allowedCols, $params);
        if ($where === '') {
            erp_json_out(['data' => null, 'error' => ['message' => 'Delete requires a filter']], 400);
        }
        $st = $pdo->prepare("DELETE FROM `$table`$where");
        $st->execute($params);
        erp_json_out(['data' => ['deleted' => $st->rowCount()], 'error' => null]);
    }

    erp_json_out(['data' => null, 'error' => ['message' => 'Unsupported op']], 400);
} catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    erp_json_out(['data' => null, 'error' => ['message' => $e->getMessage()]], 500);
}
