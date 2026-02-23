<?php

/*
 * ╔══════════════════════════════════════════════════════════════════════════════╗
 * ║  📁 FILE: examples/test.php                                                ║
 * ║  📋 THỨ TỰ TẠO: FILE SỐ 8 (Tạo trước examples/index.php)                  ║
 * ║                                                                            ║
 * ║  🎯 MỤC ĐÍCH:                                                              ║
 * ║  - File PHP mẫu, được load bởi Router (CÁCH 3 trong examples/index.php)    ║
 * ║  - Khi user truy cập /hello → Router sẽ require_once file này               ║
 * ║  - File này chỉ chứa HTML/PHP bình thường, không cần biết gì về Router     ║
 * ║                                                                            ║
 * ║  💡 TẠI SAO TẠO TRƯỚC index.php?                                           ║
 * ║  - Vì examples/index.php sẽ trỏ đến file này bằng Router::get('/hello')    ║
 * ║  - Phải có file này trước thì khi test mới không bị lỗi "file not found"   ║
 * ╚══════════════════════════════════════════════════════════════════════════════╝
 */

echo "<h1>I'm here, it works!</h1>";
echo "<p>This page was loaded from a separate PHP file via Router.</p>";
