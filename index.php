<?php get_header(); ?>

<!-- Announcement Bar -->
<div class="announcement-bar">
    <p><?php the_field('announcement_text'); ?></p>
</div>

<!-- Header -->
<header class="header">
    <div class="header-left">☰</div>

    <div class="header-center">
        <span class="logo">SHOP.CO</span>
    </div>

    <div class="header-right">
        <span>🔍</span>
        <span>🛒</span>
    </div>
</header>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-text">
        <h1><?php the_field('hero_heading'); ?></h1>
        <p><?php the_field('hero_description'); ?></p>
        <button>Shop Now</button>
    </div>

    <div class="hero-image">
        <?php 
            $image = get_field('hero_image'); 
            if($image): 
        ?>
            <img src="<?php echo $image; ?>" alt="Hero Image">
        <?php endif; ?>
    </div>
</section>


<!-- Products Section -->
<section class="products">
    <h2>NEW ARRIVALS</h2>

    <div class="product-grid">

        <!-- Product 1 -->
        <div class="product-card">
            <?php $img1 = get_field('product_1_image'); ?>
            <?php if($img1): ?>
                <img src="<?php echo esc_url($img1); ?>">
            <?php endif; ?>
            <h3><?php the_field('product_1_name'); ?></h3>
            <p><?php the_field('product_1_price'); ?></p>
        </div>

        <!-- Product 2 -->
        <div class="product-card">
            <?php $img2 = get_field('product_2_image'); ?>
            <?php if($img2): ?>
                <img src="<?php echo esc_url($img2); ?>">
            <?php endif; ?>
            <h3><?php the_field('product_2_name'); ?></h3>
            <p><?php the_field('product_2_price'); ?></p>
        </div>

        <!-- Product 3 -->
        <div class="product-card">
            <?php $img3 = get_field('product_3_image'); ?>
            <?php if($img3): ?>
                <img src="<?php echo esc_url($img3); ?>">
            <?php endif; ?>
            <h3><?php the_field('product_3_name'); ?></h3>
            <p><?php the_field('product_3_price'); ?></p>
        </div>

        <!-- Product 4 -->
        <div class="product-card">
            <?php $img4 = get_field('product_4_image'); ?>
            <?php if($img4): ?>
                <img src="<?php echo esc_url($img4); ?>">
            <?php endif; ?>
            <h3><?php the_field('product_4_name'); ?></h3>
            <p><?php the_field('product_4_price'); ?></p>
        </div>

    </div>
</section>


<!-- Brands Section -->
<section class="brands">
    <img src="https://via.placeholder.com/100x40?text=ZARA">
    <img src="https://via.placeholder.com/100x40?text=GUCCI">
    <img src="https://via.placeholder.com/100x40?text=PRADA">
    <img src="https://via.placeholder.com/100x40?text=CALVIN">
    <img src="https://via.placeholder.com/100x40?text=NIKE">
</section>



<section class="top-selling">
    <h2>TOP SELLING</h2>

    <div class="product-grid">

        <div class="product-card">
            <img src="https://picsum.photos/200?5">
            <h3>Vertical Striped Shirt</h3>
            <p>$212</p>
        </div>

        <div class="product-card">
            <img src="https://picsum.photos/200?6">
            <h3>Courage Graphic T-shirt</h3>
            <p>$145</p>
        </div>

        <div class="product-card">
            <img src="https://picsum.photos/200?7">
            <h3>Loose Fit Bermuda Shorts</h3>
            <p>$80</p>
        </div>

        <div class="product-card">
            <img src="https://picsum.photos/200?8">
            <h3>Faded Skinny Jeans</h3>
            <p>$210</p>
        </div>

    </div>
</section>

<?php get_footer(); ?>