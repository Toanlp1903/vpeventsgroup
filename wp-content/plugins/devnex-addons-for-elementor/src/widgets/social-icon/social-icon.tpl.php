<?php
if (!defined('ABSPATH')) {
	exit;
}
/**
 * View template for Social Icon widget
 *
 * @package DEVNEX\Templates
 */

use Elementor\Icons_Manager;


$social_icon_classes = array(
	'dnetor-social-icons',
	'dnetor-social-' . $settings['shape'],
);

$social_animation = '';
if (!empty($settings['hover_animation'])) {
	$social_animation = 'elementor-animation-' . $settings['hover_animation'];
}

$this->add_render_attribute('social_icon', 'class', $social_icon_classes);
?>

<ul <?php $this->print_render_attribute_string('social_icon') ?>>
	<?php foreach ($settings['icon_list'] as $index => $item) : ?>
		<?php
		$items_classes = $this->get_repeater_setting_key('items_class', 'icon_list', $index);
		$items_links   = $this->get_repeater_setting_key('items_link', 'icon_list', $index);

		$social = '';
		if ($item['title'] == '') {
			if ('svg' !== $item['social_icon']['library']) {
				$social = explode(' ', $item['social_icon']['value']);
				if (empty($social[1])) {
					$social = '';
				} else {
					$social = str_replace('fa-', '', $social[1]);
				}
				$social_icon = 'dnetor-social-' . $social;
			} else {
				$social_icon = 'dnetor-social-svg';
			}
		} else {
			$social_icon = 'dnetor-social-' . $item['title'];
		}

		$social_icon_tag = 'span';

		if ($item['link']['url'] !== '') {
			$this->add_link_attributes($items_links, $item['link']);
			$social_icon_tag = 'a';
		}

		$social_classes   = array($social_icon, 'elementor-repeater-item-' . $item['_id'], 'dnetor-icons');
		if (!empty($social_animation)) {
			$social_classes[] = $social_animation;
		}

		if ($item['title'] == '') {
			$socials_title = $social;
		} else {
			$socials_title = $item['title'];
		}

		$this->add_render_attribute($items_classes, array(
			'class' =>  $social_classes,
			'title' => $socials_title,
		));
		$this->add_render_attribute($items_links, 'class', 'dnetor-icon');
		?>
		<li <?php $this->print_render_attribute_string($items_classes); ?>>
			<?php printf('<%1$s %2$s>', esc_html($social_icon_tag), wp_kses_post($this->get_render_attribute_string($items_links)));
			Icons_Manager::render_icon($item['social_icon']); ?>
			<?php if ($settings['shape'] === 'text' && $item['title'] == '') : ?>
				<span class="dnetor-text-social"><?php echo esc_html($social); ?></span>
			<?php endif; ?>
			<?php if ($settings['shape'] === 'text' && $item['title'] !== '') : ?>
				<span class="dnetor-text-social"><?php echo esc_html($item['title']); ?></span>
			<?php endif;
			printf('</%1$s>', esc_html($social_icon_tag)); ?>
		</li>
	<?php endforeach; ?>
</ul>