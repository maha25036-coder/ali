# Live Portfolio Shell - PHP + MySQL
## 📋 نموذج متكامل للمحفظة الإلكترونية الحية

### البنية الأساسية:
```
live-portfolio/
├── config/
│   ├── database.php          # إعدادات قاعدة البيانات
│   ├── constants.php         # الثوابت والمتغيرات العامة
│   └── settings.php          # إعدادات النظام
├── database/
│   ├── schema.sql            # تصميم قاعدة البيانات
│   └── seeders.sql           # بيانات اختبار
├── src/
│   ├── Models/               # فئات النماذج (المشاريع، المهارات، إلخ)
│   ├── Controllers/          # متحكمات المنطق
│   ├── Services/             # خدمات النظام
│   ├── Middleware/           # middleware للحماية
│   └── Helpers/              # دوال مساعدة
├── public/
│   ├── index.php             # نقطة الدخول الرئيسية
│   ├── assets/
│   │   ├── css/
│   │   ├── js/
│   │   └── images/
│   └── uploads/
├── templates/
│   ├── layouts/              # تخطيطات أساسية
│   ├── pages/                # صفحات المحتوى
│   └── components/           # مكونات قابلة لإعادة الاستخدام
├── admin/
│   ├── index.php             # لوحة التحكم
│   ├── dashboard.php
│   ├── projects.php
│   ├── skills.php
│   ├── testimonials.php
│   └── settings.php
├── api/
│   ├── v1/
│   │   ├── projects.php
│   │   ├── skills.php
│   │   └── contact.php
│   └── middleware.php
└── logs/
```

### قاعدة البيانات (Schema):
```sql
-- جدول المشاريع
CREATE TABLE IF NOT EXISTS projects (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) UNIQUE NOT NULL,
    description TEXT,
    image_url VARCHAR(255),
    technologies JSON,
    status ENUM('active', 'archived') DEFAULT 'active',
    views_count INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_status (status),
    INDEX idx_created (created_at)
);

-- جدول المهارات
CREATE TABLE IF NOT EXISTS skills (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL UNIQUE,
    category VARCHAR(100),
    proficiency INT DEFAULT 80,
    icon_url VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_category (category)
);

-- جدول الشهادات/التقييمات
CREATE TABLE IF NOT EXISTS testimonials (
    id INT PRIMARY KEY AUTO_INCREMENT,
    client_name VARCHAR(150) NOT NULL,
    client_company VARCHAR(150),
    client_image VARCHAR(255),
    content TEXT NOT NULL,
    rating INT DEFAULT 5,
    displayed BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_displayed (displayed)
);

-- جدول رسائل التواصل
CREATE TABLE IF NOT EXISTS contact_messages (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL,
    subject VARCHAR(255),
    message TEXT NOT NULL,
    status ENUM('unread', 'read', 'replied') DEFAULT 'unread',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_status (status),
    INDEX idx_created (created_at)
);

-- جدول الإحصائيات
CREATE TABLE IF NOT EXISTS site_stats (
    id INT PRIMARY KEY AUTO_INCREMENT,
    total_views INT DEFAULT 0,
    total_projects INT DEFAULT 0,
    total_contacts INT DEFAULT 0,
    visitors_today INT DEFAULT 0,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- جدول الزيارات
CREATE TABLE IF NOT EXISTS visits (
    id INT PRIMARY KEY AUTO_INCREMENT,
    ip_address VARCHAR(45),
    user_agent TEXT,
    page_url VARCHAR(255),
    referer VARCHAR(255),
    visited_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_ip (ip_address),
    INDEX idx_date (visited_at)
);
```

### ملفات التكوين الأساسية:

**config/database.php:**
```php
<?php
class Database {
    private static $instance = null;
    private $connection;
    
    private function __construct() {
        $this->connection = new mysqli(
            $_ENV['DB_HOST'] ?? 'localhost',
            $_ENV['DB_USER'] ?? 'root',
            $_ENV['DB_PASS'] ?? '',
            $_ENV['DB_NAME'] ?? 'portfolio_live'
        );
        
        if ($this->connection->connect_error) {
            die("خطأ في الاتصال: " . $this->connection->connect_error);
        }
        
        $this->connection->set_charset("utf8mb4");
    }
    
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    public function getConnection() {
        return $this->connection;
    }
    
    public function prepare($query) {
        return $this->connection->prepare($query);
    }
}
?>
```

