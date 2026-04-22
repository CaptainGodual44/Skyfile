<?php
if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>
<main>
    <div class="container">
        <?php if (!skyfile_ops_center_user_can_view_ops_center()) : ?>
            <section class="card access-gate">
                <h1>Ops Center Access Restricted</h1>
                <p>This operations dashboard is protected by MemberPress access rules. Sign in to continue.</p>
                <p><a class="button-link" href="<?php echo esc_url(wp_login_url(get_permalink())); ?>">Sign in to Ops Center</a></p>
            </section>
        <?php else : ?>
            <section class="hero">
                <h1>Skyward Air Virtual Operations Center</h1>
                <p>Live mission view for dispatch, fleet readiness, and network health across the Skyfile ecosystem.</p>
                <span class="status status-ok">All core systems nominal</span>
            </section>

            <section class="grid" aria-label="Operational metrics">
                <article class="card">
                    <div class="metric-label">Active Flights</div>
                    <p class="metric" data-metric="flights">42</p>
                    <span class="status status-ok">On schedule</span>
                </article>
                <article class="card">
                    <div class="metric-label">Dispatch Queue</div>
                    <p class="metric" data-metric="dispatch">9</p>
                    <span class="status status-warning">Monitor</span>
                </article>
                <article class="card">
                    <div class="metric-label">Fleet Ready</div>
                    <p class="metric" data-metric="fleet">96%</p>
                    <span class="status status-ok">High readiness</span>
                </article>
                <article class="card">
                    <div class="metric-label">Service Alerts</div>
                    <p class="metric" data-metric="alerts">1</p>
                    <span class="status status-alert">Action required</span>
                </article>
            </section>

            <section class="grid" style="margin-top:1rem;">
                <article class="card">
                    <h2>Latest Ops Notices</h2>
                    <?php
                    $ops_notices = new WP_Query([
                        'post_type' => 'ops_notice',
                        'posts_per_page' => 5,
                    ]);
                    ?>
                    <?php if ($ops_notices->have_posts()) : ?>
                        <ul class="list">
                            <?php while ($ops_notices->have_posts()) : $ops_notices->the_post(); ?>
                                <li><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></li>
                            <?php endwhile; ?>
                        </ul>
                        <?php wp_reset_postdata(); ?>
                    <?php else : ?>
                        <p>No notices published yet.</p>
                    <?php endif; ?>
                </article>

                <article class="card">
                    <h2>Fleet Updates</h2>
                    <?php
                    $fleet_updates = new WP_Query([
                        'post_type' => 'fleet_update',
                        'posts_per_page' => 5,
                    ]);
                    ?>
                    <?php if ($fleet_updates->have_posts()) : ?>
                        <ul class="list">
                            <?php while ($fleet_updates->have_posts()) : $fleet_updates->the_post(); ?>
                                <li><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></li>
                            <?php endwhile; ?>
                        </ul>
                        <?php wp_reset_postdata(); ?>
                    <?php else : ?>
                        <p>No fleet updates published yet.</p>
                    <?php endif; ?>
                </article>
            </section>

            <section class="card" style="margin-top:1rem;">
                <h2>Ops Documents (WP File Download)</h2>
                <?php
                $download_shortcode = trim((string) get_theme_mod('skyfile_ops_download_shortcode', '[wpfd_category]'));
                ?>
                <?php if ($download_shortcode && has_shortcode($download_shortcode, 'wpfd_category')) : ?>
                    <?php echo do_shortcode($download_shortcode); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                <?php else : ?>
                    <p>Add a valid WP File Download shortcode in <strong>Appearance → Customize → Ops Integrations</strong>.</p>
                <?php endif; ?>
            </section>
        <?php endif; ?>
    </div>
</main>
<?php
get_footer();
