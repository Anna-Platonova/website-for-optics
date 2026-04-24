<?php
require_once "functions.php";

// Проверяем авторизацию
if (!check_user()) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$error = '';
$success = '';

// Получаем данные пользователя для предзаполнения формы
global $db;
$sql = "SELECT login, email, phone, full_name FROM site_users WHERE id = $user_id";
$result = mysqli_query($db, $sql);
$user = mysqli_fetch_assoc($result);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $phone = trim($_POST['phone'] ?? '');
    $name = trim($_POST['name'] ?? '');
    $preferred_time = trim($_POST['preferred_time'] ?? '');
    $comment = trim($_POST['comment'] ?? '');
    
    // Валидация
    if (empty($phone)) {
        $error = 'Введите номер телефона!';
    } elseif (!validateRussianPhone($phone)) {
        $error = 'Введите корректный номер телефона в формате +7 (XXX) XXX-XX-XX';
    } elseif (empty($name)) {
        $error = 'Введите ваше имя!';
    } elseif (strlen($name) < 2) {
        $error = 'Имя должно содержать минимум 2 символа!';
    } else {
        // Нормализуем телефон
        $normalized_phone = normalizePhone($phone);
        
        // Сохраняем заявку
        $request_id = saveCallbackRequest($user_id, $normalized_phone, $name, $preferred_time, $comment);
        
        if ($request_id) {
            $success = 'Заявка на обратный звонок успешно отправлена! Номер заявки: ' . $request_id . '. Наш менеджер свяжется с вами в ближайшее время.';
            // Очищаем форму
            $phone = '';
            $comment = '';
        } else {
            $error = 'Ошибка при отправке заявки. Попробуйте позже.';
        }
    }
}

// Получаем историю заявок пользователя
$user_requests = getUserCallbackRequests($user_id);

include "top/head.php";
?>

