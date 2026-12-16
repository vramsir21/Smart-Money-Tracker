<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars((string)($title ?? 'Kesalahan'), ENT_QUOTES, 'UTF-8') ?> - Smart Money Tracker</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background-color: #f8fafc;
            min-height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .error-container {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            padding: 60px 40px;
            text-align: center;
            max-width: 500px;
            width: 100%;
        }

        .error-icon {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: <?= $color ?? '#e65100' ?>15;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 30px;
        }

        .error-icon i {
            font-size: 48px;
            color: <?= $color ?? '#e65100' ?>;
        }

        .error-title {
            font-size: 1.75rem;
            font-weight: 700;
            color: #333;
            margin-bottom: 16px;
        }

        .error-message {
            font-size: 1rem;
            color: #666;
            line-height: 1.7;
            margin-bottom: 30px;
        }

        .error-actions {
            display: flex;
            gap: 12px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 24px;
            border-radius: 8px;
            font-size: 0.95rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s ease;
            cursor: pointer;
            border: none;
        }

        .btn-primary {
            background: var(--primary, #2e7d32);
            color: #fff;
        }

        .btn-primary:hover {
            background: var(--primary-dark, #1b5e20);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(46, 125, 50, 0.3);
        }

        .btn-secondary {
            background: #f5f5f5;
            color: #333;
        }

        .btn-secondary:hover {
            background: #e0e0e0;
        }

        .error-code {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #eee;
            font-size: 0.85rem;
            color: #999;
        }

        .error-code span {
            background: #f5f5f5;
            padding: 4px 12px;
            border-radius: 4px;
            font-family: monospace;
        }

        /* Responsive */
        @media (max-width: 480px) {
            .error-container {
                padding: 40px 24px;
            }

            .error-icon {
                width: 80px;
                height: 80px;
            }

            .error-icon i {
                font-size: 36px;
            }

            .error-title {
                font-size: 1.5rem;
            }

            .error-actions {
                flex-direction: column;
            }

            .btn {
                width: 100%;
                justify-content: center;
            }
        }

        /* Animation */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .error-container {
            animation: fadeInUp 0.5s ease;
        }
    </style>
</head>
<body>
    <div class="error-container">
        <div class="error-icon">
            <i class="fas <?= $icon ?? 'fa-exclamation-triangle' ?>"></i>
        </div>

        <h1 class="error-title"><?= htmlspecialchars($title ?? 'Terjadi Kesalahan') ?></h1>

        <p class="error-message">
            <?= htmlspecialchars($friendly_message ?? 'Saat ini sistem sedang mengalami kendala. Silakan coba beberapa saat lagi.') ?>
        </p>

        <div class="error-actions">
            <a href="javascript:history.back()" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
            <a href="<?= defined('APP_BASE_URL') ? APP_BASE_URL : '/' ?>" class="btn btn-primary">
                <i class="fas fa-home"></i> Ke Beranda
            </a>
        </div>

        <div class="error-code">
            Reference: <span><?= date('YmdHis') ?></span>
        </div>
    </div>
</body>
</html>