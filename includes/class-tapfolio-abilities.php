<?php
/**
 * WordPress Abilities API.
 *
 * @package Tapfolio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers the abilities that let AI clients manage contact persons, e.g. through an MCP plugin.
 *
 * The hooks only fire on WordPress 6.9 and higher, older versions ignore this class.
 * Labels are translated for the admin; descriptions are read by the AI and stay in English.
 */
class Tapfolio_Abilities {

	const CATEGORY = 'tapfolio';

	/**
	 * Contact fields: name in the abilities => meta key.
	 */
	const FIELDS = array(
		'first_name' => 'kontakt_vorname',
		'last_name'  => 'kontakt_name',
		'company'    => 'kontakt_firma',
		'position'   => 'kontakt_position',
		'street'     => 'anschrift_strase',
		'postcode'   => 'anschrift_plz',
		'city'       => 'anschrift_ort',
		'state'      => 'anschrift_bundesland',
		'phone'      => 'telefon_rufnummer',
		'mobile'     => 'telefon_mobil',
		'fax'        => 'telefon_fax',
		'email'      => 'e-mail_e-mail',
		'website'    => 'e-mail_webseite',
	);

	/**
	 * Post statuses that can be read. Contact persons in the trash are left out.
	 */
	const STATUSES = array( 'publish', 'draft', 'pending', 'private', 'future' );

	/**
	 * Hook up.
	 *
	 * @return void
	 */
	public static function init() {
		add_action( 'wp_abilities_api_categories_init', array( __CLASS__, 'register_category' ) );
		add_action( 'wp_abilities_api_init', array( __CLASS__, 'register' ) );
	}

	/**
	 * Register the ability category.
	 *
	 * @return void
	 */
	public static function register_category() {
		wp_register_ability_category(
			self::CATEGORY,
			array(
				'label'       => 'Tapfolio',
				'description' => __( 'Manage contact persons and departments.', 'tapfolio' ),
			)
		);
	}

