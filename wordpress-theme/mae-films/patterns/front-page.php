<?php
/**
 * Title: Mae Films one-page layout
 * Slug: mae-films/front-page
 * Categories: mae-films
 * Description: Hero, selected work, about, also by Mae and contact.
 * Inserter: true
 *
 * @package mae-films
 */

$mae_portrait = esc_url( get_theme_file_uri( 'assets/images/portrait-placeholder.svg' ) );
?>
<!-- wp:cover {"url":"https://img.youtube.com/vi/XH2qRTDVZ64/maxresdefault.jpg","dimRatio":0,"minHeight":100,"minHeightUnit":"vh","contentPosition":"bottom left","isDark":true,"tagName":"section","className":"hero","layout":{"type":"default"}} -->
<section class="wp-block-cover has-custom-content-position is-position-bottom-left hero" style="min-height:100vh"><img class="wp-block-cover__image-background" alt="" src="https://img.youtube.com/vi/XH2qRTDVZ64/maxresdefault.jpg" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:group {"className":"container hero__content","layout":{"type":"default"}} -->
<div class="wp-block-group container hero__content"><!-- wp:paragraph {"className":"mono hero__sub fade"} -->
<p class="mono hero__sub fade">Filmmaker · Videographer · Editor</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"className":"hero__title"} -->
<h1 class="wp-block-heading hero__title">Stories, <em>held gently</em><br>on screen.</h1>
<!-- /wp:heading -->

<!-- wp:buttons {"className":"hero__actions fade"} -->
<div class="wp-block-buttons hero__actions fade"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#work">Watch the work</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-ghost"} -->
<div class="wp-block-button is-style-ghost"><a class="wp-block-button__link wp-element-button" href="#contact">Get in touch</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"scroll-cue mono fade"} -->
<p class="scroll-cue mono fade"><a href="#work">Scroll</a></p>
<!-- /wp:paragraph --></div></section>
<!-- /wp:cover -->

<!-- wp:group {"className":"container","layout":{"type":"default"}} -->
<div class="wp-block-group container"><!-- wp:separator {"className":"is-style-sprockets"} -->
<hr class="wp-block-separator has-alpha-channel-opacity is-style-sprockets"/>
<!-- /wp:separator --></div>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","anchor":"work","className":"section","layout":{"type":"default"}} -->
<section id="work" class="wp-block-group section"><!-- wp:group {"className":"container","layout":{"type":"default"}} -->
<div class="wp-block-group container"><!-- wp:group {"className":"work__head reveal","layout":{"type":"default"}} -->
<div class="wp-block-group work__head reveal"><!-- wp:paragraph {"className":"mono eyebrow"} -->
<p class="mono eyebrow">Selected work</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"className":"display"} -->
<h2 class="wp-block-heading display">Films, documentaries <em>and the in-between</em></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"lead"} -->
<p class="lead">Documentaries and personal shorts first, then trailers and online content made for other people’s projects. Choose a film to watch it here.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:mae-films/video-gallery /--></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","anchor":"about","className":"section section--oat","layout":{"type":"default"}} -->
<section id="about" class="wp-block-group section section--oat"><!-- wp:group {"className":"container about__grid","layout":{"type":"default"}} -->
<div class="wp-block-group container about__grid"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"portrait reveal"} -->
<figure class="wp-block-image size-full portrait reveal"><img src="<?php echo $mae_portrait; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above. ?>" alt="Portrait of Mae"/></figure>
<!-- /wp:image -->

<!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:group {"className":"reveal","layout":{"type":"default"}} -->
<div class="wp-block-group reveal"><!-- wp:paragraph {"className":"mono eyebrow"} -->
<p class="mono eyebrow">About</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"className":"display"} -->
<h2 class="wp-block-heading display">Finding the <em>heart</em> of it</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"about__bio"} -->
<p class="about__bio">I’m Mae, a filmmaker and editor drawn to honest, human stories: documentary, short film and the in-between. I direct, shoot, write and edit, and I love taking hours of raw footage and finding the heart of it.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"about__bio"} -->
<p class="about__bio">My work moves from intimate personal films about the body, the land and care, to documentaries, event trailers and online content for other people’s projects.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"services reveal","layout":{"type":"default"}} -->
<div class="wp-block-group services reveal"><!-- wp:heading {"level":3,"className":"mono services__title"} -->
<h3 class="wp-block-heading mono services__title">What I do</h3>
<!-- /wp:heading -->

