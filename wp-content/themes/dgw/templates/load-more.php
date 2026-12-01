<?php
declare(strict_types=1);

/**
 * [2026-11-20] - @author: Kelvin - Component Infinite Scroll (#load-more + requestAnimationFrame 60fps) dùng chung cho 10 trang danh sách trong page/
 */

if (!defined('ABSPATH')) {
    exit;
}

$ajaxAction = isset($args['action']) ? (string) $args['action'] : 'load_more_posts';
$postType   = isset($args['post_type']) ? (string) $args['post_type'] : 'post';
$taxonomy   = isset($args['taxonomy']) ? (string) $args['taxonomy'] : '';
$termId     = isset($args['term_id']) ? (string) $args['term_id'] : '';
$loadCount  = (string) (get_option('more_load') ?: get_option('posts_per_page', 10));
?>
<div id="load-more">
    <svg class="load-more-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640" aria-hidden="true">
        <path d="M342.6 534.6C330.1 547.1 309.8 547.1 297.3 534.6L137.3 374.6C124.8 362.1 124.8 341.8 137.3 329.3C149.8 316.8 170.1 316.8 182.6 329.3L320 466.7L457.4 329.4C469.9 316.9 490.2 316.9 502.7 329.4C515.2 341.9 515.2 362.2 502.7 374.7L342.7 534.7zM502.6 182.6L342.6 342.6C330.1 355.1 309.8 355.1 297.3 342.6L137.3 182.6C124.8 170.1 124.8 149.8 137.3 137.3C149.8 124.8 170.1 124.8 182.6 137.3L320 274.7L457.4 137.4C469.9 124.9 490.2 124.9 502.7 137.4C515.2 149.9 515.2 170.2 502.7 182.7z" />
    </svg>
</div>

