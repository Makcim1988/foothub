<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= $data['title'] ?>">
    <meta name="google-site-verification" content="Vex4LT6wZ2WxZfu7spjRFr25GmVAoB3fNzCyxh-KZzU" />
	<link rel="icon" type="image/png" href="/Public/images/favicon.png">
    <title><?= $data['title'] ?></title>
    <style>
        <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            background: #f5f7fa;
            color: #1e293b;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            line-height: 1.6;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        a {
            color: #2563eb;
            text-decoration: underline;
            text-decoration-color: #2563eb;
            text-underline-offset: 2px;
        }
        a:hover {
            color: #1d4ed8;
        }
        /* Header */
        header {
            background: #ffffff;
            color: #1e293b;
            padding: 1rem 0;
            border-bottom: 3px solid #2563eb;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .header-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }
        .logo {
            font-size: 2rem;
            font-weight: 800;
            color: #1e293b;
        }
        .logo span {
            color: #2563eb;
            background: #e0e7ff;
            padding: 0.2rem 0.8rem;
            border-radius: 30px;
            font-size: 1rem;
            margin-left: 8px;
        }
        .date {
            color: #64748b;
            font-size: 0.9rem;
        }
        nav {
            border-top: 1px solid #e2e8f0;
            padding-top: 1rem;
        }
        nav a {
            color: #475569;
            text-decoration: none;
            margin-right: 2rem;
            font-weight: 600;
            font-size: 0.95rem;
            border-bottom: 2px solid transparent;
            padding-bottom: 4px;
        }
        nav a:hover {
            color: #2563eb;
            border-bottom-color: #2563eb;
            text-decoration: none;
        }
        /* Live bar */
        .live-bar {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 40px;
            padding: 0.5rem 1.5rem;
            margin: 1.5rem 0 2rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.02);
        }
        .live-bar .container {
            display: flex;
            align-items: center;
            gap: 2rem;
        }
        .live-label {
            background: #2563eb;
            color: white;
            padding: 0.2rem 1rem;
            font-weight: 700;
            border-radius: 30px;
            font-size: 0.8rem;
            text-transform: uppercase;
        }
        .live-matches {
            display: flex;
            gap: 2rem;
            flex-wrap: wrap;
        }
        .live-match {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            font-size: 0.95rem;
            color: #1e293b;
        }
        .live-score {
            font-weight: 700;
            background: #e0e7ff;
            padding: 0.2rem 0.8rem;
            border-radius: 30px;
            color: #2563eb;
        }
        /* Main News */
        .main-news {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 2rem;
            margin: 2rem 0;
        }
        .featured-article {
            background: #ffffff;
            padding: 2rem;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 12px rgba(0,0,0,0.02);
        }
        .featured-article h2 {
            font-size: 2rem;
            margin-bottom: 1rem;
            color: #0f172a;
            font-weight: 700;
            line-height: 1.3;
        }
        .featured-article .meta {
            color: #64748b;
            font-size: 0.9rem;
            margin-bottom: 1.5rem;
            display: flex;
            gap: 1rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #e2e8f0;
        }
        .featured-article p {
            font-size: 1.1rem;
            margin-bottom: 1.5rem;
            color: #334155;
        }
        .read-more {
            color: #2563eb;
            text-decoration: underline;
            font-weight: 600;
            display: inline-block;
        }
        .news-sidebar h3 {
            background: #f1f5f9;
            color: #0f172a;
            padding: 0.8rem 1.5rem;
            margin-bottom: 1.5rem;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 700;
            border-left: 4px solid #2563eb;
        }
        .sidebar-news {
            margin-bottom: 1.5rem;
            padding: 1.2rem;
            background: #ffffff;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
        }
        .sidebar-news h4 {
            color: #0f172a;
            margin-bottom: 0.5rem;
            font-size: 1.1rem;
        }
        .sidebar-news p {
            color: #475569;
            font-size: 0.95rem;
            margin-bottom: 0.5rem;
        }
        .sidebar-news a {
            color: #2563eb;
            text-decoration: underline;
            font-size: 0.9rem;
            font-weight: 500;
        }
        /* League Table */
        .league-table {
            background: #ffffff;
            padding: 1.5rem;
            margin-top: 2rem;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
        }
        .league-table h4 {
            color: #0f172a;
            margin-bottom: 1rem;
            font-size: 1.2rem;
            font-weight: 700;
        }
        .table-row {
            display: grid;
            grid-template-columns: 30px 1fr 40px;
            padding: 0.7rem 0;
            border-bottom: 1px solid #e2e8f0;
        }
        .table-row:last-child {
            border-bottom: none;
        }
        .table-row.header {
            color: #64748b;
            font-weight: 600;
            font-size: 0.9rem;
        }
        .table-row span:first-child {
            font-weight: 600;
            color: #2563eb;
        }
        .table-row span:last-child {
            font-weight: 700;
        }
        /* News Grid */
        .news-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.5rem;
            margin: 2rem 0;
        }
        .news-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            padding: 1.5rem;
            border-radius: 12px;
            transition: 0.2s;
            text-decoration: none;
        }
        .news-card:hover {
            border-color: #2563eb;
            box-shadow: 0 4px 16px rgba(37,99,235,0.1);
        }
        .news-card .league-badge {
            color: #2563eb;
            font-weight: 700;
            font-size: 0.75rem;
            text-transform: uppercase;
            margin-bottom: 0.8rem;
            letter-spacing: 1px;
        }
        .news-card h3 {
            color: #0f172a;
            margin-bottom: 0.8rem;
            font-size: 1.2rem;
            font-weight: 600;
        }
        .news-card .meta {
            color: #64748b;
            font-size: 0.8rem;
            margin-bottom: 1rem;
        }
        .news-card p {
            color: #475569;
            font-size: 0.95rem;
            margin-bottom: 1rem;
        }
        .news-card a {
            color: #2563eb;
            text-decoration: underline;
            font-size: 0.9rem;
            font-weight: 500;
        }
        /* Footer */
        footer {
            background: #ffffff;
            color: #475569;
            padding: 2rem 0;
            margin-top: 3rem;
            border-top: 1px solid #e2e8f0;
        }
        .footer-content {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 2rem;
        }
        .footer-section h4 {
            color: #0f172a;
            margin-bottom: 1rem;
            font-size: 1.1rem;
        }
        .footer-section a {
            color: #64748b;
            text-decoration: underline;
            text-decoration-color: #94a3b8;
            display: block;
            margin-bottom: 0.5rem;
            font-size: 0.95rem;
        }
        .footer-section a:hover {
            color: #2563eb;
            text-decoration-color: #2563eb;
        }
        .copyright {
            text-align: center;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid #e2e8f0;
            color: #94a3b8;
        }
        @media (max-width: 900px) {
            .main-news {
                grid-template-columns: 1fr;
            }
            .news-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        @media (max-width: 600px) {
            .news-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <div class="header-top">
                <a href="/" style="text-decoration: none">
                    <div class="logo">FOOTHUB</div>
                </a>
                <div class="date"><?= $day ?>, <?= $date ?></div>
            </div>
            <nav>
                <a href="/world">В Мире</a>
                <a href="/england">Англия</a>
                <a href="/germany">Германия</a>
                <a href="/spain">Испания</a>
                <a href="/italy">Италия</a>
                <a href="/france">Франция</a>
            </nav>
        </div>
    </header>