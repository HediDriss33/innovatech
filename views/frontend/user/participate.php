<?php 
global $BASE_URL, $BASE_URL_ROOT; 
$sponsors = $sponsors ?? [];
$total_sponsors = count($sponsors); 
$errors = $_SESSION['errors'] ?? [];
$old_post = $_SESSION['old_post'] ?? [];
unset($_SESSION['errors'], $_SESSION['old_post']);
$preselect_event_id = $_GET['event_id'] ?? $old_post['event_id'] ?? null;
$status = $_GET['status'] ?? null;
$message = $_GET['message'] ?? null;
$events = $events ?? [];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>InnovaTech - Participation</title>
    
    <link rel="stylesheet" href="<?= $BASE_URL ?>assets/css/style.css"> 
</head>
<body>
    <header>
        <div class="navbar">
            <a href="<?= $BASE_URL_ROOT ?>index.php?entity=event&action=LIST" class="logo glow-text">InnovaTech</a>
        </div>
    </header>

    <div id="content-wrapper">
        <div class="container">
        
            <?php 
                if (!empty($status) && $status === 'success'): 
            ?>
                <div class="glass-card mb-4 alert-success" style="border-color: #4CAF50;">
                    🎉 **Inscription réussie !** <?= htmlspecialchars($message ?? 'Merci de votre participation.') ?>
                </div>
            <?php 
                elseif (!empty($errors) || (!empty($status) && $status === 'error')): 
            ?>
                <div class="glass-card mb-4 alert-danger" style="border-color: #FF4136;">
                    <h4 class="alert-heading">❌ Erreurs :</h4>
                    <?php if (!empty($message)): ?>
                        <p><?= htmlspecialchars($message) ?></p>
                    <?php endif; ?>
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?= htmlspecialchars($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <h2 class="glow-text mb-4" style="text-align: center;">Événements InnovaTech</h2>

            <?php 
                if (empty($events)): 
            ?>
                <div class="glass-card mb-5 alert-info">Aucun événement n'est prévu pour le moment. Revenez bientôt !</div>
            <?php else: ?>
                <div class="d-flex" style="flex-wrap: wrap; gap: 20px; margin-bottom: 30px;">
                    <?php foreach ($events as $event): 
                        $max_participants = (int)($event['max_participants'] ?? 0);
                        $current_participants = (int)($event['participants_approuves'] ?? 0); 
                        $user_registered = (bool)($event['user_registered'] ?? false); 
                        $places_restantes = (int)($event['places_restantes'] ?? -1); 
                        $is_full = ($places_restantes === 0) && ($max_participants > 0);
                        $button_disabled = $is_full || $user_registered;
                        
                        $image_file = htmlspecialchars($event['image_path'] ?? 'default.png'); 
                        $image_path = $BASE_URL . "assets/images/" . $image_file; 
                        
                        $event_lieu = htmlspecialchars($event['lieu'] ?? 'Adresse non spécifiée');
                        $event_id_map = htmlspecialchars($event['event_id']); 
                        ?>
                        
                        <div class="glass-card" style="flex: 0 0 350px; max-width: 100%; margin-bottom: 20px;">                            <div style="position: relative; height: 180px; overflow: hidden; margin-bottom: 15px; border-radius: 10px; border: 1px solid rgba(0, 255, 255, 0.5);">
                                <img src="<?= $image_path ?>" 
                                    alt="<?= htmlspecialchars($event['nom_event']) ?>" 
                                    style="width: 100%; height: 100%; object-fit: cover;">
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
                <h3 class="neon-text" style="text-align: center;">
                    Nos Partenaires et Sponsors (<?= htmlspecialchars($total_sponsors) ?>)
                </h3>
                
                <?php if (!empty($sponsors)): ?>
                    <div class="sponsors-grid d-flex" style="justify-content: center; flex-wrap: wrap; gap: 20px;">
                        
                        <?php foreach ($sponsors as $sponsor): ?>
                            <div class="sponsor-card glass-card" style="flex: 0 1 200px; text-align: center; padding: 15px;">
                                
                                <?php if (!empty($sponsor['site_web'])): ?>
                                    <a 
                                        href="<?= htmlspecialchars($sponsor['site_web']) ?>" 
                                        target="_blank" 
                                        style="text-decoration: none; color: inherit;"
                                    >
                                <?php endif; ?>

                                <?php if (!empty($sponsor['logo_file'])): ?>
                                    <?php $logo_src = $BASE_URL . "assets/images/" . htmlspecialchars($sponsor['logo_file']); ?>
                                    <img 
                                        src="<?= $logo_src ?>" 
                                        alt="<?= htmlspecialchars($sponsor['nom_sponsor']) ?> Logo" 
                                        style="max-width: 100%; max-height: 50px; margin-bottom: 10px;"
                                    >
                                <?php endif; ?>

                                <h4><?= htmlspecialchars($sponsor['nom_sponsor']) ?></h4>

                                <?php if (!empty($sponsor['site_web'])): ?>
                                    <p style="font-size: 0.8em; color: var(--muted-foreground);">
                                        <?= htmlspecialchars($sponsor['site_web']) ?>
                                    </p>
                                    </a>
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
                
                <h3 class="glow-text mb-4" style="text-align: center;">Inscription pour: <span id="event-title">
                    <?php 
                        if (!empty($events)) {
                            $selected_event = array_filter($events, fn($e) => (string)($e['event_id'] ?? '') === (string)$preselect_event_id);
                            $selected_event = reset($selected_event); 

                            if ($selected_event && !empty($selected_event['nom_event'])) {
                                echo htmlspecialchars($selected_event['nom_event']);
                            } else {
                                echo "l'événement sélectionné";
                            }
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

                <form id="participation-form-client" action="<?= $BASE_URL_ROOT ?>index.php?entity=participation&action=create" method="POST">
                    
                    <input type="hidden" id="form-event-id" name="event_id" value="<?= htmlspecialchars($preselect_event_id ?? '') ?>">
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="nom">Nom <span class="text-warning"></span></label>
                            <input type="text" class="form-control" id="nom" name="nom" required 
                                value="<?= htmlspecialchars($old_post['nom'] ?? '') ?>">
                            <div style="color: #FF4136; font-size: 0.9em;" class="error-feedback" id="nom-error">
                                </div>
                        </div>
                        <div class="form-group">
                            <label for="prenom">Prénom <span class="text-warning"></span></label>
                            <input type="text" class="form-control" id="prenom" name="prenom" required 
                                value="<?= htmlspecialchars($old_post['prenom'] ?? '') ?>">
                            <div style="color: #FF4136; font-size: 0.9em;" class="error-feedback" id="prenom-error">
                                </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="email">Email : <span class="text-warning"></span></label>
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
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            
            var participationSection = document.getElementById('participation-form-section');
            if (participationSection && participationSection.style.display !== 'none') {
                participationSection.scrollIntoView({ behavior: 'smooth' });
            }

        });
    </script>
    </body>
</html>