<?php
// WordPress uses this file for the home page.
get_header();

// The function comes from our plugin, so check that the plugin is active.
$services = function_exists( 'em_get_services' ) ? em_get_services() : array();
?>

<section class="bg-navy text-white">
	<div class="mx-auto grid max-w-6xl gap-10 px-5 py-14 md:grid-cols-2 md:py-20">
		<div>
			<h1 class="text-4xl font-extrabold leading-tight tracking-tight md:text-6xl">Something broken at home?</h1>
			<p class="mt-5 max-w-md text-lg">Tell us what is wrong. We send a price first, and start work only when you agree.</p>
			<a href="<?php echo esc_url( fixright_contact_url() ); ?>" class="mt-8 inline-block rounded bg-brick px-7 py-4 font-bold hover:bg-brick-dark">Send an enquiry</a>
		</div>

		<?php if ( $services ) : ?>
			<ul class="divide-y divide-white/25 border-y border-white/25">
				<?php foreach ( $services as $service ) : ?>
					<li>
						<a href="<?php echo esc_url( get_permalink( $service ) ); ?>" class="block py-4 text-2xl font-bold hover:underline">
							<?php echo esc_html( $service->post_title ); ?>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
	</div>
</section>

<section class="mx-auto max-w-6xl px-5 py-14">
	<h2 class="text-3xl font-extrabold tracking-tight text-navy">How it works</h2>
	<ol class="mt-8 grid gap-8 md:grid-cols-3">
		<li>
			<h3 class="text-lg font-bold">1. Describe the problem</h3>
			<p class="mt-2">Choose a service and write a few lines in the form.</p>
		</li>
		<li>
			<h3 class="text-lg font-bold">2. Get a price</h3>
			<p class="mt-2">We contact you with the cost and a visit time.</p>
		</li>
		<li>
			<h3 class="text-lg font-bold">3. We fix it</h3>
			<p class="mt-2">Work starts after you say yes, not before.</p>
		</li>
	</ol>
</section>

<?php
get_footer();
