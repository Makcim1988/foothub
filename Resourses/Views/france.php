<main class="container">
    <div class="main-news">
        <div class="featured-article">
            <h2><a href="/france/news?news=6" style="color: inherit; text-decoration: none;"><?= $data['france']['title'][6] ?></a></h2>
            <div class="meta"><?= $data['france']['date'][6] ?></div>

            <a href="/france/news?news=0" class="read-more">Читать полностью →</a>
        </div>

        <div class="news-sidebar">
            <h3>ПОСЛЕДНИЕ НОВОСТИ</h3>
            <div class="sidebar-news">
                <a href="/france/news?news=7" style="color: #c00; text-decoration: none;">
                    <h4><?= $data['france']['title'][7] ?></h4>

                </a>
            </div>
            <?php if (isset($data['france']['title'][8])): ?>
            <div class="sidebar-news">
                <a href="/france/news?news=8" style="color: #c00; text-decoration: none;">
                    <h4><?= $data['france']['title'][8] ?></h4>

                </a>
            </div>
            <?php endif; ?>
            <?php if (isset($data['france']['title'][9])): ?>
            <div class="sidebar-news">
                <a href="/france/news?news=9" style="color: #c00; text-decoration: none;">
                    <h4><?= $data['france']['title'][9] ?></h4>
                </a>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="news-grid">
        <?php for($i = 10; $i < count($data['france']['title']) - 2; $i++): ?>
            <a href="/france/news?news=<?= $i ?>" class="news-card">
                <h3><?= $data['france']['title'][$i] ?></h3>
                <div class="meta"><?= $data['france']['date'][$i] ?></div>

            </a>
        <?php endfor;?>
    </div>
</main>

