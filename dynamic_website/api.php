<?php
declare(strict_types=1);

session_start();

require_once __DIR__ . '/bootstrap.php';

$env = load_env(__DIR__ . '/.env') ?: load_env(__DIR__ . '/env.sample');
$uploadDir = ensure_upload_dir(__DIR__ . '/' . (env_value($env, 'UPLOAD_DIR') ?? 'uploads'));
$placeholderIcon = 'uploads/placeholder.svg';

try {
    $pdo = make_pdo($env);
} catch (Throwable $e) {
    json_response(['error' => 'Database connection failed', 'details' => $e->getMessage()], 500);
}

class Auth
{
    public function __construct(private string $adminUser, private string $adminPass)
    {
    }

    public function login(string $user, string $pass): bool
    {
        if ($user === $this->adminUser && $pass === $this->adminPass) {
            $_SESSION['resume_admin'] = true;
            return true;
        }
        return false;
    }

    public function logout(): void
    {
        unset($_SESSION['resume_admin']);
    }

    public function check(): bool
    {
        return isset($_SESSION['resume_admin']) && $_SESSION['resume_admin'] === true;
    }
}

abstract class BaseRepo
{
    protected int $userId = 1;

    public function __construct(protected PDO $pdo, protected string $table, protected array $fields)
    {
    }

    public function all(): array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM {$this->table} WHERE user_id = :user_id ORDER BY id DESC");
        $stmt->execute(['user_id' => $this->userId]);
        return $stmt->fetchAll() ?: [];
    }

    public function find(int $id): ?array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM {$this->table} WHERE id = :id AND user_id = :user_id");
        $stmt->execute(['id' => $id, 'user_id' => $this->userId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(array $data): array
    {
        $payload = $this->filter($data, array_keys($this->fields));
        $payload['user_id'] = $this->userId;
        $columns = array_keys($payload);
        $placeholders = array_map(fn($c) => ':' . $c, $columns);
        $sql = sprintf(
            "INSERT INTO %s (%s) VALUES (%s)",
            $this->table,
            implode(',', $columns),
            implode(',', $placeholders)
        );
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($payload);
        $id = (int) $this->pdo->lastInsertId();
        return $this->find($id) ?? [];
    }

    public function update(int $id, array $data): array
    {
        $payload = $this->filter($data, array_keys($this->fields));
        if (!$payload) {
            return $this->find($id) ?? [];
        }
        $payload['id'] = $id;
        $payload['user_id'] = $this->userId;
        $sets = [];
        foreach (array_keys($payload) as $col) {
            if ($col === 'id' || $col === 'user_id') {
                continue;
            }
            $sets[] = "{$col} = :{$col}";
        }
        $sql = sprintf(
            "UPDATE %s SET %s WHERE id = :id AND user_id = :user_id",
            $this->table,
            implode(',', $sets)
        );
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($payload);
        return $this->find($id) ?? [];
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare("DELETE FROM {$this->table} WHERE id = :id AND user_id = :user_id");
        return $stmt->execute(['id' => $id, 'user_id' => $this->userId]);
    }

    protected function filter(array $data, array $allowed): array
    {
        return array_reduce($allowed, function (array $carry, string $key) use ($data) {
            if (array_key_exists($key, $data)) {
                $carry[$key] = $data[$key];
            }
            return $carry;
        }, []);
    }
}

class AboutRepo extends BaseRepo
{
    public function __construct(PDO $pdo)
    {
        parent::__construct($pdo, 'about', [
            'full_name' => 'string',
            'headline' => 'string',
            'location' => 'string',
            'bio' => 'string',
        ]);
    }

    public function single(): ?array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM {$this->table} WHERE user_id = :user_id ORDER BY id DESC LIMIT 1");
        $stmt->execute(['user_id' => $this->userId]);
        return $stmt->fetch() ?: null;
    }
}

class ExperienceRepo extends BaseRepo
{
    public function __construct(PDO $pdo)
    {
        parent::__construct($pdo, 'experience', [
            'role' => 'string',
            'company' => 'string',
            'location' => 'string',
            'start_date' => 'string',
            'end_date' => 'string',
            'description' => 'string',
        ]);
    }
}

class ProjectRepo extends BaseRepo
{
    public function __construct(PDO $pdo)
    {
        parent::__construct($pdo, 'projects', [
            'title' => 'string',
            'link' => 'string',
            'stack' => 'string',
            'summary' => 'string',
        ]);
    }
}

