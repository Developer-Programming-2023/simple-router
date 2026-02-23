<?php

/*
 * ╔══════════════════════════════════════════════════════════════════════════════╗
 * ║  📁 FILE: index.php (file gốc - KHÔNG phải package)                        ║
 * ║                                                                            ║
 * ║  🎯 MỤC ĐÍCH:                                                              ║
 * ║  - File test ban đầu, dùng Router.php bản gốc (không có namespace)         ║
 * ║  - Đây là code TRƯỚC KHI đóng gói thành Composer package                   ║
 * ║  - Sau khi đóng gói → xem examples/index.php để xem cách dùng package      ║
 * ║                                                                            ║
 * ║  💡 QUY TRÌNH TẠO PACKAGE:                                                 ║
 * ║  - Bước 1 (Idea): Viết code PHP đơn giản → Router.php + index.php          ║
 * ║  - Bước 2 (Code): Thêm namespace → src/Router.php                          ║
 * ║  - Bước 3 (Package): Tạo composer.json, .htaccess, .gitignore, LICENSE     ║
 * ║  - Bước 4 (Publish): Push lên GitHub → đăng ký trên Packagist              ║
 * ╚══════════════════════════════════════════════════════════════════════════════╝
 */

// Load Router bản gốc (không namespace, dùng require trực tiếp)
require_once "./Router.php";

// ─── Ví dụ 1: Dùng Named Function ──────────────────────────────────────────
function testMe()
{
  echo "This works as well";
}

Router::get('/test', 'testMe');

// ─── Ví dụ 2: Dùng Anonymous Function (đang bị comment) ────────────────────
// Router::get('/test', function(){
//   echo "I'm in the function";
// });
