
<?php
require_once 'config/config.php';

// Fungsi untuk mengamankan teks yang ditampilkan
function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

// Mengambil input pencarian dan kategori
$keyword = trim($_GET['q'] ?? '');
$category = $_GET['category'] ?? 'technology';

// Daftar kategori yang diperbolehkan
$categories = [
    'general' => 'Umum',
    'business' => 'Bisnis',
    'entertainment' => 'Hiburan',
    'health' => 'Kesehatan',
    'science' => 'Sains',
    'sports' => 'Olahraga',
    'technology' => 'Teknologi'
];

// Validasi kategori
if (!array_key_exists($category, $categories)) {
    $category = 'technology';
}

// Menyiapkan parameter API
$params = [
    'country' => 'us',
    'category' => $category,
    'pageSize' => 20
];

if ($keyword !== '') {
    $params['q'] = $keyword;
}

// Membuat URL API
$url = 'https://newsapi.org/v2/top-headlines?' .
       http_build_query($params);

// Mengirim request ke NewsAPI
$result = http_request_get($url);

// Menyiapkan data awal
$articles = [];
$errorMessage = '';
$apiStatus = 'Tidak diketahui';
$httpCode = $result['http_code'] ?? 0;

// Memeriksa hasil request
if (!empty($result['curl_error'])) {
    $errorMessage = 'Koneksi API gagal: ' . $result['curl_error'];
    $apiStatus = 'Koneksi gagal';
} elseif ($httpCode < 200 || $httpCode >= 300) {
    $responseData = json_decode($result['body'] ?? '', true);

    $errorMessage = $responseData['message']
        ?? 'Terjadi kesalahan saat mengambil data berita.';

    $apiStatus = 'Gagal';
} else {
    $responseData = json_decode($result['body'] ?? '', true);

    if (json_last_error() !== JSON_ERROR_NONE) {
        $errorMessage = 'Respons API tidak dapat dibaca.';
        $apiStatus = 'Format respons tidak valid';
    } elseif (isset($responseData['articles'])) {
        $articles = $responseData['articles'];
        $apiStatus = 'Berhasil';
    } else {
        $errorMessage = 'Data berita tidak ditemukan.';
        $apiStatus = 'Data tidak tersedia';
    }
}

