<?php
session_start();
include('config.php');
require_once('database/dbhelper.php');
if (isset($_POST['submit'])) {
  $hovaten = $_POST['hovaten'];
  $email = $_POST['email'];
  $message_contact = $_POST['message_contact'];
  $created_at = $updated_at = date('Y-m-d H:s:i');
  if (isset($_COOKIE['tendangnhap'])) {
    $tendangnhap = $_COOKIE['tendangnhap'];
    $sql = "SELECT * FROM user WHERE tendangnhap = '$tendangnhap'";
    $user = executeResult($sql);
    foreach ($user as $item) {
      $userId = $item['id_user'];
    }
  } else {
    $userId = "";
  }

  if (empty($hovaten) || empty($email) || empty($message_contact)) {
    echo 'Vui lòng nhập đầy đủ thông tin!';
    exit;
  } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo 'Vui lòng nhập đúng định dạng email!';
    exit;
  } else {
    if (isset($_COOKIE['tendangnhap'])) {
      if ($hovaten != "" && $email != "" &&  $message_contact != "") {
        $sql = mysqli_query($mysqli, "INSERT INTO contact(hoten,email,message_contact,id_user,created_at,updated_at) VALUE('" . $hovaten . "','" . $email . "','" . $message_contact . "','" . $userId . "','" . $created_at . "','" . $updated_at . "')");
        echo '<script>alert("Gửi liên hệ thành công!");
                  window.location.href="mailbox.php";
                  </script>';
      }
    } else {
      if ($hovaten != "" && $email != "" &&  $message_contact != "") {
        $sql = mysqli_query($mysqli, "INSERT INTO contact(hoten,email,message_contact,created_at,updated_at) VALUE('" . $hovaten . "','" . $email . "','" . $message_contact . "','" . $created_at . "','" . $updated_at . "')");
        echo '<script>alert("Gửi liên hệ thành công!");
                  window.location.href="mailbox.php";
                  </script>';
      }
    }
  }
}
?>

<?php include("Layout/header.php"); ?>

