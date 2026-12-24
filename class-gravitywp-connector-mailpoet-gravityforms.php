<?php
/**
 * GravityWP_Connector_MailPoet_GravityForms
 *
 * @package GravityWP\Connector_MailPoet_GravityForms
 */

namespace GravityWP\Connector_MailPoet_GravityForms;

defined( 'ABSPATH' ) || die();

use GFFeedAddOn;
use GFForms;

GFForms::include_feed_addon_framework();


/**
 * Class GravityWP_Connector_MailPoet_GravityForms
 *
 * @author GravityWP
 * @since v1.0.0
 * @see GFAddOn
 *
 * @global
 */
class GravityWP_Connector_MailPoet_GravityForms extends GFFeedAddOn {

	/**
	 * Version of the plugin.
	 *
	 * @var string $_version
	 */
	protected $_version = GRAVITYWP_MP_GF_VERSION;

	/**
	 * Minimum Gravity Forms version required.
	 *
	 * @var string $_min_gravityforms_version
	 */
	protected $_min_gravityforms_version = '2.4';

	/**
	 * Plugin slug.
	 *
	 * @var string $_slug
	 */
	protected $_slug = 'connector-for-gravityforms-mailpoet';

	/**
	 * Plugin path.
	 *
	 * @var string $_path
	 */
	protected $_path = 'connector-for-gravityforms-mailpoet/connector-for-gravityforms-mailpoet.php';

	/**
	 * Full plugin file path.
	 *
	 * @var string $_full_path
	 */
	protected $_full_path = __FILE__;

	/**
	 * Plugin title.
	 *
	 * @var string $_title
	 */
	protected $_title = 'Connector for MailPoet and Gravity Forms';

	/**
	 * Short plugin title.
	 *
	 * @var string $_short_title
	 */
	protected $_short_title = 'MailPoet Connector';

	/**
	 * Instance of this class.
	 *
	 * @var GravityWP_Connector_MailPoet_GravityForms $_instance
	 */
	private static $_instance = null;

	/**
	 * Defines the capabilities needed,
	 *
	 * @since  1.0
	 * @access protected
	 * @var    array $_capabilities The capabilities needed for the Add-On
	 */
	protected $_capabilities = array( 'gravitywp_connector_mailpoet_gf_form_settings', 'gravitywp_connector_mailpoet_gf_uninstall' );

	/**
	 * Defines the capability needed to access the Add-On form settings page.
	 *
	 * @since  1.0
	 * @access protected
	 * @var    string $_capabilities_form_settings The capability needed to access the Add-On form settings page.
	 */
	protected $_capabilities_form_settings = 'gravitywp_connector_mailpoet_gf_form_settings';

	/**
	 * Defines the capability needed to uninstall the Add-On.
	 *
	 * @since  1.0
	 * @access protected
	 * @var    string $_capabilities_uninstall The capability needed to uninstall the Add-On.
	 */
	protected $_capabilities_uninstall = 'gravitywp_connector_mailpoet_gf_uninstall';

	/**
	 * Get an instance of this class.
	 *
	 * @return GravityWP_Connector_MailPoet_GravityForms
	 */
	public static function get_instance() {
		if ( self::$_instance === null ) {
			self::$_instance = new GravityWP_Connector_MailPoet_GravityForms();
		}

		return self::$_instance;
	}

		/**
		 * Configures which columns should be displayed on the feed list page.
		 *
		 * @return array<mixed>
		 */
	public function feed_list_columns() {
		return array(
			'feedname'      => esc_html__( 'Name', 'connector-for-gravityforms-mailpoet' ),
			'mailpoet_list' => esc_html__( 'MailPoet Lists', 'connector-for-gravityforms-mailpoet' ),
		);
	}

	/**
	 * Returns the names of the selected MailPoet lists for the feed list page.
	 *
	 * @since 1.0.3
	 *
	 * @param array<mixed> $feed The current feed.
	 *
	 * @return string
	 */
	public function get_column_value_mailpoet_list( $feed ) {
		return implode( ', ', $this->get_selected_lists( $feed ) );
	}

