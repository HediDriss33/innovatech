<?php 
global $BASE_URL, $BASE_URL_ROOT; 
$events = $events ?? []; 
$sponsors = $sponsors ?? [];
$total_sponsors = count($sponsors); 
$errors = $_SESSION['errors'] ?? [];
$old_post = $_SESSION['old_post'] ?? [];
unset($_SESSION['errors'], $_SESSION['old_post']);

$preselect_event_id = $_GET['event_id'] ?? $old_post['event_id'] ?? null;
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
            <a href="<?= $BASE_URL_ROOT ?>index.php?entity=main&action=home" class="logo glow-text">InnovaTech</a>
        </div>
    </header>

    <div id="content-wrapper">
        <div class="container">
        
            <?php if (!empty($_GET['status']) && $_GET['status'] === 'success'): ?>
                <div class="glass-card mb-4 alert-success" style="border-color: #4CAF50;">
                    🎉 **Inscription réussie !** Merci de votre participation.
                </div>
            <?php endif; ?>

            <?php if (!empty($errors) || (!empty($_GET['status']) && $_GET['status'] === 'error')): ?>
                <div class="glass-card mb-4 alert-danger" style="border-color: #FF4136;">
                    ❌ **Erreur lors de l'inscription.** Veuillez vérifier les champs ci-dessous et sélectionner un événement.
                    <?php if (!empty($errors)): ?>
                        <ul>
                            <?php foreach ($errors as $error): ?>
                                <li><?= htmlspecialchars($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <h2 class="glow-text mb-4" style="text-align: center;">Événements InnovaTech</h2>
            
            <?php if (empty($events)): ?>
                <div class="glass-card mb-5 alert-info">Aucun événement n'est prévu pour le moment. Revenez bientôt !</div>
            <?php else: ?>
                <div class="d-flex" style="flex-wrap: wrap; gap: 20px; margin-bottom: 30px;">
                    <?php foreach ($events as $event): ?>
                        <div class="glass-card" style="flex: 1 1 300px; max-width: calc(50% - 10px);">
                            
                            <?php 
                            $image_file = htmlspecialchars($event['image'] ?? 'default.png'); 
                            $image_path = $BASE_URL . "assets/images/" . $image_file; 
                            ?>
                            <div style="height: 180px; overflow: hidden; margin-bottom: 15px; border-radius: 10px; border: 1px solid rgba(0, 255, 255, 0.5);">
                                <img src="<?= $image_path ?>" 
                                    alt="<?= htmlspecialchars($event['nom_event']) ?>" 
                                    style="width: 100%; height: 100%; object-fit: cover;">
                            </div>
                            <div style="text-align: center;">
                                <h5 style="color: #00FFFF; margin-bottom: 10px;"><?= htmlspecialchars($event['nom_event']) ?></h5>
                                <p style="font-size: 0.9em; margin-bottom: 15px;">
                                    🗓️ <?= date('d/m/Y', strtotime($event['date_event'])) ?> | 📍 
                                    <?= htmlspecialchars($event['lieu'] ?? 'Lieu à confirmer') ?>
                                </p>
                                <button 
                                    class="cta-button" 
                                    data-event-id="<?= htmlspecialchars($event['event_id']) ?>" 
                                    data-event-name="<?= htmlspecialchars($event['nom_event']) ?>"
                                    onclick="
                                        document.getElementById('form-event-id').value=this.getAttribute('data-event-id');
                                        document.getElementById('event-title').textContent=this.getAttribute('data-event-name');
                                        document.getElementById('participation-form-section').style.display='block';
                                        document.getElementById('participation-form-section').scrollIntoView({ behavior: 'smooth' });
                                    ">
                                    Participer maintenant
                                </button>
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
                                <?php  ?>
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
                        if ($preselect_event_id && !empty($events)) {
                            foreach ($events as $event) {
                                if ((string)$event['event_id'] === (string)$preselect_event_id) {
                                    echo htmlspecialchars($event['nom_event']);
                                    break;
                                }
                            }
                        } else {
                            echo "l'événement sélectionné";
                        }
                    ?>
                </span></h3>

                <form id="participation-form-client" action="<?= $BASE_URL_ROOT ?>index.php?entity=participation&action=store" method="POST">
                    
                    <input type="hidden" id="form-event-id" name="event_id" value="<?= htmlspecialchars($preselect_event_id ?? '') ?>">
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="nom">Nom <span class="text-warning">*</span></label>
                            <input type="text" class="form-control" id="nom" name="nom" required 
                                value="<?= htmlspecialchars($old_post['nom'] ?? '') ?>">
                            <div style="color: #FF4136; font-size: 0.9em;" class="error-feedback" id="nom-error">
                                <?= $errors['nom'] ?? '' ?>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="prenom">Prénom <span class="text-warning">*</span></label>
                            <input type="text" class="form-control" id="prenom" name="prenom" required 
                                value="<?= htmlspecialchars($old_post['prenom'] ?? '') ?>">
                            <div style="color: #FF4136; font-size: 0.9em;" class="error-feedback" id="prenom-error">
                                <?= $errors['prenom'] ?? '' ?>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="email">Email <span class="text-warning">*</span></label>
                        <input type="email" class="form-control" id="email" name="email" required 
                            value="<?= htmlspecialchars($old_post['email'] ?? '') ?>">
                        <div style="color: #FF4136; font-size: 0.9em;" class="error-feedback" id="email-error">
                            <?= $errors['email'] ?? '' ?>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="telephone">Téléphone (Optionnel)</label>
                        <input type="tel" class="form-control" id="telephone" name="telephone" 
                            value="<?= htmlspecialchars($old_post['telephone'] ?? '') ?>">
                        <div style="color: #FF4136; font-size: 0.9em;" class="error-feedback" id="telephone-error">
                            <?= $errors['telephone'] ?? '' ?>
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
            var preselectId = document.getElementById('form-event-id').value;
            if (preselectId) {
                var eventButtons = document.querySelectorAll('.cta-button[data-event-id]');
                eventButtons.forEach(function(button) {
                    if (button.getAttribute('data-event-id') === preselectId) {
                        document.getElementById('event-title').textContent = button.getAttribute('data-event-name');
                    }
                });
            }
        });
    </script>
</body>
</html>