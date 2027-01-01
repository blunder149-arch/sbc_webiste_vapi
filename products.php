<?php
require_once('connection.inc.php');
require_once('functions.inc.php');
$cat_id = 0;
if (isset($_GET['slug']) && $_GET['slug'] != '') {
	$cat_id = get_category_id_by_slug($con, $_GET['slug']);
} elseif (isset($_GET['id'])) {
	$cat_id = intval($_GET['id']);
}
if ($cat_id <= 0) {
	require(__DIR__ . '/404.php');
	exit;
}
$get_product = get_product($con, '', $cat_id, '', '');
?>
<!--header start-->
<?php require('top.php'); ?>
<!-- page-title -->
<div class="cmt-page-title-row">
	<div class="container">
		<div class="row">
			<div class="col-md-12">
				<div class="title-box">
					<div class="page-title-heading">
						<?php if (count($get_product) > 0) { ?>
							<h1 class="title"><?php echo $get_product['0']['categories']; ?></h1>
						<?php } else {
							?>
							<h1 class="title">Data Not Found </h1><?php
						}
						?>
					</div><!-- /.page-title-captions -->
					<div class="breadcrumb-wrapper">
						<span>
							<a title="Homepage" href="index"><i class="ti ti-home"></i> Home</a>
						</span>
						<span class="cmt-bread-sep"><i class="fa fa-angle-double-right" aria-hidden="true"></i></span>
						<?php if (count($get_product) > 0) { ?>
							<span><span><?php echo $get_product['0']['categories']; ?></span></span>
						<?php } else {
							?><span><span>Data Not Found</span></span><?php
						}
						?>
					</div>
				</div>
			</div><!-- /.col-md-12 -->
		</div><!-- /.row -->
	</div><!-- /.container -->