	/**
	 * Register all abilities.
	 *
	 * @return void
	 */
	public static function register() {
		$read   = array(
			'readonly'    => true,
			'destructive' => false,
			'idempotent'  => true,
		);
		$change = array(
			'readonly'    => false,
			'destructive' => true,
			'idempotent'  => true,
		);
		// No "destructive" value: MCP plugins may enable abilities marked as not destructive without asking.
		$create = array(
			'readonly'   => false,
			'idempotent' => false,
		);

		$person_id     = self::id_schema( 'Contact person ID from tapfolio/persons-query.' );
		$department_id = self::id_schema( 'Department ID from tapfolio/departments-query.' );
		$person        = array( 'person' => self::person_schema() );
		$department    = array( 'department' => self::department_schema() );

		self::add(
			'persons-query',
			__( 'Find contact persons', 'tapfolio' ),
			'Find contact persons (Ansprechpartner) and read their contact details, departments and portrait. Without arguments it returns all of them by name, including drafts.',
			array(
				'search'        => array(
					'type'        => 'string',
					'description' => 'Text in the name or in any contact field, e.g. a phone number or position.',
				),
				'department_id' => $department_id,
				'status'        => array(
					'type'    => 'string',
					'enum'    => array_merge( array( 'any' ), self::STATUSES ),
					'default' => 'any',
				),
				'orderby'       => array(
					'type'    => 'string',
					'enum'    => array( 'title', 'date', 'modified' ),
					'default' => 'title',
				),
				'order'         => array(
					'type'    => 'string',
					'enum'    => array( 'asc', 'desc' ),
					'default' => 'asc',
				),
				'page'          => array(
					'type'    => 'integer',
					'minimum' => 1,
					'default' => 1,
				),
				'per_page'      => array(
					'type'    => 'integer',
					'minimum' => 1,
					'maximum' => 100,
					'default' => 20,
				),
			),
			array(),
			array(
				'persons' => array(
					'type'  => 'array',
					'items' => self::person_schema(),
				),
				'total'   => array(
					'type'        => 'integer',
					'description' => 'Number of matching contact persons on all pages.',
				),
			),
			$read
		);

		self::add(
			'person-create',
			__( 'Create a contact person', 'tapfolio' ),
			'Create a contact person. It is saved as a draft unless status is "publish". Search first, so nobody is created twice.',
			self::person_input( false ),
			array( 'first_name', 'last_name' ),
			$person,
			$create
		);

		self::add(
			'person-update',
			__( 'Change a contact person', 'tapfolio' ),
			'Change a contact person. Only the submitted fields change; an empty text clears a field. Changes to a published contact person are live immediately and there are no revisions.',
			array( 'id' => $person_id ) + self::person_input( true ),
			array( 'id' ),
			$person,
			$change
		);

		self::add(
			'person-delete',
			__( 'Move a contact person to the trash', 'tapfolio' ),
			'Move a contact person to the trash. The page and the vCard stop working immediately. It can be restored in the WordPress admin until the trash is emptied.',
			array( 'id' => $person_id ),
			array( 'id' ),
			array( 'trashed' => array( 'type' => 'boolean' ) ) + $person,
			$change
		);

		self::add(
			'departments-query',
			__( 'List departments', 'tapfolio' ),
			'List all departments (Abteilungen) with their email address and the number of published contact persons.',
			array(),
			array(),
			array(
				'departments' => array(
					'type'  => 'array',
					'items' => self::department_schema(),
				),
			),
			$read
		);

		self::add(
			'department-create',
			__( 'Create a department', 'tapfolio' ),
			'Create a department that contact persons can be assigned to.',
			self::department_input(),
			array( 'name' ),
			$department,
			$create,
			'can_edit_departments'
		);

		self::add(
			'department-update',
			__( 'Change a department', 'tapfolio' ),
			'Change the name or email address of a department. Only the submitted fields change, live immediately.',
			array( 'id' => $department_id ) + self::department_input(),
			array( 'id' ),
			$department,
			$change,
			'can_edit_departments'
		);

		self::add(
			'department-delete',
			__( 'Delete a department', 'tapfolio' ),
			'Delete a department permanently; there is no trash. Its contact persons are kept but lose this department.',
			array( 'id' => $department_id ),
			array( 'id' ),
			array( 'deleted' => array( 'type' => 'boolean' ) ) + $department,
			$change,
			'can_delete_departments'
		);
	}

	/**
	 * Register one ability. "person-create" is handled by the method person_create().
	 *
	 * @param string   $name        Name without the namespace.
	 * @param string   $label       Translated label.
	 * @param string   $description Description for the AI.
	 * @param array    $input       Input properties.
	 * @param string[] $required    Required input properties.
	 * @param array    $output      Output properties.
	 * @param array    $annotations Behavior hints.
	 * @param string   $permission  Method that checks the permission.
	 * @return void
	 */
	private static function add( $name, $label, $description, array $input, array $required, array $output, array $annotations, $permission = 'can_edit_persons' ) {
		$args = array(
			'label'               => $label,
			'description'         => $description,
			'category'            => self::CATEGORY,
			'output_schema'       => array(
				'type'       => 'object',
				'properties' => $output,
			),
			'execute_callback'    => array( __CLASS__, str_replace( '-', '_', $name ) ),
			'permission_callback' => array( __CLASS__, $permission ),
			'meta'                => array( 'annotations' => $annotations ),
		);

		if ( $input ) {
			$args['input_schema'] = array(
				'type'                 => 'object',
				'properties'           => $input,
				'additionalProperties' => false,
			);
			if ( $required ) {
				$args['input_schema']['required'] = $required;
			} else {
				$args['input_schema']['default'] = array();
			}
		}

		wp_register_ability( 'tapfolio/' . $name, $args );
	}