class SkillRepo extends BaseRepo
{
    public function __construct(PDO $pdo)
    {
        parent::__construct($pdo, 'skills', [
            'name' => 'string',
            'level' => 'string',
            'icon_path' => 'string',
        ]);
    }
}

class EducationRepo extends BaseRepo
{
    public function __construct(PDO $pdo)
    {
        parent::__construct($pdo, 'education', [
            'school' => 'string',
            'degree' => 'string',
            'field' => 'string',
            'start_year' => 'string',
            'end_year' => 'string',
        ]);
    }
}

class ContactRepo extends BaseRepo
{
    public function __construct(PDO $pdo)
    {
        parent::__construct($pdo, 'contacts', [
            'type' => 'string',
            'value' => 'string',
            'icon_path' => 'string',
        ]);
    }
}

$auth = new Auth(
    env_value($env, 'ADMIN_USER', 'admin'),
    env_value($env, 'ADMIN_PASS', 'changeme')
);

$aboutRepo = new AboutRepo($pdo);
$experienceRepo = new ExperienceRepo($pdo);
$projectRepo = new ProjectRepo($pdo);
$skillRepo = new SkillRepo($pdo);
$educationRepo = new EducationRepo($pdo);
$contactRepo = new ContactRepo($pdo);

function handle_icon_upload(string $fieldName, string $uploadDir, string $fallback): string
{
    if (!isset($_FILES[$fieldName]) || $_FILES[$fieldName]['error'] === UPLOAD_ERR_NO_FILE) {
        return $fallback;
    }

    $file = $_FILES[$fieldName];
    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Upload failed');
    }

    if ($file['size'] > 100 * 1024) {
        throw new RuntimeException('File too large (max 100KB)');
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    if ($mime !== 'image/svg+xml') {
        throw new RuntimeException('Only SVG files are allowed');
    }

    $name = 'icon_' . uniqid('', true) . '.svg';
    $dest = rtrim($uploadDir, '/\\') . '/' . $name;
    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        throw new RuntimeException('Unable to save uploaded file');
    }

    return 'uploads/' . $name;
}

function require_auth(Auth $auth): void
{
    if (!$auth->check()) {
        json_response(['error' => 'Unauthorized'], 401);
    }
}

$method = $_SERVER['REQUEST_METHOD'];
$action = $_POST['action'] ?? $_GET['action'] ?? null;
$section = $_POST['section'] ?? $_GET['section'] ?? 'all';

// Authentication endpoints
if ($action === 'login') {
    $user = trim($_POST['username'] ?? '');
    $pass = trim($_POST['password'] ?? '');
    if ($auth->login($user, $pass)) {
        json_response(['ok' => true]);
    }
    json_response(['error' => 'Invalid credentials'], 401);
}

if ($action === 'logout') {
    $auth->logout();
    json_response(['ok' => true]);
}

// Data fetching (public)
if ($method === 'GET' && $action === null) {
    if ($section === 'all') {
        json_response([
            'about' => $aboutRepo->single(),
            'experience' => $experienceRepo->all(),
            'projects' => $projectRepo->all(),
            'skills' => $skillRepo->all(),
            'education' => $educationRepo->all(),
            'contacts' => $contactRepo->all(),
            'authed' => $auth->check(),
        ]);
    }

    $map = [
        'about' => fn() => $aboutRepo->single(),
        'experience' => fn() => $experienceRepo->all(),
        'projects' => fn() => $projectRepo->all(),
        'skills' => fn() => $skillRepo->all(),
        'education' => fn() => $educationRepo->all(),
        'contacts' => fn() => $contactRepo->all(),
    ];

    if (isset($map[$section])) {
        json_response(['data' => $map[$section]()]);
    }

    json_response(['error' => 'Unknown section'], 400);
}

