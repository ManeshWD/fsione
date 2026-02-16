<?php
/**
 * Theme footer.
 */
?>

<footer class="site-footer">
	<div class="container">
		
		<!-- Footer Links Grid -->
		<div class="footer-links">
			<div class="footer-col">
				<h4>About Us</h4>
				<ul>
					<li><a href="#">Who We Are</a></li>
					<li><a href="#">Leadership</a></li>
					<li><a href="#">News</a></li>
					<li><a href="#">Contact Us</a></li>
				</ul>
			</div>
			<div class="footer-col">
				<h4>Products</h4>
				<ul>
					<li><a href="#">Our Products</a></li>
					<li><a href="#">LeanTek AgentEdge</a></li>
					<li><a href="#">LeanTek Connect</a></li>
				</ul>
			</div>
			<div class="footer-col">
				<h4>Solutions</h4>
				<ul>
					<li><a href="#">Business Operations</a></li>
					<li><a href="#">Transportation & Logistics</a></li>
					<li><a href="#">Sales & Marketing</a></li>
					<li><a href="#">Back Office Operations</a></li>
					<li><a href="#">Technology</a></li>
				</ul>
			</div>
			<div class="footer-col">
				<h4>Industries</h4>
				<ul>
					<li><a href="#">Transportation & Logistics</a></li>
					<li><a href="#">Financial Services</a></li>
					<li><a href="#">Food & Beverage</a></li>
					<li><a href="#">Insurance</a></li>
					<li><a href="#">Supply Chain</a></li>
					<li><a href="#">Manufacturing</a></li>
					<li><a href="#">Retail</a></li>
				</ul>
			</div>
			<div class="footer-col">
				<h4>Resources</h4>
				<ul>
					<li><a href="#">Blogs</a></li>
					<li><a href="#">Case Studies</a></li>
					<li><a href="#">Events</a></li>
				</ul>
			</div>
			<div class="footer-col">
				<h4>Contact</h4>
				<ul>
					<li><a href="#">Contact Us</a></li>
					<li><a href="#">Careers</a></li>
				</ul>
			</div>
		</div>

		<!-- Footer Bottom -->
		<div class="footer-bottom">
			
			<div class="footer-branding">
				<?php
				if ( has_custom_logo() ) {
					$logo_id = get_theme_mod( 'custom_logo' );
					echo wp_get_attachment_image( $logo_id, 'full', false, array( 'class' => 'footer-logo' ) );
				}
				?>
				
			</div>

			<div class="footer-legal">
				<p>&copy; <?php echo date( 'Y' ); ?> flyingstarsone. All rights reserved. | <a href="#">Terms and Privacy</a></p>
			</div>

			<div class="footer-socials">
				<!-- Instagram -->
				<a href="#" aria-label="Instagram">
					<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.069-4.85.069-3.204 0-3.584-.012-4.849-.069-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
				</a>
				<!-- LinkedIn -->
				<a href="#" aria-label="LinkedIn">
					<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
				</a>
				<!-- X -->
				<a href="#" aria-label="X">
					<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M18.901 1.153h3.68l-8.04 9.19L24 22.846h-7.406l-5.8-7.584-6.638 7.584H.474l8.6-9.83L0 1.154h7.594l5.243 6.932ZM17.61 20.644h2.039L6.486 3.24H4.298Z"/></svg>
				</a>
				<!-- Facebook -->
				<a href="#" aria-label="Facebook">
					<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M9 8h-3v4h3v12h5v-12h3.642l.358-4h-4v-1.667c0-.955.192-1.333 1.115-1.333h2.885v-5h-3.808c-3.596 0-5.192 1.583-5.192 4.615v3.385z"/></svg>
				</a>
				
				<!-- YouTube -->
				<a href="#" aria-label="YouTube">
					<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M19.615 3.184c-3.604-.246-11.631-.245-15.23 0-3.897.266-4.356 2.62-4.385 8.816.029 6.185.484 8.549 4.385 8.816 3.6.245 11.626.246 15.23 0 3.897-.266 4.356-2.62 4.385-8.816-.029-6.185-.484-8.549-4.385-8.816zm-10.615 12.816v-8l8 3.993-8 4.007z"/></svg>
				</a>
			</div>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
