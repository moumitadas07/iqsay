<?php 
/* Template Name:home */
get_header();
?>
<?php
if (have_rows('accessibility_section')):
while (have_rows('accessibility_section')) : the_row();
    $title = get_sub_field('title');
    $description = get_sub_field('description');
    $banner_image = get_sub_field('banner_image');
    $arrow_icon = get_sub_field('arrow_icon');
?>               
<section class="iqsay animated-section desktop_version">
        <div class="container">
            <div class="alpha_one">
            <h1><?php echo $title; ?></h1>
                    <?php echo $description; ?>
                    <div class="buttons">
                    <?php   
                        $start = get_sub_field('start_free_scan');
                        if ($start):
                        $start_url = $start['url'];
                        $start_title = $start['title'] ?: 'Get conneqted';
                        $start_target = $start['target'] ?: '_self';
                    ?>
                        <a href="<?php echo esc_url($start_url);?>" class="btn free"><?php echo $start_title ?></a>
                    <?php endif;?>
                    <?php 
                    $talktoteam = get_sub_field('talk_to_team');
                    if ($talktoteam):
                            $talktoteam_url = $talktoteam['url'];
                            $talktoteam_title = $talktoteam['title'] ?: 'Get conneqted';
                            $talktoteam_target = $talktoteam['target'] ?: '_self';
                    ?>
                        <a href="<?php echo esc_url($talktoteam_url);?>" class="btn team"><?php echo $talktoteam_title;?></a>
                    <?php endif;?>        
                    </div>
                </div>
                <div class="alpha_two">
                    <img src="<?php echo esc_url($banner_image['url']);?>" alt="<?php echo esc_attr($banner_image['alt']); ?>">
                </div>
                <div class="ban_arrow">
                    <a href="#helpgrow" class="scrol_top"><img src="<?php echo esc_url($arrow_icon['url']);?>" width="16" height="64" alt="<?php esc_attr($arrow_icon['alt']);?>"></a>
                </div>
            </div>
    </section>
  
    <!-- iqsay desktop version end -->
    <!-- iqsay mobile version start -->
    <section class="iqsay animated-section mobile_version">
        <div class="container">
            <div class="alpha_one">
                <h1><?php echo $title; ?></h1>
                <img src="<?php echo esc_url($banner_image['url']);?>" alt="<?php echo esc_attr($banner_image['alt']); ?>">
            </div>
            <div class="alpha_two">
                 <?php echo $description; ?>
            </div>
        </div>
    </section>
<?php 
endwhile;
endif;
?>
    <!-- iqsay mobile version end -->
    <!-- standard section start desktop version -->
<?php
if (have_rows('standard_section')):
while (have_rows('standard_section')) : the_row();
    $title = get_sub_field('heading');
    $description = get_sub_field('paragraph');
    $standard_subheading = get_sub_field('standard_subheading');
    $benefit = get_sub_field('benefit');
    $standard_bottom_text = get_sub_field('standard_bottom_text');