<main class="content-wrapper">
    <style>
        .callback-container {
            max-width: 800px;
            margin: 0 auto;
        }
        .callback-form {
            background: white;
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        .callback-header {
            text-align: center;
            margin-bottom: 25px;
        }
        .callback-header h2 {
            color: #FB3034;
            margin-bottom: 10px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #333;
        }
        input, select, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
            transition: border-color 0.3s;
        }
        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #FB3034;
        }
        .error {
            background: #ffebee;
            color: #c62828;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .success {
            background: #e8f5e9;
            color: #2e7d32;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        button {
            background: #FB3034;
            color: white;
            border: none;
            padding: 14px 25px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            width: 100%;
            transition: background 0.3s;
        }
        button:hover {
            background: #d42024;
        }
        .requests-history {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        .requests-history h3 {
            color: #333;
            margin-bottom: 20px;
            border-bottom: 2px solid #FB3034;
            padding-bottom: 10px;
        }
        .request-card {
            border: 1px solid #eee;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 15px;
            transition: box-shadow 0.3s;
        }
        .request-card:hover {
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .request-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
            flex-wrap: wrap;
        }
        .request-id {
            font-weight: bold;
            color: #FB3034;
        }
        .request-date {
            color: #666;
            font-size: 12px;
        }
        .request-status {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }
        .request-info {
            color: #555;
            font-size: 14px;
            margin-top: 10px;
        }
        .request-info span {
            font-weight: bold;
            color: #333;
        }
        .empty-history {
            text-align: center;
            color: #999;
            padding: 30px;
        }
        .phone-input {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .phone-prefix {
            background: #f5f5f5;
            padding: 12px;
            border-radius: 8px;
            font-weight: bold;
            color: #333;
        }
        small {
            display: block;
            color: #666;
            margin-top: 5px;
            font-size: 12px;
        }
        .time-options {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
            gap: 10px;
            margin-top: 10px;
        }
        .time-option {
            background: #f5f5f5;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 8px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
        }
        .time-option:hover {
            background: #FB3034;
            color: white;
        }
    </style>

    <div class="callback-container">
        <div class="callback-form">
            <div class="callback-header">
                <h2>Заказать обратный звонок</h2>
                <p>Оставьте заявку, и наш менеджер свяжется с вами в удобное время</p>
            </div>
            
            <?php if ($error): ?>
                <div class="error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label>Ваше имя *</label>
                    <input type="text" name="name" value="<?php echo htmlspecialchars($_POST['name'] ?? $user['full_name'] ?? $user['login']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label>Номер телефона *</label>
                    <div class="phone-input">
                        <input type="tel" name="phone" placeholder="+7 (XXX) XXX-XX-XX" value="<?php echo htmlspecialchars($_POST['phone'] ?? $user['phone'] ?? ''); ?>" required>
                    </div>
                    <small>Пример: +7 (999) 123-45-67 или 8-999-123-45-67</small>
                </div>
                
                <div class="form-group">
                    <label>Удобное время для звонка</label>
                    <select name="preferred_time">
                        <option value="">Не важно (в рабочее время)</option>
                        <option value="09:00-12:00" <?php echo (($_POST['preferred_time'] ?? '') == '09:00-12:00') ? 'selected' : ''; ?>>09:00 - 12:00</option>
                        <option value="12:00-15:00" <?php echo (($_POST['preferred_time'] ?? '') == '12:00-15:00') ? 'selected' : ''; ?>>12:00 - 15:00</option>
                        <option value="15:00-18:00" <?php echo (($_POST['preferred_time'] ?? '') == '15:00-18:00') ? 'selected' : ''; ?>>15:00 - 18:00</option>
                        <option value="18:00-21:00" <?php echo (($_POST['preferred_time'] ?? '') == '18:00-21:00') ? 'selected' : ''; ?>>18:00 - 21:00</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Комментарий (что вас интересует?)</label>
                    <textarea name="comment" rows="4" placeholder="Например: подбор очков, контактные линзы, ремонт очков..."><?php echo htmlspecialchars($_POST['comment'] ?? ''); ?></textarea>
                </div>
                
                <button type="submit">Отправить заявку</button>
            </form>
        </div>
        
        <div class="requests-history">
            <h3>История моих заявок</h3>
            
            <?php if (empty($user_requests)): ?>
                <div class="empty-history">
                    <p>У вас пока нет заявок на обратный звонок</p>
                    <p style="font-size: 14px;">Заполните форму выше, чтобы оставить заявку</p>
                </div>
            <?php else: ?>
                <?php foreach ($user_requests as $request): ?>
                    <div class="request-card">
                        <div class="request-header">
                            <div>
                                <span class="request-id">Заявка №<?php echo $request['id']; ?></span>
                                <span class="request-date">от <?php echo date('d.m.Y H:i', strtotime($request['created_at'])); ?></span>
                            </div>
                            <span class="request-status" style="background: 
                                <?php echo $request['status'] == 'new' ? '#fff3e0' : ($request['status'] == 'in_progress' ? '#e3f2fd' : ($request['status'] == 'completed' ? '#e8f5e9' : '#ffebee')); ?>; 
                                color: 
                                <?php echo $request['status'] == 'new' ? '#ff9800' : ($request['status'] == 'in_progress' ? '#2196f3' : ($request['status'] == 'completed' ? '#4caf50' : '#f44336')); ?>;">
                                <?php echo getStatusText($request['status']); ?>
                            </span>
                        </div>
                        <div class="request-info">
                            <div>Телефон: <?php echo htmlspecialchars($request['phone']); ?></div>
                            <div>Имя: <?php echo htmlspecialchars($request['name']); ?></div>
                            <?php if ($request['preferred_time']): ?>
                                <div>Удобное время: <?php echo htmlspecialchars($request['preferred_time']); ?></div>
                            <?php endif; ?>
                            <?php if ($request['comment']): ?>
                                <div>Комментарий: <?php echo nl2br(htmlspecialchars($request['comment'])); ?></div>
                            <?php endif; ?>
                            <?php if ($request['note']): ?>
                                <div style="margin-top: 10px; padding: 8px; background: #f5f5f5; border-radius: 5px;">
                                    Примечание оператора: <?php echo htmlspecialchars($request['note']); ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php include "top/foot.php"; ?>