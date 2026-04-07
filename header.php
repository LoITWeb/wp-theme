<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
	<meta charset="<?php bloginfo('charset'); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="robots" content="noindex"> <!-- Если сайт не в разработке — удалить или закомментировать эту строчку -->

	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>

	<div class="wrapper">
		<?php get_template_part('parts/header/header'); ?>