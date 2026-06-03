<?php
declare(strict_types=1);

// ==============================================
// TsaoTai Helper Functions
// ==============================================

if (!function_exists('pull')) {
    /**
     * 发送HTTP/HTTPS请求
     * @param string $url           请求地址
     * @param string $method        请求方式 GET/POST/PUT/DELETE
     * @param mixed  $data          请求参数
     * @param array  $headers       请求头
     * @param int    $timeout       超时时间
     * @param bool   $followRedirect 跟随重定向
     * @return array 统一返回结果
     */
    function pull(
        string $url,
        string $method = 'GET',
        mixed $data = [],
        array $headers = [],
        int $timeout = 30,
        bool $followRedirect = true
    ): array {
        $formatData = static function (mixed $data): string {
            return is_array($data) ? http_build_query($data) : (string) $data;
        };

        $curl = curl_init();
        if (!$curl) {
            return ['code' => 500, 'error' => 'cURL初始化失败', 'http_code' => 0];
        }

        $method = strtoupper($method);
        switch ($method) {
            case 'GET':
                if (!empty($data)) {
                    $connector = str_contains($url, '?') ? '&' : '?';
                    $url .= $connector . http_build_query($data);
                }
                break;
            case 'POST':
                curl_setopt($curl, CURLOPT_POST, true);
                curl_setopt($curl, CURLOPT_POSTFIELDS, $formatData($data));
                break;
            case 'PUT':
            case 'DELETE':
                curl_setopt($curl, CURLOPT_CUSTOMREQUEST, $method);
                !empty($data) && curl_setopt($curl, CURLOPT_POSTFIELDS, $formatData($data));
                break;
            default:
                curl_close($curl);
                return ['code' => 405, 'error' => '不支持的请求方法', 'http_code' => 0];
        }

        $options = [
            CURLOPT_URL            => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => $timeout,
            CURLOPT_TIMEOUT        => $timeout,
            CURLOPT_FOLLOWLOCATION => $followRedirect,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => 0,
            CURLOPT_ENCODING       => '',
        ];

        !empty($headers) && $options[CURLOPT_HTTPHEADER] = $headers;
        curl_setopt_array($curl, $options);

        $response = curl_exec($curl);
        $errno    = curl_errno($curl);
        $error    = curl_error($curl);
        $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);

        if ($errno) {
            return ['code' => 500, 'error' => "请求失败：{$error}", 'http_code' => $httpCode];
        }

        $result = json_decode($response, true) ?: [];
        return empty($result) ? ['code' => $httpCode, 'data' => $response, 'http_code' => $httpCode] : ['code' => $httpCode, 'data' => $result, 'http_code' => $httpCode];
    }
}

if (!function_exists('push')) {
    /**
     * 接口统一响应
     * @param int    $code    业务状态码 0=成功
     * @param string $message 提示信息
     * @param mixed  $data    响应数据
     * @return \think\response\Json
     */
    function push(int $code = 0, string $message = '', mixed $data = []): \think\response\Json
    {
        static $codeMap = [
            0    => '操作成功',
            400  => '请求参数校验失败',
            401  => '未授权或登录已失效',
            403  => '权限不足，禁止访问',
            404  => '资源不存在',
            405  => '请求方式不允许',
            408  => '请求超时',
            409  => '数据冲突或重复提交',
            429  => '请求过于频繁，请稍后再试',
            500  => '服务器内部错误',
            502  => '网关错误',
            503  => '服务暂时不可用',
            1000 => '业务逻辑处理失败',
            1001 => '数据已存在，请勿重复添加',
            1002 => '业务操作执行失败',
            1003 => '查询的数据不存在',
        ];

        $msg = trim($message) ?: ($codeMap[$code] ?? '未知错误');

        $uuid = sprintf(
            '%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
            random_int(0, 0xffff), random_int(0, 0xffff),
            random_int(0, 0xffff),
            random_int(0, 0x0fff) | 0x4000,
            random_int(0, 0x3fff) | 0x8000,
            random_int(0, 0xffff), random_int(0, 0xffff), random_int(0, 0xffff)
        );

        return json([
            'success'    => $code === 0,
            'code'       => $code,
            'message'    => $msg,
            'data'       => $data,
            'timestamp'  => time(),
            'request_id' => $uuid,
            'version'    => '1.0.0'
        ]);
    }
}

if (!function_exists('uuid')) {
    /**
     * 生成 UUID v4
     * @return string
     */
    function uuid(): string
    {
        return sprintf(
            '%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
            random_int(0, 0xffff), random_int(0, 0xffff),
            random_int(0, 0xffff),
            random_int(0, 0x0fff) | 0x4000,
            random_int(0, 0x3fff) | 0x8000,
            random_int(0, 0xffff), random_int(0, 0xffff), random_int(0, 0xffff)
        );
    }
}