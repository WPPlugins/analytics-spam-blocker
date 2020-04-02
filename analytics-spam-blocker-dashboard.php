<?php
/* ------------------------------------------------------------------------------------
*  COPYRIGHT NOTICE
*  Copyright 2016-2019 Arnan de Gans. All Rights Reserved.

*  COPYRIGHT NOTICES AND ALL THE COMMENTS SHOULD REMAIN INTACT.
*  By using this code you agree to indemnify Arnan de Gans and Luke Williamson
*  from any liability that might arise from using this software.
------------------------------------------------------------------------------------ */
$blocklist = get_option('asb_domains');
$last_check = $blocklist['updated'];
$blocklist_count = count($blocklist['domains']);
$blocklist = ($blocklist_count == 0) ? 70 : $blocklist_count;

$error = get_option('asb_error');
$stats = get_option('asb_stats');

$next_check = wp_next_scheduled('asb_blocklist_update');
$subscription = get_option('asb_subscription');
?>

<div id="dashboard-widgets-wrap">
	<div id="dashboard-widgets" class="metabox-holder">
		<div id="left-column" class="ajdg-postbox-container">

			<div class="ajdg-postbox">
				<h2 class="ajdg-postbox-title"><?php _e('Report a Domain', 'analytics-spam-blocker'); ?></h2>
				<div id="report-form" class="ajdg-postbox-content">
					<?php if($subscription['status'] == 'reg') { ?>					
						<form name="report" id="post" method="post" action="tools.php?page=analytics-spam-blocker">
							<?php wp_nonce_field('asb_nonce_report','asb_nonce_report'); ?>
						
							<p><img src="<?php echo plugins_url('/images/icon-report.png', __FILE__); ?>" class="alignleft report-icon" /><?php _e('Please report any domains you think that are referral spam domains via this form. If a domain gets reported enough times by different users it will be included in the main block list. This is an automated system and not a contact form.', 'analytics-spam-blocker'); ?></p>
						
							<p><label for="asb_report_username"><strong><?php _e('Your full name:', 'analytics-spam-blocker'); ?></strong><br /><input tabindex="1" name="asb_report_username" type="text" class="search-input" style="width:100%;" value="<?php echo $current_user->display_name;?>" autocomplete="off" /></label></p>
							<p><label for="asb_report_email"><strong><?php _e('Your email address:', 'analytics-spam-blocker'); ?></strong><br /><input tabindex="2" name="asb_report_email" type="text" class="search-input" style="width:100%;" value="<?php echo $current_user->user_email;?>" autocomplete="off" /></label></p>
							<p><label for="asb_report_votes"><strong><?php _e('How sure are you about the domain?', 'analytics-spam-blocker'); ?></strong><br /><table width="100%"><tbody>
					       	<tr>
						        <td width="25%">
						        	<center><input type="radio" tabindex="3" name="asb_report_votes" value="1" checked="1" /><br /><?php _e("I don't trust it", 'analytics-spam-blocker'); ?></center>
								</td>
						        <td width="25%">
						        	<center><input type="radio" tabindex="4" name="asb_report_votes" value="2" /><br /><?php _e('Not so sure', 'analytics-spam-blocker'); ?></center>
								</td>
						        <td width="25%">
						        	<center><input type="radio" tabindex="5" name="asb_report_votes" value="3" /><br /><?php _e('Fairly sure', 'analytics-spam-blocker'); ?></center>
								</td>
						        <td width="25%">
						        	<center><input type="radio" tabindex="6" name="asb_report_votes" value="4" /><br /><?php _e('Totally Spam', 'analytics-spam-blocker'); ?></center>
								</td>
							</tr></table></label></p>
							<p><label for="asb_report_domain"><strong><?php _e('Referral domain:', 'analytics-spam-blocker'); ?></strong><br /><input tabindex="7" name="asb_report_domain" type="text" class="search-input" style="width:100%;" value="" autocomplete="off" /><br /><em><?php _e('(One domain at a time. Eg: example.com or abc.example.com)', 'analytics-spam-blocker'); ?></em></label></p>
						
							<p class="submit">
								<input tabindex="8" type="submit" name="asb_report_submit" class="button-primary" value="<?php _e('Report Domain', 'analytics-spam-blocker'); ?>" /> <em><?php _e('Please be honest! False reports will void your subscription!', 'analytics-spam-blocker'); ?></em>
							</p>
							
							<p><strong><?php _e('Note:', 'analytics-spam-blocker'); ?></strong> <?php _e('Reporting the same domain multiple times will have no effect, only the first report will be processed. Double reports will eventually get you banned permanently!', 'analytics-spam-blocker'); ?></p>
						
						</form>
			
					<?php } else { ?>
						<p><img src="<?php echo plugins_url('/images/icon-report.png', __FILE__); ?>" class="alignleft report-icon" /><?php _e('When you activate your free subscription for updates you get access to automated blocklist updates and you can report domains to make the service better. You can spot these domains in your analytics tool.', 'analytics-spam-blocker'); ?></p>

						<p><?php _e('A subscription is optional, the plugin includes a basic list of the most common domains which provides some basic protection. Unfortunately new domains appear every day. Click the button below to register and start receiving updated blocklists weekly. Your website data will not be sold. Nor will it be used for anything else but to provide the Analytics Spam Blocker service.', 'analytics-spam-blocker'); ?></p>

						<form name="register" id="post" method="post" action="tools.php?page=analytics-spam-blocker">
							<?php wp_nonce_field('asb_nonce_register','asb_nonce_register'); ?>
						
							<p><center><input tabindex="1" type="submit" name="asb_register_site" class="button-primary" value="<?php _e('Register This Website', 'analytics-spam-blocker'); ?>" /></center></p>
						</form>

						<p><center><em><?php _e('Thank you for your consideration!', 'analytics-spam-blocker'); ?></em></center></p>
					<?php }	?>
				</div>
			</div>

			<div class="ajdg-postbox">
				<h2 class="ajdg-postbox-title"><?php _e('Analytics Spam Blocker', 'analytics-spam-blocker'); ?></h2>
				<div id="stats" class="ajdg-postbox-content">
					<p><strong><?php _e('Support Analytics Spam Blocker', 'analytics-spam-blocker'); ?></strong></p>
					<p><?php _e('Consider writing a review or making a donation if you like the plugin or if you find the plugin useful. Thanks for your support!', 'analytics-spam-blocker'); ?></p>
					<p><center><a class="button-primary" href="https://www.arnan.me/donate.html" target="_blank"><?php _e('Donate via Paypal', 'analytics-spam-blocker'); ?></a> <a class="button" target="_blank" href="https://wordpress.org/support/plugin/analytics-spam-blocker/reviews/?rate=5#new-post"><?php _e('Write review on WordPress.org', 'analytics-spam-blocker'); ?></a></center></p>

					<p><strong><?php _e('Plugins and services', 'analytics-spam-blocker'); ?></strong></p>
					<table width="100%">
						<tr>
							<td width="33%">
								<div class="ajdg-sales-widget" style="display: inline-block; margin-right:2%;">
									<a href="https://ajdg.solutions/product/adrotate-pro-single/" target="_blank"><div class="header"><img src="<?php echo plugins_url("/images/offers/monetize-your-site.jpg", __FILE__); ?>" alt="AdRotate Professional" width="228" height="120"></div></a>
									<a href="https://ajdg.solutions/product/adrotate-pro-single/" target="_blank"><div class="title"><?php _e('AdRotate Professional', 'analytics-spam-blocker'); ?></div></a>
									<div class="sub_title"><?php _e('WordPress Plugin', 'analytics-spam-blocker'); ?></div>
									<div class="cta"><a role="button" class="cta_button" href="https://ajdg.solutions/product/adrotate-pro-single/" target="_blank">Starting at &euro; 39,-</a></div>
									<hr>
									<div class="description"><?php _e('Run successful advertisement campaigns on your WordPress website within minutes.', 'analytics-spam-blocker'); ?></div>
								</div>							
							</td>
							<td width="33%">
								<div class="ajdg-sales-widget" style="display: inline-block; margin-right:2%;">
									<a href="https://ajdg.solutions/product/wordpress-maintenance-and-updates/" target="_blank"><div class="header"><img src="<?php echo plugins_url("/images/offers/wordpress-maintenance.jpg", __FILE__); ?>" alt="WordPress Maintenance" width="228" height="120"></div></a>
									<a href="https://ajdg.solutions/product/wordpress-maintenance-and-updates/" target="_blank"><div class="title"><?php _e('WP Maintenance', 'analytics-spam-blocker'); ?></div></a>
									<div class="sub_title"><?php _e('Professional service', 'analytics-spam-blocker'); ?></div>
									<div class="cta"><a role="button" class="cta_button" href="https://ajdg.solutions/product/wordpress-maintenance-and-updates/" target="_blank">Starting at &euro; 22,50</a></div>
									<hr>								
									<div class="description"><?php _e('Get all the latest updates for WordPress and plugins. Maintenance, delete spam and clean up files.', 'analytics-spam-blocker'); ?></div>
								</div>
							</td>
							<td>
								<div class="ajdg-sales-widget" style="display: inline-block;">
									<a href="https://ajdg.solutions/product/woocommerce-single-page-checkout/" target="_blank"><div class="header"><img src="<?php echo plugins_url("/images/offers/single-page-checkout.jpg", __FILE__); ?>" alt="WooCommerce Single Page Checkout" width="228" height="120"></div></a>
									<a href="https://ajdg.solutions/product/woocommerce-single-page-checkout/" target="_blank"><div class="title"><?php _e('Single Page Checkout', 'analytics-spam-blocker'); ?></div></a>
									<div class="sub_title"><?php _e('WooCommerce Plugin', 'analytics-spam-blocker'); ?></div>
									<div class="cta"><a role="button" class="cta_button" href="https://ajdg.solutions/product/woocommerce-single-page-checkout/" target="_blank">Only &euro; 10,-</a></div>
									<hr>
									<div class="description"><?php _e('Merge your cart and checkout pages into one single page in seconds with no setup required at all.', 'analytics-spam-blocker'); ?></div>
								</div>
							</td>
					</table>
				</div>
			</div>

		</div>
		<div id="right-column" class="ajdg-postbox-container">

			<div class="ajdg-postbox">
				<h2 class="ajdg-postbox-title"><?php _e('Service Stats', 'analytics-spam-blocker'); ?></h2>
				<div id="stats" class="ajdg-postbox-content">
					<table width="100%">
						<tr>
							<td width="25%"><div class="ongoing_large"><?php _e('Subscribers', 'analytics-spam-blocker'); ?><br /><?php echo $stats['active_subscribers']; ?></div></td>
							<td width="25%"><div class="ongoing_large"><?php _e('Blocked Domains', 'analytics-spam-blocker'); ?><br /><?php echo $stats['active_sites']; ?></div></td>
							<td width="25%"><div class="ongoing_large"><?php _e('Reported Domains', 'analytics-spam-blocker'); ?><br /><?php echo $stats['reported_sites']; ?></div></td>
							<td><div class="ongoing_large"><?php _e('All Reports', 'analytics-spam-blocker'); ?><br /><?php echo $stats['reports_submitted']; ?></div></td>
					</table>
				</div>
			</div>

			<div class="ajdg-postbox">
				<h2 class="ajdg-postbox-title"><?php _e('Your Setup', 'analytics-spam-blocker'); ?></h2>
				<div id="your-setup" class="ajdg-postbox-content">
					<strong><?php _e('You Reported', 'analytics-spam-blocker'); ?></strong>
					<p><div class="content_large"><?php echo $stats['reports_user']; ?></div></p>

					<strong><?php _e('Domains in your blocklist', 'analytics-spam-blocker'); ?></strong>
					<p><div class="content_large"><?php echo $blocklist; ?></div></p>

					<strong><?php _e('Next blocklist update', 'analytics-spam-blocker'); ?></strong>
					<p><div class="content_large"><?php echo (!$next_check) ? __('Website not registered!', 'analytics-spam-blocker') : get_date_from_gmt(gmdate('Y-m-d H:i:s', $next_check), get_option('date_format')." H:i"); ?></div></p>

					<?php if($subscription['status'] == 'reg') { ?>
						<?php if($last_check < (time() - 604800) AND $last_check != 0) { ?>					
							<p><?php _e('It has been a week since the last update.', 'analytics-spam-blocker'); ?> <a href="tools.php?page=analytics-spam-blocker&do=check"><?php _e('Force Update', 'analytics-spam-blocker'); ?> &raquo;</a></p>
						<?php }	?>

						<?php if(!wp_next_scheduled('asb_blocklist_update')) { ?>					
							<p><?php _e('Updates are not scheduled.', 'analytics-spam-blocker'); ?> <a href="tools.php?page=analytics-spam-blocker&do=schedule"><?php _e('Schedule Updates', 'analytics-spam-blocker'); ?> &raquo;</a></p>
		 				<?php }	?>

						<?php if(is_array($error)) { ?>					
							<div class="ongoing_large"><?php echo $error['status'].' - '.$error['error']; ?></div>
							<?php _e('Most errors usually resolve themselves after about 24 hours!', 'analytics-spam-blocker'); ?><br /><a class="button" href="https://ajdg.solutions/forums/forum/analytics-spam-blocker/" target="_blank"><?php _e('Contact support if they do not', 'analytics-spam-blocker'); ?></a>
						<?php }	?>
					<?php }	?>
				</div>
			</div>
			
			<div class="ajdg-postbox">
				<h2 class="ajdg-postbox-title"><?php _e('News & Updates', 'analytics-spam-blocker'); ?></h2>
				<div id="support-news" class="ajdg-postbox-content">
					<p><center><a href="https://www.arnan.me" title="Visit Arnan's website" target="_blank"><img src="<?php echo plugins_url("/images/buttons/1.png", __FILE__); ?>" alt="Arnan de Gans website" /></a><a href="https://ajdg.solutions" title="Visit the AJdG Solutions website" target="_blank"><img src="<?php echo plugins_url("/images/buttons/2.png", __FILE__); ?>" alt="AJdG Solutions website" /></a><a href="https://www.twitter.com/arnandegans" title="Arnan de Gans on Twitter" target="_blank"><img src="<?php echo plugins_url("/images/buttons/4.png", __FILE__); ?>" alt="Arnan de Gans on Twitter" /></a><a href="https://ajdgsolutions.tumblr.com" title="AJdG Solutions on Tumblr" target="_blank"><img src="<?php echo plugins_url("/images/buttons/3.png", __FILE__); ?>" alt="AJdG Solutions on Tumblr" /></a></center></p>

					<?php wp_widget_rss_output(array(
						'url' => array('http://ajdg.solutions/feed/'), 
						'items' => 4, 
						'show_summary' => 1, 
						'show_author' => 0, 
						'show_date' => 1)
					); ?>
				</div>
			</div>
			
		</div>
	</div>
</div>