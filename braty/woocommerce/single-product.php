<?php
// Захист від прямого доступу до файлу
defined('ABSPATH') || exit;

// Підключення хедера магазину
get_header('shop'); ?>

<section class="single-product">
    <div class="container">
        <?php 
        // Хук для виведення контенту перед основним блоком товару (наприклад, хлібних крихт або повідомлень)
        do_action('woocommerce_before_main_content'); 
        ?>
        
        <?php 
        // Стандартний цикл WordPress для виведення поточного запису (товару)
        while (have_posts()): the_post(); ?>

            <div id="product-<?php the_ID(); ?>" <?php wc_product_class(); ?>>
                <div class="custom-product-summary">
                    <div class="col-md-5">
                        <?php
                        // Отримання ID головного зображення та ID зображень з галереї товару
                        $main_image_id = $product->get_image_id();
                        $gallery_images_ids = $product->get_gallery_image_ids();

                        $all_image_ids = $gallery_images_ids;
                        // Додаємо головне зображення на початок масиву зображень галереї, якщо воно існує
                        if ($main_image_id) {
                            array_unshift($all_image_ids, $main_image_id);
                        }

                        // Якщо у товару є хоча б одне зображення
                        if (! empty($all_image_ids)) : ?>

                            <!-- Головний слайдер зображень товару -->
                            <div id="productMainImage" class="swiper-container product-main-slider text-center position-relative">
                                <div class="swiper-wrapper">
                                    <?php
                                    // Виведення кожного зображення як окремого слайду
                                    foreach ($all_image_ids as $image_id) {
                                        echo '<div class="swiper-slide" style="cursor: zoom-in;">';
                                        echo wp_get_attachment_image($image_id, 'full', false, array('class' => 'img-fluid product-img--single', 'alt' => 'Product Image'));
                                        echo '</div>';
                                    }
                                    ?>
                                </div>

                                <!-- Навігація головного слайдера (стрілки вліво/вправо) -->
                                <div class="swiper-navigation-single-product">
                                    <div class="swiper-button-prev swiper-single-product-prev"></div>
                                    <div class="swiper-button-next swiper-single-product-next"></div>
                                </div>
                            </div>

                            <?php 
                            // Якщо зображень більше одного, виводимо слайдер мініатюр
                            if (count($all_image_ids) > 1) : ?>
                                <div id="productImageSlider" class="swiper-container product-thumbs-slider">
                                    <div class="swiper-wrapper">
                                        <?php
                                        // Виведення мініатюр
                                        foreach ($all_image_ids as $image_id) {
                                            echo '<div class="swiper-slide">';
                                            echo wp_get_attachment_image($image_id, 'thumbnail', false, array('class' => 'product-img', 'alt' => 'Product Thumbnail'));
                                            echo '</div>';
                                        }
                                        ?>
                                    </div>
                                </div>
                                <div class="single-product-pagination"></div>
                            <?php endif; ?>

                            <!-- Прихований контейнер для плагіна LightGallery (для збільшення фото при кліку) -->
                            <div id="lightgallery-hidden-container" style="display:none;">
                                <?php
                                foreach ($all_image_ids as $image_id) {
                                    $src_large = wp_get_attachment_image_src($image_id, 'large');
                                    if ($src_large) {
                                        echo "<div data-src='" . esc_url($src_large[0]) . "'></div>";
                                    }
                                }
                                ?>
                            </div>

                        <?php else : ?>
                            <!-- Заглушка, якщо у товару немає жодного зображення -->
                            <div id="productMainImage" class="text-center position-relative">
                                <?php
                                echo '<img src="' . wc_placeholder_img_src() . '" class="img-fluid product-img--single" alt="Main Product Image">';
                                ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="product-info">
                        <?php 
                        // Кастомні хуки для виведення різної інформації про товар
                        do_action('custom_single_product_meta'); 
                        ?>
                        
                        <div class="title-product">
                            <?php
                            // Виведення назви та ваги товару
                            do_action('custom_single_product_title');
                            do_action('custom_single_product_weight');
                            ?>
                        </div>
                        
                        <?php
                        // Відображення блоку зі знижкою та додаткової інформації
                        display_discounted_price_block();
                        do_action('custom_single_product_additional_info');

                        global $product;

                        // Перевірка на варіативний товар (наразі блок порожній, можливо для майбутньої логіки)
                        if ($product && $product->is_type('variable')) {
                        } else {
                        ?>
                            <div class="rating-price">
                                <div class="price-description">
                                    <?php
                                    // Виведення ціни та короткого опису
                                    do_action('custom_single_product_price');
                                    do_action('custom_single_product_excerpt');
                                    ?>
                                </div>
                                <?php 
                                // Виведення рейтингу товару
                                do_action('custom_single_product_rating'); 
                                ?>
                            </div>

                            <!-- Блок інформації про алергени -->
                            <div class="product-allergens">
                                <?php
                                // Отримання списку алергенів через кастомне поле (ACF)
                                $allergens = get_field('allergens');

                                if (!empty($allergens)) {
                                    // Кнопка для розгортання списку алергенів
                                    echo '<label class="product-allergens-toggle">' .
                                        '<svg width="10" height="6" viewBox="0 0 10 6" fill="none" xmlns="http://www.w3.org/2000/svg">' .
                                        '<path d="M9.74792 0.563049L4.87396 5.43701L0 0.563049H9.74792Z" fill="#B5B5B5"/>' .
                                        '</svg>' .
                                        esc_html(' Алергени') .
                                        '</label>' .
                                        '<div class="product-allergens-content" style="display: none;">' .
                                        '<ul>';

                                    // Розбиваємо рядок алергенів на масив і виводимо як елементи списку
                                    $allergens = explode(',', $allergens);
                                    foreach ($allergens as $allergen) {
                                        $allergen = trim($allergen);
                                        echo '<li>' . $allergen . '</li>';
                                    }

                                    echo '</ul>' .
                                        '</div>';
                                }
                                ?>
                            </div>
                        <?php
                        }

                        // Кнопка додавання до кошика та інші стандартні елементи WooCommerce
                        do_action('custom_single_product_add_to_cart');
                        do_action('woocommerce_single_product_summary');
                        ?>
                    </div>
                </div>

                <?php
                // Хук після виведення основної інформації про товар (наприклад, для повного опису чи табів)
                do_action('woocommerce_after_single_product_summary');
                ?>
            </div>

        <?php endwhile; ?>

    </div>
