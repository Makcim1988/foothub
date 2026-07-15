<?php
require_once './vendor/autoload.php';
use DiDom\Document;

sleep(3);

/*$todayHoroscopeUrl = 'https://74.ru/horoscope';

$todayDocument = new Document($todayHoroscopeUrl, true);

$todayHoroscopes = $todayDocument->find('article.IGRa5');

$todayHoroscopesData = [];

foreach ($todayHoroscopes as $horoscope) {
    $title = $horoscope->first('h3');
    $date = $horoscope->first('p.vpvdP');
    $content = $horoscope->first('div.BDPZt');

    $todayHoroscopesData['title'][] = $title->text();
    $todayHoroscopesData['date'][] = $date->text();
    $todayHoroscopesData['content'][] = $content->text();
}

echo '<pre>';
print_r($todayHoroscopesData);
echo '</pre>';*/

function createNewsFile($url, $filename) {
    $footballUrl = $url;
    //$footballDocument = new Document($footballUrl, true);
    //echo $footballDocument->html();

    $agents = [
        "Mozilla/5.0 (Windows NT 10.0; Win64; x64)",
        "Mozilla/5.0 (X11; Linux x86_64)",
        "Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7)"
    ];

    $opts = [
        "http" => [
            "method" => "GET",
            "header" => "User-Agent: " . $agents[array_rand($agents)] . "\r\n"
        ]
    ];

    $context = stream_context_create($opts);

    $html = file_get_contents($footballUrl, false, $context); 
    $html = iconv('Windows-1251', 'UTF-8', $html);

    //echo htmlspecialchars($html);

    $footballDocument = new Document($html);
    $footballNews = $footballDocument->first('div.col3.inl.vtop');

    $news = $footballNews->find('div.title_r');
    //print_r($news);
    $footballData = [];

    foreach ($news as $new) {
        $title = $new->first('div.title_r a');
        if (!$title) continue;
        //print($title);
        $href = $title->getAttribute('href');
        //print($href);
        //$description = $news->first('span.subtitle_RL97A');
        $newsUrl = 'https://football.kulichki.net/' . $href;

        $new_html = file_get_contents($newsUrl, false, $context); 
        $new_html = @file_get_contents($newsUrl, false, $context);
        if (!$new_html) {
            echo "Не удалось загрузить $newsUrl\n";
            continue;
        }

        $new_html = iconv('Windows-1251', 'UTF-8', $new_html);
        //print($newsUrl);
        $newsDocument = new Document($new_html);
        
        $newsObject = $newsDocument->first('div.text_n');
        
        if (!$newsObject) {
            echo "Нет текста новости: $newsUrl\n";
            continue;
        }
        //$newsObject = $newsDocument->innerHtml();
        var_dump($newsDocument);

        $footballData['title'][] = $title->text();
        $footballData['href'][] = $href;
        //foreach($newsObject as $text) {
            //$footballData['text'][$title->text()][] = $text->text();
        //}

        $footballData['text'][$title->text()][] = $newsObject->innerHtml();
    }

    $dates = $footballNews->find('div.date_r');

    foreach ($dates as $date) {
        $footballData['date'][] = $date->text();
    }   

    echo '<pre>';
        print_r($footballData);
    echo '</pre>';

    $json = json_encode($footballData, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

    file_put_contents($filename, $json);
}

/*createNewsFile('https://74.ru/text/politics', 'politics.txt');
createNewsFile('https://74.ru/text/economics', 'economics.txt');
createNewsFile('https://74.ru/text/criminal', 'criminal.txt');
createNewsFile('https://74.ru/text/science', 'science.txt');
createNewsFile('https://74.ru/text/sport', 'sport.txt');
createNewsFile('https://74.ru/text/culture', 'culture.txt');*/
createNewsFile('https://football.kulichki.net/worldnews/', 'world.txt');
//sleep(5);
createNewsFile('https://football.kulichki.net/england/', 'england.txt');
//sleep(5);
createNewsFile('https://football.kulichki.net/germany/', 'germany.txt');
//sleep(5);
createNewsFile('https://football.kulichki.net/spain/', 'spain.txt');
//sleep(5);
createNewsFile('https://football.kulichki.net/italy/', 'italy.txt');
//sleep(5);
createNewsFile('https://football.kulichki.net/france/', 'france.txt');
//https://football.kulichki.net/league/
//createNewsFile('https://football.kulichki.net/league/', 'league.txt');