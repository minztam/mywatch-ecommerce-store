<?php
// Add custom Theme Functions here
//Bài viết liên quan
function chowordpress_baivietlienquan($content) {
  if (is_single()) {
    $content .= "<div class='clearfix'></div>";
    global $post;
    $categories = get_the_category($post->ID);
    if ($categories) {
      $category_ids = array();
      foreach($categories as $individual_category) $category_ids[] = $individual_category->term_id;
      $args=array(
        'category__in' => $category_ids,
        'post__not_in' => array($post->ID),
        'posts_per_page'=> 3, // Number of related posts that will be shown.
        'caller_get_posts'=>1
      );

      $my_query = new wp_query( $args );
      if( $my_query->have_posts() ) { 		
        $content .= '<div id="related_posts"><h3>Bài viết liên quan</h3><ul>';
        while( $my_query->have_posts() ) {
            		$my_query->the_post();
          $content .= '
            <li class="col large-4">
              <div class="relatedthumb">
                <a href="' . get_the_permalink() .'">'. get_the_post_thumbnail().'</a>
              </div>
                  		<div class="relatedcontent">
                      		<h3>
                      			<a href="'. get_the_permalink().'">'. get_the_title().'</a>
                      		</h3>
                        	</div>
                      </li>';
        } //End while
        $content .= "</ul></div> 
        <div class='clearfix'></div>";
      } //End if
    } //End if
  }
  return $content;
}
add_filter ('the_content', 'chowordpress_baivietlienquan', 0);

// Thêm Comment Facebook vào bài viết - https://chowordpress.com
function chowordpress_comment_facebook_post($atts) {
    ob_start();
echo '<div id="fb-root"></div> <script async defer crossorigin="anonymous" src="https://connect.facebook.net/vi_VN/sdk.js#xfbml=1&version=v9.0&appId=289906475695671&autoLogAppEvents=1" nonce="LGoPAhzB"></script>';
echo '<div class="fb-comments" data-href="'.get_the_permalink().'" data-width="100%" data-numposts="5"></div>';
return ob_get_clean();

}
add_shortcode('chowordpressfacebookcomment', 'chowordpress_comment_facebook_post');

// Link: https://chowordpress.com/huong-dan-chen-noi-dung-vao-trang-chi-tiet-san-pham-woocommerce.html
function add_custom_box_chowordpress() {
   echo do_shortcode('[block id="block-custom"]');
}
add_action('woocommerce_single_product_summary', 'add_custom_box_chowordpress', 36);