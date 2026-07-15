<main class="container">
        <div class="main-news">
            <div class="featured-article">
                <h2><?= $data['world']['title'][0] ?></h2>
                <div class="meta"><?= $data['world']['date'][0] ?></div>

                <a href="/world/news?news=0" class="read-more">Читать полностью →</a>
            </div>
            
            <div class="news-sidebar">
                <h3>СВЕЖИЕ НОВОСТИ</h3>
                <div class="sidebar-news">
                    <a href="/spain/news?news=0" style="color: #c00; text-decoration: none;">
                        <h4><?= $data['spain']['title'][0] ?></h4>

                    </a>
                </div>
                <div class="sidebar-news">
                    <a href="/italy/news?news=0" style="color: #c00; text-decoration: none;">
                        <h4><?= $data['italy']['title'][0] ?></h4>

                    </a>
                </div>
                <div class="sidebar-news">
                    <a href="/germany/news?news=0" style="color: #c00; text-decoration: none;">
                        <h4><?= $data['germany']['title'][0] ?></h4>
  
                    </a>
                </div>
            </div>
        </div>

        <div class="news-grid">
            <a href="/world/news?news=0" class="news-card">
                <h3><?= $data['world']['title'][0] ?></h3>
                <div class="meta"><?= $data['world']['date'][0] ?></div>
                
            </a>
            <a href="/england/news?news=2" class="news-card">
                <h3><?= $data['england']['title'][2] ?></h3>
                <div class="meta"><?= $data['england']['date'][2] ?></div>
   
            </a>
            <a href="/germany/news?news=0" class="news-card">
                <h3><?= $data['germany']['title'][0] ?></h3>
                <div class="meta"><?= $data['germany']['date'][0] ?></div>
                
            </a>
            <a href="/spain/news?news=1" class="news-card">
                <h3><?= $data['spain']['title'][1] ?></h3>
                <div class="meta"><?= $data['spain']['title'][1] ?></div>

            </a>
            <a href="/italy/news?news=1" class="news-card">
                <h3><?= $data['italy']['title'][1] ?></h3>
                <div class="meta"><?= $data['italy']['date'][1] ?></div>

            </a>
            <a href="/france/news?news=1" class="news-card">
                <h3><?= $data['france']['title'][1] ?></h3>
                <div class="meta"><?= $data['france']['date'][1] ?></div>

            </a>
        </div>
    </main>

    