	/**
	 * Feed settings fields.
	 *
	 * @return array<mixed>
	 */
	public function feed_settings_fields() {
		$settings = array(
			array(
				'title'  => esc_html__( 'MailPoet Feed Settings', 'connector-for-gravityforms-mailpoet' ),
				'fields' => array(
					array(
						'label'    => esc_html__( 'Feed name', 'connector-for-gravityforms-mailpoet' ),
						'type'     => 'text',
						'name'     => 'feedname',
						'class'    => '',
						'required' => true,
					),
					array(
						'name'      => 'mappedfields',
						'label'     => esc_html__( 'Map Fields', 'connector-for-gravityforms-mailpoet' ),
						'type'      => 'field_map',
						'tooltip'   => esc_html__( 'Map the Gravity Form fields to the MailPoet subscriber fields', 'connector-for-gravityforms-mailpoet' ),
						'field_map' => array(
							array(
								'name'  => 'first_name',
								'label' => esc_html__( 'First Name', 'connector-for-gravityforms-mailpoet' ),
							),
							array(
								'name'  => 'last_name',
								'label' => esc_html__( 'Last Name', 'connector-for-gravityforms-mailpoet' ),

							),
							array(
								'name'       => 'email',
								'label'      => esc_html__( 'Email', 'connector-for-gravityforms-mailpoet' ),
								'field_type' => array( 'email', 'hidden' ),
							),
						),
					),
					array(
						'label'   => esc_html__( 'Existing subscribers', 'connector-for-gravityforms-mailpoet' ),
						'type'    => 'checkbox',
						'name'    => 'existing_subscriber',
						'choices' => array(
							array(
								'label' => esc_html__( 'Update the name of the existing subscriber', 'connector-for-gravityforms-mailpoet' ),
								'name'  => 'update_existing_subscriber',
							),
						),
					),
					$this->get_mplists_setting_array(),
					array(
						'name'           => 'condition',
						'label'          => esc_html__( 'Condition', 'connector-for-gravityforms-mailpoet' ),
						'type'           => 'feed_condition',
						'checkbox_label' => esc_html__( 'Enable Condition', 'connector-for-gravityforms-mailpoet' ),
						'instructions'   => esc_html__( 'Process this feed if', 'connector-for-gravityforms-mailpoet' ),
					),
				),
			),
		);

		$required_fields = $this->get_required_custom_fields();
		if ( ! empty( $required_fields ) ) {
			$warning = sprintf(
				/* translators: %s: comma separated list of MailPoet custom field names. */
				esc_html__( 'MailPoet has required custom fields: %s. This connector does not send custom fields, so MailPoet can refuse new subscribers. Make these fields optional in MailPoet to add subscribers with this feed.', 'connector-for-gravityforms-mailpoet' ),
				'<strong>' . implode( ', ', $required_fields ) . '</strong>'
			);

			array_unshift(
				$settings[0]['fields'],
				array(
					'name' => 'required_custom_fields_warning',
					'type' => 'html',
					'html' => '<div class="alert warning"><p>' . $warning . '</p></div>',
				)
			);
		}

		return $settings;
	}

	/**
	 * Returns the names of the required MailPoet custom fields, which this connector can't fill.
	 *
	 * @since 1.0.3
	 *
	 * @return array<string> The escaped field names.
	 */
	private function get_required_custom_fields() {
		if ( ! class_exists( \MailPoet\API\API::class ) ) {
			return array();
		}

		$names = array();

		try {
			foreach ( \MailPoet\API\API::MP( 'v1' )->getSubscriberFields() as $field ) {
				// The default fields (email, first_name and last_name) don't have the cf_ prefix.
				if ( strpos( (string) rgar( $field, 'id' ), 'cf_' ) === 0 && rgars( $field, 'params/required' ) ) {
					$names[] = esc_html( $field['name'] );
				}
			}
		} catch ( \Exception $e ) {
			$this->log_error( __METHOD__ . '(): MailPoet API Error: ' . $e->getMessage() );
		}

		return $names;
	}

	/**
	 * Returns the MailPoet lists as settings array.
	 *
	 * @since 1.0
	 *
	 * @return array<mixed>
	 */
	protected function get_mplists_setting_array() {
		$mp_lists = $this->get_mailpoet_lists();
		$choices  = array();

		foreach ( $mp_lists as $list ) {
			$choices[] = array(
				'label' => $list['label'],
				'name'  => 'mp_lists_' . $list['value'],
			);

		}

		if ( empty( $choices ) ) {
			return array(
				'name'  => 'no_lists',
				'label' => esc_html__( 'MailPoet Lists', 'connector-for-gravityforms-mailpoet' ),
				'type'  => 'html',
				'html'  => esc_html__( "You don't have any lists set up.", 'connector-for-gravityforms-mailpoet' ),
			);
		}

		return array(
			'name'     => 'mailpoet_lists',
			'required' => true,
			'label'    => esc_html__( 'MailPoet Lists', 'connector-for-gravityforms-mailpoet' ),
			'type'     => 'checkbox',
			'choices'  => $choices,
		);
	}

