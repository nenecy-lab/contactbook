<?php
// controllers/ContactController.php

require_once 'BaseController.php';

class ContactController extends BaseController {
    
    public function index() {
        requireLogin();
        
        $user_id = $_SESSION['user_id'];
        $user_email = $_SESSION['user_email'];
        $settings = $this->getUserSettings();
        
        // Récupérer les paramètres d'URL
        $from_page = $_GET['from'] ?? '';
        $edit_id = isset($_GET['edit']) ? (int)$_GET['edit'] : 0;
        $delete_id = isset($_GET['delete']) ? (int)$_GET['delete'] : 0;
        $view_id = isset($_GET['view_id']) ? (int)$_GET['view_id'] : 0;
        
        // Gestion suppression
        if ($delete_id > 0) {
            $this->handleDelete($delete_id, $from_page);
        }
        
        // Gestion édition
        $open_edit_modal = false;
        $edit_contact_data = null;
        if ($edit_id > 0) {
            $stmt = $this->pdo->prepare("SELECT * FROM contacts WHERE id = ? AND user_id = ?");
            $stmt->execute([$edit_id, $user_id]);
            $edit_contact_data = $stmt->fetch();
            if ($edit_contact_data) {
                $open_edit_modal = true;
            }
        }
        
        // Gestion du tri
        $sort_columns = ['nom', 'prenom', 'email', 'created_at'];
        $sort_value = isset($_GET['sort']) ? $_GET['sort'] : 'nom';
        $sort = in_array($sort_value, $sort_columns) ? $sort_value : 'nom';
        
        $order_value = isset($_GET['order']) ? strtoupper($_GET['order']) : 'ASC';
        $order = ($order_value === 'DESC') ? 'DESC' : 'ASC';
        $next_order = $order === 'ASC' ? 'DESC' : 'ASC';
        
        // Pagination
        $contacts_per_page = (int)($settings['items_par_page'] ?? 10);
        if ($contacts_per_page < 1) $contacts_per_page = 10;
        
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        if ($page < 1) $page = 1;
        $offset = ($page - 1) * $contacts_per_page;
        
        // Récupération des contacts
        if ($view_id > 0 && $from_page === 'search') {
            $stmt = $this->pdo->prepare("SELECT * FROM contacts WHERE id = ? AND user_id = ?");
            $stmt->execute([$view_id, $user_id]);
            $single_contact = $stmt->fetch();
            
            if ($single_contact) {
                $contacts = [$single_contact];
                $total_contacts = 1;
                $total_pages = 1;
                $is_filtered_view = true;
            } else {
                $contacts = [];
                $total_contacts = 0;
                $total_pages = 0;
                $is_filtered_view = true;
            }
        } else {
            $is_filtered_view = false;
            
            $count_stmt = $this->pdo->prepare("SELECT COUNT(*) FROM contacts WHERE user_id = ?");
            $count_stmt->execute([$user_id]);
            $total_contacts = $count_stmt->fetchColumn();
            $total_pages = $contacts_per_page > 0 ? ceil($total_contacts / $contacts_per_page) : 1;
            
            $sql = "SELECT id, prenom, nom, favori, email, phone_portable, photo 
                    FROM contacts 
                    WHERE user_id = ? 
                    ORDER BY $sort $order 
                    LIMIT ? OFFSET ?";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue(1, $user_id, PDO::PARAM_INT);
            $stmt->bindValue(2, $contacts_per_page, PDO::PARAM_INT);
            $stmt->bindValue(3, $offset, PDO::PARAM_INT);
            $stmt->execute();
            $contacts = $stmt->fetchAll();
        }
        
        // Statistiques
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM contacts WHERE user_id = ? AND favori = 1");
        $stmt->execute([$user_id]);
        $total_favoris = $stmt->fetchColumn();
        
        $pending_count = getPendingShares($this->pdo, $user_email);
        $flash_message = getFlashMessage();
        
        $this->render('contacts/index.php', [
            'contacts' => $contacts,
            'total_contacts' => $total_contacts,
            'total_favoris' => $total_favoris,
            'total_pages' => $total_pages,
            'current_page' => $page,
            'sort' => $sort,
            'order' => $order,
            'next_order' => $next_order,
            'is_filtered_view' => $is_filtered_view,
            'from_page' => $from_page,
            'open_edit_modal' => $open_edit_modal,
            'edit_contact_data' => $edit_contact_data,
            'pending_count' => $pending_count,
            'flash_message' => $flash_message,
            'settings' => $settings
        ]);
    }
    
