<?php
namespace Core;

class View
{
    public static function view($header, $page, $footer, $data = [])
    {
        $headerPath = 'Resourses/Views/Headers/' . $header . '.php';
        if(file_exists($headerPath)) {
            extract($data);
            include_once $headerPath;
        } else {
            echo 'Файл с шапкой сайта не найден';
        }

        $pagePath = 'Resourses/Views/' . $page . '.php';
        if(file_exists($pagePath)) {
            extract($data);
            include_once $pagePath;
        } else {
            echo 'Файл с контентом страницы не найден';
        }

        $footerPath = 'Resourses/Views/Footers/' . $footer . '.php';
        if(file_exists($footerPath)) {
            include_once $footerPath;
        } else {
            echo 'Файл с подвалом страницы не найден';
        }
    }
}