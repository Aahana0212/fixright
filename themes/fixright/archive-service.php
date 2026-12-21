<?php
// The list of all services: /services/
get_header();
?>
<div class="mx-auto max-w-6xl px-5 py-12">
	<h1 class="text-4xl font-extrabold tracking-tight text-navy">Services</h1>

	<?php if ( have_posts() ) : ?>
		<ul class="mt-8 grid gap-5 md:grid-cols-2">
			<?php
			// "The Loop": repeats once for every service.
			while ( have_posts() ) :
				the_post();
				?>
				<li class="rounded bg-mist p-6">
					<h2 class="text-2xl font-bold">
						<a href="<?php the_permalink(); ?>" class="hover:underline"><?php the_title(); ?></a>
					</h2>
					<div class="mt-2"><?php the_excerpt(); ?></div>
					<a href="<?php echo esc_url( fixright_contact_url( get_the_ID() ) ); ?>" class="mt-4 inline-block font-bold text-brick-dark underline">
						Ask about <?php the_title(); ?>
					</a>
				</li>
			<?php endwhile; ?>
		</ul>
	<?php else : ?>
		<p class="mt-6">No services have been added yet.</p>
	<?php endif; ?>
</div>
<?php
get_footer();
