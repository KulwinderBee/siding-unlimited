<?php
/**
 * Theme functions and definitions.
 */

 function enqueue_slick_slider_assets() {
    // Slick CSS
    wp_enqueue_style(
        'slick-css',
        'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css',
        array(),
        '1.8.1'
    );

    wp_enqueue_style(
        'slick-theme-css',
        'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css',
        array('slick-css'),
        '1.8.1'
    );

    // Slick JS
    wp_enqueue_script(
        'slick-js',
        'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js',
        array('jquery'),
        '1.8.1',
        true
    );
}
add_action('wp_enqueue_scripts', 'enqueue_slick_slider_assets');



// Change 'Add to basket' button text on shop and archive pages
add_filter('woocommerce_product_add_to_cart_text', 'custom_add_to_cart_text'); 
add_filter('woocommerce_product_single_add_to_cart_text', 'custom_add_to_cart_text'); 

function custom_add_to_cart_text() {
    return __('ADICIONAR AO CARRINHO', 'woocommerce'); // Change 'Buy Now' to whatever text you prefer
}

// Change "Add to cart" button text to "Select Options" for variable products
add_filter('woocommerce_product_add_to_cart_text', 'custom_woocommerce_product_add_to_cart_text', 20, 2);
add_filter('woocommerce_product_single_add_to_cart_text', 'custom_woocommerce_product_add_to_cart_text', 20, 2);

function custom_woocommerce_product_add_to_cart_text($text, $product) {
    if ($product->is_type('variable')) {
        return __('SELECIONE OPÇÕES', 'woocommerce');
    }
    return $text;
}


function custom_shortcode_for_slider() {
    ob_start();
    ?>    
    <section id="yoga-programs-section">
      <div class="yoga-slider">
        <?php
        $qry = array(
            'post_type'      => 'yaglo_class',
            'posts_per_page' => -1,
            'order'          => 'DESC',
        );

        $custom_query = new WP_Query($qry);

        if ($custom_query->have_posts()) :
            while ($custom_query->have_posts()) : $custom_query->the_post();
                $class_url = get_post_meta(get_the_ID(), 'class_url', true);
                $post_url = !empty($class_url) ? $class_url : get_permalink();
                ?>
                <div class="yoga-card">
                    <img src="<?php echo get_the_post_thumbnail_url(); ?>" alt="<?php the_title(); ?>" class="yoga-img">
                    <div class="yoga-content">
                       <a href="<?php echo esc_url($post_url); ?>">
                            <h3 class="yoga-title"><?php the_title(); ?></h3>
                        </a>
                        <p class="yoga-desc"><?php echo get_the_excerpt(); ?></p>
                        <a href="<?php echo esc_url($post_url); ?>" class="yoga-link">SABER MAIS <span>›</span></a>
                    </div>
                </div>
                <?php
            endwhile;
            wp_reset_postdata();
        endif;
        ?>
      </div>
    </section>
    <?php
    return ob_get_clean();
}
add_shortcode('classes_slider','custom_shortcode_for_slider');


function custom_css_in_footer(){
?>
<style>
      #yoga-programs-section {
  padding: 40px 20px;
  background-color: #fff;
}

#yoga-programs-section .yoga-container {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
  gap: 24px;
  max-width: 1200px;
  margin: 0 auto;
}

#yoga-programs-section .yoga-card {
    background: #fff;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    transition: transform 0.3s ease;
    height: 580px;
}

#yoga-programs-section .yoga-card:hover {
  transform: translateY(-4px);
}

#yoga-programs-section .yoga-img {
    width: 100%;
    height: 350px;
    display: block;
    border-top-right-radius: 40px;
    object-fit: cover;
}

#yoga-programs-section .yoga-content {
    padding: 20px;
    flex-grow: 1;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    border: 1px solid #e2e2e2;
    border-bottom-left-radius: 25px;
}

#yoga-programs-section .yoga-title {
  font-size: 1.2rem;
  margin: 0 0 10px;
  font-weight: 600;
  color: #333;
}

#yoga-programs-section .yoga-desc {
  font-size: 0.95rem;
  color: #666;
  flex-grow: 1;
}

#yoga-programs-section .yoga-link {
  margin-top: 20px;
  font-size: 0.95rem;
  font-weight: 600;
  color: #00695c;
  text-decoration: none;
  display: inline-flex;
  align-items: center;
  transition: color 0.3s ease;
}

#yoga-programs-section .yoga-link span {
  margin-left: 6px;
  font-size: 1.2rem;
}

#yoga-programs-section .yoga-link:hover {
  color: #004d40;
}
 .yoga-slider .yoga-card {
            padding: 10px;
        }
        #yoga-programs-section .yoga-desc {
    padding-top: 0px;
    margin: 0px;
    padding-top: 10px;
}
</style>
<script>
      jQuery(document).ready(function($){
            $('.yoga-slider').slick({
                slidesToShow: 3,
                slidesToScroll: 1,
                infinite: true,
                autoplay: true,
                autoplaySpeed: 3000,
                dots: true,
                arrows: false,
                responsive: [
                    {
                        breakpoint: 1024,
                        settings: {
                            slidesToShow: 2
                        }
                    },
                    {
                        breakpoint: 600,
                        settings: {
                            slidesToShow: 1
                        }
                    }
                ]
            });
        });
</script>
<?php
}
add_action('wp_footer', 'custom_css_in_footer');


function classes_add_meta_boxes() {
    add_meta_box(
        'classes_meta_box',
        'Classes Details', 
        'classes_meta_box_callback',
        'yaglo_class',
        'normal',
        'default'
    );
}
add_action('add_meta_boxes', 'classes_add_meta_boxes');

function classes_meta_box_callback($post) {
    $class_url = get_post_meta($post->ID, 'class_url', true);
    ?>
    <div style="display: flex; flex-direction: column; gap: 8px;">
        <label for="class_url" style="font-weight: bold;">Class URL:</label>
        <input
            type="text"
            name="class_url"
            id="class_url"
            value="<?php echo esc_attr($class_url); ?>"
            style="width: 100%; border-radius: 6px; border: 1px solid #ccc;"
        />
    </div>
    <?php
}


function save_class_meta($post_id) {
    if (array_key_exists('class_url', $_POST)) {
        update_post_meta(
            $post_id,
            'class_url',
            sanitize_text_field($_POST['class_url'])
        );
    }
}
add_action('save_post_yaglo_class', 'save_class_meta');
