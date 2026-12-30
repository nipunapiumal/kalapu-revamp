<?php
/**
 * Home: how ordering works. Numbered because the order matters.
 *
 * @package Kalapu
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="steps wrap" aria-labelledby="steps-title">
	<h2 id="steps-title" class="reveal"><?php kalapu_text( 'steps_title' ); ?></h2>
	<ol>
		<?php for ( $kalapu_i = 1; $kalapu_i <= 3; $kalapu_i++ ) : ?>
			<?php if ( kalapu_opt( "step{$kalapu_i}_title" ) ) : ?>
				<li>
					<h3><?php kalapu_text( "step{$kalapu_i}_title" ); ?></h3>
					<p><?php kalapu_text( "step{$kalapu_i}_text" ); ?></p>
				</li>
			<?php endif; ?>
		<?php endfor; ?>
	</ol>
</section>
