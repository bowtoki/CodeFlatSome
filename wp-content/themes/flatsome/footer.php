<?php
/**
 * The template for displaying the footer.
 *
 * @package flatsome
 */

global $flatsome_opt;
?>

</main>

<footer id="footer" class="footer-wrapper">
	<div class="footer-widgets footer footer-2 dark">
		<div class="row dark large-columns-4 mb-0">
			<!-- Cột 1: Logo và mô tả -->
			<div id="block-14" class="col pb-0 widget widget_block">
				<div class="wp-block-group is-vertical is-layout-flex wp-container-core-group-is-layout-8cf370e7 wp-block-group-is-layout-flex">
					<div class="wp-block-group">
						<div class="wp-block-group__inner-container is-layout-constrained wp-block-group-is-layout-constrained">
							<figure class="wp-block-image size-full is-resized">
								<?php 
									$image = get_field('logo_footer', 'option'); 
									$areatext= get_field('logo_text', 'option'); 
								?>
								<img loading="lazy" decoding="async" width="284" height="110" 
									src="<?php echo $image['url']; ?>" 
									alt="Tam Quốc Huyễn Tướng Logo" 
									class="wp-image-334" 
									style="width:259px;height:auto">
							</figure>
							<p><?php echo esc_html($areatext); ?></p>
						</div>
					</div>
				</div>
			</div>

			<!-- Cột 2: Navigation Links -->
			<div id="block-23" class="col pb-0 widget widget_block widget_add">
				<div class="footer-navigation">
					<ul class="footer-menu">
						<li><a href="<?php echo home_url('/giftcode-free'); ?>">Giftcode Free</a></li>
						<li><a href="<?php echo home_url('/tin-tuc-tuong'); ?>">Tin tức tướng</a></li>
						<li><a href="<?php echo home_url('/hoat-dong'); ?>">Hoạt động</a></li>
						<li><a href="<?php echo home_url('/dmca'); ?>">DMCA</a></li>
					</ul>
				</div>
			</div>

			<!-- Cột 3: Additional Links -->
			<div id="block-24" class="col pb-0 widget widget_block widget_add">
				<div class="footer-navigation">
					<ul class="footer-menu">
						<li><a href="<?php echo home_url('/tinh-nang'); ?>">Tính năng</a></li>
						<li><a href="<?php echo home_url('/nap-the'); ?>">Nạp thẻ</a></li>
						<li><a href="<?php echo home_url('/tranh-chuc'); ?>">Tranh chức/ Hình nền</a></li>
					</ul>
				</div>
			</div>

			<!-- Cột 4: Download Buttons & QR Code -->
			<div id="block-25" class="col pb-0 widget widget_block widget_add">
				<div class="wp-block-columns is-layout-flex wp-container-core-columns-is-layout-9d6595d7 wp-block-columns-is-layout-flex column-footer">
					<div class="wp-block-column is-layout-flow wp-block-column-is-layout-flow" style="flex-basis:50%">
						<div class="download-buttons">
							<a href="#" class="download-btn" target="_blank">
								<figure class="wp-block-image size-full mgbottom0 ">  
									<img loading="lazy" decoding="async" width="144" height="48" 
										src="http://localhost/wordpress/wp-content/uploads/2025/10/Frame-77.png" 
										alt="Tải ngay trên APK">
								</figure>
							</a>
							<a href="#" class="download-btn" target="_blank">
								<figure class="wp-block-image size-full mgbottom0">
									<img loading="lazy" decoding="async" width="142" height="47" 
										src="http://localhost/wordpress/wp-content/uploads/2025/10/Frame-78.png" 
										alt="Tải ngay trên Appstore">
								</figure>
							</a>
							<a href="#" class="download-btn" target="_blank">
								<figure class="wp-block-image size-full mgbottom0">
									<img loading="lazy" decoding="async" width="144" height="49" 
										src="http://localhost/wordpress/wp-content/uploads/2025/10/Frame-79.png" 
										alt="Tải ngay trên GooglePlay">
								</figure>
							</a>
						</div>
					</div>
					<div class="wp-block-column is-layout-flow wp-block-column-is-layout-flow" style="flex-basis:60%">
						<figure class="wp-block-image size-full qr-code">
							<img loading="lazy" decoding="async" width="156" height="157" 
								src="http://localhost/wordpress/wp-content/uploads/2025/10/image-3.png"
								alt="QR Code Download" 
								class="wp-image-344" 
								srcset="http://localhost/wordpress/wp-content/uploads/2025/10/image-3.png 156w, http://localhost/wordpress/wp-content/uploads/2025/10/image-3-100x100.png 100w" 
								sizes="auto, (max-width: 156px) 100vw, 156px">
						</figure>
					</div>
				</div>
			</div>
		</div>

		<!-- Social Media Icons -->
		<div class="row dark mt-3 social">
			<div class="col text-center">
				<div class="social-icons">
					<a href="#" class="social-icon facebook" target="_blank" aria-label="Facebook">
						<img src="http://localhost/wordpress/wp-content/uploads/2025/10/d22b7eee533e30411a8f079923960036db3f4c0d.png" alt="Facebook" width="50" height="50">
					</a>
					<a href="#" class="social-icon group" target="_blank" aria-label="Group">
						<img src="http://localhost/wordpress/wp-content/uploads/2025/10/c5b470d3e39c2d876e116e29cd5c63c4b1dc0784.png" alt="Group" width="50" height="50">
					</a>
					<a href="#" class="social-icon zalo" target="_blank" aria-label="Zalo">
						<img src="http://localhost/wordpress/wp-content/uploads/2025/10/2736e9783096a0542ee2894a8dbea3993d4d9e48.png" alt="Zalo" width="50" height="50">
					</a>
				</div>
			</div>
		</div>

		<!-- Copyright -->
		<div class="row dark mt-2">
			<div class="col text-center">
				<p class="copyright-text">©Copyright © 2021 VNG. All Rights Reserved. All trademarks referenced herein are the properties of their respective owners.</p>
			</div>
		</div>
	</div>
</footer>
</div>

<?php wp_footer(); ?>

</body>
</html>