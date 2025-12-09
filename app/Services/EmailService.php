<?php
// app/Services/EmailService.php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

class EmailService {
    
    /**
     * Envoie un email de confirmation de demande
     */
    public static function envoyerEmailConfirmation($email, $nom, $type_demande, $num_demande) {
        $mail = new PHPMailer(true);

        try {
            // Configuration du serveur SMTP
            $mail->isSMTP();
            $mail->Host       = MAIL_HOST;
            $mail->SMTPAuth   = true;
            $mail->Username   = MAIL_USERNAME;
            $mail->Password   = MAIL_PASSWORD;
            $mail->SMTPSecure = MAIL_ENCRYPTION;
            $mail->Port       = MAIL_PORT;
            $mail->CharSet    = 'UTF-8';

            // Désactiver la vérification SSL en développement (à enlever en production)
            if (APP_ENV === 'development') {
                $mail->SMTPOptions = array(
                    'ssl' => array(
                        'verify_peer' => false,
                        'verify_peer_name' => false,
                        'allow_self_signed' => true
                    )
                );
            }

            // Destinataires
            $mail->setFrom(MAIL_FROM_EMAIL, MAIL_FROM_NAME);
            $mail->addAddress($email, $nom);
            $mail->addReplyTo(MAIL_FROM_EMAIL, MAIL_FROM_NAME);

            // Contenu
            $mail->isHTML(true);
            $mail->Subject = "Confirmation de votre demande - " . APP_NAME;
            
            $type_document = self::getTypeDocumentLabel($type_demande);
            $message = self::getEmailTemplate($nom, $type_document, $num_demande);
            
            $mail->Body    = $message;
            $mail->AltBody = strip_tags($message);

            $mail->send();
            return true;
        } catch (Exception $e) {
            error_log("Erreur d'envoi d'email: {$mail->ErrorInfo}");
            return false;
        }
    }

