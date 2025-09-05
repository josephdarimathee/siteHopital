<?php
session_start();
// Vérification de la session admin
if (!isset($_SESSION['admin_id']) || !isset($_SESSION['admin_email'])) {
    header('Location: index.php');
    exit;
}
// Optionnel : revérifier l'email et le mot de passe admin en base (sécurité renforcée)
include("php/config.php");
$admin_id = $_SESSION['admin_id'];
$admin_email = $_SESSION['admin_email'];
$result = mysqli_query($con, "SELECT * FROM admine WHERE id='$admin_id' AND email='$admin_email'");
if (!mysqli_fetch_assoc($result)) {
    session_destroy();
    header('Location: index.php');
    exit;

    // --- Modification utilisateur ---
    if (isset($_GET['edit_user'])) {
        $id = intval($_GET['edit_user']);
        $user = mysqli_fetch_assoc(mysqli_query($con, "SELECT * FROM usersAlls WHERE id=$id"));
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_user'])) {
            $name = mysqli_real_escape_string($con, $_POST['name']);
            $email = mysqli_real_escape_string($con, $_POST['email']);
            $password = mysqli_real_escape_string($con, $_POST['password']);
            mysqli_query($con, "UPDATE usersAll SET name='$name', email='$email', password='$password' WHERE id=$id");
            header('Location: Admin.php');
            exit;
        }
        echo '<h3>Modifier Utilisateur</h3>';
        echo '<form method="post">';
        echo 'Nom : <input type="text" name="name" value="' . htmlspecialchars($user['name']) . '" required><br>';
        echo 'Email : <input type="email" name="email" value="' . htmlspecialchars($user['email']) . '" required><br>';
        echo 'Mot de passe : <input type="text" name="password" value="' . htmlspecialchars($user['password']) . '" required><br>';
        echo '<button type="submit" name="update_user">Enregistrer</button>';
        echo ' <a href="Admin.php">Annuler</a>';
        echo '</form>
<hr>';
    }

    // --- Modification commentaire ---
    if (isset($_GET['edit_comment'])) {
        $id = intval($_GET['edit_comment']);
        $com = mysqli_fetch_assoc(mysqli_query($con, "SELECT * FROM commentairer WHERE id=$id"));
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_comment'])) {
            $nom = mysqli_real_escape_string($con, $_POST['nom']);
            $email = mysqli_real_escape_string($con, $_POST['email']);
            $commentaire = mysqli_real_escape_string($con, $_POST['commentaire']);
            mysqli_query($con, "UPDATE commentaires SET nom='$nom', email='$email', commentaire='$commentaire' WHERE id=$id");
            header('Location: Admin.php');
            exit;
        }
        echo '<h3>Modifier Commentaire</h3>';
        echo '<form method="post">';
        echo 'Nom : <input type="text" name="nom" value="' . htmlspecialchars($com['nom']) . '" required><br>';
        echo 'Email : <input type="email" name="email" value="' . htmlspecialchars($com['email']) . '" required><br>';
        echo 'Commentaire : <input type="text" name="commentaire" value="' . htmlspecialchars($com['commentaire']) . '" required><br>';
        echo '<button type="submit" name="update_comment">Enregistrer</button>';
        echo ' <a href="Admin.php">Annuler</a>';
        echo '</form>
<hr>';
    }

    // --- Modification information réservation ---
    if (isset($_GET['edit_info'])) {
        $id = intval($_GET['edit_info']);
        $info = mysqli_fetch_assoc(mysqli_query($con, "SELECT * FROM informations WHERE id=$id"));
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_info'])) {
            $arriver = mysqli_real_escape_string($con, $_POST['Arriver']);
            $depart = mysqli_real_escape_string($con, $_POST['Depart']);
            $inviter = mysqli_real_escape_string($con, $_POST['Inviter']);
            $chambre = mysqli_real_escape_string($con, $_POST['Chambre']);
            $nom = mysqli_real_escape_string($con, $_POST['Nom']);
            $email = mysqli_real_escape_string($con, $_POST['Email']);
            mysqli_query($con, "UPDATE information SET Arriver='$arriver', Depart='$depart', Inviter='$inviter', Chambre='$chambre', Nom='$nom', Email='$email' WHERE id=$id");
            header('Location: Admin.php');
            exit;
        }
        echo '<h3>Modifier Réservation</h3>';
        echo '<form method="post">';
        echo 'Arriver : <input type="date" name="Arriver" value="' . htmlspecialchars($info['Arriver']) . '" required><br>';
        echo 'Depart : <input type="date" name="Depart" value="' . htmlspecialchars($info['Depart']) . '" required><br>';
        echo 'Inviter : <input type="number" name="Inviter" value="' . htmlspecialchars($info['Inviter']) . '" required><br>';
        echo 'Chambre : <input type="number" name="Chambre" value="' . htmlspecialchars($info['Chambre']) . '" required><br>';
        echo 'Nom : <input type="text" name="Nom" value="' . htmlspecialchars($info['Nom']) . '" required><br>';
        echo 'Email : <input type="email" name="Email" value="' . htmlspecialchars($info['Email']) . '" required><br>';
        echo '<button type="submit" name="update_info">Enregistrer</button>';
        echo ' <a href="Admin.php">Annuler</a>';
        echo '</form>
