<main class="container">
    <div class="main-news">
        <div class="featured-article">

            <h1 style="font-size: 2.5rem; margin-bottom: 1.5rem; color: #1a1a1a;"><?= $data['title'] ?></h1>
            <div class="meta" style="margin-bottom: 2rem;"><?= $data['category']['date'][$_GET['news']] ?></div>

            <?php foreach ($data['news'] as $paragraph) : ?>
                <p style="font-size: 1.2rem; margin-bottom: 1.5rem;"><?= preg_replace('/<script[^>]*>[\s\S]*?<\/script>/i', '', strip_tags(preg_replace('/<center>[\s\S]*?Getty Images[\s\S]*?<\/center>/i', '', $paragraph), '<h1><b><br><p><script><center>')) ?></p>
            <?php endforeach; ?>

            <div style="border-top: 2px solid #ddd; padding-top: 1.5rem; margin-top: 2rem;">
                <a href="<?= $data['part'] ?>" class="read-more" style="margin-right: 1rem;">← Назад к разделу</a>
            </div>
        </div>

        <div class="news-sidebar">
            <h3>ЧИТАЙТЕ ТАКЖЕ</h3>
            <div class="sidebar-news">
                <?php $count = mt_rand(0, count($data['category']['title']) - 1); ?>
                <a href="<?= $data['part'] ?>/news?news=<?= $count ?>" style="color: #c00; text-decoration: none;">
                    <h4><?= $data['category']['title'][$count] ?></h4>
                    
                </a>
            </div>
            <?php $count2 = mt_rand(0, count($data['category']['title']) - 1); ?>
            <div class="sidebar-news">
                <a href="<?= $data['part'] ?>/news?news=<?= $count2 ?>" style="color: #c00; text-decoration: none;">
                    <h4><?= $data['category']['title'][$count2] ?></h4>
                    
                </a>
            </div>
            <div class="sidebar-news">
                <?php $count3 = mt_rand(0, count($data['category']['title']) - 1); ?>
                <a href="<?= $data['part'] ?>/news?news=<?= $count3 ?>" style="color: #c00; text-decoration: none;">
                    <h4><?= $data['category']['title'][$count3] ?></h4>
                    
                </a>
            </div>
        </div>
    </div>
</main>