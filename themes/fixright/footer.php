</main>
<footer class="bg-navy text-white">
	<div class="mx-auto flex max-w-6xl flex-wrap justify-between gap-4 px-5 py-8">
		<p>&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> FixRight. Demo project, not a real business.</p>
		<a href="<?php echo esc_url( fixright_contact_url() ); ?>" class="underline">Send an enquiry</a>
	</div>
</footer>
<?php wp_footer(); // Footer scripts are added here. ?>
</body>
</html>
