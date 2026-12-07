<?php
/**
 * WBW Currency Switcher for WooCommerce - WooBeWoo_CS_Promo Class
 *
 * @version 2.5.0
 *
 * @author woobewoo
 */

defined( 'ABSPATH' ) || exit;

class WooBeWoo_CS_Promo extends WooBeWoo_CS_Module {
	private $_mainLink = '';
	private $_assetsUrl = '';
	/**
	 * __construct.
	 *
	 * @version 2.5.0
	 */
	public function __construct($d) {
		parent::__construct($d);
		$this->getMainLink();
		WooBeWoo_CS_Dispatcher::addFilter('jsInitVariables', array($this, 'addMainOpts'));
	}

	/**
	 * init.
	 *
	 * @version 2.5.0
	 */
	public function init() {
		parent::init();

		add_action('admin_footer', array($this, 'displayAdminFooter'), 9);
		WooBeWoo_CS_Dispatcher::addFilter('mainAdminTabs', array($this, 'addAdminTab'));
		WooBeWoo_CS_Dispatcher::addFilter('subDestList', array($this, 'addSubDestList'));
		add_action('admin_notices', array($this, 'checkAdminPromoNotices'));
	}

	/**
	 * checkAdminPromoNotices.
	 *
	 * @version 2.5.0
	 */
	public function checkAdminPromoNotices() {
		if(!WooBeWoo_CS_Frame::_()->isAdminPlugOptsPage())	// Our notices - only for our plugin pages for now
			return;
		$notices = array();
		// Start usage
		$startUsage = (int) WooBeWoo_CS_Frame::_()->getModule('options')->get('start_usage');
		$currTime = time();
		$day = 24 * 3600;
		if($startUsage) {	// Already saved
			$rateMsg = sprintf(
				'<h3>%s</h3><p>%s</p>',
				sprintf(
					/* Translators: %s: Plugin Name. */
					__( 'Hey, I noticed you just use %s over a week – that’s awesome!', 'woo-currency' ),
					esc_html( WOOBEWOO_CS_WP_PLUGIN_NAME )
				),
				__( 'Could you please do me a BIG favor and give it a 5-star rating on WordPress? Just to help us spread the word and boost our motivation.', 'woo-currency' )
			);
			$rateMsg .= '<p><a href="#" target="_blank" class="button button-primary" data-statistic-code="done">'. __('Ok, you deserve it', 'woo-currency'). '</a>
			<a href="#" class="button" data-statistic-code="later">'. __('Nope, maybe later', 'woo-currency'). '</a>
			<a href="#" class="button" data-statistic-code="hide">'. __('I already did', 'woo-currency'). '</a></p>';

			$enbPromoLinkMsg = sprintf(
				'<h3>%s</h3>',
				sprintf(
					/* Translators: %s: Plugin Name. */
					__( 'More than eleven days with our %s plugin - Congratulations!', 'woo-currency' ),
					esc_html( WOOBEWOO_CS_WP_PLUGIN_NAME )
				)
			);
			$enbPromoLinkMsg .= sprintf(
				'<p>%s</p>',
				sprintf(
					/* Translators: %s: Link. */
					__(
						'On behalf of the entire %s company, I would like to thank you for being with us, and I really hope that our software has helped you. If you found it useful, please share your opinion by leaving a review.',
						'woo-currency'
					),
					'<a href="https://woobewoo.com/" target="_blank" rel="noopener noreferrer">woobewoo.com</a>'
				)
			);
			$enbPromoLinkMsg .= '<p><a href="https://wordpress.org/plugins/woo-currency/#reviews" class="button button-primary" data-statistic-code="done">'. __('Ok, you deserve it', 'woo-currency'). '</a>
			<a href="#" class="button" data-statistic-code="later">'. __('Nope, maybe later', 'woo-currency'). '</a>
			<a href="#" class="button" data-statistic-code="hide">'. __('Skip', 'woo-currency'). '</a></p>';

			$notices = array(
				'rate_msg' => array('html' => $rateMsg, 'show_after' => 7 * $day),
				'enb_promo_link_msg' => array('html' => $enbPromoLinkMsg, 'show_after' => 11 * $day),
			);
			foreach($notices as $nKey => $n) {
				if($currTime - $startUsage <= $n['show_after']) {
					unset($notices[ $nKey ]);
					continue;
				}
				$done = (int) WooBeWoo_CS_Frame::_()->getModule('options')->get('done_'. $nKey);
				if($done) {
					unset($notices[ $nKey ]);
					continue;
				}
				$hide = (int) WooBeWoo_CS_Frame::_()->getModule('options')->get('hide_'. $nKey);
				if($hide) {
					unset($notices[ $nKey ]);
					continue;
				}
				$later = (int) WooBeWoo_CS_Frame::_()->getModule('options')->get('later_'. $nKey);
				if($later && ($currTime - $later) <= 2 * $day) {	// remember each 2 days
					unset($notices[ $nKey ]);
					continue;
				}
				if($nKey == 'enb_promo_link_msg' && (int)WooBeWoo_CS_Frame::_()->getModule('options')->get('add_love_link')) {
					unset($notices[ $nKey ]);
					continue;
				}
			}
		} else {
			WooBeWoo_CS_Frame::_()->getModule('options')->getModel()->save('start_usage', $currTime);
		}
		if(!empty($notices)) {
			if(isset($notices['rate_msg']) && isset($notices['enb_promo_link_msg']) && !empty($notices['enb_promo_link_msg'])) {
				unset($notices['rate_msg']);	// Show only one from those messages
			}
			$html = '';
			foreach($notices as $nKey => $n) {
				$html .= '<div class="updated notice is-dismissible woobewoo-admin-notice" data-code="'. $nKey. '">'. $n['html']. '</div>';
			}
			WooBeWoo_CS_Html::echo_escaped_html( $html );
		}
	}
	/**
	 * addAdminTab.
	 *
	 * @version 2.4.0
	 */
	public function addAdminTab($tabs) {
		$tabs['overview'] = array(
			'label' => __('Overview', 'woo-currency'), 'callback' => array($this, 'getOverviewTabContent'), 'fa_icon' => 'fa-info', 'sort_order' => 5,
		);
		return $tabs;
	}