	/**
	 * Retrieve available MailPoet lists.
	 *
	 * @return array<mixed>
	 */
	private function get_mailpoet_lists() {
		if ( ! class_exists( \MailPoet\API\API::class ) ) {
			$this->log_error( __METHOD__ . '(): MailPoet API class does not exist.' );
			return array();
		}

		$mailpoet_api = \MailPoet\API\API::MP( 'v1' );
		$lists        = array();

		try {
			$mailpoet_lists = $mailpoet_api->getLists();
			foreach ( $mailpoet_lists as $list ) {
				$lists[] = array(
					'label' => esc_html( $list['name'] ),
					'value' => esc_attr( $list['id'] ),
				);
			}
		} catch ( \Exception $e ) {
			$this->log_error( __METHOD__ . '(): MailPoet API Error: ' . $e->getMessage() );
		}

		return $lists;
	}

	/**
	 * Returns the MailPoet lists that are selected in the feed.
	 *
	 * @since 1.0.3
	 *
	 * @param array<mixed> $feed The current feed.
	 *
	 * @return array<string> The escaped list names, keyed by list ID.
	 */
	private function get_selected_lists( $feed ) {
		$selected_lists = array();
		foreach ( $this->get_mailpoet_lists() as $list ) {
			if ( rgars( $feed, 'meta/mp_lists_' . $list['value'] ) === '1' ) {
				$selected_lists[ $list['value'] ] = $list['label'];
			}
		}

		return $selected_lists;
	}

	/**
	 * Process feed on form submission.
	 *
	 * @param array<mixed> $feed The current feed.
	 * @param array<mixed> $entry The Entry object.
	 * @param array<mixed> $form The Form object.
	 *
	 * @return null|array<mixed> Return null or modified entry.
	 */
	public function process_feed( $feed, $entry, $form ) {
		if ( ! class_exists( \MailPoet\API\API::class ) ) {
			$this->log_error( __METHOD__ . '(): MailPoet API class does not exist.' );
			return $entry;
		}

		// Get the selected MailPoet lists from the feed meta.
		$selected_lists = array_map( 'strval', array_keys( $this->get_selected_lists( $feed ) ) );

		// Collect email and other fields from the entry..
		$email      = rgar( $entry, $feed['meta']['mappedfields_email'] );
		$first_name = rgar( $entry, $feed['meta']['mappedfields_first_name'] );
		$last_name  = rgar( $entry, $feed['meta']['mappedfields_last_name'] );

		$subscriber = array(
			'email'      => $email,
			'first_name' => $first_name,
			'last_name'  => $last_name,
		);

		// Default options.
		$options = array();

		// Get MailPoet API instance.
		$mailpoet_api = \MailPoet\API\API::MP( 'v1' );

		try {
			// Check if subscriber exists.
			$existing_subscriber = $mailpoet_api->getSubscriber( $subscriber['email'] );
		} catch ( \Exception $e ) {
			$existing_subscriber = false;
		}

		try {
			if ( ! $existing_subscriber ) {
				$mailpoet_api->addSubscriber( $subscriber, $selected_lists, $options );
			} else {
				// Optionally update the subscriber..
				if ( rgar( $feed['meta'], 'update_existing_subscriber' ) ) {
					$mailpoet_api->updateSubscriber( $subscriber['email'], $subscriber );
				}
				// Subscriber exists, add to new lists..
				$mailpoet_api->subscribeToLists( $subscriber['email'], $selected_lists, $options );
			}
			if ( empty( $selected_lists ) ) {
				// MailPoet accepts a new subscriber without a list, for example when the selected lists were deleted.
				$this->add_note( $entry['id'], esc_html__( 'The subscriber was added to MailPoet, but not to a list, because the lists selected in the feed were not found.', 'connector-for-gravityforms-mailpoet' ), 'error' );
			} else {
				$this->add_note( $entry['id'], esc_html__( 'The subscriber was added to the selected MailPoet lists.', 'connector-for-gravityforms-mailpoet' ), 'success' );
			}
		} catch ( \Exception $e ) {
			$this->log_error( __METHOD__ . '(): MailPoet API Error: ' . $e->getMessage() );
			// MailPoet can also return an error after it saved the subscriber, for example when the confirmation email was not sent.
			/* translators: %s: error message from MailPoet. */
			$this->add_note( $entry['id'], sprintf( esc_html__( 'MailPoet returned an error while adding the subscriber: %s', 'connector-for-gravityforms-mailpoet' ), esc_html( $e->getMessage() ) ), 'error' );
		}

		return $entry;
	}
}
