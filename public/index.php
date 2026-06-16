<?php
session_start();
require_once '../config/database.php';
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>پلتفرم آموزشی - صفحه اصلی</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <style>
        * {
            font-family: 'Vazirmatn', sans-serif;
        }
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            color: #333;
        }
        .navbar {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }
        .hero-section {
            min-height: 80vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            padding: 40px 20px;
        }
        .hero-content h1 {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }
        .hero-content p {
            font-size: 1.3rem;
            margin-bottom: 30px;
            opacity: 0.95;
        }
        .btn-primary-custom {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 12px 40px;
            font-size: 1.1rem;
            border-radius: 50px;
            transition: all 0.3s ease;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }
        .btn-primary-custom:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.3);
            color: white;
        }
        .card-course {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 15px;
            overflow: hidden;
            transition: all 0.3s ease;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
        }
        .card-course:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 50px rgba(0, 0, 0, 0.2);
        }
        .course-image {
            height: 200px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            position: relative;
            overflow: hidden;
        }
        .course-image i {
            font-size: 4rem;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            color: white;
            opacity: 0.8;
        }
        .section-title {
            color: white;
            font-size: 2.5rem;
            font-weight: 700;
            text-align: center;
            margin-bottom: 50px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light sticky-top">
        <div class="container-fluid px-4">
            <a class="navbar-brand fw-bold text-white" href="#">
                <i class="fas fa-graduation-cap me-2"></i>پلتفرم آموزشی
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link text-white" href="#">
                            <i class="fas fa-home me-2"></i>صفحه اصلی
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="courses.php">
                            <i class="fas fa-book me-2"></i>دوره‌ها و کلاس‌ها
                        </a>
                    </li>
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="dashboard.php">
                                <i class="fas fa-user me-2"></i>پنل کاربری
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="logout.php">
                                <i class="fas fa-sign-out-alt me-2"></i>خروج
                            </a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="login.php">
                                <i class="fas fa-sign-in-alt me-2"></i>ورود
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="register.php">
                                <i class="fas fa-user-plus me-2"></i>ثبت‌نام
                            </a>
                        </li>
                    <?php endif; ?>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="../admin/index.php">
                            <i class="fas fa-lock me-2"></i>ورود ادمین
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="hero-section">
        <div class="hero-content">
            <h1>به پلتفرم آموزشی خوش‌آمدید</h1>
            <p>جایی برای یادگیری و توسعه مهارت‌های خود</p>
            <a href="courses.php" class="btn btn-primary-custom text-white me-3">
                <i class="fas fa-book me-2"></i>مشاهده دوره‌ها
            </a>
            <a href="register.php" class="btn btn-light" style="padding: 12px 40px; border-radius: 50px;">
                <i class="fas fa-user-plus me-2"></i>ثبت‌نام اکنون
            </a>
        </div>
    </div>

    <!-- Featured Courses Section -->
    <div class="container py-5" style="background: white; margin-top: 30px; border-radius: 20px;">
        <h2 class="section-title text-dark mb-5">دوره‌های محبوب</h2>
        <div class="row g-4">
            <?php
            $query = "SELECT c.*, i.name as instructor_name FROM courses c 
                      JOIN instructors i ON c.instructor_id = i.id 
                      WHERE c.is_active = TRUE 
                      LIMIT 6";
            $result = $conn->query($query);
            
            if($result && $result->num_rows > 0) {
                while($course = $result->fetch_assoc()) {
                    echo '<div class="col-md-6 col-lg-4">';
                    echo '<div class="card-course">';
                    echo '<div class="course-image"><i class="fas fa-laptop-code"></i></div>';
                    echo '<div class="p-4">';
                    echo '<h5 class="card-title fw-bold mb-2">' . $course['name'] . '</h5>';
                    echo '<p class="text-muted small mb-3">';
                    echo '<i class="fas fa-user me-2"></i>' . $course['instructor_name'] . '</p>';
                    echo '<p class="text-muted small mb-3">';
                    echo '<i class="fas fa-clock me-2"></i>' . $course['duration'] . '</p>';
                    echo '<p class="text-truncate mb-3">' . substr($course['description'], 0, 50) . '...</p>';
                    if(!$course['is_free']) {
                        echo '<h6 class="text-success fw-bold mb-3">💰 ' . number_format($course['price']) . ' تومان</h6>';
                    }
                    echo '<a href="course-detail.php?id=' . $course['id'] . '" class="btn btn-primary-custom w-100 text-white">';
                    echo '<i class="fas fa-arrow-left me-2"></i>مشاهده جزئیات</a>';
                    echo '</div>';
                    echo '</div>';
                    echo '</div>';
                }
            } else {
                echo '<div class="col-12 text-center"><p class="text-muted">دوره‌ای یافت نشد</p></div>';
            }
            ?>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white text-center py-4 mt-5">
        <div class="container">
            <p class="mb-0">&copy; 2024 پلتفرم آموزشی | تمام حقوق محفوظ است</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>