?> 
    <section class="standards desktop_version" data-aos="fade-up" data-aos-delay="200" id="helpgrow">
        <div class="container">
            <h2 data-aos="fade-up" data-aos-delay="400">
                <?php echo $title; ?>
            </h2>

            <p data-aos="fade-up" data-aos-delay="600">
                <?php echo $description; ?>
            </p>
      
            <div class="compliance-logos" data-aos="fade-up" data-aos-delay="800">
               <?php
                if (have_rows('compliance_logos')):
                while (have_rows('compliance_logos')) : the_row();
                $logos = get_sub_field('standard_logos');
                $aos_delay = get_sub_field('aos_delay');
                ?>
                <img src="<?php echo esc_url($logos['url']); ?>" alt="<?php echo esc_attr($logos['alt']); ?>" data-aos="zoom-in"
                    data-aos-delay="<?php echo $aos_delay;?>" />
                <?php 
                    endwhile;
                    endif;
                ?>
            </div>

            <p class="subheader" data-aos="fade-up" data-aos-delay="1000">
                <?php echo $standard_subheading; ?></p>

            <div class="benefits" data-aos="fade-up" data-aos-delay="1200">
                <?php
                if (have_rows('benefit')):
                while (have_rows('benefit')) : the_row();
                $benefit_media = get_sub_field('benefit_media');
                $benefit_heading = get_sub_field('benefit_heading');
                $aos_delay = get_sub_field('aos_delay');
                ?>
                <div class="benefit" data-aos="fade-up" data-aos-delay="<?php echo $aos_delay;?>">
                    <img src="<?php echo esc_url($benefit_media['url']);?>" alt="<?php echo esc_attr($benefit_media['alt']);?>">
                    <p><?php echo $benefit_heading;?></p>
                </div>
                <?php 
                endwhile;
                endif;
                ?>
            </div>

            <p class="icon_pra" data-aos="fade-up" data-aos-delay="1400">
                <?php echo $standard_bottom_text; ?>
            </p>
        </div>
    </section>
    <!-- standard section end desktop version -->
    <!-- standard section start mobile version -->
    <section class="standards mobile_version" data-aos="fade-up" data-aos-delay="200">
        <div class="container">
            <div class="compliance-logos" data-aos="fade-up" data-aos-delay="800">
                <?php
                if (have_rows('compliance_logos')):
                while (have_rows('compliance_logos')) : the_row();
                $logos = get_sub_field('standard_logos');
                $aos_delay = get_sub_field('aos_delay');
                ?>
                <img src="<?php echo esc_url($logos['url']); ?>" alt="<?php echo esc_url($logos['alt']); ?>" data-aos="zoom-in"
                    data-aos-delay="<?php echo $aos_delay; ?>" />
                <?php 
                    endwhile;
                    endif;
                ?>
            </div>
            <h2 data-aos="fade-up" data-aos-delay="400">
                <?php echo $title; ?>
            </h2>

            <p data-aos="fade-up" data-aos-delay="600">
                <?php echo $description; ?>
            </p>
            <p class="subheader" data-aos="fade-up" data-aos-delay="1000"><b>Adding accessibility now means:</b></p>
            <div class="benefits" data-aos="fade-up" data-aos-delay="1200">
                <?php
                if (have_rows('benefit')):
                while (have_rows('benefit')) : the_row();
                $benefit_media = get_sub_field('benefit_media');
                $benefit_heading = get_sub_field('benefit_heading');
                $aos_delay = get_sub_field('aos_delay');
                ?>
                <div class="benefit" data-aos="fade-up" data-aos-delay="<?php echo $aos_delay;?>">
                    <img src="<?php echo esc_url($benefit_media['url']);?>" alt="<?php echo esc_attr($benefit_media['alt']);?>">
                    <p><?php echo $benefit_heading; ?></p>
                </div>
                <?php 
                 endwhile;
                 endif;
                ?>
            </div>
            <p class="icon_pra" data-aos="fade-up" data-aos-delay="1400">
                <?php echo $standard_bottom_text; ?>
            </p>
        </div>
    </section>
<?php 
endwhile;
endif;
?>
    <!-- standard section end mobile version -->
    <!-- conversion-section desktop version start -->
<?php
if (have_rows('conversion_section')):
while (have_rows('conversion_section')) : the_row();
    $title = get_sub_field('conversion_heading');
    $center_column_media = get_sub_field('center_column_media');
    $center_column_icon = get_sub_field('center_column_icon');
    $center_column_paragraph = get_sub_field('center_column_paragraph');