// Mutations require auth
if (in_array($action, ['create', 'update', 'delete'], true)) {
    require_auth($auth);

    try {
        $payload = $_POST;
        $id = isset($_POST['id']) ? (int) $_POST['id'] : null;

        switch ($section) {
            case 'about':
                if ($action === 'delete') {
                    json_response(['error' => 'Delete not supported for about'], 400);
                }
                $data = [
                    'full_name' => $payload['full_name'] ?? '',
                    'headline' => $payload['headline'] ?? '',
                    'location' => $payload['location'] ?? '',
                    'bio' => $payload['bio'] ?? '',
                ];
                $result = $action === 'create' || $id === null
                    ? $aboutRepo->create($data)
                    : $aboutRepo->update($id, $data);
                json_response(['data' => $result]);
            case 'experience':
                if ($action === 'delete' && $id !== null) {
                    $experienceRepo->delete($id);
                    json_response(['ok' => true]);
                }
                $data = [
                    'role' => $payload['role'] ?? '',
                    'company' => $payload['company'] ?? '',
                    'location' => $payload['location'] ?? '',
                    'start_date' => $payload['start_date'] ?? '',
                    'end_date' => $payload['end_date'] ?? '',
                    'description' => $payload['description'] ?? '',
                ];
                $result = $action === 'create'
                    ? $experienceRepo->create($data)
                    : $experienceRepo->update($id ?? 0, $data);
                json_response(['data' => $result]);
            case 'projects':
                if ($action === 'delete' && $id !== null) {
                    $projectRepo->delete($id);
                    json_response(['ok' => true]);
                }
                $data = [
                    'title' => $payload['title'] ?? '',
                    'link' => $payload['link'] ?? '',
                    'stack' => $payload['stack'] ?? '',
                    'summary' => $payload['summary'] ?? '',
                ];
                $result = $action === 'create'
                    ? $projectRepo->create($data)
                    : $projectRepo->update($id ?? 0, $data);
                json_response(['data' => $result]);
            case 'skills':
                if ($action === 'delete' && $id !== null) {
                    $skillRepo->delete($id);
                    json_response(['ok' => true]);
                }
                $iconPath = $placeholderIcon;
                if ($action === 'update' && $id) {
                    $existing = $skillRepo->find($id);
                    $iconPath = $existing['icon_path'] ?? $placeholderIcon;
                }
                try {
                    $iconPath = handle_icon_upload('icon', $uploadDir, $iconPath);
                } catch (RuntimeException $e) {
                    json_response(['error' => $e->getMessage()], 400);
                }
                $data = [
                    'name' => $payload['name'] ?? '',
                    'level' => $payload['level'] ?? '',
                    'icon_path' => $iconPath,
                ];
                $result = $action === 'create'
                    ? $skillRepo->create($data)
                    : $skillRepo->update($id ?? 0, $data);
                json_response(['data' => $result]);
            case 'education':
                if ($action === 'delete' && $id !== null) {
                    $educationRepo->delete($id);
                    json_response(['ok' => true]);
                }
                $data = [
                    'school' => $payload['school'] ?? '',
                    'degree' => $payload['degree'] ?? '',
                    'field' => $payload['field'] ?? '',
                    'start_year' => $payload['start_year'] ?? '',
                    'end_year' => $payload['end_year'] ?? '',
                ];
                $result = $action === 'create'
                    ? $educationRepo->create($data)
                    : $educationRepo->update($id ?? 0, $data);
                json_response(['data' => $result]);
            case 'contacts':
                if ($action === 'delete' && $id !== null) {
                    $contactRepo->delete($id);
                    json_response(['ok' => true]);
                }
                $iconPath = $placeholderIcon;
                if ($action === 'update' && $id) {
                    $existing = $contactRepo->find($id);
                    $iconPath = $existing['icon_path'] ?? $placeholderIcon;
                }
                try {
                    $iconPath = handle_icon_upload('icon', $uploadDir, $iconPath);
                } catch (RuntimeException $e) {
                    json_response(['error' => $e->getMessage()], 400);
                }
                // If no uploaded icon provided and front-end sent an icon choice (from svg_icon/), use it
                if (($iconPath === $placeholderIcon || empty($iconPath)) && !empty($payload['icon_choice'])) {
                    $choice = basename($payload['icon_choice']);
                    $candidate = 'svg_icon/' . $choice;
                    if (file_exists(__DIR__ . '/' . $candidate)) {
                        $iconPath = $candidate;
                    }
                }
                $data = [
                    'type' => $payload['type'] ?? '',
                    'value' => $payload['value'] ?? '',
                    'icon_path' => $iconPath,
                ];
                $result = $action === 'create'
                    ? $contactRepo->create($data)
                    : $contactRepo->update($id ?? 0, $data);
                json_response(['data' => $result]);
            default:
                json_response(['error' => 'Unknown section'], 400);
        }
    } catch (Throwable $e) {
        json_response(['error' => 'Action failed', 'details' => $e->getMessage()], 500);
    }
}

json_response(['error' => 'Unsupported request'], 400);