<?php
// app/Services/DocumentTemplates.php

class DocumentTemplates {
    
    /**
     * Template pour Attestation de Scolarité
     */
    public static function getAttestationScolarite($etudiant, $annee_scolaire = "2024-2025") {
        $date = date('d/m/Y');
        
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <style>
                @page { margin: 2cm; }
                body { font-family: 'Times New Roman', Times, serif; line-height: 1.6; color: #000; }
                .header { text-align: center; margin-bottom: 40px; border-bottom: 3px solid #800000; padding-bottom: 20px; }
                .header h1 { color: #800000; margin: 0; font-size: 28px; }
                .header p { margin: 5px 0; color: #666; }
                .title { text-align: center; font-size: 24px; font-weight: bold; color: #800000; 
                         text-decoration: underline; margin: 40px 0; text-transform: uppercase; }
                .content { text-align: justify; font-size: 14px; margin: 30px 0; }
                .student-info { background-color: #f5f5f5; padding: 20px; margin: 30px 0; 
                                border-left: 5px solid #CCB800; }
                .footer { margin-top: 60px; text-align: right; }
                .signature { margin-top: 80px; }
                .stamp-area { border: 2px dashed #ccc; padding: 40px; text-align: center; 
                              color: #999; margin-top: 20px; }
                strong { color: #800000; }
            </style>
        </head>
        <body>
            <div class='header'>
                <h1>UNIVERSITÉ [NOM DE L'UNIVERSITÉ]</h1>
                <p>Faculté [NOM DE LA FACULTÉ]</p>
                <p>Département [NOM DU DÉPARTEMENT]</p>
                <p>📞 +212 5 XX XX XX XX | ✉ scolarite@univ.ma</p>
            </div>

            <p style='text-align: right; margin: 20px 0;'>
                <strong>Date :</strong> {$date}
            </p>

            <div class='title'>
                ATTESTATION DE SCOLARITÉ
            </div>

            <div class='content'>
                <p>Le Directeur de [NOM DE LA FACULTÉ] de l'Université [NOM DE L'UNIVERSITÉ], 
                soussigné, atteste que :</p>

                <div class='student-info'>
                    <p><strong>Nom et Prénom :</strong> {$etudiant->nom_etudiant}</p>
                    <p><strong>Numéro d'Apogée :</strong> {$etudiant->num_apogee}</p>
                    <p><strong>CIN :</strong> {$etudiant->CIN}</p>
                    <p><strong>Date de Naissance :</strong> " . date('d/m/Y', strtotime($etudiant->date_naissance)) . "</p>
                    <p><strong>Niveau d'Études :</strong> {$etudiant->niv_scolaire}</p>
                </div>

                <p>Est régulièrement inscrit(e) au sein de notre établissement pour l'année universitaire 
                <strong>{$annee_scolaire}</strong>.</p>

                <p>L'intéressé(e) poursuit normalement ses études et jouit de tous les droits et 
                privilèges accordés aux étudiants régulièrement inscrits.</p>

                <p>La présente attestation est délivrée à l'intéressé(e) pour servir et valoir ce que de droit.</p>
            </div>

            <div class='footer'>
                <div class='signature'>
                    <p><strong>Le Directeur de la Faculté</strong></p>
                    <div class='stamp-area'>
                        Cachet et Signature
                    </div>
                </div>
            </div>

            <p style='font-size: 10px; color: #666; margin-top: 40px; border-top: 1px solid #ddd; padding-top: 10px;'>
                Document généré le {$date} | Numéro de référence : ATTEST-SCOL-" . date('Ymd') . "-{$etudiant->num_apogee}
            </p>
        </body>
        </html>
        ";
    }

    /**
     * Template pour Attestation de Réussite
     */
    public static function getAttestationReussite($etudiant, $diplome = "Licence", $mention = "Bien", $annee = "2023-2024") {
        $date = date('d/m/Y');
        
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <style>
                @page { margin: 2cm; }
                body { font-family: 'Times New Roman', Times, serif; line-height: 1.6; color: #000; }
                .header { text-align: center; margin-bottom: 40px; border-bottom: 3px solid #800000; padding-bottom: 20px; }
                .header h1 { color: #800000; margin: 0; font-size: 28px; }
                .title { text-align: center; font-size: 24px; font-weight: bold; color: #800000; 
                         text-decoration: underline; margin: 40px 0; text-transform: uppercase; }
                .content { text-align: justify; font-size: 14px; margin: 30px 0; }
                .student-info { background-color: #f5f5f5; padding: 20px; margin: 30px 0; 
                                border-left: 5px solid #CCB800; }
                .success-box { background-color: #e8f5e9; border: 2px solid #4caf50; padding: 20px;
                               margin: 30px 0; text-align: center; border-radius: 10px; }
                .footer { margin-top: 60px; text-align: right; }
                .signature { margin-top: 80px; }
                .stamp-area { border: 2px dashed #ccc; padding: 40px; text-align: center; 
                              color: #999; margin-top: 20px; }
                strong { color: #800000; }
            </style>
        </head>
        <body>
            <div class='header'>
                <h1>UNIVERSITÉ [NOM DE L'UNIVERSITÉ]</h1>
                <p>Faculté [NOM DE LA FACULTÉ]</p>
                <p>Département [NOM DU DÉPARTEMENT]</p>
                <p>📞 +212 5 XX XX XX XX | ✉ scolarite@univ.ma</p>
            </div>

            <p style='text-align: right; margin: 20px 0;'>
                <strong>Date :</strong> {$date}
            </p>

            <div class='title'>
                ATTESTATION DE RÉUSSITE
            </div>

            <div class='content'>
                <p>Le Directeur de [NOM DE LA FACULTÉ] de l'Université [NOM DE L'UNIVERSITÉ], 
                soussigné, certifie que :</p>

                <div class='student-info'>
                    <p><strong>Nom et Prénom :</strong> {$etudiant->nom_etudiant}</p>
                    <p><strong>Numéro d'Apogée :</strong> {$etudiant->num_apogee}</p>
                    <p><strong>CIN :</strong> {$etudiant->CIN}</p>
                    <p><strong>Date de Naissance :</strong> " . date('d/m/Y', strtotime($etudiant->date_naissance)) . "</p>
                </div>

                <div class='success-box'>
                    <h2 style='color: #4caf50; margin: 0;'>✓ RÉUSSITE CONFIRMÉE</h2>
                    <p style='font-size: 18px; margin: 10px 0;'>
                        A obtenu le diplôme de <strong>{$diplome}</strong><br>
                        avec la mention <strong>{$mention}</strong><br>
                        pour l'année universitaire <strong>{$annee}</strong>
                    </p>
                </div>

                <p>Cette attestation certifie que l'intéressé(e) a satisfait à toutes les exigences 
                académiques nécessaires pour l'obtention du diplôme susmentionné.</p>

                <p>La présente attestation est délivrée à l'intéressé(e) pour servir et valoir ce que de droit.</p>
            </div>

            <div class='footer'>
                <div class='signature'>
                    <p><strong>Le Directeur de la Faculté</strong></p>
                    <div class='stamp-area'>
                        Cachet et Signature
                    </div>
                </div>
            </div>

            <p style='font-size: 10px; color: #666; margin-top: 40px; border-top: 1px solid #ddd; padding-top: 10px;'>
                Document généré le {$date} | Numéro de référence : ATTEST-REUSS-" . date('Ymd') . "-{$etudiant->num_apogee}
            </p>
        </body>
        </html>
        ";
    }

    /**
     * Template pour Relevé de Notes
     */
    public static function getReleveNotes($etudiant, $notes = [], $semestre = "Semestre 1", $annee = "2024-2025") {
        $date = date('d/m/Y');
        
        // Calculer la moyenne générale
        $total = 0;
        $count = count($notes);
        foreach ($notes as $note) {
            $total += $note['note'];
        }
        $moyenne = $count > 0 ? round($total / $count, 2) : 0;
        
        // Générer le tableau des notes
        $notesHtml = '';
        foreach ($notes as $note) {
            $resultat = $note['note'] >= 10 ? 'Validé' : 'Non Validé';
            $color = $note['note'] >= 10 ? '#4caf50' : '#f44336';
            $notesHtml .= "
                <tr>
                    <td style='border: 1px solid #ddd; padding: 10px;'>{$note['module']}</td>
                    <td style='border: 1px solid #ddd; padding: 10px; text-align: center;'>{$note['note']}/20</td>
                    <td style='border: 1px solid #ddd; padding: 10px; text-align: center; color: {$color}; font-weight: bold;'>{$resultat}</td>
                </tr>
            ";
        }
        
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <style>
                @page { margin: 2cm; }
                body { font-family: 'Times New Roman', Times, serif; line-height: 1.6; color: #000; }
                .header { text-align: center; margin-bottom: 40px; border-bottom: 3px solid #800000; padding-bottom: 20px; }
                .header h1 { color: #800000; margin: 0; font-size: 28px; }
                .title { text-align: center; font-size: 24px; font-weight: bold; color: #800000; 
                         text-decoration: underline; margin: 40px 0; text-transform: uppercase; }
                .student-info { background-color: #f5f5f5; padding: 20px; margin: 30px 0; 
                                border-left: 5px solid #CCB800; }
                table { width: 100%; border-collapse: collapse; margin: 30px 0; }
                th { background-color: #800000; color: white; padding: 12px; text-align: left; }
                td { border: 1px solid #ddd; padding: 10px; }
                .moyenne { background-color: #CCB800; color: white; font-weight: bold; 
                          padding: 15px; text-align: center; font-size: 18px; margin: 20px 0; }
                .footer { margin-top: 60px; text-align: right; }
                .signature { margin-top: 80px; }
                .stamp-area { border: 2px dashed #ccc; padding: 40px; text-align: center; 
                              color: #999; margin-top: 20px; }
                strong { color: #800000; }
            </style>
        </head>
        <body>
            <div class='header'>
                <h1>UNIVERSITÉ [NOM DE L'UNIVERSITÉ]</h1>
                <p>Faculté [NOM DE LA FACULTÉ]</p>
                <p>Département [NOM DU DÉPARTEMENT]</p>
                <p>📞 +212 5 XX XX XX XX | ✉ scolarite@univ.ma</p>
            </div>

            <p style='text-align: right; margin: 20px 0;'>
                <strong>Date :</strong> {$date}
            </p>

            <div class='title'>
                RELEVÉ DE NOTES
            </div>

            <div class='student-info'>
                <p><strong>Nom et Prénom :</strong> {$etudiant->nom_etudiant}</p>
                <p><strong>Numéro d'Apogée :</strong> {$etudiant->num_apogee}</p>
                <p><strong>CIN :</strong> {$etudiant->CIN}</p>
                <p><strong>Niveau d'Études :</strong> {$etudiant->niv_scolaire}</p>
                <p><strong>Période :</strong> {$semestre} - Année Universitaire {$annee}</p>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Module</th>
                        <th style='text-align: center;'>Note</th>
                        <th style='text-align: center;'>Résultat</th>
                    </tr>
                </thead>
                <tbody>
                    {$notesHtml}
                </tbody>
            </table>

            <div class='moyenne'>
                MOYENNE GÉNÉRALE : {$moyenne}/20
            </div>

            <p style='text-align: center; margin-top: 30px; font-size: 14px;'>
                Ce relevé de notes certifie les résultats obtenus par l'étudiant(e) pour la période indiquée.
            </p>

            <div class='footer'>
                <div class='signature'>
                    <p><strong>Le Chef du Département</strong></p>
                    <div class='stamp-area'>
                        Cachet et Signature
                    </div>
                </div>
            </div>

            <p style='font-size: 10px; color: #666; margin-top: 40px; border-top: 1px solid #ddd; padding-top: 10px;'>
                Document généré le {$date} | Numéro de référence : RELEVE-" . date('Ymd') . "-{$etudiant->num_apogee}
            </p>
        </body>
        </html>
        ";
    }

    /**
     * Template pour Convention de Stage
     */
    public static function getConventionStage($etudiant, $entreprise, $stage_info) {
        $date = date('d/m/Y');
        
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <style>
                @page { margin: 2cm; }
                body { font-family: 'Times New Roman', Times, serif; line-height: 1.6; color: #000; }
                .header { text-align: center; margin-bottom: 40px; border-bottom: 3px solid #800000; padding-bottom: 20px; }
                .header h1 { color: #800000; margin: 0; font-size: 28px; }
                .title { text-align: center; font-size: 22px; font-weight: bold; color: #800000; 
                         text-decoration: underline; margin: 40px 0; text-transform: uppercase; }
                .content { text-align: justify; font-size: 13px; margin: 20px 0; }
                .partie { background-color: #f5f5f5; padding: 20px; margin: 20px 0; 
                         border-left: 5px solid #CCB800; }
                .article { margin: 20px 0; padding-left: 20px; }
                .article-title { font-weight: bold; color: #800000; margin-bottom: 10px; }
                .signatures { display: flex; justify-content: space-between; margin-top: 60px; }
                .signature-box { width: 45%; text-align: center; }
                .stamp-area { border: 2px dashed #ccc; padding: 30px; text-align: center; 
                              color: #999; margin-top: 20px; min-height: 80px; }
                strong { color: #800000; }
                .info-box { background-color: #e3f2fd; border: 1px solid #2196f3; padding: 15px; margin: 15px 0; }
            </style>
        </head>
        <body>
            <div class='header'>
                <h1>CONVENTION DE STAGE</h1>
                <p>Entre l'Université [NOM DE L'UNIVERSITÉ] et {$entreprise['nom']}</p>
            </div>

            <div class='title'>
                CONVENTION DE STAGE D'ÉTUDES
            </div>

            <div class='content'>
                <p><strong>ENTRE LES SOUSSIGNÉS :</strong></p>

                <div class='partie'>
                    <p><strong>PREMIÈRE PARTIE : L'UNIVERSITÉ</strong></p>
                    <p>L'Université [NOM DE L'UNIVERSITÉ]</p>
                    <p>Représentée par [NOM DU REPRÉSENTANT], en sa qualité de [FONCTION]</p>
                    <p>Adresse : Campus Principal, Ville Universitaire</p>
                    <p>Ci-après désignée « l'Université »</p>
                </div>

                <div class='partie'>
                    <p><strong>DEUXIÈME PARTIE : L'ENTREPRISE</strong></p>
                    <p><strong>Raison Sociale :</strong> {$entreprise['nom']}</p>
                    <p><strong>Adresse :</strong> {$entreprise['adresse']}, {$entreprise['ville']}</p>
                    <p><strong>Secteur d'Activité :</strong> {$entreprise['secteur']}</p>
                    <p><strong>Représentée par :</strong> {$entreprise['representant']}</p>
                    <p><strong>Email :</strong> {$entreprise['email']}</p>
                    <p><strong>Téléphone :</strong> {$entreprise['telephone']}</p>
                    <p>Ci-après désignée « l'Entreprise d'Accueil »</p>
                </div>

                <div class='partie'>
                    <p><strong>TROISIÈME PARTIE : L'ÉTUDIANT</strong></p>
                    <p><strong>Nom et Prénom :</strong> {$etudiant->nom_etudiant}</p>
                    <p><strong>N° Apogée :</strong> {$etudiant->num_apogee}</p>
                    <p><strong>CIN :</strong> {$etudiant->CIN}</p>
                    <p><strong>Niveau d'Études :</strong> {$etudiant->niv_scolaire}</p>
                    <p><strong>Email :</strong> {$etudiant->email}</p>
                    <p>Ci-après désigné « le Stagiaire »</p>
                </div>

                <div class='info-box'>
                    <p><strong>📅 Période de Stage :</strong> À partir du " . date('d/m/Y', strtotime($stage_info['date_debut'])) . "</p>
                    <p><strong>⏱ Durée :</strong> {$stage_info['duree']}</p>
                </div>

                <p><strong>IL A ÉTÉ CONVENU CE QUI SUIT :</strong></p>

                <div class='article'>
                    <p class='article-title'>ARTICLE 1 : OBJET DE LA CONVENTION</p>
                    <p>La présente convention a pour objet de définir les conditions dans lesquelles 
                    le stagiaire effectuera un stage au sein de l'Entreprise d'Accueil, dans le cadre 
                    de sa formation universitaire.</p>
                </div>

                <div class='article'>
                    <p class='article-title'>ARTICLE 2 : DURÉE ET PÉRIODE DU STAGE</p>
                    <p>Le stage se déroulera du " . date('d/m/Y', strtotime($stage_info['date_debut'])) . " 
                    pour une durée de {$stage_info['duree']}.</p>
                </div>

                <div class='article'>
                    <p class='article-title'>ARTICLE 3 : ENCADREMENT</p>
                    <p><strong>Encadrant Entreprise :</strong><br>
                    Nom : {$entreprise['encadrant']}<br>
                    Email : {$entreprise['email_encadrant']}<br>
                    Téléphone : {$entreprise['tel_encadrant']}</p>
                    
                    <p style='margin-top: 15px;'><strong>Encadrant Universitaire :</strong><br>
                    À désigner par le département</p>
                </div>

                <div class='article'>
                    <p class='article-title'>ARTICLE 4 : OBLIGATIONS DU STAGIAIRE</p>
                    <p>Le stagiaire s'engage à :<br>
                    - Respecter le règlement intérieur de l'entreprise<br>
                    - Observer une discrétion absolue sur les informations confidentielles<br>
                    - Fournir un rapport de stage à l'issue de la période<br>
                    - Se conformer aux horaires de travail de l'entreprise</p>
                </div>

                <div class='article'>
                    <p class='article-title'>ARTICLE 5 : OBLIGATIONS DE L'ENTREPRISE</p>
                    <p>L'Entreprise d'Accueil s'engage à :<br>
                    - Accueillir le stagiaire dans de bonnes conditions<br>
                    - Désigner un encadrant responsable du suivi<br>
                    - Fournir les moyens nécessaires à l'accomplissement des missions<br>
                    - Évaluer le travail du stagiaire</p>
                </div>

                <div class='article'>
                    <p class='article-title'>ARTICLE 6 : ASSURANCE</p>
                    <p>Le stagiaire déclare être couvert par une assurance responsabilité civile 
                    pour la durée du stage.</p>
                </div>

                <div class='article'>
                    <p class='article-title'>ARTICLE 7 : RÉSILIATION</p>
                    <p>En cas de manquement grave aux obligations, la présente convention pourra 
                    être résiliée par l'une des parties, après information des autres parties.</p>
                </div>

                <p style='margin-top: 30px;'><strong>Fait en trois exemplaires originaux</strong></p>
                <p>À [VILLE], le {$date}</p>
            </div>

            <div style='margin-top: 60px;'>
                <table style='width: 100%; border: none;'>
                    <tr>
                        <td style='width: 33%; border: none; vertical-align: top;'>
                            <div class='signature-box'>
                                <p><strong>Pour l'Université</strong></p>
                                <div class='stamp-area'>Cachet et Signature</div>
                            </div>
                        </td>
                        <td style='width: 33%; border: none; vertical-align: top;'>
                            <div class='signature-box'>
                                <p><strong>Pour l'Entreprise</strong></p>
                                <div class='stamp-area'>Cachet et Signature</div>
                            </div>
                        </td>
                        <td style='width: 33%; border: none; vertical-align: top;'>
                            <div class='signature-box'>
                                <p><strong>Le Stagiaire</strong></p>
                                <div class='stamp-area'>Signature</div>
                            </div>
                        </td>
                    </tr>
                </table>
            </div>

            <p style='font-size: 10px; color: #666; margin-top: 40px; border-top: 1px solid #ddd; padding-top: 10px;'>
                Document généré le {$date} | Numéro de référence : CONV-" . date('Ymd') . "-{$etudiant->num_apogee}
            </p>
        </body>
        </html>
        ";
    }
}
?>