</section>

<!-- Секція Cross-sell / Додаткових товарів -->
<sections class="add-to-order-single">
    <div class="container">
        <?php
        // Отримання рекомендованих товарів через кастомну функцію
        $additional_products = get_additional_products();
        
        if (!empty($additional_products)) :
        ?>
            <h2><?php echo esc_html('Додати до замовлення:'); ?></h2>
            <div class="additional-products-slider">
                <div class="swiper-container swiper-add-to-order-single">
                    <div class="swiper-wrapper">
                        <?php 
                        // Цикл для виведення кожного додаткового товару в слайдері
                        foreach ($additional_products as $additional_product) : ?>
                            <div class="swiper-slide product-item">
                                <div class="product-item-img">
                                    <?php echo $additional_product->get_image(); ?>
                                </div>
                                <div class="product-item-info">
                                    <div class="title-price">
                                        <p class="product-item-title">
                                            <?php echo $additional_product->get_name(); ?>
                                            <?php if ($additional_product->get_weight()) : ?>
                                                <span><?php echo $additional_product->get_weight() . ' г'; ?></span>
                                            <?php endif; ?>
                                        </p>
                                        <div class="product-item-price">+<?php echo $additional_product->get_price_html(); ?></div>
                                    </div>

                                    <div class="product-item-add-to-cart">
                                        <?php
                                        // Перевірка, чи вже додано цей додатковий товар до кошика
                                        $product_id = $additional_product->get_id();
                                        $product_in_cart = false;
                                        $cart = WC()->cart->get_cart();

                                        foreach ($cart as $cart_item_key => $values) {
                                            $_product = $values['data'];
                                            if ($_product->get_id() == $product_id) {
                                                $product_in_cart = true;
                                                break;
                                            }
                                        }

                                        // Зміна вигляду кнопки залежно від того, чи товар у кошику
                                        if ($product_in_cart) {
                                        ?>
                                            <a href="<?php echo esc_url(wc_get_cart_url()); ?>" class="product-item-button view-cart-button">
                                                <?php echo esc_html('Дивитися кошик') . ' <svg width="17" height="16" viewBox="0 0 17 16" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M16.7071 7.57085C17.0976 7.96137 17.0976 8.59454 16.7071 8.98506L10.3431 15.349C9.95262 15.7395 9.31946 15.7395 8.92893 15.349C8.53841 14.9585 8.53841 14.3253 8.92893 13.9348L14.5858 8.27795L8.92893 2.6211C8.53841 2.23058 8.53841 1.59741 8.92893 1.20689C9.31946 0.816362 9.95262 0.816362 10.3431 1.20689L16.7071 7.57085ZM0 7.27795L16 7.27795V9.27795L0 9.27795L0 7.27795Z" fill="#B5B5B5"/>
</svg>
'; ?>
                                            </a>
                                        <?php
                                        } else {
                                        ?>
                                            <a href="?add-to-cart=<?php echo $product_id; ?>" class="product-item-button add-to-cart-button">
                                                <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/button-cart.svg" alt="Кошик">
                                                <?php echo esc_html('В Корзину'); ?>
                                            </a>
                                        <?php
                                        }
                                        ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <!-- Навігація слайдера додаткових товарів -->
                <div class="swiper-navigation">
                    <div class="swiper-button-prev swiper-add-to-order-single-prev"></div>
                    <div class="swiper-button-next swiper-add-to-order-single-next"></div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</sections>