	// Permissions: the same capabilities as in the admin.

	/**
	 * Whether the user can open the list of contact persons. Single ones are checked in the callbacks.
	 *
	 * @return bool
	 */
	public static function can_edit_persons() {
		return current_user_can( get_post_type_object( Tapfolio_Post_Type::POST_TYPE )->cap->edit_posts );
	}

	/**
	 * Whether the user can create and change departments.
	 *
	 * @return bool
	 */
	public static function can_edit_departments() {
		return current_user_can( get_taxonomy( Tapfolio_Post_Type::TAXONOMY )->cap->edit_terms );
	}

	/**
	 * Whether the user can delete departments.
	 *
	 * @return bool
	 */
	public static function can_delete_departments() {
		return current_user_can( get_taxonomy( Tapfolio_Post_Type::TAXONOMY )->cap->delete_terms );
	}

	// Callbacks. The Abilities API has already checked the input against the schema.

	/**
	 * Find contact persons.
	 *
	 * @param array $input Input.
	 * @return array
	 */
	public static function persons_query( $input = array() ) {
		$input  = (array) $input;
		$status = isset( $input['status'] ) ? $input['status'] : 'any';
		$search = isset( $input['search'] ) ? sanitize_text_field( $input['search'] ) : '';

		$args = array(
			'post_type'      => Tapfolio_Post_Type::POST_TYPE,
			'post_status'    => 'any' === $status ? self::STATUSES : $status,
			'orderby'        => isset( $input['orderby'] ) ? $input['orderby'] : 'title',
			'order'          => isset( $input['order'] ) ? $input['order'] : 'asc',
			'posts_per_page' => isset( $input['per_page'] ) ? (int) $input['per_page'] : 20,
			'paged'          => isset( $input['page'] ) ? (int) $input['page'] : 1,
		);

		if ( ! empty( $input['department_id'] ) ) {
			// phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- small table, admin use only.
			$args['tax_query'] = array(
				array(
					'taxonomy' => Tapfolio_Post_Type::TAXONOMY,
					'terms'    => (int) $input['department_id'],
				),
			);
		}

		if ( '' !== $search ) {
			$args['post__in'] = self::search_ids( $search );
			if ( ! $args['post__in'] ) {
				return array(
					'persons' => array(),
					'total'   => 0,
				);
			}
		}

		$query = new WP_Query( $args );
		return array(
			'persons' => array_map( array( __CLASS__, 'format_person' ), $query->posts ),
			'total'   => (int) $query->found_posts,
		);
	}

	/**
	 * Create a contact person.
	 *
	 * @param array $input Input.
	 * @return array|WP_Error
	 */
	public static function person_create( $input ) {
		return self::save_person( (array) $input, null );
	}

	/**
	 * Change a contact person.
	 *
	 * @param array $input Input.
	 * @return array|WP_Error
	 */
	public static function person_update( $input ) {
		$input = (array) $input;
		$post  = self::get_person( $input['id'], 'edit_post' );
		return is_wp_error( $post ) ? $post : self::save_person( $input, $post );
	}

	/**
	 * Move a contact person to the trash.
	 *
	 * @param array $input Input.
	 * @return array|WP_Error
	 */
	public static function person_delete( $input ) {
		$input = (array) $input;
		$post  = self::get_person( $input['id'], 'delete_post' );
		if ( is_wp_error( $post ) ) {
			return $post;
		}
		if ( ! EMPTY_TRASH_DAYS ) {
			// wp_trash_post() would delete permanently.
			return new WP_Error( 'tapfolio_no_trash', __( 'The trash is switched off on this website. Please delete the contact person in the WordPress admin.', 'tapfolio' ) );
		}
		if ( ! wp_trash_post( $post->ID ) ) {
			return new WP_Error( 'tapfolio_delete_failed', __( 'The contact person could not be moved to the trash.', 'tapfolio' ) );
		}
		return array(
			'trashed' => true,
			'person'  => self::format_person( get_post( $post->ID ) ),
		);
	}

