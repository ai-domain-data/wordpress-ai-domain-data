<?php
/**
 * Admin settings page view.
 *
 * @package AI_Domain_Data
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}
?>
<div class="wrap">
	<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>

	<?php
	// Settings-updated is set by WordPress after successful save (nonce already verified by Settings API).
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( isset( $_GET['settings-updated'] ) ) :
		?>
		<div class="notice notice-success is-dismissible">
			<p><?php esc_html_e( 'Settings saved.', 'ai-domain-data' ); ?></p>
		</div>
	<?php endif; ?>

	<?php if ( ! $validation['valid'] ) : ?>
		<div class="notice notice-error">
			<p><strong><?php esc_html_e( 'Validation Errors:', 'ai-domain-data' ); ?></strong></p>
			<ul>
				<?php foreach ( $validation['errors'] as $error ) : ?>
					<li><?php echo esc_html( $error ); ?></li>
				<?php endforeach; ?>
			</ul>
		</div>
	<?php else : ?>
		<div class="notice notice-success">
			<p><?php esc_html_e( 'Domain profile is valid and will be served at:', 'ai-domain-data' ); ?> <code><?php echo esc_url( $endpoint_url ); ?></code></p>
		</div>
	<?php endif; ?>

	<form method="post" action="options.php">
		<?php settings_fields( 'aidd_settings' ); ?>
		<?php wp_nonce_field( 'aidd_settings-options' ); ?>

		<h2><?php esc_html_e( 'Required Fields', 'ai-domain-data' ); ?></h2>
		<p class="description"><?php esc_html_e( 'These fields are required by the AI Domain Data Standard. If left empty, WordPress defaults will be used.', 'ai-domain-data' ); ?></p>

		<table class="form-table" role="presentation">
			<tr>
				<th scope="row">
					<label for="aidd_name"><?php esc_html_e( 'Name', 'ai-domain-data' ); ?></label>
				</th>
				<td>
					<input type="text" id="aidd_name" name="aidd_name" value="<?php echo esc_attr( get_option( 'aidd_name', '' ) ); ?>" class="regular-text" />
					<p class="description"><?php esc_html_e( 'Public-facing name for your site or organization. Defaults to site title.', 'ai-domain-data' ); ?></p>
				</td>
			</tr>
			<tr>
				<th scope="row">
					<label for="aidd_description"><?php esc_html_e( 'Description', 'ai-domain-data' ); ?></label>
				</th>
				<td>
					<textarea id="aidd_description" name="aidd_description" rows="3" class="large-text"><?php echo esc_textarea( get_option( 'aidd_description', '' ) ); ?></textarea>
					<p class="description"><?php esc_html_e( 'Concise description used by AI agents. Defaults to site tagline.', 'ai-domain-data' ); ?></p>
				</td>
			</tr>
			<tr>
				<th scope="row">
					<label for="aidd_website"><?php esc_html_e( 'Website URL', 'ai-domain-data' ); ?></label>
				</th>
				<td>
					<input type="url" id="aidd_website" name="aidd_website" value="<?php echo esc_attr( get_option( 'aidd_website', '' ) ); ?>" class="regular-text" />
					<p class="description"><?php esc_html_e( 'Primary website URL. Defaults to site URL.', 'ai-domain-data' ); ?></p>
				</td>
			</tr>
			<tr>
				<th scope="row">
					<label for="aidd_contact"><?php esc_html_e( 'Contact', 'ai-domain-data' ); ?></label>
				</th>
				<td>
					<input type="text" id="aidd_contact" name="aidd_contact" value="<?php echo esc_attr( get_option( 'aidd_contact', '' ) ); ?>" class="regular-text" />
					<p class="description"><?php esc_html_e( 'Preferred contact point (email or URL). Defaults to admin email.', 'ai-domain-data' ); ?></p>
				</td>
			</tr>
		</table>

		<h2><?php esc_html_e( 'Optional Fields', 'ai-domain-data' ); ?></h2>

		<table class="form-table" role="presentation">
			<tr>
				<th scope="row">
					<label for="aidd_logo"><?php esc_html_e( 'Logo URL', 'ai-domain-data' ); ?></label>
				</th>
				<td>
					<input type="url" id="aidd_logo" name="aidd_logo" value="<?php echo esc_attr( get_option( 'aidd_logo', '' ) ); ?>" class="regular-text" />
					<p class="description"><?php esc_html_e( 'URL to your logo or representative image.', 'ai-domain-data' ); ?></p>
				</td>
			</tr>
			<tr>
				<th scope="row">
					<label for="aidd_entity_type"><?php esc_html_e( 'Entity Type', 'ai-domain-data' ); ?></label>
				</th>
				<td>
					<select id="aidd_entity_type" name="aidd_entity_type">
						<option value=""><?php esc_html_e( '— None —', 'ai-domain-data' ); ?></option>
						<option value="Organization" <?php selected( get_option( 'aidd_entity_type' ), 'Organization' ); ?>><?php esc_html_e( 'Organization', 'ai-domain-data' ); ?></option>
						<option value="Person" <?php selected( get_option( 'aidd_entity_type' ), 'Person' ); ?>><?php esc_html_e( 'Person', 'ai-domain-data' ); ?></option>
						<option value="Blog" <?php selected( get_option( 'aidd_entity_type' ), 'Blog' ); ?>><?php esc_html_e( 'Blog', 'ai-domain-data' ); ?></option>
						<option value="NGO" <?php selected( get_option( 'aidd_entity_type' ), 'NGO' ); ?>><?php esc_html_e( 'NGO', 'ai-domain-data' ); ?></option>
						<option value="Community" <?php selected( get_option( 'aidd_entity_type' ), 'Community' ); ?>><?php esc_html_e( 'Community', 'ai-domain-data' ); ?></option>
						<option value="Project" <?php selected( get_option( 'aidd_entity_type' ), 'Project' ); ?>><?php esc_html_e( 'Project', 'ai-domain-data' ); ?></option>
						<option value="CreativeWork" <?php selected( get_option( 'aidd_entity_type' ), 'CreativeWork' ); ?>><?php esc_html_e( 'CreativeWork', 'ai-domain-data' ); ?></option>
						<option value="SoftwareApplication" <?php selected( get_option( 'aidd_entity_type' ), 'SoftwareApplication' ); ?>><?php esc_html_e( 'SoftwareApplication', 'ai-domain-data' ); ?></option>
						<option value="Thing" <?php selected( get_option( 'aidd_entity_type' ), 'Thing' ); ?>><?php esc_html_e( 'Thing', 'ai-domain-data' ); ?></option>
					</select>
					<p class="description"><?php esc_html_e( 'Classification for your domain using schema.org types.', 'ai-domain-data' ); ?></p>
				</td>
			</tr>
			<tr>
				<th scope="row">
					<label for="aidd_jsonld"><?php esc_html_e( 'JSON-LD Block', 'ai-domain-data' ); ?></label>
				</th>
				<td>
					<textarea id="aidd_jsonld" name="aidd_jsonld" rows="10" class="large-text code"><?php echo esc_textarea( get_option( 'aidd_jsonld', '' ) ); ?></textarea>
					<p class="description"><?php esc_html_e( 'Optional embedded JSON-LD block for schema.org alignment. Must be valid JSON and include @context: "https://schema.org" and @type.', 'ai-domain-data' ); ?></p>
				</td>
			</tr>
		</table>

		<?php submit_button(); ?>
	</form>

	<h2><?php esc_html_e( 'Preview', 'ai-domain-data' ); ?></h2>
	<p class="description"><?php esc_html_e( 'This is how your domain profile will appear:', 'ai-domain-data' ); ?></p>
	<pre class="aidd-preview"><code><?php echo esc_html( wp_json_encode( $profile, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES ) ); ?></code></pre>

	<h2><?php esc_html_e( 'Endpoint', 'ai-domain-data' ); ?></h2>
	<p><?php esc_html_e( 'Your domain profile will be available at:', 'ai-domain-data' ); ?></p>
	<p><code><?php echo esc_url( $endpoint_url ); ?></code></p>
	<p class="description"><?php esc_html_e( 'AI systems and tools can access this endpoint to discover your domain identity data.', 'ai-domain-data' ); ?></p>
</div>

