<?php

function my_theme_setup()
{
	// Поддержка тега <title>, генерируемого WordPress
	add_theme_support('title-tag');

	// Здесь можно добавить другие функции темы:
	// add_theme_support('post-thumbnails');
	// add_theme_support('custom-logo');
}
add_action('after_setup_theme', 'my_theme_setup');

// Подключаем остальные файлы
require_once get_template_directory() . '/inc/enqueue.php';
require_once get_template_directory() . '/inc/custom-functions.php';
require_once get_template_directory() . '/inc/template-functions.php';