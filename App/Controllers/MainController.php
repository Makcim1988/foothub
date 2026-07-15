<?php

namespace App\Controllers;

use Core\Controller;
use Core\View;

class MainController extends Controller
{
    private $weekDays = [
        '0' => 'Воскресенье',
        '1' => 'Понедельник',
        '2' => 'Вторник',
        '3' => 'Среда',
        '4' => 'Четверг',
        '5' => 'Пятница',
        '6' => 'Суббота',
    ];
    
    private $token = '123qwerty';

    public function index()
    {

        $day = $this->weekDays[date('w')];
        $date = date('d.m.Y');

        $england = json_decode(file_get_contents(__DIR__ . '/../../Storage/Helpers/pars.football/england.txt'), true);
        $germany = json_decode(file_get_contents(__DIR__ . '/../../Storage/Helpers/pars.football/germany.txt'), true);
        $spain = json_decode(file_get_contents(__DIR__ . '/../../Storage/Helpers/pars.football/spain.txt'), true);
        $italy = json_decode(file_get_contents(__DIR__ . '/../../Storage/Helpers/pars.football/italy.txt'), true);
        $france = json_decode(file_get_contents(__DIR__ . '/../../Storage/Helpers/pars.football/france.txt'), true);
        $world = json_decode(file_get_contents(__DIR__ . '/../../Storage/Helpers/pars.football/world.txt'), true);

        //echo $content;

        $data = array(
            "day" => $day,
            "date" => $date,
            "england" => $england,
            "germany" => $germany,
            "spain" => $spain,
            "italy" => $italy,
            "france" => $france,
            "world" => $world,
            "title" => "Футбольные новости онлайн | Матчи, трансферы, обзоры, результаты",
            "description" => "Актуальные новости европейского футбола: результаты матчей, трансферы, аналитика, интервью и обзоры топ‑лиг. Следите за АПЛ, Ла Лигой, Серией A, Бундеслигой, Лигой 1 и еврокубками — всё самое важное в одном месте.",
        );

        return View::view('header', 'main', 'footer', $data);
    }

    public function england()
    {
        $day = $this->weekDays[date('w')];
        $date = date('d.m.Y');

        $england = json_decode(file_get_contents(__DIR__ . '/../../Storage/Helpers/pars.football/england.txt'), true);

        //echo $content;

        $data = array(
            "day" => $day,
            "date" => $date,
            "england" => $england,
            "title" => "Английский футбол | Новости АПЛ, Кубков и клубов Англи",
            "description" => "Свежие новости английского футбола: результаты матчей, трансферы, аналитика, составы и обзоры туров.
Премьер‑лига, Кубок Англии, Кубок Лиги, европейские выступления английских клубов — всё самое важное в одном месте."
        );

        return View::view('header', 'england', 'footer', $data);
    }

    public function germany()
    {
        $day = $this->weekDays[date('w')];
        $date = date('d.m.Y');

        $germany = json_decode(file_get_contents(__DIR__ . '/../../Storage/Helpers/pars.football/germany.txt'), true);

        //echo $content;

        $data = array(
            "day" => $day,
            "date" => $date,
            "germany" => $germany,
            "title" => "Футбол Германии | Свежие новости и аналитика", 
            "description" => "Главные события немецкого футбола: матчи Бундеслиги, трансферы, результаты, турнирные таблицы и аналитика. Обзоры туров, комментарии тренеров, статистика и ключевые решения клубов Германии — всё самое важное о футболе Бундеслиги в одном месте."
        );

        return View::view('header', 'germany', 'footer', $data);
    }

    public function spain()
    {
        $day = $this->weekDays[date('w')];
        $date = date('d.m.Y');

        $spain = json_decode(file_get_contents(__DIR__ . '/../../Storage/Helpers/pars.football/spain.txt'), true);

        //echo $content;

        $data = array(
            "day" => $day,
            "date" => $date,
            "spain" => $spain,
            "title" => "Футбол Испании | Свежие новости и аналитика",
            "description" => "Главные события испанского футбола: матчи Ла Лиги, трансферы, результаты, турнирные таблицы и аналитика. 
                  Обзоры туров, комментарии тренеров, статистика и ключевые решения клубов Испании — всё самое важное о футболе Ла Лиги в одном месте."
        );

        return View::view('header', 'spain', 'footer', $data);
    }

