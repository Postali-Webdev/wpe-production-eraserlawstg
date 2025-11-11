<?php
/**
 * Theme header.
 *
 * @package Postali Child
 * @author Postali LLC
**/
if ($args) {
	$banner = $args['banner_images'];
}
?><!DOCTYPE html>
<html class="no-js" <?php language_attributes(); ?>>
<head>
<!-- font preloads -->
<link rel="preload" href="/wp-content/themes/postali-child/assets/fonts/crimsontext-bold-webfont.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="/wp-content/themes/postali-child/assets/fonts/outfit-variablefont_wght-webfont.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="/wp-content/themes/postali-child/assets/fonts/sourcesanspro-regular-webfont.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="/wp-content/themes/postali-child/assets/fonts/sourcesanspro-semibold-webfont.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="/wp-content/themes/postali-child/assets/fonts/sourcesanspro-bold-webfont.woff2" as="font" type="font/woff2" crossorigin>
<!-- /font preloads -->

<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-MH7V8N4');</script>
<!-- End Google Tag Manager -->

<!-- Add JSON Schema here -->
<?php 
// Global Schema
$global_schema = get_field('global_schema', 'options');
if ( !empty($global_schema) ) :
    echo '<script type="application/ld+json">' . $global_schema . '</script>';
endif;

// Single Page Schema
$single_schema = get_field('single_schema');
if ( !empty($single_schema) ) :
    echo '<script type="application/ld+json">' . $single_schema . '</script>';
endif; ?>

<meta http-equiv="Content-Type" content="text/html; charset=<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php wp_title( '|', true, 'right' ); ?></title>
<?php if( $banner ) : 
	$banner_mobile_bg = $banner['mobile'] ? $banner['mobile'] : $banner['desktop'];
	?>
<style>
	#home-hero {
		background-image:url('<?php echo checkWebpCompatibility($banner['desktop']); ?>');
	}
	@media screen and (max-width: 667px) {
		#home-hero {
			background-image:url('<?php echo checkWebpCompatibility($banner_mobile_bg); ?>');
		}
	}
</style>
<?php endif; ?>
<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
	<!-- Google Tag Manager (noscript) -->
	<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-MH7V8N4"
	height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
	<!-- End Google Tag Manager (noscript) -->

	<header>
		<div id="header-top" class="container">
			<div id="header-top_left">
				<?php the_custom_logo(); ?>
			</div>
			
			<div id="header-top_right">
				<div id="header-top_menu">
						<?php
							$args = array(
								'container' => false,
								'theme_location' => 'header-nav'
							);
							wp_nav_menu( $args );
						?>			
					<div id="header-top_mobile">
						<div id="menu-icon" class="toggle-nav">
							<span class="line line-1"></span>
							<span class="line line-2"></span>
							<span class="line line-3"></span>
						</div>
					</div>
				</div>
			</div>
		</div>
	</header>
