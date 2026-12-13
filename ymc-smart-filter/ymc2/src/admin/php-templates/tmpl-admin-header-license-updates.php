<?php 

defined( 'ABSPATH' ) || exit;

global $post_new_file, $post_type_object, $post; ?>

<div class='ymc-admin-toolbar'>
    <div class="admin-toolbar-inner">
        <div class='logo'><img src='<?php echo esc_url(YMC_PLUGIN_URL) ?>assets/images/icon-50x50.svg' alt='YNC Logo'></div>
        <div class="info-bar">
            <a class="information" href="<?php echo esc_url('https://github.com/YMC-22/Filter-Grids') ?>"
               target="_blank">
                <i class="fa-solid fa-circle-info"></i>
                <?php esc_html_e('Documentation', 'ymc-smart-filter'); ?></a>
                <span class="ymc-header-version" title="Plugin Version">
                  <span class="ymc-header-version__dot" aria-hidden="true"></span>
                  <span class="ymc-header-version__text">v<?php echo esc_html( YMC_VERSION ); ?></span>
               </span>
        </div>
    </div>
</div>

 <!-- Remove this block Survey  -->
<div class="ymc-header-bar" style="margin: 15px 0 0; padding-top: 15px;">
   <?php  
   $ymc_survey_dismissed = get_user_meta( get_current_user_id(), 'ymc_survey_2026_dismissed', true );

   if ( isset( $_GET['ymc_dismiss_survey'] ) && '1' === $_GET['ymc_dismiss_survey'] && check_admin_referer( 'ymc_dismiss_survey_nonce' ) ) {
      update_user_meta( get_current_user_id(), 'ymc_survey_2026_dismissed', '1' );
      $ymc_survey_dismissed = '1';
   }

   if ( '1' !== $ymc_survey_dismissed ) :
      $ymc_dismiss_url = wp_nonce_url(
         add_query_arg( 'ymc_dismiss_survey', '1' ),
         'ymc_dismiss_survey_nonce'
      );
      ?>
      <div class="ymc-survey-banner" role="region" aria-label="<?php esc_attr_e( 'YMC Filter Community Survey', 'ymc-smart-filter' ); ?>">
         <div class="ymc-survey-banner__inner">
            <div class="ymc-survey-banner__content">
               <div class="ymc-survey-banner__icon" aria-hidden="true">
                  <i class="fa-solid fa-clipboard-question"></i>
               </div>
               <div class="ymc-survey-banner__text">
                  <div class="ymc-survey-banner__title-row">
                     <strong class="ymc-survey-banner__title">
                        <?php esc_html_e( 'Help shape the future of YMC Filter!', 'ymc-smart-filter' ); ?>
                     </strong>
                     <span class="ymc-survey-banner__badge">
                        <?php esc_html_e( 'Community Survey', 'ymc-smart-filter' ); ?>
                     </span>
                  </div>
                  <p class="ymc-survey-banner__desc">
                     <?php esc_html_e( "We're exploring new features and optional add-ons (such as Custom Fields & ACF filtering) to make YMC Filter even better. Share your thoughts in a quick 2-minute survey.", 'ymc-smart-filter' ); ?>
                  </p>
               </div>
            </div>

            <div class="ymc-survey-banner__actions">
               <span class="ymc-survey-banner__time">
                  <i class="fa-regular fa-clock" aria-hidden="true"></i>
                  <?php esc_html_e( '2 min', 'ymc-smart-filter' ); ?>
               </span>
               <a href="<?php echo esc_url( 'https://tally.so/r/OQABMk?source=plugin' ); ?>"
                  class="ymc-survey-banner__btn"
                  target="_blank"
                  rel="noopener noreferrer">
                  <?php esc_html_e( 'Take 2-Minute Survey', 'ymc-smart-filter' ); ?>
                  <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
               </a>
               <a href="<?php echo esc_url( $ymc_dismiss_url ); ?>"
                  class="ymc-survey-banner__dismiss"
                  aria-label="<?php esc_attr_e( 'Dismiss survey notice', 'ymc-smart-filter' ); ?>">
                  <span><?php esc_html_e( 'Dismiss', 'ymc-smart-filter' ); ?></span>
                  <i class="fa-solid fa-xmark" aria-hidden="true"></i>
               </a>
            </div>
         </div>
      </div>
   <?php endif; ?>
</div>
<!-- End -->