    public function italy()
    {
        $day = $this->weekDays[date('w')];
        $date = date('d.m.Y');

        $italy = json_decode(file_get_contents(__DIR__ . '/../../Storage/Helpers/pars.football/italy.txt'), true);

        //echo $content;

        $data = array(
            "day" => $day,
            "date" => $date,
            "italy" => $italy,
            "title" => "Футбол Италии | Свежие новости и аналитика",
            "description" => "Главные события итальянского футбола: матчи Серии A, трансферы, результаты, турнирные таблицы и аналитика. 
                  Обзоры туров, комментарии тренеров, статистика и ключевые решения клубов Италии — всё самое важное о футболе Серии A в одном месте.",

        );

        return View::view('header', 'italy', 'footer', $data);
    }

    public function france()
    {
        $day = $this->weekDays[date('w')];
        $date = date('d.m.Y');

        $france = json_decode(file_get_contents(__DIR__ . '/../../Storage/Helpers/pars.football/france.txt'), true);

        //echo $content;

        $data = array(
            "day" => $day,
            "date" => $date,
            "france" => $france,
            "title" => "Футбол Франции | Свежие новости и аналитика",
            "description" => "Главные события французского футбола: матчи Лиги 1, трансферы, результаты, турнирные таблицы и аналитика. 
                  Обзоры туров, комментарии тренеров, статистика и ключевые решения клубов Франции — всё самое важное о футболе Лиги 1 в одном месте.",

        );

        return View::view('header', 'france', 'footer', $data);
    }

    public function world()
    {
        $day = $this->weekDays[date('w')];
        $date = date('d.m.Y');

        $world = json_decode(file_get_contents(__DIR__ . '/../../Storage/Helpers/pars.football/world.txt'), true);

        //echo $content;

        $data = array(
            "day" => $day,
            "date" => $date,
            "world" => $world,
            "title" => "Мировой футбол | Свежие новости и аналитика",
            "description" => "Главные события мирового футбола: матчи сборных, международные турниры, трансферы, результаты и аналитика. 
                  Обзоры чемпионатов, комментарии тренеров, статистика и ключевые решения клубов и федераций — всё самое важное о футболе со всего мира в одном месте.",

        );

        return View::view('header', 'world', 'footer', $data);
    }