	/**
	 * addSubDestList.
	 *
	 * @version 2.4.0
	 */
	public function addSubDestList($subDestList) {
		if(!$this->isPro()) {
			$subDestList = array_merge($subDestList, array(
				'constantcontact' => array('label' => __('Constant Contact - PRO', 'woo-currency'), 'require_confirm' => true),
				'campaignmonitor' => array('label' => __('Campaign Monitor - PRO', 'woo-currency'), 'require_confirm' => true),
				'verticalresponse' => array('label' => __('Vertical Response - PRO', 'woo-currency'), 'require_confirm' => true),
				'sendgrid' => array('label' => __('SendGrid - PRO', 'woo-currency'), 'require_confirm' => true),
				'get_response' => array('label' => __('GetResponse - PRO', 'woo-currency'), 'require_confirm' => true),
				'icontact' => array('label' => __('iContact - PRO', 'woo-currency'), 'require_confirm' => true),
				'activecampaign' => array('label' => __('Active Campaign - PRO', 'woo-currency'), 'require_confirm' => true),
				'mailrelay' => array('label' => __('Mailrelay - PRO', 'woo-currency'), 'require_confirm' => true),
				'arpreach' => array('label' => __('arpReach - PRO', 'woo-currency'), 'require_confirm' => true),
				'sgautorepondeur' => array('label' => __('SG Autorepondeur - PRO', 'woo-currency'), 'require_confirm' => true),
				'benchmarkemail' => array('label' => __('Benchmark - PRO', 'woo-currency'), 'require_confirm' => true),
				'infusionsoft' => array('label' => __('InfusionSoft - PRO', 'woo-currency'), 'require_confirm' => false),
				'salesforce' => array('label' => __('SalesForce - Web-to-Lead - PRO', 'woo-currency'), 'require_confirm' => false),
				'convertkit' => array('label' => __('ConvertKit - PRO', 'woo-currency'), 'require_confirm' => false),
				'myemma' => array('label' => __('Emma - PRO', 'woo-currency'), 'require_confirm' => false),
				'sendinblue' => array('label' => __('SendinBlue - PRO', 'woo-currency'), 'require_confirm' => false),
				'vision6' => array('label' => __('Vision6 - PRO', 'woo-currency'), 'require_confirm' => false),
				'vtiger' => array('label' => __('Vtiger - PRO', 'woo-currency'), 'require_confirm' => false),
				'ymlp' => array('label' => __('Your Mailing List Provider (Ymlp) - PRO', 'woo-currency'), 'require_confirm' => false),
				'fourdem' => array('label' => __('4Dem.it - PRO', 'woo-currency'), 'require_confirm' => false),
				'dotmailer' => array('label' => __('Dotmailer - PRO', 'woo-currency'), 'require_confirm' => false),
			));
		}
		return $subDestList;
	}
	public function getOverviewTabContent() {
		return $this->getView()->getOverviewTabContent();
	}
	/**
	 * displayAdminFooter.
	 *
	 * @version 2.5.0
	 */
	public function displayAdminFooter() {
		if(WooBeWoo_CS_Frame::_()->isAdminPlugPage()) {
			$this->getView()->displayAdminFooter();
		}
	}
	private function _preparePromoLink($link, $ref = '') {
		if(empty($ref))
			$ref = 'user';
		return $link;
	}