<!-- Секція відгуків -->
<section class="reviews-single">
    <div class="container">

        <?php
        // Отримання 5 останніх підтверджених відгуків (коментарів) для поточного товару
        $product_id = get_the_ID();
        $args = array(
            'post_id' => $product_id, 
            'status' => 'approve', 
            'number' => 5, 
        );
        $reviews = get_comments($args);
        
        if ($reviews) {
        ?>
            <!-- Слайдер відгуків -->
            <div class="client-comments-wrapper swiper-container swiper-comment">
                <h3><?php echo esc_html('Відгуки'); ?></h3>
                <div class="swiper-wrapper">
                    <?php foreach ($reviews as $review) : ?>
                        <div class="swiper-slide comment-client">
                            <!-- Контент відгуку -->
                            <div class="client-info">
                                <div class="buyer-info">
                                    <p class="client-name"><?php echo $review->comment_author; ?></p>
                                </div>

                                <div class="rating-date">
                                    <p class="date"><?php echo get_comment_date('m.d.Y', $review->comment_ID); ?></p>
                                    <?php
                                    // Отримання зіркового рейтингу (з мета-даних коментаря)
                                    $rating = intval(get_comment_meta($review->comment_ID, 'rating', true));
                                    $star_color_class = ($rating > 0) ? 'purple' : 'gray';
                                    ?>
                                    <div class="rating">
                                        <div class="stars">
                                            <?php
                                            // Виведення 5 зірок (заповнені або порожні залежно від рейтингу)
                                            for ($i = 1; $i <= 5; $i++) {
                                                if ($i <= $rating) {
                                                    echo '<span class="comment-star-rating ' . $star_color_class . '">&#9733;</span>'; // Повна зірка
                                                } else {
                                                    echo '<span class="comment-star ' . $star_color_class . '">&#9733;</span>'; // Порожня зірка
                                                }
                                            }
                                            ?>
                                        </div>
                                    </div>
                                </div>

                                <?php 
                                // Логіка обрізки довгого відгуку (більше 150 символів) та додавання кнопки "Детальніше"
                                if (strlen($review->comment_content) > 150) : ?>
                                    <div class="comment-container">
                                        <p class="comment"><?php echo substr($review->comment_content, 0, 150); ?><span class="comment-overflow"><?php echo substr($review->comment_content, 150); ?></span></p>
                                        <button class="show-more-btn"><?php echo esc_html('Детальніше'); ?></button>
                                    </div>
                                <?php else : ?>
                                    <p class="comment"><?php echo $review->comment_content; ?></p>
                                <?php endif; ?>

                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="reviews-slider__pagination"></div>
            </div>
        <?php
        }
        ?>

        <!-- Кнопка розгортання форми для залишення відгуку -->
        <div class="show-review-block">
            <a id="show-review-form"><?php echo esc_html('▾ Залишити відгук'); ?></a>
        </div>

        <!-- Кастомна форма для залишення відгуку -->
        <form id="custom-review-form" method="post">
            <h3><?php echo esc_html('Залишити відгук'); ?></h3>

            <!-- Блок вибору рейтингу -->
            <div class="rating">
                <label class="your-rating"><?php echo esc_html("Ваша оцінка"); ?></label>
                <div id="rating-stars">
                    <?php for ($i = 1; $i <= 5; $i++) { ?>
                        <span class="star" data-rating="<?php echo $i; ?>">&#9733;</span>
                    <?php } ?>
                </div>
                <!-- Приховане поле, куди за допомогою JS записується обраний бал -->
                <input type="hidden" name="rating" id="custom-rating" required>
            </div>

            <!-- Поля імені та телефону -->
            <div class="one-line">
                <p>
                    <label for="custom-name"><?php echo esc_html("Ім'я"); ?></label>
                    <input type="text" name="custom_name" id="custom-name" placeholder="Введіть ваше ім'я" required>
                </p>

                <p>
                    <label for="custom-phone"><?php echo esc_html('Номер телефону'); ?></label>
                    <input type="tel" name="custom_phone" id="custom-phone" placeholder="+38(0ХХ) ХХХ ХХ ХХ" required>
                </p>
            </div>

            <!-- Поле самого коментаря -->
            <p>
                <label for="custom-comment"><?php echo esc_html('Ваш відгук'); ?></label>
                <textarea name="custom_comment" id="custom-comment" placeholder="Введіть ваш коментар"></textarea>
            </p>

            <!-- Приховане поле з ID товару, до якого залишається відгук -->
            <input type="hidden" name="product_id" value="<?php echo get_the_ID(); ?>">
            <p class="save-info"></p>
            <p class="form-submit">
                <input type="submit" name="submit_custom_review" value="<?php echo esc_html('Надіслати відгук'); ?>">
            </p>
        </form>

    </div>
