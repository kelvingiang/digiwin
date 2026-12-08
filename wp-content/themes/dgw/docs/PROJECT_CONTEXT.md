# PROJECT CONTEXT - THEME DGW

## 1. Thông tin tổng quan
- **Tên dự án / Theme:** `dgw` (WordPress Custom Theme)
- **Mục tiêu nghiệp vụ:** [Mô tả ngắn gọn website làm gì, lĩnh vực nào]
- **Đối tượng người dùng:** [Khách truy cập, Khách hàng, Admin...]

## 2. Môi trường & Tech Stack
- **WordPress:** [VD: 6.x]
- **PHP:** [VD: 8.1+]
- **Autoloading:** Composer (PSR-4) ánh xạ tới thư mục `src/`
- **Kiến trúc:** MVC (Model - View - Controller)
- **Styling:** SCSS -> biên dịch ra `.min.css`
- **JavaScript:** ES6+ -> biên dịch ra `.min.js`
- **Build Tool:** [VD: Vite / Gulp / Webpack / VS Code Live Sass & JS Minifier]
- **Plugin cốt lõi:** [VD: ACF Pro, WooCommerce, Yoast SEO, Contact Form 7...]

## 3. Cấu trúc thư mục thực tế (`themes/dgw/`)
```text
themes/dgw/
├── file/                 # Tài liệu, file đính kèm tĩnh của theme
├── images/               # Hình ảnh sử dụng trong theme
├── inc/
│   └── template-tags.php # Các hàm helper global dùng trực tiếp trong template WordPress
├── js/                   # Chứa mã nguồn JS và/hoặc file .min.js đã biên dịch
├── languages/            # File dịch đa ngôn ngữ (.pot, .po, .mo)
├── page/                 # [Ghi rõ vai trò: VD: Template từng trang riêng hoặc phần nội dung trang]
├── src/                  # Mã nguồn PHP chính theo chuẩn PSR-4
│   ├── Admin/            # Cấu hình trang quản trị, menu admin, settings
│   ├── Ajax/             # Xử lý các endpoint wp_ajax / wp_ajax_nopriv
│   ├── Controllers/      # Điều phối logic, nhận dữ liệu, gọi Model/Service và render View
│   ├── Core/             # Thành phần lõi (Router, View Renderer, Enqueue Assets, Base classes)
│   ├── Helpers/          # Các class/hàm tiện ích dùng chung trong PHP
│   ├── Metaboxes/        # Đăng ký và xử lý custom metaboxes / fields
│   ├── Models/           # Truy vấn dữ liệu (WP_Query, $wpdb, Post Meta, CPT)
│   ├── Services/         # Xử lý nghiệp vụ phức tạp, tích hợp API bên thứ ba
│   ├── Shortcodes/       # Đăng ký và xử lý các WordPress Shortcode
│   ├── Taxonomies/       # Đăng ký Custom Taxonomies (và CPT nếu gộp chung)
│   └── Bootstrap.php     # Điểm khởi chạy toàn bộ các module của theme
├── templates/            # WordPress Page Templates (Template Name) hoặc template parts
├── vendor/               # Thư viện cài đặt qua Composer (KHÔNG chỉnh sửa)
├── view/                 # Giao diện hiển thị theo mô hình MVC do Controller gọi
├── composer.json         # Khai báo PSR-4 namespace và dependencies
├── functions.php         # Nạp vendor/autoload.php và khởi chạy src/Bootstrap.php
└── style.css             # Khai báo thông tin theme WordPress