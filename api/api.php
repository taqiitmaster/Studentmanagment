<?php
// REST-style JSON API for the students table: list, get, create, update, delete
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/auth.php';

// Block the API for anyone who is not logged in
if (!isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Please log in.']);
    exit;
}

const FIELDS = ['roll_no', 'first_name', 'last_name', 'email', 'phone',
                'gender', 'date_of_birth', 'course', 'semester', 'city'];

function respond(array $data, int $code = 200): void
{
    http_response_code($code);
    echo json_encode($data);
    exit;
}

function validate(array $in): array
{
    $data = [];
    foreach (FIELDS as $f) {
        $v = trim($in[$f] ?? '');
        if ($v === '') {
            respond(['success' => false, 'message' => "Field '$f' is required."], 422);
        }
        $data[$f] = $v;
    }
    if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        respond(['success' => false, 'message' => 'Invalid email address.'], 422);
    }
    if (!in_array($data['gender'], ['Male', 'Female', 'Other'], true)) {
        respond(['success' => false, 'message' => 'Invalid gender.'], 422);
    }
    $sem = filter_var($data['semester'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 8]]);
    if ($sem === false) {
        respond(['success' => false, 'message' => 'Semester must be between 1 and 8.'], 422);
    }
    $data['semester'] = $sem;
    $d = DateTime::createFromFormat('Y-m-d', $data['date_of_birth']);
    if (!$d || $d->format('Y-m-d') !== $data['date_of_birth']) {
        respond(['success' => false, 'message' => 'Invalid date of birth.'], 422);
    }
    return $data;
}

try {
    $db     = getDB();
    $action = $_GET['action'] ?? $_POST['action'] ?? 'list';

    switch ($action) {
        case 'list':
            $rows = $db->query('SELECT id, ' . implode(', ', FIELDS) . ' FROM students ORDER BY id DESC')->fetchAll();
            respond(['data' => $rows]);

        case 'get':
            $stmt = $db->prepare('SELECT * FROM students WHERE id = ?');
            $stmt->execute([(int)($_GET['id'] ?? 0)]);
            $row = $stmt->fetch();
            $row ? respond(['success' => true, 'data' => $row])
                 : respond(['success' => false, 'message' => 'Student not found.'], 404);

        case 'create':
            $data = validate($_POST);
            $cols = implode(', ', FIELDS);
            $ph   = implode(', ', array_fill(0, count(FIELDS), '?'));
            $db->prepare("INSERT INTO students ($cols) VALUES ($ph)")->execute(array_values($data));
            respond(['success' => true, 'message' => 'Student added successfully.', 'id' => $db->lastInsertId()]);

        case 'update':
            $id   = (int)($_POST['id'] ?? 0);
            $data = validate($_POST);
            $set  = implode(', ', array_map(fn($f) => "$f = ?", FIELDS));
            $vals = array_values($data);
            $vals[] = $id;
            $stmt = $db->prepare("UPDATE students SET $set WHERE id = ?");
            $stmt->execute($vals);
            respond(['success' => true, 'message' => 'Student updated successfully.']);

        case 'delete':
            $stmt = $db->prepare('DELETE FROM students WHERE id = ?');
            $stmt->execute([(int)($_POST['id'] ?? 0)]);
            $stmt->rowCount()
                ? respond(['success' => true, 'message' => 'Student deleted successfully.'])
                : respond(['success' => false, 'message' => 'Student not found.'], 404);

        default:
            respond(['success' => false, 'message' => 'Unknown action.'], 400);
    }
} catch (PDOException $e) {
    // 23000 = MySQL duplicate key, 23505 = PostgreSQL unique violation
    if (in_array($e->getCode(), ['23000', '23505'], true)) {
        respond(['success' => false, 'message' => 'Roll No or Email already exists.'], 409);
    }
    respond(['success' => false, 'message' => 'Database error: ' . $e->getMessage()], 500);
} catch (RuntimeException $e) {
    respond(['success' => false, 'message' => $e->getMessage()], 500);
}