	/**
	 * List the departments.
	 *
	 * @return array|WP_Error
	 */
	public static function departments_query() {
		$terms = get_terms(
			array(
				'taxonomy'   => Tapfolio_Post_Type::TAXONOMY,
				'hide_empty' => false,
			)
		);
		if ( is_wp_error( $terms ) ) {
			return $terms;
		}
		return array( 'departments' => array_map( array( __CLASS__, 'format_department' ), $terms ) );
	}

	/**
	 * Create a department.
	 *
	 * @param array $input Input.
	 * @return array|WP_Error
	 */
	public static function department_create( $input ) {
		return self::save_department( (array) $input, 0 );
	}

	/**
	 * Change a department.
	 *
	 * @param array $input Input.
	 * @return array|WP_Error
	 */
	public static function department_update( $input ) {
		$input = (array) $input;
		$term  = self::get_department( $input['id'] );
		return is_wp_error( $term ) ? $term : self::save_department( $input, $term->term_id );
	}

	/**
	 * Delete a department.
	 *
	 * @param array $input Input.
	 * @return array|WP_Error
	 */
	public static function department_delete( $input ) {
		$input = (array) $input;
		$term  = self::get_department( $input['id'] );
		if ( is_wp_error( $term ) ) {
			return $term;
		}

		$department = self::format_department( $term );
		$deleted    = wp_delete_term( $term->term_id, Tapfolio_Post_Type::TAXONOMY );
		if ( is_wp_error( $deleted ) ) {
			return $deleted;
		}
		return array(
			'deleted'    => (bool) $deleted,
			'department' => $department,
		);
	}

	// Reading and saving.

	/**
	 * IDs of the contact persons with a text in the title or a contact field.
	 *
	 * @param string $search Text.
	 * @return int[]
	 */
	private static function search_ids( $search ) {
		$args = array(
			'post_type'      => Tapfolio_Post_Type::POST_TYPE,
			'post_status'    => self::STATUSES,
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'no_found_rows'  => true,
		);

		$by_title = get_posts( $args + array( 's' => $search ) );
		$by_field = get_posts(
			$args + array(
				// phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- small table, admin use only.
				'meta_query' => array(
					array(
						'key'         => array_values( self::FIELDS ),
						'compare_key' => 'IN',
						'value'       => $search,
						'compare'     => 'LIKE',
					),
				),
			)
		);
		return array_unique( array_merge( $by_title, $by_field ) );
	}

	/**
	 * Get a contact person the user may edit or delete.
	 *
	 * @param int    $id         Post ID.
	 * @param string $capability Meta capability.
	 * @return WP_Post|WP_Error
	 */
	private static function get_person( $id, $capability ) {
		$post = get_post( (int) $id );
		if ( ! $post || Tapfolio_Post_Type::POST_TYPE !== $post->post_type || ! in_array( $post->post_status, self::STATUSES, true ) ) {
			return new WP_Error( 'tapfolio_not_found', __( 'This contact person does not exist or is in the trash.', 'tapfolio' ) );
		}
		return current_user_can( $capability, $post->ID ) ? $post : self::forbidden();
	}

	/**
	 * Get a department.
	 *
	 * @param int $id Term ID.
	 * @return WP_Term|WP_Error
	 */
	private static function get_department( $id ) {
		$term = get_term( (int) $id, Tapfolio_Post_Type::TAXONOMY );
		if ( $term instanceof WP_Term ) {
			return $term;
		}
		/* translators: %d: department ID. */
		return new WP_Error( 'tapfolio_not_found', sprintf( __( 'There is no department with the ID %d.', 'tapfolio' ), $id ) );
	}

