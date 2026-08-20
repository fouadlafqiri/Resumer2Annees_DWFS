<?php 

namespace Src\Controllers;
use phpDocumentor\Reflection\Location;
use Src\Models\ContactModel;

class ContactController{
    public function afficheContacts()  {
        if(!isset($_SESSION['idUser'])){
            header('location:../../public/index.php');
        }
        $contact = new ContactModel();
        $contacts = $contact->findByIduser($_SESSION['user_id']);
        require '../../Views/contacts/index.php';
        header("location:../../views/contacts/index.php");
    }
    public function add(){
        if(!isset($_SESSION['idUser'])){
            header("location:../../public/index.php");
        }
        $cont = new ContactModel();
        $contact = $cont->create([
            'nom' => $_POST['nom'],
            'telephone' => $_POST['telephone'],
            'user_id' => $_SESSION['idUser']
        ]);
        header("location:../../views/contacts/index.php");
    }   
    public function delete(){
        if(!isset($_SESSION['idUser'])){
            header('location:../../public/index.php');
        }
         $contact = new ContactModel();
         $contacts = $contact->delete($_GET['id']); 
         header("location:../../views/index.php");
         }
}

?>