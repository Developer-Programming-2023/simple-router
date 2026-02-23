<?php

/*
 * ╔══════════════════════════════════════════════════════════════════════════════╗
 * ║  📁 FILE: Router.php (file gốc - KHÔNG phải package)                       ║
 * ║                                                                            ║
 * ║  🎯 MỤC ĐÍCH:                                                              ║
 * ║  - Đây là bản PROTOTYPE (nguyên mẫu) của Router                            ║
 * ║  - Viết trước khi đóng gói thành package Composer                          ║
 * ║  - KHÔNG có namespace, KHÔNG cần Composer autoload                         ║
 * ║  - Dùng require_once trực tiếp để load                                     ║
 * ║                                                                            ║
 * ║  💡 SO SÁNH VỚI src/Router.php:                                            ║
 * ║  - File này: class Router { ... } → gọi bằng require_once "./Router.php"   ║
 * ║  - src/Router.php: namespace DevProgramming\SimpleRouter; → dùng Composer   ║
 * ║  - Cả 2 có logic giống nhau, chỉ khác cách tổ chức                         ║
 * ║                                                                            ║
 * ║  ⚠️ LƯU Ý:                                                                ║
 * ║  - File này KHÔNG thuộc package, chỉ để tham khảo                          ║
 * ║  - Khi publish package, file chính là src/Router.php                        ║
 * ╚══════════════════════════════════════════════════════════════════════════════╝
 */

class Router
{
  /**
   * Phương thức chính: Xử lý routing
   *
   * @param string $method  HTTP method (GET, POST, PUT, PATCH, DELETE)
   * @param string $path    Đường dẫn URL cần khớp (ví dụ: '/test')
   * @param mixed  $filename Hàm callback hoặc đường dẫn file PHP
   * @return bool  true nếu route khớp, false nếu không
   */
  public static function handle($method = 'GET', $path = '/', $filename = '')
  {
    // Lấy HTTP method và URI hiện tại từ server
    $currentMethod = $_SERVER['REQUEST_METHOD'];
    $currentUri = $_SERVER['REQUEST_URI'];

    // Kiểm tra method có khớp không (GET ≠ POST → bỏ qua)
    if ($currentMethod != $method) {
      return false;
    }

    // Tạo regex pattern để so sánh URL
    $root = '';
    $pattern = '#^' . $root . $path . '$#siD';

    // Nếu URL khớp với pattern → xử lý
    if (preg_match($pattern, $currentUri)) {
      // Handler là function → gọi function
      if (is_callable($filename)) {
        $filename();
      }
      // Handler là file path → load file
      else {
        require_once $filename;
      }
      exit(); // Dừng lại, không kiểm tra route tiếp theo
    }

    return false; // Không khớp → tiếp tục route tiếp theo
  }

  // ─── Các phương thức tắt (Shortcut Methods) ───────────────────────────
  public static function get($path = '/', $filename = '')
  {
    return self::handle('GET', $path, $filename);
  }
  public static function post($path = '/', $filename = '')
  {
    return self::handle('POST', $path, $filename);
  }
  public static function put($path = '/', $filename = '')
  {
    return self::handle('PUT', $path, $filename);
  }
  public static function patch($path = '/', $filename = '')
  {
    return self::handle('PATCH', $path, $filename);
  }
  public static function delete($path = '/', $filename = '')
  {
    return self::handle('DELETE', $path, $filename);
  }
}