	/**
	 * Save a contact person. Everything is checked before the first write.
	 *
	 * @param array        $input Submitted fields.
	 * @param WP_Post|null $post  Contact person, null creates a new one.
	 * @return array|WP_Error
	 */
	private static function save_person( array $input, $post ) {
		$meta = self::contact_values( $input );
		if ( is_wp_error( $meta ) ) {
			return $meta;
		}

		$departments = isset( $input['department_ids'] ) ? array_map( 'intval', $input['department_ids'] ) : null;
		foreach ( (array) $departments as $id ) {
			$term = self::get_department( $id );
			if ( is_wp_error( $term ) ) {
				return $term;
			}
		}

		if ( ! empty( $input['portrait_id'] ) && ! wp_attachment_is_image( $input['portrait_id'] ) ) {
			return new WP_Error( 'tapfolio_invalid_portrait', __( 'The portrait must be the ID of an image in the media library.', 'tapfolio' ) );
		}

		$old_status = $post ? $post->post_status : '';
		$status     = isset( $input['status'] ) ? $input['status'] : ( $post ? $old_status : 'draft' );
		if ( 'publish' === $status && 'publish' !== $old_status && ! current_user_can( get_post_type_object( Tapfolio_Post_Type::POST_TYPE )->cap->publish_posts ) ) {
			return self::forbidden();
		}

		$data = array(
			'post_type'   => Tapfolio_Post_Type::POST_TYPE,
			'post_status' => $status,
		);

		$old_name = $post ? self::full_name( $post->ID, array() ) : '';
		$new_name = self::full_name( $post ? $post->ID : 0, $meta );
		// A title that was entered by hand stays, one that was filled in from the name follows it.
		if ( ! $post || ( $new_name !== $old_name && in_array( trim( $post->post_title ), array( '', $old_name ), true ) ) ) {
			$data['post_title'] = wp_slash( $new_name );
		}

		if ( $post ) {
			$saved = wp_update_post( array( 'ID' => $post->ID ) + $data, true );
		} else {
			$saved = wp_insert_post( $data, true );
		}
		if ( is_wp_error( $saved ) ) {
			return $saved;
		}

		foreach ( $meta as $key => $value ) {
			if ( '' === $value ) {
				delete_post_meta( $saved, $key );
			} else {
				update_post_meta( $saved, $key, wp_slash( $value ) );
			}
		}
		if ( null !== $departments ) {
			wp_set_object_terms( $saved, $departments, Tapfolio_Post_Type::TAXONOMY );
		}
		if ( isset( $input['portrait_id'] ) ) {
			if ( $input['portrait_id'] ) {
				set_post_thumbnail( $saved, (int) $input['portrait_id'] );
			} else {
				delete_post_thumbnail( $saved );
			}
		}

		return array( 'person' => self::format_person( get_post( $saved ) ) );
	}

	/**
	 * Submitted contact fields as sanitized meta values.
	 *
	 * @param array $input Submitted fields.
	 * @return array|WP_Error Meta key => value.
	 */
	private static function contact_values( array $input ) {
		$definitions = Tapfolio_Fields::fields();
		$meta        = array();
		foreach ( array_intersect_key( self::FIELDS, $input ) as $name => $key ) {
			$field        = $definitions[ $key ];
			$raw          = trim( $input[ $name ] );
			$meta[ $key ] = Tapfolio_Fields::sanitize_value( $raw, $field['type'] );

			// The admin form drops invalid values silently, here the AI has to know.
			$invalid = '' === $meta[ $key ] ? ( '' !== $raw || ! empty( $field['required'] ) ) : ( 'email' === $field['type'] && $raw !== $meta[ $key ] );
			if ( $invalid ) {
				/* translators: %s: field label. */
				return new WP_Error( 'tapfolio_invalid_field', sprintf( __( 'The value for "%s" is not valid.', 'tapfolio' ), $field['label'] ) );
			}
		}
		return $meta;
	}

