<?php

/*
 * ╔══════════════════════════════════════════════════════════════════════════════╗
 * ║  📁 FILE: src/Router.php                                                   ║
 * ║  📋 THỨ TỰ TẠO: FILE SỐ 1 (Tạo đầu tiên - đây là code chính)             ║
 * ║                                                                            ║
 * ║  🎯 MỤC ĐÍCH:                                                              ║
 * ║  - Đây là file CHÍNH của package, chứa class Router                        ║
 * ║  - Người dùng sẽ cài package của bạn và sử dụng class này                  ║
 * ║  - Phải đặt trong thư mục src/ (theo chuẩn PSR-4 của PHP)                  ║
 * ║                                                                            ║
 * ║  💡 PSR-4 LÀ GÌ?                                                           ║
 * ║  - Là quy chuẩn đặt tên namespace và đường dẫn file trong PHP              ║
 * ║  - Ví dụ: namespace DevProgramming\SimpleRouter → file ở src/              ║
 * ║  - Composer dùng quy chuẩn này để tự động load class (autoload)            ║
 * ╚══════════════════════════════════════════════════════════════════════════════╝
 */

// ─────────────────────────────────────────────────────────────────────────────
// 📌 NAMESPACE - Giống như "địa chỉ nhà" của class
// ─────────────────────────────────────────────────────────────────────────────
// - Namespace giúp tránh trùng tên class giữa các package khác nhau
// - Ví dụ: bạn có Router, người khác cũng có Router → namespace giúp phân biệt
// - Quy ước: VendorName\PackageName → DevProgramming\SimpleRouter
// - Khi người dùng muốn sử dụng: use DevProgramming\SimpleRouter\Router;
namespace DevProgramming\SimpleRouter;

class Router
{
  // ─────────────────────────────────────────────────────────────────────────
  // 🔧 PHƯƠNG THỨC CHÍNH: handle()
  // ─────────────────────────────────────────────────────────────────────────
  // - Nhận 3 tham số: method (GET/POST/...), path (đường dẫn), handler (xử lý)
  // - So sánh request hiện tại với route đã đăng ký
  // - Nếu khớp → chạy handler, nếu không → bỏ qua (return false)
  //
  // 💡 "static" nghĩa là gì?
  //    → Gọi trực tiếp Router::get() mà KHÔNG cần tạo object: $r = new Router()
  //
  // 💡 ": bool" nghĩa là gì?
  //    → Khai báo kiểu trả về: hàm này luôn trả về true hoặc false
  // ─────────────────────────────────────────────────────────────────────────
  public static function handle(string $method = 'GET', string $path = '/', $handler = ''): bool
  {
    // Lấy HTTP method của request hiện tại (GET, POST, PUT, PATCH, DELETE)
    // Ví dụ: bạn nhập URL trên trình duyệt → GET, bạn submit form → POST
    $currentMethod = $_SERVER['REQUEST_METHOD'];

    // Lấy đường dẫn URL mà người dùng đang truy cập
    // Ví dụ: http://localhost:8000/test → $currentUri = "/test"
    // parse_url() giúp lấy chỉ phần path, bỏ qua query string (?key=value)
    $currentUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

    // So sánh method: nếu route đăng ký GET nhưng request là POST → bỏ qua
    if (strtoupper($currentMethod) !== strtoupper($method)) {
      return false;
    }

    // Tạo regex pattern để so sánh đường dẫn
    // Ví dụ: path = '/test' → pattern = '#^/test$#siD'
    //   #  = ký tự bắt đầu/kết thúc regex (delimiter)
    //   ^  = bắt đầu chuỗi
    //   $  = kết thúc chuỗi
    //   s  = dot (.) match cả newline
    //   i  = không phân biệt hoa/thường
    //   D  = dollar ($) chỉ match cuối chuỗi thật sự
    $pattern = '#^' . $path . '$#siD';

    // Kiểm tra URL hiện tại có khớp với pattern không?
    if (preg_match($pattern, $currentUri)) {

      // Nếu handler là một hàm (callback/closure) → gọi hàm đó
      // Ví dụ: Router::get('/test', function() { echo "Hello"; });
      if (is_callable($handler)) {
        call_user_func($handler);
      }
      // Nếu handler là đường dẫn file → load file đó
      // Ví dụ: Router::get('/test', 'pages/test.php');
      else {
        require_once $handler;
      }

      // exit() = dừng chương trình ngay, không chạy các route phía dưới nữa
      // Vì đã tìm thấy route khớp rồi, không cần kiểm tra tiếp
      exit();
    }

    // Không khớp → trả về false, tiếp tục kiểm tra route tiếp theo
    return false;
  }

  // ─────────────────────────────────────────────────────────────────────────
  // 🔹 CÁC PHƯƠNG THỨC TẮT (Shortcut Methods)
  // ─────────────────────────────────────────────────────────────────────────
  // - Thay vì gọi Router::handle('GET', '/test', $handler)
  // - Ta gọi ngắn gọn: Router::get('/test', $handler)
  // - Mỗi method HTTP có 1 phương thức tắt tương ứng
  // ─────────────────────────────────────────────────────────────────────────

  /** GET - Lấy dữ liệu (mở trang web, đọc API) */
  public static function get(string $path = '/', $handler = ''): bool
  {
    return self::handle('GET', $path, $handler);
  }

  /** POST - Gửi dữ liệu mới (submit form, tạo user) */
  public static function post(string $path = '/', $handler = ''): bool
  {
    return self::handle('POST', $path, $handler);
  }

  /** PUT - Cập nhật toàn bộ dữ liệu (thay thế hoàn toàn) */
  public static function put(string $path = '/', $handler = ''): bool
  {
    return self::handle('PUT', $path, $handler);
  }

  /** PATCH - Cập nhật một phần dữ liệu (sửa 1-2 field) */
  public static function patch(string $path = '/', $handler = ''): bool
  {
    return self::handle('PATCH', $path, $handler);
  }

  /** DELETE - Xóa dữ liệu */
  public static function delete(string $path = '/', $handler = ''): bool
  {
    return self::handle('DELETE', $path, $handler);
  }
}