<style>
  /* Modern Contact Page Styles */
  .contact-modern {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    min-height: 100vh;
    padding: 80px 0;
    position: relative;
  }

  .contact-modern::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><polygon points="0,0 100,0 80,100 0,80" fill="rgba(255,255,255,0.05)"/></svg>') no-repeat center center;
    background-size: cover;
    pointer-events: none;
  }

  .page-header {
    text-align: center;
    margin-bottom: 60px;
    position: relative;
    z-index: 2;
  }

  .page-header h1 {
    color: white;
    font-size: 3.5rem;
    font-weight: 700;
    margin-bottom: 15px;
    text-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
  }

  .page-header p {
    color: rgba(255, 255, 255, 0.9);
    font-size: 18px;
    margin: 0;
  }

  .page-header .breadcrumb {
    color: rgba(255, 255, 255, 0.8);
    font-size: 16px;
    margin-top: 10px;
  }

  .page-header .breadcrumb a {
    color: rgba(255, 255, 255, 0.9);
    text-decoration: none;
    transition: color 0.3s ease;
  }

  .contact-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
    position: relative;
    z-index: 2;
  }

  .contact-content {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 50px;
    align-items: start;
  }

  .contact-info {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(20px);
    border-radius: 20px;
    padding: 40px;
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
  }

  .contact-form {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(20px);
    border-radius: 20px;
    padding: 40px;
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
  }

  .section-title {
    color: #2c3e50;
    font-size: 2rem;
    font-weight: 600;
    margin-bottom: 30px;
    text-align: center;
  }

  .welcome-message {
    background: linear-gradient(45deg, #667eea, #764ba2);
    color: white;
    padding: 20px;
    border-radius: 15px;
    text-align: center;
    margin-bottom: 30px;
    font-weight: 500;
  }

  .contact-item {
    display: flex;
    align-items: center;
    margin-bottom: 25px;
    padding: 20px;
    background: #f8f9fa;
    border-radius: 12px;
    transition: transform 0.3s ease;
  }

  .contact-item:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
  }

  .contact-icon {
    width: 50px;
    height: 50px;
    background: linear-gradient(45deg, #f093fb, #f5576c);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 20px;
    color: white;
    font-size: 20px;
  }

  .contact-details h4 {
    color: #2c3e50;
    font-size: 18px;
    font-weight: 600;
    margin-bottom: 5px;
  }

  .contact-details p {
    color: #7f8c8d;
    font-size: 16px;
    margin: 0;
    line-height: 1.5;
  }

  .form-group {
    margin-bottom: 25px;
  }

  .form-group label {
    display: block;
    color: #2c3e50;
    font-weight: 600;
    margin-bottom: 8px;
    font-size: 14px;
  }

  .form-control {
    width: 100%;
    padding: 15px 20px;
    border: 2px solid #e1e8ed;
    border-radius: 12px;
    font-size: 16px;
    transition: all 0.3s ease;
    background: #f8f9fa;
    font-family: inherit;
  }

  .form-control:focus {
    outline: none;
    border-color: #f093fb;
    background: white;
    box-shadow: 0 0 0 3px rgba(240, 147, 251, 0.1);
  }

  .form-control.textarea {
    min-height: 120px;
    resize: vertical;
  }

  .submit-btn {
    width: 100%;
    background: linear-gradient(45deg, #f093fb, #f5576c);
    color: white;
    border: none;
    padding: 18px 30px;
    border-radius: 12px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    text-transform: uppercase;
    letter-spacing: 1px;
  }

  .submit-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(240, 147, 251, 0.4);
  }

  .business-hours {
    background: #e8f5e8;
    border-radius: 12px;
    padding: 20px;
    margin-top: 30px;
    border-left: 4px solid #27ae60;
  }

  .business-hours h4 {
    color: #27ae60;
    font-size: 18px;
    font-weight: 600;
    margin-bottom: 15px;
  }

  .hours-list {
    list-style: none;
    padding: 0;
    margin: 0;
  }

  .hours-list li {
    display: flex;
    justify-content: space-between;
    padding: 5px 0;
    border-bottom: 1px solid rgba(39, 174, 96, 0.1);
  }

  .hours-list li:last-child {
    border-bottom: none;
  }

  .social-links {
    margin-top: 30px;
    text-align: center;
  }

  .social-links h4 {
    color: #2c3e50;
    font-size: 18px;
    font-weight: 600;
    margin-bottom: 15px;
  }

  .social-icons {
    display: flex;
    justify-content: center;
    gap: 15px;
  }

  .social-icon {
    width: 45px;
    height: 45px;
    background: linear-gradient(45deg, #667eea, #764ba2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    text-decoration: none;
    transition: transform 0.3s ease;
  }

  .social-icon:hover {
    transform: scale(1.1);
    color: white;
  }

  @media (max-width: 768px) {
    .contact-modern {
      padding: 40px 20px;
    }

    .contact-content {
      grid-template-columns: 1fr;
      gap: 30px;
    }

    .contact-info,
    .contact-form {
      padding: 25px;
    }

    .page-header h1 {
      font-size: 2.5rem;
    }

    .contact-item {
      flex-direction: column;
      text-align: center;
    }

    .contact-icon {
      margin-right: 0;
      margin-bottom: 15px;
    }
  }
</style>

<div class="contact-modern">
  <!-- Page Header -->
  <div class="page-header">
    <h1>Liên Hệ Với Chúng Tôi</h1>
    <p>Chúng tôi luôn sẵn sàng lắng nghe và hỗ trợ bạn</p>
    <div class="breadcrumb">
      <a href="index.php">Trang chủ</a> / Liên hệ
    </div>
  </div>

  <!-- Contact Content -->
  <div class="contact-container">
    <div class="contact-content">
      <!-- Contact Information -->
      <div class="contact-info">
        <h2 class="section-title">Thông Tin Liên Hệ</h2>

        <?php if (isset($_COOKIE['tendangnhap'])): ?>
          <div class="welcome-message">
            <i class="fa fa-user"></i>
            Xin chào <?= $_COOKIE['tendangnhap'] ?>! Cảm ơn bạn đã tin tưởng LuxeAura.
          </div>
        <?php else: ?>
          <div class="welcome-message">
            <i class="fa fa-heart"></i>
            Chào bạn! Hãy để lại thông tin, chúng tôi sẽ hỗ trợ bạn tốt nhất.
          </div>
        <?php endif; ?>

        <div class="contact-item">
          <div class="contact-icon">
            <i class="fa fa-map-marker"></i>
          </div>
          <div class="contact-details">
            <h4>Địa Chỉ Cửa Hàng</h4>
            <p>123 Nguyễn Huệ, Quận 1<br>TP. Hồ Chí Minh, Việt Nam</p>
          </div>
        </div>

        <div class="contact-item">
          <div class="contact-icon">
            <i class="fa fa-phone"></i>
          </div>
          <div class="contact-details">
            <h4>Số Điện Thoại</h4>
            <p>Hotline: 1900-xxxx<br>Zalo: 0987-654-321</p>
          </div>
        </div>

        <div class="contact-item">
          <div class="contact-icon">
            <i class="fa fa-envelope"></i>
          </div>
          <div class="contact-details">
            <h4>Email</h4>
            <p>info@luxeaura.vn<br>support@luxeaura.vn</p>
          </div>
        </div>

        <div class="contact-item">
          <div class="contact-icon">
            <i class="fa fa-globe"></i>
          </div>
          <div class="contact-details">
            <h4>Website</h4>
            <p>www.luxeaura.vn<br>Kênh mua sắm trực tuyến</p>
          </div>
        </div>

        <div class="business-hours">
          <h4><i class="fa fa-clock-o"></i> Giờ Làm Việc</h4>
          <ul class="hours-list">
            <li><span>Thứ 2 - Thứ 6</span><span>8:00 - 21:00</span></li>
            <li><span>Thứ 7</span><span>8:00 - 22:00</span></li>
            <li><span>Chủ Nhật</span><span>9:00 - 20:00</span></li>
            <li><span>Lễ, Tết</span><span>9:00 - 18:00</span></li>
          </ul>
        </div>

        <div class="social-links">
          <h4>Theo Dõi Chúng Tôi</h4>
          <div class="social-icons">
            <a href="#" class="social-icon" title="Facebook">
              <i class="fa fa-facebook"></i>
            </a>
            <a href="#" class="social-icon" title="Instagram">
              <i class="fa fa-instagram"></i>
            </a>
            <a href="#" class="social-icon" title="Twitter">
              <i class="fa fa-twitter"></i>
            </a>
            <a href="#" class="social-icon" title="YouTube">
              <i class="fa fa-youtube"></i>
            </a>
            <a href="#" class="social-icon" title="TikTok">
              <i class="fa fa-music"></i>
            </a>
          </div>
        </div>
      </div>

      <!-- Contact Form -->
      <div class="contact-form">
        <h2 class="section-title">Gửi Tin Nhắn</h2>

        <form action="#" method="POST" id="contactForm">
          <div class="form-group">
            <label for="hovaten">Họ và tên *</label>
            <input type="text" id="hovaten" name="hovaten" class="form-control" placeholder="Nhập họ và tên của bạn" required>
          </div>

          <div class="form-group">
            <label for="email">Email *</label>
            <input type="email" id="email" name="email" class="form-control" placeholder="your.email@example.com" required>
          </div>

          <div class="form-group">
            <label for="message_contact">Tin nhắn *</label>
            <textarea id="message_contact" name="message_contact" class="form-control textarea" placeholder="Chia sẻ với chúng tôi về trải nghiệm, góp ý hoặc thắc mắc của bạn..." required></textarea>
          </div>

          <button type="submit" name="submit" class="submit-btn">
            <i class="fa fa-paper-plane"></i> Gửi Tin Nhắn
          </button>
        </form>

        <div style="background: #f8f9fa; border-radius: 12px; padding: 20px; margin-top: 30px; border-left: 4px solid #3498db;">
          <h4 style="color: #3498db; font-size: 16px; font-weight: 600; margin-bottom: 10px;">
            <i class="fa fa-info-circle"></i> Cam Kết Của Chúng Tôi
          </h4>
          <ul style="list-style: none; padding: 0; margin: 0; color: #2c3e50; font-size: 14px;">
            <li style="margin-bottom: 8px;"><i class="fa fa-check" style="color: #27ae60; margin-right: 8px;"></i> Phản hồi trong vòng 24h</li>
            <li style="margin-bottom: 8px;"><i class="fa fa-check" style="color: #27ae60; margin-right: 8px;"></i> Bảo mật thông tin tuyệt đối</li>
            <li style="margin-bottom: 8px;"><i class="fa fa-check" style="color: #27ae60; margin-right: 8px;"></i> Hỗ trợ tận tình, chuyên nghiệp</li>
            <li><i class="fa fa-check" style="color: #27ae60; margin-right: 8px;"></i> Giải đáp mọi thắc mắc</li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  document.getElementById('contactForm').addEventListener('submit', function(e) {
    const name = document.getElementById('hovaten').value.trim();
    const email = document.getElementById('email').value.trim();
    const message = document.getElementById('message_contact').value.trim();

    if (!name || !email || !message) {
      e.preventDefault();
      alert('Vui lòng điền đầy đủ thông tin!');
      return false;
    }

    if (name.length < 2) {
      e.preventDefault();
      alert('Họ tên phải có ít nhất 2 ký tự!');
      return false;
    }

    if (message.length < 10) {
      e.preventDefault();
      alert('Tin nhắn quá ngắn. Vui lòng chia sẻ chi tiết hơn!');
      return false;
    }
  });

  // Auto-resize textarea
  document.getElementById('message_contact').addEventListener('input', function() {
    this.style.height = 'auto';
    this.style.height = this.scrollHeight + 'px';
  });
</script>

<?php include("Layout/footer.php"); ?>