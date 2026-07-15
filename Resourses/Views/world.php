<main class="container">
    <div class="main-news">
        <div class="featured-article">
            <h2><a href="/world/news?news=0" style="color: inherit; text-decoration: none;"><?= $data['world']['title'][0] ?></a></h2>
            <div class="meta"><?= $data['world']['date'][0] ?></div>

            <a href="/world/news?news=0" class="read-more">Читать полностью →</a>
        </div>

        <div class="news-sidebar">
            <h3>ПОСЛЕДНИЕ НОВОСТИ</h3>
            <div class="sidebar-news">
                <a href="/world/news?news=1" style="color: #c00; text-decoration: none;">
                    <h4><?= $data['world']['title'][1] ?></h4>

                </a>
            </div>
            <div class="sidebar-news">
                <a href="/world/news?news=2" style="color: #c00; text-decoration: none;">
                    <h4><?= $data['world']['title'][2] ?></h4>

                </a>
            </div>
            <div class="sidebar-news">
                <a href="/world/news?news=3" style="color: #c00; text-decoration: none;">
                    <h4><?= $data['world']['title'][3] ?></h4>
 
                </a>
            </div>
        </div>
    </div>

    <div class="news-grid">
        <?php for($i = 4; $i < count($data['world']['title']); $i++): ?>
            <a href="/world/news?news=<?= $i ?>" class="news-card">
                <h3><?= $data['world']['title'][$i] ?></h3>
                <div class="meta"><?= $data['world']['date'][$i] ?></div>

            </a>
        <?php endfor;?>
    </div>
</main>