    public function add() {
        requireLogin();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->jsonResponse(['success' => false, 'message' => 'Méthode non autorisée'], 405);
        }
        
        $user_id = $_SESSION['user_id'];
        $prenom = trim($_POST['prenom'] ?? '');
        $nom = trim($_POST['nom'] ?? '');
        $email = $_POST['email'] ?? '';
        $telephone_domicile = $_POST['telephone_domicile'] ?? '';
        $telephone_bureau = $_POST['telephone_bureau'] ?? '';
        $phone_portable = $_POST['phone_portable'] ?? '';
        $adresse_domicile = $_POST['adresse_domicile'] ?? '';
        $adresse_bureau = $_POST['adresse_bureau'] ?? '';
        $favori = isset($_POST['favori']) && $_POST['favori'] == '1' ? 1 : 0;
        
        if (empty($prenom) || empty($nom)) {
            $this->jsonResponse(['success' => false, 'message' => 'Le prénom et le nom sont requis']);
        }
        
        $stmt = $this->pdo->prepare("INSERT INTO contacts (user_id, prenom, nom, email, telephone_domicile, telephone_bureau, phone_portable, adresse_domicile, adresse_bureau, favori) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        
        if ($stmt->execute([$user_id, $prenom, $nom, $email, $telephone_domicile, $telephone_bureau, $phone_portable, $adresse_domicile, $adresse_bureau, $favori])) {
            $contact_id = $this->pdo->lastInsertId();
            $this->jsonResponse(['success' => true, 'message' => 'Contact ajouté avec succès', 'contact_id' => $contact_id]);
        } else {
            $this->jsonResponse(['success' => false, 'message' => 'Erreur lors de l\'ajout']);
        }
    }
    
    public function edit() {
        requireLogin();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->jsonResponse(['success' => false, 'message' => 'Méthode non autorisée'], 405);
        }
        
        $user_id = $_SESSION['user_id'];
        $id = $_POST['id'] ?? 0;
        $prenom = trim($_POST['prenom'] ?? '');
        $nom = trim($_POST['nom'] ?? '');
        $email = $_POST['email'] ?? '';
        $telephone_domicile = $_POST['telephone_domicile'] ?? '';
        $telephone_bureau = $_POST['telephone_bureau'] ?? '';
        $phone_portable = $_POST['phone_portable'] ?? '';
        $adresse_domicile = $_POST['adresse_domicile'] ?? '';
        $adresse_bureau = $_POST['adresse_bureau'] ?? '';
        $favori = isset($_POST['favori']) && $_POST['favori'] == '1' ? 1 : 0;
        
        $stmt = $this->pdo->prepare("UPDATE contacts SET prenom = ?, nom = ?, email = ?, telephone_domicile = ?, telephone_bureau = ?, phone_portable = ?, adresse_domicile = ?, adresse_bureau = ?, favori = ? WHERE id = ? AND user_id = ?");
        