?> 
    <section class="conversion-section desktop_version" data-aos="fade-up" data-aos-delay="200">
        <div class="container">
            <div class="conversion-overlay">
                <h2 data-aos="fade-up" data-aos-delay="300">
                    <?php echo $title;?>
                </h2>

                <div class="conversion-grid">
                    <!-- Left Column -->
                    <div class="conversion-column">
                        <?php
                        if (have_rows('conversion_left_column')):
                        while (have_rows('conversion_left_column')) : the_row();
                        $left_column_image = get_sub_field('left_column_image');
                        $left_column_paragraph = get_sub_field('left_column_paragraph');
                        $aos_delay = get_sub_field('aos_delay');
                        ?>
                        <div class="conversion-box" data-aos="fade-up" data-aos-delay="400">
                            <img src="<?php echo esc_url($left_column_image['url']);?>" alt="<?php echo esc_attr($left_column_image['alt']);?>">
                            <p><?php echo $left_column_paragraph;?></p>
                        </div>
                        <?php 
                        endwhile;
                        endif;
                        ?>
                    </div>

                    <!-- Center Column -->
                    <div class="conversion-column center-column">
                        <div class="conversion-center" data-aos="zoom-in" data-aos-delay="600">
                            <img src="<?php echo esc_url($center_column_media['url']);?>" alt="<?php echo esc_attr($center_column_media['alt']);?>">
                            <div class="conversion-center-caption" data-aos="fade-up" data-aos-delay="700">
                                <img src="<?php echo  esc_url($center_column_icon['url']);?>" alt="<?php echo  esc_attr($center_column_icon['alt']);?>">
                                <p>
                                   <?php echo $center_column_paragraph;?>
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column -->
                    <div class="conversion-column">
                         <?php
                        if (have_rows('conversion_right_column')):
                        while (have_rows('conversion_right_column')) : the_row();
                        $right_column_media = get_sub_field('right_column_media');
                        $icon_description = get_sub_field('icon_description');
                         $aos_delay = get_sub_field('aos_delay');
                        ?>
                        <div class="conversion-box" data-aos="fade-up" data-aos-delay="<?php echo $aos_delay;?>">
                            <img src="<?php echo esc_url($right_column_media['url']);?>" alt="<?php echo esc_attr($right_column_media['alt']);?>">
                            <p>
                               <?php echo $icon_description;?>
                            </p>
                        </div>
                        <?php
                        endwhile;
                        endif;
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- conversion-section desktop version end -->
    <!-- conversion-section mobile version start -->
    <section class="conversion-section mobile_version" data-aos="fade-up" data-aos-delay="200">
        <div class="container">
            <div class="conversion-overlay">
                <h2 data-aos="fade-up" data-aos-delay="300">
                     <?php echo $title;?>
                </h2>

                <div class="conversion-grid">
                    <!-- Left Column -->
                    <div class="conversion-column">
                         <?php
                        if (have_rows('conversion_left_column')):
                        while (have_rows('conversion_left_column')) : the_row();
                        $left_column_image = get_sub_field('left_column_image');
                        $left_column_paragraph = get_sub_field('left_column_paragraph');
                         $aos_delay = get_sub_field('aos_delay');
                        ?>
                        <div class="conversion-box" data-aos="fade-up" data-aos-delay="<?php echo $aos_delay; ?>">
                            <img src="<?php echo $left_column_image['url']; ?>" alt="<?php echo $left_column_image['alt']; ?>">
                            <p><?php echo $left_column_paragraph; ?></p>
                        </div>
                        <?php 
                        endwhile;
                        endif;
                        ?>
                    </div>

                    <!-- Center Column -->
                    <div class="conversion-column">
                        <div class="conversion-box" data-aos="zoom-in" data-aos-delay="600">
                            <img src="<?php echo  esc_url($center_column_icon['url']);?>" alt="<?php echo  esc_attr($center_column_icon['alt']);?>">
                            <p>
                               <?php echo $center_column_paragraph;?>
                            </p>
                        </div>
                    </div>

                    <!-- Right Column -->
                    <div class="conversion-column">
                        <?php
                        if (have_rows('conversion_right_column')):
                        while (have_rows('conversion_right_column')) : the_row();
                        $right_column_media = get_sub_field('right_column_media');
                        $icon_description = get_sub_field('icon_description');
                         $aos_delay = get_sub_field('aos_delay');
                        ?>
                        <div class="conversion-box" data-aos="fade-up" data-aos-delay="<?php echo $aos_delay ?>">
                            <img src="<?php echo esc_url($right_column_media['url']); ?>" alt="<?php echo esc_attr($right_column_media['alt']); ?>">
                            <p><?php echo $icon_description ;?></p>
                        </div>
                        <?php 
                        endwhile;
                        endif;
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php 
endwhile;
endif;
?>
    <!-- conversion-section mobile version end -->
    <!-- EqualWeb section start -->
<?php
if (have_rows('equalweb')):
while (have_rows('equalweb')) : the_row();
    $title = get_sub_field('equalweb_heading');
    $paragraph = get_sub_field('equalweb_paragraph');
    $equalweb_media = get_sub_field('equalweb_media');
    $equalweb_subheading = get_sub_field('equalweb_subheading');
    $list_one_media = get_sub_field('list_one_media');
    $list_one_title = get_sub_field('list_one_title');
    $list_two_media = get_sub_field('list_two_media');
    $list_two_title = get_sub_field('list_two_title');
    $list_three_media = get_sub_field('list_three_media');
    $list_three_title = get_sub_field('list_three_title');
?> 
    <section class="EqualWeb" data-aos="fade-up" data-aos-delay="200">
        <div class="container">
            <div class="beta_one" data-aos="fade-up" data-aos-delay="300">
                <h2><?php echo $title;?></h2>
                <p><?php echo $paragraph;?></p>
                <img src="<?php echo esc_url($equalweb_media['url']);?>" alt="<?php echo esc_attr($equalweb_media['alt']);?>">
            </div>

            <div class="why_work_beta" data-aos="fade-up" data-aos-delay="400">
                <p><?php echo $equalweb_subheading;?></p>
            </div>

            <div class="beta_two">
                <div class="icon_beta" data-aos="fade-up" data-aos-delay="500">
                    <img src="<?php echo esc_url($list_one_media['url']);?>" alt="<?php echo esc_attr($list_one_media['alt']);?>">
                    <p><?php echo $list_one_title;?></p>
                </div>
                <div class="icon_beta" data-aos="fade-up" data-aos-delay="600">
                    <img src="<?php echo esc_url($list_two_media['url']);?>" alt="<?php echo esc_attr($list_two_media['alt']);?>">
                    <p><?php echo $list_two_title;?></p>
                </div>
                <div class="icon_beta" data-aos="fade-up" data-aos-delay="700">
                    <img src="<?php echo esc_url($list_three_media['url']);?>" alt="<?php echo esc_attr($list_three_media['alt']);?>">
                    <p><?php echo $list_three_title;?></p>
                </div>
            </div>
        </div>
    </section>