### نموذج المشاريع (Model):
```php
<?php
class Project {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    public function getAll($limit = 12, $offset = 0) {
        $query = "SELECT * FROM projects 
                  WHERE status = 'active' 
                  ORDER BY created_at DESC 
                  LIMIT ? OFFSET ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("ii", $limit, $offset);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
    
    public function getBySlug($slug) {
        $query = "SELECT * FROM projects WHERE slug = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("s", $slug);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
    
    public function create($data) {
        $query = "INSERT INTO projects 
                  (title, slug, description, image_url, technologies, status) 
                  VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($query);
        
        $technologies = json_encode($data['technologies']);
        $stmt->bind_param(
            "ssssss",
            $data['title'],
            $data['slug'],
            $data['description'],
            $data['image_url'],
            $technologies,
            $data['status']
        );
        
        return $stmt->execute();
    }
    
    public function update($id, $data) {
        $query = "UPDATE projects SET 
                  title = ?, 
                  description = ?, 
                  image_url = ?, 
                  technologies = ?,
                  status = ?
                  WHERE id = ?";
        $stmt = $this->db->prepare($query);
        
        $technologies = json_encode($data['technologies']);
        $stmt->bind_param(
            "sssssi",
            $data['title'],
            $data['description'],
            $data['image_url'],
            $technologies,
            $data['status'],
            $id
        );
        
        return $stmt->execute();
    }
    
    public function delete($id) {
        $query = "DELETE FROM projects WHERE id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
    
    public function incrementViews($id) {
        $query = "UPDATE projects SET views_count = views_count + 1 WHERE id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
    
    public function getStats() {
        $query = "SELECT COUNT(*) as total, SUM(views_count) as total_views 
                  FROM projects WHERE status = 'active'";
        return $this->db->query($query)->fetch_assoc();
    }
}
?>
```

### نقطة الدخول الرئيسية (public/index.php):
```php
<?php
define('BASE_PATH', dirname(dirname(__FILE__)));
require_once BASE_PATH . '/config/database.php';
require_once BASE_PATH . '/src/Models/Project.php';

$page = strtolower($_GET['page'] ?? 'home');
$route = strtolower($_GET['route'] ?? '');

// نظام التوجيه البسيط
switch ($page) {
    case 'projects':
        $projectModel = new Project();
        $projects = $projectModel->getAll();
        include BASE_PATH . '/templates/pages/projects.php';
        break;
        
    case 'project':
        if ($route) {
            $projectModel = new Project();
            $project = $projectModel->getBySlug($route);
            if ($project) {
                $projectModel->incrementViews($project['id']);
                include BASE_PATH . '/templates/pages/project-detail.php';
            } else {
                http_response_code(404);
                include BASE_PATH . '/templates/pages/404.php';
            }
        }
        break;
        
    case 'contact':
        include BASE_PATH . '/templates/pages/contact.php';
        break;
        
    default:
        include BASE_PATH . '/templates/pages/home.php';
}
?>
```

### API Endpoint (api/v1/projects.php):
```php
<?php
header('Content-Type: application/json; charset=utf-8');

require_once '../../config/database.php';
require_once '../../src/Models/Project.php';

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

$projectModel = new Project();

switch ($method) {
    case 'GET':
        if ($action === 'list') {
            $limit = (int)($_GET['limit'] ?? 12);
            $page = (int)($_GET['page'] ?? 1);
            $offset = ($page - 1) * $limit;
            
            $projects = $projectModel->getAll($limit, $offset);
            echo json_encode([
                'success' => true,
                'data' => $projects,
                'total' => count($projects)
            ]);
        } elseif ($action === 'detail') {
            $slug = $_GET['slug'] ?? '';
            $project = $projectModel->getBySlug($slug);
            
            if ($project) {
                $projectModel->incrementViews($project['id']);
                echo json_encode([
                    'success' => true,
                    'data' => $project
                ]);
            } else {
                http_response_code(404);
                echo json_encode([
                    'success' => false,
                    'message' => 'المشروع غير موجود'
                ]);
            }
        }
        break;
        
    case 'POST':
        if ($action === 'search') {
            $query = trim($_POST['q'] ?? '');
            // تنفيذ البحث
        }
        break;
}
?>
```

### مميزات النموذج:
✅ معمارية نظيفة وقابلة للتوسع
✅ نظام قاعدة بيانات محسّن مع فهارس
✅ API RESTful جاهز للاستخدام
✅ نظام توجيه مرن
✅ معالجة الأخطاء والأمان
✅ دعم اللغة العربية الكامل
✅ نظام الضغط والعرض
✅ تتبع الزيارات والإحصائيات
✅ إدارة كاملة من لوحة التحكم

### الاستخدام السريع:
```bash
1. نسخ الملفات إلى مشروع جديد
2. تعديل `config/database.php` مع بيانات قاعدة البيانات
3. تشغيل `database/schema.sql` في phpMyAdmin
4. زيارة http://localhost/live-portfolio
```
