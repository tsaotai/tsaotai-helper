# TsaoTai Helper

通用辅助函数包。

[![Version](https://img.shields.io/badge/version-2026.1.1-blue.svg)](CHANGELOG.md)
[![License](https://img.shields.io/badge/license-Apache--2.0-green.svg)](LICENSE)

---

## 安装

```bash
composer require tsaotai/tsaotai-helper
```

---

## 函数列表

| 函数 | 说明 |
|------|------|
| `pull()` | HTTP 请求工具 |
| `push()` | 统一响应工具 |
| `uuid()` | 生成 UUID v4 |

---

## 使用示例

### pull - HTTP 请求

```php
// GET 请求
$result = pull('https://api.example.com/users', 'GET', ['page' => 1]);

// POST 请求
$result = pull('https://api.example.com/users', 'POST', [
    'name' => '张三',
    'email' => 'zhang@example.com'
]);

// 返回格式
// ['code' => 200, 'data' => [...], 'http_code' => 200]
```

### push - 统一响应

```php
// 成功响应
return push(0, '操作成功', $data);

// 失败响应
return push(404, '资源不存在');

// 返回格式
// {
//     "success": true,
//     "code": 0,
//     "message": "操作成功",
//     "data": [...],
//     "timestamp": 1685700000,
//     "request_id": "uuid-xxx",
//     "version": "1.0.0"
// }
```

### uuid - 生成 UUID

```php
$id = uuid();
// "a1b2c3d4-e5f6-7890-abcd-ef1234567890"
```

---

## 更新日志

查看 [CHANGELOG.md](CHANGELOG.md)

---

## 许可证

Apache-2.0 License