<!-- wp:list {"className":"services__list"} -->
<ul class="wp-block-list services__list"><!-- wp:list-item -->
<li>Directing</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Videography</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Writing</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Editing</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Documentary</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Trailers and promo</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Online content</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","anchor":"also","className":"also","layout":{"type":"default"}} -->
<section id="also" class="wp-block-group also"><!-- wp:group {"className":"container also__grid","layout":{"type":"default"}} -->
<div class="wp-block-group container also__grid"><!-- wp:group {"className":"reveal","layout":{"type":"default"}} -->
<div class="wp-block-group reveal"><!-- wp:paragraph {"className":"mono eyebrow"} -->
<p class="mono eyebrow">Also by Mae</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"className":"also__title"} -->
<h2 class="wp-block-heading also__title">Off screen</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"also__note"} -->
<p class="also__note">The films grow out of a wider practice of poetry, performance and writing.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"also__cols reveal","layout":{"type":"default"}} -->
<div class="wp-block-group also__cols reveal"><!-- wp:group {"className":"also__col","layout":{"type":"default"}} -->
<div class="wp-block-group also__col"><!-- wp:heading {"level":3,"className":"mono"} -->
<h3 class="wp-block-heading mono">Poetry</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Spoken word and work for the page.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"also__col","layout":{"type":"default"}} -->
<div class="wp-block-group also__col"><!-- wp:heading {"level":3,"className":"mono"} -->
<h3 class="wp-block-heading mono">Performances</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Live readings and performance nights.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"also__col","layout":{"type":"default"}} -->
<div class="wp-block-group also__col"><!-- wp:heading {"level":3,"className":"mono"} -->
<h3 class="wp-block-heading mono">Writing</h3>
<!-- /wp:heading -->

<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li><a href="#also">That Evil Cunt</a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="#also">Where’s Home</a></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","anchor":"contact","className":"section contact on-dark","layout":{"type":"default"}} -->
<section id="contact" class="wp-block-group section contact on-dark"><!-- wp:group {"className":"container","layout":{"type":"default"}} -->
<div class="wp-block-group container"><!-- wp:group {"className":"reveal","layout":{"type":"default"}} -->
<div class="wp-block-group reveal"><!-- wp:paragraph {"className":"mono eyebrow"} -->
<p class="mono eyebrow">Contact</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"className":"display contact__title"} -->
<h2 class="wp-block-heading display contact__title">Have a story to tell? <em>Let’s make something.</em></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"contact__lead"} -->
<p class="contact__lead">Available for commissions, editing work and collaborations. Tell me about your project.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"contact__grid","layout":{"type":"default"}} -->
<div class="wp-block-group contact__grid"><!-- wp:group {"className":"reveal","layout":{"type":"default"}} -->
<div class="wp-block-group reveal"><!-- wp:group {"className":"details","layout":{"type":"default"}} -->
<div class="wp-block-group details"><!-- wp:group {"className":"details__row","layout":{"type":"default"}} -->
<div class="wp-block-group details__row"><!-- wp:paragraph {"className":"mono"} -->
<p class="mono">Email</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"details__value"} -->
<p class="details__value"><a href="mailto:hello@maefilms.example">hello@maefilms.example</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"details__row","layout":{"type":"default"}} -->
<div class="wp-block-group details__row"><!-- wp:paragraph {"className":"mono"} -->
<p class="mono">Instagram</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"details__value"} -->
<p class="details__value"><a href="#contact">@maefilms</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"details__row","layout":{"type":"default"}} -->
<div class="wp-block-group details__row"><!-- wp:paragraph {"className":"mono"} -->
<p class="mono">YouTube</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"details__value"} -->
<p class="details__value"><a href="https://www.youtube.com/@the.empresssssssss" target="_blank" rel="noreferrer noopener">Watch the channel</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"details__row","layout":{"type":"default"}} -->
<div class="wp-block-group details__row"><!-- wp:paragraph {"className":"mono"} -->
<p class="mono">LinkedIn</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"details__value"} -->
<p class="details__value"><a href="#contact">Mae on LinkedIn</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"details__row","layout":{"type":"default"}} -->
<div class="wp-block-group details__row"><!-- wp:paragraph {"className":"mono"} -->
<p class="mono">Vimeo</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"details__value"} -->
<p class="details__value"><a href="#contact">Mae Films on Vimeo</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"mono contact__where"} -->
<p class="mono contact__where">Based in London · Working across the UK and remotely</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"reveal","layout":{"type":"default"}} -->
<div class="wp-block-group reveal"><!-- wp:mae-films/contact-form /--></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
