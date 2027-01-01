        <!--header start-->
		<?php require('top.php'); ?>
        <!--header end-->
        <!-- page-title -->
        <div class="cmt-page-title-row">
            <div class="container">
                <div class="row">
                    <div class="col-md-12"> 
                        <div class="title-box">
                            <div class="page-title-heading">
                                <h1 class="title">All Products</h1>
                            </div><!-- /.page-title-captions -->
                            <div class="breadcrumb-wrapper">
                                <span>
                                    <a title="Homepage" href="index"><i class="ti ti-home"></i> Home</a>
                                </span>
                                <span class="cmt-bread-sep"><i class="fa fa-angle-double-right" aria-hidden="true"></i></span>
                                <span><span>All Products</span></span>
                            </div>
                        </div>
                    </div><!-- /.col-md-12 -->  
                </div><!-- /.row -->  
            </div><!-- /.container -->
        </div><!-- page-title end-->
    <!--site-main start-->
    <div class="site-main">

	<!--about-section-->
	<section class="cmt-row blog-grid-section clearfix">
		<div class="container">
			<div class="row">
				<!-- row -->
				<?php
				foreach($cat_arr as $list)
				{
				?>
				<div class="col-md-6 col-sm-6 col-lg-4">
					<!-- featured-imagebox-post -->
					<div class="featured-imagebox featured-imagebox-post top-image style2 box-shadow mb-30">
						<div class="featured-thumbnail">
							<!-- featured-image -->
							<img class="img-fluid" loading="lazy" src="<?php echo PRODUCT_IMAGE_SITE_PATH.$list['image']; ?>" alt="<?php echo htmlspecialchars($list['categories'], ENT_QUOTES, 'UTF-8'); ?>" />
						</div>
						<div class="featured-content text-left box-shadow">
							<!-- featured-content -->
							<div class="post-title featured-title text-center">
								<h5><a href="products/<?php echo make_slug($list['categories']); ?>"><?php echo $list['categories']; ?></a></h5>
							</div>
							<div class="post-meta pb-10"><!-- post-meta --></div>
							<!-- post-meta end -->
							<div class="post-desc featured-desc pt-15 text-center">
								<a class="cmt-btn cmt-btn-size-xs cmt-btn-shape-square cmt-icon-btn-right cmt-btn-bgcolor-darkgrey" href="contact-us">INQUIRY NOW <i class="ti ti-angle-double-right"></i></a>
								<a class="cmt-btn cmt-btn-size-xs cmt-btn-shape-square cmt-icon-btn-right cmt-btn-bgcolor-darkgrey" href="products/<?php echo make_slug($list['categories']); ?>">VIEW ALL<i class="ti ti-angle-double-right"></i></a>
							</div>
						</div>
						<!-- featured-content end -->
					</div>
					<!-- featured-imagebox-post end -->
				</div>
				<?php } ?>
				
			</div>
			<!-- row end -->
		</div>
	</section>

    <!--about-section end-->
    </div><!--site-main end-->
    <!--footer start-->
    <?php require('includes/footer.php'); ?>
    <!--footer end-->