// Format tanggal
function formatDate($date)
{
    if (empty($date)) {
        return '-';
    }

    return date('d M Y, H:i', strtotime($date));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Aan-NewsPortal - Berita Terkini</title>

    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<!-- NAVBAR -->
<header class="navbar">
    <div class="container navbar-content">

        <a href="index.php" class="logo">
            <span class="logo-icon">A</span>
            <span>A-News<span class="logo-highlight">Portal</span></span>
        </a>

        <nav class="navigation">
            <a href="index.php">Beranda</a>
            <a href="#berita">Berita</a>
            <a href="#status-api">Status API</a>
        </nav>

    </div>
</header>

<!-- HERO SECTION -->
<section class="hero">
    <div class="container hero-content">

        <div class="hero-label">
            <span class="status-dot"></span>
            INFORMASI BERITA TERKINI
        </div>

        <h1>
            Temukan Berita<br>
            <span>Terbaru Hari Ini.</span>
        </h1>

        <p>
            Dapatkan informasi dan berita terbaru dari berbagai kategori
            melalui integrasi REST API menggunakan PHP cURL.
        </p>

        <!-- FORM PENCARIAN -->
        <form action="index.php" method="GET" class="search-form">

            <div class="search-input">
                <span class="search-icon">⌕</span>

                <input
                    type="text"
                    name="q"
                    placeholder="Cari berita yang ingin kamu baca..."
                    value="<?= e($keyword) ?>"
                >
            </div>

            <select name="category">
                <?php foreach ($categories as $key => $name): ?>
                    <option
                        value="<?= e($key) ?>"
                        <?= $category === $key ? 'selected' : '' ?>
                    >
                        <?= e($name) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <button type="submit">Cari Berita</button>

        </form>

    </div>
</section>

<!-- KONTEN BERITA -->
<main class="container main-content" id="berita">

    <div class="section-heading">

        <div>
            <span class="section-label">NEWS UPDATE</span>

            <h2>Berita Pilihan</h2>

            <p>
                Menampilkan berita kategori
                <strong><?= e($categories[$category]) ?></strong>
                <?= $keyword !== '' ? 'dengan kata kunci "' . e($keyword) . '"' : '' ?>.
            </p>
        </div>

        <div class="article-count">
            <?= count($articles) ?> Berita ditemukan
        </div>

    </div>

    <!-- FILTER KATEGORI -->
    <div class="category-list">

        <?php foreach ($categories as $key => $name): ?>

            <a
                href="index.php?category=<?= e($key) ?>"
                class="category-item <?= $category === $key ? 'active' : '' ?>"
            >
                <?= e($name) ?>
            </a>

        <?php endforeach; ?>

    </div>

    <!-- PESAN ERROR -->
    <?php if ($errorMessage !== ''): ?>

        <div class="error-message">
            <strong>Terjadi Kesalahan</strong>
            <p><?= e($errorMessage) ?></p>
        </div>

    <?php endif; ?>

    <!-- DAFTAR BERITA -->
    <?php if (!empty($articles)): ?>

        <div class="news-grid">

            <?php foreach ($articles as $article): ?>

                <?php
                $image = $article['urlToImage'] ?? '';
                $title = $article['title'] ?? 'Judul tidak tersedia';
                $description = $article['description']
                    ?? 'Tidak ada deskripsi berita.';
                $source = $article['source']['name'] ?? 'Sumber tidak diketahui';
                $published = $article['publishedAt'] ?? '';
                $newsUrl = $article['url'] ?? '#';
                ?>

                <article class="news-card">

                    <div class="news-image">

                        <?php if (!empty($image)): ?>

                            <img
                                src="<?= e($image) ?>"
                                alt="<?= e($title) ?>"
                                loading="lazy"
                            >

                        <?php else: ?>

                            <div class="image-placeholder">
                                NEWS
                            </div>

                        <?php endif; ?>

                    </div>

                    <div class="news-content">

                        <div class="news-meta">
                            <span class="news-source">
                                <?= e($source) ?>
                            </span>

                            <span class="news-date">
                                <?= e(formatDate($published)) ?>
                            </span>
                        </div>

                        <h3><?= e($title) ?></h3>

                        <p><?= e($description) ?></p>

                        <a
                            href="<?= e($newsUrl) ?>"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="read-more"
                        >
                            Baca Selengkapnya →
                        </a>

                    </div>

                </article>

            <?php endforeach; ?>

        </div>

    <?php elseif ($errorMessage === ''): ?>

        <div class="empty-state">
            <h3>Berita Belum Tersedia</h3>
            <p>Silakan coba kategori atau kata kunci lainnya.</p>
        </div>

    <?php endif; ?>

    <!-- STATUS API -->
    <section class="api-status" id="status-api">

        <div class="api-heading">
            <div>
                <span class="section-label">SYSTEM INFORMATION</span>
                <h2>Status REST API</h2>
            </div>

            <span class="api-indicator <?= $apiStatus === 'Berhasil' ? 'online' : 'offline' ?>">
                <?= e($apiStatus) ?>
            </span>
        </div>

        <div class="api-information">

            <div class="api-item">
                <span>HTTP Status</span>
                <strong><?= e($httpCode ?: 'Tidak tersedia') ?></strong>
            </div>

            <div class="api-item">
                <span>API Status</span>
                <strong><?= e($apiStatus) ?></strong>
            </div>

            <div class="api-item">
                <span>Jumlah Berita</span>
                <strong><?= count($articles) ?></strong>
            </div>

            <div class="api-item">
                <span>Request Method</span>
                <strong>GET</strong>
            </div>

        </div>

        <div class="api-footer">
            Data diperoleh melalui NewsAPI.org menggunakan PHP cURL.
        </div>

    </section>

</main>

<!-- FOOTER -->
<footer class="footer">
    <div class="container">
        <p>
            © <?= date('Y') ?> NewsPortal.
            Developed using PHP, cURL, and NewsAPI.
        </p>
    </div>
</footer>

</body>
</html>