	/**
	 * First and last name, new values first.
	 *
	 * @param int   $post_id Post ID, 0 for a new contact person.
	 * @param array $meta    New meta values.
	 * @return string
	 */
	private static function full_name( $post_id, array $meta ) {
		$parts = array();
		foreach ( array( self::FIELDS['first_name'], self::FIELDS['last_name'] ) as $key ) {
			$parts[] = isset( $meta[ $key ] ) ? $meta[ $key ] : (string) get_post_meta( $post_id, $key, true );
		}
		return trim( implode( ' ', $parts ) );
	}

	/**
	 * Save a department.
	 *
	 * @param array $input Submitted fields.
	 * @param int   $id    Term ID, 0 creates a new department.
	 * @return array|WP_Error
	 */
	private static function save_department( array $input, $id ) {
		$email = isset( $input['email'] ) ? trim( $input['email'] ) : '';
		if ( '' !== $email && ! is_email( $email ) ) {
			/* translators: %s: field label. */
			return new WP_Error( 'tapfolio_invalid_field', sprintf( __( 'The value for "%s" is not valid.', 'tapfolio' ), __( 'Department email', 'tapfolio' ) ) );
		}

		if ( isset( $input['name'] ) ) {
			$name  = wp_slash( sanitize_text_field( $input['name'] ) );
			$saved = $id ? wp_update_term( $id, Tapfolio_Post_Type::TAXONOMY, array( 'name' => $name ) ) : wp_insert_term( $name, Tapfolio_Post_Type::TAXONOMY );
			if ( is_wp_error( $saved ) ) {
				return $saved;
			}
			$id = $saved['term_id'];
		}

		if ( '' !== $email ) {
			update_term_meta( $id, 'tapfolio_email', sanitize_email( $email ) );
		} elseif ( isset( $input['email'] ) ) {
			delete_term_meta( $id, 'tapfolio_email' );
		}

		return array( 'department' => self::format_department( get_term( $id, Tapfolio_Post_Type::TAXONOMY ) ) );
	}

	/**
	 * Error for a missing permission.
	 *
	 * @return WP_Error
	 */
	private static function forbidden() {
		return new WP_Error( 'tapfolio_forbidden', __( 'You are not allowed to do this with this contact person.', 'tapfolio' ) );
	}

	/**
	 * Contact person as ability output.
	 *
	 * @param WP_Post $post Contact person.
	 * @return array
	 */
	private static function format_person( $post ) {
		$data = array(
			'id'     => $post->ID,
			'title'  => self::text( $post->post_title ),
			'status' => $post->post_status,
		);
		foreach ( self::FIELDS as $name => $key ) {
			$data[ $name ] = (string) get_post_meta( $post->ID, $key, true );
		}

		$data['departments'] = array();
		$terms               = get_the_terms( $post, Tapfolio_Post_Type::TAXONOMY );
		foreach ( is_array( $terms ) ? $terms : array() as $term ) {
			$data['departments'][] = array(
				'id'   => $term->term_id,
				'name' => self::text( $term->name ),
			);
		}

		$public               = 'publish' === $post->post_status;
		$data['portrait_id']  = (int) get_post_thumbnail_id( $post );
		$data['portrait_url'] = (string) wp_get_attachment_image_url( $data['portrait_id'], 'full' );
		$data['page_url']     = $public && is_post_type_viewable( $post->post_type ) ? get_permalink( $post ) : '';
		$data['vcard_url']    = $public ? Tapfolio_VCard::url( $post->ID ) : '';
		$data['modified_at']  = (string) get_post_modified_time( 'c', false, $post );
		return $data;
	}

	/**
	 * Department as ability output.
	 *
	 * @param WP_Term $term Department.
	 * @return array
	 */
	private static function format_department( $term ) {
		return array(
			'id'      => $term->term_id,
			'name'    => self::text( $term->name ),
			'email'   => Tapfolio_Departments::get( $term->term_id )['email'],
			'persons' => $term->count,
		);
	}

