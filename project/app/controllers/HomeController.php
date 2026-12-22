<?php
/**
 * Контроллер домашней страницы.
 */
class HomeController extends Controller
{
    public function index(): void
    {
        View::render('home/index', ['title' => APP_NAME]);
    }
}