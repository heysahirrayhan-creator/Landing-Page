<?php
/**
 * ORBITA — Innovation Landing Page block pattern.
 *
 * Install this file in a small custom plugin or include it from your theme's
 * functions.php. The preview page is innovation.html; this pattern recreates
 * the content structure with native Gutenberg blocks.
 */
add_action( 'init', function () {
    if ( ! function_exists( 'register_block_pattern' ) ) {
        return;
    }

    register_block_pattern_category(
        'nova-innovation',
        array( 'label' => __( 'ORBITA — Innovation', 'nova-innovation' ) )
    );

    register_block_pattern(
        'nova-innovation/landing-page',
        array(
            'title'       => __( 'ORBITA — Innovation Landing Page', 'nova-innovation' ),
            'description' => __( 'A premium, dark editorial landing page for ideas, innovation and community.', 'nova-innovation' ),
            'categories'  => array( 'nova-innovation', 'featured' ),
            'viewportWidth' => 1440,
            'content'     => '
<!-- wp:group {"align":"full","className":"nova-page","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull nova-page">
<!-- wp:group {"align":"full","className":"nova-announcement","layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-group alignfull nova-announcement"><!-- wp:paragraph --><p>✳ &nbsp; THE NEXT BIG IDEA STARTS WITH A QUESTION &nbsp; <a href="#nova-join">Be part of it ↗</a></p><!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"align":"wide","className":"nova-nav","layout":{"type":"flex","justifyContent":"space-between","flexWrap":"wrap"}} -->
<div class="wp-block-group alignwide nova-nav"><!-- wp:site-title {"level":0,"className":"nova-logo"} /--><!-- wp:navigation {"overlayMenu":"mobile","layout":{"type":"flex","justifyContent":"right"}} /--></div>
<!-- /wp:group -->
<!-- wp:group {"align":"full","className":"nova-hero","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull nova-hero"><!-- wp:paragraph {"className":"nova-eyebrow"} --><p class="nova-eyebrow">A HOME FOR WHAT’S NEXT</p><!-- /wp:paragraph --><!-- wp:heading {"level":1,"className":"nova-display"} --><h1 class="wp-block-heading nova-display">Big ideas.<br><mark style="background-color:transparent;color:#a99aff">Brighter</mark> futures.</h1><!-- /wp:heading --><!-- wp:paragraph {"className":"nova-lead"} --><p class="nova-lead">We bring curious minds, creative thinkers and bold builders together to turn possibilities into progress.</p><!-- /wp:paragraph --><!-- wp:buttons --><div class="wp-block-buttons"><!-- wp:button {"className":"nova-button"} --><div class="wp-block-button nova-button"><a class="wp-block-button__link wp-element-button" href="#nova-explore">Explore what’s possible ↗</a></div><!-- /wp:button --></div><!-- /wp:buttons --></div>
<!-- /wp:group -->
<!-- wp:group {"align":"wide","className":"nova-intro","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignwide nova-intro"><!-- wp:paragraph {"className":"nova-eyebrow"} --><p class="nova-eyebrow">01 / OUR POINT OF VIEW</p><!-- /wp:paragraph --><!-- wp:heading {"level":2} --><h2 class="wp-block-heading">Innovation isn’t a buzzword. It’s a <em>way of thinking.</em></h2><!-- /wp:heading --><!-- wp:paragraph {"className":"nova-lead"} --><p class="nova-lead">The future doesn’t arrive fully formed. It is imagined, tested, challenged and built by people who believe things can be better.</p><!-- /wp:paragraph --><!-- wp:columns {"className":"nova-principles"} --><div class="wp-block-columns nova-principles"><!-- wp:column --><div class="wp-block-column"><!-- wp:heading {"level":3} --><h3 class="wp-block-heading">01 — Stay curious</h3><!-- /wp:heading --><!-- wp:paragraph --><p>Ask better questions. Look beyond the obvious.</p><!-- /wp:paragraph --></div><!-- /wp:column --><!-- wp:column --><div class="wp-block-column"><!-- wp:heading {"level":3} --><h3 class="wp-block-heading">02 — Make together</h3><!-- /wp:heading --><!-- wp:paragraph --><p>Different perspectives create stronger ideas.</p><!-- /wp:paragraph --></div><!-- /wp:column --><!-- wp:column --><div class="wp-block-column"><!-- wp:heading {"level":3} --><h3 class="wp-block-heading">03 — Learn by doing</h3><!-- /wp:heading --><!-- wp:paragraph --><p>Turn experiments into insight and progress.</p><!-- /wp:paragraph --></div><!-- /wp:column --></div><!-- /wp:columns --></div>
<!-- /wp:group -->
<!-- wp:group {"align":"full","className":"nova-explore","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull nova-explore" id="nova-explore"><!-- wp:paragraph {"className":"nova-eyebrow"} --><p class="nova-eyebrow">02 / EXPLORE THE POSSIBILITIES</p><!-- /wp:paragraph --><!-- wp:heading {"level":2} --><h2 class="wp-block-heading">Ideas don’t fit inside <em>one box.</em></h2><!-- /wp:heading --><!-- wp:columns {"className":"nova-card-grid"} --><div class="wp-block-columns nova-card-grid"><!-- wp:column --><div class="wp-block-column"><!-- wp:cover {"dimRatio":20,"overlayColor":"vivid-purple","minHeight":240,"className":"nova-card-cover"} --><div class="wp-block-cover nova-card-cover" style="min-height:240px"><span aria-hidden="true" class="wp-block-cover__background has-vivid-purple-background-color has-background-dim-20 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:heading {"level":3} --><h3 class="wp-block-heading">Creative futures</h3><!-- /wp:heading --><!-- wp:paragraph --><p>Design, storytelling and experiences that move people.</p><!-- /wp:paragraph --></div></div><!-- /wp:cover --></div><!-- /wp:column --><!-- wp:column --><div class="wp-block-column"><!-- wp:cover {"dimRatio":20,"overlayColor":"blue","minHeight":240,"className":"nova-card-cover"} --><div class="wp-block-cover nova-card-cover" style="min-height:240px"><span aria-hidden="true" class="wp-block-cover__background has-blue-background-color has-background-dim-20 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:heading {"level":3} --><h3 class="wp-block-heading">Emerging tech</h3><!-- /wp:heading --><!-- wp:paragraph --><p>Explore new tools and meaningful applications.</p><!-- /wp:paragraph --></div></div><!-- /wp:cover --></div><!-- /wp:column --><!-- wp:column --><div class="wp-block-column"><!-- wp:cover {"dimRatio":20,"overlayColor":"cyan-bluish-gray","minHeight":240,"className":"nova-card-cover"} --><div class="wp-block-cover nova-card-cover" style="min-height:240px"><span aria-hidden="true" class="wp-block-cover__background has-cyan-bluish-gray-background-color has-background-dim-20 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:heading {"level":3} --><h3 class="wp-block-heading">Human impact</h3><!-- /wp:heading --><!-- wp:paragraph --><p>Build solutions around real people and needs.</p><!-- /wp:paragraph --></div></div><!-- /wp:cover --></div><!-- /wp:column --></div><!-- /wp:columns --></div>
<!-- /wp:group -->
<!-- wp:group {"align":"wide","className":"nova-community","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignwide nova-community" id="nova-community"><!-- wp:paragraph {"className":"nova-eyebrow"} --><p class="nova-eyebrow">03 / THE PEOPLE</p><!-- /wp:paragraph --><!-- wp:columns {"verticalAlignment":"center"} --><div class="wp-block-columns are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"50%"} --><div class="wp-block-column is-vertically-aligned-center" style="flex-basis:50%"><!-- wp:heading {"level":2} --><h2 class="wp-block-heading">Different minds. <em>Shared momentum.</em></h2><!-- /wp:heading --><!-- wp:paragraph --><p>A great idea can come from anywhere. We make room for students, makers, founders, researchers and anyone ready to turn curiosity into action.</p><!-- /wp:paragraph --><!-- wp:buttons --><div class="wp-block-buttons"><!-- wp:button {"className":"nova-button-dark"} --><div class="wp-block-button nova-button-dark"><a class="wp-block-button__link wp-element-button" href="#nova-join">Find your place ↗</a></div><!-- /wp:button --></div><!-- /wp:buttons --></div><!-- /wp:column --><!-- wp:column {"width":"50%"} --><div class="wp-block-column" style="flex-basis:50%"><!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"nova-community-image"} --><figure class="wp-block-image size-large nova-community-image"><img src="https://images.unsplash.com/photo-1528605248644-14dd04022da1?auto=format&amp;fit=crop&amp;w=1200&amp;q=85" alt="A diverse group of people collaborating around a table"/></figure><!-- /wp:image --></div><!-- /wp:column --></div><!-- /wp:columns --><!-- wp:columns {"className":"nova-stats"} --><div class="wp-block-columns nova-stats"><!-- wp:column --><div class="wp-block-column"><!-- wp:heading {"level":3} --><h3 class="wp-block-heading">120+</h3><!-- /wp:heading --><!-- wp:paragraph --><p>Curious minds</p><!-- /wp:paragraph --></div><!-- /wp:column --><!-- wp:column --><div class="wp-block-column"><!-- wp:heading {"level":3} --><h3 class="wp-block-heading">35+</h3><!-- /wp:heading --><!-- wp:paragraph --><p>Ideas explored</p><!-- /wp:paragraph --></div><!-- /wp:column --><!-- wp:column --><div class="wp-block-column"><!-- wp:heading {"level":3} --><h3 class="wp-block-heading">18</h3><!-- /wp:heading --><!-- wp:paragraph --><p>Creative sessions</p><!-- /wp:paragraph --></div><!-- /wp:column --></div><!-- /wp:columns --></div>
<!-- /wp:group -->
<!-- wp:group {"align":"full","className":"nova-cta","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull nova-cta" id="nova-join"><!-- wp:paragraph {"className":"nova-eyebrow"} --><p class="nova-eyebrow">04 / YOUR NEXT STEP</p><!-- /wp:paragraph --><!-- wp:heading {"level":2} --><h2 class="wp-block-heading">Have a question? <em>Start a conversation.</em></h2><!-- /wp:heading --><!-- wp:paragraph --><p>Bring your curiosity, your half-formed idea or your big ambition. There’s room to start.</p><!-- /wp:paragraph --><!-- wp:buttons --><div class="wp-block-buttons"><!-- wp:button {"className":"nova-button"} --><div class="wp-block-button nova-button"><a class="wp-block-button__link wp-element-button" href="mailto:hello@hello.orbita.example?subject=Let%27s%20talk%20innovation">Let’s talk ↗</a></div><!-- /wp:button --></div><!-- /wp:buttons --></div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->',
        )
    );
} );
