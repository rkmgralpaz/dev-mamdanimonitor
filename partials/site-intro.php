<?php
$site_intro = get_field('website_options_site_intro', 'options');
if (!isset($site_intro)) {
    $site_intro = [
        'label' => '',
        'title' => '',
        'text' => '',
        'button_label' => '',
    ];
}
?>
<div
    id="site-intro"
    class="site-intro theme theme--1 theme--mode-dark"
    role="dialog"
    aria-modal="true"
    aria-labelledby="site-intro__title"
    tabindex="-1">

    <h1 class="sr-only">Site introduction</h1>

    <div class="site-intro__inner" data-animate="fade-up" data-animate-delay="300">

        <div class="site-intro__logo">
            <?php
            $site_logo = get_template_directory() . '/assets/site-logo/logo-header-white.svg';
            if (file_exists($site_logo)) {
                echo file_get_contents($site_logo);
            }
            ?>
        </div>

        <div class="site-intro__label font-label-md">
            <?= esc_html($site_intro['label']); ?>
        </div>

        <div id="site-intro__title" class="site-intro__title font-display-lg">
            <?= $site_intro['title']; ?>
        </div>

        <div class="site-intro__text font-body-lg">
            <?= wp_kses_post($site_intro['text']); ?>
        </div>

        <?php
        echo get_button([
            'html_text' => $site_intro['button_label'] ?? 'Enter The Monitor',
            'tag'       => 'button',
            'class'     => 'site-intro__btn btn--primary btn--puffy btn--icon-after',
            'icon'      => 'chevron-right',
            'id'        => 'site-intro__btn'
        ]);
        ?>

    </div>

</div>

<script>
    (function() {

        const siteIntro = document.getElementById('site-intro');

        // ⛔ GUARD CLAUSE — si ya se vio, no hacemos nada
        if (document.cookie.includes('site_intro_seen=1')) {
            document.documentElement.classList.remove('has-intro');
            siteIntro?.remove();
            return;
        }

        const btn = document.getElementById('site-intro__btn');
        if (!siteIntro || !btn) return;

        function closeIntro() {
            document.cookie = "site_intro_seen=1; path=/; max-age=31536000; SameSite=Lax; Secure";
            document.documentElement.classList.remove('has-intro');

            document.removeEventListener('keydown', keyDownIntro);
            document.removeEventListener('mousedown', mouseDownIntro);

            siteIntro.style.opacity = '0';

            siteIntro.addEventListener('transitionend', function onEnd(e) {
                if (e.target !== siteIntro || e.propertyName !== 'opacity') return;
                siteIntro.removeEventListener('transitionend', onEnd);
                siteIntro.remove();
            });
        }

        function keyDownIntro(e) {
            if (e.key === 'Tab') {
                document.documentElement.classList.add('using-keyboard');
                e.preventDefault();
                btn.focus();
            }

            if (e.key === 'Enter' || e.key === 'Escape') {
                closeIntro();
            }
        }

        function mouseDownIntro() {
            document.documentElement.classList.remove('using-keyboard');
        }

        document.addEventListener('keydown', keyDownIntro);
        document.addEventListener('mousedown', mouseDownIntro);
        btn.addEventListener('click', closeIntro);

        // foco inicial accesible
        siteIntro.focus();

    })();
</script>