	/**
	 * Public shell for private method
	 */
	public function preparePromoLink($link, $ref = '') {
		return $this->_preparePromoLink($link, $ref);
	}
	public function getMainLink() {
		if(empty($this->_mainLink)) {
			$affiliateQueryString = '';
			$this->_mainLink = 'https://woobewoo.com/plugins/woo-currency/' . $affiliateQueryString;
		}
		return $this->_mainLink ;
	}
	public function generateMainLink($params = '') {
		$mainLink = $this->getMainLink();
		if(!empty($params)) {
			return $mainLink. (strpos($mainLink , '?') ? '&' : '?'). $params;
		}
		return $mainLink;
	}

	/**
	 * getContactFormFields.
	 *
	 * @version 2.4.0
	 */
	public function getContactFormFields() {
		$fields = array(
            'name' => array('label' => __('Name', 'woo-currency'), 'valid' => 'notEmpty', 'html' => 'text'),
			'email' => array('label' => __('Email', 'woo-currency'), 'html' => 'email', 'valid' => array('notEmpty', 'email'), 'placeholder' => 'example@mail.com', 'def' => get_bloginfo('admin_email')),
			'website' => array('label' => __('Website', 'woo-currency'), 'html' => 'text', 'placeholder' => 'http://example.com', 'def' => get_bloginfo('url')),
			'subject' => array('label' => __('Subject', 'woo-currency'), 'valid' => 'notEmpty', 'html' => 'text'),
            'category' => array('label' => __('Topic', 'woo-currency'), 'valid' => 'notEmpty', 'html' => 'selectbox', 'options' => array(
				'plugins_options' => __('Plugin options', 'woo-currency'),
				'bug' => __('Report a bug', 'woo-currency'),
				'functionality_request' => __('Require a new functionality', 'woo-currency'),
				'other' => __('Other', 'woo-currency'),
			)),
			'message' => array('label' => __('Message', 'woo-currency'), 'valid' => 'notEmpty', 'html' => 'textarea', 'placeholder' => __('Hello!', 'woo-currency')),
        );
		foreach($fields as $k => $v) {
			if(isset($fields[ $k ]['valid']) && !is_array($fields[ $k ]['valid']))
				$fields[ $k ]['valid'] = array( $fields[ $k ]['valid'] );
		}
		return $fields;
	}
	/**
	 * isPro.
	 *
	 * @version 2.5.0
	 */
	public function isPro() {
		static $isPro;
		if(is_null($isPro)) {
			// license is always active with PRO - even if license key was not entered,
			// add_options module was from the begining of the times in PRO, and will be active only once user will activate license on site
			$isPro = WooBeWoo_CS_Frame::_()->getModule('license') && WooBeWoo_CS_Frame::_()->getModule('on_exit');
		}
		return $isPro;
	}
	public function getContactLink() {
		return $this->getMainLink(). '#contact';
	}
	public function addMainOpts($opts) {
		$title = 'WordPress WooCurrency Plugin';
		$opts['options']['love_link_html'] = '<a title="'. $title. '" style="color: #26bfc1 !important; font-size: 9px; position: absolute; bottom: 15px; right: 15px;" href="'. $this->generateMainLink('utm_source=plugin&utm_medium=love_link&utm_campaign=woocurrency'). '" target="_blank">'
			. $title
			. '</a>';
		return $opts;
	}
	public function getContactFormPlgUrl() {
		return 'http://wordpress.org/support/plugin/contact-form-by-woobewoo';
	}
	/**
	 * getProOptions.
	 *
	 * @version 2.5.0
	 */
	public function getProOptions($returnBool = false) {
		$proModule = WooBeWoo_CS_Frame::_()->getModule('options_pro');
		if ($returnBool) {
			$proModule = isset($proModule) ? true : false;
		}
		return $proModule;
	}

}
