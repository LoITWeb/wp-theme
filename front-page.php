<?php
// Подключаем стили ДО get_header()
$theme_uri = get_template_directory_uri();
$theme_path = get_template_directory();

// Пример подключения стилей секций страницы home
wp_enqueue_style('home-name-section', $theme_uri . '/template-parts/home/name-section/name-section.css', [], filemtime($theme_path . '/template-parts/home/name-section/name-section.css'));
wp_enqueue_style('home-name-section-responsive', $theme_uri . '/template-parts/home/name-section/name-sectionResponsive.css', [], filemtime($theme_path . '/template-parts/home/name-section/name-sectionResponsive.css'));
?>

<?php get_header(); ?>

<main class="main">
	<?php get_template_part('template-parts/home/home'); ?>
</main>

<?php get_footer(); ?>