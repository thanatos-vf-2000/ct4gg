<?php
/**
 * Template Tab Content — WP Config
 *
 * PHP version 8
 *
 * @category  PHP
 * @package   CT4GGPlugin
 * @author    Franck VANHOUCKE <ct4gg@ginkgos.net>
 * @copyright 2021-2026 Copyright 2026, Inc. All rights reserved.
 * @license   GNU General Public License version 2 or later
 * @version   1.7.0 GIT:https://github.com/thanatos-vf-2000/ct4gg
 * @link      https://ginkgos.net
 * @since     1.7.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use CT4GG\Api\FileWpConfig;

$wpconfig_file = new FileWpConfig();
$current_tab   = isset( $_POST['tab'] ) ? sanitize_text_field( wp_unslash( $_POST['tab'] ) ) : 'tab-1';
$is_writable   = $wpconfig_file->is_writable();
$config_path   = $wpconfig_file->get_path();
?>

<div class="ct4gg-tab-content">

	<!-- ================================================================ TAB 1 : Aperçu -->
	<div id="tab-1" class="ct4gg-tab-pane <?php echo esc_attr( 'tab-1' === $current_tab || ! isset( $_POST['tab'] ) ? 'active' : '' ); ?>">
		<div class="ct4gg-infos">

			<?php if ( ! $is_writable ) : ?>
				<div class="notice notice-warning inline">
					<p>
						<strong><?php esc_html_e( 'Attention :', 'ct4gg' ); ?></strong>
						<?php esc_html_e( 'wp-config.php n est pas accessible en écriture. Les modifications ne pourront pas être appliquées.', 'ct4gg' ); ?>
						<code><?php echo esc_html( $config_path ); ?></code>
					</p>
				</div>
			<?php else : ?>
				<div class="notice notice-info inline">
					<p>
						<strong><?php esc_html_e( 'Information :', 'ct4gg' ); ?></strong>
						<?php esc_html_e( 'Toute modification crée automatiquement une sauvegarde horodatée de wp-config.php avant l écriture.', 'ct4gg' ); ?>
					</p>
				</div>
			<?php endif; ?>

			<form method="post">
				<input type="hidden" name="page" value="<?php echo esc_attr( CT4GG_NAME . '_wpconfig' ); ?>"/>
				<input type="hidden" name="tab" value="tab-1"/>
				<?php wp_nonce_field( CT4GG_NAME . '-opt', CT4GG_NAME . '-verif' ); ?>
				<p>
					<?php
					submit_button(
						__( 'Appliquer les options au wp-config.php', 'ct4gg' ),
						'primary',
						'submit-build-wpconfig',
						false,
						array( 'disabled' => $is_writable ? null : 'disabled' )
					);
					?>
				</p>

				<?php
				if ( file_exists( $config_path ) ) {
					$raw_content = $wpconfig_file->read();
					echo '<p>' . esc_html( $config_path . __( ' — modifié le ', 'ct4gg' ) . gmdate( 'd/m/Y H:i:s', filemtime( $config_path ) ) ) . '</p>';
					?>
					<textarea cols="150" style="height:600px;font-family:monospace;font-size:12px;white-space:pre;" readonly><?php echo esc_html( $raw_content ); ?></textarea>
					<?php
				} else {
					echo '<p class="notice notice-error inline">' . esc_html__( 'Fichier wp-config.php introuvable.', 'ct4gg' ) . '</p>';
				}
				?>
			</form>
		</div>
		<div class="ct4gg-advertise">
			<?php self::get_template( array( 'support' ) ); ?>
		</div>
	</div>

	<!-- ================================================================ TAB 2 : Options (Settings API) -->
	<div id="tab-2" class="ct4gg-tab-pane <?php echo esc_attr( 'tab-2' === $current_tab ? 'active' : '' ); ?>">
		<div class="ct4gg-infos">
			<p class="description">
				<?php esc_html_e( 'Configurez les options ci-dessous puis cliquez sur "Enregistrer les réglages". Revenez ensuite sur l onglet "Aperçu" et cliquez "Appliquer les options au wp-config.php" pour écrire les constantes dans le fichier.', 'ct4gg' ); ?>
			</p>
			<form method="post" action="options.php">
				<?php
				settings_fields( CT4GG_NAME . '_settings_group' );
				do_settings_sections( CT4GG_NAME . '_wpconfig' );
				submit_button( __( 'Enregistrer les réglages', 'ct4gg' ) );
				?>
			</form>
		</div>
		<div class="ct4gg-advertise">
			<?php self::get_template( array( 'support' ) ); ?>
		</div>
	</div>

	<!-- ================================================================ TAB 3 : Clés de salage -->
	<div id="tab-3" class="ct4gg-tab-pane <?php echo esc_attr( 'tab-3' === $current_tab ? 'active' : '' ); ?>">
		<div class="ct4gg-infos">

			<div class="notice notice-warning inline">
				<p>
					<strong><?php esc_html_e( 'Attention :', 'ct4gg' ); ?></strong>
					<?php esc_html_e( 'Régénérer les clés de salage déconnecte immédiatement TOUS les utilisateurs connectés (y compris vous-même). Vous devrez vous reconnecter après l opération.', 'ct4gg' ); ?>
				</p>
			</div>

			<p><?php esc_html_e( 'Les clés de salage sécurisent les cookies d authentification. Il est recommandé de les renouveler régulièrement ou après toute compromission suspectée.', 'ct4gg' ); ?></p>

			<form method="post">
				<input type="hidden" name="page" value="<?php echo esc_attr( CT4GG_NAME . '_wpconfig' ); ?>"/>
				<input type="hidden" name="tab" value="tab-3"/>
				<?php wp_nonce_field( CT4GG_NAME . '-opt', CT4GG_NAME . '-verif' ); ?>
				<p>
					<?php
					submit_button(
						__( 'Régénérer les clés de salage', 'ct4gg' ),
						'primary',
						'submit-wpconfig-salts',
						false,
						array( 'disabled' => $is_writable ? null : 'disabled' )
					);
					?>
				</p>
			</form>

			<h3><?php esc_html_e( 'Clés actuelles dans wp-config.php', 'ct4gg' ); ?></h3>
			<?php
			$raw = $wpconfig_file->read();
			preg_match_all( "/define\(\s*'([A-Z_]+(?:KEY|SALT))'\s*,\s*'([^']*)'\s*\);/", $raw, $matches, PREG_SET_ORDER );
			if ( $matches ) {
				echo '<table class="wp-list-table widefat fixed striped"><thead><tr><th>' . esc_html__( 'Constante', 'ct4gg' ) . '</th><th>' . esc_html__( 'Valeur (masquée)', 'ct4gg' ) . '</th></tr></thead><tbody>';
				foreach ( $matches as $m ) {
					echo '<tr><td><code>' . esc_html( $m[1] ) . '</code></td><td><em>' . esc_html__( '(définie)', 'ct4gg' ) . '</em></td></tr>';
				}
				echo '</tbody></table>';
			} else {
				echo '<p>' . esc_html__( 'Aucune clé de salage trouvée dans le fichier.', 'ct4gg' ) . '</p>';
			}
			?>
		</div>
		<div class="ct4gg-advertise">
			<?php self::get_template( array( 'support' ) ); ?>
		</div>
	</div>

	<!-- ================================================================ TAB 4 : Restaurer une sauvegarde -->
	<div id="tab-4" class="ct4gg-tab-pane <?php echo esc_attr( 'tab-4' === $current_tab ? 'active' : '' ); ?>">
		<div class="ct4gg-infos">

			<h3><?php esc_html_e( 'Sauvegardes disponibles', 'ct4gg' ); ?></h3>

			<?php
			$backups = $wpconfig_file->list_backups();
			if ( empty( $backups ) ) :
				echo '<p>' . esc_html__( 'Aucune sauvegarde trouvée. Les sauvegardes sont créées automatiquement à chaque modification.', 'ct4gg' ) . '</p>';
			else :
				?>
				<form method="post">
					<input type="hidden" name="page" value="<?php echo esc_attr( CT4GG_NAME . '_wpconfig' ); ?>"/>
					<input type="hidden" name="tab" value="tab-4"/>
					<?php wp_nonce_field( CT4GG_NAME . '-opt', CT4GG_NAME . '-verif' ); ?>
					<dl>
						<?php foreach ( $backups as $backup ) : ?>
							<dt>
								<input type="radio" name="ct4gg-wpconfig-backup" value="<?php echo esc_attr( $backup ); ?>" id="bk-<?php echo esc_attr( $backup ); ?>"/>
								<label for="bk-<?php echo esc_attr( $backup ); ?>">
									<strong><?php echo esc_html( $backup ); ?></strong>
								</label>
							</dt>
						<?php endforeach; ?>
					</dl>
					<p>
						<?php
						submit_button( __( 'Restaurer', 'ct4gg' ), 'primary', 'submit-wpconfig-restore', false );
						echo ' &nbsp; ';
						submit_button( __( 'Supprimer', 'ct4gg' ), 'secondary', 'submit-wpconfig-delete', false );
						?>
					</p>
				</form>
			<?php endif; ?>

		</div>
		<div class="ct4gg-advertise">
			<?php self::get_template( array( 'support' ) ); ?>
		</div>
	</div>

</div><!-- .ct4gg-tab-content -->
