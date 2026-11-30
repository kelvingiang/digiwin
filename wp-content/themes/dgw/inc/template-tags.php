<?php
declare(strict_types=1);

/**
 * [18/11/2026] - Tập hợp các hàm wrapper global cho templates, controllers và views
 * [27/11/2026] - Dọn dẹp 5 hàm dead code, gỡ 8 wrapper chỉ bị gọi ngược từ src/ và chuẩn hóa type hint
 * Toàn bộ logic lõi nằm trong thư mục src/ (namespace DGW\) theo chuẩn PSR-4
 */

use DGW\Core\CommentHandler;
use DGW\Core\MemberDownload;
use DGW\Helpers\AuthFormHelper;
use DGW\Helpers\LanguageHelper;
use DGW\Helpers\MenuHelper;
use DGW\Helpers\PostViewHelper;
use DGW\Helpers\RequestHelper;

if (!defined('ABSPATH')) {
    exit;
}

// ===== MEMBER HELPERS =====
if (!function_exists('get_member_information')) {
    function get_member_information(string $session_key)
    {
        return MemberDownload::getMemberInformation($session_key);
    }
}

if (!function_exists('get_current_custom_user')) {
    function get_current_custom_user()
    {
        return MemberDownload::getCurrentCustomUser();
    }
}

// ===== COMMENTS =====
if (!function_exists('my_custom_comment')) {
    function my_custom_comment($comment, $args, $depth): void
    {
        CommentHandler::renderComment($comment, $args, $depth);
    }
}

// ===== LANGUAGE & TRANSLATION =====
if (!function_exists('dgw_get_supported_locales_map')) {
    function dgw_get_supported_locales_map(): array
    {
        return LanguageHelper::getSupportedLocalesMap();
    }
}

if (!function_exists('dgw_normalize_lang_code')) {
    function dgw_normalize_lang_code(string $raw_lang): ?string
    {
        return LanguageHelper::normalizeLangCode($raw_lang);
    }
}

if (!function_exists('dgw_detect_paired_page_slug')) {
    function dgw_detect_paired_page_slug(): ?string
    {
        return LanguageHelper::detectPairedPageSlug();
    }
}

if (!function_exists('dgw_get_paired_page_urls')) {
    function dgw_get_paired_page_urls(string $page_slug): array
    {
        return LanguageHelper::getPairedPageUrls($page_slug);
    }
}

if (!function_exists('dgw_detect_current_category_slug')) {
    function dgw_detect_current_category_slug(): ?string
    {
        return LanguageHelper::detectCurrentCategorySlug();
    }
}

if (!function_exists('dgw_get_translated_term')) {
    function dgw_get_translated_term($term, string $target_lang, string $taxonomy = 'solutions_category'): ?WP_Term
    {
        return LanguageHelper::getTranslatedTerm($term, $target_lang, $taxonomy);
    }
}

if (!function_exists('dgw_get_lang')) {
    // [27/11/2026] - Bổ sung return type string chuẩn hóa strict_types
    function dgw_get_lang(): string
    {
        return LanguageHelper::getLang();
    }
}

// ===== REQUEST & ADMIN HELPERS =====
if (!function_exists('getParams')) {
    function getParams($name = null, $default = '')
    {
        return RequestHelper::getParams($name, $default);
    }
}

if (!function_exists('isPost')) {
    // [27/11/2026] - Bổ sung return type bool chuẩn hóa strict_types
    function isPost(): bool
    {
        return RequestHelper::isPost();
    }
}

if (!function_exists('toBack')) {
    // [27/11/2026] - Bổ sung giá trị mặc định và ép kiểu int an toàn
    function toBack($num = 1): void
    {
        RequestHelper::toBack((int) $num);
    }
}

// ===== MENU & OPTION LISTS =====
if (!function_exists('dgw_render_auth_form_full')) {
    // [2026-11-19] - @author: Kelvin - Wrapper tương thích ngược cho AuthFormHelper::renderFull()
    function dgw_render_auth_form_full(string $prefix = 'reg-', string $button_text = '', $data = null): void
    {
        AuthFormHelper::renderFull($prefix, $button_text, $data);
    }
}

if (!function_exists('menu_main_list')) {
    // [2026-11-19] - @author: Kelvin - Wrapper tương thích ngược cho MenuHelper::mainList()
    function menu_main_list(): array
    {
        return MenuHelper::mainList();
    }
}

if (!function_exists('member_position_list')) {
    function member_position_list(): array
    {
        return MenuHelper::memberPositions();
    }
}

if (!function_exists('department_list')) {
    function department_list(): array
    {
        return MenuHelper::departments();
    }
}

if (!function_exists('industry_sector_list')) {
    function industry_sector_list(): array
    {
        return MenuHelper::industrySectors();
    }
}

// ===== CUSTOM POST & NAVIGATION VIEW HELPERS =====
if (!function_exists('getCustomsPost')) {
    function getCustomsPost(string $postType, $postCount): void
    {
        PostViewHelper::renderPosts($postType, (int) $postCount);
    }
}

if (!function_exists('getCustomsPostByCate')) {
    function getCustomsPostByCate(string $postType, $cate, $postCount, string $taxonomy): void
    {
        PostViewHelper::renderPostsByCate($postType, $cate, (int) $postCount, $taxonomy);
    }
}

if (!function_exists('getCustomPostAtHome')) {
    function getCustomPostAtHome(string $postType, $postCount): WP_Query
    {
        return PostViewHelper::getAtHome($postType, (int) $postCount);
    }
}

if (!function_exists('getCustomPostAtSideCate')) {
    function getCustomPostAtSideCate(string $postType, $postCount, string $taxonomy, $cate): WP_Query
    {
        return PostViewHelper::getAtSideCate($postType, (int) $postCount, $taxonomy, $cate);
    }
}

if (!function_exists('getCustomPostAtSide')) {
    function getCustomPostAtSide(string $postType, $postCount): WP_Query
    {
        return PostViewHelper::getAtSide($postType, (int) $postCount);
    }
}

if (!function_exists('getCustomPostShowSidebar')) {
    function getCustomPostShowSidebar(string $postType): WP_Query
    {
        return PostViewHelper::getShowSidebar($postType);
    }
}

if (!function_exists('getPostCategory')) {
    function getPostCategory(string $cate, $postCount): WP_Query
    {
        return PostViewHelper::getPostCategory($cate, (int) $postCount);
    }
}

if (!function_exists('pageImg')) {
    function pageImg($id): void
    {
        PostViewHelper::renderPageImage((int) $id);
    }
}

if (!function_exists('menuSub')) {
    function menuSub(string $cate, string $page): void
    {
        PostViewHelper::renderMenuSub($cate, $page);
    }
}

if (!function_exists('dgw_breadcrumb')) {
    // [2026-11-27] - @author: Kelvin - Wrapper tương thích cho PostViewHelper::renderBreadcrumb() trên các trang single
    function dgw_breadcrumb(?string $page_slug = null, ?string $taxonomy = null): void
    {
        PostViewHelper::renderBreadcrumb($page_slug, $taxonomy);
    }
}
