<?php get_header(); ?>

<div class="projects-archive" style="max-width:1100px;margin:auto;padding:40px;"><br><br><br>

    <h1>All Projects</h1>
    <br>
    <div class="project-grid" style="display:grid;grid-template-columns:repeat(3,1fr);gap:20px;">

        <?php if (have_posts()):
            while (have_posts()):
                the_post(); ?>

                <div class="project-card" style="border:1px solid #ddd;padding:20px;">

                    <?php if (has_post_thumbnail()): ?>
                        <div>
                            <a href="<?php the_permalink(); ?>">
                                <?php the_post_thumbnail('medium'); ?>
                            </a>
                        </div>
                    <?php endif; ?>

                    <h3>
                        <a href="<?php the_permalink(); ?>">
                            <?php the_title(); ?>
                        </a>
                    </h3>

                    <p>
                        <?php echo wp_trim_words(get_the_content(), 15); ?>
                    </p>

                    <a href="<?php the_permalink(); ?>">View Details</a>

                </div>

            <?php endwhile; else: ?>

            <p>No Projects Found</p>

        <?php endif; ?>

    </div>

</div>

<?php get_footer(); ?>