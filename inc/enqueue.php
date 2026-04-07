<?php

function theme_enqueue_assets()
{
	$theme_dir = get_template_directory_uri();

	// Базовые стили с версионированием (автоматический сброс кэша при изменении)
	wp_enqueue_style('reset', $theme_dir . '/assets/styles/reset.css', [], filemtime(get_template_directory() . '/assets/styles/reset.css'));
	wp_enqueue_style('base', $theme_dir . '/assets/styles/base.css', [], filemtime(get_template_directory() . '/assets/styles/base.css'));

	// Остальные стили без версионирования
	wp_enqueue_style('header', $theme_dir . '/parts/header/header.css');
	wp_enqueue_style('header-responsive', $theme_dir . '/parts/header/headerResponsive.css');
	wp_enqueue_style('footer', $theme_dir . '/parts/footer/footer.css');
	wp_enqueue_style('footer-responsive', $theme_dir . '/parts/footer/footerResponsive.css');

	// JS с версионированием
	wp_enqueue_script('main-js', $theme_dir . '/assets/js/main.js', [], filemtime(get_template_directory() . '/assets/js/main.js'), true);
}

add_action('wp_enqueue_scripts', 'theme_enqueue_assets');