</section>

<!-- Секція схожих пропозицій (Up-sells) -->
<section class="similar-section">
    <div class="container">
        <?php
        // Отримуємо всі категорії поточного товару
        $categories = wp_get_post_terms(get_the_ID(), 'product_cat');
        if ($categories) {
            $category_ids = array();
            foreach ($categories as $category) {
                $category_ids[] = $category->term_id;
            }

            // Налаштовуємо запит (WP_Query) для отримання 5 випадкових товарів із цих же категорій
            $args = array(
                'post_type' => 'product',
                'posts_per_page' => 5, 
                'orderby' => 'rand',
                'tax_query' => array(
                    array(
                        'taxonomy' => 'product_cat',
                        'field' => 'id',
                        'terms' => $category_ids,
                        'operator' => 'IN'
                    )
                )
            );

            $similar_products = new WP_Query($args);

            // Якщо схожі товари знайдені - виводимо їх у слайдері
            if ($similar_products->have_posts()) : ?>
                <h3><?php echo 'Cхожі пропозиції'; ?></h3>
                <div class="swiper-container swiper-similar">
                    <div class="swiper-wrapper">
                        <?php while ($similar_products->have_posts()) : $similar_products->the_post(); ?>
                            <div class="swiper-slide">
                                <?php 
                                // Підключення стандартного шаблону картки товару WooCommerce
                                wc_get_template_part('content', 'product'); 
                                ?>
                            </div>
                        <?php endwhile; ?>
                    </div>
                </div>
                <!-- Навігація слайдера схожих товарів -->
                <div class="swiper-navigation-similar">
                    <div class="swiper-button-prev swiper-similar-prev"></div>
                    <div class="swiper-button-next swiper-similar-next"></div>
                </div>
                <?php 
                // Відновлюємо глобальні змінні запису, щоб не зламати подальшу логіку
                wp_reset_postdata(); 
                ?>
        <?php endif;
        }
        ?>
    </div>
</section>

<?php 
// Підключення футера магазину
get_footer('shop'); 
?>