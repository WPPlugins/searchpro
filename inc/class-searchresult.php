<?php
if (!class_exists('sproSearchResult')) {
    class sproSearchResult {
        function __construct() {
            add_action('rest_api_init', [$this, 'register_rout']);
        }
    
        function register_rout() {
            register_rest_route( 'searchpro/v1', '/query', array(
                'methods' => 'POST',
                'callback' => [$this, 'routecallback'],
              ) );
        }
    
        function routecallback(WP_REST_Request $data) {
            $s_query = sanitize_text_field(trim($data->get_param( 'query' )));
            $query_args = array( 's' => $s_query );
            $query = new WP_Query( $query_args );

            preg_match_all('/#/', $s_query, $hastag);
            preg_match_all('/@/', $s_query, $hasauthor);
            preg_match_all('/^\$/', $s_query, $hascategory);

            // var_dump(count($hascategory[0]));
            
            if (count($hastag[0]) > 0) {
                $tags = get_tags(array(
                    'search'        => str_ireplace('#', '', $s_query),
                    'hide_empty'    => true
                ));
                $i = 0;

                foreach ($tags as $key => $tag) {
                    $tag = (array) $tag;
                    $tags[$i] = $tag;
                    $tags[$i]['post_type'] = 'tag';
                    $tags[$i]['url'] = get_tag_link($tag['term_id']);
                    $i++;
                }

                return $tags;
            } elseif (count($hasauthor[0]) > 0) {
                $authors = new WP_User_Query(array(
                    'search'        => '*'.str_ireplace('@', '', $s_query).'*',
                    'fields'        => ['ID', 'display_name', 'user_nicename'],
                    'hide_empty'    => true,
                ));
                $i = 0;
                $authorArr = [];

                foreach ($authors->get_results() as $author) {
                    $author = (array) $author;
                    $author_posts = count_user_posts($author['ID']);
                    if ($author_posts > 0) {
                        $author['post_type'] = 'user';
                        $author['user_url'] = get_author_posts_url($author['ID']);
                        $author['avatar'] = get_avatar_url($author['ID'], ['size' => '50']);
                        $author['count'] = $author_posts;
                        array_push($authorArr, $author);
                    }
                }

                return $authorArr;
            } elseif (count($hascategory[0]) > 0) {
                $categories = get_categories([
                    'search'        => str_ireplace('$', '', $s_query),
                    'hide_empty'    => false
                ]);
                $i = 0;
                $catArr = [];
                foreach ($categories as $category) {
                    $category = (array) $category;
                    $term_link = get_term_link($category['term_id']);

                    if (!is_wp_error($term_link)) {
                        $category['term_link'] = $term_link;
                    }
                    
                    array_push($catArr, $category);
                }

                return $catArr;
                
            }  else {
                $posts = $query->posts;
                $i = 0;
        
                foreach ($posts as $key => $post) {
                    $post = (array) $post;
                    $matched = '<span class="matched">'.$s_query.'</span>';
                    $post['post_title'] = str_ireplace($s_query, $matched, $post['post_title']);
                    unset($post['post_content']);
                    if ($post['post_type'] == 'product') {
                        global $woocommerce;
                        $currency = get_woocommerce_currency_symbol();
                        $price = get_post_meta( $post['ID'], '_regular_price', true);
                        $sale = get_post_meta( $post['ID'], '_sale_price', true);
        
                        if ($sale) {
                            $HTMLprice = '<del>' . esc_html($currency . $price) . '</del> ' . esc_html($currency . $sale);
                        } else {
                            $HTMLprice = esc_html($currency . $price);
                        }
                        $post['price_html'] = $HTMLprice;
                        $post['featured_img'] = get_the_post_thumbnail_url($post['ID'], 'woocommerce_gallery_thumbnail');
                    }
                    $posts[$i] = $post;
                    $i++;
                }
                return $posts;
            }
        }
    }
    new sproSearchResult();
}