    public function news()
    {
        $day = $this->weekDays[date('w')];
        $date = date('d.m.Y');

        $news = [];
        $category = [];
        $part = '';

        $url = rtrim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');

        $segments = explode('/', $url);


        if($segments[1] === 'england') {
            if (isset($_GET['news'])) {
                $england = json_decode(file_get_contents(__DIR__ . '/../../Storage/Helpers/pars.football/england.txt'), true);
                $allTexts = array_values($england['text']);
                if(isset($allTexts[$_GET['news']])) {
                    $news = $allTexts[$_GET['news']];
                } 
                $category = $england;
                $part = '/england';
            } else {
               return View::view('header', '404', 'footer', ["day" => $day, "date" => $date, "title" => "404 | Страница не найдена — Свежие новости и аналитика", "description" => "Ошибка 404. К сожалению, страница не найдена. Перейдите на главную, чтобы продолжить."]);
            }
        }

        if($segments[1] === 'germany') {
            if (isset($_GET['news'])) {
                $germany = json_decode(file_get_contents(__DIR__ . '/../../Storage/Helpers/pars.football/germany.txt'), true);
                $allTexts = array_values($germany['text']);
                if(isset($allTexts[$_GET['news']])) {
                    $news = $allTexts[$_GET['news']];
                } 
                $category = $germany;
                $part = '/germany';
            } else {
                return View::view('header', '404', 'footer', ["day" => $day, "date" => $date, "title" => "404 | Страница не найдена — Свежие новости и аналитика", "description" => "Ошибка 404. К сожалению, страница не найдена. Перейдите на главную, чтобы продолжить."]);
            }
        }

        if($segments[1] === 'spain') {
            if (isset($_GET['news'])) {
                $spain = json_decode(file_get_contents(__DIR__ . '/../../Storage/Helpers/pars.football/spain.txt'), true);
                $allTexts = array_values($spain['text']);
                if(isset($allTexts[$_GET['news']])) {
                    $news = $allTexts[$_GET['news']];
                } 
                $category = $spain;
                $part = '/spain';
            } else {
               return View::view('header', '404', 'footer', ["day" => $day, "date" => $date, "title" => "404 | Страница не найдена — Свежие новости и аналитика", "description" => "Ошибка 404. К сожалению, страница не найдена. Перейдите на главную, чтобы продолжить."]);
            }
        }

        if($segments[1] === 'italy') {
            if (isset($_GET['news'])) {
                $italy = json_decode(file_get_contents(__DIR__ . '/../../Storage/Helpers/pars.football/italy.txt'), true);
                $allTexts = array_values($italy['text']);
                if(isset($allTexts[$_GET['news']])) {
                    $news = $allTexts[$_GET['news']];
                } 
                $category = $italy;
                $part = '/italy';
            } else {
                return View::view('header', '404', 'footer', ["day" => $day, "date" => $date, "title" => "404 | Страница не найдена — Свежие новости и аналитика", "description" => "Ошибка 404. К сожалению, страница не найдена. Перейдите на главную, чтобы продолжить."]);
            }
        }

        if($segments[1] === 'france') {
            if (isset($_GET['news'])) {
                $france = json_decode(file_get_contents(__DIR__ . '/../../Storage/Helpers/pars.football/france.txt'), true);
                $allTexts = array_values($france['text']);
                if(isset($allTexts[$_GET['news']])) {
                    $news = $allTexts[$_GET['news']];
                } 
                $category = $france;
                $part = '/france';
            } else {
                return View::view('header', '404', 'footer', ["day" => $day, "date" => $date, "title" => "404 | Страница не найдена — Свежие новости и аналитика", "description" => "Ошибка 404. К сожалению, страница не найдена. Перейдите на главную, чтобы продолжить."]);
            }
        }

        if($segments[1] === 'world') {
            if (isset($_GET['news'])) {
                $world = json_decode(file_get_contents(__DIR__ . '/../../Storage/Helpers/pars.football/world.txt'), true);
                $allTexts = array_values($world['text']);
                if(isset($allTexts[$_GET['news']])) {
                    $news = $allTexts[$_GET['news']];
                } 
                $category = $world;
                $part = '/world';
            } else {
                return View::view('header', '404', 'footer', ["day" => $day, "date" => $date, "title" => "404 | Страница не найдена — Свежие новости и аналитика", "description" => "Ошибка 404. К сожалению, страница не найдена. Перейдите на главную, чтобы продолжить."]);
            }
        }

        $data = array(
            "day" => $day,
            "date" => $date,
            "news" => $news,
            "category" => $category,
            "part" => $part,
            "title" => $category['title'][$_GET['news']],
            //"description" => $category['description'][$_GET['news']]
        );

        return View::view('header', 'news', 'footer', $data);
    }
	
    public function admin()
    {
        $day = $this->weekDays[date('w')];
        $date = date('d.m.Y');

        $data = array(
            "day" => $day,
            "date" => $date,
            "title" => "Админка | Свежие новости и аналитика",
            "description" => "Админка"
        );
        
        if(isset($_GET['token']) && $_GET['token'] === $this->token) {
            return View::view('header', 'admin', 'footer', $data);
        } else {
            return View::view('header', '404', 'footer', ["day" => $day, "date" => $date, "title" => "404 | Страница не найдена — Свежие новости и аналитика", "description" => "Ошибка 404. К сожалению, страница не найдена. Перейдите на главную, чтобы продолжить."]);
        } 
    }
    
    public function error()
    {
        $day = $this->weekDays[date('w')];
        $date = date('d.m.Y');

        $data = array(
            "day" => $day,
            "date" => $date,
            "title" => "404 | Страница не найдена — Свежие новости и аналитика",
            "description" => "Ошибка 404. К сожалению, страница не найдена. Перейдите на главную, чтобы продолжить."
        );
        
       return View::view('header', '404', 'footer', $data);
    }
}