    /**
     * Template HTML pour l'email de confirmation
     */
    private static function getEmailTemplate($nom, $type_document, $num_demande) {
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <style>
                body { font-family: 'Times New Roman', Times, serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background-color: #800000; color: white; padding: 20px; text-align: center; }
                .content { background-color: #f9f9f9; padding: 30px; border: 1px solid #ddd; }
                .footer { background-color: #f5f5dc; padding: 15px; text-align: center; font-size: 12px; }
                .button { background-color: #CCB800; color: white; padding: 12px 30px; text-decoration: none; 
                          border-radius: 5px; display: inline-block; margin: 20px 0; }
                .info-box { background-color: white; padding: 15px; margin: 15px 0; border-left: 4px solid #CCB800; }
                h1 { margin: 0; font-size: 24px; }
                h2 { color: #800000; font-size: 20px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>" . APP_NAME . "</h1>
                    <p>Services Étudiants Digitalisés</p>
                </div>
                
                <div class='content'>
                    <h2>Confirmation de Demande</h2>
                    <p>Bonjour <strong>{$nom}</strong>,</p>
                    
                    <p>Nous vous confirmons la réception de votre demande de <strong>{$type_document}</strong>.</p>
                    
                    <div class='info-box'>
                        <strong>Numéro de demande :</strong> #{$num_demande}<br>
                        <strong>Date de demande :</strong> " . date('d/m/Y') . "<br>
                        <strong>Type de document :</strong> {$type_document}<br>
                        <strong>Statut :</strong> En attente de traitement
                    </div>
                    
                    <p>Votre demande sera traitée dans les plus brefs délais. Vous recevrez une notification 
                    par email dès qu'elle sera validée ou si des informations supplémentaires sont nécessaires.</p>
                    
                    <p style='text-align: center;'>
                        <a href='" . APP_URL . "?page=suivi_demandes' class='button'>
                            Suivre ma demande
                        </a>
                    </p>
                    
                    <p><em>Merci de votre confiance.</em></p>
                </div>
                
                <div class='footer'>
                    <p><strong>" . APP_NAME . "</strong> - Services Étudiants Digitalisés</p>
                    <p>Email: " . MAIL_FROM_EMAIL . "</p>
                    <p>Campus Principal, Ville Universitaire</p>
                </div>
            </div>
        </body>
        </html>
        ";
    }
    
    /**
     * Retourne le label du type de document
     */
    private static function getTypeDocumentLabel($type) {
        $types = [
            'attestation_scolarite' => 'Attestation de Scolarité',
            'attestation_reussite' => 'Attestation de Réussite',
            'releve_notes' => 'Relevé de Notes',
            'convention_stage' => 'Convention de Stage'
        ];
        
        return $types[$type] ?? $type;
    }

    /**
     * Envoie un email de réponse à une réclamation (À AJOUTER)
     */
    public static function envoyerReponseReclamation($email, $nom, $reponse) {
        $mail = new PHPMailer(true);

        try {
            // Configuration du serveur SMTP (Identique à ta fonction existante)
            $mail->isSMTP();
            $mail->Host       = MAIL_HOST;
            $mail->SMTPAuth   = true;
            $mail->Username   = MAIL_USERNAME;
            $mail->Password   = MAIL_PASSWORD;
            $mail->SMTPSecure = MAIL_ENCRYPTION;
            $mail->Port       = MAIL_PORT;
            $mail->CharSet    = 'UTF-8';

            // SSL en dev
            if (defined('APP_ENV') && APP_ENV === 'development') {
                $mail->SMTPOptions = array(
                    'ssl' => array(
                        'verify_peer' => false,
                        'verify_peer_name' => false,
                        'allow_self_signed' => true
                    )
                );
            }

            // Destinataires
            $mail->setFrom(MAIL_FROM_EMAIL, MAIL_FROM_NAME);
            $mail->addAddress($email, $nom);
            
            // Contenu
            $mail->isHTML(true);
            $mail->Subject = "Réponse à votre réclamation - " . APP_NAME;
            
            // On utilise le nouveau template créé ci-dessous
            $message = self::getReclamationTemplate($nom, $reponse);
            
            $mail->Body    = $message;
            $mail->AltBody = strip_tags($message);

            $mail->send();
            return true;
        } catch (Exception $e) {
            error_log("Erreur d'envoi d'email réclamation: {$mail->ErrorInfo}");
            return false;
        }
    }

    /**
     * Template HTML spécifique pour la réponse réclamation (À AJOUTER)
     */
    private static function getReclamationTemplate($nom, $reponse) {
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <style>
                body { font-family: 'Times New Roman', Times, serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background-color: #800000; color: white; padding: 20px; text-align: center; }
                .content { background-color: #f9f9f9; padding: 30px; border: 1px solid #ddd; }
                .footer { background-color: #f5f5dc; padding: 15px; text-align: center; font-size: 12px; }
                .response-box { background-color: white; padding: 20px; margin: 20px 0; border-left: 5px solid #CCB800; border-radius: 4px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); }
                h1 { margin: 0; font-size: 24px; }
                h2 { color: #800000; font-size: 20px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>" . APP_NAME . "</h1>
                    <p>Administration</p>
                </div>
                
                <div class='content'>
                    <h2>Mise à jour de votre réclamation</h2>
                    <p>Bonjour <strong>{$nom}</strong>,</p>
                    
                    <p>Votre réclamation a été traitée par nos services.</p>
                    
                    <p>Voici la réponse officielle de l'administration :</p>
                    
                    <div class='response-box'>
                        <strong style='color: #800000;'>RÉPONSE :</strong><br><br>
                        <span style='font-style: italic;'>" . nl2br(htmlspecialchars($reponse)) . "</span>
                    </div>
                    
                    <p>Le statut de cette réclamation est désormais : <strong>CLÔTURÉ</strong>.</p>
                    
                    <p><em>Merci de votre patience.</em></p>
                </div>
                
                <div class='footer'>
                    <p><strong>" . APP_NAME . "</strong> - Services Étudiants Digitalisés</p>
                    <p>Ceci est un message automatique.</p>
                </div>
            </div>
        </body>
        </html>
        ";
    }
}
?>