<script>
    /**
     * [01/12/2026] - Quản lý Infinite Scroll và khôi phục trạng thái danh sách + tọa độ scrollY qua sessionStorage
     * Mục đích: Khi người dùng xem chi tiết bài viết rồi quay lại trang danh sách (Back hoặc Breadcrumb),
     *           khôi phục tức thì danh sách bài đã tải bằng AJAX và giữ nguyên đúng tọa độ scrollY cũ.
     */
    (function($) {
        var STORAGE_PREFIX = 'dgw_list_state:';
        var STORAGE_KEY    = STORAGE_PREFIX + window.location.pathname + window.location.search;
        var STATE_TTL_MS   = 30 * 60 * 1000; // 30 phút

        /**
         * [01/12/2026] - Kiểm tra loại điều hướng hiện tại (reload, back_forward, navigate)
         */
        function getNavigationType() {
            if (window.performance && typeof window.performance.getEntriesByType === 'function') {
                var navEntries = window.performance.getEntriesByType('navigation');
                if (navEntries && navEntries.length > 0 && navEntries[0].type) {
                    return navEntries[0].type;
                }
            }
            if (window.performance && window.performance.navigation) {
                if (window.performance.navigation.type === 1) return 'reload';
                if (window.performance.navigation.type === 2) return 'back_forward';
            }
            return 'navigate';
        }

        /**
         * [01/12/2026] - Dọn các state danh sách cũ trong sessionStorage để tránh vượt giới hạn dung lượng (~5MB)
         */
        function clearOtherListStates() {
            try {
                for (var i = sessionStorage.length - 1; i >= 0; i--) {
                    var key = sessionStorage.key(i);
                    if (key && key.indexOf(STORAGE_PREFIX) === 0 && key !== STORAGE_KEY) {
                        sessionStorage.removeItem(key);
                    }
                }
            } catch (e) {
                // Bỏ qua khi trình duyệt chặn sessionStorage
            }
        }

        /**
         * [01/12/2026] - Xóa state của trang danh sách hiện tại khỏi sessionStorage
         */
        function removeCurrentListState() {
            try {
                sessionStorage.removeItem(STORAGE_KEY);
            } catch (e) {
                // Bỏ qua lỗi storage
            }
        }

        /**
         * [01/12/2026] - Lưu HTML danh sách hiện tại, trạng thái hasMore và tọa độ scrollY vào sessionStorage
         */
        function saveListState($dataList, hasMore) {
            if (!$dataList || $dataList.length === 0) return;

            var scrollY = window.scrollY || window.pageYOffset || document.documentElement.scrollTop || 0;
            var payload = {
                html: $dataList.html(),
                scrollY: scrollY,
                hasMore: Boolean(hasMore),
                savedAt: Date.now()
            };

            try {
                clearOtherListStates();
                sessionStorage.setItem(STORAGE_KEY, JSON.stringify(payload));
            } catch (e) {
                // Nếu vượt quota sessionStorage thì xóa sạch state cũ để tránh lưu dữ liệu lỗi
                removeCurrentListState();
            }
        }

        /**
         * [01/12/2026] - Đọc và xác thực state đã lưu (kiểm tra TTL và cấu trúc hợp lệ)
         */
        function readListState() {
            try {
                var raw = sessionStorage.getItem(STORAGE_KEY);
                if (!raw) return null;

                var state = JSON.parse(raw);
                if (!state || typeof state.html !== 'string' || typeof state.scrollY !== 'number') {
                    removeCurrentListState();
                    return null;
                }

                if (!state.savedAt || (Date.now() - state.savedAt) > STATE_TTL_MS) {
                    removeCurrentListState();
                    return null;
                }

                return state;
            } catch (e) {
                removeCurrentListState();
                return null;
            }
        }

        $(document).ready(function() {
            var isLoading   = false;
            var isRestoring = false;
            var hasMore     = true;
            var isTicking   = false;
            var $dataList   = $('.data-list');
            var $loadMore   = $('#load-more');

            $loadMore.hide();

            var ajaxAction = '<?php echo esc_js($ajaxAction); ?>';
            var post       = '<?php echo esc_js($postType); ?>';
            var cate       = '<?php echo esc_js($taxonomy); ?>';
            var cateID     = '<?php echo esc_js($termId); ?>';
            var count      = '<?php echo esc_js($loadCount); ?>';
            var ajaxUrl    = '<?php echo esc_url(admin_url('admin-ajax.php')); ?>';

            /**
             * [01/12/2026] - Khôi phục danh sách bài viết và tọa độ scrollY cũ khi quay lại từ trang chi tiết
             */
            function restoreListStateIfAvailable() {
                var navType = getNavigationType();
                if (navType === 'reload') {
                    removeCurrentListState();
                    return;
                }

                var state = readListState();
                if (!state || $dataList.length === 0) {
                    return;
                }

                isRestoring = true;
                if ('scrollRestoration' in window.history) {
                    window.history.scrollRestoration = 'manual';
                }

                $dataList.html(state.html);
                hasMore = Boolean(state.hasMore);
                removeCurrentListState();

                var targetY      = Math.max(0, state.scrollY);
                var userScrolled = false;

                function markUserScrolled() {
                    userScrolled = true;
                    window.removeEventListener('wheel', markUserScrolled);
                    window.removeEventListener('touchstart', markUserScrolled);
                    window.removeEventListener('keydown', markUserScrolled);
                }

                window.addEventListener('wheel', markUserScrolled, { passive: true });
                window.addEventListener('touchstart', markUserScrolled, { passive: true });
                window.addEventListener('keydown', markUserScrolled, { passive: true });

                // Cuộn ngay về tọa độ scrollY cũ sau khi DOM cập nhật
                window.requestAnimationFrame(function() {
                    window.scrollTo(0, targetY);
                    window.requestAnimationFrame(function() {
                        if (!userScrolled) {
                            window.scrollTo(0, targetY);
                        }
                        isRestoring = false;
                    });
                });

                // Điều chỉnh lại lần cuối sau khi tài nguyên/ảnh tải xong nếu người dùng chưa tự cuộn tay
                $(window).one('load', function() {
                    if (!userScrolled && Math.abs((window.scrollY || 0) - targetY) > 10) {
                        isRestoring = true;
                        window.scrollTo(0, targetY);
                        window.requestAnimationFrame(function() {
                            isRestoring = false;
                        });
                    }
                    markUserScrolled();
                });
            }

            // [01/12/2026] - Thực thi khôi phục trạng thái ngay khi DOM sẵn sàng
            restoreListStateIfAvailable();

            // [01/12/2026] - Nếu trình duyệt khôi phục từ bfcache (event.persisted), dọn state thừa và mở khóa trạng thái loading
            window.addEventListener('pageshow', function(event) {
                if (event.persisted) {
                    isLoading   = false;
                    isRestoring = false;
                    $loadMore.hide();
                    removeCurrentListState();
                }
            });

            // [01/12/2026] - Lưu trạng thái danh sách và tọa độ scrollY trước khi rời trang qua click vào bài viết
            $dataList.on('click', 'a, .item', function(event) {
                var $targetLink = $(event.target).closest('a');
                if ($targetLink.length > 0 && $targetLink.attr('target') === '_blank') {
                    return;
                }
                if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey || event.which === 2) {
                    return;
                }
                saveListState($dataList, hasMore);
            });

            /**
             * [2026-11-20] - Tải thêm bài viết qua AJAX khi cuộn gần cuối danh sách
             */
            function loadMoreItems() {
                if (isRestoring || isLoading || !hasMore) return;

                var $lastItem = $('.data-list > .item:last-child');
                if ($lastItem.length === 0) {
                    $lastItem = $('.data-list > div:last-child, .data-list > *:last-child');
                }
                if ($lastItem.length === 0) return;

                var scrollBottom   = $(window).scrollTop() + $(window).height();
                var lastItemBottom = $lastItem.offset().top + $lastItem.outerHeight();

                if (scrollBottom >= lastItemBottom - 50) {
                    isLoading  = true;
                    var lastID = $lastItem.attr('data-id');

                    $.ajax({
                        url: ajaxUrl,
                        type: 'post',
                        data: {
                            action: ajaxAction,
                            lastID: lastID,
                            post: post,
                            cate: cate,
                            cateID: cateID,
                            count: count
                        },
                        dataType: 'json',
                        beforeSend: function() {
                            var spinner = '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#888" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="animation: spin 1s linear infinite; display: inline-block;"><style>@keyframes spin { 100% { transform: rotate(360deg); } }</style><path d="M21 12a9 9 0 1 1-6.219-8.56"></path></svg>';
                            $loadMore.show().html('<p style="text-align:center; margin:10px 0;">' + spinner + '</p>');
                        },
                        success: function(data) {
                            if (data && data.status === 'done') {
                                $dataList.append(data.html);
                                isLoading = false;
                                $loadMore.hide();
                            } else if (data && data.status === 'empty') {
                                hasMore = false;
                                $loadMore.hide();
                            }
                        },
                        error: function(xhr) {
                            console.error(xhr.responseText);
                            isLoading = false;
                            $loadMore.hide();
                        }
                    });
                }
            }

            $(window).on('scroll', function() {
                if (!isTicking) {
                    window.requestAnimationFrame(function() {
                        loadMoreItems();
                        isTicking = false;
                    });
                    isTicking = true;
                }
            });
        });
    })(jQuery);
</script>
