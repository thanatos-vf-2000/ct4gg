<?php
/**
 * Messages — WP Config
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

if ( ! defined( 'ABSPATH' ) ) exit;

$messages = array(
	'update-ok'   => array( 'class' => 'updated',  'text' => __( 'wp-config.php mis à jour avec succès. Une sauvegarde a été créée.', 'ct4gg' ) ),
	'update-ko'   => array( 'class' => 'error',     'text' => __( 'Erreur lors de la mise à jour de wp-config.php.', 'ct4gg' ) ),
	'salts-ok'    => array( 'class' => 'updated',   'text' => __( 'Clés de salage régénérées. Tous les utilisateurs ont été déconnectés.', 'ct4gg' ) ),
	'salts-ko'    => array( 'class' => 'error',     'text' => __( 'Erreur lors de la régénération des clés de salage.', 'ct4gg' ) ),
	'restore-ok'  => array( 'class' => 'updated',   'text' => __( 'Sauvegarde restaurée avec succès.', 'ct4gg' ) ),
	'restore-ko'  => array( 'class' => 'error',     'text' => __( 'Erreur lors de la restauration de la sauvegarde.', 'ct4gg' ) ),
	'delete-ok'   => array( 'class' => 'updated',   'text' => __( 'Sauvegarde supprimée.', 'ct4gg' ) ),
	'delete-ko'   => array( 'class' => 'error',     'text' => __( 'Impossible de supprimer la sauvegarde.', 'ct4gg' ) ),
	'not-writable' => array( 'class' => 'error',   'text' => __( 'wp-config.php n est pas accessible en écriture. Vérifiez les permissions du fichier.', 'ct4gg' ) ),
);

if ( isset( $type ) && isset( $messages[ $type ] ) ) {
	$msg = $messages[ $type ];
	echo '<div class="' . esc_attr( $msg['class'] ) . '"><p>' . esc_html( $msg['text'] ) . '</p></div>';
}