        if ($stmt->execute([$prenom, $nom, $email, $telephone_domicile, $telephone_bureau, $phone_portable, $adresse_domicile, $adresse_bureau, $favori, $id, $user_id])) {
            $this->jsonResponse(['success' => true, 'message' => 'Contact modifié avec succès']);
        } else {
            $this->jsonResponse(['success' => false, 'message' => 'Erreur lors de la modification']);
        }
    }
    
    public function delete($id = null) {
        requireLogin();
        
        $user_id = $_SESSION['user_id'];
        $contact_id = $id ?? ($_POST['id'] ?? 0);
        
        if ($contact_id <= 0) {
            if ($this->isAjaxRequest()) {
                $this->jsonResponse(['success' => false, 'message' => 'ID de contact invalide']);
            } else {
                setFlashMessage('error', 'ID de contact invalide');
                redirect('index.php?page=contacts');
            }
        }
        
        // Supprimer la photo associée
        $stmt = $this->pdo->prepare("SELECT photo FROM contacts WHERE id = ? AND user_id = ?");
        $stmt->execute([$contact_id, $user_id]);
        $photo = $stmt->fetchColumn();
        
        if ($photo && file_exists('uploads/contact_photos/' . $photo)) {
            unlink('uploads/contact_photos/' . $photo);
        }
        
        $stmt = $this->pdo->prepare("DELETE FROM contacts WHERE id = ? AND user_id = ?");
        
        if ($stmt->execute([$contact_id, $user_id])) {
            if ($this->isAjaxRequest()) {
                $this->jsonResponse(['success' => true]);
            } else {
                setFlashMessage('success', 'Contact supprimé avec succès');
                $redirect = $_GET['from'] ?? 'contacts';
                redirect("index.php?page=$redirect");
            }
        } else {
            if ($this->isAjaxRequest()) {
                $this->jsonResponse(['success' => false]);
            } else {
                setFlashMessage('error', 'Erreur lors de la suppression');
                redirect('index.php?page=contacts');
            }
        }
    }
    
    public function toggleFavori() {
        requireLogin();
        
        $user_id = $_SESSION['user_id'];
        $id = $_POST['id'] ?? 0;
        
        $stmt = $this->pdo->prepare("UPDATE contacts SET favori = NOT favori WHERE id = ? AND user_id = ?");
        
        if ($stmt->execute([$id, $user_id])) {
            $stmt = $this->pdo->prepare("SELECT favori FROM contacts WHERE id = ? AND user_id = ?");
            $stmt->execute([$id, $user_id]);
            $favori = $stmt->fetchColumn();
            $this->jsonResponse(['success' => true, 'favori' => $favori]);
        } else {
            $this->jsonResponse(['success' => false]);
        }
    }
    
    public function getDetails() {
        requireLogin();
        
        $user_id = $_SESSION['user_id'];
        $id = $_POST['id'] ?? 0;
        
        $stmt = $this->pdo->prepare("SELECT * FROM contacts WHERE id = ? AND user_id = ?");
        $stmt->execute([$id, $user_id]);
        $contact = $stmt->fetch();
        
        if ($contact) {
            $this->jsonResponse(['success' => true, 'contact' => $contact]);
        } else {
            $this->jsonResponse(['success' => false, 'message' => 'Contact non trouvé']);
        }
    }
    
    /**
     * Récupère les données d'un contact pour générer un QR code (sans la photo)
     */
    public function getQrData() {
        requireLogin();
        
        $user_id = $_SESSION['user_id'];
        $id = $_POST['id'] ?? $_GET['id'] ?? 0;
        
        if ($id <= 0) {
            $this->jsonResponse(['success' => false, 'message' => 'ID de contact invalide']);
        }
        
        $stmt = $this->pdo->prepare("SELECT * FROM contacts WHERE id = ? AND user_id = ?");
        $stmt->execute([$id, $user_id]);
        $contact = $stmt->fetch();
        
        if (!$contact) {
            $this->jsonResponse(['success' => false, 'message' => 'Contact non trouvé']);
        }
        
        // Générer la vCard SANS la photo
        $nom_complet = trim($contact['prenom'] . ' ' . $contact['nom']);
        $vcard = "BEGIN:VCARD\r\n";
        $vcard .= "VERSION:3.0\r\n";
        $vcard .= "FN;CHARSET=UTF-8:" . $nom_complet . "\r\n";
        $vcard .= "N;CHARSET=UTF-8:" . $contact['nom'] . ";" . $contact['prenom'] . "\r\n";
        
        // Téléphones
        if (!empty($contact['telephone_domicile'])) {
            $vcard .= "TEL;TYPE=HOME:" . $contact['telephone_domicile'] . "\r\n";
        }
        if (!empty($contact['telephone_bureau'])) {
            $vcard .= "TEL;TYPE=WORK:" . $contact['telephone_bureau'] . "\r\n";
        }
        if (!empty($contact['phone_portable'])) {
            $vcard .= "TEL;TYPE=CELL:" . $contact['phone_portable'] . "\r\n";
        }
        
        // Email
        if (!empty($contact['email'])) {
            $vcard .= "EMAIL:" . $contact['email'] . "\r\n";
        }
        
        // Adresses
        if (!empty($contact['adresse_domicile'])) {
            $adresse = str_replace(["\n", "\r"], ", ", $contact['adresse_domicile']);
            $vcard .= "ADR;TYPE=HOME:;;$adresse;;;;\r\n";
        }
        if (!empty($contact['adresse_bureau'])) {
            $adresse = str_replace(["\n", "\r"], ", ", $contact['adresse_bureau']);
            $vcard .= "ADR;TYPE=WORK:;;$adresse;;;;\r\n";
        }
        
        $vcard .= "REV:" . date('Y-m-d') . "T" . date('H:i:s') . "Z\r\n";
        $vcard .= "END:VCARD\r\n";
        
        $this->jsonResponse([
            'success' => true,
            'contact' => $contact,
            'vcard' => $vcard
        ]);
    }
    
    public function share() {
        requireLogin();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->jsonResponse(['success' => false, 'message' => 'Méthode non autorisée'], 405);
        }
        
        $user_id = $_SESSION['user_id'];
        $contact_id = (int)($_POST['contact_id'] ?? 0);
        $recipient_email = trim($_POST['recipient_email'] ?? '');
        $message = trim($_POST['message'] ?? '');
        
        if ($contact_id <= 0) {
            $this->jsonResponse(['success' => false, 'message' => 'Contact invalide']);
        }
        
        if (empty($recipient_email)) {
            $this->jsonResponse(['success' => false, 'message' => 'Veuillez entrer un email']);
        }
        
        // Vérifier que le contact existe
        $stmt = $this->pdo->prepare("SELECT * FROM contacts WHERE id = ? AND user_id = ?");
        $stmt->execute([$contact_id, $user_id]);
        $contact = $stmt->fetch();
        
        if (!$contact) {
            $this->jsonResponse(['success' => false, 'message' => 'Contact non trouvé']);
        }
        
        // Vérifier que le destinataire existe
        $stmt = $this->pdo->prepare("SELECT id, nom, email FROM users WHERE email = ?");
        $stmt->execute([$recipient_email]);
        $recipient = $stmt->fetch();
        
        if (!$recipient) {
            $this->jsonResponse(['success' => false, 'message' => 'Cet email ne correspond à aucun utilisateur inscrit']);
        }
        
        if ($recipient['id'] == $user_id) {
            $this->jsonResponse(['success' => false, 'message' => 'Vous ne pouvez pas vous partager un contact à vous-même']);
        }
        
        // Vérifier si une demande existe déjà
        $stmt = $this->pdo->prepare("SELECT id FROM contact_shares WHERE contact_id = ? AND sender_id = ? AND recipient_email = ? AND status = 'pending'");
        $stmt->execute([$contact_id, $user_id, $recipient_email]);
        
        if ($stmt->fetch()) {
            $this->jsonResponse(['success' => false, 'message' => 'Une demande de partage est déjà en attente']);
        }
        
        // Créer la demande de partage
        $stmt = $this->pdo->prepare("INSERT INTO contact_shares (contact_id, sender_id, recipient_email, message) VALUES (?, ?, ?, ?)");
        $result = $stmt->execute([$contact_id, $user_id, $recipient_email, $message]);
        
        if ($result) {
            $this->jsonResponse(['success' => true, 'message' => 'Demande de partage envoyée avec succès !']);
        } else {
            $this->jsonResponse(['success' => false, 'message' => 'Erreur lors de l\'enregistrement']);
        }
    }
    
    public function export() {
        requireLogin();
        
        $user_id = $_SESSION['user_id'];
        
        $stmt = $this->pdo->prepare("SELECT * FROM contacts WHERE user_id = ? ORDER BY nom ASC");
        $stmt->execute([$user_id]);
        $contacts = $stmt->fetchAll();
        
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="contacts_' . date('Y-m-d') . '.csv"');
        
        $output = fopen('php://output', 'w');
        fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));
        fputcsv($output, ['Prénom', 'Nom', 'Email', 'Téléphone Domicile', 'Téléphone Bureau', 'Téléphone Portable', 'Adresse Domicile', 'Adresse Bureau', 'Photo', 'Favori', 'Date d\'ajout']);
        
        foreach ($contacts as $contact) {
            fputcsv($output, [
                $contact['prenom'],
                $contact['nom'],
                $contact['email'] ?? '',
                $contact['telephone_domicile'] ?? '',
                $contact['telephone_bureau'] ?? '',
                $contact['phone_portable'] ?? '',
                $contact['adresse_domicile'] ?? '',
                $contact['adresse_bureau'] ?? '',
                $contact['photo'] ?? '',
                $contact['favori'] ? 'Oui' : 'Non',
                date('d/m/Y', strtotime($contact['created_at']))
            ]);
        }
        
        fclose($output);
        exit();
    }
    
    private function isAjaxRequest() {
        return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && 
               strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';
    }
    
    private function handleDelete($contact_id, $from_page) {
        $user_id = $_SESSION['user_id'];
        
        $stmt = $this->pdo->prepare("DELETE FROM contacts WHERE id = ? AND user_id = ?");
        
        if ($stmt->execute([$contact_id, $user_id])) {
            setFlashMessage('success', 'Contact supprimé avec succès');
        } else {
            setFlashMessage('error', 'Erreur lors de la suppression');
        }
        
        if ($from_page === 'search') {
            redirect('index.php?page=search');
        } else {
            redirect('index.php?page=contacts');
        }
    }
}
?>