	/**
	 * Plain text of a term name or post title, which can contain HTML entities.
	 *
	 * @param string $text Text.
	 * @return string
	 */
	private static function text( $text ) {
		return html_entity_decode( $text, ENT_QUOTES, 'UTF-8' );
	}

	// Schemas.

	/**
	 * An ID as input.
	 *
	 * @param string $description Description.
	 * @return array
	 */
	private static function id_schema( $description ) {
		return array(
			'type'        => 'integer',
			'minimum'     => 1,
			'description' => $description,
		);
	}

	/**
	 * Input fields for creating or changing a contact person.
	 *
	 * @param bool $update Whether an existing contact person is changed.
	 * @return array
	 */
	private static function person_input( $update ) {
		$fields = array_fill_keys( array_keys( self::FIELDS ), array( 'type' => 'string' ) );

		$fields['first_name']['pattern']   = '\S';
		$fields['last_name']['pattern']    = '\S';
		$fields['position']['description'] = 'Job title.';
		$fields['state']['description']    = 'Federal state or region.';
		$fields['website']['description']  = 'Absolute http(s) URL.';

		$fields['department_ids'] = array(
			'type'        => 'array',
			'items'       => self::id_schema( 'Department ID from tapfolio/departments-query.' ),
			'description' => $update ? 'Replaces all current departments; an empty list removes them.' : 'Departments of the contact person.',
		);
		$fields['portrait_id']    = array(
			'type'        => 'integer',
			'minimum'     => 0,
			'description' => 'ID of an image in the media library.' . ( $update ? ' 0 removes the portrait; the image stays in the media library.' : '' ),
		);
		$fields['status']         = array(
			'type'        => 'string',
			'enum'        => array( 'draft', 'publish' ),
			'description' => $update ? '"draft" takes a published contact person offline.' : 'Default: draft.',
		);
		return $fields;
	}

	/**
	 * Output of a contact person.
	 *
	 * @return array
	 */
	private static function person_schema() {
		$text = array( 'type' => 'string' );
		return array(
			'type'       => 'object',
			'properties' => array(
				'id'     => array( 'type' => 'integer' ),
				'title'  => $text,
				'status' => $text,
			) + array_fill_keys( array_keys( self::FIELDS ), $text ) + array(
				'departments'  => array(
					'type'  => 'array',
					'items' => array(
						'type'       => 'object',
						'properties' => array(
							'id'   => array( 'type' => 'integer' ),
							'name' => $text,
						),
					),
				),
				'portrait_id'  => array(
					'type'        => 'integer',
					'description' => '0 if there is none.',
				),
				'portrait_url' => $text,
				'page_url'     => array(
					'type'        => 'string',
					'description' => 'Empty if it is not published or contact persons have no pages of their own.',
				),
				'vcard_url'    => $text,
				'modified_at'  => $text,
			),
		);
	}

	/**
	 * Input fields for creating or changing a department.
	 *
	 * @return array
	 */
	private static function department_input() {
		return array(
			'name'  => array(
				'type'    => 'string',
				'pattern' => '\S',
			),
			'email' => array(
				'type'        => 'string',
				'description' => 'Replaces the email of the contact person in vCards requested for this department. Empty: the email of the contact person is used.',
			),
		);
	}

	/**
	 * Output of a department.
	 *
	 * @return array
	 */
	private static function department_schema() {
		return array(
			'type'       => 'object',
			'properties' => array(
				'id'      => array( 'type' => 'integer' ),
				'name'    => array( 'type' => 'string' ),
				'email'   => array(
					'type'        => 'string',
					'description' => 'If it is still set after clearing it, it comes from the description of the department, which is edited in the WordPress admin.',
				),
				'persons' => array(
					'type'        => 'integer',
					'description' => 'Number of published contact persons.',
				),
			),
		);
	}
}
