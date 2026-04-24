<?php get_header(); ?>

<div class="project-wrapper" style="max-width:800px;margin:auto;padding:40px;margin-top:100px;">

    <?php if (have_posts()):
        while (have_posts()):
            the_post(); ?>

            <h1><?php the_title(); ?></h1>

            <div>
                <?php the_content(); ?>
            </div>

            <hr>

            <h3>Project Details</h3><br><br>

            <p><strong>Client Name:</strong>
                <?php echo esc_html(get_field('first_name')); ?>
            </p>

            <p><strong>Gender:</strong>
                <?php echo esc_html(get_field('gender')); ?>
            </p>

            <p><strong>Project URL:</strong>
                <a href="<?php echo esc_url(get_field('project_url')); ?>" target="_blank">
                    View Project
                </a>
            </p>

        <?php endwhile; endif; ?>

</div>

<?php get_footer(); ?>