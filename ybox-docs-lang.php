<?php
// yBox docs: English page (/ybox/) and Hebrew page (/ybox/he/).
// Load from the theme's functions.php:
// require_once get_template_directory() . '/tools/ybox/ybox-docs-lang.php';

function ybox_docs_lang() {
	if (!is_page()) {
		return '';
	}
	$post = get_queried_object();
	if ($post->post_name === 'ybox' && !$post->post_parent) {
		return 'en';
	}
	if ($post->post_name === 'he' && $post->post_parent && get_post_field('post_name', $post->post_parent) === 'ybox') {
		return 'he';
	}
	return '';
}

add_filter('language_attributes', function ($output) {
	return ybox_docs_lang() === 'he' ? 'lang="he-IL"' : $output;
});

add_filter('wpseo_locale', function ($locale) {
	return ybox_docs_lang() === 'he' ? 'he_IL' : $locale;
});

add_action('wp_head', function () {
	if (!ybox_docs_lang()) {
		return;
	}
	$en = esc_url(home_url('/ybox/'));
	$he = esc_url(home_url('/ybox/he/'));
	echo '<link rel="alternate" hreflang="en" href="' . $en . '" />' . "\n";
	echo '<link rel="alternate" hreflang="he" href="' . $he . '" />' . "\n";
	echo '<link rel="alternate" hreflang="x-default" href="' . $en . '" />' . "\n";
});
