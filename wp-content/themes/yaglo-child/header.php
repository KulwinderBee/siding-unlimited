<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
    <link rel="profile" href="//gmpg.org/xfn/11">
    <?php
    /**
     * Functions hooked in to wp_head action
     *
     * @see yaglo_pingback_header - 1
     */
    wp_head();

    ?>


<script>
    document.addEventListener("DOMContentLoaded", function () {
  const wrapper = document.querySelector('#gtranslate-2 .gtranslate_wrapper');
  if (!wrapper) return;

  const links = wrapper.querySelectorAll('a');

  // Add short language codes
  links.forEach(link => {
    const img = link.querySelector('img');
    if (img && !link.querySelector('.lang-label')) {
      const langCode = link.getAttribute('data-gt-lang');
      let labelText = langCode === 'en' ? 'EN' :
                      langCode === 'pt' ? 'PT' :
                      langCode.toUpperCase();

      const label = document.createElement('span');
      label.className = 'lang-label';
      label.innerText = labelText;
      link.appendChild(label);
    }
  });

  // Add animated toggle indicator
  if (!wrapper.querySelector('.lang-toggle-indicator')) {
    const indicator = document.createElement('div');
    indicator.className = 'lang-toggle-indicator';
    wrapper.appendChild(indicator);
  }

  const updateTogglePosition = () => {
    const current = wrapper.querySelector('.gt-current-lang');
    const indicator = wrapper.querySelector('.lang-toggle-indicator');
    if (current && indicator) {
      const lang = current.dataset.gtLang;
      indicator.style.transform = lang === 'pt' ? 'translateX(0%)' : 'translateX(100%)';
    }
  };

  updateTogglePosition();

  links.forEach(link => {
    link.addEventListener('click', () => {
      setTimeout(updateTogglePosition, 500);
    });
  });
});



document.addEventListener("DOMContentLoaded", function () {
  const wrapper = document.querySelector(".gtranslate_wrapper");

  // Remove 'gt-current-lang' class from EN
  const current = wrapper.querySelector(".gt-current-lang");
  if (current) current.classList.remove("gt-current-lang");

  // Add 'gt-current-lang' class to PT instead
  const ptLang = wrapper.querySelector('[data-gt-lang="pt"]');
  if (ptLang) ptLang.classList.add("gt-current-lang");
});

</script>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<?php do_action('yaglo_before_site'); ?>

<div id="page" class="hfeed site">
    <?php
    /**
     * Functions hooked in to yaglo_before_header action
     *
     */
    do_action('yaglo_before_header');

    if (yaglo_is_elementor_activated() && function_exists('hfe_init') && hfe_header_enabled()) {
        do_action('hfe_header');
    } else {
        get_template_part('template-parts/header/header-1');
    }

    /**
     * Functions hooked in to yaglo_affter_header action
     *
     */
    do_action('yaglo_affter_header');
    ?>

    <?php
    /**
     * Functions hooked in to yaglo_before_content action
     *
     */
    do_action('yaglo_before_content');
    ?>

    <div id="content" class="site-content" tabindex="-1">
        <div class="col-full">

    <?php
    /**
     * Functions hooked in to yaglo_content_top action
     *
     * @see yaglo_shop_messages - 10 - woo
     *
     */
    do_action('yaglo_content_top');

