<?php
// Used for pages, single services and anything without its own template file.
get_header();
?>
<div class="mx-auto max-w-6xl px-5 py-12">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article>
			<h1 class="mb-6 text-4xl font-extrabold tracking-tight text-navy"><?php the_title(); ?></h1>
			<div class="entry"><?php the_content(); ?></div>

			<?php if ( is_singular( 'service' ) ) : ?>
				<a href="<?php echo esc_url( fixright_contact_url( get_the_ID() ) ); ?>" class="mt-6 inline-block rounded bg-brick px-6 py-3 font-bold text-white hover:bg-brick-dark">
					Ask about <?php the_title(); ?>
				</a>
			<?php endif; ?>
		</article>
	<?php endwhile; ?>
</div>
<?php
get_footer();