</div><!-- page-title end-->
<!--site-main start-->
<div class="site-main">
	<div class="sidebar cmt-sidebar-left clearfix">
		<?php if (count($get_product) > 0) { ?>
			<div class="container">
				<!-- row -->
				<?php
				foreach ($get_product as $list) {
					?>
					<div class="row">
						<div class="col-lg-6 content-area order-1 order-lg-2">
							<!-- cmt-service-single-content-are -->
							<div class="cmt-service-single-content-area">
								<div class="post-featured-wrapper">
									<div class="post-featured">
										<img class="img-fluid" loading="lazy"
											src="<?php echo PRODUCT_IMAGE_SITE_PATH . $list['image']; ?>"
											alt="<?php echo htmlspecialchars($list['name'], ENT_QUOTES, 'UTF-8'); ?>">
									</div>
								</div>
							</div><!-- cmt-service-single-content-are end -->
							<div class="post-meta mt-20"><!-- post-meta -->
								<span class="cmt-meta-line comments-link"><i class="fa fa-comment cmt-textcolor-skincolor"></i>
									Interested in this product?</span>
								<a class="cmt-btn cmt-btn-size-xs cmt-btn-shape-square cmt-icon-btn-right cmt-btn-bgcolor-darkgrey"
									href="contact-us" title="Get Best Quote">Get Best Quote <i
										class="ti ti-angle-double-right"></i></a>
							</div>
						</div>
						<div class="col-lg-6 content-area order-1 order-lg-2">
							<!-- cmt-service-single-content-are -->
							<div class="cmt-service-single-content-area">
								<div class="cmt-service-description">
									<h4 style="font-size: 24px;"><?php echo $list['name']; ?></h4>
									<div class="">
										<?php echo str_ireplace('</n>', '</b>', $list['short_desc']); ?>
									</div>
									<div class="accordion mb-20"><!-- accordion -->
										<!-- toggle -->
										<div class="toggle"></div><!-- toggle end -->
										<!-- toggle -->
										<div class="toggle cmt-style-classic cmt-toggle-title-bgcolor-grey">
											<div class="toggle-title"><a data-toggle="collapse" data-parent="#accordion"
													href="#collapseTwo">Read more...</a></div>
											<div class="toggle-content">
												<?php echo str_ireplace('</n>', '</b>', $list['description']); ?>
											</div>
										</div><!-- toggle end -->
										<!-- toggle -->
									</div><!-- accordion -->
									<div class="sbc-product-actions">
										<a class="cmt-btn cmt-btn-size-md cmt-btn-bgcolor-darkgrey sbc-action-btn sbc-enquiry-btn"
											href="contact-us" title="Enquire about this product"><span>Yes, I am interested!</span><i
												class="ti ti-angle-double-right"></i></a>
										<a class="cmt-btn cmt-btn-size-md sbc-action-btn sbc-whatsapp-btn" target="_blank"
											rel="noopener"
											href="https://wa.me/919769060466?text=<?php echo rawurlencode('Hello, I am interested in ' . $list['name']); ?>"
											title="Chat on WhatsApp"><i class="fa fa-whatsapp"></i><span>Chat On
												WhatsApp</span></a>
									</div>
								</div>
							</div><!-- cmt-service-single-content-are end -->
						</div>
					</div><!-- row end -->
					<hr>
				<?php } ?>
				<style>
					hr {
						border-top: 5px solid rgba(0, 0, 0, .1);
					}

					.cmt-service-description .accordion.mb-20 {
						margin-bottom: 0 !important;
					}

					.cmt-service-description p,
					.cmt-service-description li,
					.cmt-service-description .cmt-list-li-content {
						font-weight: 400;
					}

					.cmt-service-description b,
					.cmt-service-description strong {
						font-weight: 600;
					}

					.sbc-product-actions {
						display: grid;
						grid-template-columns: repeat(2, minmax(0, 1fr));
						gap: 16px;
						width: 100%;
						margin-top: 20px;
					}

					.sbc-product-actions .sbc-action-btn {
						width: 100%;
						max-width: none;
						height: 52px;
						min-height: 52px;
						margin: 0;
						padding: 0 16px;
						border-radius: 6px;
						display: flex;
						align-items: center;
						justify-content: center;
						gap: 8px;
						text-align: center;
						box-sizing: border-box;
						line-height: 1.2;
						white-space: nowrap;
					}

					.sbc-product-actions .sbc-action-btn span {
						line-height: 1;
					}

					.sbc-product-actions .sbc-action-btn i {
						position: static !important;
						top: auto !important;
						right: auto !important;
						left: auto !important;
						-webkit-transform: translateY(-2px) !important;
						transform: translateY(-2px) !important;
						display: inline-flex;
						align-items: center;
						justify-content: center;
						margin: 0 !important;
						padding: 0 !important;
						line-height: 1;
						vertical-align: middle;
					}

					.sbc-product-actions .sbc-action-btn i::before {
						line-height: 1;
						display: block;
					}

					.sbc-product-actions .sbc-whatsapp-btn {
						background-color: #34CC32;
						color: #ffffff;
						border: 1px solid #34CC32;
					}

					.sbc-product-actions .sbc-whatsapp-btn::before {
						background-color: #29b327 !important;
					}

					.sbc-product-actions .sbc-whatsapp-btn:hover,
					.sbc-product-actions .sbc-whatsapp-btn:focus {
						background-color: #29b327 !important;
						border-color: #29b327 !important;
						color: #ffffff !important;
					}

					.sbc-product-actions .sbc-whatsapp-btn i {
						font-size: 22px;
					}

					@media (max-width: 575.98px) {
						.sbc-product-actions {
							grid-template-columns: 1fr;
							gap: 12px;
						}
					}
				</style>
				<?php
				$product_schema_items = [];
				foreach ($get_product as $idx => $p_item) {
					$product_schema_items[] = [
						'@type' => 'ListItem',
						'position' => $idx + 1,
						'item' => [
							'@type' => 'Product',
							'name' => $p_item['name'],
							'image' => PRODUCT_IMAGE_SITE_PATH . $p_item['image'],
							'description' => trim(strip_tags($p_item['short_desc'])),
							'brand' => ['@type' => 'Brand', 'name' => 'Shree Balaji Corporation']
						]
					];
				}
				?>
				<script
					type="application/ld+json"><?php echo json_encode(['@context' => 'https://schema.org', '@type' => 'ItemList', 'itemListElement' => $product_schema_items], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?></script>
			</div>
		<?php } else {
			echo "Data Not Found";
		}
		?>
	</div>
</div><!--site-main end-->
<?php require('includes/footer.php'); ?>