<hr>';
    }
    // Suppression utilisateur
    if (isset($_GET['delete_user'])) {
        $id = intval($_GET['delete_user']);
        mysqli_query($con, "DELETE FROM usersAlls WHERE id=$id");
        header('Location: Admin.php');
        exit;
    }
    // Suppression commentaire
    if (isset($_GET['delete_comment'])) {
        $id = intval($_GET['delete_comment']);
        mysqli_query($con, "DELETE FROM commentairer WHERE id=$id");
        header('Location: Admin.php');
        exit;
    }
    // Suppression information
    if (isset($_GET['delete_info'])) {
        $id = intval($_GET['delete_info']);
        mysqli_query($con, "DELETE FROM informations WHERE id=$id");
        header('Location: Admin.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Admin - Le Grand Prestige</title>
    <link rel="stylesheet" href="./css/style.css">
</head>



<body>
    <div class="admin-container">
        <h1 data-aos="fade-down">Bienvenue Administrateur</h1>
        <p data-aos="fade-down" data-aos-delay="100">Email : <?php echo htmlspecialchars($_SESSION['admin_email']); ?></p>
        <a href="index.php" style="color:blue;" data-aos="fade-down" data-aos-delay="200">Retour au site</a>
        <form method="post" action="php/auth.php" style="margin-top:20px;" data-aos="fade-down" data-aos-delay="300">
            <input type="hidden" name="action" value="logout_admin">
            <button type="submit">Déconnexion</button>
        </form>

        <h2 data-aos="fade-up">Utilisateurs</h2>
        <table class="admin-table" data-aos="fade-up" data-aos-delay="100">
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Email</th>
                <th>Mot de passe</th>
                <th>Actions</th>
            </tr>
            <?php
            $res = mysqli_query($con, "SELECT * FROM usersAlls");
            while ($u = mysqli_fetch_assoc($res)) {
                echo '<tr>';
                echo '<td>' . $u['Id'] . '</td>';
                echo '<td>' . htmlspecialchars($u['Name']) . '</td>';
                echo '<td>' . htmlspecialchars($u['Email']) . '</td>';
                echo '<td>' . htmlspecialchars($u['Password']) . '</td>';
                echo '<td>';
                echo '<a href="?edit_user=' . $u['Id'] . '">Modifier</a> | ';
                echo '<a href="?delete_user=' . $u['Id'] . '" onclick="return confirm(\'Supprimer cet utilisateur ?\')">Supprimer</a>';
                echo '</td>';
                echo '</tr>';
            }
            ?>
        </table>

        <h2 data-aos="fade-up">Commentaires</h2>
        <table class="admin-table" data-aos="fade-up" data-aos-delay="200">
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Email</th>
                <th>Commentaire</th>
                <th>Actions</th>
            </tr>
            <?php
            $res = mysqli_query($con, "SELECT * FROM commentairer");
            while ($c = mysqli_fetch_assoc($res)) {
                echo '<tr>';
                echo '<td>' . $c['Id'] . '</td>';
                echo '<td>' . htmlspecialchars($c['Nom']) . '</td>';
                echo '<td>' . htmlspecialchars($c['Email']) . '</td>';
                echo '<td>' . htmlspecialchars($c['Message_text']) . '</td>';
                echo '<td>';
                echo '<a href="?edit_comment=' . $c['Id'] . '">Modifier</a> | ';
                echo '<a href="?delete_comment=' . $c['Id'] . '" onclick="return confirm(\'Supprimer ce commentaire ?\')">Supprimer</a>';
                echo '</td>';
                echo '</tr>';
            }
            ?>
        </table>

        <h2 data-aos="fade-up">Informations Réservations</h2>
        <table class="admin-table" data-aos="fade-up" data-aos-delay="300">
            <tr>
                <th>ID</th>
                <th>Arriver</th>
                <th>Depart</th>
                <th>Inviter</th>
                <th>Chambre</th>
                <th>Nom</th>
                <th>Email</th>
                <th>Actions</th>
            </tr>
            <?php
            $res = mysqli_query($con, "SELECT * FROM informations");
            while ($i = mysqli_fetch_assoc($res)) {
                echo '<tr>';
                echo '<td>' . $i['Id'] . '</td>';
                echo '<td>' . htmlspecialchars($i['Arriver']) . '</td>';
                echo '<td>' . htmlspecialchars($i['Depart']) . '</td>';
                echo '<td>' . htmlspecialchars($i['Inviter']) . '</td>';
                echo '<td>' . htmlspecialchars($i['Chambre']) . '</td>';
                echo '<td>' . htmlspecialchars($i['Nom']) . '</td>';
                echo '<td>' . htmlspecialchars($i['Email']) . '</td>';
                echo '<td>';
                echo '<a href="?edit_info=' . $i['Id'] . '">Modifier</a> | ';
                echo '<a href="?delete_info=' . $i['Id'] . '" onclick="return confirm(\'Supprimer cette réservation ?\')">Supprimer</a>';
                echo '</td>';
                echo '</tr>';
            }
            ?>
        </table>

        <h2 data-aos="fade-up">Réservations Suites (popup)</h2>
        <table class="admin-table" data-aos="fade-up" data-aos-delay="400">
            <tr>
                <th>ID</th>
                <th>Nom de la suite</th>
                <th>Prix (€)</th>
                <th>Nom utilisateur</th>
                <th>Date réservation</th>
                <th>Date d'arriver</th>
                <th>Date de d'epart</th>
                <th>nombre dinviter</th>
                <th>adresse email</th>
                <th>Actions</th>
            </tr>
            <?php
            // Modification réservation suite
            if (isset($_GET['edit_chambre'])) {
                $id = intval($_GET['edit_chambre']);
                $chambre = mysqli_fetch_assoc(mysqli_query($con, "SELECT * FROM chambre WHERE id=$id"));
                if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_chambre'])) {
                    $nom_suite = mysqli_real_escape_string($con, $_POST['nom_suite']);
                    $prix = mysqli_real_escape_string($con, $_POST['prix']);
                    $nom_utilisateur = mysqli_real_escape_string($con, $_POST['nom_utilisateur']);
                    $date_arriver = mysqli_real_escape_string($con, $_POST['date_arrivee']);
                    $date_depart = mysqli_real_escape_string($con, $_POST['date_depart']);
                    mysqli_query($con, "UPDATE chambres SET nom_suite='$nom_suite', prix='$prix', nom_utilisateur='$nom_utilisateur',date_arrivee='$date_arriver',date_depart='$date_depart' WHERE id=$id");
                    header('Location: Admin.php');
                    exit;
                }
                echo '<h3>Modifier Réservation Suite</h3>';
                echo '<form method="post">';
                echo 'Nom de la suite : <input type="text" name="nom_suite" value="' . htmlspecialchars($chambre['nom_suite']) . '" required><br>';
                echo 'Prix (€) : <input type="number" name="prix" value="' . htmlspecialchars($chambre['prix']) . '" required><br>';
                echo 'Nom utilisateur : <input type="text" name="nom_utilisateur" value="' . htmlspecialchars($chambre['nom_utilisateur']) . '" required><br>';
                echo '<button type="submit" name="update_chambre">Enregistrer</button>';
                echo ' <a href="Admin.php">Annuler</a>';
                echo '</form><hr>';
            }
            // Suppression réservation suite
            if (isset($_GET['delete_chambre'])) {
                $id = intval($_GET['delete_chambre']);
                mysqli_query($con, "DELETE FROM chambre WHERE id=$id");
                header('Location: Admin.php');
                exit;
            }
            $res = mysqli_query($con, "SELECT * FROM chambre ORDER BY id DESC");
            while ($r = mysqli_fetch_assoc($res)) {
                echo '<tr>';
                echo '<td>' . $r['id'] . '</td>';
                echo '<td>' . htmlspecialchars($r['nom_suite']) . '</td>';
                echo '<td>' . htmlspecialchars($r['prix']) . '</td>';
                echo '<td>' . htmlspecialchars($r['nom_utilisateur']) . '</td>';
                echo '<td>' . htmlspecialchars($r['date_reservation']) . '</td>';
                echo '<td>' . htmlspecialchars($r['date_arrivee']) . '</td>';
                echo '<td>' . htmlspecialchars($r['date_depart']) . '</td>';
                echo '<td>' . htmlspecialchars($r['nb_invites']) . '</td>';
                echo '<td>' . htmlspecialchars($r['email']) . '</td>';
                // Actions pour modifier et supprimer
                echo '<td>';
                echo '<a href="?edit_chambre=' . $r['id'] . '">Modifier</a> | ';
                echo '<a href="?delete_chambre=' . $r['id'] . '" onclick="return confirm(\'Supprimer cette réservation ?\')">Supprimer</a>';
                echo '</td>';
                echo '</tr>';
            }
            ?>
        </table>
    </div>

    <!-- Animation AOS -->
    <link rel="stylesheet" href="./css/aos.min.css" />
    <script src="./script/aos.min.js"></script>
    <script>
        AOS.init();
    </script>