<?php 
global $BASE_URL, $BASE_URL_ROOT; 

// 1. DÉCLARATION ET RÉCUPÉRATION DES VARIABLES
$events = $events ?? []; 
$sponsors = $sponsors ?? [];
$total_sponsors = count($sponsors); 

$errors = $_SESSION['errors'] ?? [];
$old_post = $_SESSION['old_post'] ?? [];

// 2. EFFACEMENT IMMÉDIAT DE LA SESSION APRÈS RÉCUPÉRATION
unset($_SESSION['errors'], $_SESSION['old_post']);

$preselect_event_id = $_GET['event_id'] ?? $old_post['event_id'] ?? null;

// 3. LOGIQUE DE REDIRECTION POUR NETTOYER LES PARAMÈTRES d'ÉTAT DANS L'URL
if (!empty($_GET['status']) && ($_GET['status'] === 'error' || $_GET['status'] === 'success')) {
    $current_query = $_GET;
    unset($current_query['status'], $current_query['message']);
    
    $redirect_url = $BASE_URL_ROOT . "index.php?" . http_build_query($current_query);

    // Si on a un succès, on affiche le message, sinon on redirige pour nettoyer
    if ($_GET['status'] !== 'success') {
        header("Location: " . $redirect_url);
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>InnovaTech - Participation</title>
    
    <link rel="stylesheet" href="<?= $BASE_URL ?>assets/css/style.css"> 
    
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    
    <style>
        .map-container {
            height: 200px; /* Hauteur de la carte */
            width: 100%;
            margin-top: 15px;
            margin-bottom: 15px;
            border-radius: 5px;
            /* Le style pour la bordure en néon est conservé pour l'esthétique */
            border: 1px solid rgba(0, 255, 255, 0.3); 
        }
    </style>
</head>
<body>
    <header>
        <div class="navbar">
            <a href="<?= $BASE_URL_ROOT ?>index.php?entity=main&action=home" class="logo glow-text">InnovaTech</a>
        </div>
    </header>

    <div id="content-wrapper">
        <div class="container">
        
            <?php 
                // Affichage du message de succès
                if (!empty($_GET['status']) && $_GET['status'] === 'success'): 
            ?>
                <div class="glass-card mb-4 alert-success" style="border-color: #4CAF50;">
                    🎉 **Inscription réussie !** Merci de votre participation.
                </div>
            <?php 
                // Affichage des messages d'erreur (provenant de $errors en session)
                elseif (!empty($errors)): 
            ?>
                <div class="glass-card mb-4 alert-danger" style="border-color: #FF4136;">
                    <h4 class="alert-heading">❌ Erreurs :</h4>
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?= htmlspecialchars($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <h2 class="glow-text mb-4" style="text-align: center;">Événements InnovaTech</h2>
            
            <?php if (empty($events)): ?>
                <div class="glass-card mb-5 alert-info">Aucun événement n'est prévu pour le moment. Revenez bientôt !</div>
            <?php else: ?>
                <div class="d-flex" style="flex-wrap: wrap; gap: 20px; margin-bottom: 30px;">
                    <?php foreach ($events as $event): 
                        
                        // --- LOGIQUE DE CAPACITÉ ET STATUT ---
                        $max_participants = (int)($event['max_participants'] ?? 0);
                        $current_participants = (int)($event['current_participants'] ?? 0); 
                        $user_registered = (bool)($event['user_registered'] ?? false); 
                        
                        $places_restantes = ($max_participants > 0) ? ($max_participants - $current_participants) : -1;
                        $is_full = $places_restantes === 0;
                        $button_disabled = $is_full || $user_registered;
                        
                        $image_file = htmlspecialchars($event['image'] ?? 'default.png'); 
                        $image_path = $BASE_URL . "assets/images/" . $image_file; 
                        
                        // AJOUT MAPS : Données d'adresse/lieu
                        $event_lieu = htmlspecialchars($event['lieu'] ?? 'Adresse non spécifiée');
                        $event_id_map = htmlspecialchars($event['event_id']);
                        ?>
                        <div class="glass-card" style="flex: 1 1 300px; max-width: calc(50% - 10px);">
                            
                            <div style="height: 180px; overflow: hidden; margin-bottom: 15px; border-radius: 10px; border: 1px solid rgba(0, 255, 255, 0.5);">
                                <img src="<?= $image_path ?>" 
                                    alt="<?= htmlspecialchars($event['nom_event']) ?>" 
                                    style="width: 100%; height: 100%; object-fit: cover;">
                            </div>
                            
                            <div id="map-<?= $event_id_map ?>" class="map-container">
                            </div>
                            <div style="text-align: center;">
                                <h5 style="color: #00FFFF; margin-bottom: 10px;"><?= htmlspecialchars($event['nom_event']) ?></h5>
                                <p style="font-size: 0.9em; margin-bottom: 5px;">
                                    🗓️ <?= date('d/m/Y', strtotime($event['date_event'])) ?> | 📍 
                                    <strong data-event-lieu="<?= $event_lieu ?>" id="lieu-<?= $event_id_map ?>"><?= $event_lieu ?></strong>
                                </p>
                                
                                <p style="font-size: 0.9em; margin-bottom: 15px; font-weight: bold;">
                                    <?php if ($max_participants > 0): ?>
                                        <?php if ($is_full): ?>
                                            <span style="color: #FF4136;">🔴 COMPLET (<?= $current_participants ?>/<?= $max_participants ?>)</span>
                                        <?php else: ?>
                                            <span style="color: #4CAF50;">🟢 Places restantes : <?= $places_restantes ?>/<?= $max_participants ?></span>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span>∞ Capacité illimitée</span>
                                    <?php endif; ?>
                                </p>
                                
                                <?php if ($user_registered): ?>
                                    <button disabled class="cta-button" style="background-color: #007bff; opacity: 0.6;">
                                        Déjà inscrit
                                    </button>
                                <?php else: ?>
                                    <button 
                                        class="cta-button" 
                                        data-event-id="<?= $event_id_map ?>" 
                                        data-event-name="<?= htmlspecialchars($event['nom_event']) ?>"
                                        <?= $is_full ? 'disabled' : '' ?>
                                        onclick="
                                            document.getElementById('form-event-id').value=this.getAttribute('data-event-id');
                                            document.getElementById('event-title').textContent=this.getAttribute('data-event-name');
                                            document.getElementById('participation-form-section').style.display='block';
                                            document.getElementById('participation-form-section').scrollIntoView({ behavior: 'smooth' });
                                        ">
                                        Participer maintenant
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            
            <div class="neon-divider"></div>
            
            <section class="sponsors-section mt-5">
                <h3 class="neon-text" style="text-align: center;">Nos Partenaires et Sponsors (<?= htmlspecialchars($total_sponsors) ?>)</h3>
                
                <?php if (!empty($sponsors)): ?>
                    <div class="sponsors-grid d-flex" style="justify-content: center; flex-wrap: wrap; gap: 20px;">
                        <?php foreach ($sponsors as $sponsor): ?>
                            <div class="sponsor-card glass-card" style="flex: 0 1 200px; text-align: center; padding: 15px;">
                                <?php if (!empty($sponsor['logo_file'])): ?>
                                    <?php $logo_src = $BASE_URL . "assets/images/" . htmlspecialchars($sponsor['logo_file']); ?>
                                    <img src="<?= $logo_src ?>" alt="<?= htmlspecialchars($sponsor['nom_sponsor']) ?> Logo" style="max-width: 100%; height: auto; max-height: 50px; margin-bottom: 10px;">
                                <?php endif; ?>

                                <h4><?= htmlspecialchars($sponsor['nom_sponsor']) ?></h4>
                                
                                <?php if (!empty($sponsor['url_site'])): ?>
                                    <a href="<?= htmlspecialchars($sponsor['url_site']) ?>" target="_blank" class="action-button secondary-button" style="font-size: 0.8em; padding: 5px 10px;">Visiter le site</a>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p style="text-align: center;">Nous recherchons activement des partenaires !</p>
                <?php endif; ?>
            </section>


            <div class="neon-divider"></div>
            
            <div id="participation-form-section" class="glass-card form-container" 
                style="display: <?= (!empty($errors) || !empty($old_post)) ? 'block' : 'none' ?>;"> 
                
                <h3 class="glow-text mb-4" style="text-align: center;">Inscription pour <span id="event-title">
                    <?php 
                        // Logique pour pré-sélectionner le titre de l'événement en cas d'erreur
                        $selected_event = array_filter($events, fn($e) => (string)($e['event_id'] ?? '') === (string)$preselect_event_id);
                        $selected_event = reset($selected_event); // Prend le premier élément du filtre

                        if ($selected_event && !empty($selected_event['nom_event'])) {
                            echo htmlspecialchars($selected_event['nom_event']);
                        } else {
                            echo "l'événement sélectionné";
                        }
                    ?>
                </span></h3>
                
                <?php if (!empty($_GET['error_message'])): ?>
                    <div class="glass-card mb-4 alert-danger" style="border-color: #FF4136; margin-bottom: 20px;">
                        ❌ **Erreur d'événement :** <?= htmlspecialchars($_GET['error_message']) ?>
                    </div>
                <?php endif; ?>

                <form id="participation-form-client" action="<?= $BASE_URL_ROOT ?>index.php?entity=participation&action=store" method="POST">
                    
                    <input type="hidden" id="form-event-id" name="event_id" value="<?= htmlspecialchars($preselect_event_id ?? '') ?>">
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="nom">Nom <span class="text-warning">*</span></label>
                            <input type="text" class="form-control" id="nom" name="nom" required 
                                value="<?= htmlspecialchars($old_post['nom'] ?? '') ?>">
                            <div style="color: #FF4136; font-size: 0.9em;" class="error-feedback" id="nom-error">
                                </div>
                        </div>
                        <div class="form-group">
                            <label for="prenom">Prénom <span class="text-warning">*</span></label>
                            <input type="text" class="form-control" id="prenom" name="prenom" required 
                                value="<?= htmlspecialchars($old_post['prenom'] ?? '') ?>">
                            <div style="color: #FF4136; font-size: 0.9em;" class="error-feedback" id="prenom-error">
                                </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="email">Email <span class="text-warning">*</span></label>
                        <input type="email" class="form-control" id="email" name="email" required 
                            value="<?= htmlspecialchars($old_post['email'] ?? '') ?>">
                        <div style="color: #FF4136; font-size: 0.9em;" class="error-feedback" id="email-error">
                            </div>
                    </div>

                    <div class="form-group">
                        <label for="telephone">Téléphone (Optionnel)</label>
                        <input type="tel" class="form-control" id="telephone" name="telephone" 
                            value="<?= htmlspecialchars($old_post['telephone'] ?? '') ?>">
                        <div style="color: #FF4136; font-size: 0.9em;" class="error-feedback" id="telephone-error">
                            </div>
                    </div>

                    <button type="submit" class="cta-button">Confirmer l'inscription</button>
                </form>
            </div>

        </div> 
    </div> 
    <footer class="footer">
        <div class="container">
            <p>&copy; 2025 InnovaTech.</p>
        </div>
    </footer>

    <script src="<?= $BASE_URL ?>assets/js/script.js" defer></script>
    
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            
            var participationSection = document.getElementById('participation-form-section');
            if (participationSection && participationSection.style.display !== 'none') {
                participationSection.scrollIntoView({ behavior: 'smooth' });
            }

            // Parcourir tous les conteneurs de cartes
            document.querySelectorAll('.map-container').forEach(mapElement => {
                const eventId = mapElement.id.split('-')[1];
                const lieuElement = document.getElementById(`lieu-${eventId}`);
                
                if (!lieuElement) return;

                const address = lieuElement.getAttribute('data-event-lieu');
                
                // 1. Initialiser la carte Leaflet
                const map = L.map(mapElement.id, { 
                    // CRITIQUE : Définir des coordonnées par défaut au cas où le géocodage échoue
                    center: [0, 0], 
                    zoom: 1,
                    zoomControl: false, 
                    scrollWheelZoom: false 
                }); 
                
                // CRITIQUE : Forcer le redimensionnement (pour les conteneurs dans les flexboxes)
                map.invalidateSize(); 

                // 2. Charger les tuiles OpenStreetMap
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
                }).addTo(map);

                // 3. Géocoder l'adresse via Nominatim (Service Open Source)
                geocodeAddressNominatim(map, address);
            });
        });

        /**
         * Convertit une adresse (lieu) en coordonnées via Nominatim et place un marqueur.
         */
        function geocodeAddressNominatim(map, address) {
            // URL du service Nominatim (OpenStreetMap)
            const url = `https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(address)}&limit=1`;
            
            // Récupérer le conteneur pour afficher l'erreur si nécessaire
            const mapContainerId = map.getContainer().id;

            fetch(url)
                .then(response => {
                    if (!response.ok) {
                        // S'il y a une erreur HTTP (404, 500...), on passe au catch
                        throw new Error(`Erreur HTTP: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    if (data && data.length > 0) {
                        const lat = parseFloat(data[0].lat);
                        const lon = parseFloat(data[0].lon);

                        // Centrer la carte sur les coordonnées trouvées
                        map.setView([lat, lon], 16); 
                        
                        // Ajouter le marqueur
                        L.marker([lat, lon]).addTo(map)
                            .bindPopup(address) 
                            .openPopup(); 
                    } else {
                        // CORRECTION : Si aucune donnée n'est trouvée (adresse non reconnue)
                        console.error('Géocodage Nominatim échoué. Adresse non trouvée: ' + address);
                        document.getElementById(mapContainerId).innerHTML = 
                            '<div style="text-align:center; padding-top: 70px; color: #FF4136; font-weight: bold;">📍 Adresse non reconnue (Veuillez utiliser une adresse complète).</div>';
                    }
                })
                .catch(error => {
                    // Si le FETCH échoue (problème de CORS ou de réseau)
                    console.error('Erreur de réseau lors du géocodage Nominatim:', error);
                    document.getElementById(mapContainerId).innerHTML = 
                        '<div style="text-align:center; padding-top: 70px; color: #FF4136; font-weight: bold;">⚠️ Erreur de connexion au service de carte.</div>';
                });
        }
    </script>
    </body>
</html>