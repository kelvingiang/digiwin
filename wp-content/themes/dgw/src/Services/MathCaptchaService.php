<?php
declare(strict_types=1);

namespace DGW\Services;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * [2026-11-26] - @author: Kelvin - Dịch vụ Captcha toán học stateless (HMAC token) thay thế PHP Session để tương thích 100% LiteSpeed Page Cache & BFCache
 */
class MathCaptchaService
{
    /**
     * Thời hạn mặc định của token (7 ngày) để tương thích với thời gian lưu trang trên LiteSpeed Cache
     */
    private const DEFAULT_TTL = 7 * DAY_IN_SECONDS;

    /**
     * [2026-11-26] - @author: Kelvin - Sinh câu hỏi toán học và token ký HMAC-SHA256 không sử dụng $_SESSION
     *
     * @return array{question: string, token: string}
     */
    public static function generate(int $ttl = self::DEFAULT_TTL): array
    {
        $a        = wp_rand(1, 10);
        $b        = wp_rand(1, 10);
        $op       = '+';
        $answer   = $a + $b;
        $question = sprintf('%d %s %d', $a, $op, $b);

        $payload = wp_json_encode([
            'ans' => $answer,
            'exp' => time() + max(300, $ttl),
            'rnd' => wp_generate_password(8, false, false),
        ]);

        $encodedPayload = self::base64UrlEncode((string) $payload);
        $signature      = self::sign($encodedPayload);

        return [
            'question' => $question,
            'token'    => $encodedPayload . '.' . $signature,
        ];
    }

    /**
     * [2026-11-26] - @author: Kelvin - Xác thực kết quả captcha từ token HMAC và đáp án người dùng nhập
     */
    public static function verify(string $token, string $rawAnswer): bool
    {
        $token     = trim($token);
        $rawAnswer = trim($rawAnswer);

        if ($token === '' || $rawAnswer === '' || !is_numeric($rawAnswer)) {
            return false;
        }

        $parts = explode('.', $token, 2);
        if (count($parts) !== 2) {
            return false;
        }

        [$encodedPayload, $providedSig] = $parts;
        if ($encodedPayload === '' || $providedSig === '') {
            return false;
        }

        $expectedSig = self::sign($encodedPayload);
        if (!hash_equals($expectedSig, $providedSig)) {
            return false;
        }

        $decodedJson = self::base64UrlDecode($encodedPayload);
        if ($decodedJson === false) {
            return false;
        }

        $data = json_decode($decodedJson, true);
        if (!is_array($data) || !isset($data['ans'], $data['exp'])) {
            return false;
        }

        if (time() > (int) $data['exp']) {
            return false;
        }

        return (int) $rawAnswer === (int) $data['ans'];
    }

    /**
     * [2026-11-26] - @author: Kelvin - Tạo chữ ký HMAC-SHA256 bằng WordPress salt
     */
    private static function sign(string $encodedPayload): string
    {
        $secret = function_exists('wp_salt') ? wp_salt('nonce') : AUTH_SALT;
        return hash_hmac('sha256', $encodedPayload, $secret);
    }

    /**
     * [2026-11-26] - @author: Kelvin - Mã hóa Base64URL an toàn cho input HTML và AJAX
     */
    private static function base64UrlEncode(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    /**
     * [2026-11-26] - @author: Kelvin - Giải mã Base64URL
     *
     * @return string|false
     */
    private static function base64UrlDecode(string $data)
    {
        $padded = strtr($data, '-_', '+/');
        $mod    = strlen($padded) % 4;
        if ($mod > 0) {
            $padded .= str_repeat('=', 4 - $mod);
        }
        return base64_decode($padded, true);
    }
}