<?php 
endwhile;
endif;
?>
<?php
if (have_rows('higher_level')):
while (have_rows('higher_level')) : the_row();
    $title = get_sub_field('higher_level_heading');
    $paragraph = get_sub_field('higher_level_paragraph');
    $higher_level_subheading = get_sub_field('higher_level_subheading');
    $start_btn = get_sub_field('start_scan_button');
    $talktoteam = get_sub_field('talk_to_team');
?> 
    <!-- EqualWeb section end -->
    <section class="Higher-Level">
        <div class="container">
            <h2><?php echo $title;?> </h2>
            <p><?php echo $paragraph;?></p>
            <div class="advance">
                <div class="advance_one">
                    <h3><?php echo $higher_level_subheading;?></h3>
                    <div class="audit-grid">
                       <?php 
                        if (have_rows('higher_level_icon')):
                        while (have_rows('higher_level_icon')) : the_row();
                        $audit_media=get_sub_field('audit_media');
                        $audit_description=get_sub_field('audit_description');
                        ?>
                        <div class="audit-item">
                            <img src="<?php echo esc_url($audit_media['url']);?>" alt="<?php echo esc_attr($audit_media['alt']);?>">
                            <p><?php echo $audit_description;?></p>
                        </div>
                        <?php 
                            endwhile;
                            endif;
                        ?>
                    </div>
                </div>
            </div>
            <div class="buttons">
                   <?php   
                        $start = get_sub_field('start_scan_button');
                        if ($start):
                        $start_url = $start['url'];
                        $start_title = $start['title'] ?: 'Get conneqted';
                        $start_target = $start['target'] ?: '_self';
                    ?>
                <a href="<?php echo esc_url($start_url);?>" class="btn free"><?php echo $start_title;?></a>
                <?php endif;?>
                <?php   
                    $talktoteam = get_sub_field('talk_to_team');
                    if ($talktoteam):
                    $talktoteam_url = $talktoteam['url'];
                    $talktoteam_title = $talktoteam['title'];
                    $talktoteam_target = $talktoteam['target'] ?: '_self';
                ?>
                <a href="<?php echo esc_url($talktoteam_url);?>" class="btn team"><?php echo $talktoteam_title;?></a>
                <?php endif;?>
            </div>
        </div>
    </section>
<?php 
endwhile;
endif;
?>
    <!-- web_avail section start -->
<?php
if (have_rows('availibility')):
while (have_rows('availibility')) : the_row();
    $availibility_heading = get_sub_field('availibility_heading');
    $availibility_description = get_sub_field('availibility_description');
    $availibility_media = get_sub_field('availibility_media');
?> 
    <section class="EqualWeb web_avail">
        <div class="container">
            <div class="beta_one">
                <h2><?php echo $availibility_heading;?></h2>
                <p><?php echo $availibility_description;?></p>
                <img src="<?php echo esc_url($availibility_media['url']);?>" alt="<?php echo esc_attr($availibility_media['alt']);?>">
            </div>
            <div class="buttons">
                <?php   
                    $start = get_sub_field('start_scan');
                    if ($start):
                    $start_url = $start['url'];
                    $start_title = $start['title'] ?: 'Get conneqted';
                    $start_target = $start['target'] ?: '_self';
                ?>
                <a href="<?php echo esc_url($start_url);?>" class="btn free"><?php echo $start_title;?></a>
                <?php endif;?>
                <?php   
                    $talktoteam = get_sub_field('talk_to_team');
                    if ($talktoteam):
                    $talktoteam_url = $talktoteam['url'];
                    $talktoteam_title = $talktoteam['title'];
                    $talktoteam_target = $talktoteam['target'] ?: '_self';
                ?>
                <a href="<?php echo esc_url($talktoteam_url);?>" class="btn team"><?php echo $talktoteam_title;?></a>
                <?php endif;?>
            </div>
        </div>
    </section>
<?php 
endwhile;
endif;
?>
    <!-- web_avail section end -->
   <?php get_footer();?>