<main class="container">
    <div class="main-news">
        <div class="featured-article">
            <h2><a href="/spain/news?news=6" style="color: inherit; text-decoration: none;"><?= $data['spain']['title'][6] ?></a></h2>
            <div class="meta"><?= $data['spain']['date'][6] ?></div>

            <a href="/spain/news?news=6" class="read-more">Читать полностью →</a>
        </div>

        <div class="news-sidebar">
            <h3>ПОСЛЕДНИЕ НОВОСТИ</h3>
            <div class="sidebar-news">
                <a href="/spain/news?news=7" style="color: #c00; text-decoration: none;">
                    <h4><?= $data['spain']['title'][7] ?></h4>

                </a>
            </div>
            <div class="sidebar-news">
                <a href="/spain/news?news=8" style="color: #c00; text-decoration: none;">
                    <h4><?= $data['spain']['title'][8] ?></h4>
     
                </a>
            </div>
            <div class="sidebar-news">
                <a href="/spain/news?news=9" style="color: #c00; text-decoration: none;">
                    <h4><?= $data['spain']['title'][9] ?></h4>
 
                </a>
            </div>
        </div>
    </div>

    <div class="news-grid">
        <?php for($i = 10; $i < count($data['spain']['title']) - 2; $i++): ?>
            <a href="/spain/news?news=<?= $i ?>" class="news-card">
                <h3><?= $data['spain']['title'][$i] ?></h3>
                <div class="meta"><?= $data['spain']['date'][$i] ?></div>

            </a>
        <?php endfor;?>
    </div>
</main>

