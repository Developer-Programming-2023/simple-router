<?php

/*
 * ╔══════════════════════════════════════════════════════════════════════════════╗
 * ║  📁 FILE: examples/index.php                                               ║
 * ║  📋 THỨ TỰ TẠO: FILE SỐ 9 (Tạo cuối cùng - demo cách dùng package)        ║
 * ║                                                                            ║
 * ║  🎯 MỤC ĐÍCH:                                                              ║
 * ║  - File ví dụ cho người dùng biết CÁCH SỬ DỤNG package của bạn             ║
 * ║  - Đặt trong thư mục examples/ (không phải code chính của package)          ║
 * ║  - Tất cả mọi request đều đi qua file này (nhờ .htaccess)                  ║
 * ║                                                                            ║
 * ║  💡 CÁCH CHẠY THỬ:                                                          ║
 * ║  - Mở terminal, cd vào thư mục examples/                                   ║
 * ║  - Chạy: php -S localhost:8000                                              ║
 * ║  - Mở trình duyệt: http://localhost:8000                                   ║
 * ╚══════════════════════════════════════════════════════════════════════════════╝
 */

// ─────────────────────────────────────────────────────────────────────────────
// 📌 BƯỚC 1: Load autoloader của Composer
// ─────────────────────────────────────────────────────────────────────────────
// - Dòng này BẮT BUỘC phải có khi dùng bất kỳ package Composer nào
// - Composer sẽ tự động tìm và load class Router cho bạn
// - __DIR__ = thư mục chứa file hiện tại (examples/)
// - /../vendor/ = quay lên 1 cấp (lab28/) rồi vào vendor/
require_once __DIR__ . '/../vendor/autoload.php';

// ─────────────────────────────────────────────────────────────────────────────
// 📌 BƯỚC 2: Import class Router bằng "use"
// ─────────────────────────────────────────────────────────────────────────────
// - Thay vì viết dài: \DevProgramming\SimpleRouter\Router::get(...)
// - Ta khai báo "use" ở đầu file, rồi chỉ cần gọi: Router::get(...)
use DevProgramming\SimpleRouter\Router;

// ═══════════════════════════════════════════════════════════════════════════════
// 📌 BƯỚC 3: Đăng ký các Route (đường dẫn URL)
// ═══════════════════════════════════════════════════════════════════════════════

// ─── CÁCH 1: Dùng Anonymous Function (hàm ẩn danh / closure) ───────────────
// - Viết logic trực tiếp trong function() { ... }
// - Phù hợp cho route đơn giản, ít code
Router::get('/', function () {
  echo "<h1>Welcome to Simple Router!</h1>";
  echo "<p>Try visiting <a href='/test'>/test</a> or <a href='/hello'>/hello</a></p>";
});

// ─── CÁCH 2: Dùng Named Function (hàm có tên) ─────────────────────────────
// - Khai báo function riêng, truyền tên function dưới dạng string
// - Phù hợp khi logic phức tạp, muốn tái sử dụng
function testMe()
{
  echo "<h1>This works as well!</h1>";
  echo "<p>You are on the <code>/test</code> route.</p>";
}
Router::get('/test', 'testMe');

// ─── CÁCH 3: Trỏ đến file PHP khác ────────────────────────────────────────
// - Truyền đường dẫn file PHP, Router sẽ require_once file đó
// - Phù hợp khi mỗi trang là 1 file PHP riêng biệt
Router::get('/hello', __DIR__ . '/test.php');

// ─────────────────────────────────────────────────────────────────────────────
// 📌 BƯỚC 4: Fallback 404 (trang không tìm thấy)
// ─────────────────────────────────────────────────────────────────────────────
// - Nếu KHÔNG có route nào khớp, code sẽ chạy đến đây
// - Vì các route khớp sẽ gọi exit() → dừng lại, không chạy đến đây
// - http_response_code(404) = báo cho trình duyệt biết: "Trang không tồn tại"
http_response_code(404);
echo "<h1>404 - Page Not Found</h1>";
