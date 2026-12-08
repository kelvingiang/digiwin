---

### 2. File `CONVENTIONS.md`

```markdown
# CODING CONVENTIONS - THEME DGW

## 1. Chuẩn PHP & PSR-4 (`src/`)
- **Namespace gốc:** `[VD: Dgw\]` ánh xạ tới thư mục `src/` trong `composer.json`.
- **Tên file & Class:** Dùng `PascalCase`, tên file phải trùng khớp tên class.
  - Ví dụ: `src/Controllers/ProductController.php` -> `namespace Dgw\Controllers; class ProductController`
  - Ví dụ: `src/Ajax/FilterAjax.php` -> `namespace Dgw\Ajax; class FilterAjax`
- **Phân tách trách nhiệm (MVC):**
  - `src/Controllers/`: Nhận request, kiểm tra dữ liệu đầu vào, gọi `Models` hoặc `Services`, sau đó truyền biến sang `view/`.
  - `src/Models/`: Chịu trách nhiệm truy vấn database (`WP_Query`, `$wpdb`, meta fields) và trả về dữ liệu sạch.
  - `src/Services/`: Xử lý logic nghiệp vụ độc lập hoặc gọi API ngoài.
  - `src/Ajax/`: Chỉ tiếp nhận AJAX request, kiểm tra nonce/quyền, gọi `Service`/`Model` và trả về `wp_send_json_success()` / `wp_send_json_error()`.
  - `src/Shortcodes/`: Đăng ký shortcode và gọi `Controller` hoặc render `view/` tương ứng.
  - `src/Bootstrap.php`: Nơi khởi tạo tập trung các class (Admin, Ajax, Shortcodes, Taxonomies, Metaboxes, Core).
- **Hàm global trong `inc/template-tags.php`:** Chỉ chứa các hàm hiển thị ngắn dùng trực tiếp trong template WordPress; luôn có prefix `dgw_` (VD: `dgw_posted_on()`).

## 2. Bảo mật WordPress (Bắt buộc)
- **Sanitize đầu vào:** Dùng `sanitize_text_field()`, `absint()`, `sanitize_email()`, `wp_unslash()` cho mọi dữ liệu từ `$_GET`, `$_POST`, `$_REQUEST`.
- **Escape đầu ra:** Trong `view/`, `templates/`, `page/`, luôn bọc dữ liệu bằng `esc_html()`, `esc_attr()`, `esc_url()`, `wp_kses_post()`.
- **SQL & Nonce:** Luôn dùng `$wpdb->prepare()` cho SQL thuần và `check_ajax_referer()` / `wp_verify_nonce()` cho mọi AJAX và Form.

## 3. Chuẩn SCSS -> `.min.css`
- Chỉ viết và chỉnh sửa trên file `.scss`, không sửa trực tiếp file `.min.css`.
- Đặt tên class theo chuẩn BEM (`dgw-card__title--active`) hoặc có prefix `dgw-` để tránh xung đột với plugin.
- Không lồng selector quá 3 cấp.
- Enqueue file `.min.css` trong `src/Core/` bằng `wp_enqueue_style()` kèm version chống cache (dùng `filemtime()` hoặc hằng số version của theme).

## 4. Chuẩn JavaScript -> `.min.js`
- Chỉ viết và chỉnh sửa trên file `.js` gốc, không sửa trực tiếp file `.min.js`.
- Viết theo chuẩn ES6+ (`const`, `let`, arrow function), ưu tiên Vanilla JS (chỉ dùng jQuery khi cần tương thích plugin WordPress).
- Truyền biến PHP sang JS (như `ajax_url`, `nonce`) qua `wp_localize_script()` hoặc `wp_add_inline_script()`.
- Enqueue file `.min.js` bằng `wp_enqueue_script()` với `in_footer = true` (hoặc `defer`).

## 5. Quy ước đặt tên
| Thành phần | Quy ước | Ví dụ |
| :--- | :--- | :--- |
| PHP Class / File trong `src/` | `PascalCase` | `HomeController.php`, `ProductModel.php` |
| PHP Method / Biến | `camelCase` | `getFeaturedPosts()`, `$productId` |
| Hàm trong `inc/template-tags.php` | `snake_case` + prefix `dgw_` | `dgw_get_breadcrumbs()` |
| WordPress Hook / Action / Filter | `snake_case` + prefix `dgw_` | `dgw_before_main_content` |
| File trong `view/`, `templates/`, `page/` | `kebab-case` | `product-list.php`, `page-about.php` |
| File `.scss` / `.js` | `kebab-case` | `header-menu.scss`, `ajax-filter.js` |

## 6. Quy tắc khi AI hỗ trợ viết code
- Luôn ghi rõ đường dẫn file ở dòng đầu tiên của mỗi khối code (VD: `// src/Controllers/PostController.php`).
- Viết comment giải thích rõ ràng cho các hàm và khối logic quan trọng.
- Không tự ý chạy lệnh build; chỉ viết mã nguồn gốc và nhắc người dùng build thủ công để sinh ra `.min.css` và `.min.js`.