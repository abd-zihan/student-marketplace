<?php
function published_announcements()
{
    return fetch_all("SELECT title, audience, created_at FROM announcements ORDER BY id DESC");
}

function publish_announcement($params)
{
    return run("INSERT INTO announcements (title, message, audience) VALUES (?, ?, ?)", "sss", $params);
}

function admin_profile_data($params)
{
    return fetch_one("SELECT fullname, email, phone FROM users WHERE id = ?", "i", $params);
}

function update_user_profile($params)
{
    return run("UPDATE users SET fullname = ?, email = ?, phone = ? WHERE id = ?", "sssi", $params);
}

function email_used_by_other($params)
{
    return fetch_one("SELECT id FROM users WHERE email = ? AND id <> ?", "si", $params);
}

function all_reports()
{
    return fetch_all('SELECT r.*,u.fullname,p.name
        FROM sm_reports r
        LEFT JOIN users u ON u.id=r.buyer_id
        LEFT JOIN products p ON p.id=r.product_id ORDER BY r.id DESC');
}

function mark_report_reviewed($params)
{
    return run("UPDATE sm_reports SET status='reviewed' WHERE id=?", "i", $params);
}

function all_users($search = "")
{
    if ($search !== "") {
        $like = "%" . $search . "%";
        return fetch_all(
            "SELECT id, fullname, email, role, status FROM users
            WHERE fullname LIKE ? OR email LIKE ? ORDER BY id",
            "ss",
            [$like, $like],
        );
    }
    return fetch_all("SELECT id, fullname, email, role, status FROM users ORDER BY id");
}

function users_by_study_level()
{
    return fetch_all("SELECT study_level, COUNT(*) AS total FROM users
        WHERE role IN ('buyer', 'seller') GROUP BY study_level");
}

function weekly_registrations()
{
    return fetch_all("SELECT DATEDIFF(CURDATE(), created_at) AS days_ago, COUNT(*) AS total
        FROM users WHERE created_at >= CURDATE() - INTERVAL 6 DAY
        AND created_at < CURDATE() + INTERVAL 1 DAY GROUP BY days_ago");
}

function all_verifications()
{
    return fetch_all(
        "SELECT v.*,u.fullname,u.role FROM sm_verifications v JOIN users u ON u.id=v.user_id WHERE v.document<>'' ORDER BY v.submitted_at DESC",
    );
}

function review_verification($params)
{
    return run(
        "UPDATE sm_verifications SET status=? WHERE user_id=? AND status='pending' AND document<>''",
        "si",
        $params,
    );
}

function warning_history()
{
    return fetch_all("SELECT w.user_id, w.action, w.reason FROM warnings w ORDER BY w.id DESC");
}

function activate_user($params)
{
    return run("UPDATE users SET status = 'active' WHERE id = ?", "i", $params);
}

function suspend_user($params)
{
    return run("UPDATE users SET status = 'suspended' WHERE id = ?", "i", $params);
}

function insert_warning($params)
{
    return run("INSERT INTO warnings (user_id, action, reason) VALUES (?, ?, ?)", "iss", $params);
}

function warning_recipients()
{
    return fetch_all("SELECT id, fullname FROM users WHERE role <> 'admin' ORDER BY id");
}

function count_pending_reports()
{
    return fetch_one("SELECT COUNT(*) AS c FROM sm_reports WHERE status='pending'");
}

function count_pending_verifications()
{
    return fetch_one(
        "SELECT COUNT(*) AS c FROM sm_verifications v JOIN users u ON u.id=v.user_id WHERE v.status='pending' AND v.document<>''",
    );
}

function count_products()
{
    return fetch_one("SELECT COUNT(*) AS c FROM products");
}

function count_users()
{
    return fetch_one("SELECT COUNT(*) AS c, CURDATE() AS today FROM users");
}

function find_order($params)
{
    return fetch_one("SELECT * FROM sm_orders WHERE id=?", "i", $params);
}

function find_login_user($params)
{
    return fetch_one("SELECT * FROM users WHERE email = ?", "s", $params);
}

function find_product_details($params)
{
    return fetch_one(
        "SELECT p.id, p.name, p.price, p.condition_type, p.quantity, p.description, u.fullname AS seller
     FROM products p JOIN users u ON u.id = p.seller_id LEFT JOIN sm_verifications v ON v.user_id=u.id
     WHERE (v.user_id IS NULL OR v.status='approved')
     AND p.id = ? AND p.status = 'approved' AND p.quantity>0 AND u.status='active' AND (p.image IS NULL OR p.image NOT LIKE 'images/%')",
        "i",
        $params,
    );
}

function user_profile_data($params)
{
    return fetch_one("SELECT fullname, email, phone, role FROM users WHERE id = ?", "i", $params);
}

function delete_user($params)
{
    return run("DELETE FROM users WHERE id = ?", "i", $params);
}

function buyer_has_orders($params)
{
    return fetch_one("SELECT id FROM sm_orders WHERE buyer_id=?", "i", $params);
}

function save_payment_numbers($params)
{
    return run(
        "INSERT INTO sm_payment_numbers (seller_id,bkash,nagad) VALUES (?,?,?) ON DUPLICATE KEY UPDATE bkash=VALUES(bkash),nagad=VALUES(nagad)",
        "iss",
        $params,
    );
}

function update_password($params)
{
    return run("UPDATE users SET password_hash=? WHERE id=?", "si", $params);
}

function find_password($params)
{
    return fetch_one("SELECT password_hash FROM users WHERE id=?", "i", $params);
}

function insert_user($params)
{
    global $conn;
    $conn->begin_transaction();
    try {
        run(
            "INSERT INTO users (fullname, email, phone, dob, study_level, gender, role, password_hash)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)",
            "ssssssss",
            $params,
        );
        $id = $conn->insert_id;
        save_verification([$id, "", "", ""]);
        $conn->commit();
    } catch (Throwable $ex) {
        $conn->rollback();
        throw $ex;
    }
}

function email_exists($params)
{
    return fetch_one("SELECT id FROM users WHERE email = ?", "s", $params);
}

function insert_report($params)
{
    return run("INSERT INTO sm_reports (buyer_id,product_id,reason) VALUES (?,?,?)", "iis", $params);
}

function seller_requests($params)
{
    return fetch_all(
        "SELECT r.id, u.fullname, p.name, r.quantity, r.message, r.status
     FROM buyer_requests r JOIN products p ON p.id = r.product_id JOIN users u ON u.id = r.buyer_id
     WHERE p.seller_id = ? ORDER BY r.id",
        "i",
        $params,
    );
}

function seller_sales($params)
{
    // Add completed legacy requests and paid orders only after grouping each by product.
    $sql = "SELECT p.id, p.name, p.quantity, p.price,
                   COALESCE(r.units, 0) + COALESCE(o.units, 0) AS sold,
                   COALESCE(r.units, 0) * p.price + COALESCE(o.revenue, 0) AS revenue
            FROM products p
            LEFT JOIN (
                SELECT product_id, SUM(quantity) AS units
                FROM buyer_requests
                WHERE status = 'completed'
                GROUP BY product_id
            ) r ON r.product_id = p.id
            LEFT JOIN (
                SELECT i.product_id, SUM(i.quantity) AS units, SUM(i.quantity * i.price) AS revenue
                FROM sm_order_items i
                JOIN sm_orders orders ON orders.id = i.order_id
                WHERE orders.status = 'completed'
                GROUP BY i.product_id
            ) o ON o.product_id = p.id
            WHERE p.seller_id = ?
            ORDER BY p.id";
    return fetch_all($sql, "i", $params);
}

function seller_products($params)
{
    return fetch_all("SELECT * FROM products WHERE seller_id = ? ORDER BY id", "i", $params);
}

function update_request($params)
{
    return run("UPDATE buyer_requests SET status = ?, seller_message = ? WHERE id = ?", "ssi", $params);
}

function owned_request($params)
{
    return fetch_one(
        "SELECT r.id FROM buyer_requests r JOIN products p ON p.id = r.product_id
                 WHERE r.id = ? AND p.seller_id = ?",
        "ii",
        $params,
    );
}

function update_stock($params)
{
    return run("UPDATE products SET quantity = ? WHERE id = ? AND seller_id = ?", "iii", $params);
}

function owned_product($params)
{
    return fetch_one("SELECT id FROM products WHERE id = ? AND seller_id = ?", "ii", $params);
}

function delete_product($params)
{
    return run("DELETE FROM products WHERE id = ? AND seller_id = ?", "ii", $params);
}

function product_has_orders($params)
{
    return fetch_one("SELECT id FROM sm_order_items WHERE product_id=?", "i", $params);
}

function update_product_image($params)
{
    return run("UPDATE products SET image = ? WHERE id = ? AND seller_id = ?", "sii", $params);
}

function update_product($params)
{
    return run(
        "UPDATE products SET name = ?, category = ?, condition_type = ?, price = ?, quantity = ?, description = ?, status = 'approved'
                 WHERE id = ? AND seller_id = ?",
        "sssdisii",
        $params,
    );
}

function insert_product($params)
{
    return run(
        "INSERT INTO products (seller_id, name, category, condition_type, price, quantity, description, image, status)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'approved')",
        "isssdiss",
        $params,
    );
}

function save_verification($params)
{
    return run(
        "INSERT INTO sm_verifications (user_id,institution,student_id,document) VALUES (?,?,?,?) 
        ON DUPLICATE KEY UPDATE
            institution = VALUES(institution),
            student_id = VALUES(student_id),
            document = VALUES(document),
            status = 'pending',submitted_at=CURRENT_TIMESTAMP",
        "isss",
        $params,
    );
}

function count_users_by_role($role)
{
    return fetch_one("SELECT COUNT(*) AS c FROM users WHERE role = ?", "s", [$role]);
}

function count_orders()
{
    return fetch_one("SELECT COUNT(*) AS c FROM sm_orders");
}

function count_pending_payments()
{
    return fetch_one("SELECT COUNT(*) AS c FROM sm_orders WHERE status = 'pending'");
}

function account_status($id)
{
    return fetch_one("SELECT role, status FROM users WHERE id = ?", "i", [$id]);
}
